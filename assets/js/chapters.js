/* Test layout of the DYN page: the bar shows which chapter is on screen. */
(() => {
  const bar = document.querySelector('[data-chapters]');
  if (!bar) return;
  const row = bar.querySelector('.chap-links');
  const links = [...row.querySelectorAll('a')];
  const chapters = links.map(link => document.querySelector(link.getAttribute('href')));
  let current = -1;

  const update = () => {
    const line = innerHeight * 0.35;
    let index = 0;
    chapters.forEach((chapter, i) => { if (chapter && chapter.getBoundingClientRect().top <= line) index = i; });
    if (index === current) return;
    current = index;
    links.forEach((link, i) => {
      link.classList.toggle('is-active', i === index);
      if (i === index) link.setAttribute('aria-current', 'true'); else link.removeAttribute('aria-current');
    });
    const link = links[index];
    row.scrollTo({ left: link.offsetLeft - (row.clientWidth - link.offsetWidth) / 2, behavior: 'smooth' });
  };

  let queued = false;
  addEventListener('scroll', () => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(() => { queued = false; update(); });
  }, { passive: true });
  addEventListener('resize', update);
  update();
})();
