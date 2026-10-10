/**
 * ==============================================================================
 * admin-universitiesManagement.js
 * المحرك التفاعلي الشامل لإدارة الجامعات والمؤسسات الأكاديمية — NextStep AI
 * متوافق 100% مع الهوية البصرية الرسمية ومع الصورة المرجعية المرفقة
 * ==============================================================================
 */

// علامة تشير إلى التحميل الأولي لعرض القائمة المنسدلة المفتوحة كما بالصورة
let isInitialPageLoad = true;

// ------------------------------------------------------------------------------
// 1. قاعدة بيانات الجامعات الأولية مع الشعارات الرسمية المتطابقة
// ------------------------------------------------------------------------------
let universitiesData = [
  {
    id: 1,
    nameAr: "الجامعة الإسلامية بغزة",
    nameEn: "Islamic University of Gaza",
    code: "IUG",
    logoText: "IUG",
    logoBg: "#065F46",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#047857"/><path d="M18 7l9 4.5v6c0 6-9 11-9 11s-9-5-9-11v-6L18 7z" fill="#065F46" stroke="#A7F3D0" stroke-width="1.5"/><path d="M14 15h8M14 18h8M16 21h4" stroke="#FFFFFF" stroke-width="1.2" stroke-linecap="round"/><circle cx="18" cy="12" r="1.5" fill="#FDE047"/></svg>`,
    city: "غزة",
    type: "خاصة",
    collegesCount: 12,
    majorsCount: 86,
    status: "نشطة",
    lastUpdated: "12 مايو 2025",
    selected: false,
    website: "https://www.iugaza.edu.ps",
    established: 1978,
    collegesList: ["كلية تكنولوجيا المعلومات والذكاء الاصطناعي", "كلية الهندسة", "كلية الطب البشري", "كلية التمريض", "كلية التجارة وإدارة الأعمال", "كلية العلوم التطبيقية"]
  },
  {
    id: 2,
    nameAr: "جامعة بيرزيت",
    nameEn: "Birzeit University",
    code: "BZU",
    logoText: "BZU",
    logoBg: "#831843",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#881337"/><circle cx="18" cy="18" r="13" stroke="#FDE68A" stroke-width="1.5"/><path d="M18 9l-5 8h10l-5-8z" fill="#FDE68A"/><path d="M16 19h4v8h-4z" fill="#FFFFFF"/><circle cx="18" cy="14" r="1" fill="#881337"/></svg>`,
    city: "رام الله",
    type: "خاصة",
    collegesCount: 9,
    majorsCount: 78,
    status: "نشطة",
    lastUpdated: "10 مايو 2025",
    selected: false,
    website: "https://www.birzeit.edu",
    established: 1924,
    collegesList: ["كلية الهندسة والتكنولوجيا", "كلية تكنولوجيا المعلومات", "كلية الصيدلة والمهن الصحية", "كلية الأعمال والاقتصاد", "كلية الحقوق والإدارة العامة"]
  },
  {
    id: 3,
    nameAr: "جامعة النجاح الوطنية",
    nameEn: "An-Najah National University",
    code: "NNU",
    logoText: "NNU",
    logoBg: "#1E3A8A",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#1E40AF"/><path d="M10 23c2-4 6-6 8-6s6 2 8 6" stroke="#93C5FD" stroke-width="2" stroke-linecap="round"/><circle cx="18" cy="13" r="3.5" fill="#F59E0B"/><path d="M12 25h12" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/></svg>`,
    city: "نابلس",
    type: "خاصة",
    collegesCount: 14,
    majorsCount: 92,
    status: "نشطة",
    lastUpdated: "08 مايو 2025",
    selected: false,
    website: "https://www.najah.edu",
    established: 1977,
    collegesList: ["كلية الطب وعلوم الصحة", "كلية الهندسة وتكنولوجيا المعلومات", "كلية الاقتصاد والعلوم الاجتماعية", "كلية العلوم الطبيعية", "كلية القانون"]
  },
  {
    id: 4,
    nameAr: "جامعة الأقصى",
    nameEn: "Al-Aqsa University",
    code: "AQU",
    logoText: "AQU",
    logoBg: "#0F766E",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#0D9488"/><path d="M12 22h12v-5c0-3.3-2.7-6-6-6s-6 2.7-6 6v5z" fill="#F59E0B"/><path d="M18 7v4" stroke="#FFFFFF" stroke-width="1.5"/><circle cx="18" cy="6" r="1.5" fill="#F59E0B"/><path d="M10 24h16v2H10z" fill="#FFFFFF"/></svg>`,
    city: "غزة / خان يونس",
    type: "حكومية",
    collegesCount: 10,
    majorsCount: 72,
    status: "نشطة",
    lastUpdated: "02 مايو 2025",
    selected: false,
    website: "https://www.alaqsa.edu.ps",
    established: 1955,
    collegesList: ["كلية الحاسبات وتكنولوجيا المعلومات", "كلية الفنون الجميلة", "كلية العلوم الطبية", "كلية التربية", "كلية الإدارة والتمويل"]
  },
  {
    id: 5,
    nameAr: "جامعة القدس (أبو ديس)",
    nameEn: "Al-Quds University",
    code: "AQU-J",
    logoText: "AQU-J",
    logoBg: "#5B21B6",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#6D28D9"/><path d="M11 23h14v-4l-3-3-4 2-4-2-3 3v4z" fill="#FDE047"/><path d="M16 23v-3h4v3" fill="#FFFFFF"/><circle cx="18" cy="11" r="2.5" fill="#A78BFA"/><path d="M9 25h18" stroke="#FFFFFF" stroke-width="1.5"/></svg>`,
    city: "القدس",
    type: "أهلية",
    collegesCount: 11,
    majorsCount: 68,
    status: "نشطة",
    lastUpdated: "28 أبريل 2025",
    selected: false,
    website: "https://www.alquds.edu",
    established: 1984,
    collegesList: ["مجمع الكليات الصحية والطب البشري", "كلية نجاد زعني للهندسة وتكنولوجيا المعلومات", "كلية الصيدلة", "كلية العلوم والتقنية"]
  },
  {
    id: 6,
    nameAr: "جامعة بوليتكنك فلسطين",
    nameEn: "Palestine Polytechnic University",
    code: "PPU",
    logoText: "PPU",
    logoBg: "#0369A1",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#0284C7"/><path d="M18 10l5 3v6l-5 3-5-3v-6l5-3z" stroke="#BAE6FD" stroke-width="1.5" fill="#0369A1"/><circle cx="18" cy="16" r="3" fill="#F8FAFC"/><path d="M18 24v4M13 22l-2 3M23 22l2 3" stroke="#FFFFFF" stroke-width="1.5"/></svg>`,
    city: "الخليل",
    type: "أهلية",
    collegesCount: 8,
    majorsCount: 54,
    status: "نشطة",
    lastUpdated: "24 أبريل 2025",
    selected: false,
    website: "https://www.ppu.edu",
    established: 1978,
    collegesList: ["كلية تكنولوجيا المعلومات وهندسة الحاسوب", "كلية الهندسة الميكانيكية والكهربائية", "كلية الطب البشري", "كلية العلوم الإدارية ونظم المعلومات"]
  },
  {
    id: 7,
    nameAr: "الجامعة العربية الأمريكية",
    nameEn: "Arab American University",
    code: "AAUP",
    logoText: "AAUP",
    logoBg: "#1E3A8A",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#1D4ED8"/><polygon points="18,8 21,14 28,15 23,20 24,27 18,23 12,27 13,20 8,15 15,14" fill="#F59E0B"/><circle cx="18" cy="18" r="3.5" fill="#FFFFFF"/></svg>`,
    city: "جنين / رام الله",
    type: "خاصة",
    collegesCount: 10,
    majorsCount: 65,
    status: "نشطة",
    lastUpdated: "19 أبريل 2025",
    selected: false,
    website: "https://www.aaup.edu",
    established: 2000,
    collegesList: ["كلية الهندسة والذكاء الاصطناعي", "كلية تكنولوجيا المعلومات", "كلية طب وجراحة الأسنان", "كلية العلوم الطبية المساندة", "كلية العلوم الإدارية والمالية"]
  }
];

// المتغيرات الحالية للفلترة والترقيم
let currentSearchTerm = "";
let currentStatusFilter = "all";
let currentCityFilter = "all";
let currentTypeFilter = "all";
let currentPage = 1;
const itemsPerPage = 7;

// ------------------------------------------------------------------------------
// 2. تهيئة التطبيق عند اكتمال تحميل الصفحة
// ------------------------------------------------------------------------------
document.addEventListener("DOMContentLoaded", () => {
  renderUniversitiesTable();
  setupEventListeners();
  updateBulkSelectionBar();
  setupShortcutKeys();
  setupHeaderAndSidebar();
});

// ------------------------------------------------------------------------------
// 3. عرض جدول بيانات الجامعات (Render Table)
// ------------------------------------------------------------------------------
function renderUniversitiesTable() {
  const tbody = document.getElementById("universitiesTableBody");
  if (!tbody) return;

  const filtered = getFilteredData();
  const totalRegisteredCount = 24; // كما هو مثبت بالصورة المرجعية
  const counterElement = document.getElementById("paginationCounterText");
  if (counterElement) {
    counterElement.textContent = `عرض 1 - ${filtered.length} من أصل ${totalRegisteredCount} جامعة مسجلة`;
  }

  tbody.innerHTML = "";

  if (filtered.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="9" style="text-align: center; padding: 48px 16px; color: var(--ns-gray-500);">
          <div style="display:flex; flex-direction:column; align-items:center; gap:12px;">
            <svg viewBox="0 0 24 24" width="44" height="44" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--ns-gray-400);">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <span style="font-weight:700; font-size:15px; color:var(--ns-navy);">لم يتم العثور على مؤسسات تطابق معايير البحث</span>
            <span style="font-size:12.5px;">حاول تعديل كلمات البحث أو تصفير الفلاتر</span>
            <button type="button" class="btn-secondary" onclick="resetFilters()" style="margin-top:6px;">إعادة ضبط الفلاتر</button>
          </div>
        </td>
      </tr>
    `;
    return;
  }

  filtered.forEach((uni) => {
    const tr = document.createElement("tr");
    tr.id = `uni-row-${uni.id}`;
    if (uni.selected) tr.classList.add("row-selected");

    const statusHtml = uni.status === "نشطة" 
      ? `<span class="account-status-badge active"><span class="status-dot-pulse"></span><span>نشطة</span></span>`
      : `<span class="account-status-badge inactive"><span class="status-dot-pulse"></span><span>معطلة</span></span>`;

    let typeClass = "type-private";
    if (uni.type === "حكومية") typeClass = "type-public";
    else if (uni.type === "أهلية") typeClass = "type-ngo";

    // في التحميل الأولي: جعل القائمة في الصف الأول مفتوحة كما في الصورة تماماً
    const shouldOpenMenu = (isInitialPageLoad && uni.id === 1);
    const menuOpenClass = shouldOpenMenu ? "open" : "";
    const btnActiveClass = shouldOpenMenu ? "active" : "";

    tr.innerHTML = `
      <td class="col-checkbox">
        <input type="checkbox" class="custom-checkbox student-row-check" data-id="${uni.id}" ${uni.selected ? 'checked' : ''} onchange="toggleSelectUniversity(${uni.id}, this.checked)">
      </td>
      <td>
        <div class="uni-identity-cell">
          <div class="uni-avatar-badge" title="${uni.nameAr}">
            ${uni.logoSvg || `<span class="font-poppins">${uni.logoText}</span>`}
          </div>
          <div class="uni-name-titles">
            <div class="uni-ar-title">${uni.nameAr}</div>
            <div class="uni-en-sub">
              <span class="uni-abbrev-tag">${uni.code}</span>
              <span>${uni.nameEn}</span>
            </div>
          </div>
        </div>
      </td>
      <td><span style="font-weight:700; color:var(--ns-navy);">${uni.city}</span></td>
      <td><span class="type-badge-pill ${typeClass}">${uni.type}</span></td>
      <td><strong class="font-poppins" style="color:var(--ns-navy); font-size:13.5px; font-weight:700;">${uni.collegesCount}</strong></td>
      <td><strong class="font-poppins" style="color:var(--ns-navy); font-size:13.5px; font-weight:700;">${uni.majorsCount}</strong></td>
      <td>${statusHtml}</td>
      <td><span class="font-poppins date-meta" style="font-size:12px; color:var(--ns-gray-500);">${uni.lastUpdated}</span></td>
      <td class="action-dropdown-cell">
        <button type="button" class="action-icon-trigger ${btnActiveClass}" id="actionBtn-${uni.id}" onclick="toggleActionMenu(event, ${uni.id})" aria-label="خيارات">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <circle cx="12" cy="12" r="1"></circle>
            <circle cx="12" cy="5" r="1"></circle>
            <circle cx="12" cy="19" r="1"></circle>
          </svg>
        </button>

        <!-- قائمة الإجراءات الثلاثية المنبثقة -->
        <div class="action-menu-popup ${menuOpenClass}" id="actionMenu-${uni.id}">
          <button type="button" class="menu-item-button" onclick="viewUniversityDetails(${uni.id})">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            <span>عرض الصفحة التعريفية</span>
          </button>
          <button type="button" class="menu-item-button" onclick="openEditUniversityModal(${uni.id})">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            <span>تعديل البيانات</span>
          </button>
          <button type="button" class="menu-item-button" onclick="manageCollegesModal(${uni.id})">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><line x1="9" y1="22" x2="9" y2="22.01"></line><path d="M9 6h6M9 10h6M9 14h6"></path></svg>
            <span>إدارة الكليات (${uni.collegesCount})</span>
          </button>
          <button type="button" class="menu-item-button" onclick="manageMajorsModal(${uni.id})">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            <span>إدارة التخصصات (${uni.majorsCount})</span>
          </button>
          <hr style="border:none; border-top:1px solid var(--ns-border-subtle, #EEF2F6); margin:4px 0;">
          <button type="button" class="menu-item-button delete-action" onclick="confirmDeleteUniversity(${uni.id})">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            <span>حذف الجامعة</span>
          </button>
        </div>
      </td>
    `;
    tbody.appendChild(tr);
  });

  // بعد أول عملية عرض، يتم إيقاف حالة التحميل الأولي
  isInitialPageLoad = false;
  updateBulkSelectionBar();
}

// ------------------------------------------------------------------------------
// 4. استرجاع البيانات المفلترة حسب المعايير
// ------------------------------------------------------------------------------
function getFilteredData() {
  return universitiesData.filter(uni => {
    // 1. فلتر البحث
    const searchMatch = !currentSearchTerm || 
      uni.nameAr.toLowerCase().includes(currentSearchTerm.toLowerCase()) ||
      uni.nameEn.toLowerCase().includes(currentSearchTerm.toLowerCase()) ||
      uni.code.toLowerCase().includes(currentSearchTerm.toLowerCase()) ||
      uni.city.toLowerCase().includes(currentSearchTerm.toLowerCase());

    // 2. فلتر الحالة
    const statusMatch = (currentStatusFilter === "all") || (uni.status === currentStatusFilter);

    // 3. فلتر المدينة
    const cityMatch = (currentCityFilter === "all") || (uni.city.includes(currentCityFilter));

    // 4. فلتر النوع
    const typeMatch = (currentTypeFilter === "all") || (uni.type === currentTypeFilter);

    return searchMatch && statusMatch && cityMatch && typeMatch;
  });
}

// ------------------------------------------------------------------------------
// 5. إدارة الأحداث والإدخالات (Event Listeners)
// ------------------------------------------------------------------------------
function setupEventListeners() {
  // حقل البحث الرئيسي
  const searchInput = document.getElementById("uniSearchInput");
  const globalQuickSearchInput = document.getElementById("globalQuickSearchInput");

  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      currentSearchTerm = e.target.value.trim();
      if (globalQuickSearchInput && globalQuickSearchInput.value !== currentSearchTerm) {
        globalQuickSearchInput.value = currentSearchTerm;
      }
      renderUniversitiesTable();
    });
  }

  if (globalQuickSearchInput) {
    globalQuickSearchInput.addEventListener("input", (e) => {
      currentSearchTerm = e.target.value.trim();
      if (searchInput && searchInput.value !== currentSearchTerm) {
        searchInput.value = currentSearchTerm;
      }
      renderUniversitiesTable();
    });
  }

  // فلتر الحالات
  const statusSelect = document.getElementById("filterStatus");
  if (statusSelect) {
    statusSelect.addEventListener("change", (e) => {
      currentStatusFilter = e.target.value;
      renderUniversitiesTable();
    });
  }

  // فلتر المدن
  const citySelect = document.getElementById("filterCity");
  if (citySelect) {
    citySelect.addEventListener("change", (e) => {
      currentCityFilter = e.target.value;
      renderUniversitiesTable();
    });
  }

  // فلتر نوع المؤسسة
  const typeSelect = document.getElementById("filterType");
  if (typeSelect) {
    typeSelect.addEventListener("change", (e) => {
      currentTypeFilter = e.target.value;
      renderUniversitiesTable();
    });
  }

  // زر تحديد الكل
  const selectAllBox = document.getElementById("selectAllCheckbox");
  if (selectAllBox) {
    selectAllBox.addEventListener("change", (e) => {
      toggleSelectAll(e.target.checked);
    });
  }

  // إغلاق قوائم الإجراءات المنبثقة عند النقر خارجها
  document.addEventListener("click", (e) => {
    if (!e.target.closest(".action-dropdown-cell") && !e.target.closest(".action-cell")) {
      closeAllActionMenus();
    }
  });

  // إغلاق النوافذ عند النقر على الخلفية
  document.querySelectorAll(".modal-layer-backdrop, .modal-overlay-wrap, .modal-backdrop-wrap").forEach(modal => {
    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        closeModal(modal.id);
      }
    });
  });
}

// اختصار لوحة المفاتيح Ctrl + K للتركيز السريع على البحث
function setupShortcutKeys() {
  document.addEventListener("keydown", (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
      e.preventDefault();
      const input = document.getElementById("uniSearchInput");
      if (input) {
        input.focus();
        showToast("اكتب اسم الجامعة أو المدينة للبحث الفوري...");
      }
    }
    // زر Esc لإغلاق النوافذ والقوائم
    if (e.key === "Escape") {
      closeAllActionMenus();
      document.querySelectorAll(".modal-layer-backdrop.active, .modal-overlay-wrap.active").forEach(m => {
        closeModal(m.id);
      });
    }
  });
}

// ------------------------------------------------------------------------------
// 6. إدارة التحديد الجماعي (Bulk Selection System)
// ------------------------------------------------------------------------------
function toggleSelectUniversity(id, isSelected) {
  const item = universitiesData.find(u => u.id === id);
  if (item) item.selected = isSelected;

  const row = document.getElementById(`uni-row-${id}`);
  if (row) {
    if (isSelected) row.classList.add("row-selected");
    else row.classList.remove("row-selected");
  }
  updateBulkSelectionBar();
}

function toggleSelectAll(isSelected) {
  universitiesData.forEach(u => u.selected = isSelected);
  renderUniversitiesTable();
  updateBulkSelectionBar();
}

function updateBulkSelectionBar() {
  const selectedCount = universitiesData.filter(u => u.selected).length;
  const bulkBar = document.getElementById("bulkSelectionBar");
  const countText = document.getElementById("bulkSelectedCountText");
  const selectAllBox = document.getElementById("selectAllCheckbox");

  if (selectAllBox) {
    selectAllBox.checked = (selectedCount > 0 && selectedCount === universitiesData.length);
    selectAllBox.indeterminate = (selectedCount > 0 && selectedCount < universitiesData.length);
  }

  if (bulkBar) {
    if (selectedCount > 0) {
      bulkBar.style.display = "flex";
      bulkBar.classList.remove("hidden");
      if (countText) {
        countText.textContent = selectedCount;
      }
    } else {
      bulkBar.style.display = "none";
      bulkBar.classList.add("hidden");
      if (countText) {
        countText.textContent = "0";
      }
    }
  }

  // مزامنة ألوان الصفوف وتحديدها في الجدول
  universitiesData.forEach(u => {
    const row = document.getElementById(`uni-row-${u.id}`);
    if (row) {
      const checkbox = row.querySelector(".student-row-check");
      if (checkbox && checkbox.checked !== u.selected) {
        checkbox.checked = u.selected;
      }
      if (u.selected) {
        row.classList.add("row-selected");
      } else {
        row.classList.remove("row-selected");
      }
    }
  });
}

// إجراءات التحديد الجماعي
function bulkActivate() {
  universitiesData.forEach(u => {
    if (u.selected) u.status = "نشطة";
  });
  renderUniversitiesTable();
  showToast("تم تفعيل جميع الجامعات المحددة بنجاح");
}

function bulkDeactivate() {
  universitiesData.forEach(u => {
    if (u.selected) u.status = "معطلة";
  });
  renderUniversitiesTable();
  showToast("تم تعطيل الجامعات المحددة");
}

function bulkDelete() {
  const selectedItems = universitiesData.filter(u => u.selected);
  if (selectedItems.length === 0) {
    showToast("يرجى تحديد جامعة واحدة على الأقل للحذف");
    return;
  }

  const count = selectedItems.length;
  const countLabel = count === 1 ? "جامعة واحدة" : count === 2 ? "جامعتين" : `${count} جامعات`;

  showCustomConfirm({
    title: "تأكيد حذف الجامعات المحددة",
    message: `هل أنت متأكد من حذف ${countLabel} من النظام نهائياً؟`,
    warning: "لا يمكن التراجع عن هذا الإجراء بعد التأكيد، وسيتم مسح كافة البيانات والكليات والتخصصات المرتبطة بهذه الجامعات.",
    confirmText: `نعم، حذف ${countLabel}`,
    cancelText: "إلغاء الأمر",
    isDanger: true,
    onConfirm: function () {
      universitiesData = universitiesData.filter(u => !u.selected);
      renderUniversitiesTable();
      updateBulkSelectionBar();
      showToast(`تم حذف ${countLabel} بنجاح من قاعدة البيانات`);
    }
  });
}

function bulkExport() {
  const selectedItems = universitiesData.filter(u => u.selected);
  if (selectedItems.length === 0) {
    showToast("يرجى تحديد جامعة واحدة على الأقل للتصدير");
    return;
  }
  exportToCsv(selectedItems);
}

// ------------------------------------------------------------------------------
// 7. إدارة القوائم المنسدلة للإجراءات (Action Menu Dropdowns)
// ------------------------------------------------------------------------------
function toggleActionMenu(event, id) {
  event.stopPropagation();
  const currentMenu = document.getElementById(`actionMenu-${id}`);
  const currentBtn = document.getElementById(`actionBtn-${id}`);
  if (!currentMenu || !currentBtn) return;

  const isOpen = currentMenu.classList.contains("open");
  closeAllActionMenus();

  if (!isOpen) {
    currentMenu.classList.add("open");
    currentBtn.classList.add("active");
  }
}

function closeAllActionMenus() {
  document.querySelectorAll(".action-menu-popup, .action-context-menu").forEach(m => m.classList.remove("open"));
  document.querySelectorAll(".btn-trigger-action, .btn-action-trigger").forEach(b => b.classList.remove("active"));
}

// ------------------------------------------------------------------------------
// 8. النوافذ المنبثقة والإجراءات التفاعلية (Modals & Actions)
// ------------------------------------------------------------------------------
function openModal(modalId) {
  closeAllActionMenus();
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add("active");
    document.body.style.overflow = "hidden";
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.remove("active");
    document.body.style.overflow = "";
  }
}

// 1. إضافة جامعة جديدة
function openAddUniversityModal() {
  const form = document.getElementById("addUniForm");
  if (form) form.reset();
  openModal("modalAddUniversity");
}

function handleAddUniversitySubmit(event) {
  event.preventDefault();
  const nameAr = document.getElementById("addUniNameAr").value.trim();
  const nameEn = document.getElementById("addUniNameEn").value.trim();
  const code = document.getElementById("addUniCode").value.trim().toUpperCase();
  const city = document.getElementById("addUniCity").value;
  const type = document.getElementById("addUniType").value;
  const collegesCount = parseInt(document.getElementById("addUniColleges").value) || 10;
  const majorsCount = parseInt(document.getElementById("addUniMajors").value) || 60;
  const website = document.getElementById("addUniWebsite").value.trim();

  if (!nameAr || !code) {
    showToast("يرجى ملء الحقول الإلزامية");
    return;
  }

  const newUni = {
    id: Date.now(),
    nameAr,
    nameEn: nameEn || nameAr,
    code,
    logoText: code.substring(0, 4),
    logoBg: "#2563EB",
    logoSvg: `<svg viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="17" fill="#2563EB"/><path d="M18 10l8 4.5v5c0 5-8 9-8 9s-8-4-8-9v-5L18 10z" fill="#1D4ED8" stroke="#FFFFFF" stroke-width="1.2"/></svg>`,
    city,
    type,
    collegesCount,
    majorsCount,
    status: "نشطة",
    lastUpdated: "اليوم، " + new Date().toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' }),
    selected: false,
    website: website || "https://example.edu.ps",
    established: new Date().getFullYear(),
    collegesList: ["كلية تكنولوجيا المعلومات والذكاء الاصطناعي", "كلية الهندسة والعلوم التطبيقية"]
  };

  universitiesData.unshift(newUni);
  renderUniversitiesTable();
  closeModal("modalAddUniversity");
  showToast(`تمت إضافة "${nameAr}" بنجاح إلى قاعدة البيانات`);
}

// 2. تعديل بيانات الجامعة
let editingUniId = null;
function openEditUniversityModal(id) {
  const uni = universitiesData.find(u => u.id === id);
  if (!uni) return;
  editingUniId = id;

  document.getElementById("editUniNameAr").value = uni.nameAr;
  document.getElementById("editUniNameEn").value = uni.nameEn;
  document.getElementById("editUniCode").value = uni.code;
  document.getElementById("editUniCity").value = uni.city;
  document.getElementById("editUniType").value = uni.type;
  document.getElementById("editUniColleges").value = uni.collegesCount;
  document.getElementById("editUniMajors").value = uni.majorsCount;
  document.getElementById("editUniStatus").value = uni.status;

  openModal("modalEditUniversity");
}

function handleEditUniversitySubmit(event) {
  event.preventDefault();
  const uni = universitiesData.find(u => u.id === editingUniId);
  if (!uni) return;

  uni.nameAr = document.getElementById("editUniNameAr").value.trim();
  uni.nameEn = document.getElementById("editUniNameEn").value.trim();
  uni.code = document.getElementById("editUniCode").value.trim().toUpperCase();
  uni.city = document.getElementById("editUniCity").value;
  uni.type = document.getElementById("editUniType").value;
  uni.collegesCount = parseInt(document.getElementById("editUniColleges").value) || uni.collegesCount;
  uni.majorsCount = parseInt(document.getElementById("editUniMajors").value) || uni.majorsCount;
  uni.status = document.getElementById("editUniStatus").value;
  uni.lastUpdated = "محدث الآن";

  renderUniversitiesTable();
  closeModal("modalEditUniversity");
  showToast(`تم حفظ تعديلات "${uni.nameAr}" بنجاح`);
}

// 3. عرض الصفحة التعريفية
function viewUniversityDetails(id) {
  const uni = universitiesData.find(u => u.id === id);
  if (!uni) return;

  const logoWrap = document.getElementById("viewUniLogo");
  if (logoWrap) {
    logoWrap.innerHTML = uni.logoSvg || `<span class="font-poppins">${uni.logoText}</span>`;
  }
  document.getElementById("viewUniNameAr").textContent = uni.nameAr;
  document.getElementById("viewUniNameEn").textContent = uni.nameEn;
  document.getElementById("viewUniCity").textContent = uni.city;
  document.getElementById("viewUniType").textContent = uni.type;
  document.getElementById("viewUniColleges").textContent = `${uni.collegesCount} كليات معتمدة`;
  document.getElementById("viewUniMajors").textContent = `${uni.majorsCount} تخصصاً أكاديمياً`;
  document.getElementById("viewUniStatus").textContent = uni.status;
  
  const siteLink = document.getElementById("viewUniWebsite");
  if (siteLink) {
    siteLink.href = uni.website || "#";
    siteLink.textContent = uni.website || "لا يوجد موقع إلكتروني";
  }

  const listWrap = document.getElementById("viewUniCollegesList");
  if (listWrap) {
    listWrap.innerHTML = (uni.collegesList || ["كلية تكنولوجيا المعلومات", "كلية الهندسة", "كلية العلوم"])
      .map(c => `<li style="padding:6px 0; border-bottom:1px dashed var(--ns-border-subtle); display:flex; align-items:center; gap:8px;">
        <span style="color:var(--ns-blue);">•</span> ${c}
      </li>`).join("");
  }

  openModal("modalViewUniversity");
}

// 4. إدارة الكليات
function manageCollegesModal(id) {
  const uni = universitiesData.find(u => u.id === id);
  if (!uni) return;
  document.getElementById("manageCollegesUniName").textContent = uni.nameAr;
  const container = document.getElementById("collegesListContainer");
  if (container) {
    container.innerHTML = (uni.collegesList || ["كلية تكنولوجيا المعلومات", "كلية الهندسة", "كلية العلوم الطبية"])
      .map((c, i) => `
        <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 14px; background:#F8FAFC; border:1px solid var(--ns-border); border-radius:8px; margin-bottom:8px;">
          <div style="display:flex; align-items:center; gap:10px;">
            <span style="font-weight:700; color:var(--ns-blue);">${i + 1}.</span>
            <span style="font-weight:600; color:var(--ns-dark); font-size:13px;">${c}</span>
          </div>
          <button type="button" class="btn-bulk-item delete-btn" style="padding:4px 8px;" onclick="removeCollege(${id}, '${c}')">حذف</button>
        </div>
      `).join("");
  }
  openModal("modalManageColleges");
}

function removeCollege(uniId, collegeName) {
  const uni = universitiesData.find(u => u.id === uniId);
  if (!uni || !uni.collegesList) return;
  uni.collegesList = uni.collegesList.filter(c => c !== collegeName);
  uni.collegesCount = Math.max(1, uni.collegesCount - 1);
  renderUniversitiesTable();
  manageCollegesModal(uniId);
  showToast(`تم حذف كلية "${collegeName}"`);
}

// 5. إدارة التخصصات
function manageMajorsModal(id) {
  const uni = universitiesData.find(u => u.id === id);
  if (!uni) return;
  document.getElementById("manageMajorsUniName").textContent = uni.nameAr;
  openModal("modalManageMajors");
}

// 6. حذف جامعة مفردة
function confirmDeleteUniversity(id) {
  const uni = universitiesData.find(u => u.id === id);
  if (!uni) return;

  showCustomConfirm({
    title: "تأكيد حذف الصرح الأكاديمي",
    message: `هل أنت متأكد من حذف "${uni.nameAr}" نهائياً من قاعدة البيانات؟`,
    warning: `سيتم حذف ملف جامعة "${uni.nameAr}" وجميع الكليات (${uni.collegesCount}) والتخصصات (${uni.majorsCount}) المرتبطة بها نهائياً.`,
    confirmText: "نعم، حذف الجامعة",
    cancelText: "إلغاء الأمر",
    isDanger: true,
    onConfirm: function () {
      universitiesData = universitiesData.filter(u => u.id !== id);
      renderUniversitiesTable();
      updateBulkSelectionBar();
      showToast(`تم حذف "${uni.nameAr}" بنجاح`);
    }
  });
}

// ------------------------------------------------------------------------------
// إدارة نافذة التأكيد التفاعلية المخصصة (Custom Confirmation Dialog Controller)
// ------------------------------------------------------------------------------
let pendingConfirmCallback = null;

function showCustomConfirm(options) {
  const {
    title = "تأكيد العملية",
    message = "هل أنت متأكد من تنفيذ هذا الإجراء؟",
    warning = "لا يمكن التراجع عن هذا الإجراء بعد التأكيد.",
    confirmText = "نعم، تأكيد",
    cancelText = "إلغاء الأمر",
    isDanger = true,
    onConfirm = null
  } = options || {};

  pendingConfirmCallback = onConfirm;

  const modal = document.getElementById("modalConfirmAction");
  if (!modal) {
    if (confirm(message)) {
      if (typeof onConfirm === "function") onConfirm();
    }
    return;
  }

  const titleEl = document.getElementById("confirmModalTitle");
  const msgEl = document.getElementById("confirmModalMessage");
  const warningEl = document.getElementById("confirmWarningText");
  const submitTextEl = document.getElementById("btnConfirmSubmitText");
  const cancelBtn = document.getElementById("btnConfirmCancel");
  const submitBtn = document.getElementById("btnConfirmSubmit");
  const iconWrap = document.getElementById("confirmModalIconWrap");

  if (titleEl) titleEl.textContent = title;
  if (msgEl) msgEl.textContent = message;
  if (warningEl) warningEl.textContent = warning;
  if (submitTextEl) submitTextEl.textContent = confirmText;
  if (cancelBtn) cancelBtn.textContent = cancelText;

  if (iconWrap) {
    iconWrap.className = isDanger ? "confirm-icon-wrapper danger" : "confirm-icon-wrapper info";
  }

  if (submitBtn) {
    submitBtn.className = isDanger ? "btn-confirm-action danger" : "btn-confirm-action primary";
    submitBtn.onclick = function () {
      closeConfirmModal();
      if (typeof pendingConfirmCallback === "function") {
        const cb = pendingConfirmCallback;
        pendingConfirmCallback = null;
        cb();
      }
    };
  }

  openModal("modalConfirmAction");
}

function closeConfirmModal() {
  closeModal("modalConfirmAction");
  pendingConfirmCallback = null;
}

// 7. تصدير البيانات إلى CSV / Excel
function exportToCsv(dataToExport = universitiesData) {
  let csvContent = "data:text/csv;charset=utf-8,\uFEFF";
  csvContent += "المعرف,اسم الجامعة بالعربية,اسم الجامعة بالإنجليزية,الرمز,المدينة,النوع,الكليات,التخصصات,الحالة,آخر تحديث\n";

  dataToExport.forEach(u => {
    const row = [
      u.id,
      `"${u.nameAr}"`,
      `"${u.nameEn}"`,
      `"${u.code}"`,
      `"${u.city}"`,
      `"${u.type}"`,
      u.collegesCount,
      u.majorsCount,
      `"${u.status}"`,
      `"${u.lastUpdated}"`
    ].join(",");
    csvContent += row + "\n";
  });

  const encodedUri = encodeURI(csvContent);
  const link = document.createElement("a");
  link.setAttribute("href", encodedUri);
  link.setAttribute("download", `nextstep_universities_${new Date().toISOString().slice(0, 10)}.csv`);
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);

  showToast(`تم تصدير ${dataToExport.length} جامعة بنجاح إلى ملف Excel / CSV`);
}

// 8. إعادة ضبط الفلاتر
function resetFilters() {
  currentSearchTerm = "";
  currentStatusFilter = "all";
  currentCityFilter = "all";
  currentTypeFilter = "all";

  const searchInput = document.getElementById("uniSearchInput");
  if (searchInput) searchInput.value = "";

  const statusSelect = document.getElementById("filterStatus");
  if (statusSelect) statusSelect.value = "all";

  const citySelect = document.getElementById("filterCity");
  if (citySelect) citySelect.value = "all";

  const typeSelect = document.getElementById("filterType");
  if (typeSelect) typeSelect.value = "all";

  renderUniversitiesTable();
  showToast("تمت إعادة ضبط جميع الفلاتر");
}

// 9. الترقيم والانتقال بين الصفحات
function goToPage(pageNum) {
  currentPage = pageNum;
  document.querySelectorAll(".page-btn, .page-num-btn").forEach(btn => {
    if (btn.textContent.trim() == pageNum) {
      btn.classList.add("active");
    } else {
      btn.classList.remove("active");
    }
  });
  showToast(`الانتقال إلى الصفحة ${pageNum}`);
}

// ------------------------------------------------------------------------------
// 10. نظام الإشعارات العائمة السريعة (Toast System)
// ------------------------------------------------------------------------------
function showToast(message) {
  let container = document.getElementById("toastContainer");
  if (!container) {
    container = document.createElement("div");
    container.id = "toastContainer";
    container.className = "toast-floating-container";
    document.body.appendChild(container);
  }

  const toast = document.createElement("div");
  toast.className = "toast-pill-message";
  toast.innerHTML = `
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" style="color:var(--ns-mint);">
      <polyline points="20 6 9 17 4 12"></polyline>
    </svg>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = "0";
    toast.style.transform = "translateY(10px)";
    toast.style.transition = "all 0.25s ease";
    setTimeout(() => toast.remove(), 250);
  }, 3200);
}

// ------------------------------------------------------------------------------
// 11. إدارة الهيدر والسايدبار الموحد (Header & Sidebar Controller)
// ------------------------------------------------------------------------------
function setupHeaderAndSidebar() {
  // 1. القائمة الجانبية للشاشات الصغيرة (Off-Canvas Mobile Drawer)
  const mobileNavToggle = document.getElementById("mobileNavToggle");
  const btnOpenMobileDrawer = document.getElementById("btnOpenMobileDrawer");
  const adminSidebar = document.getElementById("adminSidebar");
  const sidebarCloseBtn = document.getElementById("sidebarCloseBtn");
  const sidebarOverlay = document.getElementById("sidebarOverlay");

  function openSidebar() {
    if (adminSidebar) adminSidebar.classList.add("open");
    if (sidebarOverlay) sidebarOverlay.classList.add("active");
    document.body.style.overflow = "hidden";
  }

  function closeSidebar() {
    if (adminSidebar) adminSidebar.classList.remove("open");
    if (sidebarOverlay) sidebarOverlay.classList.remove("active");
    document.body.style.overflow = "";
  }

  if (mobileNavToggle) mobileNavToggle.addEventListener("click", openSidebar);
  if (btnOpenMobileDrawer) btnOpenMobileDrawer.addEventListener("click", openSidebar);
  if (sidebarCloseBtn) sidebarCloseBtn.addEventListener("click", closeSidebar);
  if (sidebarOverlay) sidebarOverlay.addEventListener("click", closeSidebar);

  window.openSidebar = openSidebar;
  window.closeSidebar = closeSidebar;
  window.toggleMobileSidebar = function() {
    if (adminSidebar && adminSidebar.classList.contains("open")) {
      closeSidebar();
    } else {
      openSidebar();
    }
  };
  window.closeMobileSidebar = closeSidebar;

  // 2. إدارة القائمة المنسدلة لحساب المشرف في الهيدر (Account Dropdown)
  const accountTrigger = document.getElementById("accountTrigger");
  const accountDropdown = document.getElementById("accountDropdown");

  if (accountTrigger && accountDropdown) {
    accountTrigger.addEventListener("click", function(e) {
      e.stopPropagation();
      const isOpen = accountDropdown.classList.toggle("open");
      accountTrigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    document.addEventListener("click", function(e) {
      if (!accountDropdown.contains(e.target) && !accountTrigger.contains(e.target)) {
        accountDropdown.classList.remove("open");
        accountTrigger.setAttribute("aria-expanded", "false");
      }
    });
  }

  // 3. إغلاق الدرج الجانبي والنوافذ بزر Escape
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeSidebar();
      if (accountDropdown) {
        accountDropdown.classList.remove("open");
        if (accountTrigger) accountTrigger.setAttribute("aria-expanded", "false");
      }
    }
  });
}

// ------------------------------------------------------------------------------
// 12. تفعيل تقرير المطابقة الأكاديمية الشامل (Academic Match Report Engine)
// ------------------------------------------------------------------------------
const academicReportData = [
  {
    university: "الجامعة الإسلامية بغزة",
    code: "IUG",
    major: "هندسة البرمجيات والذكاء الاصطناعي",
    region: "gaza",
    regionText: "قطاع غزة",
    matchRate: 96.5,
    demand: "high",
    demandText: "إقبال مرتفع جداً",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة النجاح الوطنية",
    code: "NNU",
    major: "الأمن السيبراني والتحري الرقمي",
    region: "westbank",
    regionText: "الضفة الغربية (نابلس)",
    matchRate: 95.8,
    demand: "high",
    demandText: "إقبال مرتفع جداً",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة بيرزيت",
    code: "BZU",
    major: "هندسة الروبوتات والأنظمة الذكية",
    region: "westbank",
    regionText: "الضفة الغربية (رام الله)",
    matchRate: 94.2,
    demand: "high",
    demandText: "إقبال مرتفع",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة القدس (أبو ديس)",
    code: "AQU-J",
    major: "علم البيانات والمعلوماتية الحيوية",
    region: "jerusalem",
    regionText: "القدس الشريف",
    matchRate: 93.6,
    demand: "high",
    demandText: "إقبال مرتفع",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة بوليتكنك فلسطين",
    code: "PPU",
    major: "الذكاء الاصطناعي والأنظمة المدمجة",
    region: "westbank",
    regionText: "الضفة الغربية (الخليل)",
    matchRate: 92.4,
    demand: "med",
    demandText: "إقبال متزايد",
    status: "معتمد رسمياً"
  },
  {
    university: "الجامعة العربية الأمريكية",
    code: "AAUP",
    major: "هندسة وتطوير الأنظمة الذكية",
    region: "westbank",
    regionText: "الضفة الغربية (جنين)",
    matchRate: 94.0,
    demand: "high",
    demandText: "إقبال مرتفع",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة الأقصى",
    code: "AQU",
    major: "تكنولوجيا المعلومات والحوسبة السحابية",
    region: "gaza",
    regionText: "قطاع غزة (خان يونس)",
    matchRate: 91.8,
    demand: "med",
    demandText: "إقبال متزايد",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة غزة",
    code: "GU",
    major: "الوسائط المتعددة والذكاء التوليدي",
    region: "gaza",
    regionText: "قطاع غزة",
    matchRate: 89.5,
    demand: "med",
    demandText: "إقبال متزايد",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة فلسطين",
    code: "UP",
    major: "هندسة البرمجيات وتطبيقات الموبايل",
    region: "gaza",
    regionText: "قطاع غزة (الزهراء)",
    matchRate: 90.2,
    demand: "med",
    demandText: "إقبال متزايد",
    status: "معتمد رسمياً"
  },
  {
    university: "جامعة الخليل",
    code: "HU",
    major: "إدارة التكنولوجيا والتحول الرقمي",
    region: "westbank",
    regionText: "الضفة الغربية (الخليل)",
    matchRate: 91.4,
    demand: "med",
    demandText: "إقبال متزايد",
    status: "معتمد رسمياً"
  }
];

function renderAcademicReportTable(filteredData) {
  const tbody = document.getElementById("academicReportTableBody");
  if (!tbody) return;

  const data = filteredData || academicReportData;
  if (data.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; padding: 24px; color: #64748B;">لا توجد نتائج مطابقة لمعايير البحث الحالية</td></tr>`;
    return;
  }

  tbody.innerHTML = data.map(item => {
    const isHigh = item.matchRate >= 94;
    const progressClass = isHigh ? "green" : "blue";
    const tagClass = item.demand === "high" ? "high" : "med";
    return `
      <tr>
        <td>
          <div style="font-weight: 700; color: #173873;">${item.university}</div>
          <span style="font-size: 11px; color: #64748B; font-family: 'Poppins', sans-serif;">${item.code}</span>
        </td>
        <td style="font-weight: 600; color: #1E293B;">${item.major}</td>
        <td><span style="font-size: 12px; color: #475569;">${item.regionText}</span></td>
        <td>
          <div style="display: flex; align-items: center;">
            <div class="report-progress-bar">
              <div class="report-progress-fill ${progressClass}" style="width: ${item.matchRate}%;"></div>
            </div>
            <strong style="font-size: 13px; font-family: 'Poppins', sans-serif; color: ${isHigh ? '#059669' : '#2F68FF'}; min-width: 44px;">
              ${item.matchRate}%
            </strong>
          </div>
        </td>
        <td>
          <span class="report-tag-pill ${tagClass}">
            <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>
            <span>${item.demandText}</span>
          </span>
        </td>
        <td>
          <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 11.5px; font-weight: 700; color: #059669;">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>${item.status}</span>
          </span>
        </td>
      </tr>
    `;
  }).join("");
}

function openAcademicMatchReportModal() {
  renderAcademicReportTable();
  openModal("modalAcademicMatchReport");
  showToast("تم فتح وتفعيل تقرير المطابقة الأكاديمية الشامل بنجاح!");
}

function filterAcademicReport() {
  const query = (document.getElementById("reportSearchInput")?.value || "").trim().toLowerCase();
  const region = document.getElementById("reportRegionSelect")?.value || "all";
  const rate = document.getElementById("reportRateSelect")?.value || "all";

  const filtered = academicReportData.filter(item => {
    const matchQuery = !query || item.university.toLowerCase().includes(query) || item.major.toLowerCase().includes(query) || item.code.toLowerCase().includes(query);
    const matchRegion = region === "all" || item.region === region;
    const matchRate = rate === "all" || (rate === "high" && item.matchRate >= 95) || (rate === "mid" && item.matchRate >= 90 && item.matchRate < 95);
    return matchQuery && matchRegion && matchRate;
  });

  renderAcademicReportTable(filtered);
}

function exportAcademicMatchReportCsv() {
  let csv = "\uFEFFالجامعة,الرمز,التخصص الأكاديمي,المنطقة,مؤشر دقة المطابقة (%),مستوى الإقبال,حالة الاعتماد\r\n";
  academicReportData.forEach(row => {
    csv += `"${row.university}","${row.code}","${row.major}","${row.regionText}","${row.matchRate}%","${row.demandText}","${row.status}"\r\n`;
  });

  const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = `academic-match-report-${new Date().toISOString().slice(0, 10)}.csv`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);

  showToast("تم تصدير تقرير المطابقة الأكاديمية بصيغة Excel / CSV بنجاح!");
}

function exportAcademicMatchReportPdf() {
  showToast("جاري تجهيز تقرير المطابقة للطباعة والحفظ بصيغة PDF...");
  setTimeout(() => {
    window.print();
  }, 500);
}

function printAcademicMatchReport() {
  window.print();
}

// إتاحة الدوال للنطاق العام (Global Scope)
window.openAcademicMatchReportModal = openAcademicMatchReportModal;
window.filterAcademicReport = filterAcademicReport;
window.exportAcademicMatchReportCsv = exportAcademicMatchReportCsv;
window.exportAcademicMatchReportPdf = exportAcademicMatchReportPdf;
window.printAcademicMatchReport = printAcademicMatchReport;
window.showCustomConfirm = showCustomConfirm;
window.closeConfirmModal = closeConfirmModal;
