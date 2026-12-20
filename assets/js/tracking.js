// Lead tracking for GA4. The Google tag itself is added by Site Kit; this
// file only sends events. Without the tag (e.g. the local site) events go
// into window.dataLayer, where nothing reads them.
//
// Events:
//   quote_form_start   first answer in a guided form           form_name
//   quote_form_step    each new screen of a guided form          form_name, step, step_name
//   generate_lead      quote request sent                        form_name, product, role, wants
//   quote_open         product "Get a Quote" pop-up opened       product
//   phone_click        tel: link                                 link_location
//   email_click        mailto: link                              link_location
//   whatsapp_click     wa.me / WhatsApp link                     link_location
//   catalog_download   PDF link                                  file_name, link_location
//
// Add ?ga_debug=1 to any URL to see the events in GA4 DebugView.
(() => {
  const debug = /[?&]ga_debug=1\b/.test(window.location.search) || sessionStorage.getItem('alrenasGaDebug') === '1';
  if (debug) {
    try { sessionStorage.setItem('alrenasGaDebug', '1'); } catch (e) { /* storage blocked */ }
  }

  window.dataLayer = window.dataLayer || [];

  window.alrenasTrack = (name, params = {}) => {
    const data = { ...params };
    if (debug) data.debug_mode = true;
    if (typeof window.gtag === 'function') {
      window.gtag('event', name, data);
    } else {
      window.dataLayer.push({ event: name, ...data });
    }
  };

  // Where on the page a link sits: header, footer, a product page section, etc.
  const locationOf = el => {
    if (el.closest('header, .site-header')) return 'header';
    if (el.closest('footer, .site-footer')) return 'footer';
    const section = el.closest('section[id], section[class]');
    if (section) return section.id || section.className.split(' ')[0];
    return 'page';
  };

  document.addEventListener('click', event => {
    const link = event.target.closest && event.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href') || '';
    const where = locationOf(link);

    if (href.startsWith('tel:')) {
      window.alrenasTrack('phone_click', { link_location: where });
    } else if (href.startsWith('mailto:')) {
      window.alrenasTrack('email_click', { link_location: where });
    } else if (/wa\.me|whatsapp\.com|api\.whatsapp/i.test(href)) {
      window.alrenasTrack('whatsapp_click', { link_location: where });
    } else if (/\.pdf($|\?)/i.test(href)) {
      window.alrenasTrack('catalog_download', {
        file_name: href.split('/').pop().split('?')[0],
        link_location: where,
      });
    } else if (link.matches('[data-quote-trigger]')) {
      window.alrenasTrack('quote_open', { product: link.dataset.productName || '' });
    }
  }, true);
})();
