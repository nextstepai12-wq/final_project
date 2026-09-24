/* ==========================================================================
   admin-shell.js
   NextStep AI — University Admin Shell
   ========================================================================== */

(function () {
  'use strict';

  // ========================================================================
  // 0. ROUTES MAP & USER DATA (من الـ Blade layout)
  // ========================================================================

  var ROUTES = window.NextStepRoutes || {};

  function routeUrl(key) {
    return ROUTES[key] || '#';
  }

  // بيانات المستخدم الحالية (تؤخذ من Laravel layout أو الـ Fallback)
  var CURRENT_USER = {
    name: ROUTES.userName || 'أدمن الجامعة',
    email: ROUTES.userEmail || 'admin@university.edu.ps',
    logoutUrl: ROUTES.logout || '#',
    csrfToken: ROUTES.csrfToken || ''
  };


  // ========================================================================
  // 1. CURRENT PAGE
  // ========================================================================

  var current = document.body.getAttribute('data-page') || 'dashboard';


  // ========================================================================
  // 2. UNIVERSITY ROLE
  // ========================================================================

  var UNIVERSITY_ROLE_KEY = 'university_role';

  var ROLE_CONFIG = {
    admin: { name: 'Admin University', nameAr: 'ادمن الجامعة' },
    editor: { name: 'Content Editor', nameAr: 'محرر المحتوى' },
    viewer: { name: 'Analytics Viewer', nameAr: 'مسؤول التحليلات' }
  };

  function getUniversityRole() {
    var storedRole = localStorage.getItem(UNIVERSITY_ROLE_KEY);
    if (storedRole && ROLE_CONFIG.hasOwnProperty(storedRole)) {
      return storedRole;
    }
    return 'admin';
  }

  var CURRENT_ROLE = getUniversityRole();


  // ========================================================================
  // 3. SIDEBAR SETTINGS
  // ========================================================================

  var SIDEBAR_TITLE = 'بوابة الجامعة';
  var SIDEBAR_SUBTITLE = 'نظام إدارة الجامعة';
  var SIDEBAR_HEAD_SHIFT = 10;


  // ========================================================================
  // 4. NAVIGATION ITEMS
  // ========================================================================

  var ALL_NAV_ITEMS = [
    {
      id: 'dashboard',
      routeKey: 'overview',
      label: 'نظرة عامة',
      roles: ['admin', 'editor', 'viewer'],
      icon: '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>'
    },
    {
      id: 'students',
      routeKey: 'students',
      label: 'الطلاب',
      roles: ['admin'],
      icon: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'
    },

    {
      id: 'statistics',
      routeKey: 'statistics',
      label: 'التحليلات',
      roles: ['admin', 'viewer'],
      icon: '<path d="M4 20V10"/><path d="M12 20V4"/><path d="M20 20v-7"/>'
    },
    {
      id: 'support',
      routeKey: 'support',
      label: 'الدعم الفني',
      roles: ['admin', 'editor', 'viewer'],
      icon: '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 2-3 4"/><path d="M12 17h.01"/>'
    },
    {
      id: 'settings',
      routeKey: 'settings',
      label: 'الإعدادات',
      roles: ['admin', 'editor', 'viewer'],
      icon: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>'
    }
  ];


  // ========================================================================
  // 5. FILTER NAVIGATION BY ROLE
  // ========================================================================

  var NAV_ITEMS = ALL_NAV_ITEMS.filter(function (item) {
    return item.roles.indexOf(CURRENT_ROLE) !== -1;
  });


  // ========================================================================
  // 6. NAV LINK HTML
  // ========================================================================

  function navLinkHTML(item) {
    var active = (item.id === current) ? ' active' : '';
    return (
      '<a href="' + routeUrl(item.routeKey) + '" class="admin-sidebar-link' + active + '" data-role="' + item.id + '">' +
        '<span class="link-label">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' + item.icon + '</svg>' +
          item.label +
        '</span>' +
      '</a>'
    );
  }


  // ========================================================================
  // 7. NOTIFICATIONS SYSTEM
  // ========================================================================

  var NOTIFICATIONS_KEY = 'nextstep_notifications';

  var defaultNotifications = [
    { id: 1, title: 'طلب تسجيل جديد', message: 'أحمد محمود قدم طلب تسجيل في برنامج علوم الحاسوب.', time: 'منذ 5 دقائق', read: false, type: 'info' },
    { id: 2, title: 'تحديث الخطة الدراسية', message: 'تم تحديث خطة دراسة هندسة البرمجيات للفصل القادم.', time: 'منذ ساعة', read: false, type: 'success' },
    { id: 3, title: 'تنبيه: موعد نهائي', message: 'موعد تقديم طلبات التخرج يقترب (15 ديسمبر).', time: 'منذ 3 ساعات', read: false, type: 'warning' },
    { id: 4, title: 'تقرير جديد', message: 'تم إنشاء تقرير إحصائي عن الطلاب للفصل الحالي.', time: 'منذ 5 ساعات', read: true, type: 'info' }
  ];

  function getNotifications() {
    var stored = localStorage.getItem(NOTIFICATIONS_KEY);
    if (stored) {
      try { return JSON.parse(stored); } catch (e) {}
    }
    localStorage.setItem(NOTIFICATIONS_KEY, JSON.stringify(defaultNotifications));
    return defaultNotifications;
  }

  function saveNotifications(notifs) {
    localStorage.setItem(NOTIFICATIONS_KEY, JSON.stringify(notifs));
  }

  function getUnreadCount() {
    return getNotifications().filter(function (n) { return !n.read; }).length;
  }

  function updateNotificationBadge() {
    var count = getUnreadCount();
    var dot = document.querySelector('.admin-icon-btn .dot');
    if (dot) {
      if (count > 0) {
        dot.style.display = 'flex';
        dot.textContent = count > 9 ? '9+' : count;
      } else {
        dot.style.display = 'none';
      }
    }
    var countEl = document.getElementById('notifCount');
    if (countEl) { countEl.textContent = count; }
  }


  // ========================================================================
  // 8. BUILD TOPBAR (مع إضافة قائمة الحساب المنسدلة)
  // ========================================================================

  var unreadCount = getUnreadCount();

  var topbarContent =
    '<div class="admin-topbar-inner">' +

      '<a href="' + routeUrl('home') + '" class="admin-brand">' +
        '<span class="brand-icon">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
            '<path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/>' +
            '<path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/>' +
          '</svg>' +
        '</span>' +
        '<span class="brand-text">NextStep AI</span>' +
      '</a>' +

      '<div class="admin-search">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
          '<circle cx="11" cy="11" r="7"/>' +
          '<path d="M21 21l-4.35-4.35"/>' +
        '</svg>' +
        '<input type="text" placeholder="ابحث عن طالب، برنامج، أو طلب...">' +
      '</div>' +

      '<div class="admin-user-actions" style="display:flex; align-items:center; gap:12px; margin-inline-start:auto;">' +

        // 1. زر الدعم الفني
        '<a href="' + routeUrl('support') + '" class="admin-icon-btn" aria-label="المساعدة" style="text-decoration:none; color:inherit;">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
            '<circle cx="12" cy="12" r="10"/>' +
            '<path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 2-3 4"/>' +
            '<path d="M12 17h.01"/>' +
          '</svg>' +
        '</a>' +

        // 2. زر الإشعارات
        '<a href="' + routeUrl('notifications') + '" class="admin-icon-btn" aria-label="الإشعارات" style="text-decoration:none; color:inherit; position:relative;">' +
          '<span class="dot" style="' +
            (unreadCount > 0
              ? 'display:flex; align-items:center; justify-content:center; font-size:9px; font-weight:700; width:18px; height:18px; border-radius:50%; background:#C62828; color:#fff; position:absolute; top:-4px; right:-4px; border:2px solid #fff;'
              : 'display:none;') +
          '">' + (unreadCount > 9 ? '9+' : unreadCount) + '</span>' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
            '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>' +
            '<path d="M13.73 21a2 2 0 0 1-3.46 0"/>' +
          '</svg>' +
        '</a>' +

        // 3. قائمة الحساب المنسدلة (Account Dropdown)
        '<div class="admin-account-dropdown" style="position:relative;">' +

          '<button type="button" id="accountMenuBtn" style="display:flex; align-items:center; gap:8px; background:transparent; border:none; cursor:pointer; padding:4px 8px; border-radius:8px;">' +
            '<img src="' + routeUrl('avatarUrl') + '" alt="صورة المستخدم" class="admin-avatar" style="width:36px; height:36px; border-radius:50%; object-fit:cover;" onerror="this.src=\'data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22%23ccc%22><circle cx=%2212%22 cy=%228%22 r=%224%22/><path d=%22M12 14c-6.1 0-8 4-8 4v2h16v-2s-1.9-4-8-4z%22/></svg>\'">' +
            '<span class="admin-username" style="font-weight:600; font-size:14px; color:inherit;">' + CURRENT_USER.name + '</span>' +
            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px; height:14px; transition:transform 0.2s;">' +
              '<path d="M6 9l6 6 6-6"/>' +
            '</svg>' +
          '</button>' +

          // القائمة المنسدلة
          '<div id="accountMenu" style="display:none; position:absolute; left:0; top:calc(100% + 8px); width:210px; background:#fff; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,0.1); border:1px solid #eee; padding:12px; z-index:1000; text-align:right;">' +

            '<div style="padding-bottom:8px; margin-bottom:8px; border-bottom:1px solid #f0f0f0;">' +
              '<div style="font-weight:700; font-size:14px; color:#333;">' + CURRENT_USER.name + '</div>' +
              '<div style="font-size:12px; color:#777; margin-top:2px; word-break:break-all;">' + CURRENT_USER.email + '</div>' +
            '</div>' +

            '<button type="button" id="logoutBtn" style="width:100%; display:flex; align-items:center; gap:8px; padding:8px; color:#d32f2f; text-decoration:none; font-size:13px; font-weight:600; border-radius:6px; transition:background 0.2s; background:transparent; border:none; cursor:pointer; font-family:inherit; text-align:right;" onmouseover="this.style.background=\'#ffebee\'" onmouseout="this.style.background=\'transparent\'">' +
              '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; height:16px;">' +
                '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>' +
                '<polyline points="16 17 21 12 16 7"/>' +
                '<line x1="21" y1="12" x2="9" y2="12"/>' +
              '</svg>' +
              'تسجيل الخروج' +
            '</button>' +

          '</div>' +

        '</div>' +

      '</div>' +

    '</div>';


  // ========================================================================
  // 9. BUILD SIDEBAR
  // ========================================================================

  var roleInfo = ROLE_CONFIG[CURRENT_ROLE];

  var sidebarContent =
    '<div class="admin-sidebar-head" style="padding-inline-start:' + SIDEBAR_HEAD_SHIFT + 'px;">' +
      '<a href="' + routeUrl('home') + '" style="text-decoration:none;color:inherit;"><h3>' + SIDEBAR_TITLE + '</h3></a>' +
      '<p>' + SIDEBAR_SUBTITLE + '</p>' +
      '<span class="admin-role-badge">' + roleInfo.nameAr + '</span>' +
    '</div>' +
    '<nav class="admin-sidebar-nav">' +
      NAV_ITEMS.map(navLinkHTML).join('') +
    '</nav>';


  // ========================================================================
  // 10. ADMIN CTA
  // ========================================================================

  if (CURRENT_ROLE === 'admin' || CURRENT_ROLE === 'editor') {
    sidebarContent +=
      '<button type="button" class="admin-sidebar-cta" onclick="window.location.href=\'' + routeUrl('addProgram') + '\'">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>' +
        'إضافة برنامج جديد' +
      '</button>' +
      '<button type="button" class="admin-sidebar-cta" onclick="window.location.href=\'' + routeUrl('addDeanship') + '\'">' +
        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>' +
        ' استعراض التخصصات ' +
      '</button>';
  }


  // ========================================================================
  // 11. BUILD FOOTER
  // ========================================================================

  var footerContent =
    '<div class="admin-footer-inner">' +
      '<span>© 2026 NextStep AI — جميع الحقوق محفوظة</span>' +
      '<nav class="admin-footer-links">' +
        '<a href="' + routeUrl('support') + '">الدعم الفني</a>' +
        '<a href="#">سياسة الخصوصية</a>' +
        '<a href="#">الشروط والأحكام</a>' +
      '</nav>' +
    '</div>';


  // ========================================================================
  // 12. INJECT & EVENT LISTENERS
  // ========================================================================

  function setupAccountDropdown() {
    var btn = document.getElementById('accountMenuBtn');
    var menu = document.getElementById('accountMenu');

    if (btn && menu) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isVisible = menu.style.display === 'block';
        menu.style.display = isVisible ? 'none' : 'block';
      });

      document.addEventListener('click', function () {
        menu.style.display = 'none';
      });

      menu.addEventListener('click', function (e) {
        e.stopPropagation();
      });
    }

    // معالج زر تسجيل الخروج — يبني فورم مؤقتة خارج أي فورم موجودة بالصفحة ويرسلها
    var logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
      logoutBtn.addEventListener('click', function () {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = CURRENT_USER.logoutUrl;
        form.style.display = 'none';

        var csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = CURRENT_USER.csrfToken;
        form.appendChild(csrfInput);

        document.body.appendChild(form);
        form.submit();
      });
    }
  }

  function inject() {
    var topbar = document.getElementById('adminTopbar');
    var sidebar = document.getElementById('adminSidebar');
    var footer = document.getElementById('adminFooter');

    // Inject Topbar
    if (topbar) {
      topbar.className = 'admin-topbar';
      topbar.innerHTML = topbarContent;
    } else {
      var topbarSlot = document.getElementById('admin-topbar-slot');
      if (topbarSlot) {
        topbarSlot.outerHTML = '<header class="admin-topbar" id="adminTopbar">' + topbarContent + '</header>';
      }
    }

    // Inject Sidebar
    if (sidebar) {
      sidebar.className = 'admin-sidebar';
      sidebar.innerHTML = sidebarContent;
    } else {
      var sidebarSlot = document.getElementById('admin-sidebar-slot');
      if (sidebarSlot) {
        sidebarSlot.outerHTML = '<aside class="admin-sidebar" id="adminSidebar">' + sidebarContent + '</aside>';
      }
    }

    // Inject Footer
    if (footer) {
      footer.className = 'admin-footer';
      footer.innerHTML = footerContent;
    } else {
      var footerSlot = document.getElementById('admin-footer-slot');
      if (footerSlot) {
        footerSlot.outerHTML = '<footer class="admin-footer" id="adminFooter">' + footerContent + '</footer>';
      }
    }

    // Scroll Effect
    var injectedTopbar = document.getElementById('adminTopbar');
    if (injectedTopbar) {
      window.addEventListener('scroll', function () {
        injectedTopbar.classList.toggle('scrolled', window.scrollY > 20);
      }, { passive: true });
    }

    // Initialize Dropdown & Badge
    setupAccountDropdown();
    updateNotificationBadge();
  }


  // ========================================================================
  // 13. GLOBAL APIs & INIT
  // ========================================================================

  window.NextStepNotifications = {
    getNotifications: getNotifications,
    saveNotifications: saveNotifications,
    getUnreadCount: getUnreadCount,
    updateNotificationBadge: updateNotificationBadge
  };

  window.NextStepUniversity = {
    getRole: function () { return CURRENT_ROLE; },
    getRoleInfo: function () { return ROLE_CONFIG[CURRENT_ROLE]; },
    setRole: function (role) {
      if (!ROLE_CONFIG.hasOwnProperty(role)) return false;
      localStorage.setItem(UNIVERSITY_ROLE_KEY, role);
      window.location.reload();
      return true;
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', inject);
  } else {
    inject();
  }

})();
