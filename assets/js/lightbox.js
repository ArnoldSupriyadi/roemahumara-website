/* Photo pop-up: click a [data-lightbox] photo, then swipe, drag,
   use the arrow buttons, or press the arrow keys to move between photos. */
(() => {
  const links = [...document.querySelectorAll('[data-lightbox]')];
  if (!links.length || !window.HTMLDialogElement) return; // links still open the photo file

  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const icon = d => `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${d}"/></svg>`;

  const box = document.createElement('dialog');
  box.className = 'lightbox';
  box.setAttribute('aria-label', 'Photo viewer');
  box.innerHTML = `
    <div class="lightbox__track" tabindex="-1"></div>
    <span class="lightbox__count" aria-live="polite"></span>
    <button type="button" class="lightbox__btn lightbox__close" aria-label="Close">${icon('M6 6l12 12M18 6L6 18')}</button>
    <button type="button" class="lightbox__btn lightbox__prev" aria-label="Previous photo">${icon('M15 5l-7 7 7 7')}</button>
    <button type="button" class="lightbox__btn lightbox__next" aria-label="Next photo">${icon('M9 5l7 7-7 7')}</button>`;

  const track = box.querySelector('.lightbox__track');
  const count = box.querySelector('.lightbox__count');
  const imgs = links.map(a => {
    const slide = document.createElement('div');
    const img = document.createElement('img');
    slide.className = 'lightbox__slide';
    img.alt = a.querySelector('img').alt;
    img.draggable = false;
    slide.append(img);
    track.append(slide);
    return img;
  });
  document.body.append(box);

  let current = 0;
  let startX = null, startLeft = 0, dragged = false; // mouse drag state

  const load = i => { if (imgs[i] && !imgs[i].src) imgs[i].src = links[i].href; };
  const show = i => {
    current = i;
    [i, i - 1, i + 1].forEach(load);
    count.textContent = `${i + 1} / ${imgs.length}`;
  };
  // Arrows wrap around: after the last photo comes the first
  const go = (i, smooth = true) => {
    const n = (i + imgs.length) % imgs.length;
    const jump = Math.abs(n - current) > 1;
    show(n);
    track.scrollTo({ left: n * track.clientWidth, behavior: smooth && !jump && !reduced.matches ? 'smooth' : 'instant' });
  };

  links.forEach((a, i) => a.addEventListener('click', e => {
    if (e.ctrlKey || e.metaKey || e.shiftKey) return;
    e.preventDefault();
    box.showModal();
    document.documentElement.classList.add('lightbox-open');
    go(i, false);
  }));

  box.querySelector('.lightbox__close').addEventListener('click', () => box.close());
  box.querySelector('.lightbox__prev').addEventListener('click', () => go(current - 1));
  box.querySelector('.lightbox__next').addEventListener('click', () => go(current + 1));
  box.addEventListener('close', () => {
    document.documentElement.classList.remove('lightbox-open');
    links[current].focus({ preventScroll: true });
  });
  box.addEventListener('keydown', e => {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    e.preventDefault();
    go(current + (e.key === 'ArrowRight' ? 1 : -1));
  });

  // Touch swipe is native scrolling; update the counter once it settles
  let timer;
  track.addEventListener('scroll', () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
      if (box.open && startX === null) show(Math.round(track.scrollLeft / track.clientWidth));
    }, 120);
  });
  window.addEventListener('resize', () => { if (box.open) go(current, false); });

  // Mouse drag on desktop; a plain click outside the photo closes the pop-up
  track.addEventListener('pointerdown', e => {
    dragged = false;
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    startX = e.clientX;
    startLeft = track.scrollLeft;
  });
  window.addEventListener('pointermove', e => {
    if (startX === null) return;
    const dx = e.clientX - startX;
    if (Math.abs(dx) > 5) { dragged = true; track.classList.add('is-dragging'); }
    if (dragged) track.scrollLeft = startLeft - dx;
  });
  const drop = e => {
    if (startX === null) return;
    const dx = e.clientX - startX;
    startX = null;
    if (!dragged) return;
    const step = Math.abs(dx) > 60 ? (dx < 0 ? 1 : -1) : 0;
    go(Math.min(Math.max(current + step, 0), imgs.length - 1));
    setTimeout(() => track.classList.remove('is-dragging'), reduced.matches ? 0 : 450);
  };
  window.addEventListener('pointerup', drop);
  window.addEventListener('pointercancel', drop);
  track.addEventListener('click', e => { if (!dragged && e.target.tagName !== 'IMG') box.close(); });
})();
