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
  <!-- CSS خاص بصفحة إضافة البرنامج -->
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/add-program.css') }}">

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
  </style>

</head>

<body>

<!-- =========================================================
     TOP BAR
========================================================= -->
<header class="admin-topbar" id="adminTopbar"></header>

<!-- =========================================================
     PAGE
========================================================= -->
<div class="admin-layout">

  <!-- ======================= SIDEBAR ======================= -->
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <!-- ======================= MAIN CONTENT ======================= -->
  <main class="add-program-page admin-main admin-main-content">

    <!-- Breadcrumb -->
    <div class="admin-breadcrumb">
      <a href="{{ route('university.academic-content') }}">البرامج الأكاديمية</a>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M15 18l-6-6 6-6"/>
      </svg>
      <span class="current">{{ isset($major) ? 'تعديل تخصص' : 'إضافة برنامج جديد' }}</span>
    </div>

    <!-- Page Header -->
    <div class="admin-page-head">
      <div>
        <h1 id="pageTitle">{{ isset($major) ? 'تعديل تخصص: '.$major->title : 'إضافة برنامج أكاديمي جديد' }}</h1>
        <p id="pageSubtitle">
          اضف تفاصيل البرنامج الأساسية وارفع الخطة الدراسية (PDF) إذا كانت جاهزة عندك.
        </p>
      </div>
    </div>

    <!-- =======================================================
         MAIN LAYOUT
    ======================================================== -->
    <div class="form-layout">

      <!-- =====================================================
           STEPPER
      ====================================================== -->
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

      <!-- =====================================================
           FORM
      ====================================================== -->
      <form class="form-canvas" id="programForm" novalidate>

        <!-- ===================================================
             BASIC
        ==================================================== -->
        <section class="admin-panel" id="sectionBasic">
          <div class="form-section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="12" rx="2"/>
              <path d="M8 21h8M12 17v4"/>
            </svg>
            المعلومات الأساسية
          </div>

          <!-- الكلية والعمادة -->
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
            <!-- college_id هون للفلترة بالواجهة فقط، ما بينبعت للسيرفر -->
            <input type="hidden" id="progCollege" name="college_id">
            <input type="hidden" id="progDeanship" name="deanship_id" value="{{ old('deanship_id', $major->deanship_id ?? '') }}">
          </div>

          <!-- اسم التخصص -->
          <div class="field-group">
            <label for="progTitle">اسم التخصص</label>
            <input type="text" id="progTitle" name="title" placeholder="مثال: علوم الحاسوب"
                   value="{{ old('title', $major->title ?? '') }}" required>
          </div>

          <!-- الدرجة ومدة الدراسة -->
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

          <!-- الفرع الدراسي -->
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

          <!-- معدل القبول وسعر الساعة وإجمالي الساعات -->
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

        <!-- ===================================================
             رفع الخطة
        ==================================================== -->
        <section class="admin-panel" id="sectionPlan">
          <div class="form-section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <path d="M14 2v6h6M9 13h6M9 17h6"/>
            </svg>
            رفع الخطة
          </div>
          <p class="field-hint" style="margin-bottom:16px;">
            ارفعي ملف الخطة الدراسية (PDF) — رح تُحفظ مع بيانات التخصص كما هي.
          </p>
          <div class="field-group">
            <label for="studyPlanFile">ملف الخطة الدراسية <span class="optional">(اختياري)</span></label>
            <div class="study-plan-upload" id="studyPlanUpload">
              <input type="file" id="studyPlanFile" name="study_plan" accept=".pdf" hidden>
              <label for="studyPlanFile" class="study-plan-dropzone">
                <span class="study-plan-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <path d="M17 8l-5-5-5 5"/>
                    <path d="M12 3v12"/>
                  </svg>
                </span>
                <span class="study-plan-text">
                  <strong>اسحبي الملف هنا أو انقري للاختيار</strong>
                  <small>PDF فقط — الحد الأقصى 20MB</small>
                </span>
              </label>
              <div class="study-plan-file" id="studyPlanFileRow" @if(!isset($major) || !$major->study_plan_file_url) hidden @endif>
                <div class="study-plan-file-info">
                  <span class="study-plan-file-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                      <path d="M14 2v6h6"/>
                    </svg>
                  </span>
                  <div>
                    <strong id="studyPlanFileName">{{ isset($major) && $major->study_plan_file_url ? basename($major->study_plan_file_url) : '—' }}</strong>
                    <small id="studyPlanFileSize">{{ isset($major) && $major->study_plan_file_url ? 'ملف محفوظ مسبقًا' : '—' }}</small>
                  </div>
                </div>
                <button type="button" class="study-plan-remove" id="removeStudyPlan" aria-label="حذف الملف">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </section>

        <!-- ===================================================
             CONTENT
        ==================================================== -->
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

        <!-- ===================================================
             SKILLS
        ==================================================== -->
        <section class="admin-panel" id="sectionSkills">
          <div class="form-section-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/>
            </svg>
            المهارات والتعليم الأساسي
          </div>
          <p class="field-hint skills-intro">هذه المهارات بتظهر كبطاقات مفصّلة بصفحة التخصص للطالب.</p>

          <!-- SKILLS REPEATER -->
          <div class="skills-repeater" id="skillsRepeater"></div>
          <button type="button" class="add-skill-btn" id="addSkillBtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M12 5v14M5 12h14"/>
            </svg>
            إضافة مهارة
          </button>

          <!-- JOURNEY SECTION -->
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

          <!-- CAREER OPPORTUNITIES -->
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

        <!-- ===================================================
             AI
        ==================================================== -->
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
            <!-- المهارات المستهدفة -->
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
            <!-- المسارات المهنية -->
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

        <!-- ===================================================
             ACTIONS
        ==================================================== -->
        <div class="form-actions">
          <button type="submit" class="btn-save-primary" id="saveBtn">
            <span id="saveBtnLabel">{{ isset($major) ? 'حفظ التعديلات' : 'نشر البرنامج' }}</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M5 12h14M13 5l7 7-7 7"/>
            </svg>
          </button>
          <button type="button" class="btn-cancel-outline" id="draftBtn">حفظ كمسودة</button>
          <a href="{{ route('university.academic-content') }}" class="btn-cancel-outline">إلغاء</a>
        </div>

      </form>
    </div>

  </main>
</div>

<!-- =========================================================
     COLLEGE / DEANSHIP MODAL — بشكل الفلتر المتسلسل (Cascade)
========================================================= -->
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

        <!-- خطوة 1: الكلية (بتختفي إذا الجامعة ما إلها كليات) -->
        <div class="cascade-step" id="cdCollegeField">
          <span class="cascade-step-num">1</span>
          <div class="cascade-step-body">
            <label for="cdCollegeSelect">الكلية</label>
            <select id="cdCollegeSelect">
              <option value="">-- اختر الكلية --</option>
            </select>
          </div>
        </div>

        <!-- خطوة 2: العمادة -->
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

<!-- =========================================================
     MODAL (رسائل النجاح / الخطأ العامة)
========================================================= -->
<div class="app-modal-overlay" id="appModalOverlay">
  <div class="app-modal" role="dialog" aria-modal="true">
    <div class="app-modal-icon" id="appModalIcon"></div>
    <h3 id="appModalTitle"></h3>
    <p id="appModalMsg"></p>
    <div class="app-modal-actions" id="appModalActions"></div>
  </div>
</div>

<!-- =========================================================
     بيانات من السيرفر (Laravel → JS)
========================================================= -->
<script>
  window.NextStepRoutes = window.NextStepRoutes || {};
  window.NextStepRoutes.programsList   = "{{ route('university.academic-content') }}";
  window.NextStepRoutes.programsStore  = "{{ route('university.add-program.store') }}";
  window.NextStepRoutes.programsUpdate = "{{ isset($major) ? route('university.add-program.update', $major->id) : '' }}";
  window.NextStepRoutes.csrfToken      = "{{ csrf_token() }}";

  // الكليات والعمادات الحقيقية جاية من MajorController
  window.NextStepData = {
    faculties: @json($faculties->map(fn($f) => ['id' => $f->id, 'name' => $f->name])),
    deanships: @json($deanships->map(fn($d) => ['id' => $d->id, 'college_id' => $d->faculty_id, 'name' => $d->name])),
    universityHasColleges: @json($universityHasColleges),
    editingMajor: @json(isset($major) ? [
        'id' => $major->id,
        'deanship_id' => $major->deanship_id,
        'title' => $major->title,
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
    ] : null),
  };
</script>

<!-- =========================================================
     JAVASCRIPT
========================================================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {

  /* =========================================================
     CONFIG
  ========================================================= */
  const UNIVERSITY_HAS_COLLEGES = window.NextStepData.universityHasColleges;
  const editingMajor = window.NextStepData.editingMajor;

  /* =========================================================
     ELEMENTS
  ========================================================= */
  const programForm = document.getElementById('programForm');
  const saveBtn = document.getElementById('saveBtn');
  const draftBtn = document.getElementById('draftBtn');
  const skillsRepeater = document.getElementById('skillsRepeater');
  const addSkillBtn = document.getElementById('addSkillBtn');

  /* =========================================================
     MODAL (رسائل عامة)
  ========================================================= */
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

  function closeModal() {
    appModalOverlay.classList.remove('is-open');
  }

  appModalOverlay.addEventListener('click', e => { if (e.target === appModalOverlay) closeModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && appModalOverlay.classList.contains('is-open')) closeModal(); });

  /* =========================================================
     STEPPER
  ========================================================= */
  document.querySelectorAll('.stepper-item').forEach(item => {
    item.addEventListener('click', () => {
      const target = document.getElementById(item.dataset.target);
      if (!target) return;
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  const sections = [
    document.getElementById('sectionBasic'),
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

  /* =========================================================
     الكلية والعمادة — نافذة منبثقة (Cascade Steps)
     البيانات هلق حقيقية جاية من MajorController (Faculty::all() / Deanship::all())
  ========================================================= */
  const collegesCache = window.NextStepData.faculties;      // [{id, name}]
  const deanshipsCache = window.NextStepData.deanships;      // [{id, college_id, name}]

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
    if (UNIVERSITY_HAS_COLLEGES) {
      cdCollegeField.classList.toggle('is-complete', !!cdCollegeSelect.value);
    }
    stepCdDeanship.classList.toggle('is-complete', !!cdDeanshipSelect.value);
  }

  function getAvailableDeanships() {
    return UNIVERSITY_HAS_COLLEGES
      ? deanshipsCache.filter(d => d.college_id !== null)
      : deanshipsCache.filter(d => d.college_id === null);
  }

  function setupUniversityStructureUI() {
    if (UNIVERSITY_HAS_COLLEGES) {
      cdModalTitle.textContent = 'اختيار الكلية والعمادة';
      cdStructureHint.textContent = 'اختاري الكلية أولاً، ثم اختاري العمادة التابعة لها.';
      cdCollegeField.hidden = false;
      setStepNumber(cdCollegeField, '1');
      setStepNumber(stepCdDeanship, '2');
      stepCdDeanship.classList.add('is-disabled');
      collegesCache.forEach(college => {
        const opt = document.createElement('option');
        opt.value = college.id;
        opt.textContent = college.name;
        cdCollegeSelect.appendChild(opt);
      });
      cdDeanshipSelect.innerHTML = '<option value="">-- اختاري الكلية أولاً --</option>';
      cdDeanshipSelect.disabled = true;
    } else {
      cdModalTitle.textContent = 'اختيار العمادة';
      cdStructureHint.textContent = 'هذه الجامعة لا تستخدم مستوى الكليات، لذلك يتم ربط التخصص بالعمادة مباشرة.';
      cdCollegeField.hidden = true;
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

    if (!UNIVERSITY_HAS_COLLEGES) {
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
    const related = deanshipsCache.filter(d => d.college_id === Number(collegeId));
    if (!collegeId || !related.length) {
      const opt = document.createElement('option');
      opt.value = '';
      opt.textContent = collegeId ? 'لا توجد عمادات مرتبطة بهذه الكلية' : '-- اختاري الكلية أولاً --';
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
    cdConfirmBtn.disabled = UNIVERSITY_HAS_COLLEGES
      ? !(cdCollegeSelect.value && cdDeanshipSelect.value)
      : !cdDeanshipSelect.value;
  }

  cdCollegeSelect.addEventListener('change', () => {
    if (!UNIVERSITY_HAS_COLLEGES) return;
    cdCollegeField.classList.toggle('is-complete', !!cdCollegeSelect.value);
    fillDeanshipOptions(cdCollegeSelect.value);
    updateCdConfirmState();
  });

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
    const deanship = deanshipsCache.find(d => d.id === Number(deanshipId));
    if (UNIVERSITY_HAS_COLLEGES && deanship) {
      const college = collegesCache.find(c => c.id === Number(deanship.college_id));
      cdCollegeName.textContent = college ? college.name : '—';
      cdDeanshipName.textContent = deanship ? deanship.name : '—';
    } else {
      cdCollegeName.textContent = '';
      cdDeanshipName.textContent = deanship ? deanship.name : '—';
    }
    cdDisplayEmpty.hidden = true;
    cdDisplayFilled.hidden = false;
  }

  cdConfirmBtn.addEventListener('click', () => {
    if (UNIVERSITY_HAS_COLLEGES) {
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
    if (UNIVERSITY_HAS_COLLEGES) {
      // لقاء العمادة الحالية عشان نعرف الكلية التابعة إلها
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

  // بوضع التعديل: نحدد الكلية تلقائيًا من العمادة الحالية
  if (editingMajor && UNIVERSITY_HAS_COLLEGES) {
    const currentDeanship = deanshipsCache.find(d => d.id === Number(editingMajor.deanship_id));
    if (currentDeanship && currentDeanship.college_id) {
      progCollegeInput.value = currentDeanship.college_id;
    }
  }

  if (!editingMajor) openCdModal();
  renderCdDisplay();

  /* =========================================================
     ACADEMIC JOURNEY
  ========================================================= */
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

  /* =========================================================
     SKILLS REPEATER
  ========================================================= */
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

  /* =========================================================
     CAREER OPPORTUNITIES
  ========================================================= */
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

  /* =========================================================
     TAGS
  ========================================================= */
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

  /* =========================================================
     STUDY TRACKS
     ملاحظة: القائمة ثابتة بالكود حاليًا — لا يوجد جدول study_tracks
     بقاعدة البيانات. إذا انضاف جدول لاحقًا، تستبدل هاي المصفوفة
     ببيانات جاية من الـ Controller بنفس طريقة faculties/deanships.
  ========================================================= */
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

  /* =========================================================
     STUDY PLAN UPLOAD
  ========================================================= */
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

  /* =========================================================
     VALIDATION
  ========================================================= */
  function validateForm() {
    if (!progDeanshipInput.value || (UNIVERSITY_HAS_COLLEGES && !progCollegeInput.value)) {
      openModal({
        type: 'error',
        title: UNIVERSITY_HAS_COLLEGES ? 'ما تم اختيار الكلية والعمادة' : 'ما تم اختيار العمادة',
        message: UNIVERSITY_HAS_COLLEGES
          ? 'لازم تختاري الكلية والعمادة قبل ما تكملي باقي البيانات.'
          : 'لازم تختاري العمادة قبل ما تكملي باقي البيانات.',
        confirmText: 'اختيار الآن',
        onConfirm: () => { openCdModal(); }
      });
      return false;
    }

    const requiredFields = [
      document.getElementById('progTitle'),
      document.getElementById('progDegree'),
      document.getElementById('progDuration'),
      document.getElementById('progGoals'),
      document.getElementById('progQualifications')
    ];

    for (const field of requiredFields) {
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

  /* =========================================================
     SUBMIT — fetch حقيقي على الـ Controller
  ========================================================= */
  async function submitProgram(status, triggerBtn) {
    if (!validateForm()) return;

    triggerBtn.disabled = true;
    const originalContent = triggerBtn.innerHTML;
    triggerBtn.textContent = status === 'draft' ? 'جارٍ الحفظ...' : 'جارٍ النشر...';

    try {
      const formData = new FormData();

      formData.append('status', status);
      formData.append('title', document.getElementById('progTitle').value.trim());
      formData.append('degree', document.getElementById('progDegree').value);
      formData.append('deanship_id', progDeanshipInput.value);
      formData.append('duration_years', document.getElementById('progDuration').value);
      formData.append('track_ids', JSON.stringify(selectedTrackIds));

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

      formData.append('skills', JSON.stringify(skills));
      formData.append('target_skills', JSON.stringify(collectTags('skillTags')));
      formData.append('journey', JSON.stringify(collectJourney()));
      formData.append('career_paths', JSON.stringify(collectTags('careerTags')));
      formData.append('career_opportunities', JSON.stringify(collectCareerOpportunities()));

      const planFile = studyPlanFile.files[0] || null;
      if (planFile) {
        formData.append('study_plan', planFile);
      }

      const isEditing = !!editingMajor;
      let url = window.NextStepRoutes.programsStore;

      if (isEditing) {
        // PUT عبر method spoofing لأنه FormData لا يدعم PUT مباشرة
        formData.append('_method', 'PUT');
        url = window.NextStepRoutes.programsUpdate;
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

  /* =========================================================
     ربط زر النشر وزر المسودة بدالة الإرسال
  ========================================================= */
  programForm.addEventListener('submit', function (e) {
    e.preventDefault();
    submitProgram('published', saveBtn);
  });

  draftBtn.addEventListener('click', function () {
    submitProgram('draft', draftBtn);
  });

  /* =========================================================
     EDIT MODE — تعبئة الحقول من بيانات حقيقية جاية من الكونترولر
  ========================================================= */
  if (editingMajor) {
    document.getElementById('progGoals').value = editingMajor.goals || '';
    document.getElementById('progQualifications').value = editingMajor.qualifications || '';

    (editingMajor.skills || []).forEach(skill => addSkillRow(skill));
    (editingMajor.journey || []).forEach(stage => addJourneyRow(stage));
    (editingMajor.career_opportunities || []).forEach(opp => addCareerOppRow(opp));
    (editingMajor.target_skills || []).forEach(skill => addTag('skillTags', skill));
    (editingMajor.career_paths || []).forEach(path => addTag('careerTags', path));
  }

});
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
<div id="admin-footer-slot"></div>
<script src="{{ asset('js/admin-shell.js') }}"></script>

</body>
</html>
