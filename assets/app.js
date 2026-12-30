// Loading spinner on form buttons and on links marked data-loading.
document.addEventListener('submit', e => e.target.querySelector('button')?.classList.add('loading'));
document.querySelectorAll('a[data-loading]').forEach(a => a.addEventListener('click', () => a.classList.add('loading')));
window.addEventListener('pageshow', () => document.querySelectorAll('.loading').forEach(x => x.classList.remove('loading')));

// Live booking status and alert count (customer side only).
const count = document.getElementById('alert-count');
async function refresh() {
  try {
    const res = await fetch('status.php', { cache: 'no-store' });
    if (!res.ok) return;
    const data = await res.json();
    count.textContent = data.unread;
    count.hidden = !data.unread;
    for (const [id, status] of Object.entries(data.bookings)) {
      const cell = document.querySelector(`[data-booking="${id}"] .badge`);
      if (cell && cell.textContent !== status) {
        cell.textContent = status;
        cell.className = 'badge badge-' + status.toLowerCase().replace(/ /g, '-');
      }
    }
  } catch (e) { /* try again on the next tick */ }
}
if (count) { refresh(); setInterval(refresh, 5000); }
