@php
  $studyPlans = $studyPlans ?? collect();
  $currentStudyPlan = $studyPlans->first();
    if (isset($major)) {
    $currentStudyPlan = $currentStudyPlan ?? $major->currentStudyPlan;
        if (!$currentStudyPlan) {
            $currentStudyPlan = $major->studyPlans()->latest('id')->first();
        }
    }
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ isset($major) ? 'تعديل تخصص أكاديمي' : 'إضافة برنامج أكاديمي جديد' }}</title>

  <!-- الخطوط -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- CSS المشترك فقط -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">


    <link rel="stylesheet" href="{{ asset('css/dashboardcss/add-program.css') }}">

  <!-- CSS خاص بصفحة إضافة البرنامج -->

  <!-- ستايل مودال الكلية/العمادة بشكل الفلتر المتسلسل (Cascade Steps) -->
  <style>
    .filter-modal-header h3 {
      display:flex; align-items:center; gap:8px;
      font-size:1.05rem; margin:0;
    }
    .filter-modal-header .header-icon {
      width:34px; height:34px; flex:0 0 34px; border-radius:10px;
      background:linear-gradient(135deg, #2F6BFF, #6C8CFF);
      display:flex; align-items:center; justify-content:center;
      box-shadow:0 4px 10px rgba(47,107,255,0.25);
    }
    .filter-modal-header .header-icon svg { width:18px; height:18px; stroke:#fff; }

    .cascade-fields {
      display:flex; flex-direction:column;
      margin-top:18px; position:relative;
    }

    .cascade-step {
      display:flex; align-items:flex-start; gap:14px;
      position:relative; padding-bottom:22px;
    }
    .cascade-step:last-child { padding-bottom:2px; }

    .cascade-step:not(:last-child)::before {
      content:'';
      position:absolute;
      top:30px; right:14.5px;
      width:1px; height:calc(100% - 26px);
      background:#E2E6EB;
      transition:background .2s;
    }
    .cascade-step.is-complete:not(:last-child)::before { background:#B7C7FF; }

    .cascade-step-num {
      width:30px; height:30px; flex:0 0 30px; border-radius:50%;
      background:#EEF2FF; color:#2F6BFF; font-size:0.82rem; font-weight:700;
      display:flex; align-items:center; justify-content:center;
      position:relative; z-index:1;
      border:2px solid #fff;
      box-shadow:0 0 0 1px #DCE4FF;
      transition:all .2s;
    }
    .cascade-step.is-complete .cascade-step-num {
      background:#2F6BFF; color:#fff; box-shadow:0 0 0 1px #2F6BFF;
    }
    .cascade-step.is-disabled .cascade-step-num {
      background:#F4F5F7; color:#C3C9D1; box-shadow:0 0 0 1px #EDEFF2;
    }

    .cascade-step-body { flex:1; min-width:0; padding-top:2px; }
    .cascade-step-body label {
      display:flex; align-items:center; justify-content:space-between;
      font-size:0.82rem; font-weight:600; color:#16233D; margin-bottom:6px;
    }
    .cascade-step.is-disabled .cascade-step-body label { color:#B0B6BD; }

    .cascade-step-body select {
      width:100%; padding:11px 14px; border-radius:10px;
      border:1.5px solid #E2E6EB; font-family:'Cairo',sans-serif;
      font-size:0.9rem; color:#16233D; background:#fff;
      cursor:pointer; transition:border-color .15s, box-shadow .15s, background .15s;
      appearance:none;
      background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%235B6B79' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
      background-repeat:no-repeat;
      background-position:left 12px center;
      padding-left:34px;
    }
    .cascade-step-body select:focus {
      outline:none; border-color:#2F6BFF;
      box-shadow:0 0 0 3px rgba(47,107,255,0.12);
    }
    .cascade-step-body select:disabled {
      background-color:#F9FAFB; color:#B0B6BD; cursor:not-allowed;
      border-color:#EDEFF2;
    }

    .cascade-hint {
      display:flex; align-items:flex-start; gap:8px; font-size:0.8rem; color:#5B6B79;
      margin-top:16px; background:#F7F9FB; border:1px solid #EDEFF2; border-radius:10px; padding:10px 12px;
    }
    .cascade-hint::before { content:'💡'; flex:0 0 auto; font-size:0.85rem; line-height:1.3; }

    #cdConfirmBtn:disabled { opacity:0.45; cursor:not-allowed; }

    .plan-method-switch {
      display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; margin:18px 0;
    }
    .plan-method-card {
      border:1.5px solid #E2E6EB; background:#fff; border-radius:14px; padding:14px;
      display:flex; align-items:flex-start; gap:10px; text-align:right; cursor:pointer;
      font-family:'Cairo',sans-serif; color:#16233D; transition:.18s;
    }
    .plan-method-card:hover { border-color:#B7C7FF; background:#FBFCFF; }
    .plan-method-card.is-active { border-color:#2F6BFF; box-shadow:0 0 0 3px rgba(47,107,255,.1); background:#F7F9FF; }
    .plan-method-card svg { width:22px; height:22px; flex:0 0 22px; color:#2F6BFF; }
    .plan-method-card strong { display:block; font-size:.9rem; }
    .plan-method-card small { display:block; color:#687385; font-size:.74rem; margin-top:3px; line-height:1.5; }
    .plan-panel[hidden], .plan-review[hidden] { display:none; }
    #planEntryTools[hidden], #savedStudyPlanBox[hidden], #newStudyPlanYearField[hidden] { display:none !important; }
    .study-plan-year-selector { display:grid; grid-template-columns:minmax(0,1fr) minmax(150px,.55fr); gap:12px; align-items:end; margin:14px 0; }
    .study-plan-year-selector label { display:block; color:#5B6B79; font-size:.78rem; font-weight:700; margin-bottom:5px; }
    .study-plan-year-selector select, .study-plan-year-selector input { width:100%; min-height:42px; border:1px solid #DDE2E8; border-radius:9px; padding:8px 10px; background:#fff; color:#16233D; font:inherit; }
    .saved-study-plan-box { border:1px solid #B7C7FF; background:#F7F9FF; border-radius:12px; padding:14px 16px; margin:12px 0 16px; color:#16233D; }
    .saved-study-plan-box strong { display:block; font-size:.88rem; margin-bottom:5px; }
    .saved-study-plan-box p { margin:4px 0 0; color:#5B6B79; font-size:.76rem; line-height:1.7; }
    .saved-study-plan-meta { display:flex; flex-wrap:wrap; gap:8px 14px; color:#5B6B79; font-size:.75rem; }
    .plan-toolbar, .plan-year-head, .plan-semester-head {
      display:flex; align-items:center; justify-content:space-between; gap:10px;
    }
    .plan-toolbar { margin:12px 0; }
    .plan-year-card {
      border:1px solid #E2E6EB; border-radius:14px; padding:14px; margin-top:12px; background:#fff;
    }
    .plan-year-head { border-bottom:1px solid #F0F2F5; padding-bottom:10px; }
    .plan-year-head h4, .plan-semester-head h5 { margin:0; color:#16233D; }
    .plan-year-head h4 { font-size:.95rem; }
    .plan-semester-card {
      margin-top:12px; padding:12px; border-radius:12px; background:#F8FAFC; border:1px solid #EDF0F3;
    }
    .plan-semester-head h5 { font-size:.84rem; }
    .plan-course-row {
      display:grid; grid-template-columns:1fr 1.8fr .55fr 1.25fr auto; gap:8px; align-items:end;
      margin-top:10px; padding-top:10px; border-top:1px dashed #DDE2E8;
    }
    .plan-course-row input, .plan-course-row select, .plan-year-head input {
      width:100%; border:1px solid #DDE2E8; border-radius:8px; padding:8px 9px;
      font:inherit; font-size:.78rem; background:#fff;
    }
    .plan-course-row label { display:block; font-size:.7rem; color:#687385; margin-bottom:3px; }
    .plan-action-btn, .plan-remove-btn {
      border:1px solid #DDE2E8; background:#fff; color:#2F6BFF; border-radius:8px;
      padding:7px 10px; font:600 .75rem 'Cairo',sans-serif; cursor:pointer;
    }
    .plan-action-btn:hover { background:#EEF2FF; }
    .plan-remove-btn { color:#D94B5B; padding:7px 8px; }
    .plan-review {
      margin-top:16px; border:1px solid #B7C7FF; background:#F7F9FF; border-radius:14px; padding:14px;
    }
    .plan-review-head { display:flex; justify-content:space-between; gap:12px; align-items:flex-start; }
    .plan-review-head h4 { margin:0; font-size:.92rem; color:#16233D; }
    .plan-review-head p { margin:4px 0 0; color:#687385; font-size:.75rem; }
    .plan-stat { color:#2F6BFF; font-weight:700; font-size:.8rem; white-space:nowrap; }
    .plan-empty { color:#687385; font-size:.78rem; padding:12px 0; }
    .plan-error { color:#B42318; background:#FEF3F2; border:1px solid #FECDCA; border-radius:9px; padding:9px 11px; margin-top:10px; font-size:.78rem; }
    @media (max-width: 760px) {
      .plan-method-switch { grid-template-columns:1fr; }
      .plan-course-row { grid-template-columns:1fr 1fr; }
      .plan-course-row > :last-child { grid-column:1 / -1; justify-self:start; }
    }
  </style>

</head>

<body>

<header class="admin-topbar" id="adminTopbar"></header>




<div class="admin-layout">

  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <main class="add-program-page admin-main admin-main-content">

    <div class="admin-breadcrumb">
      <a href="{{ route('university.majors') }}"> البرامج الأكاديمية</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M15 18l-6-6 6-6"/>
      </svg>
      <span class="current">{{ isset($major) ? 'تعديل تخصص' : 'إضافة برنامج جديد' }}</span>
    </div>

    <div class="admin-page-head">
      <div>
        <h1 id="pageTitle">{{ isset($major) ? 'تعديل تخصص: '.($major->title ?? $major->name) : 'إضافة برنامج أكاديمي جديد' }}</h1>
        <p id="pageSubtitle">
          اضف تفاصيل البرنامج الأساسية وارفع الخطة الدراسية (PDF) إذا كانت جاهزة عندك.
        </p>
      </div>
    </div>

    <div class="form-layout">

      <aside class="form-stepper">
        <h3>خطوات الإضافة</h3>
        <ul id="stepperList">
          <li class="stepper-item active" data-target="sectionBasic">
            <span class="stepper-dot"><span class="dot-inner"></span></span>
            <div>
              <h4>المعلومات الأساسية</h4>
              <p>الاسم، الهيكل الأكاديمي، الدرجة</p>
            </div>
          </li>


          <li class="stepper-item" data-target="sectionPlan">
            <span class="stepper-dot"><span class="dot-inner"></span></span>
            <div>
              <h4>رفع الخطة</h4>
              <p>ملف PDF (اختياري)</p>
            </div>
          </li>
          <li class="stepper-item" data-target="sectionContent">
            <span class="stepper-dot"><span class="dot-inner"></span></span>
            <div>
              <h4>المحتوى الوصفي</h4>
              <p>الأهداف، المؤهلات</p>
            </div>
          </li>
          <li class="stepper-item" data-target="sectionSkills">
            <span class="stepper-dot"><span class="dot-inner"></span></span>
            <div>
              <h4>المهارات والتعليم</h4>
              <p>مهارات مفصّلة للطالب</p>
            </div>
          </li>
          <li class="stepper-item" data-target="sectionAi">
            <span class="stepper-dot"><span class="dot-inner"></span></span>
            <div>
              <h4>التوافق الذكي AI</h4>
              <p>مهارات مستهدفة، مسارات مهنية</p>
            </div>
          </li>
        </ul>
      </aside>

      <form class="form-canvas" id="programForm" novalidate>

        <section class="admin-panel" id="sectionBasic">
          <div class="form-section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="12" rx="2"/>
              <path d="M8 21h8M12 17v4"/>
            </svg>
            المعلومات الأساسية
          </div>

          <div class="field-group">
            <label>الكلية والعمادة</label>
            <div class="college-deanship-display" id="collegeDeanshipDisplay">
              <div class="cd-display-empty" id="cdDisplayEmpty">لم يتم اختيار الكلية والعمادة بعد</div>
              <div class="cd-display-filled" id="cdDisplayFilled" hidden>
                <div class="cd-display-text">
                  <strong id="cdCollegeName">—</strong>
                  <span id="cdDeanshipName">—</span>
                </div>
              </div>
              <button type="button" class="cd-change-btn" id="cdChangeBtn">تغيير</button>
            </div>
            <input type="hidden" id="progCollege" name="college_id">
            <input type="hidden" id="progDeanship" name="deanship_id" value="{{ old('deanship_id', $major->deanship_id ?? '') }}">
          </div>

          <div class="field-group">
            <label for="progTitle">اسم التخصص</label>

            <input
    type="text"
    id="progTitle"
    name="name"
    placeholder="مثال: علوم الحاسوب"

                   value="{{ old('name', $major->name ?? ($major->title ?? '')) }}" required>
          </div>

          <div class="form-row-2">
            <div class="field-group">
              <label for="progDegree">الدرجة العلمية</label>
              <select id="progDegree" name="degree" required>
                <option value="">-- اختر الدرجة --</option>
                <option value="diploma" @selected(($major->degree ?? '') === 'diploma')>دبلوم</option>
                <option value="bachelor" @selected(($major->degree ?? '') === 'bachelor')>بكالوريوس</option>
                <option value="master" @selected(($major->degree ?? '') === 'master')>ماجستير</option>
                <option value="phd" @selected(($major->degree ?? '') === 'phd')>دكتوراة</option>
              </select>
            </div>
            <div class="field-group">
              <label for="progDuration">مدة الدراسة بالسنوات</label>
              <input type="number" id="progDuration" name="duration_years" placeholder="4" min="1" max="8"
                     value="{{ old('duration_years', $major->duration_years ?? '') }}" required>
            </div>
          </div>

          <div class="form-row-2">
            <div class="field-group">
              <label for="progTrackSearch">الفرع الدراسي</label>
              <div class="multi-select" id="trackMultiSelectWrap">
                <div class="multi-select-control" id="trackMultiSelectControl" tabindex="0">
                  <div class="multi-select-tags" id="trackSelectedTags">
                    <span class="multi-select-placeholder" id="trackPlaceholder">اختر فرع أو أكثر...</span>
                  </div>
                </div>
                <input type="hidden" id="progTracks" name="track_ids">
                <ul class="multi-select-list" id="trackMultiSelectList" hidden></ul>
              </div>
            </div>
          </div>

          <div class="form-row-2">
            <div class="field-group">
              <label for="progMinScore">الحد الأدنى لمعدل القبول</label>
              <div class="input-suffix-wrap">
                <input type="number" id="progMinScore" name="min_high_school_score" placeholder="0" min="0" max="100" step="0.01"
                       value="{{ old('min_high_school_score', $major->min_high_school_score ?? '') }}">
                <span class="input-suffix">%</span>
              </div>
              <p class="field-hint">هاد المعدل بيُستخدم لاحقًا لربط شرائح المنح بهذا التخصص.</p>
            </div>
            <div class="field-group">
              <label for="progAdmissionRate">معدلات القبول العامة <span class="optional">(اختياري)</span></label>
              <div class="input-suffix-wrap">
                <input type="number" id="progAdmissionRate" name="admission_rate" placeholder="0" min="0" max="100" step="1"
                       value="{{ old('admission_rate', $major->admission_rate ?? '') }}">
                <span class="input-suffix">%</span>
              </div>
            </div>
          </div>

          <div class="form-row-2">
            <div class="field-group">
              <label for="progCreditFee">سعر الساعة المعتمدة <span class="optional">(اختياري)</span></label>
              <input type="number" id="progCreditFee" name="credit_hour_fee" placeholder="0" min="0" step="0.01"
                     value="{{ old('credit_hour_fee', $major->credit_hour_fee ?? '') }}">
            </div>
            <div class="field-group">
              <label for="progTotalHours">إجمالي الساعات المعتمدة <span class="optional">(اختياري)</span></label>
              <input type="number" id="progTotalHours" name="total_credit_hours" placeholder="0" min="0" step="1"
                     value="{{ old('total_credit_hours', $major->total_credit_hours ?? '') }}">
            </div>
          </div>
        </section>

        <section class="admin-panel" id="sectionPlan">
          <div class="form-section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <path d="M14 2v6h6M9 13h6M9 17h6"/>
            </svg>
            رفع الخطة
          </div>
          <p class="field-hint" style="margin-bottom:16px;">
            اختاري طريقة إدخال الخطة. في الحالتين تُحفظ المقررات داخل نفس بنية الخطة الدراسية.
          </p>

          @if(isset($major))
            <div class="study-plan-year-selector">
              <div>
                <label for="studyPlanYearSelect">السنة الأكاديمية</label>
                <select id="studyPlanYearSelect" class="form-control">
                  @foreach($studyPlans as $plan)
                    <option value="{{ $plan->academic_year }}" {{ $loop->first ? 'selected' : '' }}>
                      {{ $plan->academic_year }} — خطة محفوظة
                    </option>
                  @endforeach
                  <option value="new" {{ $studyPlans->isEmpty() ? 'selected' : '' }}>سنة أكاديمية جديدة</option>
                </select>
              </div>
              <div id="newStudyPlanYearField" {{ $studyPlans->isEmpty() ? '' : 'hidden' }}>
                <label for="newStudyPlanAcademicYear">السنة الجديدة</label>
                <input id="newStudyPlanAcademicYear" type="number" min="2000" max="2100" value="{{ date('Y') }}">
              </div>
            </div>

          @endif

          <div class="saved-study-plan-box" id="savedStudyPlanBox" hidden>
            <strong id="savedStudyPlanTitle">توجد خطة دراسية محفوظة لهذه السنة.</strong>
            <div class="saved-study-plan-meta">
              <span id="savedStudyPlanStatus"></span>
              <span id="savedStudyPlanMethod"></span>
              <span id="savedStudyPlanHours"></span>
            </div>
            <p>رفع أو إنشاء خطة أخرى لهذه السنة غير متاح. اختاري سنة جديدة لإضافة خطة مستقلة.</p>
            <button type="button" class="plan-action-btn" id="resumePlanReviewBtn" hidden>متابعة مراجعة الخطة</button>
          </div>

          <div id="planEntryTools" {{ isset($major) && $studyPlans->isNotEmpty() ? 'hidden' : '' }}>

          <div class="plan-method-switch" role="tablist" aria-label="طريقة إدخال الخطة">
            <button type="button" class="plan-method-card" data-plan-method="manual">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
              </svg>
              <span><strong>إدخال يدوي</strong><small>أضيفي السنوات والفصول والمقررات مباشرة.</small></span>
            </button>
            <button type="button" class="plan-method-card" data-plan-method="ai">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/>
                <circle cx="12" cy="12" r="4"/>
              </svg>
              <span><strong>استخراج من PDF بالذكاء الاصطناعي</strong><small>ارفعي الملف ثم راجعي البيانات قبل التأكيد.</small></span>
            </button>
          </div>

          <div class="plan-panel" id="manualPlanPanel">
            <div class="plan-toolbar">
              <div>
                <label for="manualPlanAcademicYear">السنة الأكاديمية</label>
                <input id="manualPlanAcademicYear" type="number" min="2000" max="2100" value="{{ date('Y') }}" class="form-control" {{ isset($major) ? 'readonly' : '' }}>
              </div>
              <button type="button" class="plan-action-btn" id="addPlanYearBtn">+ إضافة سنة</button>
            </div>
            <div id="manualPlanRepeater"></div>
            <button type="button" class="plan-action-btn" id="saveManualPlanBtn">حفظ الخطة اليدوية</button>
          </div>

          <div class="plan-panel" id="aiPlanPanel" hidden>
            <div class="field-group">
              <label for="studyPlanFile">ملف الخطة الدراسية <span class="optional">(PDF فقط)</span></label>
              <div class="study-plan-upload" id="studyPlanUpload">
                <input type="file" id="studyPlanFile" name="study_plan" accept=".pdf" hidden>
                <label for="studyPlanFile" class="study-plan-dropzone">
                  <span class="study-plan-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                      <path d="M17 8l-5-5-5 5"/><path d="M12 3v12"/>
                    </svg>
                  </span>
                  <span class="study-plan-text">
                    <strong>اسحبي الملف هنا أو انقري للاختيار</strong>
                    <small>PDF فقط — الحد الأقصى 20MB</small>
                  </span>
                </label>
                <div class="study-plan-file" id="studyPlanFileRow" hidden>
                  <div class="study-plan-file-info">
                    <span class="study-plan-file-icon">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2V8z"/>
                        <path d="M14 2v6h6"/>
                      </svg>
                    </span>
                    <div><strong id="studyPlanFileName">—</strong><small id="studyPlanFileSize">—</small></div>
                  </div>
                  <button type="button" class="study-plan-remove" id="removeStudyPlan" aria-label="حذف الملف">×</button>
                </div>
              </div>
            </div>
            <div class="plan-toolbar">
              <label for="aiPlanAcademicYear">السنة الأكاديمية</label>
              <input id="aiPlanAcademicYear" type="number" min="2000" max="2100" value="{{ date('Y') }}" class="form-control" {{ isset($major) ? 'readonly' : '' }}>
              <button type="button" class="plan-action-btn" id="extractPlanBtn">استخراج ومراجعة</button>
            </div>

          </div>
          <div class="plan-error" id="planError" hidden></div>
          </div>
        </section>
        <section class="admin-panel" id="sectionContent">
          <div class="form-section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <path d="M14 2v6h6M9 13h6M9 17h6"/>
            </svg>
            المحتوى الوصفي
          </div>
          <div class="field-group">
            <label for="progOverview">نبذة عن التخصص</label>
            <textarea id="progOverview" name="description" placeholder="اكتب وصفاً قصيراً ومعلومات عامة عن التخصص...">{{ old('description', $major->description ?? '') }}</textarea>
          </div>
          <div class="field-group">
            <label for="progGoals">أهداف التخصص</label>
            <textarea id="progGoals" name="goals" placeholder="إعداد كوادر قادرة على..." required>{{ old('goals', $major->goals ?? '') }}</textarea>
          </div>
          <div class="field-group">
            <label for="progQualifications">مؤهلات يجب أن يمتلكها الطالب</label>
            <textarea id="progQualifications" name="qualifications" placeholder="تفكير منطقي وحل مشكلات، ..." required>{{ old('qualifications', $major->qualifications ?? '') }}</textarea>
          </div>
        </section>

        <section class="admin-panel" id="sectionSkills">
          <div class="form-section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/>
            </svg>
            المهارات والتعليم الأساسي
          </div>
          <p class="field-hint skills-intro">هذه المهارات بتظهر كبطاقات مفصّلة بصفحة التخصص للطالب.</p>

          <div class="skills-repeater" id="skillsRepeater"></div>
          <button type="button" class="add-skill-btn" id="addSkillBtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M12 5v14M5 12h14"/>
            </svg>
            إضافة مهارة
          </button>

          <div class="journey-section">
            <div class="journey-section-head">
              <div>
                <h3>مسارك بعد الالتحاق بالتخصص</h3>
                <p class="field-hint">أضف وصفاً مختصراً للمراحل التي يمر بها الطالب منذ التحاقه بالتخصص وحتى التخرج وسوق العمل.</p>
              </div>
            </div>
            <div class="journey-repeater" id="journeyRepeater"></div>
            <button type="button" class="add-skill-btn" id="addJourneyBtn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M12 5v14M5 12h14"/>
              </svg>
              إضافة مرحلة
            </button>
          </div>

          <div class="journey-section">
            <div class="journey-section-head">
              <div>
                <h3>فرص العمل بعد التخرج</h3>
                <p class="field-hint">أضف الوظائف والفرص المهنية المتاحة لخريجي هذا التخصص، مع وصف مختصر لكل فرصة.</p>
              </div>
            </div>
            <div class="skills-repeater" id="careerOppsRepeater"></div>
            <button type="button" class="add-skill-btn" id="addCareerOppBtn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M12 5v14M5 12h14"/>
              </svg>
              إضافة فرصة عمل
            </button>
          </div>
        </section>

        <section class="ai-panel" id="sectionAi">
          <div class="ai-panel-head">
            <div class="title-group">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2a5 5 0 0 0-5 5c0 2 1 3 1 5v2h8v-2c0-2 1-3 1-5a5 5 0 0 0-5-5z"/>
                <path d="M9 21h6M10 18h4"/>
              </svg>
              <h3>التوافق الذكي (AI Matching)</h3>
            </div>
            <span class="ai-panel-badge">مُعزز بالذكاء الاصطناعي</span>
          </div>
          <p class="ai-panel-hint">هذه البيانات بتُستخدم لمطابقة الطلاب الأنسب لهذا البرنامج. كن دقيقة قدر الإمكان.</p>
          <div class="ai-panel-grid">
            <div class="ai-tag-box">
              <label>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="9"/>
                  <circle cx="12" cy="12" r="4"/>
                  <circle cx="12" cy="12" r="0.5" fill="currentColor"/>
                </svg>
                المهارات المستهدفة
              </label>
              <p class="tag-desc">المهارات التي يطوّرها البرنامج بالطالب.</p>
              <div class="tag-chips" id="skillTags"></div>
              <div class="tag-input-row">
                <input type="text" id="skillTagInput" placeholder="مثال: التفكير التحليلي">
                <button type="button" class="tag-add-btn" data-target="skillTags" data-input="skillTagInput">إضافة</button>
              </div>
            </div>
            <div class="ai-tag-box">
              <label>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 7h-3V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1z"/>
                </svg>
                المسارات المهنية (سوق العمل)
              </label>
              <p class="tag-desc">الوظائف المتوقعة لخريجي هذا البرنامج.</p>
              <div class="tag-chips" id="careerTags"></div>
              <div class="tag-input-row">
                <input type="text" id="careerTagInput" placeholder="مثال: مهندس بيانات">
                <button type="button" class="tag-add-btn" data-target="careerTags" data-input="careerTagInput">إضافة</button>
              </div>
            </div>
          </div>
        </section>

        <div class="form-actions">
          <button type="submit" class="btn-save-primary" id="saveBtn">
            <span id="saveBtnLabel">{{ isset($major) ? 'حفظ التعديلات' : 'نشر البرنامج' }}</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M5 12h14M13 5l7 7-7 7"/>
            </svg>
          </button>
          <button type="button" class="btn-cancel-outline" id="draftBtn">حفظ كمسودة</button>
          <a href="{{ route('university.majors') }}" class="btn-cancel-outline">إلغاء</a>
        </div>

      </form>
    </div>

  </main>
</div>

<div class="cd-modal-overlay" id="cdModalOverlay">
  <div class="cd-modal filter-modal" role="dialog" aria-modal="true" style="max-width:520px;">

    <div class="filter-modal-header">
      <h3 id="cdModalTitle">
        <span class="header-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        </span>
        اختيار الكلية والعمادة
      </h3>
    </div>

    <div class="filter-modal-body">
      <div class="cascade-fields" id="cdCascadeFields">

        @if($universityHasColleges)
        <div class="cascade-step" id="cdCollegeField">
          <span class="cascade-step-num">1</span>
          <div class="cascade-step-body">
            <label for="cdCollegeSelect">الكلية</label>
            <select id="cdCollegeSelect">
              <option value="">-- اختر الكلية --</option>
            </select>
          </div>
        </div>
        @endif

        <div class="cascade-step is-disabled" id="stepCdDeanship">
          <span class="cascade-step-num">2</span>
          <div class="cascade-step-body">
            <label for="cdDeanshipSelect">العمادة</label>
            <select id="cdDeanshipSelect" disabled>
              <option value="">-- اختاري الكلية أولاً --</option>
            </select>
          </div>
        </div>

      </div>

      <p class="cascade-hint" id="cdStructureHint"></p>
    </div>

    <div class="cd-modal-actions">
      <button type="button" class="btn-save-primary" id="cdConfirmBtn" disabled>متابعة</button>
    </div>
  </div>
</div>

<div class="app-modal-overlay" id="appModalOverlay">
  <div class="app-modal" role="dialog" aria-modal="true">
    <div class="app-modal-icon" id="appModalIcon"></div>
    <h3 id="appModalTitle"></h3>
    <p id="appModalMsg"></p>
    <div class="app-modal-actions" id="appModalActions"></div>
  </div>
</div>
<div class="app-modal-overlay" id="planReviewModalOverlay">
  <div class="app-modal" role="dialog" aria-modal="true" style="max-width:860px; width:95%; max-height:85vh; overflow-y:auto; text-align:right;">
    <button type="button" class="cd-change-btn" id="closePlanReviewModal" style="position:absolute; top:16px; left:16px;">إغلاق</button>

    <div class="plan-review-head">
      <div>
        <h4>مراجعة الخطة المستخرجة</h4>
        <p>راجعي السنوات والمقررات، وعدّلي أي شي قبل التأكيد النهائي.</p>
      </div>
      <span class="plan-stat" id="aiPlanStat"></span>
    </div>

    <div id="aiPlanReviewContent"></div>

    <div class="plan-error" id="planReviewError" hidden></div>

    <button type="button" class="plan-action-btn" id="confirmAiPlanBtn" style="margin-top:16px;">
      تأكيد وحفظ الخطة
    </button>
  </div>
</div>
<script>
    window.NextStepRoutes = window.NextStepRoutes || {};

    window.NextStepRoutes.programsList =
        "{{ route('university.majors') }}";

    window.NextStepRoutes.programsStore =
        "{{ route('university.majors.store') }}";

    window.NextStepRoutes.programsUpdate =
        "{{ isset($major) ? route('university.majors.update', $major->id) : '' }}";

    window.NextStepRoutes.studyPlanPreview =
        "{{ route('university.study-plans.preview') }}";
    window.NextStepRoutes.studyPlanManual =
        "{{ route('university.study-plans.manual') }}";
    window.NextStepRoutes.studyPlanConfirm =
        "{{ route('university.study-plans.confirm-json', ['studyPlan' => '__PLAN_ID__']) }}";

    window.NextStepRoutes.csrfToken =
        "{{ csrf_token() }}";
</script>

@php
    $editingMajorData = isset($major) ? [
        'id' => $major->id,
        'faculty_id' => $major->faculty_id,
        'deanship_id' => $major->deanship_id,
        'title' => $major->title ?? $major->name,
        'degree' => $major->degree,
        'duration_years' => $major->duration_years,
        'track_ids' => $major->track_ids ?? [],
        'min_high_school_score' => $major->min_high_school_score,
        'admission_rate' => $major->admission_rate,
        'credit_hour_fee' => $major->credit_hour_fee,
        'total_credit_hours' => $major->total_credit_hours,
        'description' => $major->description,
        'goals' => $major->goals,
        'qualifications' => $major->qualifications,
        'skills' => $major->skills ?? [],
        'target_skills' => $major->target_skills ?? [],
        'journey' => $major->journey ?? [],
        'career_paths' => $major->career_paths ?? [],
        'career_opportunities' => $major->career_opportunities ?? [],
        'study_plans' => $studyPlans->map(fn ($plan) => [
          'id' => $plan->id,
          'academic_year' => $plan->academic_year,
          'status' => $plan->status,
          'input_method' => $plan->input_method,
          'total_credit_hours' => $plan->total_credit_hours,
          'source_pdf_original_name' => $plan->source_pdf_original_name,
        ])->values(),
        'study_plan' => $currentStudyPlan ? [
            'id' => $currentStudyPlan->id,
            'academic_year' => $currentStudyPlan->academic_year,
            'input_method' => $currentStudyPlan->input_method,
            'status' => $currentStudyPlan->status,
            'total_credit_hours' => $currentStudyPlan->total_credit_hours,
            'years' => data_get($currentStudyPlan->raw_extracted_data, 'data.years', []),
        ] : null,
    ] : null;

@endphp



<script>
   window.NextStepData = {
faculties: @json($faculties),
deanships: @json($deanships),
universityHasColleges: @json($universityHasColleges),
isCollege: @json($isCollege),
isUniversity: @json($isUniversity),
editingMajor: @json($editingMajorData)
};
</script>




<!-- ========================================================= -->
<!-- 1) عدّلي سطر programsUpdate فقط داخل بلوك الـ routes هذا:   -->
<!-- ========================================================= -->
<script>
    window.NextStepRoutes = window.NextStepRoutes || {};

    window.NextStepRoutes.programsList =
        "{{ route('university.majors') }}";

    window.NextStepRoutes.programsStore =
        "{{ route('university.majors.store') }}";

    {{-- ✅ الإصلاح الأهم: نبني رابط التحديث بـ placeholder دايمًا،
         بدل ما يعتمد على isset($major). هيك أي مساق يتحفظ تلقائيًا
         بالخلفية (auto-save) أثناء رفع الخطة، بيصير عنده رابط تحديث
         صحيح لما نوصل لـ "نشر البرنامج"، حتى لو أصلاً كانت صفحة
         "إضافة برنامج جديد". --}}
    window.NextStepRoutes.programsUpdate =
        "{{ route('university.majors.update', ['major' => '__MAJOR_ID__']) }}";

    window.NextStepRoutes.studyPlanPreview =
        "{{ route('university.study-plans.preview') }}";
    window.NextStepRoutes.studyPlanManual =
        "{{ route('university.study-plans.manual') }}";
    window.NextStepRoutes.studyPlanConfirm =
        "{{ route('university.study-plans.confirm-json', ['studyPlan' => '__PLAN_ID__']) }}";

    window.NextStepRoutes.csrfToken =
        "{{ csrf_token() }}";
</script>


<!-- ========================================================= -->
<!-- 2) داخل سكربت DOMContentLoaded الرئيسي، هاي كل التعديلات:   -->
<!-- ========================================================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  try {

const IS_COLLEGE = window.NextStepData.isCollege;
const IS_UNIVERSITY = window.NextStepData.universityHasColleges;

const editingMajor = window.NextStepData.editingMajor;
const isEditing = !!editingMajor;

  const programForm = document.getElementById('programForm');
  const saveBtn = document.getElementById('saveBtn');
  const draftBtn = document.getElementById('draftBtn');
  const skillsRepeater = document.getElementById('skillsRepeater');
  const addSkillBtn = document.getElementById('addSkillBtn');

  const appModalOverlay = document.getElementById('appModalOverlay');
  const appModalIcon = document.getElementById('appModalIcon');
  const appModalTitle = document.getElementById('appModalTitle');
  const appModalMsg = document.getElementById('appModalMsg');
  const appModalActions = document.getElementById('appModalActions');

  function openModal({ type = 'success', title, message, confirmText = 'تمام', cancelText = 'إلغاء', onConfirm = null }) {
    appModalIcon.className = `app-modal-icon ${type}`;
    appModalIcon.textContent = type === 'success' ? '✓' : type === 'error' ? '!' : '?';
    appModalTitle.textContent = title;
    appModalMsg.textContent = message;
    appModalActions.innerHTML = '';

    if (onConfirm) {
      const cancelBtn = document.createElement('button');
      cancelBtn.type = 'button';
      cancelBtn.className = 'app-modal-btn-outline';
      cancelBtn.textContent = cancelText;
      cancelBtn.addEventListener('click', closeModal);

      const confirmBtn = document.createElement('button');
      confirmBtn.type = 'button';
      confirmBtn.className = `app-modal-btn-primary ${type === 'error' ? 'danger' : ''}`;
      confirmBtn.textContent = confirmText;
      confirmBtn.addEventListener('click', () => { closeModal(); onConfirm(); });

      appModalActions.appendChild(cancelBtn);
      appModalActions.appendChild(confirmBtn);
    } else {
      const okBtn = document.createElement('button');
      okBtn.type = 'button';
      okBtn.className = 'app-modal-btn-primary';
      okBtn.textContent = confirmText;
      okBtn.addEventListener('click', closeModal);
      appModalActions.appendChild(okBtn);
    }

    appModalOverlay.classList.add('is-open');
  }

  // ✅ إصلاح: كانت الدالة معرّفة مرتين، حذفنا النسخة المكرّرة
  function closeModal() {
    appModalOverlay.classList.remove('is-open');
  }

  appModalOverlay.addEventListener('click', e => { if (e.target === appModalOverlay) closeModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && appModalOverlay.classList.contains('is-open')) closeModal(); });

  // ===== مودال مراجعة خطة AI =====
  const planReviewModalOverlay = document.getElementById('planReviewModalOverlay');

  function openPlanReviewModal() {
    planReviewModalOverlay.classList.add('is-open');
  }

  function closePlanReviewModal() {
    planReviewModalOverlay.classList.remove('is-open');
  }

  document.getElementById('closePlanReviewModal').addEventListener('click', closePlanReviewModal);

  planReviewModalOverlay.addEventListener('click', e => {
    if (e.target === planReviewModalOverlay) closePlanReviewModal();
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && planReviewModalOverlay.classList.contains('is-open')) {
      closePlanReviewModal();
    }
  });
  // ===== نهاية الإضافة =====

  document.querySelectorAll('.stepper-item').forEach(item => {
    item.addEventListener('click', () => {
      const target = document.getElementById(item.dataset.target);
      if (!target) return;
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  const sections = [
    document.getElementById('sectionBasic'),
    document.getElementById('sectionPlan'),
    document.getElementById('sectionContent'),
    document.getElementById('sectionSkills'),
    document.getElementById('sectionAi')
  ];
  const stepperItems = document.querySelectorAll('.stepper-item');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const id = entry.target.id;
      stepperItems.forEach(item => {
        item.classList.toggle('active', item.dataset.target === id);
      });
    });
  }, { threshold: 0.25 });

  sections.forEach(section => { if (section) observer.observe(section); });

const facultiesCache = window.NextStepData.faculties;
const deanshipsCache = window.NextStepData.deanships;

  const cdModalOverlay = document.getElementById('cdModalOverlay');
  const cdModalTitle = document.getElementById('cdModalTitle');
  const cdCollegeField = document.getElementById('cdCollegeField');
  const stepCdDeanship = document.getElementById('stepCdDeanship');
  const cdCollegeSelect = document.getElementById('cdCollegeSelect');
  const cdDeanshipSelect = document.getElementById('cdDeanshipSelect');
  const cdConfirmBtn = document.getElementById('cdConfirmBtn');
  const cdChangeBtn = document.getElementById('cdChangeBtn');
  const cdStructureHint = document.getElementById('cdStructureHint');
  const progCollegeInput = document.getElementById('progCollege');
  const progDeanshipInput = document.getElementById('progDeanship');
  const cdDisplayEmpty = document.getElementById('cdDisplayEmpty');
  const cdDisplayFilled = document.getElementById('cdDisplayFilled');
  const cdCollegeName = document.getElementById('cdCollegeName');
  const cdDeanshipName = document.getElementById('cdDeanshipName');

  function setStepNumber(stepEl, num) {
    const numEl = stepEl.querySelector('.cascade-step-num');
    if (numEl) numEl.textContent = num;
  }

  function syncCdStepClasses() {
       if (IS_UNIVERSITY) {
      cdCollegeField.classList.toggle('is-complete', !!cdCollegeSelect.value);
    }
    stepCdDeanship.classList.toggle('is-complete', !!cdDeanshipSelect.value);
  }

  function getAvailableDeanships() {
    return IS_UNIVERSITY
      ? deanshipsCache.filter(d => d.college_id !== null)
      : deanshipsCache.filter(d => d.college_id === null);
  }

  function setupUniversityStructureUI() {
   if (IS_UNIVERSITY){
      cdModalTitle.textContent = 'اختيار الكلية والعمادة';
      cdStructureHint.textContent = 'اختاري الكلية أولاً، ثم اختاري العمادة التابعة لها.';
      setStepNumber(cdCollegeField, '1');
      setStepNumber(stepCdDeanship, '2');
      stepCdDeanship.classList.add('is-disabled');
      facultiesCache.forEach(faculty => {
    const opt = document.createElement('option');
    opt.value = faculty.id;
    opt.textContent = faculty.name;
    cdCollegeSelect.appendChild(opt);
});
      cdDeanshipSelect.innerHTML = '<option value="">-- اختاري الكلية أولاً --</option>';
      cdDeanshipSelect.disabled = true;
    } else {
      cdModalTitle.textContent = 'اختيار العمادة';
      cdStructureHint.textContent =
      'هذه المؤسسة لا تستخدم مستوى الكليات، لذلك يتم ربط التخصص بالعمادة مباشرة.';
       setStepNumber(stepCdDeanship, '1');
       stepCdDeanship.classList.remove('is-disabled');
       cdDeanshipSelect.innerHTML = '<option value="">-- اختر العمادة --</option>';
       getAvailableDeanships().forEach(deanship => {
        const opt = document.createElement('option');
        opt.value = deanship.id;
        opt.textContent = deanship.name;
        cdDeanshipSelect.appendChild(opt);
      });
      cdDeanshipSelect.disabled = false;
    }
  }

function fillDeanshipOptions(collegeId) {
    cdDeanshipSelect.innerHTML = '';
    stepCdDeanship.classList.remove('is-complete');

    if (!IS_UNIVERSITY) {
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- اختر العمادة --';
        cdDeanshipSelect.appendChild(placeholder);

        getAvailableDeanships().forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = d.name;
            cdDeanshipSelect.appendChild(opt);
        });

        cdDeanshipSelect.disabled = false;
        stepCdDeanship.classList.remove('is-disabled');
        return;
    }

    const related = deanshipsCache.filter(
        d => d.college_id === Number(collegeId)
    );

    if (!collegeId || !related.length) {
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = collegeId
            ? 'لا توجد عمادات مرتبطة بهذه الكلية'
            : '-- اختاري الكلية أولاً --';

        cdDeanshipSelect.appendChild(opt);
        cdDeanshipSelect.disabled = true;
        stepCdDeanship.classList.add('is-disabled');
        return;
    }

    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = '-- اختر العمادة --';
    cdDeanshipSelect.appendChild(placeholder);

    related.forEach(d => {
        const opt = document.createElement('option');
        opt.value = d.id;
        opt.textContent = d.name;
        cdDeanshipSelect.appendChild(opt);
    });

    cdDeanshipSelect.disabled = false;
    stepCdDeanship.classList.remove('is-disabled');
}

function updateCdConfirmState() {
  cdConfirmBtn.disabled = IS_UNIVERSITY
    ? !(cdCollegeSelect.value && cdDeanshipSelect.value)
    : !cdDeanshipSelect.value;
}
  if (cdCollegeSelect) {
    cdCollegeSelect.addEventListener('change', () => {
      cdCollegeField.classList.toggle('is-complete', !!cdCollegeSelect.value);
      fillDeanshipOptions(cdCollegeSelect.value);
      updateCdConfirmState();
    });
  }

  cdDeanshipSelect.addEventListener('change', () => {
    stepCdDeanship.classList.toggle('is-complete', !!cdDeanshipSelect.value);
    updateCdConfirmState();
  });

  function openCdModal() { cdModalOverlay.classList.add('is-open'); }
  function closeCdModal() { cdModalOverlay.classList.remove('is-open'); }
function renderCdDisplay() {
    const deanshipId = progDeanshipInput.value;

    if (!deanshipId) {
        cdDisplayEmpty.hidden = false;
        cdDisplayFilled.hidden = true;
        return;
    }

    const deanship = deanshipsCache.find(
        d => d.id === Number(deanshipId)
    );

    if (!deanship) {
        cdDisplayEmpty.hidden = false;
        cdDisplayFilled.hidden = true;
        return;
    }

    if (IS_UNIVERSITY) {
        const faculty = facultiesCache.find(
            f => f.id === Number(deanship.college_id)
        );

        cdCollegeName.textContent = faculty
            ? faculty.name
            : '—';

        cdDeanshipName.textContent = deanship.name;
    } else {
        cdCollegeName.textContent = '—';
        cdDeanshipName.textContent = deanship.name;
    }

    cdDisplayEmpty.hidden = true;
    cdDisplayFilled.hidden = false;
}


  cdConfirmBtn.addEventListener('click', () => {
   if (IS_UNIVERSITY) {
      if (!cdCollegeSelect.value || !cdDeanshipSelect.value) return;
      progCollegeInput.value = cdCollegeSelect.value;
    } else {
      if (!cdDeanshipSelect.value) return;
      progCollegeInput.value = '';
    }
    progDeanshipInput.value = cdDeanshipSelect.value;
    renderCdDisplay();
    closeCdModal();
  });

  cdChangeBtn.addEventListener('click', () => {
if (IS_UNIVERSITY){
      const currentDeanship = deanshipsCache.find(d => d.id === Number(progDeanshipInput.value));
      cdCollegeSelect.value = progCollegeInput.value || (currentDeanship ? currentDeanship.college_id : '') || '';
      fillDeanshipOptions(cdCollegeSelect.value);
      cdDeanshipSelect.value = progDeanshipInput.value || '';
    } else {
      cdDeanshipSelect.value = progDeanshipInput.value || '';
    }
    syncCdStepClasses();
    updateCdConfirmState();
    openCdModal();
  });

  setupUniversityStructureUI();

  if (editingMajor && IS_UNIVERSITY) {
    const currentDeanship = deanshipsCache.find(d => d.id === Number(editingMajor.deanship_id));
    if (currentDeanship && currentDeanship.college_id) {
      progCollegeInput.value = editingMajor.faculty_id || currentDeanship.college_id;
    }
  }

  if (!editingMajor) openCdModal();
  renderCdDisplay();

  const journeyRepeater = document.getElementById('journeyRepeater');
  const addJourneyBtn = document.getElementById('addJourneyBtn');

  const journeyStageOptions = [
    { key: 'first_second_year', title: 'السنة الأولى والسنة الثانية' },
    { key: 'third_fourth_year', title: 'السنة الثالثة والرابعة' },
    { key: 'internship', title: 'التدريب العملي' },
    { key: 'graduation_career', title: 'التخرج وسوق العمل' }
  ];

  function getUsedJourneyKeys() {
    return Array.from(journeyRepeater.querySelectorAll('.journey-row'))
      .map(row => row.dataset.key)
      .filter(Boolean);
  }

  function getAvailableJourneyStages(excludeKey = null) {
    const used = getUsedJourneyKeys();
    return journeyStageOptions.filter(stage => stage.key === excludeKey || !used.includes(stage.key));
  }

  function buildJourneySelectOptions(selectedKey) {
    const available = getAvailableJourneyStages(selectedKey);
    return `<option value="">-- اختر المرحلة --</option>` +
      available.map(stage => `
        <option value="${stage.key}" ${stage.key === selectedKey ? 'selected' : ''}>${stage.title}</option>
      `).join('');
  }

  function refreshJourneySelects() {
    journeyRepeater.querySelectorAll('.journey-row').forEach(row => {
      const select = row.querySelector('.journey-title-select');
      const currentKey = row.dataset.key;
      select.innerHTML = buildJourneySelectOptions(currentKey);
    });
  }

  function updateJourneyNumbers() {
    journeyRepeater.querySelectorAll('.journey-row').forEach((row, index) => {
      const number = row.querySelector('.journey-number span');
      if (number) number.textContent = index + 1;
    });
  }

  function updateAddJourneyBtnState() {
    const totalRows = journeyRepeater.querySelectorAll('.journey-row').length;
    addJourneyBtn.disabled = totalRows >= journeyStageOptions.length;
  }

  function addJourneyRow(prefill = null) {
    const totalRows = journeyRepeater.querySelectorAll('.journey-row').length;
    if (totalRows >= journeyStageOptions.length) return;

    const row = document.createElement('div');
    row.className = 'journey-row';
    row.dataset.key = prefill ? prefill.key : '';
    row.innerHTML = `
      <div class="journey-number"><span></span></div>
      <div class="journey-row-fields">
        <div class="field-group">
          <label>المرحلة</label>
          <select class="journey-title-select"></select>
        </div>
        <div class="field-group">
          <label>وصف المرحلة</label>
          <input type="text" class="journey-description" placeholder="اكتب جملة مختصرة تصف هذه المرحلة...">
        </div>
      </div>
      <button type="button" class="skill-remove journey-remove" aria-label="حذف المرحلة">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M18 6L6 18M6 6l12 12"/>
        </svg>
      </button>
    `;

    const select = row.querySelector('.journey-title-select');
    select.addEventListener('change', () => {
      row.dataset.key = select.value;
      refreshJourneySelects();
      updateAddJourneyBtnState();
    });

    if (prefill) {
      row.querySelector('.journey-description').value = prefill.description || '';
    }

    row.querySelector('.journey-remove').addEventListener('click', () => {
      row.remove();
      refreshJourneySelects();
      updateJourneyNumbers();
      updateAddJourneyBtnState();
    });

    journeyRepeater.appendChild(row);
    refreshJourneySelects();
    updateJourneyNumbers();
    updateAddJourneyBtnState();
  }

  function collectJourney() {
    return Array.from(journeyRepeater.querySelectorAll('.journey-row'))
      .map(row => {
        const stage = journeyStageOptions.find(s => s.key === row.dataset.key);
        return {
          key: row.dataset.key,
          title: stage ? stage.title : '',
          description: row.querySelector('.journey-description').value.trim()
        };
      })
      .filter(stage => stage.key !== '');
  }

  addJourneyBtn.addEventListener('click', () => addJourneyRow());
  updateAddJourneyBtnState();

  function addSkillRow(prefill = null) {
    const row = document.createElement('div');
    row.className = 'skill-row';
    row.innerHTML = `
      <div class="field-group">
        <label>عنوان المهارة</label>
        <input type="text" class="skill-title" placeholder="مثال: حل المشكلات">
      </div>
      <div class="field-group">
        <label>وصف المهارة</label>
        <input type="text" class="skill-desc" placeholder="وصف مختصر للمهارة...">
      </div>
      <button type="button" class="skill-remove" aria-label="حذف المهارة">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M18 6L6 18M6 6l12 12"/>
        </svg>
      </button>
    `;
    if (prefill) {
      row.querySelector('.skill-title').value = prefill.title || '';
      row.querySelector('.skill-desc').value = prefill.description || '';
    }
    row.querySelector('.skill-remove').addEventListener('click', () => row.remove());
    skillsRepeater.appendChild(row);
  }

  addSkillBtn.addEventListener('click', () => addSkillRow());

  const careerOppsRepeater = document.getElementById('careerOppsRepeater');
  const addCareerOppBtn = document.getElementById('addCareerOppBtn');

  function addCareerOppRow(prefill = null) {
    const row = document.createElement('div');
    row.className = 'skill-row';
    row.innerHTML = `
      <div class="field-group">
        <label>المسمى الوظيفي</label>
        <input type="text" class="career-opp-title" placeholder="مثال: مهندس برمجيات">
      </div>
      <div class="field-group">
        <label>وصف الفرصة</label>
        <input type="text" class="career-opp-desc" placeholder="وصف مختصر لطبيعة العمل والمهام...">
      </div>
      <button type="button" class="skill-remove" aria-label="حذف فرصة العمل">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M18 6L6 18M6 6l12 12"/>
        </svg>
      </button>
    `;
    if (prefill) {
      row.querySelector('.career-opp-title').value = prefill.title || '';
      row.querySelector('.career-opp-desc').value = prefill.description || '';
    }
    row.querySelector('.skill-remove').addEventListener('click', () => row.remove());
    careerOppsRepeater.appendChild(row);
  }

  addCareerOppBtn.addEventListener('click', () => addCareerOppRow());

  function collectCareerOpportunities() {
    return Array.from(careerOppsRepeater.querySelectorAll('.skill-row'))
      .map(row => ({
        title: row.querySelector('.career-opp-title').value.trim(),
        description: row.querySelector('.career-opp-desc').value.trim()
      }))
      .filter(opp => opp.title !== '');
  }

  function addTag(containerId, value) {
    const val = value.trim();
    if (!val) return;
    const container = document.getElementById(containerId);
    const chip = document.createElement('span');
    chip.className = 'tag-chip';
    const text = document.createElement('span');
    text.textContent = val;
    const button = document.createElement('button');
    button.type = 'button';
    button.setAttribute('aria-label', 'حذف');
    button.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M18 6L6 18M6 6l12 12"/>
      </svg>
    `;
    button.addEventListener('click', () => chip.remove());
    chip.appendChild(text);
    chip.appendChild(button);
    container.appendChild(chip);
  }

  document.querySelectorAll('.tag-add-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.input);
      addTag(btn.dataset.target, input.value);
      input.value = '';
      input.focus();
    });
  });

  ['skillTagInput', 'careerTagInput'].forEach(inputId => {
    const input = document.getElementById(inputId);
    input.addEventListener('keydown', e => {
      if (e.key !== 'Enter') return;
      e.preventDefault();
      const targetId = inputId === 'skillTagInput' ? 'skillTags' : 'careerTags';
      addTag(targetId, input.value);
      input.value = '';
    });
  });

  function collectTags(containerId) {
    return Array.from(document.getElementById(containerId).querySelectorAll('.tag-chip'))
      .map(chip => chip.querySelector('span').textContent.trim());
  }

  const studyTracks = [
    { id: 1, name: "علمي" },
    { id: 2, name: "أدبي" },
    { id: 3, name: "شرعي" },
    { id: 4, name: "صناعي" },
    { id: 5, name: "ريادي" },
  ];

  let selectedTrackIds = editingMajor ? (editingMajor.track_ids || []) : [];

  const trackControl = document.getElementById('trackMultiSelectControl');
  const trackList = document.getElementById('trackMultiSelectList');
  const trackTagsWrap = document.getElementById('trackSelectedTags');
  const trackHiddenInput = document.getElementById('progTracks');

  function renderTrackList() {
    trackList.innerHTML = studyTracks
      .map(track => `
        <li class="multi-select-item" data-id="${track.id}">
          <input type="checkbox" ${selectedTrackIds.includes(track.id) ? 'checked' : ''}>
          <span>${track.name}</span>
        </li>
      `)
      .join('');
  }

  function renderSelectedTracks() {
    if (selectedTrackIds.length === 0) {
      trackTagsWrap.innerHTML = `<span class="multi-select-placeholder">اختر فرع أو أكثر...</span>`;
    } else {
      trackTagsWrap.innerHTML = selectedTrackIds
        .map(id => {
          const track = studyTracks.find(t => t.id === id);
          if (!track) return '';
          return `
            <span class="multi-select-tag" data-id="${id}">
              ${track.name}
              <button type="button" class="track-tag-remove" data-id="${id}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                  <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
              </button>
            </span>
          `;
        })
        .join('');
    }
    trackHiddenInput.value = JSON.stringify(selectedTrackIds);
  }

  function toggleTrack(id) {
    if (selectedTrackIds.includes(id)) {
      selectedTrackIds = selectedTrackIds.filter(t => t !== id);
    } else {
      selectedTrackIds.push(id);
    }
    renderTrackList();
    renderSelectedTracks();
  }

  trackControl.addEventListener('click', () => {
    trackList.hidden = !trackList.hidden;
    if (!trackList.hidden) renderTrackList();
  });

  trackList.addEventListener('click', e => {
    const item = e.target.closest('.multi-select-item');
    if (item) toggleTrack(Number(item.dataset.id));
  });

  trackTagsWrap.addEventListener('click', e => {
    const btn = e.target.closest('.track-tag-remove');
    if (btn) {
      e.stopPropagation();
      toggleTrack(Number(btn.dataset.id));
    }
  });

  document.addEventListener('click', e => {
    const wrap = document.getElementById('trackMultiSelectWrap');
    if (wrap && !wrap.contains(e.target)) {
      trackList.hidden = true;
    }
  });

  renderSelectedTracks();

  const studyPlanFile = document.getElementById('studyPlanFile');
  const studyPlanFileRow = document.getElementById('studyPlanFileRow');
  const studyPlanFileName = document.getElementById('studyPlanFileName');
  const studyPlanFileSize = document.getElementById('studyPlanFileSize');
  const removeStudyPlan = document.getElementById('removeStudyPlan');

  const PLAN_MAX_SIZE = 20 * 1024 * 1024;

  function formatPlanFileSize(bytes) {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
  }

  function clearStudyPlan() {
    studyPlanFile.value = '';
    studyPlanFileRow.hidden = true;
  }

  studyPlanFile.addEventListener('change', () => {
    const file = studyPlanFile.files[0];
    if (!file) return;

    const extension = file.name.split('.').pop().toLowerCase();
    if (extension !== 'pdf') {
      clearStudyPlan();
      openModal({
        type: 'error',
        title: 'نوع الملف غير مدعوم',
        message: 'الخطة الدراسية هون لازم تكون PDF فقط.'
      });
      return;
    }
    if (file.size > PLAN_MAX_SIZE) {
      clearStudyPlan();
      openModal({
        type: 'error',
        title: 'الملف كبير جداً',
        message: 'الحد الأقصى لحجم الخطة الدراسية هو 20 ميجابايت.'
      });
      return;
    }

    studyPlanFileName.textContent = file.name;
    studyPlanFileSize.textContent = formatPlanFileSize(file.size);
    studyPlanFileRow.hidden = false;
  });

  removeStudyPlan.addEventListener('click', clearStudyPlan);

  const manualPlanRepeater = document.getElementById('manualPlanRepeater');
  const aiPlanReviewContent = document.getElementById('aiPlanReviewContent');
  const planError = document.getElementById('planError');
  const manualPlanPanel = document.getElementById('manualPlanPanel');
  const aiPlanPanel = document.getElementById('aiPlanPanel');
  const planEntryTools = document.getElementById('planEntryTools');
  const studyPlanYearSelect = document.getElementById('studyPlanYearSelect');
  const newStudyPlanYearField = document.getElementById('newStudyPlanYearField');
  const newStudyPlanYearInput = document.getElementById('newStudyPlanAcademicYear');
  const savedStudyPlanBox = document.getElementById('savedStudyPlanBox');
  const savedStudyPlanTitle = document.getElementById('savedStudyPlanTitle');
  const savedStudyPlanStatus = document.getElementById('savedStudyPlanStatus');
  const savedStudyPlanMethod = document.getElementById('savedStudyPlanMethod');
  const savedStudyPlanHours = document.getElementById('savedStudyPlanHours');
  const resumePlanReviewBtn = document.getElementById('resumePlanReviewBtn');
  let savedMajorId = editingMajor?.id || null;
  let planMethod = editingMajor?.study_plan?.input_method || 'manual';
  let pendingPlanId = null;
  let manualPlanDirty = false;
  let savedStudyPlans = Array.isArray(editingMajor?.study_plans)
    ? editingMajor.study_plans.map(plan => ({ ...plan }))
    : [];
  let pendingPlanReviewAvailable = false;

  // ✅ إصلاح: نخزّن آخر نسخة من سنوات الخطة اللي تعاملنا معها بهالجلسة
  // (سواء جاية من استخراج AI أو من تأكيد سابق)، حتى لو ضغطتي
  // "استخراج ومراجعة" تاني بدون رفع ملف جديد، تنعرض آخر نسخة محدّثة
  // مش النسخة القديمة اللي كانت محمّلة وقت فتح الصفحة.
  let currentStudyPlanYears = editingMajor?.study_plan?.years || [];

  function escapePlanHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    }[char]));
  }

  function normalizePlanYears(years) {
    return (Array.isArray(years) ? years : []).map((year, yearIndex) => ({
      year_number: Number(year.year_number || year.year || yearIndex + 1),
      semesters: (year.semesters || []).map((semester, semesterIndex) => ({
        semester_number: Number(semester.semester_number || semester.semester || semesterIndex + 1),
        courses: (semester.courses || []).map(course => {
          const rawHours = course.credit_hours;
          const hours = typeof rawHours === 'object'
            ? (rawHours?.total || 0)
            : (rawHours || course.credits || 0);
          return {
            course_code: course.course_code || course.code || '',
            course_name_ar: course.course_name_ar || course.name_ar || course.name || '',
            credit_hours: Number(hours),
            prerequisites: Array.isArray(course.prerequisites)
              ? course.prerequisites.map(item => typeof item === 'object'
                ? (item.code || item.course_code || '') : item)
              : []
          };
        })
      }))
    }));
  }

  let manualYears = normalizePlanYears(editingMajor?.study_plan?.years);
  if (!manualYears.length) manualYears = [{ year_number: 1, semesters: [] }];

  function showPlanError(message) {
    planError.textContent = message || '';
    planError.hidden = !message;
  }

  function renderPlanEditor(container, years) {
    container.innerHTML = years.map((year, yearIndex) => `
      <div class="plan-year-card" data-year-index="${yearIndex}">
        <div class="plan-year-head">
          <h4>السنة الدراسية</h4>
          <input class="plan-year-number" type="number" min="1" max="10"
                 value="${Number(year.year_number) || yearIndex + 1}" aria-label="رقم السنة">
          <button type="button" class="plan-remove-btn" data-action="remove-year">حذف السنة</button>
        </div>
        <div class="plan-semesters">
          ${(year.semesters || []).map((semester, semesterIndex) => `
            <div class="plan-semester-card" data-semester-index="${semesterIndex}">
              <div class="plan-semester-head">
                <h5>الفصل ${semesterIndex + 1}</h5>
                <button type="button" class="plan-remove-btn" data-action="remove-semester">حذف الفصل</button>
              </div>
              <div class="plan-courses">
                ${(semester.courses || []).map(course => `
                  <div class="plan-course-row">
                    <div><label>كود المساق</label><input class="plan-course-code" value="${escapePlanHtml(course.course_code)}" placeholder="CS101"></div>
                    <div><label>اسم المساق</label><input class="plan-course-name" value="${escapePlanHtml(course.course_name_ar)}" placeholder="اسم المساق بالعربية"></div>
                    <div><label>الساعات</label><input class="plan-course-hours" type="number" min="1" max="99" value="${Number(course.credit_hours) || ''}"></div>
                    <div><label>المتطلبات السابقة (بفاصلة)</label><input class="plan-course-prereq" value="${escapePlanHtml((course.prerequisites || []).join(', '))}" placeholder="CS100"></div>
                    <button type="button" class="plan-remove-btn" data-action="remove-course">حذف</button>
                  </div>
                `).join('')}
              </div>
              <button type="button" class="plan-action-btn" data-action="add-course">+ إضافة مساق</button>
            </div>
          `).join('')}
        </div>
        <button type="button" class="plan-action-btn" data-action="add-semester">+ إضافة فصل</button>
      </div>
    `).join('');
  }

  function collectPlanYears(container) {
    return Array.from(container.querySelectorAll('.plan-year-card')).map((yearCard, yearIndex) => ({
      year_number: Number(yearCard.querySelector('.plan-year-number').value) || yearIndex + 1,
      semesters: Array.from(yearCard.querySelectorAll('.plan-semester-card')).map((semesterCard, semesterIndex) => ({
        semester_number: semesterIndex + 1,
        courses: Array.from(semesterCard.querySelectorAll('.plan-course-row')).map(row => ({
          course_code: row.querySelector('.plan-course-code').value.trim().toUpperCase(),
          course_name_ar: row.querySelector('.plan-course-name').value.trim(),
          credit_hours: Number(row.querySelector('.plan-course-hours').value) || 0,
          prerequisites: row.querySelector('.plan-course-prereq').value
            .split(',').map(value => value.trim()).filter(Boolean)
        }))
      }))
    }));
  }

  function validatePlanYears(years) {
    if (!years.length) return 'أضف سنة واحدة على الأقل إلى الخطة.';
    for (const year of years) {
      if (!year.semesters.length) return 'كل سنة يجب أن تحتوي على فصل واحد على الأقل.';
      for (const semester of year.semesters) {
        if (!semester.courses.length) return 'لا يمكن حفظ فصل دراسي فارغ.';
        for (const course of semester.courses) {
          if (!course.course_code || !course.course_name_ar || course.credit_hours < 1) {
            return 'أكمل كود المساق واسمه وعدد ساعاته قبل الحفظ.';
          }
        }
      }
    }
    return null;
  }

  function hasManualPlanData() {
    return collectPlanYears(manualPlanRepeater)
      .some(year => year.semesters.some(semester => semester.courses.length));
  }

  function handlePlanAction(event, container) {
    const button = event.target.closest('[data-action]');
    if (!button) return;
    const action = button.dataset.action;
    const yearCard = button.closest('.plan-year-card');
    const semesterCard = button.closest('.plan-semester-card');
    manualPlanDirty = true;

    if (action === 'add-year') {
      const years = collectPlanYears(container);
      years.push({ year_number: years.length + 1, semesters: [] });
      renderPlanEditor(container, years);
    } else if (action === 'remove-year') {
      yearCard.remove();
      renderPlanEditor(container, collectPlanYears(container));
    } else if (action === 'add-semester') {
      const years = collectPlanYears(container);
      const yearIndex = Number(yearCard.dataset.yearIndex);
      years[yearIndex].semesters.push({
        semester_number: years[yearIndex].semesters.length + 1,
        courses: []
      });
      renderPlanEditor(container, years);
    } else if (action === 'remove-semester') {
      semesterCard.remove();
      renderPlanEditor(container, collectPlanYears(container));
    } else if (action === 'add-course') {
      const years = collectPlanYears(container);
      const yearIndex = Number(yearCard.dataset.yearIndex);
      const semesterIndex = Number(semesterCard.dataset.semesterIndex);
      years[yearIndex].semesters[semesterIndex].courses.push({
        course_code: '', course_name_ar: '', credit_hours: 0, prerequisites: []
      });
      renderPlanEditor(container, years);
    } else if (action === 'remove-course') {
      button.closest('.plan-course-row').remove();
    }
  }

  manualPlanRepeater.addEventListener('click', event => handlePlanAction(event, manualPlanRepeater));
  aiPlanReviewContent.addEventListener('click', event => handlePlanAction(event, aiPlanReviewContent));
  manualPlanRepeater.addEventListener('input', () => { manualPlanDirty = true; });

  function setPlanMethod(method) {
    planMethod = method;
    document.querySelectorAll('[data-plan-method]').forEach(button => {
      button.classList.toggle('is-active', button.dataset.planMethod === method);
    });
    manualPlanPanel.hidden = method !== 'manual';
    aiPlanPanel.hidden = method !== 'ai';
    showPlanError('');
  }

  function renderSavedStudyPlan(plan) {
    if (!savedStudyPlanBox || !plan) return;

    const statusLabels = {
      pending: 'بانتظار الاستخراج',
      processing: 'قيد المعالجة',
      extracted: 'مستخرجة بانتظار التأكيد',
      failed: 'فشلت المعالجة',
      confirmed: 'مؤكدة'
    };
    const methodLabels = { ai: 'إدخال بالذكاء الاصطناعي', manual: 'إدخال يدوي' };

    savedStudyPlanTitle.textContent = `توجد خطة دراسية محفوظة لسنة ${plan.academic_year}.`;
    savedStudyPlanStatus.textContent = `الحالة: ${statusLabels[plan.status] || plan.status || 'غير محددة'}`;
    savedStudyPlanMethod.textContent = `الطريقة: ${methodLabels[plan.input_method] || 'غير محددة'}`;
    savedStudyPlanHours.textContent = plan.total_credit_hours
      ? `${plan.total_credit_hours} ساعة معتمدة`
      : '';
    resumePlanReviewBtn.hidden = !pendingPlanReviewAvailable;
    savedStudyPlanBox.hidden = false;
    planEntryTools.hidden = true;
    if (newStudyPlanYearField) newStudyPlanYearField.hidden = true;
  }

  function syncAcademicYearFields(year) {
    document.getElementById('manualPlanAcademicYear').value = year;
    document.getElementById('aiPlanAcademicYear').value = year;
  }

  function selectAcademicPlanYear() {
    if (!studyPlanYearSelect) return;

    const selectedYear = studyPlanYearSelect.value;
    const savedPlan = savedStudyPlans.find(plan => String(plan.academic_year) === selectedYear);

    if (savedPlan) {
      pendingPlanId = null;
      pendingPlanReviewAvailable = false;
      renderSavedStudyPlan(savedPlan);
      return;
    }

    if (savedStudyPlanBox) savedStudyPlanBox.hidden = true;
    planEntryTools.hidden = false;
    newStudyPlanYearField.hidden = selectedYear !== 'new';

    if (selectedYear === 'new') {
      const year = Number(newStudyPlanYearInput.value) || new Date().getFullYear();
      syncAcademicYearFields(year);
      pendingPlanId = null;
      currentStudyPlanYears = [];
      manualYears = [{ year_number: 1, semesters: [] }];
      renderPlanEditor(manualPlanRepeater, manualYears);
      setPlanMethod('manual');
      manualPlanDirty = false;
    }
  }

  function registerSavedStudyPlan(plan, canResumeReview = false) {
    if (!plan) return;

    const academicYear = Number(plan.academic_year);
    if (!academicYear) return;

    const existingIndex = savedStudyPlans.findIndex(item => Number(item.academic_year) === academicYear);
    const savedPlan = {
      id: plan.id,
      academic_year: academicYear,
      status: plan.status,
      input_method: plan.input_method,
      total_credit_hours: plan.total_credit_hours
    };
    pendingPlanReviewAvailable = canResumeReview;

    if (existingIndex >= 0) {
      savedStudyPlans[existingIndex] = savedPlan;
    } else {
      savedStudyPlans.push(savedPlan);
    }

    if (studyPlanYearSelect) {
      let option = Array.from(studyPlanYearSelect.options)
        .find(item => item.value === String(academicYear));
      if (!option) {
        option = new Option(`${academicYear} — خطة محفوظة`, String(academicYear));
        studyPlanYearSelect.insertBefore(option, studyPlanYearSelect.querySelector('option[value="new"]'));
      }
      studyPlanYearSelect.value = String(academicYear);
      renderSavedStudyPlan(savedPlan);
    } else {
      renderSavedStudyPlan(savedPlan);
    }
  }

  resumePlanReviewBtn.addEventListener('click', function () {
    if (pendingPlanId && currentStudyPlanYears.length) {
      renderAiReview({ id: pendingPlanId, years: currentStudyPlanYears });
    }
  });

  if (studyPlanYearSelect) {
    studyPlanYearSelect.addEventListener('change', selectAcademicPlanYear);
    newStudyPlanYearInput.addEventListener('change', function () {
      const year = Number(this.value);
      const matchingPlan = savedStudyPlans.find(plan => Number(plan.academic_year) === year);
      if (matchingPlan) {
        studyPlanYearSelect.value = String(year);
        selectAcademicPlanYear();
        return;
      }
      syncAcademicYearFields(year);
    });
  }

  document.querySelectorAll('[data-plan-method]').forEach(button => {
    button.addEventListener('click', () => setPlanMethod(button.dataset.planMethod));
  });

  function requestPlan(url, options = {}) {
    const headers = {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken,
      ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' })
    };
    return fetch(url, { ...options, headers }).then(async response => {
      const result = await response.json().catch(() => ({}));
      if (!response.ok || result.success === false) {
        const firstError = result.errors ? Object.values(result.errors).flat()[0] : result.message;
        const error = new Error(firstError || 'تعذر حفظ الخطة الدراسية.');
        error.result = result;
        throw error;
      }
      return result;
    });
  }

  // ✅ إصلاح: دالة تحقق مصغّرة للمعلومات الأساسية فقط (بدون الأهداف/المؤهلات)
  // هاي هي اللي لازم تنعبّى قبل رفع الخطة حسب الفلو المطلوب.
 function validateBasicInfo() {
    if (!progDeanshipInput.value || (IS_UNIVERSITY && !progCollegeInput.value)) {
        openModal({
            type: 'error',
            title: IS_UNIVERSITY
                ? 'ما تم اختيار الكلية والعمادة'
                : 'ما تم اختيار العمادة',

            message: IS_UNIVERSITY
                ? 'لازم تختاري الكلية والعمادة قبل رفع الخطة.'
                : 'لازم تختاري العمادة قبل رفع الخطة.',

            confirmText: 'اختيار الآن',

            onConfirm: () => {
                openCdModal();
            }
        });

        return false;
    }

    const requiredFields = [
        document.getElementById('progTitle'),
        document.getElementById('progDegree'),
        document.getElementById('progDuration')
    ];

    for (const field of requiredFields) {
        if (!field.value.trim()) {
            openModal({
                type: 'error',
                title: 'بيانات أساسية غير مكتملة',
                message: 'أكملي اسم التخصص والدرجة العلمية ومدة الدراسة قبل رفع الخطة.'
            });

            field.focus();
            return false;
        }
    }

    return true;
}

  // ✅ إصلاح: validateForm الكامل (للنشر النهائي) بيستدعي validateBasicInfo
  // وبيزيد عليه التحقق من قسم "المحتوى الوصفي".
  function validateForm() {
    if (!validateBasicInfo()) return false;

    const contentFields = [
      document.getElementById('progGoals'),
      document.getElementById('progQualifications')
    ];

    for (const field of contentFields) {
      if (!field.value.trim()) {
        openModal({
          type: 'error',
          title: 'بيانات غير كاملة',
          message: 'تأكد من تعبئة جميع الحقول المطلوبة.'
        });
        field.focus();
        return false;
      }
    }

    return true;
  }

  // ✅ إصلاح: تبني رابط التحديث الفعلي من الـ placeholder + الـ id المحفوظ
  function buildUpdateUrl(majorId) {
    return window.NextStepRoutes.programsUpdate.replace('__MAJOR_ID__', majorId);
  }

  // ✅ إصلاح: ensureMajorSaved بتستخدم validateBasicInfo بدل validateForm الكامل،
  // عشان الحفظ التلقائي بالخلفية (auto-save) يشتغل حتى لو "المحتوى الوصفي"
  // لسا مش معبّى (لأنه حسب الفلو بيتعبّى بعدين).
  async function ensureMajorSaved() {
    if (savedMajorId) return true;

    if (!validateBasicInfo()) return false;

    try {
      const formData = new FormData();
      formData.append('status', 'draft');
      formData.append('name', document.getElementById('progTitle').value.trim());
      formData.append('degree', document.getElementById('progDegree').value);
      formData.append('college_id', progCollegeInput.value || '');
      formData.append('deanship_id', progDeanshipInput.value);
      formData.append('duration_years', document.getElementById('progDuration').value);
      formData.append('track_ids', selectedTrackIds.join(','));
      formData.append('description', document.getElementById('progOverview').value.trim());
      formData.append('goals', document.getElementById('progGoals').value.trim());
      formData.append('qualifications', document.getElementById('progQualifications').value.trim());

      const response = await fetch(window.NextStepRoutes.programsStore, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken
        },
        body: formData
      });
      const result = await response.json();
      if (!result.success) {
        showPlanError(result.message || 'تعذر حفظ بيانات التخصص أولاً.');
        return false;
      }
      savedMajorId = result.data.id;
      return true;
    } catch (error) {
      showPlanError('تعذر حفظ بيانات التخصص: ' + error.message);
      return false;
    }
  }

  // ✅ إصلاح: الحفظ اليدوي صار يعمل auto-save تلقائيًا (نفس منطق AI)
  // بدل ما يطلع رسالة خطأ يطلب من المستخدمة تحفظ يدويًا الأول.
  async function saveManualPlan({ quiet = false } = {}) {
  const button = document.getElementById('saveManualPlanBtn');
  const originalText = button.textContent;

  const saved = await ensureMajorSaved();
  if (!saved) return false;

  const years = collectPlanYears(manualPlanRepeater);
  const validationError = validatePlanYears(years);
  if (validationError) {
    showPlanError(validationError);
    return false;
  }

  // ✅ إصلاح: نضيف مؤشر "جاري الحفظ..." زي زر تأكيد AI بالظبط
  button.disabled = true;
  button.textContent = 'جاري الحفظ...';

  try {
    const result = await requestPlan(window.NextStepRoutes.studyPlanManual, {
      method: 'POST',
      body: JSON.stringify({
        major_id: savedMajorId,
        academic_year: Number(document.getElementById('manualPlanAcademicYear').value),
        years
      })
    });
    manualPlanDirty = false;
    currentStudyPlanYears = years;
    registerSavedStudyPlan(result.study_plan);
    if (!quiet) openModal({ type: 'success', title: 'تم حفظ الخطة', message: result.message });
    return true;
  } catch (error) {
    console.error('saveManualPlan error:', error);
    showPlanError(error.message);
    return false;
  } finally {
    button.disabled = false;
    button.textContent = originalText;
  }
}
  function renderAiReview(plan) {
    const years = normalizePlanYears(plan.years);
    pendingPlanId = plan.id;
    currentStudyPlanYears = years; // ✅ نحدّث النسخة الحالية بالجلسة
    renderPlanEditor(aiPlanReviewContent, years.length ? years : [{ year_number: 1, semesters: [] }]);
    const coursesCount = years.reduce(
      (sum, year) => sum + year.semesters.reduce((value, semester) => value + semester.courses.length, 0), 0
    );
    document.getElementById('aiPlanStat').textContent = `${years.length} سنة · ${coursesCount} مساق`;
    openPlanReviewModal();
  }

  async function extractPlan({ quiet = false } = {}) {
    const saved = await ensureMajorSaved();
    if (!saved) return false;

    const file = studyPlanFile.files[0];

    // حالة 1: فيه ملف جديد مرفوع → استخراج فعلي جديد من الـ AI
    if (file) {
      const formData = new FormData();
      formData.append('major_id', savedMajorId);
      formData.append('academic_year', document.getElementById('aiPlanAcademicYear').value);
      formData.append('file', file);
      try {
        const result = await requestPlan(window.NextStepRoutes.studyPlanPreview, {
          method: 'POST',
          body: formData
        });
        registerSavedStudyPlan(result.study_plan, true);
        renderAiReview(result.study_plan);
        showPlanError('');
        return true;
      } catch (error) {
        if (error.result?.study_plan_id) {
          registerSavedStudyPlan({
            id: error.result.study_plan_id,
            academic_year: Number(document.getElementById('aiPlanAcademicYear').value),
            status: 'failed',
            input_method: 'ai'
          });
          openModal({ type: 'error', title: 'فشل استخراج الخطة', message: error.message });
        } else {
          showPlanError(error.message);
        }
        return false;
      }
    }

    // ✅ إصلاح: حالة 2: ما في ملف جديد، بس فيه خطة موجودة أصلاً (سواء من
    // تحميل الصفحة أو من تأكيد سابق بنفس الجلسة) → بس اعرضيها بدون استخراج جديد
    if (pendingPlanId && currentStudyPlanYears.length) {
      renderAiReview({ id: pendingPlanId, years: currentStudyPlanYears });
      showPlanError('');
      return true;
    }

    // حالة 3: ما في ملف وما في خطة سابقة
    showPlanError('اختاري ملف PDF أولًا.');
    return false;
  }
document.getElementById('addPlanYearBtn').addEventListener('click', () => {
    const years = collectPlanYears(manualPlanRepeater);
    years.push({ year_number: years.length + 1, semesters: [] });
    renderPlanEditor(manualPlanRepeater, years);
    manualPlanDirty = true;
  });
document.getElementById('saveManualPlanBtn').addEventListener('click', () => saveManualPlan());
document.getElementById('extractPlanBtn').addEventListener('click', () => extractPlan());

document.getElementById('confirmAiPlanBtn').addEventListener('click', async () => {
  const button = document.getElementById('confirmAiPlanBtn');
  const planReviewError = document.getElementById('planReviewError');

  function showReviewError(message) {
    planReviewError.textContent = message || '';
    planReviewError.hidden = !message;
  }

  // ✅ إصلاح: بدل ما نوقف بصمت، نطلع رسالة واضحة للمستخدمة
  if (!pendingPlanId) {
    showReviewError('تعذر تحديد الخطة المطلوب تأكيدها. أعيدي فتح المودال من "استخراج ومراجعة".');
    console.error('confirmAiPlanBtn: pendingPlanId is missing', pendingPlanId);
    return;
  }

  const years = collectPlanYears(aiPlanReviewContent);
  const validationError = validatePlanYears(years);

  if (validationError) {
    showReviewError(validationError);
    return;
  }
  showReviewError('');

  // ✅ إصلاح: نضيف نص "جاري الحفظ..." عشان يبين فعلياً إنه في طلب شغال
  const originalText = button.textContent;
  button.disabled = true;
  button.textContent = 'جاري الحفظ...';

  try {
    const result = await requestPlan(
      window.NextStepRoutes.studyPlanConfirm.replace('__PLAN_ID__', pendingPlanId),
      { method: 'POST', body: JSON.stringify({ years }) }
    );
    currentStudyPlanYears = years;
    pendingPlanReviewAvailable = false;
    registerSavedStudyPlan(result.study_plan);
    closePlanReviewModal();
    openModal({
      type: 'success',
      title: 'تم تأكيد الخطة',
      message: result.message || 'تم حفظ المساقات بنجاح. تقدري تكملي بقية بيانات التخصص وتضغطي «نشر» لاحقًا.'
    });
  } catch (error) {
    console.error('confirmAiPlanBtn error:', error);
    showReviewError(error.message || 'حدث خطأ غير متوقع أثناء الحفظ.');
  } finally {
    button.disabled = false;
    button.textContent = originalText;
  }
});

if (studyPlanYearSelect) {
    selectAcademicPlanYear();
} else {
    renderPlanEditor(manualPlanRepeater, manualYears);
    setPlanMethod(planMethod);
}
  async function submitProgram(status, triggerBtn) {
    if (!validateForm()) return;

    triggerBtn.disabled = true;
    const originalContent = triggerBtn.innerHTML;
    triggerBtn.textContent = status === 'draft' ? 'جارٍ الحفظ...' : 'جارٍ النشر...';

    try {
      const formData = new FormData();

      formData.append('status', status);
      formData.append('name', document.getElementById('progTitle').value.trim());
      formData.append('degree', document.getElementById('progDegree').value);
      formData.append('college_id', progCollegeInput.value || '');
      formData.append('deanship_id', progDeanshipInput.value);
      formData.append('duration_years', document.getElementById('progDuration').value);
      formData.append('track_ids', selectedTrackIds.join(','));
      const minScore = document.getElementById('progMinScore').value;
      if (minScore !== '') formData.append('min_high_school_score', minScore);

      const admissionRate = document.getElementById('progAdmissionRate').value;
      if (admissionRate !== '') formData.append('admission_rate', admissionRate);

      const creditFee = document.getElementById('progCreditFee').value;
      if (creditFee !== '') formData.append('credit_hour_fee', creditFee);

      const totalHours = document.getElementById('progTotalHours').value;
      if (totalHours !== '') formData.append('total_credit_hours', totalHours);

      formData.append('description', document.getElementById('progOverview').value.trim());
      formData.append('goals', document.getElementById('progGoals').value.trim());
      formData.append('qualifications', document.getElementById('progQualifications').value.trim());

      const skills = Array.from(skillsRepeater.querySelectorAll('.skill-row'))
        .map(row => ({
          title: row.querySelector('.skill-title').value.trim(),
          description: row.querySelector('.skill-desc').value.trim()
        }))
        .filter(skill => skill.title !== '');

      skills.forEach((skill, index) => {
        formData.append(`skills[${index}][title]`, skill.title);
        formData.append(`skills[${index}][description]`, skill.description);
      });

      collectTags('skillTags').forEach((skill, index) => {
        formData.append(`target_skills[${index}]`, skill);
      });

      collectJourney().forEach((stage, index) => {
        formData.append(`journey[${index}][key]`, stage.key);
        formData.append(`journey[${index}][title]`, stage.title);
        formData.append(`journey[${index}][description]`, stage.description);
      });

      collectTags('careerTags').forEach((career, index) => {
        formData.append(`career_paths[${index}]`, career);
      });

      collectCareerOpportunities().forEach((opp, index) => {
        formData.append(`career_opportunities[${index}][title]`, opp.title);
        formData.append(`career_opportunities[${index}][description]`, opp.description);
      });

      const isEditing = !!savedMajorId;
      let url = window.NextStepRoutes.programsStore;

      if (isEditing) {
        formData.append('_method', 'PUT');
        // ✅ إصلاح: نبني رابط التحديث ديناميكيًا بالـ id المحفوظ فعليًا
        // (يشتغل صح سواء كنا أصلاً بصفحة تعديل، أو صار عنا id
        // بسبب auto-save أثناء رفع الخطة بصفحة "إضافة برنامج جديد").
        url = buildUpdateUrl(savedMajorId);
      }

      const response = await fetch(url, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken
        },
        body: formData
      });

      const result = await response.json();

      if (!result.success) {
        const firstError = result.errors ? Object.values(result.errors)[0]?.[0] : null;
        throw new Error(firstError || 'حدث خطأ أثناء الحفظ.');
      }

      savedMajorId = result.data.id;

      openModal({
        type: 'success',
        title: status === 'draft' ? 'تم حفظ المسودة' : (isEditing ? 'تم حفظ التعديلات' : 'تم نشر البرنامج بنجاح'),
        message: status === 'draft'
          ? 'تم حفظ البرنامج كمسودة بنجاح.'
          : (isEditing ? 'تم تحديث بيانات التخصص بنجاح.' : 'تم نشر التخصص بنجاح.'),
        confirmText: 'تمام',
        onConfirm: () => { window.location.href = window.NextStepRoutes.programsList; }
      });

    } catch (error) {
      console.error('Save program error:', error);
      openModal({
        type: 'error',
        title: 'تعذّر حفظ البرنامج',
        message: error.message || 'تأكدي من تشغيل الباك اند وحاولي مرة ثانية.'
      });
    } finally {
      triggerBtn.disabled = false;
      triggerBtn.innerHTML = originalContent;
    }
  }

  programForm.addEventListener('submit', function (e) {
    e.preventDefault();
    submitProgram('published', saveBtn);
  });

  draftBtn.addEventListener('click', function () {
    submitProgram('draft', draftBtn);
  });

  if (editingMajor) {
    document.getElementById('progGoals').value = editingMajor.goals || '';
    document.getElementById('progQualifications').value = editingMajor.qualifications || '';

    (editingMajor.skills || []).forEach(skill => addSkillRow(skill));
    (editingMajor.journey || []).forEach(stage => addJourneyRow(stage));
    (editingMajor.career_opportunities || []).forEach(opp => addCareerOppRow(opp));
    (editingMajor.target_skills || []).forEach(skill => addTag('skillTags', skill));
    (editingMajor.career_paths || []).forEach(path => addTag('careerTags', path));
  }

  } catch (err) {
    console.error('🔴 PAGE SCRIPT ERROR:', err);
    alert('صار خطأ بالصفحة: ' + err.message + '\nافتحي Console (F12) وابعتيلي هاد النص.');
  }
});
</script>

 <script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ Route::has('university.statistics') }}",
    support:       "{{ Route::has('university.support')}}",
    settings:      "{{ Route::has('university.settings') }}",
    notifications: "{{ Route::has('university.notifications')}}",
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
