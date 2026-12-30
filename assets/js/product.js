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
      const backdropSrc = media.currentSrc && media.tagName === 'IMG' ? media.currentSrc : (media.poster || media.dataset.poster);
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
  const thumbs = [...productGallery.querySelectorAll('[data-gallery-thumb]')];
  const slides = [...productGallery.querySelectorAll('[data-gallery-open]')];
  const lightbox = document.querySelector('[data-lightbox]');
  const stripEl = productGallery.querySelector('.gallery-thumbs');
  const strip = stripEl ? thumbStrip(stripEl) : null;
  let showPhoto = null;

  const setActive = index => {
    slider.go(index);
    const thumb = thumbs[slider.index];
    if (!thumb) return;
    thumbs.forEach(item => item.classList.toggle('is-active', item === thumb));
    if (lightbox?.open) showPhoto?.();
    strip?.centre(thumb, true);
  };
  const slider = makeSlider(productGallery.querySelector('[data-slider]'), setActive);
  thumbs.forEach((thumb, index) => thumb.addEventListener('click', () => setActive(index)));

  // Lightbox: the photo fills the whole screen, and a click or tap zooms in on that spot.
  // A wide photo on an upright phone would be no bigger than on the page, so there it opens zoomed.
  if (lightbox) {
    const stage = lightbox.querySelector('[data-lightbox-stage]');
    const image = lightbox.querySelector('[data-lightbox-image]');
    const zoomButton = lightbox.querySelector('[data-lightbox-zoom]');
    const count = lightbox.querySelector('[data-lightbox-count]');
    const ZOOM = 2.2;
    let zoomed = false;
    let dragged = false;

    // x and y: the point of the photo (0 to 1) to keep at screen position atX, atY.
    const layout = (x = 0.5, y = 0.5, atX = stage.clientWidth / 2, atY = stage.clientHeight / 2) => {
      const { width, height } = slides[slider.index].dataset;
      const scale = Math.min(stage.clientWidth / width, stage.clientHeight / height) * (zoomed ? ZOOM : 1);
      image.style.width = `${width * scale}px`;
      image.style.height = `${height * scale}px`;
      stage.scrollLeft = image.offsetLeft + x * width * scale - atX;
      stage.scrollTop = image.offsetTop + y * height * scale - atY;
      stage.classList.toggle('is-zoomed', zoomed);
      zoomButton.setAttribute('aria-pressed', String(zoomed));
    };

    showPhoto = () => {
      const slide = slides[slider.index];
      const small = slide.querySelector('img:not([aria-hidden])');
      const { full, width, height } = slide.dataset;
      zoomed = stage.clientHeight > stage.clientWidth && Number(width) > Number(height);
      // The copy already on the page shows at once; the full-size file replaces it when it is ready.
      image.src = small?.currentSrc || full;
      image.alt = small?.alt || '';
      const loader = new Image();
      loader.src = full;
      loader.decode().then(() => { if (slides[slider.index] === slide) image.src = full; }).catch(() => {});
      if (count) count.textContent = `${slider.index + 1} / ${slides.length}`;
      layout();
    };

    const toggleZoom = (clientX, clientY) => {
      const box = image.getBoundingClientRect();
      const clamp = value => Math.min(1, Math.max(0, value));
      const x = clientX === undefined ? 0.5 : clamp((clientX - box.left) / box.width);
      const y = clientY === undefined ? 0.5 : clamp((clientY - box.top) / box.height);
      zoomed = !zoomed;
      layout(x, y, clientX, clientY);
    };

    slides.forEach(slide => slide.addEventListener('click', () => {
      lightbox.showModal();
      showPhoto();
    }));
    lightbox.querySelector('[data-lightbox-close]').addEventListener('click', () => lightbox.close());
    zoomButton.addEventListener('click', () => toggleZoom());
    lightbox.querySelector('[data-lightbox-prev]')?.addEventListener('click', () => setActive(slider.index - 1));
    lightbox.querySelector('[data-lightbox-next]')?.addEventListener('click', () => setActive(slider.index + 1));
    window.addEventListener('resize', () => { if (lightbox.open) layout(); });

    // Mouse: drag to move a zoomed photo. Touch scrolls by itself; unzoomed, a swipe changes the photo.
    let from = null;
    stage.addEventListener('pointerdown', event => {
      from = { x: event.clientX, y: event.clientY, left: stage.scrollLeft, top: stage.scrollTop };
      dragged = false;
    });
    stage.addEventListener('pointermove', event => {
      if (!from) return;
      const x = event.clientX - from.x;
      const y = event.clientY - from.y;
      if (Math.abs(x) + Math.abs(y) > 8) dragged = true;
      if (event.pointerType !== 'mouse' || !zoomed || !dragged) return;
      stage.scrollLeft = from.left - x;
      stage.scrollTop = from.top - y;
    });
    window.addEventListener('pointerup', event => {
      if (from && !zoomed && lightbox.open && Math.abs(event.clientX - from.x) > 48) {
        setActive(slider.index + (event.clientX < from.x ? 1 : -1));
      }
      from = null;
    });
    window.addEventListener('pointercancel', () => { from = null; });
    stage.addEventListener('click', event => {
      if (dragged) return;
      if (event.target === image) toggleZoom(event.clientX, event.clientY);
      else lightbox.close();
    });
  }

  // Left/right arrow keys step through the gallery whether or not the
  // lightbox is open, as long as the visitor isn't typing or using another control.
  document.addEventListener('keydown', event => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    if (!lightbox?.open && document.activeElement?.closest('input, textarea, select, [contenteditable], [role="tablist"], [role="region"], [role="slider"]')) return;
    if (lightbox?.open) event.preventDefault();
    setActive(slider.index + (event.key === 'ArrowRight' ? 1 : -1));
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
// feature story. Each clip shows a still frame first, loaded as the visitor gets near it;
// frames in closed tabs wait until the visitor reaches for the tabs. Only the clip the
// visitor can actually see plays: it is on screen, its tab panel is open (workflow) or its
// slide is the active one (software), and the browser tab is in front. Everything else
// stays paused, and a clip downloads nothing until it first plays (preload="none"). Tab switches, the software autoplay and
// slider drags all end in a click on a [data-tab] trigger, so one click listener keeps
// up with every way of changing tabs. With prefers-reduced-motion or data saver
// nothing autoplays; the clips show their frame with controls instead.
(() => {
  const clips = [...document.querySelectorAll('video[data-product-clip]')];
  if (!clips.length) return;

  const frame = clip => {
    if (!clip.dataset.poster) return;
    clip.poster = clip.dataset.poster;
    delete clip.dataset.poster;
  };
  const frames = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      frame(entry.target);
      frames.unobserve(entry.target);
    });
  }, { rootMargin: '600px 300px' });
  clips.forEach(clip => frames.observe(clip));
  ['pointerover', 'pointerdown', 'focusin'].forEach(type => document.addEventListener(type, event => {
    const tabs = event.target.closest?.('[data-tab]')?.closest('[data-tabs]');
    if (tabs) tabs.querySelectorAll('video[data-poster]').forEach(frame);
  }, { passive: true }));

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData) {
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
      const shouldPlay = !document.hidden && onScreen.has(clip) && isCurrent(clip);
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
  clips.forEach(clip => observer.observe(clip));

  // Runs after the tab handler has moved is-active and the hidden flags. Capture phase,
  // because the mobile accordion stops the click before it bubbles up to the document.
  document.addEventListener('click', event => {
    if (event.target.closest('[data-tab]')) window.requestAnimationFrame(sync);
  }, true);
  document.addEventListener('visibilitychange', sync);
})();

// YouTube video: a still frame first. The player, which is heavy, loads on the first click.
document.querySelectorAll('[data-video-play]').forEach(link => {
  link.addEventListener('click', event => {
    if (event.metaKey || event.ctrlKey || event.shiftKey) return;
    event.preventDefault();
    const player = document.createElement('iframe');
    player.src = link.dataset.videoPlay;
    player.title = link.dataset.videoTitle;
    player.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
    player.referrerPolicy = 'strict-origin-when-cross-origin';
    player.allowFullscreen = true;
    link.replaceWith(player);
    player.focus();
  });
});
