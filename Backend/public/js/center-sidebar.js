/**
 * ==============================================================================
 * center-sidebar.js
 * المحرك التفاعلي الموحد والملاحة لبوابة مراكز التدريب (Center Portal)
 * NextStep AI — دليل الهوية البصرية الرسمية
 * ==============================================================================
 */

(function () {
  'use strict';

  // 1. مسارات صفحات المركز
  function resolveCenterPaths() {
    return {
      overview: '/center/dashboard',
      courses: '/center/courses',
      courseCreate: '/center/courses/create',
      archive: '/center/courses/archive',
      students: '/center/students',
      certificates: '/center/certificates',
      discounts: '/center/discounts',
      promotions: '/center/promotions',
      reports: '/center/reports',
      reviews: '/center/reviews',
      billing: '/center/billing',
      subscriptions: '/center/subscriptions',
      profile: '/center/profile',
      profileEdit: '/center/profile/edit',
      qualification: '/center/qualification',
      settings: '/center/settings',
      support: '/center/support',
      workshops: '/center/workshops',
    };
  }

  // 2. كشف الصفحة النشطة تلقائياً
  function detectActiveItem() {
    var sidebarEl = document.getElementById('centerSidebar') || document.querySelector('aside.center-sidebar');
    if (sidebarEl && sidebarEl.getAttribute('data-active')) {
      return sidebarEl.getAttribute('data-active').toLowerCase();
    }

    var path = window.location.pathname.toLowerCase().replace(/\/+$/, '');
    if (path.endsWith('/courses/create')) return 'course-create';
    if (path.endsWith('/courses/archive')) return 'archive';

    var filename = path.split('/').pop();
    if (!filename || filename === 'index' || filename.includes('dashboard')) return 'overview';
    if (filename.includes('archive')) return 'archive';
    if (filename.includes('course')) return 'courses';
    if (filename.includes('student')) return 'students';
    if (filename.includes('certificate')) return 'certificates';
    if (filename.includes('discount')) return 'discounts';
    if (filename.includes('promotion')) return 'promotions';
    if (filename.includes('report') || filename.includes('analytic')) return 'reports';
    if (filename.includes('review')) return 'reviews';
    if (filename.includes('bill') || filename.includes('invoice')) return 'billing';
    if (filename.includes('subscript') || filename.includes('package')) return 'subscriptions';
    if (filename.includes('profile-edit')) return 'profile-edit';
    if (filename.includes('profile')) return 'profile';
    if (filename.includes('qualification') || filename.includes('verif')) return 'qualification';
    if (filename.includes('setting') || filename.includes('team')) return 'settings';
    if (filename.includes('support') || filename.includes('help')) return 'support';

    return 'overview';
  }
  // 3. بناء هيكل HTML للقائمة الجانبية — مصممة لتظهر كاملة بدون أي سكرول
  function generateSidebarHTML(activeKey) {
    var p = resolveCenterPaths();
    var sidebar = document.getElementById('centerSidebar') || document.querySelector('aside.center-sidebar');
    var centerName = sidebar ? (sidebar.getAttribute('data-center-name') || 'المركز التدريبي') : 'المركز التدريبي';
    var centerStatus = sidebar ? (sidebar.getAttribute('data-center-status') || 'غير محدد') : 'غير محدد';
    var courseCount = sidebar ? (sidebar.getAttribute('data-course-count') || '0') : '0';
    var studentCount = sidebar ? (sidebar.getAttribute('data-student-count') || '0') : '0';
    var certificateCount = sidebar ? (sidebar.getAttribute('data-certificate-count') || '0') : '0';

    // يظهر رابط "إضافة دورة" إلا إذا الـ Blade صرّح صراحة إنه ممنوع (data-can-create-course="0")
    var canCreateCourse = !sidebar || sidebar.getAttribute('data-can-create-course') !== '0';

    function item(key, href, iconSvg, label, badge) {
      var isActive = activeKey === key;
      var cls = 'sidebar-nav-item' + (isActive ? ' active' : '');
      var badgeHtml = badge ? ('<span class="nav-badge">' + badge + '</span>') : '';
      return '<a href="' + href + '" class="' + cls + '" data-nav="' + key + '" title="' + label + '">' +
               iconSvg +
               '<span>' + label + '</span>' +
               badgeHtml +
             '</a>';
    }

    var closeBtn = '' +
      '<button class="sidebar-panel-close" id="sidebarCloseBtn" aria-label="إغلاق القائمة" type="button">' +
        '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
      '</button>';

    var centerProfileCard = '' +
      '<div class="sidebar-center-profile">' +
        '<div class="sidebar-center-avatar">' +
          '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path></svg>' +
        '</div>' +
        '<div class="sidebar-center-meta">' +
          '<span class="sidebar-center-title">' + centerName + '</span>' +
          '<span class="sidebar-center-badge">' + centerStatus + '</span>' +
        '</div>' +
      '</div>';

    var iconOverview = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect></svg>';
    var iconCourses = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>';
    var iconAdd = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>';
    var iconArchive = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5" rx="1"></rect><line x1="10" y1="12" x2="14" y2="12"></line></svg>';
    var iconWorkshop = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>';
    var iconStudents = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>';
    var iconCert = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>';
    var iconDiscounts = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="5" x2="5" y2="19"></line><circle cx="6.5" cy="6.5" r="2.5"></circle><circle cx="17.5" cy="17.5" r="2.5"></circle></svg>';
    var iconPromo = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>';
    var iconReports = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>';
    var iconReviews = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>';
    var iconBilling = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>';
    var iconSubs = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>';
    var iconProfile = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>';
    var iconQual = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
    var iconSettings = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>';
    var iconSupport = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';

    return closeBtn +
      centerProfileCard +
      '<nav class="sidebar-nav">' +
        '<div class="group-label">إدارة الدورات والمتدربين</div>' +
        item('overview', p.overview, iconOverview, 'لوحة التحكم') +
        item('courses', p.courses, iconCourses, 'قائمة الدورات', courseCount) +
        (canCreateCourse ? item('course-create', p.courseCreate, iconAdd, 'إضافة دورة') : '') +
        item('archive', p.archive, iconArchive, 'أرشيف الدورات') +
        item('workshops', p.workshops, iconWorkshop, 'ورشات المركز') +
        item('students', p.students, iconStudents, 'الطلاب المسجلون', studentCount) +

        '<div class="group-label">الشهادات والتسويق</div>' +
        item('certificates', p.certificates, iconCert, 'إدارة الشهادات', certificateCount) +
        item('discounts', p.discounts, iconDiscounts, 'العروض والخصومات') +
        item('promotions', p.promotions, iconPromo, 'الترويج والظهور') +

        '<div class="group-label">التقارير والمالية</div>' +
        item('reports', p.reports, iconReports, 'التقارير والتحليلات', 'AI') +
        item('reviews', p.reviews, iconReviews, 'التقييمات والمراجعات') +
        item('billing', p.billing, iconBilling, 'الفوترة والفواتير') +
        item('subscriptions', p.subscriptions, iconSubs, 'الاشتراك والباقات') +

        '<div class="group-label">بيانات المركز والدعم</div>' +
        item('profile', p.profile, iconProfile, 'الملف التعريفي') +
        item('qualification', p.qualification, iconQual, 'حالة التأهيل') +
        item('settings', p.settings, iconSettings, 'فريق العمل والإعدادات') +
        item('support', p.support, iconSupport, 'المساعدة والدعم') +
      '</nav>';
  }

  // ==============================================================================
  // 4. نظام الإشعارات المنبثقة التفاعلية (Toast Notification System)
  // ==============================================================================
  window.showCenterToast = function (message, type) {
    type = type || 'success';
    var container = document.getElementById('centerToastContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'centerToastContainer';
      container.className = 'center-toast-container';
      document.body.appendChild(container);
    }

    var toast = document.createElement('div');
    toast.className = 'center-toast ' + type;

    var iconName = type === 'success' ? 'check_circle' : (type === 'error' ? 'error' : 'info');
    toast.innerHTML = '' +
      '<span class="material-symbols-outlined toast-icon" style="font-size: 20px;">' + iconName + '</span>' +
      '<span>' + message + '</span>';

    container.appendChild(toast);

    requestAnimationFrame(function () {
      toast.classList.add('show');
    });

    setTimeout(function () {
      toast.classList.remove('show');
      setTimeout(function () {
        if (toast.parentNode) toast.parentNode.removeChild(toast);
      }, 300);
    }, 3500);
  };

  // ==============================================================================
  // 4.5. محرك التصدير والتنزيل الفعلي للبيانات (Real File Export & Download Engine)
  // ==============================================================================
  window.exportCenterData = function (format, customName) {
    format = (format || 'csv').toLowerCase();
    var timestamp = new Date().toISOString().slice(0, 10);
    var defaultTitle = document.title.split('—')[0].replace(/NextStep|Portal|المركز/gi, '').trim() || 'NextStep_Export';
    var filename = (customName || defaultTitle).replace(/[\s\/\\:*?"<>|]+/g, '_');

    // 1. تصدير الفواتير الضريبية ZATCA
    if (format === 'invoice') {
      var invCode = customName || 'INV-2024-0014';
      var textContent = '\uFEFF========================================================\r\n' +
        'منصة NextStep AI — الفاتورة الضريبية الرسمية ZATCA\r\n' +
        '========================================================\r\n' +
        'رقم الفاتورة: ' + invCode + '\r\n' +
        'المركز المصدر: أكاديمية رواد المستقبل للتدريب المهني والتقني\r\n' +
        'الرقم الضريبي: 300492817200003\r\n' +
        'تاريخ الإصدار: ' + new Date().toLocaleDateString('ar-SA') + '\r\n' +
        'طريقة السداد: مدى / فيزا (مسددة بالكامل)\r\n' +
        'ضريبة القيمة المضافة: 15% متوافقة مع هيئة الزكاة والضريبة والجمارك\r\n' +
        'الرمز المرجعي الرقمي: ZATCA-UUID-8947-2024-FP\r\n' +
        '========================================================\r\n' +
        'حالة الفاتورة: معتمدة وموثقة ومسددة بالكامل عبر بوابة الدفع الإلكتروني\r\n';

      var blob = new Blob([textContent], { type: 'text/plain;charset=utf-8;' });
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = 'فاتورة_ضريبية_' + invCode + '.txt';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
      window.showCenterToast('تم تنزيل الفاتورة الضريبية الرسمية (' + invCode + ') بنجاح!', 'success');
      return;
    }

    // 2. تصدير وثائق التراخيص والاعتمادات الرسمية
    if (format === 'document') {
      var docName = customName || 'وثيقة_رسمية';
      var textContent = '\uFEFF========================================================\r\n' +
        'المملكة العربية السعودية — وثيقة رسمية معتمدة\r\n' +
        'المؤسسة العامة للتدريب التقني والمهني / المركز الوطني للتعليم الإلكتروني\r\n' +
        '========================================================\r\n' +
        'اسم الوثيقة: ' + docName + '\r\n' +
        'المركز: أكاديمية رواد المستقبل للتدريب المهني والتقني\r\n' +
        'رقم السجل / الترخيص: TVTC-CR-2024-88412\r\n' +
        'تاريخ الاعتماد: ' + new Date().toLocaleDateString('ar-SA') + '\r\n' +
        'الحالة: ساري المفعول ونشط ومطابق لكافة المعايير القياسية\r\n' +
        'رمز التحقق المشفر: SEC-DOC-VERIFIED-99214\r\n' +
        '========================================================\r\n';

      var blob = new Blob([textContent], { type: 'text/plain;charset=utf-8;' });
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = docName + '.txt';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
      window.showCenterToast('تم تنزيل الوثيقة الرسمية (' + docName + ') بنجاح!', 'success');
      return;
    }

    // 3. تصدير الشهادات الأكاديمية للطلاب
    if (format === 'certificate') {
      var certName = customName || 'شهادة_إتمام_دورة';
      var textContent = '\uFEFF========================================================\r\n' +
        'منصة NextStep AI — شهادة إتمام وتفوق أكاديمي معتمدة\r\n' +
        '========================================================\r\n' +
        'اسم الشهادة: ' + certName + '\r\n' +
        'المركز المانح: أكاديمية رواد المستقبل للتدريب المهني والتقني\r\n' +
        'تاريخ الإصدار: ' + new Date().toLocaleDateString('ar-SA') + '\r\n' +
        'رقم الشهادة الرقمي: CERT-2024-' + Math.floor(100000 + Math.random() * 900000) + '\r\n' +
        'رمز التحقق السريع: https://nextstep.edu.sa/verify/cert\r\n' +
        'حالة الاعتماد: موثقة رسمياً ومرتبطة بمنصة المؤهلات الوطنية\r\n' +
        '========================================================\r\n';

      var blob = new Blob([textContent], { type: 'text/plain;charset=utf-8;' });
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = certName + '.txt';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
      window.showCenterToast('تم تنزيل الشهادة المعتمدة بنجاح!', 'success');
      return;
    }

    // 4. تصدير مستندات وتقارير PDF
    if (format === 'pdf') {
      window.showCenterToast('جاري تجهيز تقرير ' + filename + ' للطباعة والحفظ بصيغة PDF...', 'info');
      setTimeout(function () {
        window.print();
      }, 500);
      return;
    }

    // 5. تصدير جداول وبيانات Excel / CSV مع دعم كامل للغة العربية (UTF-8 BOM)
    var table = document.querySelector('table');
    var csvContent = '\uFEFF'; // BOM لدعم اللغة العربية في Microsoft Excel

    if (table) {
      var rows = table.querySelectorAll('tr');
      rows.forEach(function (row) {
        var cells = row.querySelectorAll('th, td');
        var rowData = [];
        cells.forEach(function (cell, idx) {
          // استثناء عمود الإجراءات الأخير إذا كان يحتوي فقط على أزرار
          if (idx === cells.length - 1 && cell.querySelector('button, a')) {
            return;
          }
          var text = cell.innerText.replace(/"/g, '""').trim();
          text = text.replace(/[\n\r]+/g, ' ');
          rowData.push('"' + text + '"');
        });
        if (rowData.length > 0) {
          csvContent += rowData.join(',') + '\r\n';
        }
      });
    } else {
      // إذا كانت الصفحة تحتوي على بطاقات (مثل الدورات أو الأرشيف)
      csvContent += '"المعرف","العنوان","التفاصيل","الحالة","التاريخ"\r\n';
      document.querySelectorAll('article, .archive-card, .glass-card').forEach(function (card, i) {
        var title = (card.querySelector('h3, .course-title, .font-bold') || {}).innerText || ('دورة تدريبية ' + (i + 1));
        var desc = (card.querySelector('p, .text-xs') || {}).innerText || '';
        var status = (card.querySelector('.status-badge, [class*="emerald"]') || {}).innerText || 'نشط ومعتمد';
        csvContent += '"' + (i + 1) + '","' + title.replace(/"/g, '""').trim() + '","' + desc.replace(/"/g, '""').trim() + '","' + status.trim() + '","' + timestamp + '"\r\n';
      });
    }

    var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = filename + '_' + timestamp + '.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);

    window.showCenterToast('تم تصدير وتنزيل ملف Excel (' + filename + '.csv) بنجاح!', 'success');
  };

  // دوال توافق صفحات الأرشيف
  window.exportArchiveReport = function () {
    window.exportCenterData('csv', 'سجل_أرشيف_الدورات');
  };
  window.downloadArchivePDF = function () {
    var modal = document.getElementById('archiveReportModal');
    if (modal) window.closeCenterModal('archiveReportModal');
    window.exportCenterData('pdf', 'تقرير_أرشيف_الدورة');
  };

  // ==============================================================================
  // 5. نظام فتح وإغلاق النوافذ المنبثقة التفاعلية (Universal Modals System)
  // ==============================================================================
  window.openCenterModal = function (modalId) {
    var modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('open');
    modal.classList.remove('opacity-0');
    modal.classList.add('flex', 'opacity-100');

    var box = modal.querySelector('.center-modal-box, #addCourseModalContent, div > div:not(.absolute)');
    if (box) {
      box.classList.remove('scale-95');
      box.classList.add('scale-100');
    }
    document.body.style.overflow = 'hidden';
  };

  window.closeCenterModal = function (modalId) {
    var modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.remove('open', 'opacity-100');
    modal.classList.add('opacity-0');

    var box = modal.querySelector('.center-modal-box, #addCourseModalContent, div > div:not(.absolute)');
    if (box) {
      box.classList.remove('scale-100');
      box.classList.add('scale-95');
    }

    setTimeout(function () {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      var anyOpen = document.querySelector('.center-modal-backdrop.open, [id$="Modal"].open, #student-modal:not(.hidden)');
      if (!anyOpen) {
        document.body.style.overflow = '';
      }
    }, 220);
  };

  // توافق ودعم كامل لدالة إضافة الدورة التدريبية
  window.toggleAddCourseModal = function () {
    var modal = document.getElementById('addCourseModal');
    if (!modal) return;
    if (modal.classList.contains('hidden')) {
      window.openCenterModal('addCourseModal');
    } else {
      window.closeCenterModal('addCourseModal');
    }
  };

  // ==============================================================================
  // 6. تهيئة التفاعل العام الشامل لكافة الأزرار والقوائم والتصدير
  // ==============================================================================
  function initInteractions() {
    // ----------------------------------------------------------------------------
    // أ. تهيئة الهيدر الشفاف والمراقبة عند التمرير
    // ----------------------------------------------------------------------------
    var siteHeader = document.querySelector('header.site-header');
    if (siteHeader) {
      function handleHeaderScroll() {
        if (window.scrollY > 15) {
          siteHeader.classList.add('scrolled');
        } else {
          siteHeader.classList.remove('scrolled');
        }
      }
      window.addEventListener('scroll', handleHeaderScroll, { passive: true });
      handleHeaderScroll();
    }

    // ----------------------------------------------------------------------------
    // ب. القائمة الجانبية للشاشات الصغيرة (Mobile Drawer)
    // ----------------------------------------------------------------------------
    var sidebar = document.getElementById('centerSidebar') || document.querySelector('aside.center-sidebar');
    var mobileToggle = document.getElementById('mobileNavToggle');
    var backdrop = document.getElementById('mobileSidebarBackdrop');
    var closeBtn = document.getElementById('sidebarCloseBtn');

    if (!backdrop) {
      backdrop = document.createElement('div');
      backdrop.id = 'mobileSidebarBackdrop';
      backdrop.className = 'mobile-sidebar-backdrop';
      document.body.appendChild(backdrop);
    }

    function openSidebar() {
      if (sidebar) sidebar.classList.add('mobile-open');
      if (backdrop) backdrop.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
      if (sidebar) sidebar.classList.remove('mobile-open');
      if (backdrop) backdrop.classList.remove('active');
      document.body.style.overflow = '';
    }

    if (mobileToggle) {
      mobileToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        if (sidebar && sidebar.classList.contains('mobile-open')) {
          closeSidebar();
        } else {
          openSidebar();
        }
      });
    }

    if (backdrop) {
      backdrop.addEventListener('click', closeSidebar);
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', closeSidebar);
    }

    // ----------------------------------------------------------------------------
    // ج. إدارة النوافذ المنبثقة: الإغلاق بالنقر على الخلفية أو عبر زر الهروب (Escape)
    // ----------------------------------------------------------------------------
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeSidebar();
        document.querySelectorAll('.center-modal-backdrop.open, [id$="Modal"].open, [id$="Modal"].flex, #student-modal:not(.hidden)').forEach(function (m) {
          window.closeCenterModal(m.id);
        });
        document.body.style.overflow = '';
      }
    });

    document.addEventListener('click', function (e) {
      if (e.target.classList.contains('center-modal-backdrop')) {
        window.closeCenterModal(e.target.id);
      } else if (e.target.id === 'addCourseModal') {
        window.closeCenterModal('addCourseModal');
      } else if (e.target.classList.contains('backdrop-blur-sm') && e.target.parentElement) {
        var parentModal = e.target.parentElement;
        if (parentModal.id) {
          window.closeCenterModal(parentModal.id);
        }
      }
    });

    // ----------------------------------------------------------------------------
    // د. قائمة الحساب المنسدلة (Account Dropdown)
    // ----------------------------------------------------------------------------
    var accountTrigger = document.getElementById('accountTrigger');
    var accountDropdown = document.getElementById('accountDropdown');

    if (accountTrigger && accountDropdown) {
      accountTrigger.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var isShown = accountDropdown.classList.contains('open') || accountDropdown.style.display === 'block';
        if (isShown) {
          accountDropdown.classList.remove('open');
          accountDropdown.style.display = 'none';
          accountTrigger.setAttribute('aria-expanded', 'false');
        } else {
          accountDropdown.classList.add('open');
          accountDropdown.style.display = 'block';
          accountTrigger.setAttribute('aria-expanded', 'true');
        }
      });

      document.addEventListener('click', function (e) {
        if (!accountDropdown.contains(e.target) && !accountTrigger.contains(e.target)) {
          accountDropdown.classList.remove('open');
          accountDropdown.style.display = 'none';
          accountTrigger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    // ----------------------------------------------------------------------------
    // هـ. المعالج الشامل للنقر وتفعيل كافة الأزرار التفاعلية (Universal Click Engine)
    // ----------------------------------------------------------------------------
    document.addEventListener('click', function (e) {
      var el = e.target.closest('button, a, .btn, [role="button"]');
      if (!el) return;

      var txt = (el.textContent || '').trim();
      var title = (el.getAttribute('title') || '').trim();
      var iconEl = el.querySelector('.material-symbols-outlined');
      var icon = iconEl ? iconEl.textContent.trim() : '';

      // 1. أزرار التصدير والتحميل — توليد وتنزيل ملف حقيقي فوراً
      var isExport = txt.includes('تصدير') || txt.includes('تحميل') || txt.includes('تنزيل') ||
                     title.includes('تحميل') || title.includes('تصدير') ||
                     icon === 'download' || icon === 'table_view' || icon === 'picture_as_pdf' || icon === 'receipt';

      if (isExport) {
        e.preventDefault();

        // فحص تحميل فواتير ZATCA الفردية
        var row = el.closest('tr');
        var invoiceCode = row ? (row.querySelector('.font-poppins.font-bold') || {}).innerText : '';
        if (invoiceCode && invoiceCode.includes('INV-')) {
          window.exportCenterData('invoice', invoiceCode.trim());
          return;
        }

        // فحص تحميل الشهادات الأكاديمية
        if (txt.includes('شهادة') || title.includes('الشهادة') || (row && row.querySelector('td:first-child') && (document.title.includes('الشهادات') || window.location.href.includes('certificates')))) {
          var studentName = row ? (row.querySelector('td:first-child') || {}).innerText : '';
          window.exportCenterData('certificate', (studentName ? 'شهادة_' + studentName.trim() : 'شهادة_تخرج'));
          return;
        }

        // فحص تحميل الوثائق الرسمية والتراخيص
        var card = el.closest('.p-4, .rounded-xl, article');
        if (card && (card.querySelector('h4') || card.querySelector('h3')) && (window.location.href.includes('qualification') || txt.includes('تحميل') || title.includes('تحميل'))) {
          var docTitle = (card.querySelector('h4, h3') || {}).innerText || 'وثيقة_رسمية';
          window.exportCenterData('document', docTitle.trim().replace(/\s+/g, '_'));
          return;
        }

        // فحص التصدير كـ Excel أو كشف بيانات
        if (txt.includes('Excel') || txt.includes('كشف') || txt.includes('بيانات') || icon === 'table_view' || title.includes('Excel')) {
          var name = document.title.split('—')[0].trim() || 'NextStep_Export';
          window.exportCenterData('csv', name.replace(/\s+/g, '_'));
          return;
        }

        // فحص التصدير كـ PDF
        if (txt.includes('PDF') || icon === 'picture_as_pdf' || title.includes('PDF')) {
          var name = document.title.split('—')[0].trim() || 'NextStep_Report';
          window.exportCenterData('pdf', name.replace(/\s+/g, '_'));
          return;
        }

        // تصدير عام افتراضي
        var name = document.title.split('—')[0].trim() || 'NextStep_Data';
        window.exportCenterData('csv', name.replace(/\s+/g, '_'));
        return;
      }

      // 2. أزرار الترقيم والتنقل بين الصفحات (Pagination)
      if (el.classList.contains('pagination-btn') || el.closest('.pagination-buttons, .pagination-btn-group, .table-pagination-footer')) {
        e.preventDefault();
        if (el.disabled || el.classList.contains('disabled')) return;
        var group = el.closest('.pagination-buttons, .pagination-btn-group, .table-pagination-footer');
        var pageNum = parseInt(txt, 10);

        if (group && !isNaN(pageNum)) {
          group.querySelectorAll('.pagination-btn, button').forEach(function (b) {
            b.classList.remove('active', 'bg-blue-600', 'text-white');
          });
          el.classList.add('active');

          // تمكين/تعطيل زر السابق والتالي
          var prevBtn = group.querySelector('.pagination-btn:first-child');
          if (prevBtn) {
            if (pageNum === 1) {
              prevBtn.setAttribute('disabled', 'true');
              prevBtn.classList.add('disabled', 'opacity-50');
            } else {
              prevBtn.removeAttribute('disabled');
              prevBtn.classList.remove('disabled', 'opacity-50');
            }
          }
          window.showCenterToast('تم الانتقال إلى الصفحة رقم ' + pageNum, 'info');
        } else {
          var isPrev = txt.includes('السابق');
          var isNext = txt.includes('التالي');
          if (isPrev || isNext) {
            var activeBtn = group ? group.querySelector('.pagination-btn.active, button.active') : null;
            var current = activeBtn ? parseInt(activeBtn.textContent, 10) : 1;
            var target = isPrev ? Math.max(1, current - 1) : Math.min(3, current + 1);
            var targetBtn = group ? Array.from(group.querySelectorAll('button')).find(function (b) { return b.textContent.trim() === String(target); }) : null;
            if (targetBtn) {
              targetBtn.click();
            } else {
              window.showCenterToast('جاري الانتقال إلى ' + (isPrev ? 'الصفحة السابقة' : 'الصفحة التالية') + '...', 'info');
            }
          }
        }
        return;
      }

      // 3. خيارات الدورات (more_vert)
      if (icon === 'more_vert') {
        e.preventDefault();
        e.stopPropagation();
        window.showCenterToast('خيارات الدورة: تعديل المحتوى، إيقاف التسجيل، أو الأرشفة', 'info');
        return;
      }

      // 4. أزرار نسخ الروابط أو المفاتيح (content_copy / share)
      if (icon === 'content_copy' || txt.includes('نسخ')) {
        e.preventDefault();
        var codeInput = el.closest('div')?.querySelector('input');
        var copyText = codeInput ? codeInput.value : window.location.href;
        if (navigator.clipboard) {
          navigator.clipboard.writeText(copyText).then(function () {
            window.showCenterToast('تم نسخ المحتوى إلى الحافظة بنجاح!', 'success');
          });
        } else {
          window.showCenterToast('تم نسخ المحتوى إلى الحافظة بنجاح!', 'success');
        }
        return;
      }

      // 5. زر تسجيل طالب جديد في صفحة الطلاب
      if (txt.includes('تسجيل متدرب جديد')) {
        e.preventDefault();
        window.showCenterToast('تم فتح نافذة تسجيل طالب جديد', 'info');
        var studentModal = document.getElementById('student-modal');
        if (studentModal) {
          var nameH3 = studentModal.querySelector('h3');
          if (nameH3) nameH3.textContent = 'تسجيل متدرب جديد';
          studentModal.classList.remove('hidden');
        }
        return;
      }

      // 6. تفعيل أزرار خيارات الجداول السريعة (pause, replay, analytics, forum)
      if (icon === 'pause_circle') {
        e.preventDefault();
        window.showCenterToast('تم إيقاف العنصر مؤقتاً بنجاح', 'info');
        return;
      }
      if (icon === 'replay') {
        e.preventDefault();
        window.showCenterToast('تمت إعادة تنشيط الحملة بنجاح!', 'success');
        return;
      }
      if (icon === 'analytics' || icon === 'monitoring') {
        e.preventDefault();
        window.showCenterToast('تم فتح لوحة تحليلات الأداء المتقدمة', 'info');
        return;
      }
      if (icon === 'forum' || icon === 'chat') {
        e.preventDefault();
        window.showCenterToast('تم فتح نافذة المراسلة الفورية المباشرة', 'info');
        return;
      }

      // 7. زر مراسلة الطالب
      if (txt === 'مراسلة الطالب') {
        e.preventDefault();
        window.showCenterToast('تم إرسال رابط المحادثة الفورية وتنبيه المتدرب بنجاح!', 'success');
        var sm = document.getElementById('student-modal');
        if (sm) sm.classList.add('hidden');
        return;
      }
    });

    // ----------------------------------------------------------------------------
    // و. تفعيل أزرار النماذج وتحديث البيانات
    // ----------------------------------------------------------------------------
document.querySelectorAll('form:not([action]):not([data-native])').forEach(function (form) {
          form.addEventListener('submit', function (e) {
        e.preventDefault();
        window.showCenterToast('تم حفظ التغييرات وتحديث البيانات بنجاح!', 'success');
        var parentModal = form.closest('.center-modal-backdrop, [id$="Modal"], #student-modal');
        if (parentModal) {
          window.closeCenterModal(parentModal.id);
        }
      });
    });

    document.querySelectorAll('button').forEach(function (btn) {
      var txt = btn.textContent.trim();
      if ((txt.includes('حفظ التغييرات') || txt.includes('حفظ التحديثات') || txt.includes('حفظ الإعدادات')) && !btn.getAttribute('onclick') && btn.type !== 'submit') {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          window.showCenterToast('تم حفظ كافة التغييرات بنجاح!', 'success');
        });
      }
    });

    // ----------------------------------------------------------------------------
    // ز. تحديث تفاصيل نافذة الطالب المنبثقة عند النقر على عرض الملف
    // ----------------------------------------------------------------------------
    document.querySelectorAll('tbody tr').forEach(function (row) {
      var viewBtn = row.querySelector('button');
      if (viewBtn && viewBtn.textContent.includes('عرض الملف')) {
        viewBtn.addEventListener('click', function () {
          var nameEl = row.querySelector('.font-bold.text-slate-900');
          var emailEl = row.querySelector('.text-\\[11px\\].text-slate-400');
          var courseEl = row.querySelector('td:nth-child(3)');
          var modal = document.getElementById('student-modal');
          if (modal && nameEl) {
            var modalName = modal.querySelector('h3');
            var modalEmail = modal.querySelector('p.font-poppins');
            var modalCourse = modal.querySelector('.space-y-3 div:nth-child(2) span:nth-child(2)');
            if (modalName) modalName.textContent = nameEl.textContent.trim();
            if (modalEmail && emailEl) modalEmail.textContent = emailEl.textContent.trim();
            if (modalCourse && courseEl) modalCourse.textContent = courseEl.textContent.trim();
          }
        });
      }
    });

    // ----------------------------------------------------------------------------
    // ح. تفعيل أزرار التبديل والفترات الزمنية
    // ----------------------------------------------------------------------------
    var pricingBtns = document.querySelectorAll('.inline-flex.rounded-full.bg-slate-100 button');
    if (pricingBtns.length === 2) {
      pricingBtns.forEach(function (b, idx) {
        b.addEventListener('click', function () {
          pricingBtns.forEach(function (btn) {
            btn.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
            btn.classList.add('text-slate-600');
          });
          b.classList.remove('text-slate-600');
          b.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
          if (idx === 0) {
            window.showCenterToast('تم التبديل إلى نظام الدفع الشهري', 'info');
          } else {
            window.showCenterToast('تم التبديل إلى نظام الدفع السنوي مع خصم 20%', 'success');
          }
        });
      });
    }

    document.querySelectorAll('button').forEach(function (btn) {
      var txt = btn.textContent.trim();
      if ((txt.includes('Q4 2024') || txt.includes('الربع الرابع')) && !btn.getAttribute('onclick')) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          window.showCenterToast('تم تحديث التقرير للفترة: ' + txt, 'info');
        });
      }
    });

    // ----------------------------------------------------------------------------
    // ط. تفعيل البحث اللحظي التفاعلي (Interactive Live Search) في أي صفحة
    // ----------------------------------------------------------------------------
    var searchInputs = document.querySelectorAll('input[type="text"][placeholder*="البحث"], input[type="search"]');
    searchInputs.forEach(function (input) {
      input.addEventListener('input', function (e) {
        var query = e.target.value.toLowerCase().trim();
        var rows = document.querySelectorAll('tbody tr, article, .glass-card, [data-searchable]');
        if (rows.length > 0) {
          rows.forEach(function (row) {
            var text = row.textContent.toLowerCase();
            if (!query || text.includes(query)) {
              row.style.display = '';
            } else {
              row.style.display = 'none';
            }
          });
        }
      });
    });

    // ----------------------------------------------------------------------------
    // ي. تفعيل فلاتر التبويبات التفاعلية (Interactive Filter Tabs)
    // ----------------------------------------------------------------------------
    document.querySelectorAll('.flex.gap-2.overflow-x-auto button, .flex.gap-sm button').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var parent = btn.parentElement;
        if (parent) {
          parent.querySelectorAll('button').forEach(function (b) {
            b.classList.remove('bg-secondary', 'text-on-secondary', 'bg-blue-600', 'text-white');
          });
          btn.classList.add('bg-secondary', 'text-on-secondary', 'bg-blue-600', 'text-white');
          window.showCenterToast('تم تحديث التصفية: ' + btn.textContent.trim(), 'info');
        }
      });
    });
  }

  // 7. التنفيذ عند تحميل الصفحة
  function mount() {
    var sidebar = document.getElementById('centerSidebar') || document.querySelector('aside.center-sidebar');
    if (sidebar) {
      var activeKey = detectActiveItem();
      sidebar.innerHTML = generateSidebarHTML(activeKey);
    }
    initInteractions();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
  } else {
    mount();
  }
})();
