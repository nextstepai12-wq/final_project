/**
 * ==============================================================================
 * admin-sidebar.js
 * المكون الموحد للقائمة الجانبية لجميع صفحات لوحة تحكم المشرف (Admin Pages)
 * NextStep AI — منصة التوجيه الأكاديمي والمهني الذكية
 * 
 * المزايا:
 * 1. استدعاء سهل عبر سطر واحد: <script src="../../js/admin-sidebar.js"></script>
 * 2. حقن تلقائي للقائمة الجانبية بالكامل بتصميم مطابق 100% لصفحات الأدمن
 * 3. تحديد العنصر النشط (Active Link) تلقائياً من اسم الصفحة أو عبر data-active
 * 4. إدارة الدرج الجانبي للشاشات الصغيرة وتأثير التعتيم ومفتاح Escape تلقائياً
 * ==============================================================================
 */

(function () {
  'use strict';

  // 1. تحديد المسارات النسبية اعتماداً على موقع الصفحة الحالية
  function resolveAdminPaths() {
    var pathname = window.location.pathname.replace(/\\/g, '/').toLowerCase();
    var prefix = '';

    if (pathname.includes('/fronted/admin/')) {
      prefix = '';
    } else if (pathname.includes('/fronted/')) {
      prefix = 'admin/';
    } else {
      prefix = 'Frontend/fronted/admin/';
    }

    return {
      overview: prefix + 'admin-dashboard.html',
      students: prefix + 'admin-StudentManagement.html',
      universities: prefix + 'admin-universitiesManagement.html',
      questions: prefix + 'admin-QuestionManagement.html',
      scholarships: prefix ? (prefix + '../nextstep-scholarships-html-css-js/index.html') : '../nextstep-scholarships-html-css-js/index.html',
      chatbot: prefix ? (prefix + '../chatbot.html') : '../chatbot.html',
      settings: prefix ? (prefix + '../dashboard/settings-general.html') : '../dashboard/settings-general.html',
      logout: prefix ? (prefix + '../../index.html') : '../../index.html'
    };
  }

  // 2. كشف العنصر النشط (Active Page Detection)
  function detectActiveItem() {
    // التحقق أولاً من وسوم data-active المحددة يدوياً
    var currentScript = document.currentScript;
    if (currentScript && currentScript.getAttribute('data-active')) {
      return currentScript.getAttribute('data-active').toLowerCase();
    }

    var sidebarEl = document.getElementById('adminSidebar') || document.querySelector('aside.sidebar');
    if (sidebarEl && sidebarEl.getAttribute('data-active')) {
      return sidebarEl.getAttribute('data-active').toLowerCase();
    }

    if (document.body && document.body.getAttribute('data-page')) {
      return document.body.getAttribute('data-page').toLowerCase();
    }

    // الكشف التلقائي عبر اسم الملف في الرابط
    var filename = window.location.pathname.split('/').pop().toLowerCase();
    if (filename.includes('dashboard')) return 'overview';
    if (filename.includes('student')) return 'students';
    if (filename.includes('universit')) return 'universities';
    if (filename.includes('question')) return 'questions';
    if (filename.includes('scholarship')) return 'scholarships';
    if (filename.includes('chatbot')) return 'chatbot';
    if (filename.includes('settings')) return 'settings';

    return 'overview';
  }

  // 3. بناء هيكل HTML للقائمة الجانبية
  function generateSidebarHTML(activeKey) {
    var paths = resolveAdminPaths();

    function getItemClass(key) {
      return 'sidebar-nav-item' + (activeKey === key ? ' active' : '');
    }

    return '' +
      '<button class="sidebar-panel-close" id="sidebarCloseBtn" aria-label="إغلاق القائمة" type="button">' +
        '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
      '</button>' +

      '<nav class="sidebar-nav">' +
        '<div class="group-label">القائمة الرئيسية</div>' +

        '<!-- 1. نظرة عامة -->' +
        '<a href="' + paths.overview + '" class="' + getItemClass('overview') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<rect x="3" y="3" width="7" height="7" rx="1.5"></rect>' +
            '<rect x="14" y="3" width="7" height="7" rx="1.5"></rect>' +
            '<rect x="3" y="14" width="7" height="7" rx="1.5"></rect>' +
            '<rect x="14" y="14" width="7" height="7" rx="1.5"></rect>' +
          '</svg>' +
          '<span>نظرة عامة</span>' +
        '</a>' +

        '<!-- 2. الطلاب -->' +
        '<a href="' + paths.students + '" class="' + getItemClass('students') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>' +
            '<circle cx="9" cy="7" r="4"></circle>' +
            '<path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>' +
            '<path d="M16 3.13a4 4 0 0 1 0 7.75"></path>' +
          '</svg>' +
          '<span>الطلاب</span>' +
        '</a>' +

        '<!-- 3. الجامعات -->' +
        '<a href="' + paths.universities + '" class="' + getItemClass('universities') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path>' +
          '</svg>' +
          '<span>الجامعات</span>' +
        '</a>' +

        '<!-- 3.5 المسح الذكي والأوزان (8D) -->' +
        '<a href="' + paths.questions + '" class="' + getItemClass('questions') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>' +
          '</svg>' +
          '<span>المسح الذكي والأوزان (8D)</span>' +
          '<span class="sidebar-ai-pill">8D</span>' +
        '</a>' +

        '<!-- 4. المنح الدراسية -->' +
        '<a href="' + paths.scholarships + '" class="' + getItemClass('scholarships') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<circle cx="12" cy="8" r="6"></circle>' +
            '<path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"></path>' +
          '</svg>' +
          '<span>المنح الدراسية</span>' +
        '</a>' +

        '<!-- 5. الوظائف -->' +
        '<a href="#" class="' + getItemClass('jobs') + '" onclick="if(window.showToast)showToast(\'بوابة الوظائف قريباً\');else alert(\'بوابة الوظائف قريباً\'); return false;">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>' +
            '<path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>' +
          '</svg>' +
          '<span>الوظائف</span>' +
        '</a>' +

        '<!-- 6. المراكز -->' +
        '<a href="#" class="' + getItemClass('centers') + '" onclick="if(window.showToast)showToast(\'بوابة المراكز قريباً\');else alert(\'بوابة المراكز قريباً\'); return false;">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>' +
            '<path d="M9 22v-4h6v4"></path>' +
            '<path d="M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"></path>' +
          '</svg>' +
          '<span>المراكز</span>' +
        '</a>' +

        '<!-- 7. المساعد الذكي -->' +
        '<a href="' + paths.chatbot + '" class="' + getItemClass('chatbot') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<rect x="3" y="11" width="18" height="10" rx="2"></rect>' +
            '<circle cx="12" cy="5" r="2"></circle>' +
            '<path d="M12 7v4M8 15h.01M16 15h.01"></path>' +
          '</svg>' +
          '<span>المساعد الذكي</span>' +
          '<span class="sidebar-ai-pill">AI</span>' +
        '</a>' +

        '<div class="group-label">النظام والإدارة</div>' +

        '<!-- 8. الإعدادات -->' +
        '<a href="' + paths.settings + '" class="' + getItemClass('settings') + '">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<circle cx="12" cy="12" r="3"></circle>' +
            '<path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>' +
          '</svg>' +
          '<span>الإعدادات</span>' +
        '</a>' +

        '<hr class="sidebar-divider">' +

        '<!-- 9. تسجيل الخروج -->' +
        '<a href="' + paths.logout + '" class="sidebar-nav-item logout" onclick="if(window.showToast)showToast(\'تم تسجيل الخروج بنجاح\');">' +
          '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">' +
            '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>' +
            '<polyline points="16 17 21 12 16 7"></polyline>' +
            '<line x1="21" y1="12" x2="9" y2="12"></line>' +
          '</svg>' +
          '<span>تسجيل الخروج</span>' +
        '</a>' +
      '</nav>';
  }

  // التأكد من تحميل ملف التنسيق الموحد admin-sidebar.css
  function ensureSidebarStyles() {
    var existing = document.getElementById('adminSidebarMasterCss') ||
                   document.querySelector('link[href*="admin-sidebar.css"]');
    if (!existing) {
      var pathname = window.location.pathname.replace(/\\/g, '/').toLowerCase();
      var cssPath = '../../css/admin-sidebar.css';
      if (pathname.includes('/fronted/admin/')) {
        cssPath = '../../css/admin-sidebar.css';
      } else if (pathname.includes('/fronted/')) {
        cssPath = '../css/admin-sidebar.css';
      } else {
        cssPath = 'Frontend/css/admin-sidebar.css';
      }
      var link = document.createElement('link');
      link.id = 'adminSidebarMasterCss';
      link.rel = 'stylesheet';
      link.href = cssPath;
      document.head.appendChild(link);
    }
  }

  // 4. حقن القائمة الجانبية في الصفحة
  function injectAdminSidebar() {
    ensureSidebarStyles();
    var activeKey = detectActiveItem();
    var sidebarHtml = generateSidebarHTML(activeKey);

    // البحث عن العنصر المستهدف
    var targetAside = document.getElementById('adminSidebar') || 
                      document.getElementById('sidebarPanel') || 
                      document.querySelector('aside.sidebar');

    if (targetAside) {
      targetAside.className = 'sidebar admin-sidebar dashboard-sidebar-panel';
      targetAside.id = 'adminSidebar';
      targetAside.innerHTML = sidebarHtml;
    } else {
      // إذا لم يكن موجوداً، يتم إنشاؤه وإدراجه كأول عنصر في تخطيط الأدمن
      var layoutContainer = document.getElementById('mainAdminLayout') ||
                            document.getElementById('mainDashboardLayout') ||
                            document.querySelector('.layout, .admin-app-layout, .dashboard-layout-wrap');

      if (layoutContainer) {
        var newAside = document.createElement('aside');
        newAside.className = 'sidebar admin-sidebar dashboard-sidebar-panel';
        newAside.id = 'adminSidebar';
        newAside.innerHTML = sidebarHtml;
        layoutContainer.insertBefore(newAside, layoutContainer.firstChild);
      }
    }

    // التأكد من وجود خلفية التعتيم للشاشات المتنقلة
    var overlay = document.getElementById('sidebarOverlay') || 
                  document.getElementById('mobileSidebarBackdrop') ||
                  document.querySelector('.sidebar-overlay-backdrop, .mobile-sidebar-backdrop');

    if (!overlay) {
      overlay = document.createElement('div');
      overlay.className = 'sidebar-overlay-backdrop';
      overlay.id = 'sidebarOverlay';
      document.body.appendChild(overlay);
    }

    setupSidebarInteractions();
  }

  // 5. تهيئة التفاعلات البرمجية للشاشات الصغيرة (Mobile Drawer)
  function setupSidebarInteractions() {
    var sidebar = document.getElementById('adminSidebar') || document.querySelector('aside.sidebar');
    var overlay = document.getElementById('sidebarOverlay') || 
                  document.getElementById('mobileSidebarBackdrop') || 
                  document.querySelector('.sidebar-overlay-backdrop, .mobile-sidebar-backdrop');
    var closeBtn = document.getElementById('sidebarCloseBtn') || 
                   document.getElementById('sidebarPanelClose') || 
                   document.querySelector('.sidebar-panel-close');

    function openSidebar() {
      if (sidebar) sidebar.classList.add('open');
      if (overlay) overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
      if (sidebar) sidebar.classList.remove('open');
      if (overlay) overlay.classList.remove('active');
      document.body.style.overflow = '';
    }

    // ربط أزرار فتح القائمة للشاشات الصغيرة
    var toggleTriggers = document.querySelectorAll('#mobileNavToggle, #btnOpenMobileDrawer, .btn-mobile-sidebar-trigger, .topbar-hamburger-btn');
    toggleTriggers.forEach(function (btn) {
      btn.removeEventListener('click', openSidebar);
      btn.addEventListener('click', openSidebar);
    });

    if (closeBtn) {
      closeBtn.removeEventListener('click', closeSidebar);
      closeBtn.addEventListener('click', closeSidebar);
    }

    if (overlay) {
      overlay.removeEventListener('click', closeSidebar);
      overlay.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeSidebar();
    });

    // إتاحة الدوال في النطاق العام (Global Scope)
    window.openAdminSidebar = openSidebar;
    window.closeAdminSidebar = closeSidebar;
    window.toggleAdminSidebar = function () {
      if (sidebar && sidebar.classList.contains('open')) closeSidebar();
      else openSidebar();
    };
  }

  // التشغيل التلقائي عند جاهزية الـ DOM
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', injectAdminSidebar);
  } else {
    injectAdminSidebar();
  }
})();
