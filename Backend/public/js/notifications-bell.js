(function () {
  const bell = document.getElementById('notifBell');
  if (!bell) return;

  const dd = document.getElementById('notifDropdown');
  const badge = document.getElementById('notifBadge');
  const list = document.getElementById('notifDdList');
  const readAllBtn = document.getElementById('notifReadAll');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) =>
    ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  function setBadge(n) {
    badge.hidden = n <= 0;
    badge.textContent = n > 9 ? '9+' : n;
  }

  async function load() {
    try {
      const res = await fetch('/notifications/latest', {
        headers: { Accept: 'application/json' }, credentials: 'same-origin',
      });
      if (!res.ok) return;
      const data = await res.json();
      setBadge(data.unread_count);

      list.innerHTML = data.items.length
        ? data.items.map((n) => `
            <a class="notif-dd-item ${n.is_read ? '' : 'unread'}" href="${esc(n.url)}">
              <div class="t">${esc(n.title)}</div>
              ${n.description ? `<div class="d">${esc(n.description)}</div>` : ''}
              <div class="m">${esc(n.time)}</div>
            </a>`).join('')
        : '<div class="notif-dd-empty">لا توجد إشعارات</div>';
    } catch (e) { /* تجاهل أخطاء الشبكة */ }
  }

  bell.addEventListener('click', (e) => {
    e.stopPropagation();
    const open = dd.hidden;
    dd.hidden = !open;
    bell.setAttribute('aria-expanded', String(open));
    if (open) load();
  });

  document.addEventListener('click', (e) => {
    if (!dd.hidden && !dd.contains(e.target)) {
      dd.hidden = true;
      bell.setAttribute('aria-expanded', 'false');
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') dd.hidden = true;
  });

  readAllBtn.addEventListener('click', async () => {
    const res = await fetch('/notifications/read-all', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      credentials: 'same-origin',
    });
    if (res.ok) load();
  });

  load();
  setInterval(load, 60000); // تحديث العدد كل دقيقة
})();
