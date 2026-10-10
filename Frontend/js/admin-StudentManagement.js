/**
 * admin-StudentManagement.js
 * المحرك التفاعلي الشامل لإدارة شؤون الطلاب — NextStep AI
 * متوافق 100% مع الهوية البصرية والنوافذ المنبثقة، والفرز والبحث، والتجاوب مع جميع الشاشات.
 */

// =========================================================================
// 1. الوظائف العامة المتاحة فوراً على نطاق window
// =========================================================================

// نظام التنبيهات العائمة (Toast Notifications)
let toastTimer = null;
window.showToast = function(message) {
  let toast = document.getElementById('adminToastNotify');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'adminToastNotify';
    toast.className = 'admin-toast-notify';
    toast.innerHTML = `
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5">
        <polyline points="20 6 9 17 4 12"/>
      </svg>
      <span id="toastNotifyText"></span>
    `;
    document.body.appendChild(toast);
  }
  const textSpan = toast.querySelector('#toastNotifyText');
  if (textSpan) textSpan.textContent = message;

  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    toast.classList.remove('show');
  }, 3200);
};

// إدارة فتح وإغلاق النوافذ المنبثقة (Modals)
window.openModal = function(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
};

window.closeModal = function(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.remove('open');
    document.body.style.overflow = '';
  }
};

// محاكاة إطلاق حملة الذكاء الاصطناعي
window.triggerAiCampaign = function() {
  window.openModal('modalAiCampaign');
};

window.launchAiCampaignConfirmed = function() {
  window.closeModal('modalAiCampaign');
  window.showToast('🚀 تم بنجاح إطلاق حملة إعادة التفاعل الذكية لـ 1,230 طالباً!');
};

// تصدير البيانات بصيغ مختلفة
window.triggerExportModal = function() {
  window.openModal('modalExportData');
};

window.executeExport = function(format) {
  window.closeModal('modalExportData');
  const fmt = (format || 'excel').toUpperCase();
  window.showToast(`جاري تجهيز وتصدير سجلات الطلاب بصيغة ${fmt}...`);
  setTimeout(() => {
    window.showToast(`تم تنزيل ملف بيانات الطلاب (${fmt}) بنجاح!`);
  }, 1100);
};

// =========================================================================
// 2. التهيئة التفاعلية عند اكتمال تحميل هيكل المستند (DOMContentLoaded)
// =========================================================================
document.addEventListener('DOMContentLoaded', () => {

  // -----------------------------------------------------------------------
  // أ. إدارة القائمة الجانبية للشاشات الصغيرة (Off-Canvas Mobile Drawer)
  // -----------------------------------------------------------------------
  const mobileNavToggle = document.getElementById('mobileNavToggle');
  const adminSidebar = document.getElementById('adminSidebar');
  const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  function openSidebar() {
    if (adminSidebar) adminSidebar.classList.add('open');
    if (sidebarOverlay) sidebarOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    if (adminSidebar) adminSidebar.classList.remove('open');
    if (sidebarOverlay) sidebarOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  const btnOpenMobileDrawer = document.getElementById('btnOpenMobileDrawer');

  if (mobileNavToggle) mobileNavToggle.addEventListener('click', openSidebar);
  if (btnOpenMobileDrawer) btnOpenMobileDrawer.addEventListener('click', openSidebar);
  if (sidebarCloseBtn) sidebarCloseBtn.addEventListener('click', closeSidebar);
  if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);

  // إغلاق الدرج الجانبي والنوافذ المنبثقة بزر Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeSidebar();
      document.querySelectorAll('.modal-backdrop-wrap.open').forEach(modal => {
        modal.classList.remove('open');
      });
      document.body.style.overflow = '';
    }
  });

  // -----------------------------------------------------------------------
  // ب. إدارة القائمة المنسدلة لحساب المشرف في الهيدر (Account Dropdown)
  // -----------------------------------------------------------------------
  const accountTrigger = document.getElementById('accountTrigger');
  const accountDropdown = document.getElementById('accountDropdown');

  if (accountTrigger && accountDropdown) {
    accountTrigger.addEventListener('click', function(e) {
      e.stopPropagation();
      const isOpen = accountDropdown.classList.toggle('open');
      accountTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function(e) {
      if (!accountDropdown.contains(e.target) && !accountTrigger.contains(e.target)) {
        accountDropdown.classList.remove('open');
        accountTrigger.setAttribute('aria-expanded', 'false');
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && accountDropdown.classList.contains('open')) {
        accountDropdown.classList.remove('open');
        accountTrigger.setAttribute('aria-expanded', 'false');
        accountTrigger.focus();
      }
    });
  }

  // -----------------------------------------------------------------------
  // ج. زر التحديث اللحظي لبيانات المنظومة
  // -----------------------------------------------------------------------
  const topbarRefreshBtn = document.getElementById('topbarRefreshBtn');
  const topbarRefreshIcon = document.getElementById('topbarRefreshIcon');
  if (topbarRefreshBtn && topbarRefreshIcon) {
    topbarRefreshBtn.addEventListener('click', function () {
      topbarRefreshIcon.style.transition = 'transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
      topbarRefreshIcon.style.transform = 'rotate(360deg)';
      topbarRefreshBtn.disabled = true;
      window.showToast('جاري مزامنة بيانات شؤون الطلاب مع السحابة...');
      setTimeout(function () {
        topbarRefreshIcon.style.transition = 'none';
        topbarRefreshIcon.style.transform = 'rotate(0deg)';
        topbarRefreshBtn.disabled = false;
        window.showToast('تمت مزامنة بيانات الطلاب بنجاح (12,450 طالباً)');
      }, 800);
    });
  }

  // تأثير التمرير للشفافية في الهيدر
  const siteHeader = document.querySelector('header.site-header') || document.querySelector('.global-topbar');
  if (siteHeader) {
    window.addEventListener('scroll', function () {
      siteHeader.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
  }

  // إغلاق النوافذ عند النقر على الخلفية المعتمة
  document.querySelectorAll('.modal-backdrop-wrap').forEach(backdrop => {
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) {
        window.closeModal(backdrop.id);
      }
    });
  });

  // إغلاق النوافذ بمفتاح Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-backdrop-wrap.open').forEach(modal => {
        window.closeModal(modal.id);
      });
    }
  });

  // -----------------------------------------------------------------------
  // د. إدارة التحديد وشريط الإجراءات الجماعية (Bulk Selection)
  // -----------------------------------------------------------------------
  const checkSelectAll = document.getElementById('checkSelectAll');
  const bulkActionsToolbar = document.getElementById('bulkActionsToolbar');
  const selectedCountNum = document.getElementById('selectedCountNum');
  const getRowCheckboxes = () => document.querySelectorAll('.student-row-check');

  function updateBulkSelectionUI() {
    const allRows = getRowCheckboxes();
    const checkedBoxes = Array.from(allRows).filter(cb => cb.checked);
    const count = checkedBoxes.length;

    if (selectedCountNum) selectedCountNum.textContent = count;

    if (count > 0) {
      if (bulkActionsToolbar) bulkActionsToolbar.style.display = 'flex';
      allRows.forEach(cb => {
        const row = cb.closest('tr');
        if (row) {
          if (cb.checked) row.classList.add('row-selected');
          else row.classList.remove('row-selected');
        }
      });
    } else {
      if (bulkActionsToolbar) bulkActionsToolbar.style.display = 'none';
      allRows.forEach(cb => {
        const row = cb.closest('tr');
        if (row) row.classList.remove('row-selected');
      });
    }

    if (checkSelectAll) {
      checkSelectAll.checked = (allRows.length > 0 && checkedBoxes.length === allRows.length);
      checkSelectAll.indeterminate = (count > 0 && count < allRows.length);
    }
  }

  if (checkSelectAll) {
    checkSelectAll.addEventListener('change', () => {
      getRowCheckboxes().forEach(cb => {
        cb.checked = checkSelectAll.checked;
      });
      updateBulkSelectionUI();
    });
  }

  document.addEventListener('change', (e) => {
    if (e.target.classList.contains('student-row-check')) {
      updateBulkSelectionUI();
    }
  });

  // تشغيل أولي لحالة التحديد
  updateBulkSelectionUI();

  // تنفيذ الحذف الجماعي للطلاب المحددين
  window.triggerBulkDelete = function() {
    const checked = Array.from(getRowCheckboxes()).filter(cb => cb.checked);
    if (checked.length === 0) {
      window.showToast('يرجى تحديد طالب واحد على الأقل أولاً');
      return;
    }
    window.openModal('modalConfirmDelete');
  };

  window.executeConfirmedDelete = function() {
    const checked = Array.from(getRowCheckboxes()).filter(cb => cb.checked);
    const delCount = checked.length;
    checked.forEach(cb => {
      const row = cb.closest('tr');
      if (row) row.remove();
    });
    window.closeModal('modalConfirmDelete');
    updateBulkSelectionUI();
    filterTableRows();
    updateStudentCounts(-delCount);
    window.showToast(`تم حذف ${delCount} طالب بنجاح من المنظومة.`);
  };

  // تفعيل جماعي لحسابات الطلاب المحددين
  window.triggerBulkActivate = function() {
    const checked = Array.from(getRowCheckboxes()).filter(cb => cb.checked);
    if (checked.length === 0) {
      window.showToast('يرجى تحديد طالب واحد على الأقل أولاً');
      return;
    }
    checked.forEach(cb => {
      const row = cb.closest('tr');
      if (row) {
        row.setAttribute('data-status', 'نشط');
        const badge = row.querySelector('.account-status-badge');
        if (badge) {
          badge.className = 'account-status-badge active';
          badge.innerHTML = '<span class="status-dot-pulse"></span><span>نشط</span>';
        }
      }
    });
    window.showToast(`تم تفعيل حسابات ${checked.length} طالب بنجاح!`);
  };

  // تطبيق التعديل الجماعي المخصص للحالة
  window.applyBulkStatusEdit = function() {
    const checked = Array.from(getRowCheckboxes()).filter(cb => cb.checked);
    if (checked.length === 0) {
      window.showToast('يرجى تحديد طالب واحد على الأقل أولاً');
      return;
    }
    const selectEl = document.getElementById('bulkNewStatus');
    const newStatus = selectEl ? selectEl.value : 'نشط';
    const badgeClass = newStatus === 'نشط' ? 'active' : (newStatus === 'معلق' ? 'suspended' : 'inactive');

    checked.forEach(cb => {
      const row = cb.closest('tr');
      if (row) {
        row.setAttribute('data-status', newStatus);
        const badge = row.querySelector('.account-status-badge');
        if (badge) {
          badge.className = `account-status-badge ${badgeClass}`;
          badge.innerHTML = `<span class="status-dot-pulse"></span><span>${newStatus}</span>`;
        }
      }
    });

    window.closeModal('modalBulkEdit');
    window.showToast(`تم تحديث حالة ${checked.length} طالب إلى "${newStatus}" بنجاح!`);
  };

  // -----------------------------------------------------------------------
  // هـ. محرك البحث الذكي والفلترة متعددة المستويات
  // -----------------------------------------------------------------------
  const searchInput = document.getElementById('studentSearchInput');
  const filterStage = document.getElementById('filterStage');
  const filterStatus = document.getElementById('filterStatus');
  const filterUniversity = document.getElementById('filterUniversity');
  const filterMajor = document.getElementById('filterMajor');
  const filterLastActivity = document.getElementById('filterLastActivity');
  const btnResetFilters = document.getElementById('btnResetFilters');

  function filterTableRows() {
    const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
    const stageVal = filterStage ? filterStage.value : 'all';
    const statusVal = filterStatus ? filterStatus.value : 'all';
    const univVal = filterUniversity ? filterUniversity.value : 'all';
    const majorVal = filterMajor ? filterMajor.value : 'all';

    const tableRows = document.querySelectorAll('#studentsTableBody tr:not(#emptySearchRow)');
    let visibleCount = 0;

    tableRows.forEach(row => {
      const name = (row.getAttribute('data-name') || '').toLowerCase();
      const email = (row.getAttribute('data-email') || '').toLowerCase();
      const stage = (row.getAttribute('data-stage') || '').toLowerCase();
      const status = (row.getAttribute('data-status') || '').toLowerCase();
      const university = (row.getAttribute('data-university') || '').toLowerCase();
      const major = (row.getAttribute('data-major') || '').toLowerCase();

      const matchQuery = !query || name.includes(query) || email.includes(query) || university.includes(query) || major.includes(query);
      const matchStage = stageVal === 'all' || stage === stageVal.toLowerCase();
      const matchStatus = statusVal === 'all' || status === statusVal.toLowerCase();
      const matchUniv = univVal === 'all' || university.includes(univVal.toLowerCase());
      const matchMajor = majorVal === 'all' || major.includes(majorVal.toLowerCase());

      if (matchQuery && matchStage && matchStatus && matchUniv && matchMajor) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    // إدارة صف النتائج الفارغة
    let emptyRow = document.getElementById('emptySearchRow');
    if (visibleCount === 0) {
      if (!emptyRow) {
        const tbody = document.getElementById('studentsTableBody');
        if (tbody) {
          emptyRow = document.createElement('tr');
          emptyRow.id = 'emptySearchRow';
          emptyRow.innerHTML = `
            <td colspan="8" style="text-align: center; padding: 48px 20px; color: var(--ns-gray-500);">
              <div style="display:flex; flex-direction:column; align-items:center; gap:12px;">
                <svg viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.8" style="color:var(--ns-gray-400);">
                  <circle cx="11" cy="11" r="8"></circle>
                  <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <span style="font-weight:700; font-size:15px; color:var(--ns-navy);">لم يتم العثور على أي طالب يطابق معايير البحث</span>
                <span style="font-size:12.5px; color:var(--ns-gray-500);">جرب البحث بكلمات أخرى أو قم بإعادة ضبط الفلاتر الحالية.</span>
              </div>
            </td>
          `;
          tbody.appendChild(emptyRow);
        }
      } else {
        emptyRow.style.display = '';
      }
    } else if (emptyRow) {
      emptyRow.style.display = 'none';
    }

    const entriesInfo = document.getElementById('paginationEntriesInfo');
    if (entriesInfo) {
      entriesInfo.textContent = `عرض ${visibleCount} من أصل 12,450 طالباً`;
    }
  }

  if (searchInput) searchInput.addEventListener('input', filterTableRows);
  if (filterStage) filterStage.addEventListener('change', filterTableRows);
  if (filterStatus) filterStatus.addEventListener('change', filterTableRows);
  if (filterUniversity) filterUniversity.addEventListener('change', filterTableRows);
  if (filterMajor) filterMajor.addEventListener('change', filterTableRows);
  if (filterLastActivity) filterLastActivity.addEventListener('change', () => {
    filterTableRows();
    window.showToast('تم تطبيق فلترة آخر تفاعل');
  });

  if (btnResetFilters) {
    btnResetFilters.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      if (filterStage) filterStage.value = 'all';
      if (filterStatus) filterStatus.value = 'all';
      if (filterUniversity) filterUniversity.value = 'all';
      if (filterMajor) filterMajor.value = 'all';
      if (filterLastActivity) filterLastActivity.value = 'all';
      filterTableRows();
      window.showToast('تمت إعادة ضبط جميع الفلاتر بنجاح');
    });
  }

  // اختصار لوحة المفاتيح Ctrl + K للبحث
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (searchInput) {
        searchInput.focus();
        searchInput.select();
      }
    }
  });

  // -----------------------------------------------------------------------
  // و. إضافة طالب جديد عبر النموذج المنبثق (#formAddStudent)
  // -----------------------------------------------------------------------
  const formAddStudent = document.getElementById('formAddStudent');
  if (formAddStudent) {
    formAddStudent.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = (document.getElementById('newStudentName').value || '').trim();
      const email = (document.getElementById('newStudentEmail').value || '').trim();
      const stage = document.getElementById('newStudentStage').value;
      const status = document.getElementById('newStudentStatus').value;
      const university = (document.getElementById('newStudentUniv').value || '').trim();
      const major = (document.getElementById('newStudentMajor').value || '').trim();

      if (!name || !email || !university || !major) {
        window.showToast('يرجى ملء جميع الحقول المطلوبة');
        return;
      }

      // حساب الأحرف الأولى للاسم
      const words = name.split(/\s+/).filter(Boolean);
      const initials = words.length >= 2 ? (words[0][0] + words[1][0]) : (words[0] ? words[0].slice(0, 2) : 'ط');

      const stageBadgeClass = stage === 'مدرسي' ? 'school' : (stage === 'خريج' ? 'graduate' : 'college');
      const statusBadgeClass = status === 'نشط' ? 'active' : (status === 'معلق' ? 'suspended' : 'inactive');

      const tbody = document.getElementById('studentsTableBody');
      if (tbody) {
        const newRow = document.createElement('tr');
        newRow.setAttribute('data-name', name);
        newRow.setAttribute('data-email', email);
        newRow.setAttribute('data-stage', stage);
        newRow.setAttribute('data-university', university);
        newRow.setAttribute('data-major', major);
        newRow.setAttribute('data-status', status);

        newRow.innerHTML = `
          <td class="col-checkbox">
            <input type="checkbox" class="custom-checkbox student-row-check">
          </td>
          <td>
            <div class="student-profile-cell">
              <div class="student-avatar-box">${initials}</div>
              <div class="student-name-email">
                <span class="student-full-name">${name}</span>
                <span class="student-email-link">${email}</span>
              </div>
            </div>
          </td>
          <td>
            <span class="stage-pill ${stageBadgeClass}">${stage}</span>
          </td>
          <td>
            <span class="univ-name-text">${university}</span>
          </td>
          <td>
            <div class="major-cell-wrap">
              <span class="major-icon-tag">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
              </span>
              <span>${major}</span>
            </div>
          </td>
          <td>
            <div class="ai-match-progress-wrap">
              <span class="ai-match-pct-text">95%</span>
              <div class="ai-match-bar-track">
                <div class="ai-match-bar-fill mint" style="width: 95%;"></div>
              </div>
            </div>
          </td>
          <td>
            <span class="account-status-badge ${statusBadgeClass}">
              <span class="status-dot-pulse"></span>
              <span>${status}</span>
            </span>
          </td>
          <td>
            <button type="button" class="action-icon-trigger" title="خيارات الطالب" onclick="openStudentDetails(this)">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
            </button>
          </td>
        `;

        tbody.insertBefore(newRow, tbody.firstChild);
        window.closeModal('modalAddStudent');
        formAddStudent.reset();
        updateStudentCounts(1);
        filterTableRows();
        updateBulkSelectionUI();
        window.showToast(`تمت إضافة الطالب "${name}" بنجاح إلى منظومة الطلاب!`);
      }
    });
  }

  // -----------------------------------------------------------------------
  // ز. عرض وتعديل تفاصيل الطالب (Student Details Modal)
  // -----------------------------------------------------------------------
  let currentTargetRow = null;

  window.openStudentDetails = function(triggerBtn) {
    const row = triggerBtn ? triggerBtn.closest('tr') : null;
    if (!row) return;

    currentTargetRow = row;
    const name = row.getAttribute('data-name') || '';
    const email = row.getAttribute('data-email') || '';
    const stage = row.getAttribute('data-stage') || 'جامعي';
    const status = row.getAttribute('data-status') || 'نشط';
    const university = row.getAttribute('data-university') || '';
    const major = row.getAttribute('data-major') || '';

    // ملء بيانات نافذة التفاصيل إذا كانت موجودة
    const detailName = document.getElementById('detailStudentName');
    const detailEmail = document.getElementById('detailStudentEmail');
    const detailStage = document.getElementById('detailStudentStage');
    const detailStatus = document.getElementById('detailStudentStatus');
    const detailUniv = document.getElementById('detailStudentUniv');
    const detailMajor = document.getElementById('detailStudentMajor');

    if (detailName) detailName.value = name;
    if (detailEmail) detailEmail.value = email;
    if (detailStage) detailStage.value = stage;
    if (detailStatus) detailStatus.value = status;
    if (detailUniv) detailUniv.value = university;
    if (detailMajor) detailMajor.value = major;

    window.openModal('modalStudentDetails');
  };

  // حفظ التعديلات على الطالب
  window.saveStudentDetails = function() {
    if (!currentTargetRow) {
      window.closeModal('modalStudentDetails');
      return;
    }
    const name = document.getElementById('detailStudentName').value;
    const email = document.getElementById('detailStudentEmail').value;
    const stage = document.getElementById('detailStudentStage').value;
    const status = document.getElementById('detailStudentStatus').value;
    const university = document.getElementById('detailStudentUniv').value;
    const major = document.getElementById('detailStudentMajor').value;

    currentTargetRow.setAttribute('data-name', name);
    currentTargetRow.setAttribute('data-email', email);
    currentTargetRow.setAttribute('data-stage', stage);
    currentTargetRow.setAttribute('data-status', status);
    currentTargetRow.setAttribute('data-university', university);
    currentTargetRow.setAttribute('data-major', major);

    const nameSpan = currentTargetRow.querySelector('.student-full-name');
    if (nameSpan) nameSpan.textContent = name;
    const emailSpan = currentTargetRow.querySelector('.student-email-link');
    if (emailSpan) emailSpan.textContent = email;

    const stageSpan = currentTargetRow.querySelector('.stage-pill');
    if (stageSpan) {
      stageSpan.textContent = stage;
      stageSpan.className = `stage-pill ${stage === 'مدرسي' ? 'school' : (stage === 'خريج' ? 'graduate' : 'college')}`;
    }

    const univSpan = currentTargetRow.querySelector('.univ-name-text');
    if (univSpan) univSpan.textContent = university;

    const majorSpan = currentTargetRow.querySelector('.major-cell-wrap span:last-child');
    if (majorSpan) majorSpan.textContent = major;

    const statusBadge = currentTargetRow.querySelector('.account-status-badge');
    if (statusBadge) {
      const cls = status === 'نشط' ? 'active' : (status === 'معلق' ? 'suspended' : 'inactive');
      statusBadge.className = `account-status-badge ${cls}`;
      statusBadge.innerHTML = `<span class="status-dot-pulse"></span><span>${status}</span>`;
    }

    window.closeModal('modalStudentDetails');
    window.showToast(`تم حفظ تعديلات ملف الطالب "${name}" بنجاح!`);
  };

  // حذف طالب فردي من نافذة التفاصيل
  window.deleteSingleStudent = function() {
    if (currentTargetRow) {
      const name = currentTargetRow.getAttribute('data-name');
      currentTargetRow.remove();
      window.closeModal('modalStudentDetails');
      updateStudentCounts(-1);
      updateBulkSelectionUI();
      filterTableRows();
      window.showToast(`تم حذف الطالب "${name}" من المنظومة بنجاح.`);
    }
  };

  // -----------------------------------------------------------------------
  // ح. أزرار الترقيم والانتقال بين الصفحات (Pagination)
  // -----------------------------------------------------------------------
  window.changePage = function(target) {
    const pageButtons = document.querySelectorAll('.pagination-controls-nav .page-nav-btn:not(#btnPrevPage):not(#btnNextPage)');
    let activePage = 1;
    pageButtons.forEach(btn => {
      if (btn.classList.contains('active')) {
        activePage = parseInt(btn.textContent.replace(/,/g, '')) || 1;
      }
    });

    let newPage = activePage;
    if (target === 'prev') {
      newPage = Math.max(1, activePage - 1);
    } else if (target === 'next') {
      newPage = activePage + 1;
    } else if (typeof target === 'number') {
      newPage = target;
    }

    pageButtons.forEach(btn => {
      const p = parseInt(btn.textContent.replace(/,/g, ''));
      if (p === newPage) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });

    const entriesInfo = document.getElementById('paginationEntriesInfo');
    if (entriesInfo) {
      const start = (newPage - 1) * 10 + 1;
      const end = start + 9;
      entriesInfo.textContent = `عرض ${start}-${end} من أصل 12,450 طالباً (الصفحة ${newPage})`;
    }

    // تمرير خفيف وسلس إلى أعلى الجدول
    const tableContainer = document.querySelector('.table-card-container');
    if (tableContainer) {
      tableContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    window.showToast(`تم الانتقال إلى الصفحة رقم ${newPage}`);
  };

  // -----------------------------------------------------------------------
  // ط. دوال مساعدة لتحديث الأرقام الإجمالية
  // -----------------------------------------------------------------------
  function updateStudentCounts(delta) {
    const totalPill = document.querySelector('.student-total-pill .badge-count');
    const kpiTotal = document.querySelector('.kpi-stats-grid .kpi-number-big');

    let current = 12450;
    if (totalPill) {
      const m = totalPill.textContent.match(/\d+[\d,]*/);
      if (m) current = parseInt(m[0].replace(/,/g, '')) || current;
    }

    const updated = Math.max(0, current + delta);
    const formatted = updated.toLocaleString('en-US');

    if (totalPill) totalPill.textContent = `${formatted} طالب`;
    if (kpiTotal) kpiTotal.textContent = formatted;
  }
});
