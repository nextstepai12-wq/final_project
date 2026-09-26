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
  /* تنسيقات تفاعلية لجعل الإشعار قابلاً للنقر والانتقال للقسم المطلوب */
  .notif-row {
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
  }
  .notif-row:hover {
    background-color: #f8fafc;
    transform: translateX(-3px);
  }
  .notif-action-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    color: #2563eb;
    margin-top: 6px;
    padding: 2px 8px;
    border-radius: 6px;
    background: rgba(37, 99, 235, 0.08);
    transition: background 0.2s;
  }
  .notif-row:hover .notif-action-link {
    background: rgba(37, 99, 235, 0.16);
  }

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

  <!-- السايد بار يتبنى من admin-shell.js -->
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
          <p>كل التحديثات المتعلقة بطلابكم، تذاكر الدعم الفني، البرامج الأكاديمية والتخصصات، والفريق بمكان واحد</p>
        </div>

        <!-- Controls row (مع إضافة تبويب الفريق والتخصصات) -->
        <div class="notif-controls-row">
          <div class="notif-tabs" role="tablist">
            <button class="notif-tab active" data-filter="all" type="button">الكل <span class="tab-count">—</span></button>
            <button class="notif-tab" data-filter="unread" type="button">غير مقروءة <span class="tab-count">{{ $unreadBadgeInitial ?? 0 }}</span></button>
            <button class="notif-tab" data-filter="programs" type="button">التخصصات والبرامج</button>
            <button class="notif-tab" data-filter="team" type="button">الفريق والأعضاء</button>
            <button class="notif-tab" data-filter="tickets" type="button">الدعم الفني</button>

          </div>
          <div class="notif-actions">
            <button class="btn-notif-manage" id="btnManageNotifications" type="button" onclick="openNotifPrefsModal()">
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
              <div class="stat-value" id="unreadCount">{{ $unreadBadgeInitial ?? 0 }}</div>
              <div class="stat-label">إشعارات غير مقروءة</div>
            </div>
            <div class="stat-card">
              <div class="stat-value" id="totalCount">—</div>
              <div class="stat-label">إجمالي الإشعارات</div>
            </div>
            <button class="btn-notif-settings" type="button" onclick="openNotifPrefsModal()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83-2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
              تفضيلات الإشعارات
            </button>
          </div>

          <!-- Center: notification list -->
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
            <div class="pref-name">البرامج الأكاديمية والتخصصات</div>
            <div class="pref-sub">حالة إضافة تخصص جديد أو تعديل برنامج</div>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
            <span class="switch-track"></span>
          </label>
        </div>

        <div class="pref-item">
          <div class="pref-info">
            <div class="pref-name">الفريق والأعضاء</div>
            <div class="pref-sub">دعوات وانضمام أعضاء جدد إلى المؤسسة</div>
          </div>
          <label class="switch">
            <input type="checkbox" checked>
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

<div id="admin-footer-slot"></div>

<!-- ======================= ROUTES DEFINITION ======================= -->
<script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ route('university.statistics') }}",
    support:       "{{ route('university.support') }}",
    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications') }}",
    addProgram:    "{{ route('university.majors') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl:     "{{ asset('assets/admin-avatar.png') }}",

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>

<script>
/* ============================================================
   يجيب الإشعارات والتفضيلات ويربط الانتقال بالأقسام تلقائياً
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

// دالة تحديد الرابط والوجهة بناءً على تصنيف الإشعار
function getTargetUrl(n) {
  if (n.target_url) return n.target_url;
  if (n.action_url) return n.action_url;
  if (n.url) return n.url;

  switch (n.category) {
    case 'programs':
    case 'majors':
      return window.NextStepRoutes.programs; // ينقل لصفحة التخصصات
    case 'team':
      return window.NextStepRoutes.settings; // ينقل لصفحة الفريق / الإعدادات
    case 'students':
    case 'candidates':
      return window.NextStepRoutes.students; // ينقل لصفحة الطلاب
    case 'tickets':
    case 'support':
      return window.NextStepRoutes.support;  // ينقل لصفحة الدعم الفني
    case 'billing':
    case 'system':
      return window.NextStepRoutes.settings;
    default:
      return null;
  }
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
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
  },
  billing: {
    class: 'cat-uni',
    svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>',
  },
};

let currentCategoryFilter = 'all';
let currentDayFilter = 'today';

/* بناء صف إشعار واحد قابل للنقر والتوجيه */
function buildNotifRow(n) {
  const icon = CATEGORY_ICONS[n.category] || CATEGORY_ICONS.system;
  const targetUrl = getTargetUrl(n);

  return `
    <div class="notif-row ${n.is_read ? '' : 'unread'}"
         data-category="${n.category}"
         data-id="${n.id}"
         onclick="handleNotifClick(${n.id}, '${targetUrl || ''}')">
      <div class="notif-icon ${icon.class}">${icon.svg}</div>
      <div class="notif-body">
        ${n.title ? `<div class="notif-title">${escapeHtml(n.title)}</div>` : ''}
        <div class="notif-desc">${escapeHtml(n.description)}</div>
        <div class="notif-time">${escapeHtml(n.time)}</div>
        ${targetUrl ? `<span class="notif-action-link">عرض التفاصيل والانتقال ←</span>` : ''}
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

/* عند النقر: تعليم كمقروء والانتقال للقسم فوراً */
async function handleNotifClick(notifId, targetUrl) {
  try {
    apiFetch(`/notifications/${notifId}/mark-read`, { method: 'POST' }).catch(() => {});

    const row = document.querySelector(`.notif-row[data-id="${notifId}"]`);
    if (row && row.classList.contains('unread')) {
      row.classList.remove('unread');
      row.querySelector('.notif-dot')?.remove();

      const unreadEl = document.getElementById('unreadCount');
      let count = parseInt(unreadEl.textContent) || 0;
      if (count > 0) {
        unreadEl.textContent = count - 1;
        const unreadTabCount = document.querySelector('.notif-tab[data-filter="unread"] .tab-count');
        if (unreadTabCount) unreadTabCount.textContent = count - 1;
      }
    }
  } finally {
    if (targetUrl && targetUrl !== 'null' && targetUrl !== '') {
      window.location.href = targetUrl;
    }
  }
}

/* جلب الإشعارات من الـ API وعرضها */
async function loadNotifications() {
  const listWrap = document.querySelector('.notif-list-wrap');
  listWrap.innerHTML = '<div class="notif-day-label">جاري التحميل...</div>';

  try {
    const { data, meta } = await apiFetch(
      `/notifications/data?category=${currentCategoryFilter}&day=${currentDayFilter}`
    );

    document.getElementById('unreadCount').textContent = meta.unread_count ?? 0;
    const totalCountEl = document.getElementById('totalCount');
    if (totalCountEl) totalCountEl.textContent = meta.total ?? 0;

    const unreadTabCount = document.querySelector('.notif-tab[data-filter="unread"] .tab-count');
    if (unreadTabCount) unreadTabCount.textContent = meta.unread_count ?? 0;

    const allTabCount = document.querySelector('.notif-tab[data-filter="all"] .tab-count');
    if (allTabCount) allTabCount.textContent = meta.total ?? 0;

    if (!data || data.length === 0) {
      listWrap.innerHTML = '<div class="notif-day-label">لا توجد إشعارات ضمن هذا التصنيف</div>';
      return;
    }

    const dayLabel = { today: 'اليوم', yesterday: 'أمس', lastweek: 'الأسبوع الماضي' }[currentDayFilter] || 'الإشعارات';
    listWrap.innerHTML = `
      <div class="notif-day-group" data-day="${currentDayFilter}">
        <div class="notif-day-label">${dayLabel}</div>
        ${data.map(buildNotifRow).join('')}
      </div>
    `;
  } catch (err) {
    listWrap.innerHTML = '<div class="notif-day-label">صار خطأ بجلب الإشعارات، حاول مرة أخرى</div>';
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
    document.querySelector('#adminSidebar .sidebar-badge')?.remove();
  } catch (err) {
    alert('حدث خطأ أثناء تحديد الكل كمقروء');
    console.error(err);
  }
});

/* تحميل المزيد */
document.getElementById('btnLoadMore').addEventListener('click', () => {
  alert('لا توجد إشعارات إضافية حالياً');
});

/* ============================================================
   مودال تفضيلات الإشعارات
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

<script src="{{ asset('js/admin-shell.js') }}"></script>
</body>
</html>
