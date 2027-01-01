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

  /* Hosting plan picker */
  for (const radio of document.querySelectorAll('input[name=plan]')) {
    const show = () => {
      for (const d of document.querySelectorAll('.detail')) d.classList.toggle('on', d.id === 'plan-' + radio.value);
    };
    radio.onchange = show;
    if (radio.checked) show(); // browsers may restore an earlier choice
  }

  /* Order buttons fill in the contact form */
  const form = $('enquiry');
  document.addEventListener('click', (event) => {
    const focus = event.target.closest('[data-focus]');
    if (focus) {
      event.preventDefault();
      $(focus.dataset.focus).focus();
      $('find').scrollIntoView();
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

  /* Phone bar: highlight the part of the page on screen */
  const tabs = [...document.querySelectorAll('.dock a')];
  const sections = [...document.querySelectorAll('[data-tab]')];
  const watch = new IntersectionObserver(() => {
    const line = innerHeight * 0.45;
    const here = scrollY < 120 ? null : sections.filter((s) => s.getBoundingClientRect().top <= line).pop();
    for (const t of tabs) t.classList.toggle('on', t.dataset.for === (here ? here.dataset.tab : 'top'));
  }, { threshold: [0, 0.1, 0.25, 0.5, 0.75, 1], rootMargin: '0px 0px -55% 0px' });
  sections.forEach((s) => watch.observe(s));
  watch.observe(document.querySelector('.hero'));
})();
