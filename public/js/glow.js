/* Tương tác của trang chủ, giao diện "Glow". Không cần thư viện ngoài. */
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const root = document.documentElement;
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Hiện dần khi cuộn tới, đếm số một lần
  const count = (el) => {
    const [, num, tail] = el.textContent.trim().match(/^(\d+)(.*)$/) || [];
    if (!num || calm) return;
    const start = performance.now();
    const tick = (t) => {
      const k = Math.min(Math.max(t - start, 0) / 1600, 1);
      el.textContent = Math.round(num * (1 - (1 - k) ** 3)) + tail;
      if (k < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const seen = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (!e.isIntersecting) return;
    seen.unobserve(e.target);
    e.target.classList.add('in');
    $$('[data-count]', e.target).forEach(count);
  }), { threshold: 0.12 });
  $$('.reveal, .split').forEach((el) => seen.observe(el));

  // Dự án: ảnh bên trái đổi theo mục đang đọc
  const items = $$('.item');
  const shots = $$('.show__screen img');
  const cap = $('.show__cap');
  let current = 0;
  const pick = (i) => {
    if (i === current) return;
    current = i;
    items.forEach((el, k) => el.classList.toggle('on', k === i));
    shots.forEach((el, k) => el.classList.toggle('on', k === i));
    cap.textContent = items[i].dataset.cap;
    $('.show__frame').style.setProperty('--tint', shots[i].dataset.tint);
  };

  // Mọi thứ phụ thuộc vị trí cuộn chạy chung một khung hình
  const sections = $$('main section[id]');
  const links = $$('#menu a');
  const box = $('.studio__box');
  const drift = $$('[data-speed]');
  const update = () => {
    const y = scrollY;
    const vh = innerHeight;
    root.style.setProperty('--p', y / Math.max(1, root.scrollHeight - vh));
    root.classList.toggle('is-scrolled', y > 40);

    let id = sections.filter((s) => s.getBoundingClientRect().top <= vh * 0.45).pop()?.id;
    if (id === 'services') id = 'studio';
    links.forEach((a) => {
      if (a.hash === '#' + id) a.setAttribute('aria-current', 'true');
      else a.removeAttribute('aria-current');
    });

    const mid = items.findIndex((el) => el.getBoundingClientRect().bottom > vh * 0.5);
    if (items.length) pick(mid < 0 ? items.length - 1 : mid);

    if (!calm) {
      // Khung Studio mở hết khi mép trên còn cách đỉnh màn hình 10%
      const k = (vh - box.getBoundingClientRect().top) / (vh * 0.9);
      box.style.setProperty('--k', Math.min(Math.max(k, 0), 1).toFixed(3));
      // Vật thể trôi theo khoảng cách từ tâm khung chứa tới giữa màn hình
      drift.forEach((el) => {
        const r = el.parentElement.getBoundingClientRect();
        el.style.setProperty('--py', ((r.top + r.height / 2 - vh / 2) * el.dataset.speed).toFixed(1) + 'px');
      });
    }
  };
  let queued = false;
  const queue = () => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(() => { queued = false; update(); });
  };
  addEventListener('scroll', queue, { passive: true });
  addEventListener('resize', queue);
  update();

  // Hiệu ứng theo chuột: con trỏ riêng, vật thể mở đầu, ảnh chân dung nghiêng, ảnh xem nhanh
  if (!calm && matchMedia('(hover: hover) and (pointer: fine)').matches) {
    root.classList.add('has-cur');
    const hero = $('.hero');
    const dot = $('.cur');
    const ring = $('.ring');
    const peek = $('.peek');
    const at = { x: 0, y: 0, rx: 0, ry: 0, live: false, on: false };
    const place = (el, x, y) => { el.style.translate = `${x}px ${y}px`; };
    // Vòng ngoài đuổi theo, mỗi khung hình rút 18% khoảng cách
    const chase = () => {
      at.rx += (at.x - at.rx) * 0.18;
      at.ry += (at.y - at.ry) * 0.18;
      at.live = Math.hypot(at.x - at.rx, at.y - at.ry) > 0.1;
      place(ring, at.rx, at.ry);
      if (at.live) requestAnimationFrame(chase);
    };
    const show = (on) => { at.on = on; dot.classList.toggle('off', !on); ring.classList.toggle('off', !on); };
    addEventListener('pointermove', (e) => {
      if (e.pointerType === 'touch') return;
      at.x = e.clientX;
      at.y = e.clientY;
      if (!at.on) { at.rx = at.x; at.ry = at.y; show(true); }
      place(dot, at.x, at.y);
      // Sát mép phải thì ảnh lật sang trái, sát mép trên dưới thì dừng lại trong màn hình
      place(peek, at.x + (at.x + 330 > innerWidth ? -170 : 170), Math.min(Math.max(at.y, 140), innerHeight - 140));
      ring.classList.toggle('big', !!e.target.closest?.('.folder'));
      if (scrollY < innerHeight) {
        hero.style.setProperty('--mx', (at.x / innerWidth * 2 - 1).toFixed(3));
        hero.style.setProperty('--my', (at.y / innerHeight * 2 - 1).toFixed(3));
      }
      if (!at.live) { at.live = true; requestAnimationFrame(chase); }
    }, { passive: true });
    root.addEventListener('pointerleave', () => show(false));

    const frame = $('.frame');
    const card = $('.portrait');
    frame.addEventListener('pointermove', (e) => {
      const r = frame.getBoundingClientRect();
      card.style.setProperty('--tx', ((e.clientX - r.left) / r.width - 0.5) * 12 + 'deg');
      card.style.setProperty('--ty', ((e.clientY - r.top) / r.height - 0.5) * -10 + 'deg');
    });
    frame.addEventListener('pointerleave', () => { card.style.setProperty('--tx', '0deg'); card.style.setProperty('--ty', '0deg'); });

    const pics = $$('img', peek);
    $$('.svc__list li').forEach((row, i) => {
      row.addEventListener('pointerenter', () => { $$('img', peek).forEach((p) => p.classList.toggle('on', p === pics[i])); peek.classList.remove('sq'); peek.classList.add('on'); });
      row.addEventListener('pointerleave', () => peek.classList.remove('on'));
    });

    // Danh sách dự án: ảnh chỉ tải khi rê tới, tải sẵn dòng trên và dòng dưới
    const cache = new Map();
    const thumb = (row) => {
      const src = row?.dataset.thumb;
      if (!src) return null;
      if (!cache.has(src)) {
        const img = new Image();
        img.alt = '';
        img.src = src;
        peek.append(img);
        cache.set(src, img);
      }
      return cache.get(src);
    };
    let hovered = null;
    $$('.files li').forEach((row) => {
      row.addEventListener('pointerenter', (e) => {
        if (e.pointerType === 'touch') return;
        hovered = row;
        const img = thumb(row);
        img.decode().then(() => {
          if (hovered !== row) return;
          $$('img', peek).forEach((p) => p.classList.toggle('on', p === img));
          peek.classList.add('sq', 'on');
        }).catch(() => { if (hovered === row) peek.classList.remove('on'); });
        thumb(row.previousElementSibling);
        thumb(row.nextElementSibling);
      });
      row.addEventListener('pointerleave', () => { hovered = null; peek.classList.remove('on'); });
    });
  }

  // Tab dùng chung cho chuyên môn và thư mục, có phím mũi tên
  const tabs = (list, onPick, byHover = false) => {
    const btns = $$('[role="tab"]', list);
    const select = (btn) => {
      btns.forEach((b) => { b.setAttribute('aria-selected', b === btn); b.tabIndex = b === btn ? 0 : -1; });
      onPick(btn, btns);
    };
    btns.forEach((b, i) => {
      b.addEventListener('click', () => select(b));
      if (byHover) b.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse' && b.tabIndex) select(b); });
      b.addEventListener('keydown', (e) => {
        const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (!step) return;
        e.preventDefault();
        const next = btns[(i + step + btns.length) % btns.length];
        next.focus();
        select(next);
      });
    });
  };
  tabs($('.tabs'), (btn) => {
    const panel = $('#tabpanel');
    panel.setAttribute('aria-labelledby', btn.id);
    $('b', panel).textContent = btn.dataset.title;
    // Thay thẻ p để animation hiện chữ chạy lại
    const text = document.createElement('p');
    text.textContent = btn.dataset.text;
    $('p', panel).replaceWith(text);
  }, true);
  tabs($('.folders'), (btn, btns) => btns.forEach((b) => {
    const files = document.getElementById(b.getAttribute('aria-controls'));
    files.hidden = b !== btn;
    if (b === btn) files.classList.add('in');
  }));

  // Menu trên màn hình hẹp
  const burger = $('.burger');
  const menu = $('#menu');
  const toggle = (open) => {
    menu.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open);
    burger.setAttribute('aria-label', open ? burger.dataset.close : burger.dataset.open);
  };
  burger.addEventListener('click', () => toggle(!menu.classList.contains('open')));
  menu.addEventListener('click', (e) => { if (e.target.closest('a')) toggle(false); });
  addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('open')) { toggle(false); burger.focus(); }
  });

  // Sao chép email
  const mail = $('.mail');
  const mark = $('i', mail);
  // Trang chạy http:// (máy local) không có navigator.clipboard
  const copyOld = (text) => {
    const area = document.createElement('textarea');
    area.value = text;
    area.style.cssText = 'position:fixed;top:0;opacity:0';
    document.body.append(area);
    area.select();
    const ok = document.execCommand('copy');
    area.remove();
    mail.focus({ preventScroll: true });
    return ok;
  };
  mail.addEventListener('click', async () => {
    try {
      if (navigator.clipboard) await navigator.clipboard.writeText(mail.dataset.copy);
      else if (!copyOld(mail.dataset.copy)) throw new Error('copy');
      mark.textContent = mail.dataset.done;
      mail.classList.add('done');
    } catch {
      location.href = 'mailto:' + mail.dataset.copy;
      return;
    }
    setTimeout(() => { mark.textContent = 'COPY'; mail.classList.remove('done'); }, 1800);
  });

  // Biểu mẫu liên hệ. Máy chủ chưa gửi được thì mời gửi qua email với nội dung đã soạn.
  const form = $('.write');
  const note = $('.write__status', form);
  form.addEventListener('input', (e) => e.target.removeAttribute('aria-invalid'));
  // Bấm đặt gói thì điền sẵn lời nhắn, không ghi đè nội dung khách tự viết
  const packs = $$('[data-pack]');
  packs.forEach((a) => a.addEventListener('click', () => {
    const { message } = form.elements;
    if (message.value.trim() && !packs.some((p) => p.dataset.pack === message.value)) return;
    message.value = a.dataset.pack;
    message.removeAttribute('aria-invalid');
  }));
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const send = $('button', form);
    const data = new FormData(form);
    send.disabled = true;
    note.className = 'write__status';
    note.textContent = form.dataset.sending;
    try {
      const res = await fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
      if (res.status === 422) {
        const { errors } = await res.json();
        const bad = Object.keys(errors).map((k) => form.elements[k]).filter(Boolean);
        bad.forEach((el) => el.setAttribute('aria-invalid', 'true'));
        note.classList.add('bad');
        note.textContent = form.dataset.invalid;
        bad[0]?.focus();
        return;
      }
      if (!res.ok) throw new Error(res.status);
      form.reset();
      $$('[aria-invalid]', form).forEach((el) => el.removeAttribute('aria-invalid'));
      note.classList.add('ok');
      note.textContent = form.dataset.ok;
    } catch {
      const body = ['name', 'company', 'email', 'phone', 'message'].map((k) => data.get(k)).filter(Boolean).join('\n');
      const link = document.createElement('a');
      link.href = `mailto:${form.dataset.to}?subject=${encodeURIComponent('Portfolio — ' + data.get('name'))}&body=${encodeURIComponent(body)}`;
      link.textContent = form.dataset.mail;
      note.classList.add('bad');
      note.replaceChildren(form.dataset.error + ' ', link);
    } finally {
      send.disabled = false;
    }
  });
})();
