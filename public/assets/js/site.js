(() => {
  const $ = (id) => document.getElementById(id);
  const make = (tag, cls, text) => {
    const el = document.createElement(tag);
    if (cls) el.className = cls;
    if (text) el.textContent = text;
    return el;
  };
  const root = document.documentElement;

  /* Dark mode */
  const themeButton = $('theme');
  if (themeButton) {
    const label = () => { themeButton.lastElementChild.textContent = root.dataset.theme === 'dark' ? 'Light mode' : 'Dark mode'; };
    themeButton.hidden = false;
    label();
    themeButton.onclick = () => {
      root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem('theme', root.dataset.theme); } catch (e) {}
      label();
    };
  }
  /* The menu bar gets a soft shadow once the page moves under it */
  const bar = $('bar');
  if (bar) {
    const lift = () => bar.classList.toggle('stuck', scrollY > 8);
    addEventListener('scroll', lift, { passive: true });
    lift();

    /* Dropdowns open on hover (in the CSS), and by click, tap or keyboard here */
    const drops = [...bar.querySelectorAll('.drop')];
    const open = (chosen) => {
      for (const d of drops) {
        d.classList.toggle('open', d === chosen);
        d.firstElementChild.setAttribute('aria-expanded', d === chosen);
      }
    };
    for (const d of drops) {
      d.firstElementChild.onclick = () => open(d.classList.contains('open') ? null : d);
      d.onmouseleave = () => { if (d.classList.contains('open')) { open(null); d.firstElementChild.blur(); } };
      d.addEventListener('focusout', (event) => { if (!d.contains(event.relatedTarget)) open(null); });
    }
    bar.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return;
      const d = drops.find((x) => x.classList.contains('open'));
      if (d) { open(null); d.firstElementChild.focus(); }
      $('menu').open = false;
    });
    document.addEventListener('click', (event) => {
      if (!event.target.closest('.drop') || event.target.closest('.panel a')) open(null);
      if (!event.target.closest('#menu') || event.target.closest('#menu a:not([data-currency-pick])')) $('menu').open = false;
    });
  }

  /* WhatsApp: the button opens a small card. Without JavaScript it goes straight to the chat. */
  const wa = $('wa');
  if (wa) {
    const card = $('wa-card'), button = $('wa-btn');
    const show = (on) => { card.hidden = !on; button.setAttribute('aria-expanded', on); };
    button.setAttribute('role', 'button');
    show(false);
    button.onclick = (event) => { event.preventDefault(); show(card.hidden); };
    button.onkeydown = (event) => { if (event.key === ' ') { event.preventDefault(); show(card.hidden); } };
    document.addEventListener('click', (event) => { if (!wa.contains(event.target)) show(false); });
    wa.addEventListener('keydown', (event) => { if (event.key === 'Escape') { show(false); button.focus(); } });
  }

  /* NGN / USD switch. Both prices are in the page, so nothing has to load again. */
  const picks = document.querySelectorAll('[data-currency-pick]');
  for (const pick of picks) {
    pick.onclick = (event) => {
      event.preventDefault();
      const chosen = pick.dataset.currencyPick;
      root.dataset.currency = chosen;
      document.cookie = 'currency=' + chosen + ';path=/;max-age=31536000;samesite=lax';
      for (const p of picks) {
        if (p.dataset.currencyPick === chosen) p.setAttribute('aria-current', 'true'); else p.removeAttribute('aria-current');
      }
    };
  }

  /* Newsletter */
  const news = $('news');
  if (news) {
    news.noValidate = true;
    news.onsubmit = async (event) => {
      event.preventDefault();
      const note = $('news-note'), button = news.querySelector('button');
      button.disabled = true;
      let error;
      try {
        const reply = await fetch('/newsletter', { method: 'POST', body: new FormData(news), headers: { Accept: 'application/json' } });
        error = (await reply.json()).error;
      } catch (e) {
        error = 'That did not send. Check your connection and try again.';
      }
      button.disabled = false;
      note.textContent = error || 'Thank you. You are on the list.';
      if (error) $('news-email').focus(); else news.reset();
    };
  }
  if (!$('finder')) return;

  /* Domain search. The rows match app/views/domain-results.php. */
  const box = $('domain-box'), results = $('results');
  const stateText = { available: 'Available', taken: 'Already taken', unknown: 'Could not check just now' };
  const problem = (text) => results.replaceChildren(make('p', 'note bad', text));
  let latest = 0;

  $('finder').onsubmit = async (event) => {
    event.preventDefault();
    const turn = ++latest;
    $('exts').hidden = true;
    results.replaceChildren(make('p', 'note busy', 'Checking who owns it…'));
    try {
      const reply = await fetch('/api/domains?domain=' + encodeURIComponent(box.value), { headers: { Accept: 'application/json' } });
      const data = await reply.json();
      if (turn !== latest) return; // a newer search has started
      if (data.error) return problem(data.error);
      const list = make('ul', 'rows');
      for (const r of data.results) {
        const row = make('li', r.status), what = make('span', 'what');
        what.append(make('b', '', r.domain), make('span', 'state', stateText[r.status]));
        row.append(what);
        if (r.status !== 'taken') {
          if (r.price) {
            const price = make('span', 'price');
            price.append(make('span', 'ngn', r.price.ngn), make('span', 'usd', r.price.usd));
            price.append(make('small', '', '/year'));
            row.append(price);
          }
          const link = make('a', 'btn small', r.status === 'available' ? 'Get it' : 'Ask us');
          link.href = '/?need=domain&for=' + encodeURIComponent(r.domain) + '#contact';
          link.dataset.need = 'domain';
          link.dataset.domain = r.domain;
          row.append(link);
        }
        list.append(row);
      }
      results.replaceChildren(list);
    } catch (e) {
      if (turn === latest) problem('We could not reach the search. Check your connection and try again.');
    }
  };

  /* Order buttons fill in the contact form */
  const form = $('enquiry');
  document.addEventListener('click', (event) => {
    const focus = event.target.closest('[data-focus]');
    if (focus) {
      event.preventDefault();
      scrollTo({ top: 0 });
      $(focus.dataset.focus).focus({ preventScroll: true });
    }
    const link = event.target.closest('[data-need]');
    if (!link || event.ctrlKey || event.metaKey) return;
    event.preventDefault();
    form.hidden = false;
    $('sent').hidden = true;
    $('interest').value = link.dataset.need;
    if (link.dataset.domain) $('domain').value = link.dataset.domain;
    $('contact').scrollIntoView();
    $('name').focus({ preventScroll: true });
  });

  /* Contact form */
  form.noValidate = true; // the server's messages are clearer than the browser's
  form.onsubmit = async (event) => {
    event.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;
    button.textContent = 'Sending…';
    let errors;
    try {
      const reply = await fetch('/', { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
      errors = (await reply.json()).errors;
    } catch (e) {
      errors = { form: 'Your message was not sent. Check your connection and try again.' };
    }
    button.disabled = false;
    button.textContent = 'Send message';
    for (const small of form.querySelectorAll('[id^=error-]')) {
      const key = small.id.slice(6), text = errors[key] || '';
      small.textContent = text;
      if (key === 'form') small.hidden = !text;
      else $(key).toggleAttribute('aria-invalid', false), text && $(key).setAttribute('aria-invalid', 'true');
    }
    const first = form.querySelector('[aria-invalid]');
    if (first) return first.focus();
    if (Object.keys(errors).length) return;
    form.reset();
    form.hidden = true;
    $('sent').hidden = false;
    $('sent').focus();
  };
})();
