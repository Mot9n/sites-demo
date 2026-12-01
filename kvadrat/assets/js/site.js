/* КВАДРАТ — общий скрипт */
(() => {
  'use strict';

  const burger = document.querySelector('[data-menu]');
  const nav = document.querySelector('.nav');
  if (burger && nav) burger.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    burger.setAttribute('aria-expanded', String(open));
  });

  const rev = document.querySelectorAll('.rev');
  if (rev.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    rev.forEach(el => io.observe(el));
  } else rev.forEach(el => el.classList.add('in'));

  const cost = document.getElementById('cost');
  const years = document.getElementById('years');
  if (cost && years) {
    const fmt = n => n.toLocaleString('ru-RU') + ' ₽';
    const calc = () => {
      const p = +cost.value, n = +years.value * 12, r = 0.046 / 12;
      const pay = (p * 0.8) * r / (1 - Math.pow(1 + r, -n));
      document.getElementById('monthly').firstChild.textContent = fmt(Math.round(pay / 100) * 100) + ' ';
      document.getElementById('costOut').textContent = fmt(+cost.value);
      document.getElementById('yearsOut').textContent = years.value + ' лет';
    };
    cost.addEventListener('input', calc);
    years.addEventListener('input', calc);
    calc();
  }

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
