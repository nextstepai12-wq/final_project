<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<<<<<<< HEAD
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>الخطة الدراسية — NextStep AI</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-student.css') }}">
<link rel="stylesheet" href="{{ asset('css/study-plan.css') }}?v={{ time() }}">
<style>
  .btn-action {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    padding: 2px 6px;
    border-radius: 4px;
    transition: background 0.2s;
  }
  .btn-action:hover {
    background: rgba(0,0,0,0.05);
  }
  /* بادج اسم التخصص */
  .major-name-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, rgba(46,143,230,0.10), rgba(53,208,255,0.10));
    border: 1.5px solid rgba(46,143,230,0.25);
    color: var(--navy, #0E2A4A);
    padding: 8px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
  }
  .major-name-badge svg {
    color: var(--sky, #2E8FE6);
    flex-shrink: 0;
  }
  .major-name-badge strong {
    color: var(--sky, #2E8FE6);
    font-weight: 800;
  }
  /* تنسيقات السنوات والفصول */
  .year-item {
    margin-bottom: 12px;
    cursor: pointer;
  }
  .year-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border-radius: 8px;
    transition: background 0.2s;
  }
  .year-header:hover {
    background: var(--light, #F7FAFD);
  }
  .semesters-dropdown {
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding-right: 36px;
    margin-top: 6px;
  }
  .semester-btn {
    background: var(--light, #F7FAFD);
    border: 1px solid var(--border, #E4ECF4);
    color: var(--navy, #0E2A4A);
    padding: 6px 10px;
    border-radius: 6px;
    font-family: 'Cairo', sans-serif;
    font-size: 11.5px;
    font-weight: 600;
    text-align: right;
    cursor: pointer;
    transition: all 0.2s;
  }
  .semester-btn:hover, .semester-btn.active {
    background: var(--sky, #2E8FE6);
    color: #fff;
    border-color: var(--sky, #2E8FE6);
  }
  /* إصلاح تخطيط plan-layout ليبقى السايدبار جانب الجدول */
  .plan-layout {
    display: flex !important;
    flex-wrap: nowrap !important;
    gap: 20px;
    align-items: flex-start;
  }
  .plan-table-wrap {
    flex: 1 1 0;
    min-width: 0;
  }
  .semesters-grid {
    grid-template-columns: 1fr !important;
  }
  .progress-track {
    flex: 0 0 200px !important;
    order: 0 !important;
  }
</style>
</head>
<body>

@include('partials.navbar')
=======
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>الخطة الدراسية الذكية | NextStep AI - خطوتك الذكية لمستقبلك الجامعي</title>

  <!-- Google Fonts: Cairo للعناوين والنصوص العربية، Poppins للإنجليزية والأرقام -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- ملفات التنسيق الموحدة لهوية NextStep AI وصفحات الطالب -->
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/study-plan.css') }}">

  <style>
    body {
      background-color: #F7FAFC !important;
      background-image: none !important;
      color: #1F2937 !important;
      min-height: 100vh;
      font-family: 'Cairo', sans-serif !important;
    }
    .sidebar {
      height: 791px !important;
      border: 1px solid #E5E7EB !important;
      background: #FFFFFF !important;
      box-shadow: 0 4px 18px rgba(23, 56, 115, 0.05) !important;
      border-radius: 16px !important;
    }
  </style>
</head>
<body>

  <!-- ================= 1. الهيدر الموحد لمنظومة NextStep AI ================= -->
  <script src="{{ asset('js/header-dashboard.js') }}"></script>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0

@php
  $user = $user ?? Auth::user();
  $profile = $user?->profile ?? null;
  $major = $major ?? $profile?->currentMajor ?? null;
  $studyPlan = $studyPlan ?? null;
  $enrolledCourseCodes = $enrolledCourseCodes ?? [];

  $majorTitle = $major ? ($major->title ?? 'بكالوريوس علوم الحاسوب (CS)') : 'بكالوريوس علوم الحاسوب (CS)';
  $totalHours = ($studyPlan && isset($studyPlan->total_credit_hours)) ? $studyPlan->total_credit_hours : 132;
  $completedHours = 45;
  $remainingHours = max(0, $totalHours - $completedHours);
  $gpaTarget = '3.65';
  $currentGpa = $profile?->gpa ? number_format($profile->gpa / 25, 2) : '3.48';
  $gradSeason = $profile?->graduation_year ? $profile->graduation_year : 'ربيع 2027';
@endphp

  <!-- ================= 2. المخطط الشبكي الرئيسي (Layout Grid) ================= -->
  <div class="layout">

    <!-- ================= المحتوى الرئيسي للخطة الدراسية ================= -->
    <main class="main">

      <!-- شريط فتح القائمة الجانبية للشاشات الصغيرة (Mobile Drawer Trigger) -->
      <div class="mobile-sidebar-toggle-bar">
        <button type="button" class="btn-mobile-sidebar-trigger" id="btnOpenMobileDrawer">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
          <span>تصفح القائمة والخدمات الرئيسية</span>
        </button>
      </div>

      <!-- 1. البانر الترحيبي الذكي (Hero Banner) - الهوية الملكية الكحلية المعتمدة -->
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
          <button type="button" class="btn-secondary-action" id="btnAcademicCalendar" title="عرض التقويم الأكاديمي">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span>التقويم الأكاديمي</span>
          </button>
          @if(!empty($studyPlan) && !empty($studyPlan->source_pdf_path))
          <a href="{{ route('student.study-plan.download-pdf', $studyPlan->id) }}" class="btn-primary-action" title="تحميل الخطة بصيغة PDF">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="18" height="18">
              <path d="M12 3v12m0 0l-4-4m4 4l4-4"/>
              <path d="M4 17v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>
            </svg>
            <span>تحميل الخطة PDF</span>
          </a>
          @else
          <button type="button" class="btn-primary-action" id="btnDownloadPdf" title="تحميل الخطة بصيغة PDF">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="18" height="18">
              <path d="M12 3v12m0 0l-4-4m4 4l4-4"/>
              <path d="M4 17v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>
            </svg>
            <span>تحميل الخطة PDF</span>
          </button>
          @endif
        </div>
      </section>

      <!-- 2. بطاقات مؤشرات الأداء الأكاديمي (4 KPI Metric Cards) -->
      <section class="plan-kpis">
        <!-- البطاقة 1: الساعات المعتمدة -->
        <div class="kpi-card">
          <div class="kpi-top">
            <span class="kpi-label">الساعات المعتمدة</span>
            <div class="kpi-icon-wrap kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-value">{{ $completedHours }}</span>
            <span class="kpi-unit">/ {{ $totalHours }} ساعة إجمالية</span>
          </div>
          <div class="kpi-progress">
            <div class="kpi-progress-bar" style="width: {{ round(($completedHours / max(1, $totalHours)) * 100, 1) }}%;"></div>
          </div>
          <div class="kpi-subtext">
            <span>المتبقي:</span>
            <strong>{{ $remainingHours }} ساعة دراسية</strong>
          </div>
        </div>

        <!-- البطاقة 2: المعدل التراكمي المستهدف -->
        <div class="kpi-card">
          <div class="kpi-top">
            <span class="kpi-label">المعدل التراكمي المستهدف</span>
            <div class="kpi-icon-wrap kpi-icon-mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-value">{{ $gpaTarget }}</span>
            <span class="kpi-pill kpi-pill-mint">مرتبة امتياز</span>
          </div>
          <div class="kpi-subtext">
            <span>المعدل الحالي: {{ $currentGpa }}</span>
            <strong>(مطلوب: +0.17)</strong>
          </div>
        </div>

        <!-- البطاقة 3: عبء الفصل الحالي -->
        <div class="kpi-card">
          <div class="kpi-top">
            <span class="kpi-label">عبء الفصل الحالي</span>
            <div class="kpi-icon-wrap kpi-icon-cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-value">18</span>
            <span class="kpi-unit">ساعة (5 مساقات)</span>
          </div>
          <div class="kpi-subtext">
            <span>الحد الأقصى المسموح:</span>
            <strong>19 ساعة معتمدة</strong>
          </div>
        </div>

        <!-- البطاقة 4: موسم التخرج المتوقع -->
        <div class="kpi-card">
          <div class="kpi-top">
            <span class="kpi-label">موسم التخرج المتوقع</span>
            <div class="kpi-icon-wrap kpi-icon-purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
              </svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-value">{{ $gradSeason }}</span>
          </div>
          <div class="kpi-subtext">
            <span>متبقي:</span>
            <strong>5 فصول نظامية + صيفي</strong>
          </div>
        </div>
      </section>

      <!-- 3. شريط البحث والفلاتر (Toolbar & Search) -->
      <section class="plan-toolbar">
        <div class="search-box-wrap">
          <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input type="text" id="courseSearchInput" class="course-search-input" placeholder="ابحث برمز المساق أو اسمه (مثل: CS201 أو هياكل البيانات)...">
        </div>

        <div class="filter-pills" id="filterPillsContainer">
          <button type="button" class="filter-pill-btn active" data-filter="all">جميع المواد ({{ $totalHours }} ساعة)</button>
          <button type="button" class="filter-pill-btn" data-filter="major-required">متطلبات إجبارية</button>
          <button type="button" class="filter-pill-btn" data-filter="major-elective">اختياري تخصص</button>
          <button type="button" class="filter-pill-btn" data-filter="uni-required">متطلبات جامعة</button>
        </div>
      </section>

      <!-- 4. تبويبات السنوات الدراسية (Academic Year Tabs) -->
      <section class="year-tabs-container" id="yearTabsContainer">
        <button type="button" class="year-tab-item" data-year="1">
          <span>السنة الأولى</span>
          <span class="year-badge-status status-completed">مكتملة ✓</span>
        </button>
        <button type="button" class="year-tab-item active" data-year="2">
          <span>السنة الثانية (الحالية)</span>
          <span class="year-badge-status status-current">قيد التنفيذ</span>
        </button>
        <button type="button" class="year-tab-item" data-year="3">
          <span>السنة الثالثة</span>
        </button>
        <button type="button" class="year-tab-item" data-year="4">
          <span>السنة الرابعة (التخرج)</span>
        </button>
      </section>

      <!-- 5. فصول ومساقات الخطة الدراسية (Semesters & Courses) -->
      <section class="semester-section" id="semestersContainer">

      @if(!empty($studyPlan) && !empty($studyPlan->studyPlanCourses) && $studyPlan->studyPlanCourses->count() > 0)
        @php
          $yearNames = [1 => 'السنة الأولى', 2 => 'السنة الثانية', 3 => 'السنة الثالثة', 4 => 'السنة الرابعة', 5 => 'السنة الخامسة', 6 => 'السنة السادسة'];
          $semNames = [1 => 'الفصل الدراسي الأول', 2 => 'الفصل الدراسي الثاني', 3 => 'الفصل الصيفي'];
          $groupedByYear = $studyPlan->studyPlanCourses->groupBy('year_number');
        @endphp

        @foreach($groupedByYear as $yearNum => $coursesInYear)
          @php
            $yearName = $yearNames[$yearNum] ?? "السنة {$yearNum}";
            $groupedBySem = $coursesInYear->groupBy('semester_number');
          @endphp

          @foreach($groupedBySem as $semNum => $courses)
            @php
              $semName = $semNames[$semNum] ?? "الفصل {$semNum}";
              $isCurrent = ($yearNum == 2 && $semNum == 1);
              $totalSemHours = $courses->sum('effective_credit_hours');
            @endphp
            <div class="semester-card" data-year="{{ $yearNum }}">
              <div class="semester-header">
                <div class="semester-header-right">
                  <div class="semester-accent-bar"></div>
                  <h2 class="semester-title">{{ $yearName }} — {{ $semName }} {{ $isCurrent ? '(الحالي)' : '' }}</h2>
                  <span class="semester-meta-tag">مجموع الساعات: {{ $totalSemHours }} ساعة معتمدة ({{ $courses->count() }} مساقات)</span>
                </div>
                <div class="semester-header-left">
                  <span class="badge-tag tag-blue">{{ $isCurrent ? 'خريف 2025 / 2026' : 'معتمد' }}</span>
                </div>
              </div>

              <div class="courses-list">
                @foreach($courses as $courseItem)
                  @php
                    $cCode = $courseItem->course->code;
                    $cName = $courseItem->course->name_ar ?? $courseItem->course->title;
                    $cHours = $courseItem->effective_credit_hours;
                    $isElective = $courseItem->is_elective;
                    $isEnrolled = in_array($cCode, $enrolledCourseCodes);
                    $category = $isElective ? 'major-elective' : 'major-required';
                  @endphp
                  <div class="course-item" data-category="{{ $category }}" data-code="{{ $cCode }}" data-name="{{ $cName }}">
                    <div class="course-item-main">
                      <div class="course-code-badge">{{ $cCode }}</div>
                      <div class="course-details-wrap">
                        <div class="course-title-row">
                          <span class="course-name">{{ $cName }}</span>
                          <span class="badge-tag {{ $isElective ? 'tag-purple' : 'tag-blue' }}">
                            {{ $isElective ? 'اختياري تخصص' : 'إجباري تخصص' }}
                          </span>
                          @if($isCurrent)
                            <span class="badge-tag tag-mint">● قيد الدراسة</span>
                          @endif
                        </div>
                        <div class="course-sub-info">
                          <span class="course-meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            المتطلب: متطلب سابق عام
                          </span>
                          <span class="course-meta-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            القاعة: متاح في الجدول
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="course-item-actions">
                      <div class="course-hours-badge">
                        <div class="course-hours-val">{{ $cHours }} س</div>
                        <div class="course-hours-label">معتمدة</div>
                      </div>
                      <button type="button" class="btn-add-course {{ $isEnrolled ? 'added' : '' }}" data-code="{{ $cCode }}" data-name="{{ $cName }}">
                        @if($isEnrolled)
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg>
                          <span>مضاف للخطة ✓</span>
                        @else
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                          <span>إضافة للمساقات</span>
                        @endif
                      </button>
                      <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="{{ $cCode }}" data-name="{{ $cName }}" data-prereq="متطلب سابق عام" data-hours="{{ $cHours }}" data-desc="{{ $courseItem->course->description ?? 'مساق أكاديمي معتمد ضمن الخطة الدراسية للتخصص.' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                          <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        @endforeach
      @else
        <!-- الخطة النموذجية المتكاملة لعلوم الحاسوب والذكاء الاصطناعي -->
        <div class="semester-card" data-semester="current">
          <div class="semester-header">
            <div class="semester-header-right">
              <div class="semester-accent-bar"></div>
              <h2 class="semester-title">السنة الثانية — الفصل الدراسي الأول (الحالي)</h2>
              <span class="semester-meta-tag">مجموع الساعات: 16 ساعة معتمدة (5 مساقات)</span>
            </div>
            <div class="semester-header-left">
              <span class="badge-tag tag-blue">خريف 2025 / 2026</span>
            </div>
          </div>

          <div class="courses-list">
            <!-- مساق 1 -->
            <div class="course-item" data-category="major-required" data-code="CS201" data-name="هياكل البيانات والخوارزميات">
              <div class="course-item-main">
                <div class="course-code-badge">CS201</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">هياكل البيانات والخوارزميات (Data Structures)</span>
                    <span class="badge-tag tag-blue">إجباري تخصص</span>
                    <span class="badge-tag tag-mint">● قيد الدراسة</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب السابق: CS102 (برمجة كائنية التوجه) [A]
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      القاعة: C201 | ن، ث 10:00 - 11:30
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">3 س</div>
                  <div class="course-hours-label">معتمدة</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="CS201" data-name="هياكل البيانات والخوارزميات">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="CS201" data-name="هياكل البيانات والخوارزميات (Data Structures)" data-prereq="CS102" data-hours="3" data-desc="دراسة متعمقة للمصفوفات، القوائم المتصلة، الأشجار الثنائية، الرسوم البيانية، وخوارزميات الفرز والبحث وتحليل التعقيد الحسابي Big-O.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- مساق 2 -->
            <div class="course-item" data-category="major-required" data-code="CS220" data-name="نظم إدارة قواعد البيانات">
              <div class="course-item-main">
                <div class="course-code-badge">CS220</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">نظم إدارة قواعد البيانات (Database Systems)</span>
                    <span class="badge-tag tag-blue">إجباري تخصص</span>
                    <span class="badge-tag tag-mint">● قيد الدراسة</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب السابق: CS101 مقدمة في الحاسوب
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      القاعة: B104 | ح، ت 08:30 - 10:00
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">3 س</div>
                  <div class="course-hours-label">معتمدة</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="CS220" data-name="نظم إدارة قواعد البيانات">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="CS220" data-name="نظم إدارة قواعد البيانات (Database Systems)" data-prereq="CS101" data-hours="3" data-desc="تصميم قواعد البيانات العلائقية Relational Models، لغة الاستعلام الهيكلية SQL، التطبيع Normalization، وفهارس المعالجة السريعة.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- مساق 3 -->
            <div class="course-item" data-category="major-required" data-code="MATH201" data-name="الجبر الخطي والتفاضل المتقدم">
              <div class="course-item-main">
                <div class="course-code-badge">MATH201</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">الجبر الخطي والتفاضل المتقدم (Linear Algebra)</span>
                    <span class="badge-tag tag-blue">إجباري كلية</span>
                    <span class="badge-tag tag-mint">● قيد الدراسة</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب السابق: MATH101 تفاضل وتكامل 1
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      القاعة: S302 | ر، ث 12:00 - 01:30
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">3 س</div>
                  <div class="course-hours-label">معتمدة</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="MATH201" data-name="الجبر الخطي والتفاضل المتقدم">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="MATH201" data-name="الجبر الخطي والتفاضل المتقدم (Linear Algebra)" data-prereq="MATH101" data-hours="3" data-desc="المصفوفات، المحددات، الفضاءات المتجهية، القيم الذاتية والمتجهات الذاتية، وتطبيقاتها في خوارزميات الذكاء الاصطناعي ومعالجة البيانات.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- مساق 4 -->
            <div class="course-item" data-category="major-elective" data-code="SWE210" data-name="تطوير تطبيقات الويب الحديثة">
              <div class="course-item-main">
                <div class="course-code-badge">SWE210</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">تطوير تطبيقات الويب الحديثة (Web Development)</span>
                    <span class="badge-tag tag-blue">مسار الذكاء المقترح</span>
                    <span class="badge-tag tag-mint">● قيد الدراسة</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب السابق: CS102 برمجة كائنية التوجه
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      المختبر: L3 | ح، ث 02:00 - 04:00
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">4 س</div>
                  <div class="course-hours-label">مع معمل</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="SWE210" data-name="تطوير تطبيقات الويب الحديثة">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="SWE210" data-name="تطوير تطبيقات الويب الحديثة (Web Development)" data-prereq="CS102" data-hours="4" data-desc="تطوير تطبيقات الويب المتكاملة Full-Stack، إطارات العمل الحديثة، واجهات برمجة التطبيقات RESTful APIs وتكامل خدمات الذكاء الاصطناعي.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- مساق 5 -->
            <div class="course-item" data-category="uni-required" data-code="ENG201" data-name="مهارات الاتصال التقني بالإنجليزية">
              <div class="course-item-main">
                <div class="course-code-badge">ENG201</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">مهارات الاتصال التقني بالإنجليزية (Technical English)</span>
                    <span class="badge-tag tag-gray">متطلب جامعة</span>
                    <span class="badge-tag tag-mint">● قيد الدراسة</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب السابق: ENG101
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      عن بعد (Online Platform)
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">3 س</div>
                  <div class="course-hours-label">معتمدة</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="ENG201" data-name="مهارات الاتصال التقني بالإنجليزية">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="ENG201" data-name="مهارات الاتصال التقني بالإنجليزية (Technical English)" data-prereq="ENG101" data-hours="3" data-desc="صياغة التقارير الفنية والهندسية، العروض التقديمية الاحترافية لمشاريع البرمجيات ومصطلحات الحوسبة الدولية.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

          </div>
        </div>

        <!-- كتلة الفصل الدراسي الثاني (المقترح بالذكاء الاصطناعي) -->
        <div class="semester-card" data-semester="upcoming">
          <div class="semester-header">
            <div class="semester-header-right">
              <div class="semester-accent-bar" style="background: var(--cyan);"></div>
              <h2 class="semester-title">السنة الثانية — الفصل الدراسي الثاني (المقترح)</h2>
              <span class="plan-ai-badge" style="padding: 3px 10px; font-size: 11.5px;">مقترح بالذكاء الاصطناعي</span>
              <span class="semester-meta-tag">مجموع الساعات المقترحة: 17 ساعة معتمدة</span>
            </div>
            <div class="semester-header-left">
              <button type="button" class="btn-batch-register" id="btnBatchRegister">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="15" height="15">
                  <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>تثبيت جميع المقررات في الجدول</span>
              </button>
            </div>
          </div>

          <div class="courses-list">
            <!-- مساق مقترح 1 -->
            <div class="course-item" data-category="major-required" data-code="CS204" data-name="تصميم وتحليل الخوارزميات">
              <div class="course-item-main">
                <div class="course-code-badge">CS204</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">تصميم وتحليل الخوارزميات (Algorithms Design)</span>
                    <span class="badge-tag tag-blue">إجباري تخصص</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب السابق: CS201 (الفصل الحالي)
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      متاح في جدول الفترة الصباحية
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">3 س</div>
                  <div class="course-hours-label">معتمدة</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="CS204" data-name="تصميم وتحليل الخوارزميات">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="CS204" data-name="تصميم وتحليل الخوارزميات (Algorithms Design)" data-prereq="CS201" data-hours="3" data-desc="تحليل الخوارزميات التقاربي، استراتيجيات فرق تسد Divide and Conquer، البرمجة الديناميكية Dynamic Programming والخوارزميات الجشعة Greedy Algorithms.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- مساق مقترح 2 -->
            <div class="course-item" data-category="major-elective" data-code="AI201" data-name="مقدمة في الذكاء الاصطناعي وتعلم الآلة">
              <div class="course-item-main">
                <div class="course-code-badge">AI201</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">مقدمة في الذكاء الاصطناعي وتعلم الآلة (Intro to AI & ML)</span>
                    <span class="badge-tag tag-mint">تخصصي دقيق - موصى به</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب: MATH201 + CS201
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                      يتطابق بنسبة 95% مع ميولك الجامعي
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">3 س</div>
                  <div class="course-hours-label">معتمدة</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="AI201" data-name="مقدمة في الذكاء الاصطناعي وتعلم الآلة">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="AI201" data-name="مقدمة في الذكاء الاصطناعي وتعلم الآلة (Intro to AI & ML)" data-prereq="MATH201 + CS201" data-hours="3" data-desc="المفاهيم التأسيسية للذكاء الاصطناعي، خوارزميات البحث في فضاء الحالات، نماذج التعلم الإشرافي وغير الإشرافي ومقدمة للشبكات العصبية.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- مساق مقترح 3 -->
            <div class="course-item" data-category="major-required" data-code="CS250" data-name="أنظمة التشغيل">
              <div class="course-item-main">
                <div class="course-code-badge">CS250</div>
                <div class="course-details-wrap">
                  <div class="course-title-row">
                    <span class="course-name">أنظمة التشغيل (Operating Systems)</span>
                    <span class="badge-tag tag-blue">إجباري تخصص</span>
                  </div>
                  <div class="course-sub-info">
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                      المتطلب السابق: CS201 هياكل البيانات
                    </span>
                    <span class="course-meta-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      إدارة المعالجة والذاكرة الافتراضية
                    </span>
                  </div>
                </div>
              </div>
              <div class="course-item-actions">
                <div class="course-hours-badge">
                  <div class="course-hours-val">3 س</div>
                  <div class="course-hours-label">معتمدة</div>
                </div>
                <button type="button" class="btn-add-course" title="إضافة المادة للخطة" data-code="CS250" data-name="أنظمة التشغيل">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>إضافة للمساقات</span>
                </button>
                <button type="button" class="btn-course-action btn-course-info" title="عرض تفاصيل المساق" data-code="CS250" data-name="أنظمة التشغيل (Operating Systems)" data-prereq="CS201" data-hours="3" data-desc="بنية أنظمة التشغيل الحديثة، إدارة العمليات والخيوط المتزامنة Threads، إدارة الذاكرة الرئيسية والثانوية ونظام الملفات.">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                  </svg>
                </button>
              </div>
            </div>

          </div>
        </div>
      @endif

      </section>

      <!-- 6. بطاقة التخصص الدقيق المقترح بالذكاء الاصطناعي (AI Track) -->
      <section class="ai-track-card">
        <div class="ai-track-header">
          <div class="ai-track-title-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
            <h3 class="ai-track-title">مسار التخصص الدقيق المقترح لك: هندسة الذكاء الاصطناعي والبيانات</h3>
          </div>
          <span class="ai-track-badge">نسبة التوافق: 95%</span>
        </div>
        <p class="ai-track-desc">
          بناءً على تفوقك في مساقي البرمجة والرياضيات بنسبة 94%، واختيارك للتحليل المنطقي في اختبار الميول الجامعي RIASEC، يوصي المرشد الأكاديمي الذكي بالتركيز على هذا المسار.
        </p>
        <div class="ai-track-courses">
          <span style="font-size: 13px; font-weight: 700; color: var(--navy);">المساقات التخصصية اللاحقة:</span>
          <div class="ai-track-pill">
            <span style="color:var(--blue); font-weight:800;">AI301</span>
            تنقيب البيانات (Data Mining)
          </div>
          <div class="ai-track-pill">
            <span style="color:var(--blue); font-weight:800;">AI304</span>
            معالجة اللغات الطبيعية (NLP)
          </div>
          <div class="ai-track-pill">
            <span style="color:var(--blue); font-weight:800;">AI410</span>
            أمن بيانات الذكاء الاصطناعي
          </div>
        </div>
      </section>

      <!-- 7. الشريط السفلي للجدول الدراسي والمساقات المسجلة -->
      <section class="plan-bottom-bar">
        <div class="plan-bottom-info">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <div>
            <h4 class="plan-bottom-title">الجدول الدراسي والفصول المسجلة</h4>
            <p class="plan-bottom-desc">يمكنك استعراض تفاصيل توزيع القاعات والمواعيد الأسبوعية في جدولك الفصلي.</p>
          </div>
        </div>
        <a href="{{ route('student.enrolled-courses') }}" class="btn-view-schedule">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
            <polyline points="9 18 15 12 9 6"/>
          </svg>
          <span>عرض المواد المسجلة بالفصول</span>
        </a>
      </section>

    </main>

    <!-- ================= 3. القائمة الجانبية (Sidebar) المعتمدة لصفحات الطالب ================= -->
    <aside class="sidebar">
      <div class="group-label">القائمة الرئيسية</div>
      <nav>
        <a href="{{ route('student.dashboard') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
          لوحة الطالب
        </a>
        <a href="{{ url('/student/recommendations') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          التوصيات
        </a>
        <a href="{{ route('pages.quiz') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="0.6" fill="currentColor"/></svg>
          الاختيار الذكي
        </a>
        <a href="{{ route('universities.index') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l4 8H8l4-8z"/><rect x="4" y="14" width="16" height="7" rx="1.5"/></svg>
          الجامعات
        </a>
        <a href="{{ url('/chatbot') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-8.8 8.4 8.5 8.5 0 0 1-4-1L3 20l1.1-4A8.4 8.4 0 1 1 21 11.5z"/></svg>
          المساعد الذكي
        </a>
        <a href="{{ route('scholarships.index') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
          المنح
        </a>
        <a href="{{ route('student.study-plan-view') }}" class="nav-item active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          الخطة الدراسية
        </a>
      </nav>

      <div class="group-label">أدواتي</div>
      <nav>
        <a href="{{ route('pages.favorites') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17.3l-6.2 3.6 1.6-7L2 9.2l7.1-.6L12 2l2.9 6.6 7.1.6-5.4 4.7 1.6 7z"/></svg>
          المفضلة
        </a>
      </nav>

      <div class="group-label">حسابي</div>
      <nav>
        <a href="{{ route('student.profile') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.87 3.13-6 7-6s7 2.13 7 6"/></svg>
          ملفي الشخصي
        </a>
        <a href="{{ route('pages.settings') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          الإعدادات
        </a>
        <hr>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0;">
          @csrf
          <button type="submit" class="nav-item logout" style="width: 100%; background: none; border: none; cursor: pointer; text-align: right;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
            تسجيل الخروج
          </button>
        </form>
      </nav>
    </aside>

  </div> <!-- /.layout -->

  <!-- ================= 4. نافذة تفاصيل المساق (Course Details Modal) ================= -->
  <div class="modal-backdrop" id="courseDetailsModal">
    <div class="course-modal-box">
      <div class="course-modal-header">
        <div class="modal-title-group">
          <div class="course-code-badge" id="modalCourseCode">CS201</div>
          <h3 id="modalCourseTitle">هياكل البيانات والخوارزميات</h3>
        </div>
        <button type="button" class="modal-close-btn" id="closeModalBtn">✕</button>
      </div>
      <div class="course-modal-body">
        <div class="modal-meta-grid">
          <div class="meta-grid-item">
            <span class="meta-grid-label">المتطلب السابق:</span>
            <span class="meta-grid-val" id="modalPrereq">CS102 (برمجة كائنية)</span>
          </div>
          <div class="meta-grid-item">
            <span class="meta-grid-label">الساعات المعتمدة:</span>
            <span class="meta-grid-val" id="modalHours">3 ساعات معتمدة</span>
          </div>
          <div class="meta-grid-item">
            <span class="meta-grid-label">نوع المساق:</span>
            <span class="meta-grid-val">إجباري تخصص</span>
          </div>
          <div class="meta-grid-item">
            <span class="meta-grid-label">حالة التسجيل:</span>
            <span class="meta-grid-val" style="color: var(--mint);">متاح في الخطة</span>
          </div>
        </div>
        <div class="modal-desc-box">
          <h4>وصف المساق ومخرجات التعلم:</h4>
          <p id="modalDesc">
            دراسة متعمقة للمصفوفات، القوائم المتصلة، الأشجار الثنائية، الرسوم البيانية، وخوارزميات الفرز والبحث وتحليل التعقيد الحسابي Big-O.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= 5. إشعار التنبيه العائم (Toast Notification) ================= -->
  <div class="toast-notification" id="toastNotification">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
      <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
      <polyline points="22 4 12 14.01 9 11.01"/>
    </svg>
    <span id="toastMessage">تمت إضافة المساق بنجاح!</span>
  </div>

  <!-- ================= 6. الأزرار العائمة (FLOATING WIDGETS) ================= -->
  <div class="floating-widgets">
    <!-- أيقونة المرشد الذكي -->
    <a href="{{ url('/chatbot') }}" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
      <img src="{{ asset('assets/chatbot.jpeg') }}" alt="المرشد الذكي" class="ai-guide-avatar">
      <span class="tooltip">المرشد الذكي</span>
    </a>

    <!-- أيقونة واتساب -->
    <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب">
      <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
      </svg>
      <span class="tooltip">تواصل عبر واتساب</span>
    </a>
  </div>

  <!-- ================= 7. القائمة الجانبية للشاشات الصغيرة (Mobile Drawer) ================= -->
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay"></div>
  <div class="mobile-drawer-body" id="mobileDrawerBody">
    <div class="mobile-drawer-head">
      <h3 class="mobile-drawer-title">القائمة والخدمات الرئيسية</h3>
      <button type="button" class="mobile-drawer-close" id="btnCloseMobileDrawer">&times;</button>
    </div>
    <aside class="sidebar" style="height:auto !important; box-shadow:none !important; border:none !important; padding:0 !important; width:100% !important;">
      <div class="group-label">القائمة الرئيسية</div>
      <nav>
        <a href="{{ route('student.dashboard') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
          لوحة الطالب
        </a>
        <a href="{{ url('/student/recommendations') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          التوصيات
        </a>
        <a href="{{ route('pages.quiz') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="0.6" fill="currentColor"/></svg>
          الاختيار الذكي
        </a>
        <a href="{{ route('universities.index') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l4 8H8l4-8z"/><rect x="4" y="14" width="16" height="7" rx="1.5"/></svg>
          الجامعات
        </a>
        <a href="{{ url('/chatbot') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-8.8 8.4 8.5 8.5 0 0 1-4-1L3 20l1.1-4A8.4 8.4 0 1 1 21 11.5z"/></svg>
          المساعد الذكي
        </a>
        <a href="{{ route('scholarships.index') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
          المنح
        </a>
        <a href="{{ route('student.study-plan-view') }}" class="nav-item active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          الخطة الدراسية
        </a>
      </nav>

      <div class="group-label">أدواتي</div>
      <nav>
        <a href="{{ route('pages.favorites') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17.3l-6.2 3.6 1.6-7L2 9.2l7.1-.6L12 2l2.9 6.6 7.1.6-5.4 4.7 1.6 7z"/></svg>
          المفضلة
        </a>
      </nav>

      <div class="group-label">حسابي</div>
      <nav>
        <a href="{{ route('student.profile') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.87 3.13-6 7-6s7 2.13 7 6"/></svg>
          ملفي الشخصي
        </a>
        <a href="{{ route('pages.settings') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          الإعدادات
        </a>
        <hr>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0;">
          @csrf
          <button type="submit" class="nav-item logout" style="width: 100%; background: none; border: none; cursor: pointer; text-align: right;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
            تسجيل الخروج
          </button>
        </form>
      </nav>
    </aside>
  </div>

  <!-- ================= 8. الأكواد التفاعلية (Interactive JavaScript) ================= -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
      let enrolled = @json($enrolledCourseCodes ?? []);

      // دالة التنبيه Toast Helper
      function showToast(message) {
        const toast = document.getElementById('toastNotification');
        const toastMsg = document.getElementById('toastMessage');
        if (!toast || !toastMsg) return;
        toastMsg.textContent = message;
        toast.classList.add('active');
        setTimeout(() => {
          toast.classList.remove('active');
        }, 3000);
      }

      // 1. طباعة الخطة بصيغة PDF
      const btnDownloadPdf = document.getElementById('btnDownloadPdf');
      if (btnDownloadPdf) {
        btnDownloadPdf.addEventListener('click', () => window.print());
      }

      // 2. زر التقويم الأكاديمي
      const btnAcademicCalendar = document.getElementById('btnAcademicCalendar');
      if (btnAcademicCalendar) {
        btnAcademicCalendar.addEventListener('click', () => {
          showToast('التقويم الأكاديمي: فترة الامتحانات النصفية تبدأ في 15 نوفمبر.');
        });
      }

      // 3. البحث الديناميكي في المساقات
      const searchInput = document.getElementById('courseSearchInput');
      const courseItems = document.querySelectorAll('.course-item');

      if (searchInput) {
        searchInput.addEventListener('input', function () {
          const query = this.value.trim().toLowerCase();
          courseItems.forEach(item => {
            const name = (item.dataset.name || '').toLowerCase();
            const code = (item.dataset.code || '').toLowerCase();
            const textContent = item.innerText.toLowerCase();

            if (name.includes(query) || code.includes(query) || textContent.includes(query)) {
              item.style.display = 'flex';
            } else {
              item.style.display = 'none';
            }
          });
        });
      }

      // 4. فلترة المساقات بالأزرار
      const filterBtns = document.querySelectorAll('.filter-pill-btn');
      filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
          filterBtns.forEach(b => b.classList.remove('active'));
          this.classList.add('active');

          const category = this.dataset.filter;
          courseItems.forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
              item.style.display = 'flex';
            } else {
              item.style.display = 'none';
            }
          });
        });
      });

      // 5. تبويبات السنوات الدراسية
      const yearTabs = document.querySelectorAll('.year-tab-item');
      yearTabs.forEach(tab => {
        tab.addEventListener('click', function () {
          yearTabs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
          const year = this.dataset.year;
          document.querySelectorAll('.semester-card').forEach(card => {
            if (!year || card.dataset.year === year || !card.dataset.year) {
              card.style.display = 'block';
            } else {
              card.style.display = 'none';
            }
          });
        });
      });

      // 6. نافذة تفاصيل المساق (Course Details Modal)
      const modal = document.getElementById('courseDetailsModal');
      const closeModalBtn = document.getElementById('closeModalBtn');
      const modalCourseCode = document.getElementById('modalCourseCode');
      const modalCourseTitle = document.getElementById('modalCourseTitle');
      const modalPrereq = document.getElementById('modalPrereq');
      const modalHours = document.getElementById('modalHours');
      const modalDesc = document.getElementById('modalDesc');

      document.querySelectorAll('.btn-course-info').forEach(btn => {
        btn.addEventListener('click', function () {
          if (modalCourseCode) modalCourseCode.textContent = this.dataset.code || '';
          if (modalCourseTitle) modalCourseTitle.textContent = this.dataset.name || '';
          if (modalPrereq) modalPrereq.textContent = this.dataset.prereq || 'لا يوجد';
          if (modalHours) modalHours.textContent = (this.dataset.hours || '3') + ' ساعات معتمدة';
          if (modalDesc) modalDesc.textContent = this.dataset.desc || '';

          if (modal) modal.classList.add('active');
        });
      });

      if (closeModalBtn) {
        closeModalBtn.addEventListener('click', () => {
          if (modal) modal.classList.remove('active');
        });
      }

      window.addEventListener('click', (e) => {
        if (e.target === modal) {
          modal.classList.remove('active');
        }
      });

      // 7. إدارة المواد وحالة التسجيل التفاعلية (Course Enrollment & Batch Registration)
      const btnBatchRegister = document.getElementById('btnBatchRegister');
      const upcomingCourses = ['CS204', 'AI201', 'CS250'];

      function isAllUpcomingEnrolled() {
        return upcomingCourses.every(c => enrolled.includes(c));
      }

      function updateBatchBtn() {
        if (!btnBatchRegister) return;
        if (isAllUpcomingEnrolled()) {
          btnBatchRegister.classList.add('registered');
          btnBatchRegister.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><polyline points="20 6 9 17 4 12"/></svg>
            <span>تم تثبيت جميع المقررات ✓</span>
          `;
        } else {
          btnBatchRegister.classList.remove('registered');
          btnBatchRegister.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>تثبيت جميع المقررات في الجدول</span>
          `;
        }
      }

      function updateAddButtonsState() {
        document.querySelectorAll('.btn-add-course').forEach(btn => {
          const code = btn.dataset.code;
          if (enrolled.includes(code)) {
            btn.classList.add('added');
            btn.innerHTML = `
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" width="14" height="14">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
              <span>مضاف للخطة ✓</span>
            `;
          } else {
            btn.classList.remove('added');
            btn.innerHTML = `
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
              </svg>
              <span>إضافة للمساقات</span>
            `;
          }
        });
      }

      // تهيئة الحالات الأولية
      updateAddButtonsState();
      updateBatchBtn();

      // أحداث أزرار إضافة وحذف المساقات متصلة بـ Laravel API
      document.querySelectorAll('.btn-add-course').forEach(btn => {
        btn.addEventListener('click', async function () {
          const code = this.dataset.code;
          const name = this.dataset.name || code;
          const isCurrentlyEnrolled = enrolled.includes(code);
          const endpoint = isCurrentlyEnrolled ? "{{ route('student.courses.unenroll') }}" : "{{ route('student.courses.enroll') }}";

          try {
            const response = await fetch(endpoint, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
              },
              body: JSON.stringify({ course_code: code })
            });

            const data = await response.json();
            if (data.success) {
              if (isCurrentlyEnrolled) {
                enrolled = enrolled.filter(item => item !== code);
                showToast(`تمت إزالة مساق (${name}) من خطتك الدراسية.`);
              } else {
                enrolled.push(code);
                showToast(`تمت إضافة مساق (${name}) بنجاح إلى خطتك!`);
              }
              updateAddButtonsState();
              updateBatchBtn();
            } else {
              showToast(data.message || 'تعذر استكمال العملية');
            }
          } catch (err) {
            // Fallback محلي في حال عدم وجود الخادم
            if (isCurrentlyEnrolled) {
              enrolled = enrolled.filter(item => item !== code);
              showToast(`تمت إزالة مساق (${name}) من خطتك الدراسية.`);
            } else {
              enrolled.push(code);
              showToast(`تمت إضافة مساق (${name}) بنجاح إلى خطتك!`);
            }
            updateAddButtonsState();
            updateBatchBtn();
          }
        });
      });

      // حدث زر التثبيت الجماعي
      if (btnBatchRegister) {
        btnBatchRegister.addEventListener('click', function () {
          if (isAllUpcomingEnrolled()) {
            enrolled = enrolled.filter(c => !upcomingCourses.includes(c));
            updateAddButtonsState();
            updateBatchBtn();
            showToast('تم إلغاء تثبيت مقررات الفصل المقترح من الجدول.');
          } else {
            upcomingCourses.forEach(c => {
              if (!enrolled.includes(c)) enrolled.push(c);
            });
            updateAddButtonsState();
            updateBatchBtn();
            showToast('تم بنجاح تثبيت جميع مقررات الفصل المقترح في جدولك الدراسي!');
          }
        });
      }

      // 9. الدرج المتنقل للشاشات الصغيرة (Mobile Drawer)
      const btnOpenDrawer = document.getElementById('btnOpenMobileDrawer');
      const drawerOverlay = document.getElementById('mobileDrawerOverlay');
      const drawerBody = document.getElementById('mobileDrawerBody');
      const btnCloseDrawer = document.getElementById('btnCloseMobileDrawer');

      function openDrawer() {
        if (drawerOverlay && drawerBody) {
          drawerOverlay.classList.add('active');
          drawerBody.classList.add('active');
          document.body.style.overflow = 'hidden';
        }
      }

      function closeDrawer() {
        if (drawerOverlay && drawerBody) {
          drawerOverlay.classList.remove('active');
          drawerBody.classList.remove('active');
          document.body.style.overflow = '';
        }
      }

      if (btnOpenDrawer) btnOpenDrawer.addEventListener('click', openDrawer);
      if (btnCloseDrawer) btnCloseDrawer.addEventListener('click', closeDrawer);
      if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);
    });
  </script>
</body>
</html>