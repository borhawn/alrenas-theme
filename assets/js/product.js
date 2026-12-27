// Thumbnail strips (product gallery, software showcase) scroll on their own:
// whichever end still has more to show fades out, and the active thumbnail is
// centred by scrolling the strip itself, never the page. A strip is a column
// or a row depending on its CSS, so both axes are handled.
const thumbStrip = strip => {
  const isVertical = () => getComputedStyle(strip).flexDirection === 'column';
  const updateEdges = () => {
    const [pos, size, total] = isVertical()
      ? [strip.scrollTop, strip.clientHeight, strip.scrollHeight]
      : [strip.scrollLeft, strip.clientWidth, strip.scrollWidth];
    strip.classList.toggle('has-more-start', pos > 4);
    strip.classList.toggle('has-more-end', pos + size < total - 4);
  };
  strip.addEventListener('scroll', updateEdges, { passive: true });
  window.addEventListener('resize', updateEdges);
  updateEdges();
  return {
    centre(thumb, smooth) {
      const behavior = smooth ? 'smooth' : 'auto';
      if (isVertical()) {
        strip.scrollTo({ top: Math.max(0, thumb.offsetTop - (strip.clientHeight - thumb.offsetHeight) / 2), behavior });
      } else {
        strip.scrollTo({ left: Math.max(0, thumb.offsetLeft - (strip.clientWidth - thumb.offsetWidth) / 2), behavior });
      }
    },
  };
};

// Slider: full-width slides side by side on a track that the stage moves with a
// transform (the easing lives in brand.css). A finger or the mouse can drag it:
// the track follows the pointer, and letting go past a fifth of the width, or
// with a quick flick, moves one slide; otherwise it springs back. Vertical drags
// are left to the page. onMove(index) asks the owner to go somewhere, so the
// owner keeps its thumbnails and copy in step and then calls go().
const makeSlider = (stage, onMove) => {
  const track = stage.querySelector('.gallery-track');
  const slides = [...track.children];
  const last = slides.length - 1;
  let index = 0;
  let startX = null;
  let startY = 0;
  let startTime = 0;
  let dx = 0;
  let dragging = false;
  let justDragged = false;

  const render = (offset = 0) => {
    track.style.transform = `translateX(calc(${-index * 100}% + ${offset}px))`;
  };
  // Lazy images off to the side of an overflow-hidden stage may never load on
  // their own, so each slide's neighbours are loaded as it arrives.
  const loadNear = () => {
    slides.slice(Math.max(0, index - 1), index + 2).forEach(slide => {
      slide.querySelectorAll('img[loading="lazy"]').forEach(img => { img.loading = 'eager'; });
    });
  };
  const go = i => {
    index = (i + slides.length) % slides.length;
    stage.classList.remove('is-dragging');
    render();
    loadNear();
  };

  stage.querySelector('[data-slider-prev]')?.addEventListener('click', () => onMove(index - 1));
  stage.querySelector('[data-slider-next]')?.addEventListener('click', () => onMove(index + 1));

  stage.addEventListener('pointerdown', event => {
    if (slides.length < 2 || event.target.closest('.gallery-arrow')) return;
    if (event.pointerType === 'mouse' && event.button !== 0) return;
    startX = event.clientX;
    startY = event.clientY;
    startTime = performance.now();
    dx = 0;
    dragging = false;
  });
  stage.addEventListener('pointermove', event => {
    if (startX === null) return;
    dx = event.clientX - startX;
    const dy = event.clientY - startY;
    if (!dragging) {
      if (Math.abs(dy) > 8 && Math.abs(dy) > Math.abs(dx)) { startX = null; return; }
      if (Math.abs(dx) < 8) return;
      dragging = true;
      try { stage.setPointerCapture(event.pointerId); } catch (error) { /* pointer already gone */ }
      stage.classList.add('is-dragging');
    }
    // Past either end the track only gives a little, then springs back.
    const atEdge = (index === 0 && dx > 0) || (index === last && dx < 0);
    render(atEdge ? dx * 0.3 : dx);
  });
  const release = () => {
    if (startX === null) return;
    startX = null;
    if (!dragging) return;
    dragging = false;
    justDragged = true;
    const flick = Math.abs(dx) > 30 && Math.abs(dx) / (performance.now() - startTime) > 0.5;
    const step = dx < 0 ? 1 : -1;
    const target = index + step;
    if ((Math.abs(dx) > stage.clientWidth * 0.2 || flick) && target >= 0 && target <= last) {
      onMove(target);
    } else {
      go(index);
    }
  };
  stage.addEventListener('pointerup', release);
  stage.addEventListener('pointercancel', release);
  // A drag must not also count as a click on the slide underneath.
  stage.addEventListener('click', event => {
    if (justDragged) {
      event.preventDefault();
      event.stopPropagation();
      justDragged = false;
    }
  }, true);
  stage.addEventListener('dragstart', event => event.preventDefault());

  // Slides whose size the server didn't know (a clip without stored
  // dimensions) are fitted once their media reports its shape.
  slides.forEach(slide => {
    if (slide.classList.contains('gallery-slide--contain')) return;
    const media = slide.querySelector('img, video');
    if (!media) return;
    const fit = () => {
      const w = media.naturalWidth || media.videoWidth;
      const h = media.naturalHeight || media.videoHeight;
      if (!w || !h) return;
      const ratio = w / h;
      if (ratio >= 1.55 && ratio <= 2.05) return;
      slide.classList.add('gallery-slide--contain');
      const backdropSrc = media.currentSrc && media.tagName === 'IMG' ? media.currentSrc : media.poster;
      if (backdropSrc && !slide.querySelector('.gallery-slide-backdrop')) {
        const backdrop = document.createElement('span');
        backdrop.className = 'gallery-slide-backdrop';
        backdrop.setAttribute('aria-hidden', 'true');
        backdrop.style.backgroundImage = `url("${backdropSrc}")`;
        slide.prepend(backdrop);
      }
    };
    if (media.tagName === 'VIDEO') {
      if (media.readyState >= 1) fit(); else media.addEventListener('loadedmetadata', fit, { once: true });
    } else if (media.complete) {
      fit();
    } else {
      media.addEventListener('load', fit, { once: true });
    }
  });

  loadNear();
  return {
    go,
    get index() { return index; },
  };
};

const productGallery = document.querySelector('[data-product-gallery]');
if (productGallery) {
  const thumbs = [...productGallery.querySelectorAll('[data-gallery-src]')];
  const lightbox = document.querySelector('[data-lightbox]');
  const lightboxImage = document.querySelector('[data-lightbox-image]');
  const closeLightbox = document.querySelector('[data-lightbox-close]');
  const prevButton = document.querySelector('[data-lightbox-prev]');
  const nextButton = document.querySelector('[data-lightbox-next]');
  const stripEl = productGallery.querySelector('.gallery-thumbs');
  const strip = stripEl ? thumbStrip(stripEl) : null;

  // Quick fade-out/fade-in for the lightbox image when stepping through it.
  const FADE_MS = 130;
  let lightboxFadeTimer = null;
  const fadeLightboxImage = (src, alt) => {
    if (!lightboxImage) return null;
    lightboxImage.style.opacity = '0';
    return window.setTimeout(() => {
      lightboxImage.src = src;
      lightboxImage.alt = alt;
      lightboxImage.style.opacity = '1';
    }, FADE_MS);
  };

  const setActive = index => {
    if (!thumbs.length) return;
    slider.go(index);
    const thumb = thumbs[slider.index];
    thumbs.forEach(item => item.classList.toggle('is-active', item === thumb));
    if (lightbox && !lightbox.hidden) {
      window.clearTimeout(lightboxFadeTimer);
      lightboxFadeTimer = fadeLightboxImage(thumb.dataset.gallerySrc, thumb.dataset.galleryAlt || '');
    }
    strip?.centre(thumb, true);
  };
  const slider = makeSlider(productGallery.querySelector('[data-slider]'), setActive);

  thumbs.forEach((thumb, index) => {
    thumb.addEventListener('click', () => setActive(index));
  });

  const openLightbox = () => {
    const thumb = thumbs[slider.index];
    const img = productGallery.querySelectorAll('.gallery-slide img')[slider.index];
    if (!lightbox || !lightboxImage || !img) return;
    lightboxImage.src = thumb ? thumb.dataset.gallerySrc : img.currentSrc;
    lightboxImage.alt = img.alt;
    lightbox.hidden = false;
    document.body.style.overflow = 'hidden';
  };

  const close = () => {
    if (!lightbox) return;
    lightbox.hidden = true;
    document.body.style.overflow = '';
  };

  productGallery.querySelectorAll('[data-gallery-open]').forEach(slide => slide.addEventListener('click', openLightbox));
  closeLightbox?.addEventListener('click', close);
  lightbox?.addEventListener('click', event => {
    if (event.target === lightbox) close();
  });
  prevButton?.addEventListener('click', () => setActive(slider.index - 1));
  nextButton?.addEventListener('click', () => setActive(slider.index + 1));

  // Left/right arrow keys step through the gallery whether or not the
  // lightbox is open, as long as the visitor isn't typing somewhere else.
  document.addEventListener('keydown', event => {
    const active = document.activeElement;
    const isTyping = active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.isContentEditable);

    if (event.key === 'Escape' && lightbox && !lightbox.hidden) {
      close();
      return;
    }
    if (isTyping) return;

    if (event.key === 'ArrowLeft') {
      setActive(slider.index - 1);
    } else if (event.key === 'ArrowRight') {
      setActive(slider.index + 1);
    }
  });
}

const accordionRoot = document.querySelector('[data-accordions]');
if (accordionRoot) {
  accordionRoot.querySelectorAll('.detail-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.detail-item');
      const content = item?.querySelector('.detail-content');
      if (!item || !content) return;
      const open = item.classList.contains('is-open');
      // No [hidden] toggle here on purpose -- hidden forces display:none,
      // which can't be transitioned. Visibility is driven entirely by the
      // is-open class (max-height/opacity in product.css) so it animates.
      item.classList.toggle('is-open', !open);
      trigger.setAttribute('aria-expanded', String(!open));
      content.setAttribute('aria-hidden', String(open));
    });
  });
}

const productForm = document.querySelector('[data-product-form]');
if (productForm) {
  const typeButtons = [...productForm.querySelectorAll('[data-inquiry-type]')];
  const typeValue = productForm.querySelector('[data-inquiry-value]');
  const submitLabel = productForm.querySelector('[data-submit-label]');

  const setInquiryType = type => {
    typeButtons.forEach(button => button.classList.toggle('is-active', button.dataset.inquiryType === type));
    if (typeValue) typeValue.value = type;
    if (submitLabel) submitLabel.textContent = type === 'demo' ? 'Request a Demo' : 'Request a Quote';
  };

  typeButtons.forEach(button => button.addEventListener('click', () => setInquiryType(button.dataset.inquiryType)));

  document.querySelectorAll('[data-inquiry-intent]').forEach(link => {
    link.addEventListener('click', () => setInquiryType(link.dataset.inquiryIntent));
  });
}

document.querySelectorAll('[data-faq]').forEach(faqRoot => {
  faqRoot.querySelectorAll('.faq-item button').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const item = trigger.closest('.faq-item');
      const answer = item?.querySelector('.faq-answer');
      if (!item || !answer) return;
      const open = item.classList.contains('is-open');
      // Same reasoning as the details accordion above: no [hidden] toggle,
      // the is-open class alone drives the animated expand/collapse.
      item.classList.toggle('is-open', !open);
      trigger.setAttribute('aria-expanded', String(!open));
      answer.setAttribute('aria-hidden', String(open));
    });
  });
});

// Software showcase: the same slider. Its thumbnails switch the copy through the
// theme's tab handler; the slider follows, and a drag or arrow clicks the matching
// thumbnail so the copy and autoplay stay in step.
document.querySelectorAll('.showcase-tabs').forEach(root => {
  const thumbs = [...root.querySelectorAll('.gallery-thumb[data-tab]')];
  const stripEl = root.querySelector('.gallery-thumbs');
  const stage = root.querySelector('[data-slider]');
  if (!stage) return;
  const strip = stripEl ? thumbStrip(stripEl) : null;
  const slider = makeSlider(stage, index => {
    const thumb = thumbs[(index + thumbs.length) % thumbs.length];
    if (thumb) thumb.click();
  });

  // Runs after the theme's handler has moved is-active, whatever triggered the switch.
  root.addEventListener('click', event => {
    if (!event.target.closest('[data-tab]')) return;
    const index = Math.max(0, thumbs.findIndex(thumb => thumb.classList.contains('is-active')));
    slider.go(index);
    strip?.centre(thumbs[index], true);
  });
});

// Software showcase autoplay: advances to the next thumbnail/dot every
// [data-software-autoplay] milliseconds. Pauses on hover/focus so a
// visitor reading a description doesn't have it change under them, and
// every click (the user's or autoplay's own) restarts the wait so a
// manual choice never gets undone a moment later by a timer that was
// already halfway through its countdown. Skipped for
// prefers-reduced-motion, same as the rest of this theme's animation.
document.querySelectorAll('[data-software-autoplay]').forEach(root => {
  const interval = parseInt(root.dataset.softwareAutoplay, 10);
  const tabs = [...root.querySelectorAll('[data-tab]')];
  const keys = [...new Set(tabs.map(tab => tab.dataset.tab))];

  if (!interval || keys.length < 2) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  let timer = null;
  let hovered = false;
  let keyboardFocus = false;

  const activeIndex = () => {
    const activeTab = tabs.find(tab => tab.classList.contains('is-active'));
    return keys.indexOf(activeTab ? activeTab.dataset.tab : keys[0]);
  };

  const restart = () => {
    window.clearInterval(timer);
    timer = window.setInterval(() => {
      if (hovered || keyboardFocus) return;
      const nextKey = keys[(activeIndex() + 1) % keys.length];
      tabs.find(tab => tab.dataset.tab === nextKey)?.click();
    }, interval);
  };

  tabs.forEach(tab => tab.addEventListener('click', restart));
  root.addEventListener('mouseenter', () => { hovered = true; });
  root.addEventListener('mouseleave', () => { hovered = false; });
  // Only keyboard focus pauses: a mouse click leaves focus on the button, which
  // would otherwise keep autoplay stopped after the pointer has left.
  root.addEventListener('focusin', event => { keyboardFocus = event.target.matches(':focus-visible'); });
  root.addEventListener('focusout', () => { keyboardFocus = false; });

  restart();
});


// Product clips: short muted software clips in workflow tabs, software screens and the
// feature story. Only the clip the visitor can actually see plays: its section is on
// screen, its tab panel is open (workflow) or its slide is the active one (software),
// and the browser tab is in front. Everything else stays paused, and a clip downloads
// nothing until it first plays (preload="none"). Tab switches, the software autoplay and
// slider drags all end in a click on a [data-tab] trigger, so one click listener keeps
// up with every way of changing tabs. With prefers-reduced-motion nothing autoplays;
// the clips show their poster with controls instead.
(() => {
  const clips = [...document.querySelectorAll('video[data-product-clip]')];
  if (!clips.length) return;

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    clips.forEach(clip => { clip.controls = true; });
    return;
  }

  const onScreen = new Set();

  const isCurrent = clip => {
    const panel = clip.closest('[data-panel]');
    // Tabs hide panels with [hidden]; the mobile accordion (brand.js) closes them with aria-hidden.
    if (panel && (panel.hidden || panel.getAttribute('aria-hidden') === 'true')) return false;
    const slide = clip.closest('.gallery-slide');
    const root = slide && slide.closest('[data-tabs]');
    if (root) {
      const thumbs = [...root.querySelectorAll('.gallery-thumb[data-tab]')];
      if (thumbs.length) {
        const active = Math.max(0, thumbs.findIndex(thumb => thumb.classList.contains('is-active')));
        return [...root.querySelectorAll('.gallery-slide')].indexOf(slide) === active;
      }
    }
    return true;
  };

  const sync = () => {
    clips.forEach(clip => {
      const shouldPlay = !document.hidden && onScreen.has(clip.closest('section')) && isCurrent(clip);
      if (shouldPlay && clip.paused) {
        const playing = clip.play();
        if (playing) playing.catch(() => {});
      } else if (!shouldPlay && !clip.paused) {
        clip.pause();
      }
    });
  };

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) onScreen.add(entry.target);
      else onScreen.delete(entry.target);
    });
    sync();
  }, { threshold: 0.25 });
  new Set(clips.map(clip => clip.closest('section')).filter(Boolean)).forEach(section => observer.observe(section));

  // Runs after the tab handler has moved is-active and the hidden flags. Capture phase,
  // because the mobile accordion stops the click before it bubbles up to the document.
  document.addEventListener('click', event => {
    if (event.target.closest('[data-tab]')) window.requestAnimationFrame(sync);
  }, true);
  document.addEventListener('visibilitychange', sync);
})();

// Platform demo: an illustration of the two platform settings. The disc rocks up to the
// chosen tilt; more resistance makes it move less and slower. With prefers-reduced-motion
// it holds still at the chosen tilt.
document.querySelectorAll('[data-platform-demo]').forEach(demo => {
  const tilt = demo.querySelector('[data-demo-tilt]');
  const resist = demo.querySelector('[data-demo-resist]');
  const disc = demo.querySelector('[data-demo-disc]');
  const rods = [...demo.querySelectorAll('.demo-rod')];
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let visible = false;
  let phase = 0;
  let last = 0;

  const draw = angle => {
    disc.setAttribute('transform', `rotate(${angle.toFixed(2)} 180 80)`);
    rods.forEach(rod => {
      const x = Number(rod.getAttribute('x1'));
      rod.setAttribute('y2', (84 + (x - 180) * Math.tan(angle * Math.PI / 180)).toFixed(1));
    });
  };

  const frame = now => {
    if (!visible) return;
    const firmness = Number(resist.value) / 50;
    phase += Math.min(now - last, 50) / 1000 * (3.4 - 2.4 * firmness);
    last = now;
    draw(Number(tilt.value) * (1 - .6 * firmness) * Math.sin(phase));
    requestAnimationFrame(frame);
  };

  const update = () => {
    const tiltText = Number(tilt.value) ? `${tilt.value}°` : 'Locked';
    demo.querySelector('[data-demo-tilt-out]').textContent = tiltText;
    demo.querySelector('[data-demo-resist-out]').textContent = `${resist.value} / 50`;
    tilt.setAttribute('aria-valuetext', tiltText);
    if (still) draw(Number(tilt.value));
  };

  tilt.addEventListener('input', update);
  resist.addEventListener('input', update);
  update();

  if (!still) {
    new IntersectionObserver(([entry]) => {
      const start = entry.isIntersecting && !visible;
      visible = entry.isIntersecting;
      if (start) { last = performance.now(); requestAnimationFrame(frame); }
    }).observe(demo);
  }
});
