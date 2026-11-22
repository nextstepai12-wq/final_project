(function () {
  'use strict';

  function initializeSidebar() {
    var sidebar = document.getElementById('adminSidebar');
    if (!sidebar) return;

    var defaultRoutes = {
      overview:        '/admin/dashboard',
      reports:         '/admin/reports',
      students:        '/admin/students',
      universities:    '/admin/universities',
      centers:         '/admin/centers',
      scholarships:    '/admin/scholarships',
      courses:         '/admin/all-courses',
      workshops:       '/admin/workshops',
      articles:        '/admin/articles',
      courseDashboard: '/admin/course-dashboard',
      jobs:            '/admin/jobs',
      questions:       '/admin/questions',
      support:         '/admin/support',
      notifications:   '/admin/notifications',
      users:           '/admin/users',
      aiAssistant:     '/chatbot',
      settings:        '/settings'
    };

    var routes = Object.assign({}, defaultRoutes, window.AdminDashboardRoutes || {});

    // كشف ذكي وتلقائي للصفحة النشطة من الرابط الحالي
    var activeKey = sidebar.getAttribute('data-active');
    if (!activeKey || activeKey === 'overview') {
      var currentPath = window.location.pathname.toLowerCase();
      if (currentPath.includes('/workshops')) activeKey = 'workshops';
      else if (currentPath.includes('/all-courses') || currentPath.includes('/courses')) activeKey = 'courses';
      else if (currentPath.includes('/scholarships')) activeKey = 'scholarships';
      else if (currentPath.includes('/jobs')) activeKey = 'jobs';
      else if (currentPath.includes('/reports')) activeKey = 'reports';
      else if (currentPath.includes('/support')) activeKey = 'support';
      else if (currentPath.includes('/students')) activeKey = 'students';
      else if (currentPath.includes('/universities')) activeKey = 'universities';
      else if (currentPath.includes('/centers')) activeKey = 'centers';
      else if (currentPath.includes('/articles')) activeKey = 'articles';
      else if (currentPath.includes('/course-dashboard')) activeKey = 'courseDashboard';
      else if (currentPath.includes('/questions')) activeKey = 'questions';
      else if (currentPath.includes('/notifications')) activeKey = 'notifications';
      else if (currentPath.includes('/users')) activeKey = 'users';
      else activeKey = 'overview';
    }

    var ICONS = {
      overview: '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>',
      reports: '<line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>',
      students: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
      universities: '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path>',
      centers: '<rect x="4" y="2" width="16" height="20" rx="2"></rect><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"></path>',
      scholarships: '<circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>',
      courses: '<rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line>',
      workshops: '<rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>',
      articles: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line>',
      courseDashboard: '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>',
      jobs: '<rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>',
      questions: '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>',
      chatbot: '<rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4M8 15h.01M16 15h.01"></path>',
      support: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>',
      notifications: '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path>',
      users: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
      rbac: '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>',
      audit: '<polyline points="12 8 12 12 14 14"></polyline><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"></path>',
      settings: '<circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06A2 2 0 1 1 7.04 4.3l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06A2 2 0 1 1 20.7 7.04l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>'
    };
    var items = [
      { group: 'القائمة الرئيسية', key: 'overview', route: 'overview', label: 'نظرة عامة' },
      { key: 'reports',         route: 'reports',         label: 'التقارير والتحليلات', pill: 'AI' },
      { key: 'students',        route: 'students',        label: 'الطلاب' },
      { key: 'universities',    route: 'universities',    label: 'الجامعات' },
      { key: 'centers',         route: 'centers',         label: 'مراكز التدريب والشركاء' },
      { key: 'scholarships',    route: 'scholarships',    label: 'إدارة المنح الدراسية', pill: 'جديد' },
      { key: 'courses',         route: 'courses',         label: 'كل الدورات التدريبية' },
      { key: 'workshops',       route: 'workshops',       label: 'كل ورشات العمل', pill: 'جديد' },
      { key: 'jobs',            route: 'jobs',            label: 'الوظائف والفرص' },

      { group: 'الدعم والتواصل', key: 'support', route: 'support', label: 'مركز الدعم الفني' },
      { key: 'notifications',   route: 'notifications',   label: 'الإشعارات والتنبيهات' },

     { group: 'الإدارة', key: 'users', route: 'users', label: 'المستخدمين والصلاحيات' },
      { key: 'articles', route: 'articles', label: 'إدارة المقالات' }
    ];
    var html = '<button class="sidebar-panel-close" id="sidebarCloseBtn" aria-label="إغلاق القائمة" type="button">' +
      '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
      '</button><nav class="sidebar-nav">';

    items.forEach(function (item) {
      if (item.group) html += '<div class="group-label">' + item.group + '</div>';

      var href = (routes[item.route] || '#') + (item.hash || '');
      var cls = 'sidebar-nav-item' + (activeKey === item.key ? ' active' : '');
      var modalAttr = item.modal ? ' data-open-modal="' + item.modal + '"' : '';

      html += '<a href="' + href + '" class="' + cls + '"' + modalAttr + '>' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + (ICONS[item.key] || '') + '</svg>' +
        '<span>' + item.label + '</span>' +
        (item.pill ? '<span class="sidebar-ai-pill">' + item.pill + '</span>' : '') +
        '</a>';
    });

    html += '<hr class="sidebar-divider"><a href="#" class="sidebar-nav-item logout" data-admin-logout>' +
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>' +
      '<span>تسجيل الخروج</span></a></nav>';
    sidebar.innerHTML = html;

    sidebar.querySelectorAll('[data-open-modal]').forEach(function (link) {
      link.addEventListener('click', function (event) {
        var fn = window[link.getAttribute('data-open-modal')];
        if (typeof fn === 'function') {
          event.preventDefault();
          fn();
        }
      });
    });

    var logoutLink = sidebar.querySelector('[data-admin-logout]');
    if (logoutLink) {
      logoutLink.addEventListener('click', function (event) {
        event.preventDefault();
        var logoutForm = document.getElementById('adminLogoutForm');
        if (logoutForm) logoutForm.submit();
      });
    }

    var backdrop = document.getElementById('mobileSidebarBackdrop');
    var openButton = document.getElementById('mobileNavToggle');
    var closeButton = sidebar.querySelector('#sidebarCloseBtn');

    function closeSidebar() {
      sidebar.classList.remove('open');
      if (backdrop) backdrop.classList.remove('active');
      document.body.style.overflow = '';
    }

    if (openButton) {
      openButton.addEventListener('click', function () {
        sidebar.classList.add('open');
        if (backdrop) backdrop.classList.add('active');
        document.body.style.overflow = 'hidden';
      });
    }
    if (closeButton) closeButton.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeSidebar();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeSidebar);
  } else {
    initializeSidebar();
  }
})();