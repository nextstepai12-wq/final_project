@extends('layouts.student')

@php
    $user      = $user ?? Auth::user();
    $profile   = $user?->profile;
    $major     = $major ?? $profile?->currentMajor;
    $studyPlan = $studyPlan ?? null;

    // القيم الجاية من الكنترولر (ما بنعيد حسابها هون)
    $enrolledCourseCodes  = $enrolledCourseCodes ?? [];
    $completedCourseCodes = $completedCourseCodes ?? [];
    $curYear              = $curYear ?? null;
    $curSem               = $curSem ?? null;
    $totalHours           = $totalHours ?? 0;
    $completedHours       = $completedHours ?? 0;
    $remainingHours       = $remainingHours ?? 0;
    $currentLoadHours     = $currentLoadHours ?? 0;
    $currentLoadCount     = $currentLoadCount ?? 0;
    $maxLoadHours         = $maxLoadHours ?? 19;
    $currentGpa           = $currentGpa ?? null;
    $gradeLabel           = $gradeLabel ?? null;
    $remainingSemesters   = $remainingSemesters ?? 0;
    $gradSeason           = $gradSeason ?? '—';

    $majorTitle = $major?->title ?? 'التخصص غير محدد';

    $yearNames = [
        1 => 'السنة الأولى', 2 => 'السنة الثانية', 3 => 'السنة الثالثة',
        4 => 'السنة الرابعة', 5 => 'السنة الخامسة', 6 => 'السنة السادسة',
    ];

    $semNames = [
        1 => 'الفصل الدراسي الأول',
        2 => 'الفصل الدراسي الثاني',
        3 => 'الفصل الصيفي',
    ];

    $semesters = [];

    $studyPlanCourses = $studyPlan?->studyPlanCourses;

    if ($studyPlanCourses && $studyPlanCourses->isNotEmpty()) {
        $grouped = $studyPlanCourses
            ->sortBy([['year_number', 'asc'], ['semester_number', 'asc'], ['order_index', 'asc']])
            ->groupBy('year_number');

        foreach ($grouped as $yearNum => $coursesInYear) {
            foreach ($coursesInYear->groupBy('semester_number') as $semNum => $courses) {

                // حالة الفصل (للشارة فقط، ما بتأثر على العرض)
                $status = null;
                if ($curYear) {
                    if ($yearNum < $curYear || ($yearNum == $curYear && $semNum < ($curSem ?? 1))) {
                        $status = 'done';
                    } elseif ($yearNum == $curYear && $semNum == ($curSem ?? 1)) {
                        $status = 'current';
                    } else {
                        $status = 'upcoming';
                    }
                }

                $items = [];

                foreach ($courses as $ci) {
                    $course = $ci->course;

                    $courseName = $course?->name_ar
                        ?? $ci->name_ar
                        ?? $course?->title
                        ?? $ci->name_en
                        ?? 'اسم المساق غير متوفر';

                    $courseCode = $course?->code ?? $ci->code ?? '—';
                    $isElective = (bool) $ci->is_elective;

                    $items[] = [
                        'code'        => $courseCode,
                        'name'        => $courseName,
                        'display'     => $courseName,
                        'category'    => $isElective ? 'major-elective' : 'major-required',
                        'tag_class'   => $isElective ? 'tag-purple' : 'tag-blue',
                        'tag_label'   => $isElective ? 'اختياري تخصص' : 'إجباري تخصص',
                        'in_progress' => in_array($courseCode, $enrolledCourseCodes, true),
                        'completed'   => in_array($courseCode, $completedCourseCodes, true),
                        'hours'       => $ci->effective_credit_hours,
                        'hours_label' => 'ساعة معتمدة',
                        'prereq'      => $course?->prerequisites_text ?? null,
                        'desc'        => $course?->description ?? null,
                    ];
                }

                $semesterHours = $courses->sum(fn ($c) => (float) ($c->effective_credit_hours ?? 0));

                $semesters[] = [
                    'year'    => $yearNum,
                    'sem'     => $semNum,
                    'status'  => $status,
                    'title'   => ($yearNames[$yearNum] ?? "السنة {$yearNum}") . ' — ' . ($semNames[$semNum] ?? "الفصل {$semNum}"),
                    'meta'    => 'مجموع الساعات: ' . $semesterHours . ' ساعة معتمدة (' . $courses->count() . ' مساقات)',
                    'courses' => $items,
                ];
            }
        }
    }

    $maxYear = collect($semesters)->max('year') ?? 0;
@endphp

@section('title', 'الخطة الدراسية الذكية | NextStep AI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/study-plan.css') }}">
<style>
  body { background-color:#F7FAFC !important; background-image:none !important; color:#1F2937 !important; min-height:100vh; font-family:'Cairo',sans-serif !important; }
  .sidebar { height:791px !important; border:1px solid #E5E7EB !important; background:#FFF !important; box-shadow:0 4px 18px rgba(23,56,115,.05) !important; border-radius:16px !important; }
  .course-item.is-completed { opacity:.55; filter:grayscale(1); }
  .course-done-tag { font-weight:700; color:#6B7280; padding:6px 12px; }
</style>
@endpush

@section('content')

  <!-- شريط فتح القائمة للشاشات الصغيرة -->
  <div class="mobile-sidebar-toggle-bar">
    <button type="button" class="btn-mobile-sidebar-trigger" id="btnOpenMobileDrawer">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
      <span>تصفح القائمة والخدمات الرئيسية</span>
    </button>
  </div>

  <!-- 1. البانر -->
  <section class="plan-hero">
    <div class="plan-hero-info">
      <div class="plan-ai-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
        </svg>
        <span>خطة استباقية مخصصة بالذكاء الاصطناعي لمسارك الجامعي</span>
      </div>
      <h1 class="plan-hero-title">الخطة الدراسية المقترحة: <span class="highlight-cyan">{{ $majorTitle }}</span></h1>
      <p class="plan-hero-desc">
        تم بناء هذه الخطة وفق أحدث معايير الاعتماد الأكاديمي، وبناءً على نتائج اختبار الميول وتوزيع ساعات التخرج المتوازن لتحقيق أقصى معدل امتياز وتفوق تنافسي.
      </p>
    </div>

    <div class="plan-hero-actions">
      @if(!empty($studyPlan) && !empty($studyPlan->source_pdf_path))
        <a href="{{ route('student.study-plan.download-pdf', $studyPlan->id) }}" class="btn-primary-action" title="تحميل الخطة بصيغة PDF">
      @else
        <button type="button" class="btn-primary-action" id="btnDownloadPdf" title="طباعة الخطة">
      @endif
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="18" height="18">
            <path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>
          </svg>
          <span>تحميل الخطة PDF</span>
      @if(!empty($studyPlan) && !empty($studyPlan->source_pdf_path))
        </a>
      @else
        </button>
      @endif
    </div>
  </section>

  <!-- 2. مؤشرات الأداء -->
  <section class="plan-kpis">
    <div class="kpi-card">
      <div class="kpi-top">
        <span class="kpi-label">الساعات المعتمدة</span>
        <div class="kpi-icon-wrap kpi-icon-blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-value">{{ $completedHours }}</span>
        <span class="kpi-unit">/ {{ $totalHours }} ساعة إجمالية</span>
      </div>
      <div class="kpi-progress">
        <div class="kpi-progress-bar" style="width: {{ round(($completedHours / max(1, $totalHours)) * 100, 1) }}%;"></div>
      </div>
      <div class="kpi-subtext"><span>المتبقي:</span> <strong>{{ $remainingHours }} ساعة دراسية</strong></div>
    </div>

    <div class="kpi-card">
      <div class="kpi-top">
        <span class="kpi-label">المعدل التراكمي</span>
        <div class="kpi-icon-wrap kpi-icon-mint">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
      </div>

      <div class="kpi-value-row">
        <span class="kpi-value">{{ $currentGpa !== null ? $currentGpa . '%' : '—' }}</span>
        @if($gradeLabel)
          <span class="kpi-pill {{ $gradeLabel === 'امتياز' ? 'kpi-pill-mint' : 'kpi-pill-blue' }}">{{ $gradeLabel }}</span>
        @endif
      </div>

      <div class="kpi-subtext">
        @if($currentGpa !== null)
          <span>المرتبة بحسب معدلك الحالي</span>
        @else
          <span>أضف معدلك من الملف الشخصي لتظهر المرتبة</span>
        @endif
      </div>
    </div>

    <div class="kpi-card">
      <div class="kpi-top">
        <span class="kpi-label">عبء الفصل الحالي</span>
        <div class="kpi-icon-wrap kpi-icon-cyan">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-value">{{ $currentLoadHours }}</span>
        <span class="kpi-unit">ساعة ({{ $currentLoadCount }} مساقات)</span>
      </div>
      <div class="kpi-subtext"><span>الحد الأقصى المسموح:</span> <strong>{{ $maxLoadHours }} ساعة معتمدة</strong></div>
    </div>

    <div class="kpi-card">
      <div class="kpi-top">
        <span class="kpi-label">موسم التخرج المتوقع</span>
        <div class="kpi-icon-wrap kpi-icon-purple">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
      </div>
      <div class="kpi-value-row"><span class="kpi-value">{{ $gradSeason }}</span></div>
      <div class="kpi-subtext"><span>متبقي:</span> <strong>{{ $remainingSemesters }} فصول نظامية</strong></div>
    </div>
  </section>

  <!-- 3. البحث والفلاتر -->
  <section class="plan-toolbar">
    <div class="search-box-wrap">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" id="courseSearchInput" class="course-search-input" placeholder="ابحث برمز المساق أو اسمه...">
    </div>

    <div class="filter-pills" id="filterPillsContainer">
      <button type="button" class="filter-pill-btn active" data-filter="all">جميع المواد ({{ $totalHours }} ساعة)</button>
      <button type="button" class="filter-pill-btn" data-filter="major-required">متطلبات إجبارية</button>
      <button type="button" class="filter-pill-btn" data-filter="major-elective">اختياري تخصص</button>
    </div>
  </section>

  <!-- 4. تبويبات السنوات (فلتر فقط، الخطة تنعرض كاملة) -->
  <section class="year-tabs-container" id="yearTabsContainer">
    <button type="button" class="year-tab-item active" data-year="all">
      <span>الخطة كاملة</span>
    </button>

    @for($y = 1; $y <= $maxYear; $y++)
      <button type="button" class="year-tab-item" data-year="{{ $y }}">
        <span>{{ $yearNames[$y] ?? "السنة $y" }}</span>
        @if($curYear && $y < $curYear)
          <span class="year-badge-status status-completed">مكتملة ✓</span>
        @elseif($curYear && $y == $curYear)
          <span class="year-badge-status status-current">قيد التنفيذ</span>
        @endif
      </button>
    @endfor
  </section>

  <!-- 5. الفصول والمساقات -->
  <section class="semester-section" id="semestersContainer">

    @if (empty($semesters))
      <div class="empty-state">
        <h3>لا توجد خطة دراسية حتى الآن</h3>
        <p>
          لم يتم تأكيد تسجيلك كطالب جامعي.
          عند تعيين تخصصك ستظهر هنا المساقات والساعات المعتمدة الخاصة بك.
        </p>
      </div>
    @else

      @foreach($semesters as $sem)
        <div class="semester-card"
             data-year="{{ $sem['year'] }}"
             data-semester="{{ $sem['sem'] }}">

          <div class="semester-header">
            <div class="semester-header-right">
              <div class="semester-accent-bar"
                   @if($sem['status'] === 'current') style="background: var(--cyan);" @endif>
              </div>

              <h2 class="semester-title">{{ $sem['title'] }}</h2>

              <span class="semester-meta-tag">{{ $sem['meta'] }}</span>
            </div>

            <div class="semester-header-left">
              @if($sem['status'] === 'done')
                <span class="badge-tag tag-green">مكتمل ✓</span>
              @elseif($sem['status'] === 'current')
                <span class="badge-tag tag-blue">قيد التنفيذ</span>
              @endif
            </div>
          </div>

          <div class="courses-list">
            @foreach($sem['courses'] as $c)
              @php
                $isEnrolled = in_array($c['code'], $enrolledCourseCodes, true);
              @endphp

              <div class="course-item {{ $c['completed'] ? 'is-completed' : '' }}"
                   data-category="{{ $c['category'] }}"
                   data-code="{{ $c['code'] }}"
                   data-name="{{ $c['name'] }}">

                <div class="course-item-main">
                  <div class="course-code-badge">{{ $c['code'] }}</div>

                  <div class="course-details-wrap">
                    <div class="course-title-row">
                      <span class="course-name">{{ $c['display'] }}</span>

                      <span class="badge-tag {{ $c['tag_class'] }}">{{ $c['tag_label'] }}</span>

                      @if($c['in_progress'])
                        <span class="badge-tag tag-mint">● قيد الدراسة</span>
                      @endif
                    </div>

                    <div class="course-sub-info">
                      <span class="course-meta-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <circle cx="12" cy="12" r="10"/>
                          <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        {{ $c['hours'] }} {{ $c['hours_label'] }}
                      </span>

                      @if(!empty($c['prereq']))
                        <span class="course-meta-item">المتطلب: {{ $c['prereq'] }}</span>
                      @endif
                    </div>
                  </div>
                </div>

                <div class="course-item-actions">
                  <div class="course-hours-badge">
                    <div class="course-hours-val">{{ $c['hours'] }} س</div>
                    <div class="course-hours-label">{{ $c['hours_label'] }}</div>
                  </div>

                  @if($c['completed'])
                    <span class="course-done-tag">مكتمل ✓</span>
                  @else
                    <button type="button"
                            class="btn-add-course {{ $isEnrolled ? 'added' : '' }}"
                            title="إضافة المادة للخطة"
                            data-code="{{ $c['code'] }}"
                            data-name="{{ $c['name'] }}">

                      @if($isEnrolled)
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" width="14" height="14">
                          <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <span>مضاف للخطة ✓</span>
                      @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
                          <line x1="12" y1="5" x2="12" y2="19"/>
                          <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <span>إضافة للمساقات</span>
                      @endif
                    </button>
                  @endif

                  <button type="button"
                          class="btn-course-action btn-course-info"
                          title="عرض تفاصيل المساق"
                          data-code="{{ $c['code'] }}"
                          data-name="{{ $c['display'] }}"
                          data-prereq="{{ $c['prereq'] ?? '' }}"
                          data-hours="{{ $c['hours'] }}"
                          data-type="{{ $c['tag_label'] }}"
                          data-desc="{{ $c['desc'] ?? '' }}">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                      <circle cx="12" cy="12" r="10"/>
                      <line x1="12" y1="16" x2="12" y2="12"/>
                      <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                  </button>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach

    @endif

  </section>

  <!-- 6. الشريط السفلي -->
  <section class="plan-bottom-bar">
    <div class="plan-bottom-info">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
      </svg>
      <div>
        <h4 class="plan-bottom-title">الجدول الدراسي والفصول المسجلة</h4>
        <p class="plan-bottom-desc">يمكنك استعراض المساقات التي سجلتها في خطتك.</p>
      </div>
    </div>
    <a href="{{ route('student.enrolled-courses') }}" class="btn-view-schedule">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
      <span>عرض المواد المسجلة بالفصول</span>
    </a>
  </section>

@endsection

@push('modals')
  <!-- نافذة تفاصيل المساق -->
  <div class="modal-backdrop" id="courseDetailsModal">
    <div class="course-modal-box">
      <div class="course-modal-header">
        <div class="modal-title-group">
          <div class="course-code-badge" id="modalCourseCode"></div>
          <h3 id="modalCourseTitle"></h3>
        </div>
        <button type="button" class="modal-close-btn" id="closeModalBtn">✕</button>
      </div>
      <div class="course-modal-body">
        <div class="modal-meta-grid">
          <div class="meta-grid-item"><span class="meta-grid-label">المتطلب السابق:</span> <span class="meta-grid-val" id="modalPrereq"></span></div>
          <div class="meta-grid-item"><span class="meta-grid-label">الساعات المعتمدة:</span> <span class="meta-grid-val" id="modalHours"></span></div>
          <div class="meta-grid-item"><span class="meta-grid-label">نوع المساق:</span> <span class="meta-grid-val" id="modalType"></span></div>
        </div>
        <div class="modal-desc-box">
          <h4>وصف المساق:</h4>
          <p id="modalDesc"></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div class="toast-notification" id="toastNotification">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    <span id="toastMessage"></span>
  </div>

  <!-- الدرج المتنقل -->
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay"></div>
  <div class="mobile-drawer-body" id="mobileDrawerBody">
    <div class="mobile-drawer-head">
      <h3 class="mobile-drawer-title">القائمة والخدمات الرئيسية</h3>
      <button type="button" class="mobile-drawer-close" id="btnCloseMobileDrawer">&times;</button>
    </div>
    <aside class="sidebar" id="drawerSidebar" style="height:auto !important; box-shadow:none !important; border:none !important; padding:0 !important; width:100% !important;"></aside>
  </div>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

  const mainSidebar = document.querySelector('.layout > aside.sidebar');
  const drawerSidebar = document.getElementById('drawerSidebar');
  if (mainSidebar && drawerSidebar) drawerSidebar.innerHTML = mainSidebar.innerHTML;

  let enrolled = @json($enrolledCourseCodes ?? []);

  function showToast(message) {
    const toast = document.getElementById('toastNotification');
    const toastMsg = document.getElementById('toastMessage');
    if (!toast || !toastMsg) return;
    toastMsg.textContent = message;
    toast.classList.add('active');
    setTimeout(() => toast.classList.remove('active'), 3000);
  }

  // 1. طباعة الخطة
  document.getElementById('btnDownloadPdf')?.addEventListener('click', () => window.print());

  // 2. البحث
  const searchInput = document.getElementById('courseSearchInput');
  const courseItems = document.querySelectorAll('.course-item');
  searchInput?.addEventListener('input', function () {
    const query = this.value.trim().toLowerCase();
    courseItems.forEach(item => {
      const name = (item.dataset.name || '').toLowerCase();
      const code = (item.dataset.code || '').toLowerCase();
      item.style.display = (name.includes(query) || code.includes(query)) ? 'flex' : 'none';
    });
  });

  // 3. الفلاتر
  const filterBtns = document.querySelectorAll('.filter-pill-btn');
  filterBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const category = this.dataset.filter;
      courseItems.forEach(item => {
        item.style.display = (category === 'all' || item.dataset.category === category) ? 'flex' : 'none';
      });
    });
  });

  // 4. تبويبات السنوات (فلتر فقط)
  const yearTabs = document.querySelectorAll('.year-tab-item');

  function applyYear(year) {
    yearTabs.forEach(t => t.classList.toggle('active', t.dataset.year === String(year)));
    document.querySelectorAll('.semester-card').forEach(card => {
      card.style.display = (year === 'all' || card.dataset.year === String(year)) ? 'block' : 'none';
    });
  }

  yearTabs.forEach(tab => tab.addEventListener('click', () => applyYear(tab.dataset.year)));

  // 5. نافذة تفاصيل المساق
  const modal = document.getElementById('courseDetailsModal');
  document.querySelectorAll('.btn-course-info').forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('modalCourseCode').textContent = this.dataset.code || '';
      document.getElementById('modalCourseTitle').textContent = this.dataset.name || '';
      document.getElementById('modalPrereq').textContent = this.dataset.prereq || 'غير محدد';
      document.getElementById('modalHours').textContent = (this.dataset.hours || '—') + ' ساعات معتمدة';
      document.getElementById('modalType').textContent = this.dataset.type || '—';
      document.getElementById('modalDesc').textContent = this.dataset.desc || 'لا يوجد وصف متاح لهذا المساق.';
      modal?.classList.add('active');
    });
  });
  document.getElementById('closeModalBtn')?.addEventListener('click', () => modal?.classList.remove('active'));
  window.addEventListener('click', e => { if (e.target === modal) modal.classList.remove('active'); });

  // 6. التسجيل في المساقات
  function updateAddButtonsState() {
    document.querySelectorAll('.btn-add-course').forEach(btn => {
      if (enrolled.includes(btn.dataset.code)) {
        btn.classList.add('added');
        btn.innerHTML = `
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg>
          <span>مضاف للخطة ✓</span>`;
      } else {
        btn.classList.remove('added');
        btn.innerHTML = `
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          <span>إضافة للمساقات</span>`;
      }
    });
  }

  updateAddButtonsState();

  document.querySelectorAll('.btn-add-course').forEach(btn => {
    btn.addEventListener('click', async function () {
      const code = this.dataset.code;
      const name = this.dataset.name || code;
      const wasEnrolled = enrolled.includes(code);
      const endpoint = wasEnrolled
        ? "{{ route('student.courses.unenroll') }}"
        : "{{ route('student.courses.enroll') }}";

      this.disabled = true;
      try {
        const response = await fetch(endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ course_code: code })
        });

        let data = {};
        try { data = await response.json(); } catch (e) {}

        if (response.ok && data.success) {
          if (wasEnrolled) {
            enrolled = enrolled.filter(item => item !== code);
            showToast(`تمت إزالة مساق (${name}) من خطتك الدراسية.`);
          } else {
            enrolled.push(code);
            showToast(`تمت إضافة مساق (${name}) بنجاح إلى خطتك!`);
          }
          updateAddButtonsState();
        } else {
          showToast(data.message || `تعذر الحفظ (رمز الخطأ ${response.status})`);
        }
      } catch (err) {
        console.error(err);
        showToast('تعذر الاتصال بالخادم');
      } finally {
        this.disabled = false;
      }
    });
  });

  // 7. الدرج المتنقل
  const drawerOverlay = document.getElementById('mobileDrawerOverlay');
  const drawerBody = document.getElementById('mobileDrawerBody');

  function openDrawer() {
    if (!drawerOverlay || !drawerBody) return;
    drawerOverlay.classList.add('active');
    drawerBody.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeDrawer() {
    if (!drawerOverlay || !drawerBody) return;
    drawerOverlay.classList.remove('active');
    drawerBody.classList.remove('active');
    document.body.style.overflow = '';
  }
  document.getElementById('btnOpenMobileDrawer')?.addEventListener('click', openDrawer);
  document.getElementById('btnCloseMobileDrawer')?.addEventListener('click', closeDrawer);
  drawerOverlay?.addEventListener('click', closeDrawer);
});
</script>
@endpush
