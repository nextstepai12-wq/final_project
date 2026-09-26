<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>إشعارات الجامعة — لوحة تحكم NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/dashboardcss/admin-shell.css') }}" rel="stylesheet">
<link href="{{ asset('css/dashboardcss/notifications.css') }}" rel="stylesheet">

<style>
  .notif-modal-overlay{
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, .55);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 20px;
  }
  .notif-modal-overlay.open{
    display: flex;
  }
  .notif-modal{
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 460px;
    max-height: 85vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,.25);
    animation: notifModalIn .18s ease-out;
  }
  @keyframes notifModalIn{
    from{ opacity: 0; transform: translateY(10px) scale(.98); }
    to{ opacity: 1; transform: translateY(0) scale(1); }
  }
  .notif-modal-head{
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 20px;
    border-bottom: 1px solid #eef0f4;
    position: sticky;
    top: 0;
    background: #fff;
  }
  .notif-modal-head h4{
    margin: 0;
    font-size: 17px;
  }
  .notif-modal-close{
    background: none;
    border: none;
    cursor: pointer;
    padding: 6px;
    border-radius: 8px;
    display: flex;
    color: #6b7280;
  }
  .notif-modal-close:hover{
    background: #f3f4f6;
    color: #111827;
  }
  .notif-modal-body{
    padding: 8px 20px 20px;
  }
</style>
</head>
<body data-page="notifications">

<!-- ======================= TOP BAR (يتبنى من admin-shell.js) ======================= -->
<header class="admin-topbar" id="adminTopbar"></header>

<!-- ======================= LAYOUT ======================= -->
<div class="admin-layout">

  <!-- السايد بار يتبنى من admin-shell.js (نفس باقي الصفحات) -->
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <!-- ======================= NOTIFICATIONS (CONTENT) ======================= -->
  <main class="admin-main admin-main-content">
    <div class="notif-wrap">
      <div class="notif-inner">

        <div class="notif-head">
          <span class="notif-eyebrow">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            مركز إشعارات الجامعة
          </span>
          <h1>الإشعارات</h1>
          <p>كل التحديثات المتعلقة بطلابكم، تذاكر الدعم الفني، البرامج الأكاديمية، والاشتراك بمكان واحد</p>
        </div>

        <!-- Controls row -->
        <div class="notif-controls-row">
          <div class="notif-tabs" role="tablist">
            <button class="notif-tab active" data-filter="all" type="button">الكل <span class="tab-count">12</span></button>
            <button class="notif-tab" data-filter="unread" type="button">غير مقروءة <span class="tab-count">5</span></button>
            <button class="notif-tab" data-filter="tickets" type="button">الدعم الفني</button>
            <button class="notif-tab" data-filter="programs" type="button">البرامج الأكاديمية</button>
            <button class="notif-tab" data-filter="system" type="button">النظام</button>
          </div>
          <div class="notif-actions">
            <button class="btn-notif-manage" id="btnManageNotifications" type="button"
                    onclick="openNotifPrefsModal()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
              </svg>
              إدارة الإشعارات
            </button>

            <button class="btn-mark-read" id="btnMarkRead" type="button">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6L9 17l-5-5"/></svg>
              تحديد الكل كمقروء
            </button>
          </div>
        </div>

        <!-- Day filter row -->
        <div class="notif-day-filter" id="notifDayFilter" role="tablist">
          <button class="day-filter-btn active" data-day="today" type="button">اليوم</button>
          <button class="day-filter-btn" data-day="yesterday" type="button">أمس</button>
          <button class="day-filter-btn" data-day="lastweek" type="button">الأسبوع الماضي</button>
        </div>

        <!-- Main layout -->
        <div class="notif-layout">

          <!-- Left: quick stats -->
          <div class="notif-stats">
            <div class="stat-card">
              <div class="stat-value" id="unreadCount">5</div>
              <div class="stat-label">إشعارات غير مقروءة</div>
            </div>
            <div class="stat-card">
              <div class="stat-value">12</div>
              <div class="stat-label">إشعارات هذا الأسبوع</div>
            </div>
            <button class="btn-notif-settings" type="button" onclick="openNotifPrefsModal()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
              تفضيلات الإشعارات
            </button>
          </div>

          <!-- Center: notification list (يتبنى ديناميكياً من loadNotifications) -->
          <div class="notif-list-wrap"></div>

          <div class="notif-load-more-wrap">
            <button class="btn-load-more" id="btnLoadMore" type="button">تحميل إشعارات أقدم</button>
          </div>

        </div>

      </div>
    </div>
  </main>
  <!-- ======================= END NOTIFICATIONS ======================= -->

</div>
<!-- ======================= END PAGE LAYOUT ======================= -->

<!-- ======================= NOTIF PREFS MODAL ======================= -->
<div class="notif-modal-overlay" id="notifPrefsOverlay" onclick="if(event.target===this) closeNotifPrefsModal()">
  <div class="notif-modal" role="dialog" aria-modal="true" aria-labelledby="notifModalTitle">
    <div class="notif-modal-head">
      <h4 id="notifModalTitle">تفضيلات الإشعارات</h4>
      <button type="button" class="notif-modal-close" onclick="closeNotifPrefsModal()" aria-label="إغلاق">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18"/><path d="M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="notif-modal-body">
      <div class="notif-prefs" id="prefsPanel">

        <div class="pref-item">
          <div class="pref-info">
            <div class="pref-name">توصيات الطلاب</div>
            <div class="pref-sub">عند حصول طالب على توصية بتخصص عندكم</div>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="pref-item">
          <div class="pref-info">
            <div class="pref-name">تذاكر الدعم الفني</div>
            <div class="pref-sub">عند فتح تذكرة دعم جديدة من طالب</div>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="pref-item">
          <div class="pref-info">
            <div class="pref-name">البرامج الأكاديمية</div>
            <div class="pref-sub">حالة مراجعة برنامج جديد أو تعديل عليه</div>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="pref-item">
          <div class="pref-info">
            <div class="pref-name">الفريق</div>
            <div class="pref-sub">دعوات وانضمام أعضاء جدد</div>
          </div>
          <label class="switch">
            <input type="checkbox">
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="pref-item">
          <div class="pref-info">
            <div class="pref-name">الاشتراك والفوترة</div>
            <div class="pref-sub">تنبيهات التجديد والفواتير</div>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="pref-item">
          <div class="pref-info">
            <div class="pref-name">الملخص الأسبوعي</div>
            <div class="pref-sub">ملخص أداء أسبوعي عبر البريد</div>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="switch-track"></span>
          </label>
        </div>

      </div>
    </div>
  </div>
</div>
<!-- ======================= END NOTIF PREFS MODAL ======================= -->

<!-- ======================= FOOTER ======================= -->
<div id="admin-footer-slot"></div>

<script>
/* ============================================================
   يجيب الإشعارات والتفضيلات من الباك اند (Laravel) فعلياً
   ============================================================ */

const API_BASE = '/university';
async function apiFetch(path, options = {}) {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

  const res = await fetch(`${API_BASE}${path}`, {
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      ...options.headers,
    },
    credentials: 'same-origin',
    ...options,
  });

  if (!res.ok) {
    throw new Error(`API error: ${res.status}`);
  }

  return res.json();
}

// أيقونة SVG لكل تصنيف
const CATEGORY_ICONS = {
  students: {
    class: 'cat-reco',
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>',
  },
  tickets: {
    class: 'cat-quiz',
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6"/><path d="M9 17h4"/></svg>',
  },
  programs: {
    class: 'cat-uni',
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3L2 9l10 6 10-6-10-6z"/><path d="M2 15l10 6 10-6"/><path d="M2 21l10-6 10 6"/></svg>',
  },
  system: {
    class: 'cat-system',
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
  },
  team: {
    class: 'cat-ai',
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a2 2 0 0 1 2 2c0 .74-.4 1.39-1 1.73V7h1a7 7 0 0 1 7 7h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1.27A7.01 7.01 0 0 1 14 23h-4a7.01 7.01 0 0 1-5.73-3H3a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h1a7 7 0 0 1 7-7h1V5.73c-.6-.34-1-.99-1-1.73a2 2 0 0 1 2-2z"/><circle cx="9" cy="15" r="1"/><circle cx="15" cy="15" r="1"/><path d="M9 19c.83.6 2 1 3 1s2.17-.4 3-1"/></svg>',
  },
  billing: {
    class: 'cat-uni',
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>',
  },
};

let currentCategoryFilter = 'all';
let currentDayFilter = 'today';

/* بناء صف إشعار واحد (HTML) من عنصر بيانات جاي من الـ API */
function buildNotifRow(n) {
  const icon = CATEGORY_ICONS[n.category] || CATEGORY_ICONS.system;

  return `
    <div class="notif-row ${n.is_read ? '' : 'unread'}" data-category="${n.category}" data-id="${n.id}">
      <div class="notif-icon ${icon.class}">${icon.svg}</div>
      <div class="notif-body">
        ${n.title ? `<div class="notif-title">${escapeHtml(n.title)}</div>` : ''}
        <div class="notif-desc">${escapeHtml(n.description)}</div>
        <div class="notif-time">${escapeHtml(n.time)}</div>
      </div>
      ${n.is_read ? '' : '<span class="notif-dot"></span>'}
    </div>
  `;
}

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str ?? '';
  return div.innerHTML;
}

/* جلب الإشعارات من الـ API وعرضها */
async function loadNotifications() {
  const listWrap = document.querySelector('.notif-list-wrap');

  listWrap.innerHTML = '<div class="notif-day-label">جاري التحميل...</div>';

  try {
    const { data, meta } = await apiFetch(
      `/notifications/data?category=${currentCategoryFilter}&day=${currentDayFilter}`
    );
    document.getElementById('unreadCount').textContent = meta.unread_count;
    const unreadTabCount = document.querySelector('.notif-tab[data-filter="unread"] .tab-count');
    if (unreadTabCount) unreadTabCount.textContent = meta.unread_count;
    const allTabCount = document.querySelector('.notif-tab[data-filter="all"] .tab-count');
    if (allTabCount) allTabCount.textContent = meta.total;

    if (data.length === 0) {
      listWrap.innerHTML = '<div class="notif-day-label">لا توجد إشعارات ضمن هاد الفلتر</div>';
      return;
    }

    const dayLabel = { today: 'اليوم', yesterday: 'أمس', lastweek: 'الأسبوع الماضي' }[currentDayFilter];
    listWrap.innerHTML = `
      <div class="notif-day-group" data-day="${currentDayFilter}">
        <div class="notif-day-label">${dayLabel}</div>
        ${data.map(buildNotifRow).join('')}
      </div>
    `;
  } catch (err) {
    listWrap.innerHTML = '<div class="notif-day-label">صار خطأ بجلب الإشعارات، حاولي مرة تانية</div>';
    console.error(err);
  }
}

/* تبويبات التصنيف */
document.querySelectorAll('.notif-tab').forEach((tab) => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.notif-tab').forEach((t) => t.classList.remove('active'));
    tab.classList.add('active');
    currentCategoryFilter = tab.dataset.filter;
    loadNotifications();
  });
});

/* تبويبات اليوم */
document.querySelectorAll('.day-filter-btn').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.day-filter-btn').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    currentDayFilter = btn.dataset.day;
    loadNotifications();
  });
});

/* تحديد الكل كمقروء */
document.getElementById('btnMarkRead').addEventListener('click', async () => {
  try {
    await apiFetch('/notifications/mark-all-read', { method: 'POST' });
    document.querySelectorAll('.notif-row.unread').forEach((row) => {
      row.classList.remove('unread');
      row.querySelector('.notif-dot')?.remove();
    });
    document.getElementById('unreadCount').textContent = '0';
    const unreadTabCount = document.querySelector('.notif-tab[data-filter="unread"] .tab-count');
    if (unreadTabCount) unreadTabCount.textContent = '0';
    // بادج السايد بار صار يتبنى من admin-shell.js، فبنحاول نلاقيه ونشيله
    document.querySelector('#adminSidebar .sidebar-badge')?.remove();
  } catch (err) {
    alert('صار خطأ، حاولي مرة تانية');
    console.error(err);
  }
});

/* تحميل المزيد (مؤقت لحد ما نضيف pagination فعلي بالـ API) */
document.getElementById('btnLoadMore').addEventListener('click', () => {
  alert('ما في إشعارات أقدم حالياً');
});

/* ============================================================
   مودال تفضيلات الإشعارات — جلب وحفظ فعلي من/لـ API
   ============================================================ */
const notifPrefsOverlay = document.getElementById('notifPrefsOverlay');
const PREF_ORDER = [
  'students_recommendations',
  'tickets',
  'programs',
  'team',
  'billing',
  'weekly_summary',
];

async function openNotifPrefsModal() {
  notifPrefsOverlay.classList.add('open');
  document.body.style.overflow = 'hidden';

  try {
    const { data } = await apiFetch('/notification-preferences');
    const checkboxes = document.querySelectorAll('#prefsPanel input[type="checkbox"]');
    checkboxes.forEach((cb, i) => {
      cb.checked = !!data[PREF_ORDER[i]];
    });
  } catch (err) {
    console.error('تعذر جلب التفضيلات', err);
  }
}

function closeNotifPrefsModal() {
  notifPrefsOverlay.classList.remove('open');
  document.body.style.overflow = '';
  saveNotifPrefs();
}

async function saveNotifPrefs() {
  const checkboxes = document.querySelectorAll('#prefsPanel input[type="checkbox"]');
  const payload = {};
  checkboxes.forEach((cb, i) => {
    payload[PREF_ORDER[i]] = cb.checked;
  });

  try {
    await apiFetch('/notification-preferences', {
      method: 'PUT',
      body: JSON.stringify(payload),
    });
  } catch (err) {
    console.error('تعذر حفظ التفضيلات', err);
  }
}

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && notifPrefsOverlay.classList.contains('open')) {
    closeNotifPrefsModal();
  }
});

/* تشغيل أولي */
loadNotifications();
</script>

<!-- ======================= ADMIN SHELL (نفس باقي الصفحات) ======================= -->

 <script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{route('university.statistics') }}",
    support:       "{{route('university.support')}}",
    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications')}}",
    addProgram:    "{{ route('university.majors') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl:     "{{ asset('assets/admin-avatar.png') }}",

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>


<script src="{{ asset('js/admin-shell.js') }}"></script>
</body>
</html>
