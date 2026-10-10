@php
    $faculties = $faculties ?? collect();
    $hasColleges = $isUniversity ?? ($hasColleges ?? false);
    $collegeName = fn ($deanship) => data_get($deanship, 'faculty.name');
    $showCollegeFilter = $hasColleges && $faculties->isNotEmpty();
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>استعراض العمادات والتخصصات — لوحة تحكم الإدارة | NextStep AI</title>

  <!-- CSRF Token لطلبات AJAX -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- ====== CSS المشترك ====== -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/programs.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/browsedeanships.css') }}">

  <style>
    /* =========================================================
       فلتر الكلية + البحث عن العمادة
       ========================================================= */
    .deanship-filters {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 240px;
      gap: 12px;
      align-items: center;
      margin-bottom: 20px;
    }

    .deanship-filters.no-colleges {
      grid-template-columns: 1fr;
    }

    .deanship-filter-select {
      position: relative;
    }

    .deanship-filter-select select {
      width: 100%;
      height: 48px;
      padding: 0 42px 0 42px;
      border: 1px solid #e4e7ef;
      border-radius: 12px;
      background: #fff;
      color: #252a3a;
      font-family: inherit;
      font-size: 14px;
      font-weight: 600;
      outline: none;
      cursor: pointer;
      appearance: none;
      -webkit-appearance: none;
      transition: .2s ease;
    }

    .deanship-filter-select select:focus {
      border-color: rgba(14,174,123,.55);
      box-shadow: 0 0 0 3px rgba(14,174,123,.08);
    }

    .deanship-filter-select .filter-icon {
      position: absolute;
      top: 50%;
      right: 14px;
      width: 18px;
      height: 18px;
      transform: translateY(-50%);
      color: #0EAE7B;
      pointer-events: none;
    }

    .deanship-filter-select .filter-chevron {
      position: absolute;
      top: 50%;
      left: 14px;
      width: 16px;
      height: 16px;
      transform: translateY(-50%);
      color: #8b92a5;
      pointer-events: none;
    }

    .deanship-filter-select .filter-label {
      position: absolute;
      top: -8px;
      right: 14px;
      padding: 0 6px;
      background: #fff;
      color: #7b8295;
      font-size: 11px;
      font-weight: 700;
      z-index: 1;
    }

    /* ====== رسالة توضيحية عند عدم وجود كليات ====== */
    .no-colleges-notice {
      display: none;
      background: #f7f9fb;
      border: 1px solid #e4e7ef;
      border-radius: 12px;
      padding: 12px 16px;
      margin-bottom: 16px;
      font-size: 13px;
      color: #6b6f80;
      text-align: right;
    }

    .no-colleges-notice.visible {
      display: block;
    }

    .no-colleges-notice strong {
      color: #0EAE7B;
    }

    .deanship-card,
    .major-card {
      cursor: pointer;
    }

    .deanship-card:focus-visible,
    .major-card:focus-visible {
      outline: 2px solid rgba(14,174,123,.55);
      outline-offset: 2px;
    }

    .semester-table tr[data-course-uid] {
      cursor: pointer;
    }

    .semester-table tr[data-course-uid]:focus-visible {
      outline: 2px solid rgba(14,174,123,.55);
      outline-offset: -2px;
    }

    /* ====== مودال المادة (عرض / تعديل) ====== */
    .course-modal-field select {
      width: 100%;
      height: 44px;
      padding: 0 14px;
      border: 1px solid #e4e7ef;
      border-radius: 10px;
      background: #fff;
      color: #252a3a;
      font-family: inherit;
      font-size: 13.5px;
      outline: none;
      box-sizing: border-box;
      transition: .2s ease;
    }

    .course-modal-field select:focus {
      border-color: rgba(14,174,123,.55);
      box-shadow: 0 0 0 3px rgba(14,174,123,.08);
    }

    .course-modal-field select:disabled {
      background: #f7f9fb;
      opacity: 1;
      cursor: not-allowed;
    }

    .course-modal-field .field-hint {
      display: block;
      margin-top: 6px;
      font-size: 11.5px;
      color: #9199ab;
    }

    .course-modal-error {
      display: none;
      background: rgba(220,53,69,.08);
      color: #dc3545;
      font-size: 12.5px;
      font-weight: 600;
      border-radius: 8px;
      padding: 9px 12px;
      margin-bottom: 14px;
      text-align: right;
    }

    .course-modal-error.is-visible {
      display: block;
    }

    /* =========================================================
       بلوكات معلومات التخصص
       ========================================================= */
    .plan-extra-block {
      margin: 20px 0;
      padding: 18px 20px;
      border: 1px solid #e4e7ef;
      border-radius: 14px;
      background: #fbfbfd;
    }

    .plan-extra-title {
      font-size: 14.5px;
      font-weight: 800;
      color: #252a3a;
      margin: 0 0 12px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .plan-extra-title svg {
      width: 18px;
      height: 18px;
      color: #0EAE7B;
    }

    .plan-extra-text {
      font-size: 13.5px;
      line-height: 1.9;
      color: #4b4f5e;
      white-space: pre-line;
    }

    .plan-detail-skill-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 12px;
    }

    .plan-detail-skill-card {
      background: #fff;
      border: 1px solid #e9ebf1;
      border-radius: 12px;
      padding: 14px 16px;
    }

    .plan-detail-skill-card strong {
      display: block;
      font-size: 13.5px;
      color: #252a3a;
      margin-bottom: 4px;
    }

    .plan-detail-skill-card span {
      font-size: 12.5px;
      color: #6b6f80;
      line-height: 1.7;
    }

    .plan-journey-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .plan-journey-item {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      background: #fff;
      border: 1px solid #e9ebf1;
      border-radius: 12px;
      padding: 12px 14px;
    }

    .plan-journey-num {
      flex-shrink: 0;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: rgba(14,174,123,.12);
      color: #0EAE7B;
      font-size: 12.5px;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .plan-journey-item strong {
      display: block;
      font-size: 13.5px;
      color: #252a3a;
      margin-bottom: 3px;
    }

    .plan-journey-item span {
      font-size: 12.5px;
      color: #6b6f80;
      line-height: 1.7;
    }

    .plan-extra-info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 12px;
    }

    .plan-extra-info-item {
      background: #fff;
      border: 1px solid #e9ebf1;
      border-radius: 12px;
      padding: 12px 14px;
      text-align: center;
    }

    .plan-extra-info-item strong {
      display: block;
      font-size: 17px;
      font-weight: 800;
      color: #0EAE7B;
      margin-bottom: 4px;
    }

    .plan-extra-info-item span {
      font-size: 12px;
      color: #6b6f80;
    }

    /* =========================================================
       عنوان الفصول + الفلتر المزدوج
       ========================================================= */
    .plan-semesters-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      margin: 22px 0 14px;
    }

    .plan-semesters-head[hidden] {
      display: none;
    }

    .plan-semesters-head h3 {
      font-size: 15px;
      font-weight: 800;
      color: #252a3a;
      margin: 0;
    }

    .plan-semesters-head .dual-filter {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .plan-semesters-head .dual-filter select {
      height: 40px;
      padding: 0 32px 0 14px;
      border: 1px solid #e4e7ef;
      border-radius: 10px;
      background: #fff;
      color: #252a3a;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      outline: none;
      cursor: pointer;
      appearance: none;
      -webkit-appearance: none;
      transition: .2s ease;
      min-width: 130px;
    }

    .plan-semesters-head .dual-filter select:focus {
      border-color: rgba(14,174,123,.55);
      box-shadow: 0 0 0 3px rgba(14,174,123,.08);
    }

    .plan-semesters-head .dual-filter .select-wrapper {
      position: relative;
      display: inline-block;
    }

    .plan-semesters-head .dual-filter .select-wrapper::after {
      content: "▾";
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 12px;
      color: #8b92a5;
      pointer-events: none;
    }

    .plan-semesters-head .dual-filter .select-wrapper label {
      position: absolute;
      top: -8px;
      right: 12px;
      background: #fff;
      padding: 0 6px;
      font-size: 10px;
      font-weight: 700;
      color: #7b8295;
      z-index: 1;
      border-radius: 4px;
    }

    .browse-plan-year-select {
      display: flex;
      flex-direction: column;
      gap: 5px;
      min-width: 190px;
    }

    .browse-plan-year-select[hidden] { display: none; }

    .browse-plan-year-select label {
      color: #7b8295;
      font-size: 11px;
      font-weight: 700;
    }

    .browse-plan-year-select select {
      min-height: 40px;
      padding: 0 12px;
      border: 1px solid #e4e7ef;
      border-radius: 10px;
      background: #fff;
      color: #252a3a;
      font: 600 13px 'Cairo', sans-serif;
    }

    @media (max-width: 700px) {
      .deanship-filters {
        grid-template-columns: 1fr;
      }
      .plan-semesters-head {
        flex-direction: column;
        align-items: stretch;
      }
      .plan-semesters-head .dual-filter {
        flex-direction: column;
        align-items: stretch;
        width: 100%;
      }
      .plan-semesters-head .dual-filter .select-wrapper {
        width: 100%;
      }
      .plan-semesters-head .dual-filter select {
        width: 100%;
        min-width: unset;
      }
    }




    /* =========================================================
   معلومات التخصص Modal
   ========================================================= */

.major-info-modal {
  width: min(850px, calc(100vw - 32px));
  max-height: min(88vh, 850px);
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 24px 70px rgba(20, 30, 50, .18);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  direction: rtl;
}

.major-info-modal-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 20px 22px;
  border-bottom: 1px solid #e9ebf1;
}

.major-info-kicker {
  display: block;
  font-size: 11px;
  font-weight: 700;
  color: #0EAE7B;
  margin-bottom: 4px;
}

.major-info-modal-head h3 {
  margin: 0;
  font-size: 19px;
  font-weight: 800;
  color: #252a3a;
}

.major-info-close {
  width: 36px;
  height: 36px;
  border: 0;
  border-radius: 10px;
  background: #f5f7fa;
  color: #6b6f80;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

.major-info-close:hover {
  background: #eef1f5;
  color: #252a3a;
}

.major-info-close svg {
  width: 18px;
  height: 18px;
}

.major-info-modal-body {
  padding: 20px 22px;
  overflow-y: auto;
}

.major-info-section {
  margin-bottom: 20px;
}

.major-info-section:last-child {
  margin-bottom: 0;
}

.major-info-section h4 {
  margin: 0 0 10px;
  font-size: 14px;
  font-weight: 800;
  color: #252a3a;
}

.major-info-section p {
  margin: 0;
  color: #555b6d;
  font-size: 13.5px;
  line-height: 1.9;
  white-space: pre-line;
}

.major-info-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
  gap: 10px;
}

.major-info-stat {
  padding: 13px;
  border: 1px solid #e9ebf1;
  border-radius: 12px;
  background: #fbfbfd;
  text-align: center;
}

.major-info-stat strong {
  display: block;
  font-size: 16px;
  font-weight: 800;
  color: #0EAE7B;
  margin-bottom: 4px;
}

.major-info-stat span {
  font-size: 11.5px;
  color: #7b8295;
}

.major-info-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.major-info-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 7px 11px;
  border-radius: 999px;
  background: rgba(14,174,123,.08);
  color: #087c59;
  font-size: 12px;
  font-weight: 700;
}

.major-info-chip svg {
  width: 14px;
  height: 14px;
}

.major-info-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 10px;
}

.major-info-card {
  padding: 13px 14px;
  border: 1px solid #e9ebf1;
  border-radius: 12px;
  background: #fff;
}

.major-info-card strong {
  display: block;
  font-size: 13px;
  color: #252a3a;
  margin-bottom: 4px;
}

.major-info-card span {
  display: block;
  font-size: 12px;
  line-height: 1.7;
  color: #6b6f80;
}

.major-info-journey {
  display: flex;
  flex-direction: column;
  gap: 9px;
}

.major-info-journey-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 11px 13px;
  border: 1px solid #e9ebf1;
  border-radius: 12px;
  background: #fbfbfd;
}

.major-info-journey-num {
  flex: 0 0 26px;
  width: 26px;
  height: 26px;
  border-radius: 50%;
  background: rgba(14,174,123,.12);
  color: #0EAE7B;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 800;
}

.major-info-journey-item strong {
  display: block;
  font-size: 13px;
  color: #252a3a;
  margin-bottom: 3px;
}

.major-info-journey-item span {
  display: block;
  font-size: 12px;
  line-height: 1.7;
  color: #6b6f80;
}

.major-info-modal-footer {
  padding: 14px 22px;
  border-top: 1px solid #e9ebf1;
  display: flex;
  justify-content: flex-start;
}

@media (max-width: 600px) {
  .major-info-modal {
    width: calc(100vw - 20px);
    max-height: 92vh;
    border-radius: 15px;
  }

  .major-info-modal-head,
  .major-info-modal-body {
    padding: 16px;
  }

  .major-info-stats {
    grid-template-columns: repeat(2, 1fr);
  }
}
  </style>
</head>
<body>

<!-- ======================= TOP BAR ======================= -->
<header class="admin-topbar" id="adminTopbar"></header>

<!-- ======================= LAYOUT ======================= -->
<div class="admin-layout">

  <!-- ====== SIDEBAR ====== -->
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <!-- ====== MAIN CONTENT ====== -->
  <main class="admin-main admin-main-content">

    <!-- ====== PAGE HEADER ====== -->
    <div class="admin-page-head">
      <div>
        <h1>استعراض العمادات والتخصصات</h1>
        <p>
          @if ($hasColleges === false)
            تصفّحي العمادات المستقلة، ادخلي على أي عمادة لعرض تخصصاتها، وبضغطة وحدة شوفي الخطة الدراسية الكاملة لأي تخصص.
          @else
            تصفّحي كل العمادات المسجّلة، ادخلي على أي عمادة لعرض تخصصاتها، وبضغطة وحدة شوفي الخطة الدراسية الكاملة لأي تخصص.
          @endif
        </p>
      </div>
    </div>

    <!-- ====== رسالة توضيحية (الجامعة بدون كليات) ====== -->
    @if ($hasColleges === false)
      <div class="no-colleges-notice visible">
        <strong>💡 ملاحظة:</strong>
        هذه الجامعة لا تستخدم مستوى الكليات، يتم عرض العمادات المستقلة فقط.
      </div>
    @endif

    <!-- ====== STEPPER ====== -->
    <div class="admin-steps" id="stepsRow">
      <button type="button" class="admin-step-card active" data-step="1" id="stepBtn1">
        <span class="step-label">العمادات<br><small>الخطوة الأولى</small></span>
        <span class="step-num">1</span>
      </button>
      <button type="button" class="admin-step-card" data-step="2" id="stepBtn2">
        <span class="step-label">التخصصات<br><small>الخطوة الثانية</small></span>
        <span class="step-num">2</span>
      </button>
      <button type="button" class="admin-step-card" data-step="3" id="stepBtn3">
        <span class="step-label">الخطة الدراسية<br><small>الخطوة الثالثة</small></span>
        <span class="step-num">3</span>
      </button>
    </div>

    <!-- ====== BREADCRUMB TRAIL ====== -->
    <div class="browse-trail" id="browseTrail"></div>

    <!-- =========================================================
         STEP 1 — DEANSHIPS (تُعرض من السيرفر مباشرة)
    ========================================================== -->
    <section class="browse-step active" id="stepDeanships">

      <div class="admin-panel">

        <div class="deanship-filters {{ $showCollegeFilter ? '' : 'no-colleges' }}" id="deanshipFilters">

          <!-- البحث عن العمادة -->
          <div class="browse-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="7"/>
              <path d="M21 21l-4.3-4.3"/>
            </svg>
            <input type="text" id="deanshipSearchInput" placeholder="ابحثي عن عمادة...">
          </div>

          <!-- فلتر الكلية (يظهر فقط إذا الجامعة فيها كليات) -->
          @if ($showCollegeFilter)
            <div class="deanship-filter-select" id="collegeFilterWrap">
              <span class="filter-label">الكلية</span>

              <svg class="filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 5h18"/>
                <path d="M6 12h12"/>
                <path d="M10 19h4"/>
              </svg>

              <select id="collegeFilter" aria-label="فلترة حسب الكلية">
                <option value="">كل الكليات</option>
                @foreach ($faculties as $faculty)
                  <option value="{{ $faculty['id'] }}">{{ $faculty['name'] }}</option>
                @endforeach
              </select>

              <svg class="filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9l6 6 6-6"/>
              </svg>
            </div>
          @endif

        </div>

        <div class="deanship-grid" id="deanshipGrid">
          @forelse ($deanships as $index => $deanship)
            <div class="deanship-card"
                 role="button"
                 tabindex="0"
                 data-id="{{ $deanship->id }}"
                 data-name="{{ $deanship->name }}"
                 data-dean="{{ $deanship->dean_name ?? '' }}"
                 data-college="{{ $deanship->faculty?->id ?? '' }}"
                 data-majors-count="{{ $deanship->majors_count ?? 0 }}">
              <div class="deanship-card-top">
                <div class="deanship-logo c{{ ($index % 5) + 1 }}">
                  {{ mb_substr(trim(str_replace('عمادة', '', $deanship->name)), 0, 2) }}
                </div>
                <div>
                  <h4>{{ $deanship->name }}</h4>
                  @if ($deanship->dean_name)
                    <div class="dean-name">{{ $deanship->dean_name }}</div>
                  @endif
                  @if ($collegeName($deanship))
                    <div style="font-size:11px;color:#9199ab;margin-top:4px;">{{ $collegeName($deanship) }}</div>
                  @endif
                </div>
              </div>
              <div class="deanship-card-footer">
                <span class="majors-count-badge">{{ $deanship->majors_count ?? 0 }} تخصص</span>
                <span class="deanship-card-arrow">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M15 18l-6-6 6-6"/></svg>
                </span>
              </div>
            </div>
          @empty
            <p style="grid-column:1/-1;color:#6b6f80;font-size:13.5px;">
              @if ($hasColleges === false)
                ما في عمادات مستقلة مسجّلة حالياً.
              @else
                ما في عمادات مسجّلة بعد. أضيفي عمادة جديدة من صفحة إدارة العمادات.
              @endif
            </p>
          @endforelse

          <p id="deanshipNoResults" hidden style="grid-column:1/-1;color:#6b6f80;font-size:13.5px;text-align:center;padding:24px 0;">
            ما في عمادات مطابقة للبحث أو الفلتر المحدد.
          </p>
        </div>

      </div>

    </section>

    <!-- =========================================================
         STEP 2 — MAJORS (تُحمّل عبر AJAX عند اختيار عمادة)
    ========================================================== -->
    <section class="browse-step" id="stepMajors">

      <div class="admin-panel">
        <h3 style="font-size:15px;font-weight:700;margin-bottom:16px;" id="majorsPanelTitle">تخصصات العمادة</h3>
        <div class="major-grid" id="majorGrid"><!-- يتم تعبئتها عبر AJAX --></div>
      </div>

    </section>

    <!-- =========================================================
         STEP 3 — STUDY PLAN
    ========================================================== -->
    <section class="browse-step" id="stepPlan">

      <div class="admin-panel">

        <div class="plan-head">
          <div>
            <h2 id="planMajorName">—</h2>
            <div class="plan-sub" id="planMajorSub">—</div>
          </div>

          <div class="browse-plan-year-select" id="browsePlanYearWrap" hidden>
            <label for="browsePlanYearSelect">السنة الأكاديمية للخطة</label>
            <select id="browsePlanYearSelect"></select>
          </div>

          <div class="plan-actions" id="planActions">
            <button type="button" class="plan-action-btn" id="editMajorBtn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4z"/>
              </svg>
              تعديل البيانات الأساسية
            </button>



                    <button type="button" class="plan-action-btn" id="majorInfoBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                         <circle cx="12" cy="12" r="10"/>
                             <path d="M12 16v-4"/>
                             <path d="M12 8h.01"/>
                            </svg>
                     معلومات التخصص
                        </button>









            <button type="button" class="plan-download-btn" id="planDownloadBtn">
              <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <path d="M7 10l5 5 5-5"/>
                <path d="M12 15V3"/>
              </svg>
              عرض الملف الأصلي المرفوع
            </button>
          </div>
        </div>

        <div class="plan-stats" id="planStats"></div>

        <!-- رسائل الحالة (تحميل / لا توجد خطة / خطأ) -->
        <div class="empty-plan-hint" id="planContentPlaceholder" hidden></div>

        <!-- نبذة عن التخصص / معلومات الخطة -->
        <div class="plan-goals" id="planGoals" hidden>
          <strong id="planOverviewTitle">نبذة عن التخصص</strong>
          <span id="planOverviewText"></span>
        </div>

        <!-- أهداف التخصص -->
        <div class="plan-extra-block" id="planGoalsBlock" hidden>
          <h3 class="plan-extra-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 1 0 .001 20.001A10 10 0 0 0 12 2z"/><path d="M12 8v4l3 3"/></svg>
            أهداف التخصص
          </h3>
          <div class="plan-extra-text" id="planGoalsText"></div>
        </div>

        <!-- مؤهلات الطالب -->
        <div class="plan-extra-block" id="planQualificationsBlock" hidden>
          <h3 class="plan-extra-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/><path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/></svg>
            مؤهلات يجب أن يمتلكها الطالب
          </h3>
          <div class="plan-extra-text" id="planQualificationsText"></div>
        </div>

        <!-- المهارات المستهدفة -->
        <div class="plan-skills-block" id="planSkillsBlock" hidden>
          <h3 class="plan-skills-title">المهارات المستهدفة</h3>
          <div class="plan-skills-chips" id="planSkillsChips"></div>
        </div>

        <!-- المسارات المهنية -->
        <div class="plan-skills-block" id="planCareerPathsBlock" hidden>
          <h3 class="plan-skills-title">المسارات المهنية (سوق العمل)</h3>
          <div class="plan-skills-chips" id="planCareerPathsChips"></div>
        </div>

        <!-- المهارات والتعليم الأساسي -->
        <div class="plan-extra-block" id="planSkillsDetailBlock" hidden>
          <h3 class="plan-extra-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg>
            المهارات والتعليم الأساسي
          </h3>
          <div class="plan-detail-skill-grid" id="planSkillsDetailGrid"></div>
        </div>

        <!-- مسارك بعد الالتحاق بالتخصص -->
        <div class="plan-extra-block" id="planJourneyBlock" hidden>
          <h3 class="plan-extra-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            مسارك بعد الالتحاق بالتخصص
          </h3>
          <div class="plan-journey-list" id="planJourneyList"></div>
        </div>

        <!-- فرص العمل بعد التخرج -->
        <div class="plan-extra-block" id="planCareerOppsBlock" hidden>
          <h3 class="plan-extra-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-3V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1z"/></svg>
            فرص العمل بعد التخرج
          </h3>
          <div class="plan-detail-skill-grid" id="planCareerOppsGrid"></div>
        </div>

        <!-- معلومات إضافية: المنحة ومعدل القبول -->
        <div class="plan-extra-block" id="planExtraInfoBlock" hidden>
          <h3 class="plan-extra-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
            معلومات إضافية
          </h3>
          <div class="plan-extra-info-grid" id="planExtraInfoGrid"></div>
        </div>

        <!-- عنوان الفصول + فلتر مزدوج -->
        <div class="plan-semesters-head" id="planSemestersHead" hidden>
          <h3>الفصول الدراسية</h3>
          <div class="dual-filter" id="dualFilter">
            <div class="select-wrapper">
              <label for="versionYearFilter">سنة إصدار الخطة</label>
              <select id="versionYearFilter" aria-label="فلترة حسب سنة إصدار الخطة"></select>
            </div>
            <div class="select-wrapper">
              <label for="academicYearFilter">السنة الدراسية</label>
              <select id="academicYearFilter" aria-label="فلترة حسب السنة الدراسية"></select>
            </div>
          </div>
        </div>

        <div id="planSemesters"></div>

      </div>

    </section>

  </main>
</div>

<!-- ======================= MODAL ======================= -->
<div class="app-modal-overlay" id="appModalOverlay">
  <div class="app-modal" role="alertdialog" aria-modal="true" aria-labelledby="appModalTitle" aria-describedby="appModalMsg">
    <div class="app-modal-icon" id="appModalIcon"></div>
    <h3 class="app-modal-title" id="appModalTitle"></h3>
    <p class="app-modal-msg" id="appModalMsg"></p>
    <div class="app-modal-actions" id="appModalActions"></div>
  </div>
</div>

<!-- ======================= COURSE MODAL ======================= -->
<div class="app-modal-overlay" id="courseModalOverlay">
  <div class="course-modal" role="dialog" aria-modal="true" aria-labelledby="courseModalTitle">
    <div class="course-modal-head">
      <h3 id="courseModalTitle">بيانات المادة</h3>
      <span class="course-modal-badge mode-view" id="courseModalBadge">عرض</span>
    </div>
    <div class="course-modal-error" id="courseModalError" role="alert"></div>
    <div class="course-modal-field">
      <label for="courseFieldCode">رمز المادة</label>
      <input type="text" id="courseFieldCode" disabled>
    </div>
    <div class="course-modal-field">
      <label for="courseFieldName">اسم المادة</label>
      <input type="text" id="courseFieldName" disabled>
    </div>
    <div class="course-modal-field">
      <label for="courseFieldHours">الساعات المعتمدة</label>
      <input type="text" id="courseFieldHours" disabled>
    </div>
    <div class="course-modal-field">
      <label for="courseFieldType">نوع المادة</label>
      <select id="courseFieldType" disabled>
        <option value="specialization">متطلب تخصص</option>
        <option value="college">متطلب كلية</option>
        <option value="university">متطلب جامعة</option>
      </select>
    </div>
    <div class="course-modal-field">
      <label for="courseFieldPrerequisites">المتطلبات السابقة</label>
      <input type="text" id="courseFieldPrerequisites" disabled>
    </div>
    <div class="course-modal-actions">
      <button type="button" class="course-modal-btn" id="saveCourseChangesBtn" hidden>حفظ التعديلات</button>
      <button type="button" class="course-modal-btn cm-secondary" id="cancelCourseEditBtn" hidden>إلغاء</button>
      <button type="button" class="course-modal-btn cm-secondary" id="closeCourseModalBtn">إغلاق</button>
    </div>
  </div>
</div>

<!-- ======================= SCRIPTS ======================= -->
<script>
window.NEXTSTEP_ROUTES = {
  browseMajors:      @json(route('university.browse.majors', ['deanship' => '__ID__'])),
  browseStudyPlan:   @json(route('university.browse.study-plans.show', ['studyPlan' => '__ID__'])),
  updatePlanCourse:  @json(route('university.browse.study-plans.courses.update', ['studyPlan' => '__PLAN_ID__', 'studyPlanCourse' => '__COURSE_ID__'])),
  deletePlanCourse:  @json(route('university.browse.study-plans.courses.destroy', ['studyPlan' => '__PLAN_ID__', 'studyPlanCourse' => '__COURSE_ID__'])),
  majorsPage:        @json(route('university.majors'))
};

document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  const ROUTES = window.NEXTSTEP_ROUTES;

  const YEAR_LABELS = [
    'الأولى',
    'الثانية',
    'الثالثة',
    'الرابعة',
    'الخامسة',
    'السادسة',
    'السابعة',
    'الثامنة'
  ];

  const CHECK_SVG =
    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">' +
    '<path d="M20 6L9 17l-5-5"/></svg>';

  const WARN_SVG =
    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
    '<path d="M12 9v4M12 17h.01"/>' +
    '<circle cx="12" cy="12" r="10"/></svg>';


  /* ============================================================
     أدوات مساعدة
  ============================================================ */

  function esc(value) {
    return String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function asArray(value) {
    if (Array.isArray(value)) {
      return value;
    }

    if (
      typeof value === 'string' &&
      value.trim().charAt(0) === '['
    ) {
      try {
        const parsed = JSON.parse(value);
        return Array.isArray(parsed) ? parsed : [];
      } catch (e) {
        return [];
      }
    }

    return [];
  }

  function routeUrl(template, id) {
    return template.replace(
      '__ID__',
      encodeURIComponent(id)
    );
  }

  function planCourseRouteUrl(template, planId, courseId) {
    return template
      .replace('__PLAN_ID__', encodeURIComponent(planId))
      .replace('__COURSE_ID__', encodeURIComponent(courseId));
  }

  async function fetchJson(url) {
    const response = await fetch(url, {
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    if (!response.ok) {
      throw new Error('HTTP ' + response.status);
    }

    return response.json();
  }

  async function sendJson(url, method, payload) {
    const response = await fetch(url, {
      method,
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: payload ? JSON.stringify(payload) : undefined
    });
    const result = await response.json();

    if (!response.ok) {
      throw new Error(result.message || 'تعذر تنفيذ العملية.');
    }

    return result;
  }

  function yearLabel(year) {
    return 'السنة ' + (
      YEAR_LABELS[Number(year) - 1] || year
    );
  }


  /* ============================================================
     MODAL العام
  ============================================================ */

  const modalOverlay = document.getElementById('appModalOverlay');
  const modalIcon    = document.getElementById('appModalIcon');
  const modalTitle   = document.getElementById('appModalTitle');
  const modalMsg     = document.getElementById('appModalMsg');
  const modalActions = document.getElementById('appModalActions');

  const MODAL_ICONS = {
    success:
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
      '<path d="M20 6L9 17l-5-5"/></svg>',

    error:
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
      '<path d="M18 6L6 18M6 6l12 12"/></svg>',

    info:
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
      '<circle cx="12" cy="12" r="10"/>' +
      '<path d="M12 16v-4M12 8h.01"/></svg>'
  };

  function closeModal() {
    if (modalOverlay) {
      modalOverlay.classList.remove('is-open');
    }
  }

  function openModal(options) {
    if (!modalOverlay) return;

    const type = options.type || 'info';

    modalIcon.className = 'app-modal-icon ' + type;

    modalIcon.innerHTML =
      MODAL_ICONS[type] || MODAL_ICONS.info;

    modalTitle.textContent = options.title || '';
    modalMsg.textContent = options.message || '';
    modalActions.innerHTML = '';

    const btn = document.createElement('button');

    btn.type = 'button';
    btn.className = 'app-modal-btn';
    btn.textContent = options.confirmText || 'تمام';

    btn.addEventListener('click', closeModal);

    modalActions.appendChild(btn);

    modalOverlay.classList.add('is-open');
  }

  if (modalOverlay) {
    modalOverlay.addEventListener('click', function (event) {
      if (event.target === modalOverlay) {
        closeModal();
      }
    });
  }


  /* ============================================================
     STATE
  ============================================================ */

  let currentDeanship = null;
  let currentMajor = null;
  let currentPlan = null;
  let activeCourseId = null;

  let selectedAcademicYear = 'all';
  let selectedVersionYear = 'all';

  let majorsRequestId = 0;
  let planRequestId = 0;


  /* ============================================================
     عناصر الصفحة
  ============================================================ */

  const deanshipGrid =
    document.getElementById('deanshipGrid');

  const deanshipSearchInput =
    document.getElementById('deanshipSearchInput');

  const collegeFilterEl =
    document.getElementById('collegeFilter');

  const deanshipNoResults =
    document.getElementById('deanshipNoResults');

  const majorGrid =
    document.getElementById('majorGrid');

  const planMajorNameEl =
    document.getElementById('planMajorName');

  const planMajorSubEl =
    document.getElementById('planMajorSub');

  const browsePlanYearWrap =
    document.getElementById('browsePlanYearWrap');

  const browsePlanYearSelect =
    document.getElementById('browsePlanYearSelect');

  const planStatsEl =
    document.getElementById('planStats');

  const planContentPlaceholderEl =
    document.getElementById('planContentPlaceholder');

  const planGoalsEl =
    document.getElementById('planGoals');

  const planOverviewTitleEl =
    document.getElementById('planOverviewTitle');

  const planOverviewTextEl =
    document.getElementById('planOverviewText');

  const planGoalsBlockEl =
    document.getElementById('planGoalsBlock');

  const planGoalsTextEl =
    document.getElementById('planGoalsText');

  const planQualificationsBlockEl =
    document.getElementById('planQualificationsBlock');

  const planQualificationsTextEl =
    document.getElementById('planQualificationsText');

  const planSkillsBlockEl =
    document.getElementById('planSkillsBlock');

  const planSkillsChipsEl =
    document.getElementById('planSkillsChips');

  const planCareerPathsBlockEl =
    document.getElementById('planCareerPathsBlock');

  const planCareerPathsChipsEl =
    document.getElementById('planCareerPathsChips');

  const planSkillsDetailBlockEl =
    document.getElementById('planSkillsDetailBlock');

  const planSkillsDetailGridEl =
    document.getElementById('planSkillsDetailGrid');

  const planJourneyBlockEl =
    document.getElementById('planJourneyBlock');

  const planJourneyListEl =
    document.getElementById('planJourneyList');

  const planCareerOppsBlockEl =
    document.getElementById('planCareerOppsBlock');

  const planCareerOppsGridEl =
    document.getElementById('planCareerOppsGrid');

  const planExtraInfoBlockEl =
    document.getElementById('planExtraInfoBlock');

  const planExtraInfoGridEl =
    document.getElementById('planExtraInfoGrid');

  const planSemestersHeadEl =
    document.getElementById('planSemestersHead');

  const versionYearFilterEl =
    document.getElementById('versionYearFilter');

  const academicYearFilterEl =
    document.getElementById('academicYearFilter');

  const planSemestersEl =
    document.getElementById('planSemesters');


  /* ============================================================
     COURSE MODAL
  ============================================================ */

  const courseModalOverlay =
    document.getElementById('courseModalOverlay');

  const courseFieldCode =
    document.getElementById('courseFieldCode');

  const courseFieldName =
    document.getElementById('courseFieldName');

  const courseFieldHours =
    document.getElementById('courseFieldHours');

  const courseFieldType =
    document.getElementById('courseFieldType');

  const courseFieldPrerequisites =
    document.getElementById('courseFieldPrerequisites');

  const courseModalBadge =
    document.getElementById('courseModalBadge');

  const courseModalError =
    document.getElementById('courseModalError');

  const saveCourseChangesBtn =
    document.getElementById('saveCourseChangesBtn');

  const cancelCourseEditBtn =
    document.getElementById('cancelCourseEditBtn');


  /* ============================================================
     MAJOR INFO MODAL
  ============================================================ */

  const majorInfoModalOverlay =
    document.getElementById('majorInfoModalOverlay');

  const majorInfoModalTitle =
    document.getElementById('majorInfoModalTitle');

  const majorInfoOverviewSection =
    document.getElementById('majorInfoOverviewSection');

  const majorInfoOverview =
    document.getElementById('majorInfoOverview');

  const majorInfoBasicSection =
    document.getElementById('majorInfoBasicSection');

  const majorInfoBasicGrid =
    document.getElementById('majorInfoBasicGrid');

  const majorInfoGoalsSection =
    document.getElementById('majorInfoGoalsSection');

  const majorInfoGoals =
    document.getElementById('majorInfoGoals');

  const majorInfoQualificationsSection =
    document.getElementById('majorInfoQualificationsSection');

  const majorInfoQualifications =
    document.getElementById('majorInfoQualifications');

  const majorInfoTargetSkillsSection =
    document.getElementById('majorInfoTargetSkillsSection');

  const majorInfoTargetSkills =
    document.getElementById('majorInfoTargetSkills');

  const majorInfoCareerPathsSection =
    document.getElementById('majorInfoCareerPathsSection');

  const majorInfoCareerPaths =
    document.getElementById('majorInfoCareerPaths');

  const majorInfoSkillsSection =
    document.getElementById('majorInfoSkillsSection');

  const majorInfoSkills =
    document.getElementById('majorInfoSkills');

  const majorInfoJourneySection =
    document.getElementById('majorInfoJourneySection');

  const majorInfoJourney =
    document.getElementById('majorInfoJourney');

  const majorInfoCareerOppsSection =
    document.getElementById('majorInfoCareerOppsSection');

  const majorInfoCareerOpps =
    document.getElementById('majorInfoCareerOpps');


  /* ============================================================
     TRAIL / BREADCRUMB
  ============================================================ */

  function arrowSvg() {
    return `
      <svg viewBox="0 0 24 24"
           fill="none"
           stroke="currentColor">
        <path d="M15 18l-6-6 6-6"/>
      </svg>
    `;
  }

  function renderTrail() {
    const trail =
      document.getElementById('browseTrail');

    if (!trail) return;

    trail.innerHTML = '';

    const rootBtn =
      document.createElement(
        currentDeanship ? 'button' : 'span'
      );

    rootBtn.textContent = 'العمادات';

    if (currentDeanship) {
      rootBtn.type = 'button';

      rootBtn.addEventListener(
        'click',
        () => goToStep(1)
      );
    } else {
      rootBtn.className = 'trail-current';
    }

    trail.appendChild(rootBtn);

    if (currentDeanship) {
      trail.insertAdjacentHTML(
        'beforeend',
        arrowSvg()
      );

      const deanBtn =
        document.createElement(
          currentMajor ? 'button' : 'span'
        );

      deanBtn.textContent =
        currentDeanship.name;

      if (currentMajor) {
        deanBtn.type = 'button';

        deanBtn.addEventListener(
          'click',
          () => goToStep(2)
        );
      } else {
        deanBtn.className = 'trail-current';
      }

      trail.appendChild(deanBtn);
    }

    if (currentMajor) {
      trail.insertAdjacentHTML(
        'beforeend',
        arrowSvg()
      );

      const majorSpan =
        document.createElement('span');

      majorSpan.className = 'trail-current';
      majorSpan.textContent =
        currentMajor.title;

      trail.appendChild(majorSpan);
    }
  }


  /* ============================================================
     STEP NAVIGATION
  ============================================================ */

  const stepSections = {
    1: document.getElementById('stepDeanships'),
    2: document.getElementById('stepMajors'),
    3: document.getElementById('stepPlan')
  };

  const stepButtons = {
    1: document.getElementById('stepBtn1'),
    2: document.getElementById('stepBtn2'),
    3: document.getElementById('stepBtn3')
  };

  function goToStep(step) {

    if (step >= 2 && !currentDeanship) {
      openModal({
        type: 'info',
        title: 'حددي العمادة أولاً',
        message:
          'لازم تختاري عمادة من الخطوة الأولى قبل ما تقدري تشوفي تخصصاتها.'
      });

      return;
    }

    if (step >= 3 && !currentMajor) {
      openModal({
        type: 'info',
        title: 'حددي التخصص أولاً',
        message:
          'لازم تختاري تخصص من الخطوة الثانية قبل ما تقدري تشوفي خطته الدراسية.'
      });

      return;
    }

    if (step < 3) {
      planRequestId++;
    }

    if (step < 2) {
      majorsRequestId++;
    }

    if (step === 1) {
      currentDeanship = null;
      currentMajor = null;
    }

    if (step === 2) {
      currentMajor = null;
    }

    Object.keys(stepSections).forEach(k => {

      if (stepSections[k]) {
        stepSections[k].classList.toggle(
          'active',
          Number(k) === step
        );
      }

      if (stepButtons[k]) {
        stepButtons[k].classList.toggle(
          'active',
          Number(k) === step
        );
      }

    });

    renderTrail();
  }

  if (stepButtons[1]) {
    stepButtons[1].addEventListener(
      'click',
      () => goToStep(1)
    );
  }

  if (stepButtons[2]) {
    stepButtons[2].addEventListener(
      'click',
      () => goToStep(2)
    );
  }

  if (stepButtons[3]) {
    stepButtons[3].addEventListener(
      'click',
      () => goToStep(3)
    );
  }


  /* ============================================================
     STEP 1 — DEANSHIPS
  ============================================================ */

  function cardToDeanship(card) {
    return {
      id: card.dataset.id,
      name: card.dataset.name,
      dean: card.dataset.dean,
      college: card.dataset.college,
      count:
        parseInt(card.dataset.majorsCount, 10) || 0
    };
  }

  if (deanshipGrid) {

    deanshipGrid
      .querySelectorAll('.deanship-card')
      .forEach(card => {

        card.addEventListener(
          'click',
          () => selectDeanship(
            cardToDeanship(card)
          )
        );

        card.addEventListener(
          'keydown',
          event => {

            if (
              event.key === 'Enter' ||
              event.key === ' '
            ) {
              event.preventDefault();

              selectDeanship(
                cardToDeanship(card)
              );
            }

          }
        );

      });

  }

  function applyDeanshipFilters() {

    if (!deanshipGrid || !deanshipSearchInput) {
      return;
    }

    const keyword =
      deanshipSearchInput.value
        .trim()
        .toLowerCase();

    const college =
      collegeFilterEl
        ? collegeFilterEl.value
        : '';

    const cards =
      deanshipGrid.querySelectorAll(
        '.deanship-card'
      );

    let visible = 0;

    cards.forEach(card => {

      const matchesSearch =
        !keyword ||
        card.dataset.name
          .toLowerCase()
          .includes(keyword) ||
        card.dataset.dean
          .toLowerCase()
          .includes(keyword) ||
        card.dataset.college
          .toLowerCase()
          .includes(keyword);

      const matchesCollege =
        !college ||
        card.dataset.college === college;

      const show =
        matchesSearch &&
        matchesCollege;

      card.style.display =
        show ? '' : 'none';

      if (show) {
        visible++;
      }

    });

    if (deanshipNoResults) {
      deanshipNoResults.hidden =
        !(cards.length > 0 && visible === 0);
    }
  }

  if (deanshipSearchInput) {
    deanshipSearchInput.addEventListener(
      'input',
      applyDeanshipFilters
    );
  }

  if (collegeFilterEl) {
    collegeFilterEl.addEventListener(
      'change',
      applyDeanshipFilters
    );
  }


  async function selectDeanship(deanship) {

    const reqId =
      ++majorsRequestId;

    currentDeanship = deanship;
    currentMajor = null;

    const titleEl =
      document.getElementById(
        'majorsPanelTitle'
      );

    if (titleEl) {
      titleEl.textContent =
        'تخصصات ' + deanship.name;
    }

    if (majorGrid) {
      majorGrid.innerHTML =
        '<p style="color:#6b6f80;font-size:13.5px;text-align:center;padding:24px 0;">' +
        'جاري تحميل التخصصات...' +
        '</p>';
    }

    goToStep(2);

    try {

      const data =
        await fetchJson(
          routeUrl(
            ROUTES.browseMajors,
            deanship.id
          )
        );

      if (reqId !== majorsRequestId) {
        return null;
      }

      const majors =
        Array.isArray(data.majors)
          ? data.majors
          : [];

      renderMajors(majors);

      return majors;

    } catch (err) {

      if (reqId !== majorsRequestId) {
        return null;
      }

      console.error(
        'Browse majors error:',
        err
      );

      if (majorGrid) {
        majorGrid.innerHTML =
          '<p style="color:#e74c3c;font-size:13.5px;">' +
          'حصل خطأ أثناء تحميل التخصصات. حاولي مرة ثانية.' +
          '</p>';
      }

      return null;
    }
  }


  /* ============================================================
     STEP 2 — MAJORS
  ============================================================ */

  function renderMajors(majors) {

    if (!majorGrid) return;

    majorGrid.innerHTML = '';

    if (!majors.length) {

      majorGrid.innerHTML =
        '<p style="color:#6b6f80;font-size:13.5px;">' +
        'ما في تخصصات مضافة تحت هاي العمادة بعد.' +
        '</p>';

      return;
    }

    majors.forEach(m => {

      const meta = [];

      if (m.degree) {
        meta.push(esc(m.degree));
      }

      if (Number(m.duration_years) > 0) {
        meta.push(
          esc(m.duration_years) +
          ' سنوات'
        );
      }

      meta.push(
        esc(m.total_credit_hours || '—') +
        ' ساعة معتمدة'
      );

      const card =
        document.createElement('div');

      card.className = 'major-card';
      card.tabIndex = 0;
      card.setAttribute(
        'role',
        'button'
      );

      card.innerHTML = `
        <div class="major-card-icon">
          <svg viewBox="0 0 24 24"
               fill="none"
               stroke="currentColor">
            <path d="M22 10v6"/>
            <path d="M2 10l10-5 10 5-10 5-10-5z"/>
            <path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/>
          </svg>
        </div>

        <h5>${esc(m.title)}</h5>

        <div class="major-meta">
          ${
            meta
              .map(part => '<span>' + part + '</span>')
              .join('<span class="dot">•</span>')
          }
        </div>
      `;

      card.addEventListener(
        'click',
        () => selectMajor(m)
      );

      card.addEventListener(
        'keydown',
        event => {

          if (
            event.key === 'Enter' ||
            event.key === ' '
          ) {
            event.preventDefault();
            selectMajor(m);
          }

        }
      );

      majorGrid.appendChild(card);

    });
  }


  function selectMajor(m) {

    const reqId =
      ++planRequestId;

    const studyPlans = Array.isArray(m.study_plans)
      ? m.study_plans.slice().sort((a, b) => Number(b.academic_year) - Number(a.academic_year))
      : [];
    const defaultStudyPlan = studyPlans[0] || null;

    currentMajor = {
      id: m.id,
      title: m.title,
      degree: m.degree || '',
      durationYears:
        Number(m.duration_years) || 0,

      studyPlans,

      studyPlanId:
        defaultStudyPlan?.id || null,

      studyPlanAcademicYear:
        defaultStudyPlan?.academic_year || null,

      studyPlanFile:
        m.study_plan_file_url || '',

      totalCreditHours:
        m.total_credit_hours,

      details: m
    };

    browsePlanYearSelect.innerHTML = '';
    studyPlans.forEach(plan => {
      const option = document.createElement('option');
      option.value = String(plan.id);
      option.textContent = `السنة الأكاديمية ${plan.academic_year}`;
      browsePlanYearSelect.appendChild(option);
    });
    browsePlanYearWrap.hidden = studyPlans.length < 2;
    browsePlanYearSelect.value = defaultStudyPlan ? String(defaultStudyPlan.id) : '';

    goToStep(3);

    resetPlanView();

    renderMajorHeader();

    /*
     * مهم:
     * معلومات التخصص لم تعد تظهر كبلوكات
     * داخل الصفحة الرئيسية للخطة.
     * صارت تظهر داخل Modal عند الضغط على
     * "معلومات التخصص".
     */

    loadStudyPlan(
      currentMajor,
      reqId
    );
  }

  browsePlanYearSelect.addEventListener('change', function () {
    const selectedPlan = currentMajor?.studyPlans?.find(
      plan => String(plan.id) === this.value
    );
    if (!selectedPlan) return;

    currentMajor.studyPlanId = selectedPlan.id;
    currentMajor.studyPlanAcademicYear = selectedPlan.academic_year;

    const reqId = ++planRequestId;
    resetPlanView();
    loadStudyPlan(currentMajor, reqId);
  });


  /* ============================================================
     STEP 3 — رأس التخصص
  ============================================================ */

  function renderMajorHeader(hoursOverride) {

    if (!currentMajor) return;

    const hours =
      hoursOverride ||
      currentMajor.totalCreditHours;

    const parts = [
      currentDeanship
        ? currentDeanship.name
        : ''
    ];

    if (currentMajor.degree) {
      parts.push(
        currentMajor.degree
      );
    }

    if (currentMajor.durationYears > 0) {
      parts.push(
        'مدة الدراسة ' +
        currentMajor.durationYears +
        ' سنوات'
      );
    }

    parts.push(
      (hours || '—') +
      ' ساعة معتمدة'
    );

    planMajorNameEl.textContent =
      currentMajor.title || '—';

    planMajorSubEl.textContent =
      parts
        .filter(Boolean)
        .join(' • ');
  }


  function hideExtraBlocks() {

    [
      planGoalsEl,
      planGoalsBlockEl,
      planQualificationsBlockEl,
      planSkillsBlockEl,
      planCareerPathsBlockEl,
      planSkillsDetailBlockEl,
      planJourneyBlockEl,
      planCareerOppsBlockEl,
      planExtraInfoBlockEl,
      planContentPlaceholderEl
    ].forEach(el => {

      if (el) {
        el.hidden = true;
      }

    });
  }


  function resetPlanView() {

    currentPlan = null;

    selectedAcademicYear = 'all';
    selectedVersionYear = 'all';

    if (planStatsEl) {
      planStatsEl.innerHTML = '';
    }

    if (planSemestersEl) {
      planSemestersEl.innerHTML = '';
    }

    if (planSemestersHeadEl) {
      planSemestersHeadEl.hidden = true;
    }

    hideExtraBlocks();
  }


  function showPlanPlaceholder(
    message,
    withIcon = true
  ) {

    if (!planContentPlaceholderEl) {
      return;
    }

    planContentPlaceholderEl.innerHTML =
      (withIcon === false ? '' : WARN_SVG) +
      esc(message);

    planContentPlaceholderEl.hidden = false;
  }


  function setTextBlock(
    blockEl,
    textEl,
    value
  ) {

    if (!blockEl || !textEl) {
      return;
    }

    const text =
      value == null
        ? ''
        : String(value).trim();

    blockEl.hidden = !text;
    textEl.textContent = text;
  }


  function renderChips(
    blockEl,
    chipsEl,
    items
  ) {

    if (!blockEl || !chipsEl) {
      return;
    }

    const list =
      asArray(items)
        .map(item => {

          if (typeof item === 'string') {
            return item;
          }

          return (
            item &&
            (item.title || item.name)
          ) || '';

        })
        .filter(Boolean);

    blockEl.hidden =
      !list.length;

    chipsEl.innerHTML =
      list.map(text => `
        <span class="plan-skill-chip">
          ${CHECK_SVG}
          ${esc(text)}
        </span>
      `).join('');
  }


  function renderCards(
    blockEl,
    gridEl,
    items
  ) {

    if (!blockEl || !gridEl) {
      return;
    }

    const list =
      asArray(items)
        .filter(item =>
          item &&
          String(item.title || '').trim()
        );

    blockEl.hidden =
      !list.length;

    gridEl.innerHTML =
      list.map(item => `
        <div class="plan-detail-skill-card">
          <strong>${esc(item.title)}</strong>

          ${
            item.description
              ? '<span>' +
                esc(item.description) +
                '</span>'
              : ''
          }
        </div>
      `).join('');
  }


  function renderJourney(items) {

    if (!planJourneyBlockEl ||
        !planJourneyListEl) {
      return;
    }

    const list =
      asArray(items)
        .filter(item =>
          item &&
          (item.title || item.key)
        );

    planJourneyBlockEl.hidden =
      !list.length;

    planJourneyListEl.innerHTML =
      list.map((item, index) => `
        <div class="plan-journey-item">

          <span class="plan-journey-num">
            ${index + 1}
          </span>

          <div>
            <strong>
              ${esc(item.title || '')}
            </strong>

            ${
              item.description
                ? '<span>' +
                  esc(item.description) +
                  '</span>'
                : ''
            }
          </div>

        </div>
      `).join('');
  }


  function hasValue(v) {
    return (
      v !== undefined &&
      v !== null &&
      String(v) !== ''
    );
  }


  function renderExtraInfo(d) {

    if (!planExtraInfoBlockEl ||
        !planExtraInfoGridEl) {
      return;
    }

    const items = [];

    if (
      hasValue(d.scholarship_percentage) &&
      Number(d.scholarship_percentage) > 0
    ) {

      items.push(`
        <div class="plan-extra-info-item">
          <strong>
            ${esc(d.scholarship_percentage)}%
          </strong>

          <span>
            نسبة المنحة
          </span>
        </div>
      `);
    }

    if (hasValue(d.admission_rate)) {

      items.push(`
        <div class="plan-extra-info-item">
          <strong>
            ${esc(d.admission_rate)}%
          </strong>

          <span>
            معدل القبول
          </span>
        </div>
      `);
    }

    if (d.scholarship_note) {

      items.push(`
        <div
          class="plan-extra-info-item"
          style="text-align:right;"
        >
          <span
            style="
              display:block;
              font-size:12px;
              color:#6b6f80;
              line-height:1.7;
            "
          >
            ${esc(d.scholarship_note)}
          </span>
        </div>
      `);
    }

    planExtraInfoBlockEl.hidden =
      !items.length;

    planExtraInfoGridEl.innerHTML =
      items.join('');
  }


  /* ============================================================
     STEP 3 — تحميل الخطة الدراسية
  ============================================================ */

  async function loadStudyPlan(
    major,
    reqId
  ) {

    if (!major.studyPlanId) {

      showPlanPlaceholder(
        'ما تم رفع خطة دراسية لهذا التخصص بعد.'
      );

      return;
    }

    showPlanPlaceholder(
      'جاري تحميل الخطة الدراسية...',
      false
    );

    try {

      const result =
        await fetchJson(
          routeUrl(
            ROUTES.browseStudyPlan,
            major.studyPlanId
          )
        );

      if (reqId !== planRequestId) {
        return;
      }

      if (
        !result.success ||
        !result.study_plan
      ) {
        throw new Error(
          'بيانات الخطة غير صحيحة'
        );
      }

      currentPlan =
        normalizeStudyPlan(
          result.study_plan
        );

      planContentPlaceholderEl.hidden =
        true;

      renderPlan();

    } catch (error) {

      if (reqId !== planRequestId) {
        return;
      }

      console.error(
        'Study plan loading error:',
        error
      );

      showPlanPlaceholder(
        'حصل خطأ أثناء تحميل الخطة الدراسية. حاولي مرة ثانية.'
      );
    }
  }


  function normalizeStudyPlan(studyPlan) {

    const semesters = [];

    const years =
      Array.isArray(studyPlan.years)
        ? studyPlan.years
        : [];

    years.forEach(year => {

      const yearNumber =
        Number(year.year_number || 0);

      const yearSemesters =
        Array.isArray(year.semesters)
          ? year.semesters
          : [];

      yearSemesters.forEach(semester => {

        const semesterNumber =
          Number(
            semester.semester_number || 0
          );

        const courses =
          Array.isArray(semester.courses)
            ? semester.courses
            : [];

        semesters.push({
          year: yearNumber,
          semester: semesterNumber,

          courses:
            courses.map(course => {

              const ch =
                (
                  course.credit_hours &&
                  typeof course.credit_hours === 'object'
                )
                  ? course.credit_hours
                  : {
                      total:
                        course.credit_hours
                    };

              return {
                id:
                  Number(course.study_plan_course_id),

                uid:
                  String(course.study_plan_course_id),

                code:
                  course.course_code || '',

                name:
                  course.course_name_ar ||
                  course.course_name_en ||
                  'بدون اسم',

                hours:
                  Number(ch.total || 0),

                theoryHours:
                  Number(ch.theory || 0),

                practicalHours:
                  Number(ch.practical || 0),

                type:
                  course.course_type || '',

                prerequisites:
                  Array.isArray(
                    course.prerequisites
                  )
                    ? course.prerequisites
                    : []
              };
            })
        });

      });

    });

    semesters.sort(
      (a, b) =>
        (a.year - b.year) ||
        (a.semester - b.semester)
    );

    return {
      id: studyPlan.id,

      academicYear:
        studyPlan.academic_year,

      inputMethod:
        studyPlan.input_method,

      status:
        studyPlan.status,

      totalCreditHours:
        Number(
          studyPlan.total_credit_hours || 0
        ),

      semesters
    };
  }


  /* ============================================================
     COURSE MODAL
  ============================================================ */

  function prerequisiteText(
    prerequisites
  ) {

    if (!Array.isArray(prerequisites)) {
      return prerequisites
        ? String(prerequisites)
        : 'لا يوجد';
    }

    return prerequisites
      .map(item => {

        if (
          item &&
          typeof item === 'object'
        ) {
          return (
            item.code ||
            item.prerequisite_code ||
            item.name ||
            ''
          );
        }

        return String(item || '');
      })
      .filter(Boolean)
      .join('، ') || 'لا يوجد';
  }


  function courseTypeLabel(type) {

    const labels = {
      university_required: 'متطلب جامعة',
      college_required: 'متطلب كلية',
      specialization: 'متطلب تخصص',
      elective: 'اختياري',
      general: 'عام'
    };

    return (
      labels[type] ||
      type ||
      'غير محدد'
    );
  }


  function findCourseByUid(uid) {

    if (!currentPlan) {
      return null;
    }

    for (
      const semester of currentPlan.semesters
    ) {

      const course =
        (semester.courses || [])
          .find(item =>
            String(item.uid) ===
            String(uid)
          );

      if (course) {
        return course;
      }
    }

    return null;
  }


  const closeCourseModalBtn =
    document.getElementById('closeCourseModalBtn');

  function setCourseModalMode(editing) {
    [
      courseFieldCode,
      courseFieldName,
      courseFieldHours,
      courseFieldType,
      courseFieldPrerequisites
    ].forEach(field => {
      field.disabled = !editing;
    });

    courseModalBadge.textContent = editing ? 'تعديل' : 'عرض';
    courseModalBadge.classList.toggle('mode-view', !editing);
    courseModalBadge.classList.toggle('mode-edit', editing);
    saveCourseChangesBtn.hidden = !editing;
    cancelCourseEditBtn.hidden = !editing;
    closeCourseModalBtn.hidden = editing;
    courseModalError.textContent = '';
    courseModalError.classList.remove('is-visible');
  }

  function openCourseModal(uid, editing = false) {
    const course = findCourseByUid(uid);
    if (!course) return;

    activeCourseId = course.id;
    courseFieldCode.value = course.code || '';
    courseFieldName.value = course.name || '';
    courseFieldHours.value = String(course.hours ?? 0);
    courseFieldType.value = course.type || 'specialization';
    courseFieldPrerequisites.value = Array.isArray(course.prerequisites)
      ? course.prerequisites.map(item => typeof item === 'object'
        ? (item.prerequisite_code || item.code || '')
        : item).filter(Boolean).join(', ')
      : String(course.prerequisites || '');

    setCourseModalMode(editing);
    courseModalOverlay.classList.add('is-open');
  }

  function closeCourseModal() {
    if (courseModalOverlay) {
      courseModalOverlay.classList.remove('is-open');
    }
    activeCourseId = null;
    setCourseModalMode(false);
  }

  async function reloadCurrentStudyPlan() {
    if (!currentMajor) return;
    const reqId = ++planRequestId;
    resetPlanView();
    await loadStudyPlan(currentMajor, reqId);
  }

  async function deleteCourse(uid) {
    const course = findCourseByUid(uid);
    if (!course || !currentPlan || !window.confirm(`حذف المادة ${course.name} من هذه الخطة؟`)) {
      return;
    }

    try {
      await sendJson(
        planCourseRouteUrl(ROUTES.deletePlanCourse, currentPlan.id, course.id),
        'DELETE'
      );
      closeCourseModal();
      await reloadCurrentStudyPlan();
    } catch (error) {
      openModal({ type: 'error', title: 'تعذر حذف المادة', message: error.message });
    }
  }

  saveCourseChangesBtn.addEventListener('click', async function () {
    if (!currentPlan || !activeCourseId) return;

    saveCourseChangesBtn.disabled = true;
    courseModalError.classList.remove('is-visible');

    try {
      await sendJson(
        planCourseRouteUrl(ROUTES.updatePlanCourse, currentPlan.id, activeCourseId),
        'PUT',
        {
          code: courseFieldCode.value,
          name_ar: courseFieldName.value,
          credit_hours: Number(courseFieldHours.value),
          course_type: courseFieldType.value,
          prerequisites: courseFieldPrerequisites.value
        }
      );
      closeCourseModal();
      await reloadCurrentStudyPlan();
    } catch (error) {
      courseModalError.textContent = error.message;
      courseModalError.classList.add('is-visible');
    } finally {
      saveCourseChangesBtn.disabled = false;
    }
  });

  cancelCourseEditBtn.addEventListener('click', function () {
    if (activeCourseId) openCourseModal(String(activeCourseId));
  });

  if (closeCourseModalBtn) {
    closeCourseModalBtn.addEventListener(
      'click',
      closeCourseModal
    );
  }

  if (courseModalOverlay) {
    courseModalOverlay.addEventListener(
      'click',
      function (event) {

        if (
          event.target ===
          courseModalOverlay
        ) {
          closeCourseModal();
        }

      }
    );
  }


  /* ============================================================
     عرض الخطة الدراسية
  ============================================================ */

  function recalcPlanTotals() {

    let totalCourses = 0;
    let totalCreditHours = 0;

    currentPlan.semesters.forEach(
      semester => {

        const courses =
          semester.courses || [];

        totalCourses +=
          courses.length;

        courses.forEach(course => {
          totalCreditHours +=
            Number(course.hours) || 0;
        });

      }
    );

    currentPlan.totalCourses =
      totalCourses;

    currentPlan.totalCreditHours =
      totalCreditHours ||
      Number(
        currentPlan.totalCreditHours
      ) ||
      0;
  }


  function renderPlanStats() {

    const years =
      new Set(
        currentPlan.semesters.map(
          semester => semester.year
        )
      );

    planStatsEl.innerHTML = `
      <div class="plan-stat">
        <strong>
          ${esc(currentPlan.totalCreditHours)}
        </strong>
        <span>الساعات المعتمدة</span>
      </div>

      <div class="plan-stat">
        <strong>
          ${esc(currentPlan.totalCourses)}
        </strong>
        <span>عدد المواد</span>
      </div>

      <div class="plan-stat">
        <strong>
          ${esc(years.size)}
        </strong>
        <span>السنوات الدراسية</span>
      </div>

      <div class="plan-stat">
        <strong>
          ${esc(currentPlan.semesters.length)}
        </strong>
        <span>الفصول الدراسية</span>
      </div>

      <div class="plan-stat">
        <strong>
          ${esc(
            currentPlan.academicYear || '—'
          )}
        </strong>
        <span>سنة إصدار الخطة</span>
      </div>
    `;
  }


  function planYears() {

    return [
      ...new Set(
        currentPlan.semesters
          .map(
            semester =>
              Number(semester.year)
          )
          .filter(
            year =>
              Number.isFinite(year) &&
              year > 0
          )
      )
    ].sort(
      (a, b) => a - b
    );
  }


  function populateVersionYearFilter() {

    const academicYear =
      currentPlan.academicYear;

    versionYearFilterEl.innerHTML =
      '<option value="all">كل السنوات</option>';

    if (academicYear) {

      const option =
        document.createElement('option');

      option.value =
        String(academicYear);

      option.textContent =
        academicYear;

      versionYearFilterEl.appendChild(
        option
      );
    }

    versionYearFilterEl.value =
      'all';

    selectedVersionYear =
      'all';
  }


  function populateAcademicYearFilter() {

    const years =
      planYears();

    academicYearFilterEl.innerHTML =
      '<option value="all">كل السنوات</option>';

    years.forEach(year => {

      const option =
        document.createElement('option');

      option.value =
        String(year);

      option.textContent =
        yearLabel(year);

      academicYearFilterEl.appendChild(
        option
      );

    });

    const initial =
      years.length > 1
        ? String(years[0])
        : 'all';

    academicYearFilterEl.value =
      initial;

    selectedAcademicYear =
      initial;
  }


  function buildSemesterBlock(
    semester
  ) {

    const block =
      document.createElement('div');

    block.className =
      'semester-block';

    const courses =
      semester.courses || [];

    const rows =
      courses.length

        ? courses.map(course => `
            <tr
              data-study-plan-course-id="${esc(course.id)}"
              data-course-uid="${esc(course.uid)}"
              tabindex="0"
            >

              <td>
                ${esc(course.code || '—')}
              </td>

              <td>
                ${esc(course.name)}
              </td>

              <td>
                ${esc(course.hours)}
              </td>

              <td>
                ${esc(
                  courseTypeLabel(
                    course.type
                  )
                )}
              </td>

              <td>
                ${esc(
                  prerequisiteText(
                    course.prerequisites
                  )
                )}
              </td>

              <td class="col-actions">

                <div class="course-actions">

                  <button
                    type="button"
                    class="course-action-btn view-btn"
                    data-course-action="view"
                    data-course-uid="${esc(course.uid)}"
                    title="عرض"
                    aria-label="عرض بيانات المادة"
                  >

                    <svg
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                    >
                      <path
                        d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"
                      />
                      <circle
                        cx="12"
                        cy="12"
                        r="3"
                      />
                    </svg>

                  </button>

                  <button
                    type="button"
                    class="course-action-btn edit-btn"
                    data-course-action="edit"
                    data-course-uid="${esc(course.uid)}"
                    title="تعديل"
                    aria-label="تعديل بيانات المادة"
                  >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path d="M12 20h9"/>
                      <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z"/>
                    </svg>
                  </button>

                  <button
                    type="button"
                    class="course-action-btn delete-btn"
                    data-course-action="delete"
                    data-course-uid="${esc(course.uid)}"
                    title="حذف"
                    aria-label="حذف المادة من الخطة"
                  >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path d="M3 6h18"/>
                      <path d="M8 6V4h8v2"/>
                      <path d="M19 6l-1 14H6L5 6"/>
                      <path d="M10 11v5M14 11v5"/>
                    </svg>
                  </button>

                </div>

              </td>

            </tr>
          `).join('')

        : `
          <tr>
            <td
              colspan="6"
              style="
                text-align:center;
                color:#9199ab;
              "
            >
              لا توجد مواد بهذا الفصل.
            </td>
          </tr>
        `;

    block.innerHTML = `
      <h3>
        <span class="sem-num">
          ${esc(semester.semester)}
        </span>

        ${esc(
          yearLabel(semester.year)
        )}

        — الفصل الدراسي
        ${esc(semester.semester)}
      </h3>

      <table class="semester-table">

        <thead>
          <tr>
            <th>رمز المادة</th>
            <th>اسم المادة</th>
            <th>الساعات</th>
            <th>نوع المادة</th>
            <th>المتطلبات السابقة</th>
            <th class="col-actions">
              الإجراءات
            </th>
          </tr>
        </thead>

        <tbody>
          ${rows}
        </tbody>

      </table>
    `;

    block
      .querySelectorAll(
        'tr[data-course-uid]'
      )
      .forEach(row => {

        row.querySelectorAll('[data-course-action]').forEach(button => {
          button.addEventListener('click', event => {
            event.stopPropagation();
            const uid = button.dataset.courseUid;

            if (button.dataset.courseAction === 'view') {
              openCourseModal(uid);
            } else if (button.dataset.courseAction === 'edit') {
              openCourseModal(uid, true);
            } else {
              deleteCourse(uid);
            }
          });
        });

        row.addEventListener(
          'click',
          () =>
            openCourseModal(
              row.dataset.courseUid
            )
        );

        row.addEventListener(
          'keydown',
          event => {

            if (
              event.target !== row
            ) {
              return;
            }

            if (
              event.key === 'Enter' ||
              event.key === ' '
            ) {

              event.preventDefault();

              openCourseModal(
                row.dataset.courseUid
              );
            }

          }
        );

      });

    return block;
  }


  function renderSemesterBlocks() {

    planSemestersEl.innerHTML = '';

    if (!currentPlan) {
      return;
    }

    const versionMatches =
      selectedVersionYear === 'all' ||
      String(
        currentPlan.academicYear
      ) ===
      String(selectedVersionYear);

    const semesters =
      versionMatches

        ? currentPlan.semesters.filter(
            semester =>
              selectedAcademicYear === 'all' ||
              String(semester.year) ===
              String(selectedAcademicYear)
          )

        : [];

    if (!semesters.length) {

      planSemestersEl.innerHTML =
        '<p style="color:#9199ab;font-size:13px;text-align:center;padding:20px 0;">' +
        'لا توجد فصول تطابق الفلاتر المحددة.' +
        '</p>';

      return;
    }

    semesters.forEach(
      semester =>
        planSemestersEl.appendChild(
          buildSemesterBlock(semester)
        )
    );
  }


  if (versionYearFilterEl) {

    versionYearFilterEl.addEventListener(
      'change',
      function () {

        selectedVersionYear =
          this.value;

        renderSemesterBlocks();
      }
    );

  }


  if (academicYearFilterEl) {

    academicYearFilterEl.addEventListener(
      'change',
      function () {

        selectedAcademicYear =
          this.value;

        renderSemesterBlocks();
      }
    );

  }


  function renderPlan() {

    const plan =
      currentPlan;

    if (
      !plan ||
      !plan.semesters.length
    ) {

      showPlanPlaceholder(
        'الخطة الدراسية لهذا التخصص فاضية أو غير مكتملة.'
      );

      return;
    }

    recalcPlanTotals();

    renderMajorHeader(
      plan.totalCreditHours
    );

    renderPlanStats();

    /*
     * بما أن معلومات التخصص أصبحت داخل Modal،
     * نعرض هنا معلومات مختصرة عن الخطة فقط.
     */

    if (planGoalsEl) {

      planOverviewTitleEl.textContent =
        'الخطة الدراسية';

      planOverviewTextEl.textContent =
        [
          plan.status
            ? 'الحالة: ' + plan.status
            : '',

          plan.inputMethod
            ? 'طريقة الإدخال: ' +
              plan.inputMethod
            : '',

          plan.academicYear
            ? 'سنة الإصدار: ' +
              plan.academicYear
            : ''

        ]
          .filter(Boolean)
          .join(' • ') ||
        'تم تحميل الخطة الدراسية من النظام.';

      planGoalsEl.hidden =
        false;
    }

    populateVersionYearFilter();

    populateAcademicYearFilter();

    planSemestersHeadEl.hidden =
      planYears().length <= 1;

    renderSemesterBlocks();
  }


  /* ============================================================
     MAJOR INFO MODAL
  ============================================================ */

  function renderMajorInfoChips(
    container,
    items
  ) {

    if (!container) {
      return 0;
    }

    const list =
      asArray(items)
        .map(item => {

          if (typeof item === 'string') {
            return item;
          }

          return (
            item &&
            (item.title || item.name)
          ) || '';

        })
        .filter(Boolean);

    container.innerHTML =
      list.map(item => `
        <span class="major-info-chip">
          ${CHECK_SVG}
          ${esc(item)}
        </span>
      `).join('');

    return list.length;
  }

function renderMajorInfoCards(container, items) {

  if (!container) {
    return 0;
  }

  const list = asArray(items)
    .map(item => {

      // إذا كانت المهارة مجرد نص
      if (typeof item === 'string') {
        return {
          title: item,
          description: ''
        };
      }

      // إذا كانت Object
      if (item && typeof item === 'object') {
        return {
          title:
            item.title ||
            item.name ||
            item.skill ||
            item.label ||
            '',

          description:
            item.description ||
            item.details ||
            ''
        };
      }

      return null;

    })
    .filter(item =>
      item &&
      String(item.title).trim() !== ''
    );


  container.innerHTML =
    list.map(item => `

      <div class="major-info-card">

        <strong>
          ${esc(item.title)}
        </strong>

        ${
          item.description
            ? `
              <span>
                ${esc(item.description)}
              </span>
            `
            : ''
        }

      </div>

    `).join('');


  return list.length;
}

  function renderMajorInfoJourney(
    items
  ) {

    if (!majorInfoJourney) {
      return 0;
    }

    const list =
      asArray(items)
        .filter(item =>
          item &&
          (item.title || item.key)
        );

    majorInfoJourney.innerHTML =
      list.map((item, index) => `

        <div class="major-info-journey-item">

          <span class="major-info-journey-num">
            ${index + 1}
          </span>

          <div>

            <strong>
              ${esc(item.title || '')}
            </strong>

            ${
              item.description
                ? `<span>
                     ${esc(item.description)}
                   </span>`
                : ''
            }

          </div>

        </div>

      `).join('');

    return list.length;
  }


  function openMajorInfoModal() {

    if (!currentMajor) {
      return;
    }

    if (!majorInfoModalOverlay) {
      console.error(
        'Major info modal not found in DOM.'
      );

      return;
    }

    const major =
      currentMajor.details ||
      currentMajor;


    /* ----------------------------------------------------------
       العنوان
    ---------------------------------------------------------- */

    majorInfoModalTitle.textContent =
      major.title ||
      'معلومات التخصص';


    /* ----------------------------------------------------------
       نبذة عن التخصص
    ---------------------------------------------------------- */

    const overview =
      String(
        major.description || ''
      ).trim();

    majorInfoOverview.textContent =
      overview;

    majorInfoOverviewSection.hidden =
      !overview;


    /* ----------------------------------------------------------
       المعلومات الأساسية
    ---------------------------------------------------------- */

    const basicItems = [];

    if (major.degree) {

      basicItems.push(`
        <div class="major-info-stat">

          <strong>
            ${esc(major.degree)}
          </strong>

          <span>
            الدرجة العلمية
          </span>

        </div>
      `);
    }

    if (
      major.duration_years !== null &&
      major.duration_years !== undefined &&
      Number(major.duration_years) > 0
    ) {

      basicItems.push(`
        <div class="major-info-stat">

          <strong>
            ${esc(major.duration_years)}
          </strong>

          <span>
            سنوات الدراسة
          </span>

        </div>
      `);
    }

    if (
      major.total_credit_hours !== null &&
      major.total_credit_hours !== undefined &&
      Number(major.total_credit_hours) >= 0
    ) {

      basicItems.push(`
        <div class="major-info-stat">

          <strong>
            ${esc(major.total_credit_hours)}
          </strong>

          <span>
            ساعة معتمدة
          </span>

        </div>
      `);
    }

    if (
      major.min_high_school_score !== null &&
      major.min_high_school_score !== undefined &&
      String(
        major.min_high_school_score
      ) !== ''
    ) {

      basicItems.push(`
        <div class="major-info-stat">

          <strong>
            ${esc(
              major.min_high_school_score
            )}%
          </strong>

          <span>
            الحد الأدنى للثانوية
          </span>

        </div>
      `);
    }

    if (
      major.credit_hour_fee !== null &&
      major.credit_hour_fee !== undefined &&
      String(
        major.credit_hour_fee
      ) !== ''
    ) {

      basicItems.push(`
        <div class="major-info-stat">

          <strong>
            ${esc(
              major.credit_hour_fee
            )}
          </strong>

          <span>
            سعر الساعة
          </span>

        </div>
      `);
    }

    majorInfoBasicGrid.innerHTML =
      basicItems.join('');

    majorInfoBasicSection.hidden =
      basicItems.length === 0;


    /* ----------------------------------------------------------
       أهداف التخصص
    ---------------------------------------------------------- */

    const goals =
      String(
        major.goals || ''
      ).trim();

    majorInfoGoals.textContent =
      goals;

    majorInfoGoalsSection.hidden =
      !goals;


    /* ----------------------------------------------------------
       المؤهلات
    ---------------------------------------------------------- */

    const qualifications =
      String(
        major.qualifications || ''
      ).trim();

    majorInfoQualifications.textContent =
      qualifications;

    majorInfoQualificationsSection.hidden =
      !qualifications;


    /* ----------------------------------------------------------
       المهارات المستهدفة
    ---------------------------------------------------------- */

    const targetSkillsCount =
      renderMajorInfoChips(
        majorInfoTargetSkills,
        major.target_skills
      );

    majorInfoTargetSkillsSection.hidden =
      targetSkillsCount === 0;


    /* ----------------------------------------------------------
       المسارات المهنية
    ---------------------------------------------------------- */

    const careerPathsCount =
      renderMajorInfoChips(
        majorInfoCareerPaths,
        major.career_paths
      );

    majorInfoCareerPathsSection.hidden =
      careerPathsCount === 0;


    /* ----------------------------------------------------------
       المهارات والتعليم الأساسي
    ---------------------------------------------------------- */

    const skillsCount =
      renderMajorInfoCards(
        majorInfoSkills,
        major.skills
      );

    majorInfoSkillsSection.hidden =
      skillsCount === 0;


    /* ----------------------------------------------------------
       الرحلة
    ---------------------------------------------------------- */

    const journeyCount =
      renderMajorInfoJourney(
        major.journey
      );

    majorInfoJourneySection.hidden =
      journeyCount === 0;


    /* ----------------------------------------------------------
       فرص العمل
    ---------------------------------------------------------- */

    const careerOppsCount =
      renderMajorInfoCards(
        majorInfoCareerOpps,
        major.career_opportunities
      );

    majorInfoCareerOppsSection.hidden =
      careerOppsCount === 0;


    /* ----------------------------------------------------------
       فتح المودال
    ---------------------------------------------------------- */

    majorInfoModalOverlay.classList.add(
      'is-open'
    );
  }


  function closeMajorInfoModal() {

    if (majorInfoModalOverlay) {

      majorInfoModalOverlay.classList.remove(
        'is-open'
      );

    }
  }


  /* ============================================================
     أزرار الخطوة 3
  ============================================================ */
const editMajorBtn =
  document.getElementById('editMajorBtn');

if (editMajorBtn) {

  editMajorBtn.addEventListener(
    'click',
    function () {

      if (!currentMajor || !currentMajor.id) {
        return;
      }

      window.location.href =
        `/university/majors/${currentMajor.id}/edit`;

    }
  );

}


  /*
   * زر معلومات التخصص
   */
  const majorInfoBtn =
    document.getElementById(
      'majorInfoBtn'
    );

  if (majorInfoBtn) {

    majorInfoBtn.addEventListener(
      'click',
      function () {
        openMajorInfoModal();
      }
    );

  }


  /*
   * زر عرض الملف الأصلي
   */
  const planDownloadBtn =
    document.getElementById(
      'planDownloadBtn'
    );

  if (planDownloadBtn) {

    planDownloadBtn.addEventListener(
      'click',
      function () {

        if (!currentMajor) {
          return;
        }

        if (currentMajor.studyPlanFile) {

          window.open(
            currentMajor.studyPlanFile,
            '_blank',
            'noopener'
          );

        } else {

          openModal({
            type: 'info',
            title: 'عرض الملف الأصلي',
            message:
              'ما في ملف خطة دراسية مرفوع لهذا التخصص.'
          });

        }

      }
    );

  }


  /* ============================================================
     إغلاق Major Info Modal
  ============================================================ */

  const closeMajorInfoModalBtn =
    document.getElementById(
      'closeMajorInfoModalBtn'
    );

  const closeMajorInfoModalBtn2 =
    document.getElementById(
      'closeMajorInfoModalBtn2'
    );

  if (closeMajorInfoModalBtn) {

    closeMajorInfoModalBtn.addEventListener(
      'click',
      closeMajorInfoModal
    );

  }

  if (closeMajorInfoModalBtn2) {

    closeMajorInfoModalBtn2.addEventListener(
      'click',
      closeMajorInfoModal
    );

  }

  if (majorInfoModalOverlay) {

    majorInfoModalOverlay.addEventListener(
      'click',
      function (event) {

        if (
          event.target ===
          majorInfoModalOverlay
        ) {
          closeMajorInfoModal();
        }

      }
    );

  }


  /* ============================================================
     ESCAPE
  ============================================================ */

  document.addEventListener(
    'keydown',
    function (event) {

      if (event.key !== 'Escape') {
        return;
      }

      closeModal();
      closeCourseModal();
      closeMajorInfoModal();

    }
  );


  /* ============================================================
     فتح عمادة/تخصص مباشرة من الرابط
     ?deanship=ID&major=ID
  ============================================================ */

  async function initFromUrl() {

    const params =
      new URLSearchParams(
        window.location.search
      );

    const deanshipId =
      params.get('deanship');

    const majorId =
      params.get('major');

    if (!deanshipId) {
      return;
    }

    if (!deanshipGrid) {
      return;
    }

    const card =
      [
        ...deanshipGrid
          .querySelectorAll(
            '.deanship-card'
          )
      ].find(
        c =>
          c.dataset.id ===
          deanshipId
      );

    if (!card) {
      return;
    }

    const majors =
      await selectDeanship(
        cardToDeanship(card)
      );

    if (!majorId || !majors) {
      return;
    }

    const major =
      majors.find(
        m =>
          String(m.id) ===
          majorId
      );

    if (!major) {
      return;
    }

    selectMajor(major);

    if (
      params.get('updated') ===
      '1'
    ) {

      const pageHead =
        document.querySelector(
          '.admin-page-head'
        );

      if (
        pageHead &&
        !document.getElementById(
          'updatedBanner'
        )
      ) {

        const banner =
          document.createElement(
            'div'
          );

        banner.id =
          'updatedBanner';

        banner.style.cssText =
          'display:flex;' +
          'align-items:center;' +
          'gap:10px;' +
          'background:rgba(14,174,123,0.08);' +
          'border:1px solid rgba(14,174,123,0.22);' +
          'color:#0EAE7B;' +
          'border-radius:var(--radius-sm);' +
          'padding:12px 18px;' +
          'margin:16px 0 0;' +
          'font-size:0.9rem;' +
          'font-weight:600;';

        banner.textContent =
          'تم تحديث الخطة الدراسية بنجاح — هاي أحدث نسخة لخطة هذا التخصص.';

        pageHead.insertAdjacentElement(
          'afterend',
          banner
        );
      }
    }
  }


  /* ============================================================
     INIT
  ============================================================ */

  renderTrail();

  initFromUrl();

});
</script>








<div class="app-modal-overlay" id="majorInfoModalOverlay">
  <div class="major-info-modal" role="dialog" aria-modal="true" aria-labelledby="majorInfoModalTitle">

    <div class="major-info-modal-head">
      <div>
        <span class="major-info-kicker">معلومات التخصص</span>
        <h3 id="majorInfoModalTitle">—</h3>
      </div>

      <button
        type="button"
        class="major-info-close"
        id="closeMajorInfoModalBtn"
        aria-label="إغلاق"
      >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 6L6 18"/>
          <path d="M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <div class="major-info-modal-body">

      <!-- نبذة -->
      <div class="major-info-section" id="majorInfoOverviewSection" hidden>
        <h4>نبذة عن التخصص</h4>
        <p id="majorInfoOverview"></p>
      </div>

      <!-- معلومات أساسية -->
      <div class="major-info-section" id="majorInfoBasicSection" hidden>
        <h4>معلومات أساسية</h4>

        <div class="major-info-stats" id="majorInfoBasicGrid"></div>
      </div>

      <!-- أهداف التخصص -->
      <div class="major-info-section" id="majorInfoGoalsSection" hidden>
        <h4>أهداف التخصص</h4>
        <p id="majorInfoGoals"></p>
      </div>

      <!-- مؤهلات الطالب -->
      <div class="major-info-section" id="majorInfoQualificationsSection" hidden>
        <h4>مؤهلات يجب أن يمتلكها الطالب</h4>
        <p id="majorInfoQualifications"></p>
      </div>

      <!-- المهارات المستهدفة -->
      <div class="major-info-section" id="majorInfoTargetSkillsSection" hidden>
        <h4>المهارات المستهدفة</h4>
        <div class="major-info-chips" id="majorInfoTargetSkills"></div>
      </div>

      <!-- المسارات المهنية -->
      <div class="major-info-section" id="majorInfoCareerPathsSection" hidden>
        <h4>المسارات المهنية</h4>
        <div class="major-info-chips" id="majorInfoCareerPaths"></div>
      </div>

      <!-- المهارات والتعليم الأساسي -->
      <div class="major-info-section" id="majorInfoSkillsSection" hidden>
        <h4>المهارات والتعليم الأساسي</h4>
        <div class="major-info-cards" id="majorInfoSkills"></div>
      </div>

      <!-- الرحلة -->
      <div class="major-info-section" id="majorInfoJourneySection" hidden>
        <h4>مسارك بعد الالتحاق بالتخصص</h4>
        <div class="major-info-journey" id="majorInfoJourney"></div>
      </div>

      <!-- فرص العمل -->
      <div class="major-info-section" id="majorInfoCareerOppsSection" hidden>
        <h4>فرص العمل بعد التخرج</h4>
        <div class="major-info-cards" id="majorInfoCareerOpps"></div>
      </div>

    </div>

    <div class="major-info-modal-footer">
      <button type="button" class="course-modal-btn cm-secondary" id="closeMajorInfoModalBtn2">
        إغلاق
      </button>
    </div>

  </div>
</div>

<!-- ====== HEADER DATA (admin-shell.js) ====== -->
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
