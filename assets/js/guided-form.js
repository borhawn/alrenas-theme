// Guided quote form: one screen at a time, then an AJAX submit to
// inc/quotes/intake.php and a result screen with the recommended product.
(() => {
  const forms = document.querySelectorAll('[data-guided-form]');

  // Remember the campaign and the first page of the visit, so a lead that
  // converts a few pages later still carries them.
  const VISIT_KEY = 'alrenasVisit';
  let visit = {};
  try {
    visit = JSON.parse(sessionStorage.getItem(VISIT_KEY) || '{}');
    const params = new URLSearchParams(window.location.search);
    const utm = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content']
      .filter(key => params.get(key))
      .map(key => `${key}=${params.get(key)}`)
      .join('&');
    if (utm) visit.utm = utm;
    if (!visit.referrer && document.referrer && !document.referrer.startsWith(window.location.origin)) {
      visit.referrer = document.referrer;
    }
    sessionStorage.setItem(VISIT_KEY, JSON.stringify(visit));
  } catch (e) {
    // Storage blocked: send what this page knows.
  }

  if (!forms.length) return;

  forms.forEach(form => {
    const steps = [...form.querySelectorAll('[data-guided-step]')];
    const back = form.querySelector('[data-guided-back]');
    const next = form.querySelector('[data-guided-next]');
    const submit = form.querySelector('[data-quote-submit]');
    const submitLabel = form.querySelector('[data-quote-submit-label]');
    const submitDefault = submitLabel ? submitLabel.textContent : '';
    const current = form.querySelector('[data-guided-current]');
    const dots = [...form.querySelectorAll('[data-guided-dot]')];
    const error = form.querySelector('[data-quote-form-error]');
    const result = form.parentElement.querySelector('[data-guided-result]');
    const isProduct = form.dataset.guidedMode === 'product';
    const formName = isProduct ? 'product_quote' : 'guided_form';
    const track = (name, params = {}) => {
      if (typeof window.alrenasTrack === 'function') window.alrenasTrack(name, { form_name: formName, ...params });
    };
    const shell = form.parentElement;
    let index = 0;
    let started = false;

    const showError = message => {
      if (!error) return;
      error.textContent = message;
      error.hidden = false;
    };
    const clearError = () => {
      if (!error) return;
      error.hidden = true;
      error.textContent = '';
    };

    const show = n => {
      index = n;
      steps.forEach((step, k) => { step.hidden = k !== n; });
      const last = n === steps.length - 1;
      // After the first screen only the questions stay: guided-form.css hides the heading, product card and small print.
      shell.classList.toggle('is-answering', n > 0);
      shell.classList.toggle('is-last-step', last);
      if (back) back.hidden = n === 0;
      if (next) next.hidden = last;
      if (submit) submit.hidden = !last;
      if (current) current.textContent = String(n + 1);
      dots.forEach((dot, k) => dot.classList.toggle('is-current', k === n));
      clearError();
      if (n > 0) {
        const names = [...steps[n].querySelectorAll('[data-guided-question]')].map(q => q.dataset.guidedQuestion);
        if (steps[n].querySelector('[data-guided-field]')) names.push('contact');
        track('quote_form_step', { step: n + 1, step_name: names.join('+') });
      }
    };

    // Start each screen at its top: the card gets shorter once the heading is gone.
    const toTop = () => {
      const popup = form.closest('.quote-modal-card');
      if (popup) popup.scrollTop = 0;
      else if (shell.getBoundingClientRect().top < 96) shell.scrollIntoView({ block: 'start', behavior: 'instant' });
    };

    const validate = step => {
      const unanswered = [...step.querySelectorAll('[data-guided-question]')]
        .filter(group => !group.querySelector('input:checked'));
      if (unanswered.length) {
        showError('Please choose an answer for each question.');
        unanswered[0].querySelector('input')?.focus();
        return false;
      }
      const fields = [...step.querySelectorAll('[data-guided-field]')];
      const missing = fields.filter(field => (field.required && !field.value.trim()) || !field.checkValidity());
      fields.forEach(field => {
        const bad = missing.includes(field);
        field.classList.toggle('is-invalid', bad);
        if (bad) field.setAttribute('aria-invalid', 'true'); else field.removeAttribute('aria-invalid');
      });
      if (missing.length) {
        const [first] = missing;
        if (missing.some(field => field.required && !field.value.trim())) showError('Please fill in the fields marked with *.');
        else showError(first.type === 'tel' ? 'Please check your phone number.' : 'Please enter a valid email address, or leave it empty.');
        missing[0].focus();
        return false;
      }
      clearError();
      return true;
    };

    next?.addEventListener('click', () => {
      if (validate(steps[index])) {
        show(index + 1);
        toTop();
        steps[index].querySelector('input, textarea')?.focus({ preventScroll: true });
      }
    });
    back?.addEventListener('click', () => {
      show(Math.max(0, index - 1));
      toTop();
    });

    form.addEventListener('change', event => {
      if (!started) {
        started = true;
        track('quote_form_start');
      }
      if (event.target.matches?.('[data-guided-question] input')) clearError();
      // A screen with a single one-answer question moves on by itself.
      const step = steps[index];
      const groups = step.querySelectorAll('[data-guided-question]');
      if (event.target.type === 'radio' && groups.length === 1 && groups[0].dataset.guidedType === 'single'
        && !step.querySelector('input:not([type="radio"]), textarea')) {
        window.setTimeout(() => show(index + 1), 180);
      }
    });
    form.addEventListener('input', event => {
      event.target.classList?.remove('is-invalid');
      event.target.removeAttribute?.('aria-invalid');
    });

    const reset = () => {
      form.reset();
      started = false;
      form.hidden = false;
      if (result) result.hidden = true;
      if (submit) submit.disabled = false;
      if (submitLabel) submitLabel.textContent = submitDefault;
      show(0);
    };
    form.addEventListener('guided:reset', reset);

    const showResult = data => {
      if (!result) return;
      const rec = data.recommendation;
      const title = result.querySelector('[data-guided-result-title]');
      const reason = result.querySelector('[data-guided-result-reason]');
      const message = result.querySelector('[data-quote-success-message]');
      const card = result.querySelector('[data-guided-result-product]');
      const link = result.querySelector('[data-guided-result-link]');
      const catalog = result.querySelector('[data-guided-result-catalog]');

      if (message) message.textContent = data.message || '';
      if (rec) {
        if (title) title.textContent = isProduct ? 'We’ve got your request.' : `We recommend the ${rec.name}.`;
        if (reason) {
          const what = `The ${rec.name} is a ${rec.what}.`;
          reason.textContent = isProduct || !rec.reason ? (isProduct ? '' : what) : `${what} We suggest it because ${rec.reason}`;
          reason.hidden = !reason.textContent;
        }
        result.querySelector('[data-guided-result-name]').textContent = rec.name;
        const image = result.querySelector('[data-guided-result-image]');
        if (image) { image.src = rec.image || ''; image.alt = rec.name; }
        if (card) card.hidden = !rec.image;
        const samePage = rec.url && new URL(rec.url).pathname === window.location.pathname;
        if (link) { link.href = rec.url; link.hidden = samePage; }
        if (catalog) { catalog.href = rec.catalog || '#'; catalog.hidden = !rec.catalog; }
      } else {
        if (title) title.textContent = 'We’ve got your request.';
        if (reason) reason.hidden = true;
        if (card) card.hidden = true;
        if (link) link.hidden = true;
        if (catalog) catalog.hidden = true;
      }

      form.hidden = true;
      shell.classList.remove('is-last-step'); // The heading stays hidden: it asks for answers already given.
      result.hidden = false;
      result.focus({ preventScroll: true });
      result.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    };

    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!validate(steps[index])) return;
      if (!window.alrenasQuote) {
        showError('Something went wrong. Please try again later.');
        return;
      }

      if (submit) submit.disabled = true;
      if (submitLabel) submitLabel.textContent = 'Sending...';

      const body = new FormData(form);
      body.append('action', 'alrenas_submit_quote_request');
      body.append('nonce', window.alrenasQuote.nonce);
      body.append('source_page', window.location.origin + window.location.pathname);
      if (visit.referrer) body.append('referrer', visit.referrer);
      if (visit.utm) body.append('utm', visit.utm);

      // The page may come from a cache with an expired nonce, so ask for a fresh one first.
      const { ajaxUrl } = window.alrenasQuote;
      fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: new URLSearchParams({ action: 'alrenas_quote_nonce' }) })
        .then(response => response.json())
        .then(fresh => { if (fresh?.data?.nonce) body.set('nonce', fresh.data.nonce); })
        .catch(() => {})
        .then(() => fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body }))
        .then(response => response.json())
        .then(data => {
          if (submit) submit.disabled = false;
          if (submitLabel) submitLabel.textContent = submitDefault;
          if (data && data.success) {
            const picked = name => [...form.querySelectorAll(`input[name^="lead[${name}]"]:checked, input[type="hidden"][name^="lead[${name}]"]`)].map(i => i.value).join(',');
            track('generate_lead', {
              product: (data.data && data.data.recommendation && data.data.recommendation.name) || '',
              role: picked('role'),
              wants: picked('want'),
            });
            showResult(data.data || {});
          } else {
            showError((data && data.data && data.data.message) || 'Something went wrong. Please try again.');
          }
        })
        .catch(() => {
          if (submit) submit.disabled = false;
          if (submitLabel) submitLabel.textContent = submitDefault;
          showError('Something went wrong. Please check your connection and try again.');
        });
    });

    // Demo buttons and research links point here with ?request=demo or ?request=loan: pass it on with the request.
    const request = new URLSearchParams(window.location.search).get('request');
    if (!isProduct && ['demo', 'loan'].includes(request)) {
      const want = document.createElement('input');
      want.type = 'hidden';
      want.name = 'lead[want][]';
      want.value = request;
      form.append(want);
      if (request === 'loan') {
        form.querySelectorAll('input[name="lead[groups][]"][value="research"], input[name="lead[role]"][value="research"]')
          .forEach(input => { input.checked = true; });
      }
    }

    show(0);
  });
})();
