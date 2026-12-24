(() => {
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Đèn sân khấu xoay theo con trỏ
  const hero = $('.hero');
  if (!calm) {
    hero.addEventListener('pointermove', (e) => {
      const aim = (0.5 - e.clientX / innerWidth) * 22;
      $('.beams').style.setProperty('--aim', `${aim.toFixed(1)}deg`);
    });
  }

  // Hiện dần khi cuộn
  const seen = new IntersectionObserver((entries) => entries.forEach((en) => {
    if (en.isIntersecting) { en.target.classList.add('is-in'); seen.unobserve(en.target); }
  }), { rootMargin: '0px 0px -8% 0px' });
  $$('.reveal').forEach((el) => seen.observe(el));

  // Đánh dấu mục đang xem trên menu
  const links = $$('.top__nav a');
  const spy = new IntersectionObserver((entries) => entries.forEach((en) => {
    const link = links.find((a) => a.hash === `#${en.target.id}`);
    link?.classList.toggle('is-on', en.isIntersecting);
  }), { rootMargin: '-45% 0px -50% 0px' });
  $$('main > section').forEach((sec) => spy.observe(sec));

  // Lọc và rút gọn danh sách dự án
  const cues = $$('.cue');
  const more = $('.more');
  const limit = Number($('.cues').dataset.visible);
  let type = 'all';
  let expanded = false;
  const render = () => {
    let shown = 0;
    cues.forEach((cue) => {
      const match = type === 'all' || cue.dataset.type === type;
      cue.hidden = !match || (type === 'all' && !expanded && shown >= limit);
      if (match) shown++;
    });
    more.hidden = type !== 'all' || expanded || cues.length <= limit;
  };
  const filters = $$('.filters button');
  filters.forEach((btn) => btn.addEventListener('click', () => {
    type = btn.dataset.type;
    filters.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
    render();
    const first = cues.find((c) => !c.hidden);
    if (first) preview(first);
  }));
  more.addEventListener('click', () => {
    expanded = true;
    render();
    $('.cue__btn', cues[limit])?.focus({ preventScroll: true });
  });

  const monitor = $('.monitor img');
  function preview(cue) { monitor.src = $('img', cue).src; }
  cues.forEach((cue) => {
    cue.addEventListener('pointerenter', () => preview(cue));
    cue.addEventListener('focusin', () => preview(cue));
  });

  // Hộp xem dự án
  const viewer = $('.viewer');
  const img = $('.viewer__img');
  const prev = $('.viewer__prev');
  const next = $('.viewer__next');
  let album = [];
  let at = 0;
  const show = (i) => { at = (i + album.length) % album.length; img.src = album[at]; };
  $$('.cue__btn').forEach((btn) => btn.addEventListener('click', () => {
    const { title, text, link } = btn.dataset;
    album = JSON.parse(btn.dataset.album);
    img.alt = title;
    $('#viewer-title').textContent = title;
    $('.viewer__text').textContent = text;
    const a = $('.viewer__link');
    a.style.display = link ? '' : 'none';
    if (link) a.href = link; else a.removeAttribute('href');
    prev.hidden = next.hidden = album.length < 2;
    show(0);
    viewer.showModal();
  }));
  prev.addEventListener('click', () => show(at - 1));
  next.addEventListener('click', () => show(at + 1));
  $('.viewer__close').addEventListener('click', () => viewer.close());
  viewer.addEventListener('click', (e) => { if (e.target === viewer) viewer.close(); });
  viewer.addEventListener('keydown', (e) => {
    if (album.length < 2) return;
    if (e.key === 'ArrowLeft') show(at - 1);
    if (e.key === 'ArrowRight') show(at + 1);
  });

  // Gửi form liên hệ
  const form = $('.form');
  const status = $('.form__status');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = $('button', form);
    btn.disabled = true;
    status.textContent = form.dataset.sending;
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error(res.status);
      form.reset();
      status.textContent = form.dataset.ok;
    } catch {
      status.textContent = form.dataset.error;
    } finally {
      btn.disabled = false;
    }
  });

  render();
})();
