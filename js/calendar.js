// Calendar window for every .date-box on the page.
// It fills the normal date input inside the box, so the form still sends YYYY-MM-DD.
// Without this file, the browser's own calendar is used.
{
  const FIRST_YEAR = 1920;
  const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July',
    'August', 'September', 'October', 'November', 'December'];

  const text = d => [String(d.getFullYear()).padStart(4, '0'),
    String(d.getMonth() + 1).padStart(2, '0'),
    String(d.getDate()).padStart(2, '0')].join('-');

  for (const box of document.querySelectorAll('.date-box')) {
    const input = box.querySelector('input');
    const open = box.querySelector('.cal-open');
    const cal = box.querySelector('.cal');
    const month = cal.querySelector('.cal-month');
    const year = cal.querySelector('.cal-year');
    const prev = cal.querySelector('.cal-prev');
    const next = cal.querySelector('.cal-next');
    const days = cal.querySelector('.cal-days');
    let view; // first day of the month on screen

    const today = () => { const n = new Date(); return new Date(n.getFullYear(), n.getMonth(), n.getDate()); };

    MONTHS.forEach((name, i) => month.add(new Option(name, i)));
    for (let y = today().getFullYear(); y >= FIRST_YEAR; y--) year.add(new Option(y, y));
    input.min = FIRST_YEAR + '-01-01';
    input.max = text(today());
    open.hidden = false;
    box.classList.add('ready');

    // Show the month that contains this date, never before FIRST_YEAR or after today
    function show(date) {
      const now = today();
      const last = new Date(now.getFullYear(), now.getMonth(), 1);
      const first = new Date(FIRST_YEAR, 0, 1);
      view = new Date(date.getFullYear(), date.getMonth(), 1);
      if (view > last) view = last;
      if (view < first) view = first;

      year.value = view.getFullYear();
      month.value = view.getMonth();
      for (const o of month.options) o.disabled = new Date(view.getFullYear(), o.value, 1) > last;
      prev.disabled = view <= first;
      next.disabled = view >= last;

      days.replaceChildren();
      for (let i = 0; i < 42; i++) {
        const d = new Date(view.getFullYear(), view.getMonth(), 1 - view.getDay() + i);
        const b = document.createElement('button');
        b.type = 'button';
        b.textContent = d.getDate();
        b.dataset.date = text(d);
        b.setAttribute('aria-label', `${d.getDate()} ${MONTHS[d.getMonth()]} ${d.getFullYear()}`);
        b.setAttribute('aria-pressed', text(d) === input.value);
        b.classList.toggle('other', d.getMonth() !== view.getMonth());
        b.classList.toggle('today', text(d) === text(now));
        b.disabled = d > now || d < first;
        days.append(b);
      }
    }

    function openCal() {
      const [y, m] = input.value.split('-').map(Number);
      show(y ? new Date(y, m - 1, 1) : today());
      cal.hidden = false;
      open.setAttribute('aria-expanded', 'true');
      cal.scrollIntoView({ block: 'nearest' });
      cal.focus({ preventScroll: true });
    }

    function closeCal(back) {
      cal.hidden = true;
      open.setAttribute('aria-expanded', 'false');
      if (back) open.focus({ preventScroll: true });
    }

    function choose(value) {
      input.value = value;
      input.dispatchEvent(new Event('input', { bubbles: true }));
      input.dispatchEvent(new Event('change', { bubbles: true }));
      closeCal(true);
    }

    open.addEventListener('click', () => cal.hidden ? openCal() : closeCal(true));
    prev.addEventListener('click', () => show(new Date(view.getFullYear(), view.getMonth() - 1, 1)));
    next.addEventListener('click', () => show(new Date(view.getFullYear(), view.getMonth() + 1, 1)));
    month.addEventListener('change', () => show(new Date(view.getFullYear(), month.value, 1)));
    year.addEventListener('change', () => show(new Date(year.value, view.getMonth(), 1)));
    days.addEventListener('click', e => { const b = e.target.closest('button'); if (b) choose(b.dataset.date); });
    cal.querySelector('.cal-clear').addEventListener('click', () => choose(''));
    cal.querySelector('.cal-today').addEventListener('click', () => choose(text(today())));

    // Arrow keys move between days
    days.addEventListener('keydown', e => {
      const step = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[e.key];
      if (!step || !e.target.dataset.date) return;
      e.preventDefault();
      const [y, m, d] = e.target.dataset.date.split('-').map(Number);
      const to = new Date(y, m - 1, d + step);
      if (to > today() || to < new Date(FIRST_YEAR, 0, 1)) return;
      if (to.getMonth() !== view.getMonth()) show(to);
      days.querySelector(`[data-date="${text(to)}"]`).focus();
    });

    // Keep the browser's own calendar closed
    input.addEventListener('click', e => e.preventDefault());
    input.addEventListener('keydown', e => {
      if (e.key === ' ' || e.key === 'F4' || (e.altKey && e.key === 'ArrowDown')) { e.preventDefault(); openCal(); }
    });

    // Close with Escape or a click outside
    box.addEventListener('keydown', e => { if (e.key === 'Escape' && !cal.hidden) closeCal(true); });
    document.addEventListener('pointerdown', e => { if (!cal.hidden && !box.contains(e.target)) closeCal(false); });
  }
}
