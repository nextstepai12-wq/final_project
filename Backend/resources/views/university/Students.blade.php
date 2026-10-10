<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الطلاب — لوحة تحكم الإدارة | NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/students.css') }}">
  <style>
    .cascade-step[hidden] { display: none; }
  </style>
</head>
<body data-page="students">

<header class="admin-topbar" id="adminTopbar"></header>

<div class="admin-layout">
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <main class="admin-main admin-main-content">

    <!-- ====== PAGE HEADER ====== -->
    <div class="admin-page-head">
      <div>
        <h1>إدارة الطلاب</h1>
        <p id="pageSubtitle">عرض وتحليل بيانات الطلاب حسب العمادة والتخصص.</p>
      </div>
      <div class="page-actions">
        <button type="button" class="pill-btn" id="changeFilterBtn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M6 12h12M10 18h4"/></svg>
          تغيير الفلتر
        </button>
        <span class="ai-badge">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h7v8l10-12h-7z"/></svg>
          بواسطة AI
        </span>
      </div>
    </div>

    <!-- ====== TIME FILTER ====== -->
    <div class="time-filter-bar">
      <span class="filter-label">الفترة الزمنية:</span>
      <div class="time-filter-buttons">
        <button type="button" class="time-filter-btn active" data-range="week">هذا الأسبوع</button>
        <button type="button" class="time-filter-btn" data-range="month">هذا الشهر</button>
        <button type="button" class="time-filter-btn" data-range="year">هذه السنة</button>
        <button type="button" class="time-filter-btn" data-range="all">كل الوقت</button>
      </div>
      <span class="time-range-info" id="timeRangeInfo">آخر 7 أيام</span>
    </div>

    <!-- ====== STATS GRID ====== -->
    <div class="student-stats-grid" id="studentStatsGrid">
      <!-- سيتم تعبئته بواسطة JavaScript -->
    </div>

    <!-- ====== CHARTS ROW ====== -->
    <div class="student-charts-row">
      <div class="admin-panel chart-panel">
        <div class="chart-card-head">
          <h3>التوزيع حسب المستوى الدراسي</h3>
        </div>
        <div class="chart-holder">
          <canvas id="levelChart"></canvas>
        </div>
      </div>
      <div class="admin-panel chart-panel">
        <div class="chart-card-head">
          <h3>المعدل التراكمي (GPA)</h3>
        </div>
        <div class="chart-holder">
          <canvas id="gpaChart"></canvas>
        </div>
      </div>
    </div>

    <!-- ====== STUDENTS TABLE ====== -->
    <div class="admin-panel">
      <div class="students-table-head">
        <h3>قائمة الطلاب <span id="studentCount" style="font-weight:400;color:var(--gray);font-size:0.85rem;"></span></h3>
        <div class="table-actions">
          <input type="text" placeholder="بحث عن طالب..." id="studentSearchInput">
          <button type="button" class="export-btn" id="exportCsvBtn">
            <span id="exportBtnLabel">تصدير PDF</span>
          </button>
        </div>
      </div>
      <div style="overflow-x:auto;">
        <table class="students-table">
          <thead>
            <tr>
              <th>#</th>
              <th>الاسم</th>
              <th>المعرف الجامعي</th>
              <th>التخصص</th>
              <th>المستوى</th>
              <th>المعدل</th>
              <th>تاريخ التسجيل</th>
            </tr>
          </thead>
          <tbody id="studentsTableBody">
            <!-- سيتم تعبئته بواسطة JavaScript -->
          </tbody>
        </table>
      </div>
      <div class="students-pagination" id="studentsPagination" style="display:none;">
        <span class="pagination-info" id="paginationInfo"></span>
        <div class="pagination-controls" id="paginationControls"></div>
      </div>
    </div>

  </main>
</div>

<!-- =========================================================
     FILTER SELECTION MODAL (يظهر أول ما تدخل الصفحة)
     فلتر متسلسل واحد: كلية → عمادة → تخصص
========================================================= -->
<div class="app-modal-overlay" id="filterModalOverlay" style="z-index:9999;">
  <div class="app-modal filter-modal" role="dialog" aria-modal="true" style="max-width:520px;">
    <div class="filter-modal-header">
      <h3>
        <span class="header-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        </span>
        <span id="filterModalTitle">اختيار الكلية والعمادة والتخصص</span>
      </h3>
    </div>

    <div class="filter-modal-body">
      <div class="cascade-fields" id="cascadeFields">

        <div class="cascade-step" id="stepCollege" @if(!$isUniversity) hidden @endif>
          <span class="cascade-step-num">1</span>
          <div class="cascade-step-body">
            <label for="filterCollege">الكلية</label>
            <select id="filterCollege">
              <option value="" disabled selected>-- اختر --</option>
              <option value="ALL">🔎 الكل (كل الكليات)</option>
            </select>
          </div>
        </div>

        <div class="cascade-step is-disabled" id="stepDeanship">
          <span class="cascade-step-num">2</span>
          <div class="cascade-step-body">
            <label for="filterDeanship">العمادة</label>
            <select id="filterDeanship" disabled>
              <option value="" disabled selected>-- اختر --</option>
            </select>
          </div>
        </div>

        <div class="cascade-step is-disabled" id="stepMajor">
          <span class="cascade-step-num">3</span>
          <div class="cascade-step-body">
            <label for="filterMajor">التخصص</label>
            <select id="filterMajor" disabled>
              <option value="" disabled selected>-- اختر --</option>
            </select>
          </div>
        </div>

      </div>
      <p class="cascade-hint" id="cascadeHint">اختر من قائمة الكلية للبدء (فيها خيار "الكل" لو ما بدك تحديد).</p>
    </div>

    <div class="filter-modal-footer">
      <button type="button" class="btn-cancel-outline" id="resetFilterBtn">إعادة تعيين</button>
      <button type="button" class="btn-save-primary" id="applyFilterBtn" disabled>عرض الطلاب</button>
    </div>
  </div>
</div>

<div id="admin-footer-slot"></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
  window.NextStepRoutes = {
    home:          "{{ Route::has('home') ? route('home') : '#' }}",
    overview:      "{{ Route::has('university.overview') ? route('university.overview') : '#' }}",
    students:      "{{ Route::has('university.students') ? route('university.students') : '#' }}",
    programs:      "{{ Route::has('university.Majors') ? route('university.Majors') : '#' }}",
    statistics:    "{{ Route::has('university.browse-deanships') ? route('university.browse-deanships') : '#' }}",
    support:       "{{ Route::has('university.support') ? route('university.support') : '#' }}",
    settings:      "{{ Route::has('university.settings') ? route('university.settings') : '#' }}",
    notifications: "{{ Route::has('university.notifications') ? route('university.notifications') : '#' }}",
    addProgram:    "{{ Route::has('university.Majors') ? route('university.Majors') : '#' }}",
    addDeanship:   "{{ Route::has('university.DeanshipFaculty.create') ? route('university.DeanshipFaculty.create') : '#' }}",
    avatarUrl: @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png'))
  };

  // ==== بيانات حقيقية جاية من الكنترولر ====
  window.NextStepStudentsData = {
    colleges: @json($collegesJson),
    deanships: @json($deanshipsJson),
    majorsByDeanship: @json($majorsJson),
    students: @json($studentsJson),
    isUniversity: @json($isUniversity)
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>

<script>
  (function() {
    'use strict';

    // ========================================================================
    // 1. DATA (جايه من الكنترولر عبر window.NextStepStudentsData)
    // ========================================================================
    var rawData = window.NextStepStudentsData || { colleges: [], deanships: [], majorsByDeanship: {}, students: [] };

    var MOCK_STUDENTS = rawData.students.map(function(s) {
      return {
        id: s.id,
        name: s.name,
        universityId: String(s.universityId),
        majorId: s.majorId,
        major: s.major,
        deanshipId: s.deanshipId,
        level: s.level,
        gpa: s.gpa,
        enrolled: s.enrolled
      };
    });

    var MOCK_COLLEGES = rawData.colleges;
    var MOCK_DEANSHIPS = rawData.deanships;
    var IS_UNIVERSITY = rawData.isUniversity === true;

    // { deanshipId: [{id, title}] }
    var MOCK_MAJORS_BY_DEANSHIP = rawData.majorsByDeanship || {};

    function getDeanshipsByCollege(collegeId) {
      if (!IS_UNIVERSITY) return MOCK_DEANSHIPS;
      return MOCK_DEANSHIPS.filter(function(d) { return d.college_id == collegeId; });
    }

    var ACADEMIC_WARNING_GPA = 2.0;

    // ========================================================================
    // 2. STATE
    // ========================================================================
    var state = {
      collegeId: '',
      deanshipId: '',
      majorId: '',
      timeRange: 'week',
      filteredStudents: [],
      currentPage: 1,
      pageSize: 10
    };

    // ========================================================================
    // 3. ELEMENTS
    // ========================================================================
    var filterModal = document.getElementById('filterModalOverlay');
    var filterCollege = document.getElementById('filterCollege');
    var filterDeanship = document.getElementById('filterDeanship');
    var filterMajor = document.getElementById('filterMajor');
    var stepCollege = document.getElementById('stepCollege');
    var stepDeanship = document.getElementById('stepDeanship');
    var stepMajor = document.getElementById('stepMajor');
    var filterModalTitle = document.getElementById('filterModalTitle');
    var cascadeHint = document.getElementById('cascadeHint');
    var applyBtn = document.getElementById('applyFilterBtn');
    var resetBtn = document.getElementById('resetFilterBtn');
    var changeFilterBtn = document.getElementById('changeFilterBtn');
    var statsGrid = document.getElementById('studentStatsGrid');
    var tableBody = document.getElementById('studentsTableBody');
    var studentCount = document.getElementById('studentCount');
    var searchInput = document.getElementById('studentSearchInput');
    var timeFilterBtns = document.querySelectorAll('.time-filter-btn');
    var timeRangeInfo = document.getElementById('timeRangeInfo');
    var pageSubtitle = document.getElementById('pageSubtitle');
    var paginationWrap = document.getElementById('studentsPagination');
    var paginationInfo = document.getElementById('paginationInfo');
    var paginationControls = document.getElementById('paginationControls');

    // ========================================================================
    // 4. MODAL CONTROLS
    // ========================================================================
    function openModal() {
      filterModal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }
    function closeModal() {
      filterModal.classList.remove('is-open');
      document.body.style.overflow = '';
    }

    setTimeout(openModal, 400);

    changeFilterBtn.addEventListener('click', openModal);
    filterModal.addEventListener('click', function(e) {
      if (e.target === filterModal) closeModal();
    });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && filterModal.classList.contains('is-open')) closeModal();
    });

    // ========================================================================
    // 5. CASCADING SELECTS (كلية → عمادة → تخصص) — بالـ IDs
    // ========================================================================
    function populateCollegeSelect() {
      MOCK_COLLEGES.forEach(function(c) {
        var opt = document.createElement('option');
        opt.value = c.id;
        opt.textContent = c.name;
        filterCollege.appendChild(opt);
      });
    }
    populateCollegeSelect();

    function resetDeanshipSelect() {
      filterDeanship.innerHTML = '<option value="" disabled selected>-- اختر --</option>';
    }
    function resetMajorSelect() {
      filterMajor.innerHTML = '<option value="" disabled selected>-- اختر --</option>';
    }

    function updateApplyButtonState() {
      var collegeOk = !IS_UNIVERSITY || filterCollege.value !== '';
      var deanshipOk = filterDeanship.disabled || filterDeanship.value !== '';
      var majorOk = filterMajor.disabled || filterMajor.value !== '';
      applyBtn.disabled = !(collegeOk && deanshipOk && majorOk);
    }

    function populateDeanshipSelect(collegeVal) {
      resetDeanshipSelect();
      var allOpt = document.createElement('option');
      allOpt.value = 'ALL';
      allOpt.textContent = IS_UNIVERSITY ? '🔎 الكل (كل عمادات الكلية)' : '🔎 الكل (كل العمادات)';
      filterDeanship.appendChild(allOpt);
      getDeanshipsByCollege(collegeVal).forEach(function(d) {
        var opt = document.createElement('option');
        opt.value = d.id;
        opt.textContent = d.name;
        filterDeanship.appendChild(opt);
      });
      filterDeanship.disabled = false;
      stepDeanship.classList.remove('is-disabled');
    }

    if (!IS_UNIVERSITY) {
      filterCollege.value = 'ALL';
      stepDeanship.querySelector('.cascade-step-num').textContent = '1';
      stepMajor.querySelector('.cascade-step-num').textContent = '2';
      filterModalTitle.textContent = 'اختيار العمادة والتخصص';
      cascadeHint.textContent = 'اختر من قائمة العمادة (فيها خيار "الكل" لو ما بدك تحديد).';
      populateDeanshipSelect('ALL');
    }

    filterCollege.addEventListener('change', function() {
      var collegeVal = this.value;

      resetDeanshipSelect();
      resetMajorSelect();
      filterMajor.disabled = true;
      stepMajor.classList.add('is-disabled');
      stepMajor.classList.remove('is-complete');
      stepDeanship.classList.remove('is-complete');

      if (collegeVal === 'ALL') {
        stepCollege.classList.add('is-complete');
        filterDeanship.disabled = true;
        stepDeanship.classList.add('is-disabled');
        cascadeHint.textContent = 'اخترت "الكل" بالكلية، فرح تنعرض بيانات كل الطلاب مباشرة.';
      } else if (collegeVal) {
        stepCollege.classList.add('is-complete');
        populateDeanshipSelect(collegeVal);
        cascadeHint.textContent = 'اختر من قائمة العمادة (فيها خيار "الكل" لو ما بدك تحديد).';
      } else {
        stepCollege.classList.remove('is-complete');
        filterDeanship.disabled = true;
        stepDeanship.classList.add('is-disabled');
        cascadeHint.textContent = 'اختر من قائمة الكلية للبدء (فيها خيار "الكل" لو ما بدك تحديد).';
      }

      updateApplyButtonState();
    });

    filterDeanship.addEventListener('change', function() {
      var deanshipVal = this.value;
      resetMajorSelect();
      stepMajor.classList.remove('is-complete');

      if (deanshipVal === 'ALL') {
        stepDeanship.classList.add('is-complete');
        filterMajor.disabled = true;
        stepMajor.classList.add('is-disabled');
        cascadeHint.textContent = IS_UNIVERSITY
          ? 'اخترت "الكل" بالعمادة، فرح تنعرض بيانات كل طلاب الكلية.'
          : 'اخترت "الكل" بالعمادة، فرح تنعرض بيانات كل الطلاب.';
      } else if (deanshipVal && MOCK_MAJORS_BY_DEANSHIP[deanshipVal]) {
        stepDeanship.classList.add('is-complete');
        var allOpt = document.createElement('option');
        allOpt.value = 'ALL';
        allOpt.textContent = '🔎 الكل (كل تخصصات العمادة)';
        filterMajor.appendChild(allOpt);
        MOCK_MAJORS_BY_DEANSHIP[deanshipVal].forEach(function(major) {
          var opt = document.createElement('option');
          opt.value = major.id;
          opt.textContent = major.title;
          filterMajor.appendChild(opt);
        });
        filterMajor.disabled = false;
        stepMajor.classList.remove('is-disabled');
        cascadeHint.textContent = 'اختر من قائمة التخصص (فيها خيار "الكل" لو ما بدك تحديد).';
      } else {
        stepDeanship.classList.remove('is-complete');
        filterMajor.disabled = true;
        stepMajor.classList.add('is-disabled');
        cascadeHint.textContent = 'اختر من قائمة العمادة (فيها خيار "الكل" لو ما بدك تحديد).';
      }

      updateApplyButtonState();
    });

    filterMajor.addEventListener('change', function() {
      if (this.value === 'ALL') {
        stepMajor.classList.add('is-complete');
        cascadeHint.textContent = 'اخترت "الكل" بالتخصص، فرح تنعرض بيانات كل طلاب العمادة.';
      } else if (this.value) {
        stepMajor.classList.add('is-complete');
        cascadeHint.textContent = 'رح تنعرض بيانات هاد التخصص بس.';
      } else {
        stepMajor.classList.remove('is-complete');
      }
      updateApplyButtonState();
    });

    // ========================================================================
    // 6. TIME FILTER
    // ========================================================================
    function getDateRange(range) {
      var now = new Date();
      var start = new Date(now);
      var end = new Date(now);
      var labels = {
        week: 'آخر 7 أيام',
        month: 'آخر 30 يوم',
        year: 'آخر 12 شهر',
        all: 'كل الوقت'
      };
      switch(range) {
        case 'week': start.setDate(now.getDate() - 7); break;
        case 'month': start.setDate(now.getDate() - 30); break;
        case 'year': start.setFullYear(now.getFullYear() - 1); break;
        case 'all':
          start = new Date(2000, 0, 1);
          end = new Date(2100, 0, 1);
          break;
      }
      return { start: start, end: end, label: labels[range] || labels.week };
    }

    timeFilterBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        timeFilterBtns.forEach(function(b) { b.classList.remove('active'); });
        this.classList.add('active');
        state.timeRange = this.dataset.range;
        var range = getDateRange(state.timeRange);
        timeRangeInfo.textContent = range.label;
        state.currentPage = 1;
        applyFilters();
      });
    });

    // ========================================================================
    // 7. FILTER STUDENTS
    // ========================================================================
    function filterStudents(state, searchQuery) {
      var filtered = MOCK_STUDENTS;

      if (state.majorId) {
        filtered = filtered.filter(function(s) { return s.majorId == state.majorId; });
      } else if (state.deanshipId) {
        filtered = filtered.filter(function(s) { return s.deanshipId == state.deanshipId; });
      } else if (state.collegeId) {
        var collegeDeanshipIds = getDeanshipsByCollege(state.collegeId).map(function(d) { return d.id; });
        filtered = filtered.filter(function(s) { return collegeDeanshipIds.includes(s.deanshipId); });
      }

      var range = getDateRange(state.timeRange);
      filtered = filtered.filter(function(s) {
        var date = new Date(s.enrolled);
        return date >= range.start && date <= range.end;
      });

      if (searchQuery) {
        var q = searchQuery.toLowerCase();
        filtered = filtered.filter(function(s) {
          return s.name.toLowerCase().includes(q) ||
                 s.universityId.toLowerCase().includes(q) ||
                 s.major.toLowerCase().includes(q);
        });
      }

      return filtered;
    }

    // ========================================================================
    // 8. RENDER FUNCTIONS
    // ========================================================================
    function renderStats(students) {
      var total = students.length;
      var newStudents = students.filter(function(s) {
        var range = getDateRange('week');
        var date = new Date(s.enrolled);
        return date >= range.start;
      }).length;

      var academicWarning = students.filter(function(s) {
        return s.gpa < ACADEMIC_WARNING_GPA;
      }).length;

      var avgGpa = total > 0 ? (students.reduce(function(sum, s) { return sum + s.gpa; }, 0) / total).toFixed(1) : 0;

      statsGrid.innerHTML = `
        <div class="student-stat-card">
          <div class="stat-icon blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div>
            <div class="stat-number" data-count="${total}">0</div>
            <div class="stat-label">إجمالي الطلاب</div>
          </div>
        </div>
        <div class="student-stat-card">
          <div class="stat-icon mint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3L2 9l10 6 10-6-10-6z"/><path d="M2 15l10 6 10-6"/><path d="M2 21l10-6 10 6"/></svg>
          </div>
          <div>
            <div class="stat-number" data-count="${newStudents}">0</div>
            <div class="stat-label">جدد (آخر 7 أيام)</div>
          </div>
        </div>
        <div class="student-stat-card">
          <div class="stat-icon navy" style="background:rgba(198,40,40,0.1);color:#C62828;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
          </div>
          <div>
            <div class="stat-number" data-count="${academicWarning}">0</div>
            <div class="stat-label">تحت الإنذار الأكاديمي</div>
          </div>
        </div>
        <div class="student-stat-card">
          <div class="stat-icon purple">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M6 4l2 2M18 4l-2 2M4 10h4M16 10h4M6 16l2-2M18 16l-2-2M12 18v4"/></svg>
          </div>
          <div>
            <div class="stat-number" data-count="${avgGpa}">0</div>
            <div class="stat-label">متوسط المعدل</div>
          </div>
        </div>
      `;

      document.querySelectorAll('.stat-number[data-count]').forEach(function(el) {
        var target = parseFloat(el.dataset.count);
        var isFloat = target % 1 !== 0;
        var current = 0;
        var step = target / 40 || 0;
        var timer = setInterval(function() {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(timer);
          }
          el.textContent = isFloat ? current.toFixed(1) : Math.floor(current);
        }, 30);
      });
    }

    function renderTable(students) {
      studentCount.textContent = '(' + students.length + ' طالب)';
      tableBody.innerHTML = '';

      if (!students.length) {
        tableBody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:40px;color:var(--gray);">لا يوجد طلاب مطابقين للفلتر</td></tr>`;
        paginationWrap.style.display = 'none';
        return;
      }

      var pageSize = state.pageSize;
      var totalPages = Math.max(1, Math.ceil(students.length / pageSize));
      if (state.currentPage > totalPages) state.currentPage = totalPages;
      if (state.currentPage < 1) state.currentPage = 1;

      var startIdx = (state.currentPage - 1) * pageSize;
      var pageStudents = students.slice(startIdx, startIdx + pageSize);

      pageStudents.forEach(function(s, i) {
        var warningBadge = s.gpa < ACADEMIC_WARNING_GPA
          ? ' <span class="status-pill rejected" title="تحت الإنذار الأكاديمي"><span class="dot"></span> إنذار</span>'
          : '';
        var tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${startIdx + i + 1}</td>
          <td><strong>${s.name}</strong></td>
          <td>${s.universityId}</td>
          <td>${s.major}</td>
          <td>${s.level}</td>
          <td>${s.gpa}${warningBadge}</td>
          <td>${s.enrolled}</td>
        `;
        tableBody.appendChild(tr);
      });

      renderPagination(students.length, totalPages);
    }

    function renderPagination(totalItems, totalPages) {
      if (totalPages <= 1) {
        paginationWrap.style.display = 'none';
        return;
      }
      paginationWrap.style.display = 'flex';

      var pageSize = state.pageSize;
      var startItem = (state.currentPage - 1) * pageSize + 1;
      var endItem = Math.min(state.currentPage * pageSize, totalItems);
      paginationInfo.textContent = 'عرض ' + startItem + '–' + endItem + ' من أصل ' + totalItems + ' طالب';

      paginationControls.innerHTML = '';

      function makeBtn(label, page, opts) {
        opts = opts || {};
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = label;
        if (opts.active) btn.classList.add('active');
        if (opts.disabled) btn.disabled = true;
        if (!opts.disabled) {
          btn.addEventListener('click', function() {
            state.currentPage = page;
            renderTable(state.filteredStudents);
          });
        }
        return btn;
      }

      paginationControls.appendChild(
        makeBtn('السابق', state.currentPage - 1, { disabled: state.currentPage === 1 })
      );

      var pages = [];
      var cur = state.currentPage;
      pages.push(1);
      for (var p = cur - 1; p <= cur + 1; p++) {
        if (p > 1 && p < totalPages) pages.push(p);
      }
      if (totalPages > 1) pages.push(totalPages);
      pages = pages.filter(function(v, i, arr) { return arr.indexOf(v) === i; }).sort(function(a, b) { return a - b; });

      var prevPage = null;
      pages.forEach(function(p) {
        if (prevPage !== null && p - prevPage > 1) {
          var ell = document.createElement('span');
          ell.className = 'pagination-ellipsis';
          ell.textContent = '…';
          paginationControls.appendChild(ell);
        }
        paginationControls.appendChild(makeBtn(String(p), p, { active: p === cur }));
        prevPage = p;
      });

      paginationControls.appendChild(
        makeBtn('التالي', state.currentPage + 1, { disabled: state.currentPage === totalPages })
      );
    }

    function updateCharts(students) {
      // المستويات: عم نستخرجها من الداتا الفعلية بدل قايمة ثابتة، لأنه academic_level نص حر
      var levelsSet = {};
      students.forEach(function(s) { if (s.level) levelsSet[s.level] = true; });
      var levels = Object.keys(levelsSet);
      if (!levels.length) levels = ['-'];

      var levelCounts = levels.map(function(l) {
        return students.filter(function(s) { return s.level === l; }).length;
      });

      var gpaRanges = ['0-2', '2-2.5', '2.5-3', '3-3.5', '3.5-4'];
      var gpaCounts = gpaRanges.map(function(range) {
        var parts = range.split('-').map(Number);
        return students.filter(function(s) {
          return s.gpa >= parts[0] && s.gpa < parts[1];
        }).length;
      });

      var colors = ['#2F6BFF', '#16C088', '#B4790C', '#5B6B79', '#35D0FF'];

      var ctx1 = document.getElementById('levelChart').getContext('2d');
      if (window._levelChart) {
        window._levelChart.destroy();
      }
      window._levelChart = new Chart(ctx1, {
        type: 'bar',
        data: {
          labels: levels,
          datasets: [{ data: levelCounts, backgroundColor: colors, borderRadius: 8 }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
          animation: { duration: 800 }
        }
      });

      var ctx2 = document.getElementById('gpaChart').getContext('2d');
      if (window._gpaChart) {
        window._gpaChart.destroy();
      }
      window._gpaChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
          labels: gpaRanges,
          datasets: [{ data: gpaCounts, backgroundColor: ['#D9DFE7', '#B4790C', '#16C088', '#2F6BFF', '#16233D'], cutout: '65%' }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { position: 'bottom', labels: { font: { family: 'Cairo', size: 11 } } }
          },
          animation: { animateRotate: true, duration: 900 }
        }
      });
    }

    // ========================================================================
    // 9. APPLY FILTERS
    // ========================================================================
    function applyFilters() {
      var searchQuery = searchInput.value;
      var filtered = filterStudents(state, searchQuery);
      state.filteredStudents = filtered;
      renderStats(filtered);
      renderTable(filtered);
      updateCharts(filtered);

      var parts = [];
      if (state.majorId) {
        var m = MOCK_STUDENTS.find(function(s) { return s.majorId == state.majorId; });
        if (m) parts.push(m.major);
      } else if (state.deanshipId) {
        var deanshipObj = MOCK_DEANSHIPS.find(function(d) { return d.id == state.deanshipId; });
        if (deanshipObj) parts.push(deanshipObj.name);
      } else if (state.collegeId) {
        var collegeObj = MOCK_COLLEGES.find(function(c) { return c.id == state.collegeId; });
        if (collegeObj) parts.push(collegeObj.name);
      }

      pageSubtitle.textContent = parts.length
        ? 'عرض بيانات طلاب ' + parts.join(' — ')
        : 'عرض بيانات جميع الطلاب';
    }

    // ========================================================================
    // 10. APPLY FILTER FROM MODAL
    // ========================================================================
    applyBtn.addEventListener('click', function() {
      if (applyBtn.disabled) return;

      state.collegeId = (filterCollege.value === 'ALL') ? '' : filterCollege.value;
      state.deanshipId = (filterDeanship.disabled || filterDeanship.value === 'ALL') ? '' : filterDeanship.value;
      state.majorId = (filterMajor.disabled || filterMajor.value === 'ALL') ? '' : filterMajor.value;
      state.currentPage = 1;

      closeModal();
      applyFilters();
    });

    resetBtn.addEventListener('click', function() {
      if (IS_UNIVERSITY) {
        filterCollege.selectedIndex = 0;
        resetDeanshipSelect();
        filterDeanship.disabled = true;
        stepCollege.classList.remove('is-complete');
        cascadeHint.textContent = 'اختر من قائمة الكلية للبدء (فيها خيار "الكل" لو ما بدك تحديد).';
      } else {
        filterCollege.value = 'ALL';
        populateDeanshipSelect('ALL');
        filterDeanship.value = 'ALL';
        stepCollege.classList.add('is-complete');
        stepDeanship.classList.add('is-complete');
        cascadeHint.textContent = 'اختر من قائمة العمادة (فيها خيار "الكل" لو ما بدك تحديد).';
      }
      resetMajorSelect();
      filterMajor.disabled = true;
      stepMajor.classList.add('is-disabled');
      stepMajor.classList.remove('is-complete');
      if (IS_UNIVERSITY) {
        stepDeanship.classList.add('is-disabled');
        stepDeanship.classList.remove('is-complete');
      } else {
        stepDeanship.classList.remove('is-disabled');
        stepDeanship.classList.add('is-complete');
      }
      updateApplyButtonState();

      state.collegeId = '';
      state.deanshipId = '';
      state.majorId = '';
      state.currentPage = 1;

      closeModal();
      applyFilters();
    });

    // ========================================================================
    // 11. SEARCH
    // ========================================================================
    searchInput.addEventListener('input', function() {
      state.currentPage = 1;
      applyFilters();
    });

    // ========================================================================
    // 12. EXPORT PDF
    // ========================================================================
    var exportBtn = document.getElementById('exportCsvBtn');
    var exportBtnLabel = document.getElementById('exportBtnLabel');

    function buildExportHtml(students) {
      var rows = students.map(function(s, i) {
        var warning = s.gpa < ACADEMIC_WARNING_GPA
          ? ' <span style="display:inline-block;margin-inline-start:6px;background:rgba(198,40,40,0.1);color:#C62828;font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;">إنذار</span>'
          : '';
        return (
          '<tr>' +
            '<td style="padding:10px 12px;border-bottom:1px solid #EDEFF2;">' + (i + 1) + '</td>' +
            '<td style="padding:10px 12px;border-bottom:1px solid #EDEFF2;font-weight:700;">' + s.name + '</td>' +
            '<td style="padding:10px 12px;border-bottom:1px solid #EDEFF2;">' + s.universityId + '</td>' +
            '<td style="padding:10px 12px;border-bottom:1px solid #EDEFF2;">' + s.major + '</td>' +
            '<td style="padding:10px 12px;border-bottom:1px solid #EDEFF2;">' + s.level + '</td>' +
            '<td style="padding:10px 12px;border-bottom:1px solid #EDEFF2;">' + s.gpa + warning + '</td>' +
            '<td style="padding:10px 12px;border-bottom:1px solid #EDEFF2;">' + s.enrolled + '</td>' +
          '</tr>'
        );
      }).join('');

      var subtitleParts = [];
      if (state.majorId) {
        var m = MOCK_STUDENTS.find(function(s) { return s.majorId == state.majorId; });
        if (m) subtitleParts.push(m.major);
      } else if (state.deanshipId) {
        var deanshipObj = MOCK_DEANSHIPS.find(function(d) { return d.id == state.deanshipId; });
        if (deanshipObj) subtitleParts.push(deanshipObj.name);
      } else if (state.collegeId) {
        var collegeObj = MOCK_COLLEGES.find(function(c) { return c.id == state.collegeId; });
        if (collegeObj) subtitleParts.push(collegeObj.name);
      }
      var subtitle = subtitleParts.length ? subtitleParts.join(' — ') : 'جميع الطلاب';

      return (
        '<div dir="rtl" style="width:1000px;padding:36px;font-family:Cairo,Arial,sans-serif;background:#fff;color:#16233D;">' +
          '<h1 style="margin:0 0 4px;font-size:22px;">قائمة الطلاب</h1>' +
          '<p style="margin:0 0 2px;color:#5B6B79;font-size:13px;">النطاق: ' + subtitle + '</p>' +
          '<p style="margin:0 0 20px;color:#5B6B79;font-size:13px;">تاريخ التصدير: ' + new Date().toISOString().slice(0, 10) + '  •  إجمالي الطلاب: ' + students.length + '</p>' +
          '<table style="width:100%;border-collapse:collapse;font-size:13px;">' +
            '<thead><tr style="background:#2F6BFF;color:#fff;">' +
              '<th style="padding:10px 12px;text-align:right;">#</th>' +
              '<th style="padding:10px 12px;text-align:right;">الاسم</th>' +
              '<th style="padding:10px 12px;text-align:right;">المعرف الجامعي</th>' +
              '<th style="padding:10px 12px;text-align:right;">التخصص</th>' +
              '<th style="padding:10px 12px;text-align:right;">المستوى</th>' +
              '<th style="padding:10px 12px;text-align:right;">المعدل</th>' +
              '<th style="padding:10px 12px;text-align:right;">تاريخ التسجيل</th>' +
            '</tr></thead>' +
            '<tbody>' + rows + '</tbody>' +
          '</table>' +
        '</div>'
      );
    }

    exportBtn.addEventListener('click', function() {
      var students = state.filteredStudents;
      if (!students.length) {
        alert('لا يوجد طلاب لتصديرهم.');
        return;
      }

      var jsPDFCtor = window.jspdf && window.jspdf.jsPDF;
      if (!jsPDFCtor || !window.html2canvas) {
        alert('تعذر تحميل مكتبات التصدير. تأكد من الاتصال بالإنترنت وحاول مرة أخرى.');
        return;
      }

      exportBtn.disabled = true;
      var originalLabel = exportBtnLabel.textContent;
      exportBtnLabel.textContent = 'جارٍ التصدير...';

      var container = document.createElement('div');
      container.style.position = 'fixed';
      container.style.top = '0';
      container.style.left = '-99999px';
      container.style.zIndex = '-1';
      container.innerHTML = buildExportHtml(students);
      document.body.appendChild(container);

      html2canvas(container, { scale: 2, backgroundColor: '#ffffff' })
        .then(function(canvas) {
          var imgData = canvas.toDataURL('image/png');
          var doc = new jsPDFCtor({ orientation: 'landscape', unit: 'pt', format: 'a4' });

          var pageWidth = doc.internal.pageSize.getWidth();
          var pageHeight = doc.internal.pageSize.getHeight();
          var margin = 24;
          var imgWidth = pageWidth - margin * 2;
          var imgHeight = (canvas.height * imgWidth) / canvas.width;

          var heightLeft = imgHeight;
          var position = margin;

          doc.addImage(imgData, 'PNG', margin, position, imgWidth, imgHeight);
          heightLeft -= (pageHeight - margin * 2);

          while (heightLeft > 0) {
            position = heightLeft - imgHeight + margin;
            doc.addPage();
            doc.addImage(imgData, 'PNG', margin, position, imgWidth, imgHeight);
            heightLeft -= (pageHeight - margin * 2);
          }

          var fileNamePart = state.majorId || state.deanshipId || state.collegeId || 'all';
          doc.save('students_' + fileNamePart + '_' + new Date().toISOString().slice(0, 10) + '.pdf');
        })
        .catch(function(err) {
          console.error('Export students PDF error:', err);
          alert('صار خطأ أثناء توليد ملف الـ PDF. حاول مرة أخرى.');
        })
        .finally(function() {
          document.body.removeChild(container);
          exportBtn.disabled = false;
          exportBtnLabel.textContent = originalLabel;
        });
    });

    // ========================================================================
    // 13. INIT
    // ========================================================================
    try {
      applyFilters();
    } catch (err) {
      console.error('تعذر تحميل البيانات الأولية:', err);
    }

  })();
</script>
 <script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",

    statistics:    "{{ route('university.statistics') }}",
    support:       "{{route('university.support')}}",


    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications')}}",
    addProgram:    "{{ route('university.majors') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl: @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png')),

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>
</body>
</html>
