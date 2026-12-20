const quoteModal = document.querySelector('[data-quote-modal]');

if (quoteModal) {
  const card = quoteModal.querySelector('.quote-modal-card');
  const form = quoteModal.querySelector('[data-guided-form]');
  const productIdField = quoteModal.querySelector('[data-quote-product-id]');
  const productCard = quoteModal.querySelector('[data-quote-modal-product]');
  const productImage = quoteModal.querySelector('[data-quote-modal-image]');
  const productNameEl = quoteModal.querySelector('[data-quote-modal-product-name]');
  const quantityField = form?.querySelector('input[name="quantity"]');

  // Quantity stepper: the − and + buttons step the number field between its min and max, and the
  // − button switches off at the minimum.
  const qtyMinus = form?.querySelector('[data-quote-qty-step="-1"]');
  const syncQty = () => {
    if (!quantityField) return;
    const min = parseInt(quantityField.min, 10) || 1;
    const max = parseInt(quantityField.max, 10) || 999;
    const value = Math.min(max, Math.max(min, parseInt(quantityField.value, 10) || min));
    quantityField.value = String(value);
    if (qtyMinus) qtyMinus.disabled = value <= min;
  };
  form?.querySelectorAll('[data-quote-qty-step]').forEach(button => {
    button.addEventListener('click', () => {
      if (!quantityField) return;
      quantityField.value = String((parseInt(quantityField.value, 10) || 1) + parseInt(button.dataset.quoteQtyStep, 10));
      syncQty();
    });
  });
  quantityField?.addEventListener('change', syncQty);
  let lastFocused = null;

  const openModal = trigger => {
    lastFocused = document.activeElement;

    // Back to the first screen, answers cleared (guided-form.js).
    form?.dispatchEvent(new Event('guided:reset'));

    if (productIdField) {
      productIdField.value = trigger?.dataset.productId || '';
    }
    if (quantityField) {
      quantityField.value = '1';
      syncQty();
    }

    const name = trigger?.dataset.productName || '';
    const image = trigger?.dataset.productImage || '';

    if (productNameEl) productNameEl.textContent = name;
    if (productImage) {
      productImage.src = image;
      productImage.alt = name;
    }
    if (productCard) {
      productCard.hidden = !name;
    }

    quoteModal.classList.add('is-open');
    document.body.style.overflow = 'hidden';

    window.setTimeout(() => {
      form?.querySelector('input')?.focus();
    }, 200);
  };

  const closeModal = () => {
    quoteModal.classList.remove('is-open');
    document.body.style.overflow = '';
    lastFocused?.focus();
  };

  document.querySelectorAll('[data-quote-trigger]').forEach(trigger => {
    trigger.addEventListener('click', event => {
      event.preventDefault();
      openModal(trigger);
    });
  });

  // "Request a quote" links elsewhere on the site (e.g. the /products
  // archive) point here as `<product-url>#get-a-quote` so they land on
  // the product page with the modal already open, instead of just
  // dropping the visitor on the page to go find the button themselves.
  if (window.location.hash === '#get-a-quote') {
    const defaultTrigger = document.querySelector('[data-quote-trigger]');
    if (defaultTrigger) {
      openModal(defaultTrigger);
      history.replaceState(null, '', window.location.pathname + window.location.search);
    }
  }

  quoteModal.querySelectorAll('[data-quote-modal-close]').forEach(closer => {
    closer.addEventListener('click', closeModal);
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && quoteModal.classList.contains('is-open')) {
      closeModal();
    }
  });
}
