/* ТИХО — общий скрипт */
(() => {
  'use strict';

  /* корзина-счётчик (localStorage, без бэкенда) */
  const badge = document.querySelector('[data-cart]');
  const readCart = () => +(localStorage.getItem('tikho_cart') || 0);
  const paint = () => { if (badge) badge.textContent = readCart(); };
  paint();
  document.querySelectorAll('[data-add]').forEach(b => b.addEventListener('click', () => {
    localStorage.setItem('tikho_cart', String(readCart() + 1));
    paint();
    const old = b.textContent;
    b.textContent = 'Добавлено ✓';
    setTimeout(() => b.textContent = old, 1200);
  }));

  /* размер */
  const sizes = document.querySelector('[data-sizes]');
  if (sizes) sizes.addEventListener('click', e => {
    const b = e.target.closest('.size');
    if (!b) return;
    sizes.querySelectorAll('.size').forEach(s => s.setAttribute('aria-pressed', 'false'));
    b.setAttribute('aria-pressed', 'true');
  });

  /* меню */
  const burger = document.querySelector('[data-menu]');
  const nav = document.querySelector('.nav');
  if (burger && nav) burger.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', String(open));
  });

  /* появление */
  const rev = document.querySelectorAll('.rev');
  if (rev.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    rev.forEach(el => io.observe(el));
  } else rev.forEach(el => el.classList.add('in'));

  /* подписка */
  const sub = document.getElementById('sub');
  if (sub) sub.addEventListener('submit', e => {
    e.preventDefault();
    const m = document.getElementById('mail');
    if (!m.value.includes('@')) return m.focus();
    document.getElementById('subnote').textContent = 'Готово: письма придут на ' + m.value + '.';
    m.value = '';
  });

  /* форма без перезагрузки */
  document.querySelectorAll('form[data-ajax]').forEach(form => {
    form.addEventListener('submit', async e => {
      e.preventDefault();
      const errBox = form.querySelector('.err');
      const phone = form.querySelector('input[name=phone]');
      if (phone && phone.value.replace(/\D/g, '').length < 10) {
        if (errBox) errBox.textContent = 'Проверьте номер телефона';
        return phone.focus();
      }
      if (!form.checkValidity()) return form.reportValidity();
      const btn = form.querySelector('button[type=submit]');
      const label = btn.textContent;
      btn.disabled = true; btn.textContent = 'Отправляем…';
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' } });
        const data = await res.json();
        const box = document.getElementById('formMsg');
        if (box) { box.textContent = data.message || 'Готово.'; box.classList.add('on'); }
        if (res.ok) form.reset(); else if (errBox) errBox.textContent = data.message || 'Не вышло';
      } catch { if (errBox) errBox.textContent = 'Сеть недоступна — попробуйте ещё раз'; }
      finally { btn.disabled = false; btn.textContent = label; }
    });
  });
})();
