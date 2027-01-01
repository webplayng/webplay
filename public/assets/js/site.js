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
  /* Phone menu closes after a tap */
  const menu = $('menu');
  if (menu) menu.addEventListener('click', (event) => { if (event.target.closest('nav a')) menu.open = false; });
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
            const price = make('span', 'price', r.price);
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
