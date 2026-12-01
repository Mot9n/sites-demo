/* ГАРАЖ 47 — общий скрипт */
(() => {
  'use strict';

  /* мобильное меню */
  const burger = document.querySelector('[data-menu]');
  const nav = document.querySelector('.nav');
  if (burger && nav) {
    burger.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      burger.setAttribute('aria-expanded', String(open));
    });
  }

  /* появление блоков */
  const rev = document.querySelectorAll('.rev');
  if (rev.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => {
      es.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    rev.forEach(el => io.observe(el));
  } else rev.forEach(el => el.classList.add('in'));

  /* счётчики */
  document.querySelectorAll('[data-count]').forEach(el => {
    const to = parseFloat(el.dataset.count);
    const suffix = el.dataset.suffix || '';
    if (!isFinite(to)) return;
    const start = performance.now(), dur = 1100;
    const step = t => {
      const p = Math.min(1, (t - start) / dur);
      const val = Math.round(to * (1 - Math.pow(1 - p, 3)));
      el.textContent = val + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });

  /* выбор окна при записи */
  const slots = document.querySelector('[data-slots]');
  if (slots) {
    slots.addEventListener('click', e => {
      const b = e.target.closest('.slot');
      if (!b) return;
      const on = b.getAttribute('aria-pressed') === 'true';
      slots.querySelectorAll('.slot').forEach(s => s.setAttribute('aria-pressed', 'false'));
      b.setAttribute('aria-pressed', String(!on));
      const hidden = document.querySelector('#slot');
      if (hidden) hidden.value = on ? '' : b.textContent.trim();
    });
  }

  /* отправка формы без перезагрузки */
  document.querySelectorAll('form[data-ajax]').forEach(form => {
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const errBox = form.querySelector('.err');
      const phone = form.querySelector('input[name=phone]');
      if (phone && phone.value.replace(/\D/g, '').length < 10) {
        if (errBox) errBox.textContent = 'Проверьте номер телефона';
        phone.focus();
        return;
      }
      if (!form.checkValidity()) { form.reportValidity(); return; }
      const btn = form.querySelector('button[type=submit]');
      const label = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Отправляем…';
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' } });
        const data = await res.json();
        const box = document.querySelector('#formMsg');
        if (box) {
          box.textContent = data.message || 'Готово.';
          box.classList.add('on');
        }
        if (res.ok) form.reset();
        else if (errBox) errBox.textContent = data.message || 'Не вышло, попробуйте ещё раз';
      } catch {
        if (errBox) errBox.textContent = 'Сеть недоступна — попробуйте ещё раз';
      } finally {
        btn.disabled = false;
        btn.textContent = label;
      }
    });
  });
})();
