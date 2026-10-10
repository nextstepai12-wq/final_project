(function () {
  'use strict';

  function initializeSidebar() {
    var sidebar = document.getElementById('adminSidebar');
    if (!sidebar) return;

    var routes = window.AdminDashboardRoutes || {};
    var activeKey = sidebar.getAttribute('data-active') || 'overview';
    var items = [
      { key: 'overview', route: 'overview', label: 'نظرة عامة', icon: '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect>' },
      { key: 'students', route: 'students', label: 'الطلاب', icon: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>' },
      { key: 'universities', route: 'universities', label: 'الجامعات', icon: '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path>' },
      { key: 'questions', route: 'questions', label: 'المسح الذكي والأسئلة', icon: '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>' },
      { key: 'scholarships', route: 'scholarships', label: 'المنح الدراسية', icon: '<circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>' },
      { key: 'jobs', route: 'jobs', label: 'الوظائف', icon: '<rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>' },
      { key: 'centers', route: 'centers', label: 'المراكز', icon: '<rect x="4" y="2" width="16" height="20" rx="2"></rect><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"></path>' },
      { key: 'chatbot', route: 'aiAssistant', label: 'المساعد الذكي', icon: '<rect x="3" y="11" width="18" height="10" rx="2"></rect><circle cx="12" cy="5" r="2"></circle><path d="M12 7v4M8 15h.01M16 15h.01"></path>' },
      { key: 'settings', route: 'settings', label: 'الإعدادات', icon: '<circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06A2 2 0 1 1 7.04 4.3l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06A2 2 0 1 1 20.7 7.04l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>' }
    ];

    var html = '<button class="sidebar-panel-close" id="sidebarCloseBtn" aria-label="إغلاق القائمة" type="button">' +
      '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
      '</button><nav class="sidebar-nav"><div class="group-label">القائمة الرئيسية</div>';

    items.forEach(function (item, index) {
      if (index === 8) html += '<div class="group-label">النظام والإدارة</div>';
      html += '<a href="' + (routes[item.route] || '#') + '" class="sidebar-nav-item' + (activeKey === item.key ? ' active' : '') + '">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' + item.icon + '</svg>' +
        '<span>' + item.label + '</span></a>';
    });

    html += '<hr class="sidebar-divider"><a href="#" class="sidebar-nav-item logout" data-admin-logout>' +
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>' +
      '<span>تسجيل الخروج</span></a></nav>';
    sidebar.innerHTML = html;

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
