@extends('layouts.admin')
@section('title', 'إدارة الوظائف والفرص | NextStep AI')
@section('active', 'jobs')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/admin/admin-dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin-workshops.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-JobManagement.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin-jobs-extra.css') }}">
@endpush

@php
  // الأعداد تأتي من المتحكم: ['all'=>..,'active'=>..,'review'=>..,'expired'=>..,'featured'=>..]
  $c = $counts ?? [];
  $total = $c['all'] ?? (method_exists($jobs, 'total') ? $jobs->total() : $jobs->count());

  $kpis = [
    ['all',      'إجمالي الوظائف',  'kpiCountAll',      'kpi-icon-blue',   '<rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>'],
    ['active',   'وظيفة نشطة',      'kpiCountActive',   'kpi-icon-cyan',   '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>'],
    ['review',   'قيد المراجعة',    'kpiCountReview',   'kpi-icon-amber',  '<circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline>'],
    ['expired',  'انتهى نشرها',     'kpiCountExpired',  'kpi-icon-danger', '<rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>'],
    ['featured', 'وظيفة نموذجية',   'kpiCountFeatured', 'kpi-icon-purple', '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>'],
  ];

  $jobTypes = ['دوام كامل (Full-Time)', 'دوام جزئي (Part-Time)', 'تدريب تعاوني / صيفي (Internship)', 'عمل حر (Freelance)', 'عقد محدد المدة', 'تطوع'];
  $experience = ['بدون خبرة سابقة', 'حديث تخرج (0-1 سنة)', 'مبتدئ / واعد (1-3 سنوات)', 'متوسط (3-5 سنوات)', 'متقدم (5-8 سنوات)', 'قيادي / مدير (+8 سنوات)'];

  $workModes = [
    ['remote', 'عن بُعد بالكامل (Remote)', 'العمل بالكامل من أي مكان وبمرونة تامة دون إلزام بالحضور المكتبي.', '<rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line>'],
    ['onsite', 'من مقر الشركة (On-site)', 'حضور يومي في مقر العمل الرئيسي أو الفروع المعتمدة للشركة.', '<path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"></path>'],
    ['hybrid', 'هجين (Hybrid)', 'مزيج مرن يجمع بين العمل المكتبي والعمل عن بعد بالتنسيق مع الإدارة.', '<circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path>'],
  ];

  $perks = ['تأمين صحي شامل', 'ساعات عمل مرنة', 'ميزانية تدريب وتطوير', 'بدل عمل عن بعد', 'مكافأة سنوية وأرباح', 'إجازات مدفوعة إضافية', 'بدل سكن ومواصلات', 'كمبيوتر محمول وأجهزة'];

  // حقول الوسوم: [id, العنوان, نص زر الإضافة, نص الـ prompt]
  $tagFields = [
    'countryTagsContainer' => ['+ إضافة دولة', 'أدخل اسم الدولة:'],
    'careerDomainTags'     => ['+ إضافة عائلة مهنية', 'أدخل اسم العائلة المهنية:'],
    'academicMajorsTags'   => ['+ إضافة تخصص', 'أدخل اسم التخصص المستهدف:'],
    'languagesTags'        => ['+ إضافة لغة', 'أدخل اسم اللغة:'],
    'certificationsTags'   => ['+ إضافة شهادة', 'أدخل اسم الشهادة المهنية:'],
  ];
@endphp

@section('content')
<div class="jobs-page">

  {{-- ========== البانر ========== --}}
  <section class="dash-hero page-title-banner">
    <div class="dash-hero-top">
      <div class="dash-hero-info">
        <div class="dash-badge">
          <span class="dash-badge-dot"></span>
          <span>Job Management &amp; Opportunities • إدارة الوظائف والفرص</span>
        </div>
        <div class="hero-title-flex">
          <h1 class="dash-hero-title">إدارة الوظائف والفرص</h1>
          <span class="hero-total-pill"><span class="badge-count">{{ number_format($total) }} وظيفة مسجلة</span></span>
        </div>
        <p class="dash-hero-desc">استعرض الوظائف المنشورة، أخفِ أو أظهر أي وظيفة، وأضف فرصة جديدة لتظهر للطلاب وتتوافق مع محرك التوجيه الذكي.</p>
      </div>

      <div class="dash-hero-actions page-banner-actions-group">
        <div class="page-quick-actions">
          <button type="button" class="btn-primary-action hero-main-toggle-btn" id="heroMainToggleBtn"
                  onclick="switchView(currentView === 'create' ? 'list' : 'create')">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span id="heroMainToggleText">إضافة وظيفة جديدة</span>
          </button>
          <button type="button" class="btn-outline-action hero-preview-btn" onclick="openStudentPreviewModal()">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            <span>معاينة للطلاب</span>
          </button>
          <button type="button" class="btn-outline-action hero-export-btn" onclick="saveDraftJob()">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            <span>حفظ كمسودة</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  @if(session('status'))
    <div class="ws-alert ws-alert-success" role="status">{{ session('status') }}</div>
  @endif
  @if(session('error'))
    <div class="ws-alert ws-alert-danger" role="alert">{{ session('error') }}</div>
  @endif

  {{-- ========== المؤشرات (النقر على البطاقة يصفّي القائمة) ========== --}}
  <section class="kpi-stats-grid job-kpi-stats-grid">
    @foreach($kpis as [$filter, $label, $id, $iconClass, $svg])
      <div class="kpi-card-item kpi-filter-card {{ $loop->first ? 'active-kpi' : '' }}" data-filter="{{ $filter }}" role="button" tabindex="0" title="انقر لتصفية: {{ $label }}">
        <div class="kpi-card-head">
          <span class="kpi-card-label">{{ $label }}</span>
          <div class="kpi-icon-box {{ $iconClass }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">{!! $svg !!}</svg>
          </div>
        </div>
        <div class="kpi-value-row">
          <span class="kpi-number-big" id="{{ $id }}">{{ number_format($filter === 'all' ? $total : ($c[$filter] ?? 0)) }}</span>
        </div>
        <div class="kpi-click-hint"><span class="kpi-hint-dot"></span><span>انقر للاستعراض</span></div>
      </div>
    @endforeach
  </section>

  {{-- ========== التبويبات ========== --}}
  <nav class="admin-subnav-strip" aria-label="أقسام إدارة الوظائف">
    <div class="subnav-tabs-group" role="tablist">
      <button type="button" class="subnav-tab-item active" id="tabBtnJobsList" role="tab" aria-selected="true" onclick="switchView('list')">
        <span>استعراض وإدارة الوظائف</span>
        <span class="tab-count-badge" id="tabTotalJobsCount">{{ number_format($total) }}</span>
      </button>
      <button type="button" class="subnav-tab-item" id="tabBtnCreateJob" role="tab" aria-selected="false" onclick="switchView('create')">
        <span>محرر إضافة وظيفة جديدة</span>
      </button>
    </div>
    <div class="subnav-extra-tools">
      <button type="button" class="btn-subnav-create-job" onclick="switchView('create')">+ إضافة وظيفة جديدة</button>
    </div>
  </nav>

  {{-- ========== قائمة الوظائف (بيانات حقيقية) ========== --}}
  <section class="jobs-list-view-section" id="jobsListView">
    <div class="active-filter-alert" id="activeFilterAlert">
      <div class="filter-alert-content">
        <span class="filter-alert-badge-icon" id="filterAlertBadgeIcon">💼</span>
        <span class="filter-alert-text">عرض: <strong id="filterAlertLabel">جميع الوظائف والفرص المسجلة</strong>
          (<span id="filterAlertCount" class="font-poppins">{{ number_format($total) }}</span> وظيفة)</span>
      </div>
      <button type="button" class="btn-clear-filter" id="btnClearFilter" onclick="resetJobFilter()">عرض جميع الوظائف</button>
    </div>

    <div id="jobsGridContainer" class="jobs-cards-grid">
      @forelse($jobs as $job)
        @php $isHidden = $job->review && $job->review->status === 'hidden'; @endphp
        <article class="job-card {{ $isHidden ? 'is-hidden' : '' }}">
          <div class="job-card-body">
            <h3 class="job-card-title">{{ $job->title }}</h3>
            <span class="job-card-company">{{ $job->company_name }}</span>
            <span class="status-badge-live {{ $isHidden ? 'cancelled' : 'active' }}">{{ $isHidden ? 'مخفية عن المنصة' : 'ظاهرة للطلاب' }}</span>
          </div>

          <form action="{{ route('centers.general.admin.jobs.toggle-visibility', $job) }}" method="POST">
            @csrf
            <button type="submit"
                    class="ws-btn {{ $isHidden ? 'ws-btn-success' : 'ws-btn-danger' }}"
                    title="{{ $isHidden ? 'إظهار الوظيفة للجميع' : 'إخفاء الوظيفة عن المنصة' }}">
              {{ $isHidden ? 'إلغاء الإخفاء' : 'إخفاء الوظيفة' }}
            </button>
          </form>
        </article>
      @empty
        <div class="jobs-empty-state">
          <h3 class="empty-state-title">لا توجد وظائف مسجلة بعد</h3>
          <p class="empty-state-desc">ابدأ بإضافة أول وظيفة لتظهر للطلاب في المنصة.</p>
          <button type="button" class="btn-bar-primary" onclick="switchView('create')">إضافة وظيفة جديدة</button>
        </div>
      @endforelse
    </div>

    @if(method_exists($jobs, 'links'))
      <div class="ws-pagination">{{ $jobs->withQueryString()->links() }}</div>
    @endif

    {{-- حاويات يتوقعها admin-JobManagement.js (مخفية) --}}
    <div id="jobsTableContainer" style="display:none;"><table><tbody id="jobsTableBody"></tbody></table></div>
    <div id="jobsEmptyState" style="display:none;"></div>
  </section>

  {{-- ========== محرر الوظيفة ========== --}}
  <div class="job-editor-workspace" id="jobEditorView" style="display:none;">
    <div class="job-form-column">

      {{-- 1. المعلومات الأساسية --}}
      <section class="form-step-card" id="step1">
        <div class="step-card-header">
          <div class="step-header-right">
            <span class="step-number-badge">1</span>
            <div class="step-title-group">
              <h2 class="step-card-title">المعلومات الأساسية للوظيفة</h2>
              <p class="step-card-desc">البيانات التعريفية وهوية الشركة الناشرة للفرصة</p>
            </div>
          </div>
          <span class="step-tag-required">حقول إلزامية *</span>
        </div>
        <div class="step-card-body">
          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="jobTitle">المسمى الوظيفي <span class="req-star">*</span></label>
              <input type="text" id="jobTitle" class="form-input" placeholder="مثال: مهندس ذكاء اصطناعي">
            </div>
            <div class="form-group">
              <label class="form-label" for="companyName">اسم الشركة / المؤسسة <span class="req-star">*</span></label>
              <input type="text" id="companyName" class="form-input" placeholder="مثال: أرامكو، تحكم، نيكست ستيب">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="jobShortDescription">وصف مختصر للوظيفة <span class="req-star">*</span> <span class="field-hint">(يظهر في بطاقات المعاينة ونتائج البحث)</span></label>
            <textarea id="jobShortDescription" class="form-textarea" rows="2"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label" for="jobDetailedDescription">الوصف الوظيفي المفصل والمهام <span class="req-star">*</span></label>
            <div class="rich-text-wrapper">
              <div class="rich-toolbar">
                <button type="button" class="toolbar-btn" data-action="bold" title="عريض"><b>B</b></button>
                <button type="button" class="toolbar-btn" data-action="italic" title="مائل"><i>I</i></button>
                <button type="button" class="toolbar-btn" data-action="underline" title="تسطير"><u>U</u></button>
                <span class="toolbar-sep"></span>
                <button type="button" class="toolbar-btn" data-action="bullet" title="قائمة نقطية">• قائمة</button>
                <button type="button" class="toolbar-btn" data-action="number" title="قائمة مرقمة">1. ترقيم</button>
                <button type="button" class="toolbar-btn" data-action="link" title="إدراج رابط">🔗 رابط</button>
              </div>
              <textarea id="jobDetailedDescription" class="form-textarea rich-textarea" rows="6"></textarea>
            </div>
          </div>
          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="applyUrlOriginal">رابط التقديم الأصلي <span class="req-star">*</span></label>
              <input type="url" id="applyUrlOriginal" class="form-input" dir="ltr" placeholder="https://company.com/apply">
            </div>
            <div class="form-group">
              <label class="form-label" for="applyUrlPartner">رابط النموذج الشريك <span class="field-hint">(اختياري)</span></label>
              <input type="url" id="applyUrlPartner" class="form-input" dir="ltr" placeholder="https://forms.example.com/job">
            </div>
          </div>
        </div>
      </section>

      {{-- 2. طبيعة ونمط الوظيفة --}}
      <section class="form-step-card" id="step2">
        <div class="step-card-header">
          <div class="step-header-right">
            <span class="step-number-badge">2</span>
            <div class="step-title-group">
              <h2 class="step-card-title">طبيعة ونمط الوظيفة</h2>
              <p class="step-card-desc">نوع العقد ونمط الدوام ومستوى الخبرة المطلوبة</p>
            </div>
          </div>
        </div>
        <div class="step-card-body">
          <div class="form-group">
            <label class="form-label">نوع التوظيف <span class="req-star">*</span></label>
            <div class="pills-group" id="jobTypePills">
              @foreach($jobTypes as $t)
                <button type="button" class="pill-option-btn {{ $loop->first ? 'selected' : '' }}">{{ $t }}</button>
              @endforeach
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">نمط العمل <span class="req-star">*</span></label>
            <div class="work-mode-cards-grid">
              @foreach($workModes as [$mode, $title, $desc, $svg])
                <div class="work-mode-card {{ $loop->first ? 'selected' : '' }}" data-mode="{{ $mode }}">
                  <div class="work-mode-top">
                    <div class="mode-icon-box"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">{!! $svg !!}</svg></div>
                    <span class="mode-radio-check"></span>
                  </div>
                  <span class="mode-title">{{ $title }}</span>
                  <p class="mode-desc">{{ $desc }}</p>
                </div>
              @endforeach
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">مستوى الخبرة المطلوب <span class="req-star">*</span></label>
            <div class="pills-group" id="experiencePills">
              @foreach($experience as $e)
                <button type="button" class="pill-option-btn {{ $loop->index === 2 ? 'selected' : '' }}">{{ $e }}</button>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      {{-- 3. الموقع --}}
      <section class="form-step-card" id="step3">
        <div class="step-card-header">
          <div class="step-header-right">
            <span class="step-number-badge">3</span>
            <div class="step-title-group">
              <h2 class="step-card-title">الموقع الجغرافي ونطاق العمل</h2>
              <p class="step-card-desc">البلد ونطاق القبول الجغرافي للمتقدمين عن بعد</p>
            </div>
          </div>
        </div>
        <div class="step-card-body">
          <div class="form-grid-3">
            <div class="form-group">
              <label class="form-label" for="countrySelect">الدولة الرئيسية <span class="req-star">*</span></label>
              <select id="countrySelect" class="form-select">
                <option value="jo" selected>المملكة الأردنية الهاشمية</option>
                <option value="ps">فلسطين</option>
                <option value="sa">المملكة العربية السعودية</option>
                <option value="ae">الإمارات العربية المتحدة</option>
                <option value="eg">جمهورية مصر العربية</option>
                <option value="qa">دولة قطر</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="cityInput">المدينة</label>
              <input type="text" id="cityInput" class="form-input" placeholder="عمّان، رام الله، الرياض...">
            </div>
            <div class="form-group">
              <label class="form-label" for="addressInput">العنوان التفصيلي <span class="field-hint">(اختياري)</span></label>
              <input type="text" id="addressInput" class="form-input" placeholder="الشارع، الحي، المبنى">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">نطاق قبول المتقدمين عن بُعد</label>
            <div class="radio-row">
              <label class="inline-check"><input type="radio" name="remoteScope" value="global"><span>من أي مكان في العالم</span></label>
              <label class="inline-check"><input type="radio" name="remoteScope" value="mena" checked><span>منطقة الشرق الأوسط وشمال أفريقيا</span></label>
              <label class="inline-check"><input type="radio" name="remoteScope" value="custom"><span>دول معينة فقط</span></label>
            </div>
            <div class="tags-cloud-wrapper" id="countryTagsContainer">
              <button type="button" class="tag-add-btn" onclick="promptAddTag('countryTagsContainer', '{{ $tagFields['countryTagsContainer'][1] }}')"><span>{{ $tagFields['countryTagsContainer'][0] }}</span></button>
            </div>
          </div>
        </div>
      </section>

      {{-- 4. العائلة المهنية والتخصصات --}}
      <section class="form-step-card" id="step4">
        <div class="step-card-header">
          <div class="step-header-right">
            <span class="step-number-badge">4</span>
            <div class="step-title-group">
              <h2 class="step-card-title">العائلة المهنية والتخصصات المستهدفة</h2>
              <p class="step-card-desc">توجيه الوظيفة للطلاب والخريجين المتخصصين</p>
            </div>
          </div>
        </div>
        <div class="step-card-body">
          <div class="form-group">
            <label class="form-label">المجال والعائلة المهنية <span class="req-star">*</span></label>
            <div class="tags-cloud-wrapper" id="careerDomainTags">
              <button type="button" class="tag-add-btn" onclick="promptAddTag('careerDomainTags', '{{ $tagFields['careerDomainTags'][1] }}')"><span>{{ $tagFields['careerDomainTags'][0] }}</span></button>
            </div>
          </div>
          <div class="form-group">
            <div class="label-row">
              <label class="form-label">التخصصات الأكاديمية المستهدفة</label>
              <label class="inline-check small"><input type="checkbox"><span>مناسبة لجميع التخصصات</span></label>
            </div>
            <div class="tags-cloud-wrapper" id="academicMajorsTags">
              <button type="button" class="tag-add-btn" onclick="promptAddTag('academicMajorsTags', '{{ $tagFields['academicMajorsTags'][1] }}')"><span>{{ $tagFields['academicMajorsTags'][0] }}</span></button>
            </div>
          </div>
        </div>
      </section>

      {{-- 5. المهارات --}}
      <section class="form-step-card" id="step5">
        <div class="step-card-header">
          <div class="step-header-right">
            <span class="step-number-badge">5</span>
            <div class="step-title-group">
              <h2 class="step-card-title">المهارات المطلوبة وحساب التوافق</h2>
              <p class="step-card-desc">المهارات التقنية وتأثيرها على قياس التوافق</p>
            </div>
          </div>
          <button type="button" class="btn-bar-outline" onclick="openAddSkillModal()">+ إضافة مهارة جديدة</button>
        </div>
        <div class="step-card-body">
          <div class="skills-table-container">
            <table class="skills-table">
              <thead>
                <tr><th>المهارة</th><th>درجة الأهمية</th><th>تصنيف المهارة</th><th>أثرها في المطابقة</th><th>الإجراء</th></tr>
              </thead>
              <tbody id="skillsTableBody"></tbody>
            </table>
            <div class="skills-footer-note">
              <span>مجموع أوزان المهارات المحددة يمثل <b id="totalSkillsWeight" class="font-poppins">0%</b> من درجة المطابقة الكلية.</span>
            </div>
          </div>
        </div>
      </section>

      {{-- 6. المؤهلات --}}
      <section class="form-step-card" id="step6">
        <div class="step-card-header">
          <div class="step-header-right">
            <span class="step-number-badge">6</span>
            <div class="step-title-group">
              <h2 class="step-card-title">المؤهلات والشروط الإلزامية</h2>
              <p class="step-card-desc">الشهادات الأكاديمية والمهنية المطلوبة</p>
            </div>
          </div>
        </div>
        <div class="step-card-body">
          <div class="form-grid-3">
            <div class="form-group">
              <label class="form-label" for="minDegree">المؤهل العلمي الأدنى <span class="req-star">*</span></label>
              <select id="minDegree" class="form-select">
                <option value="bachelor" selected>بكالوريوس</option>
                <option value="diploma">دبلوم متوسط</option>
                <option value="master">ماجستير</option>
                <option value="phd">دكتوراه</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="minExpYears">الحد الأدنى لسنوات الخبرة</label>
              <input type="number" id="minExpYears" class="form-input" min="0" max="20" value="0">
            </div>
            <div class="form-group">
              <label class="form-label" for="minGpa">الحد الأدنى للمعدل التراكمي</label>
              <input type="text" id="minGpa" class="form-input" placeholder="مثال: 3.0 من 4">
            </div>
          </div>
          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label">اللغات المطلوبة</label>
              <div class="tags-cloud-wrapper" id="languagesTags">
                <button type="button" class="tag-add-btn" onclick="promptAddTag('languagesTags', '{{ $tagFields['languagesTags'][1] }}')"><span>{{ $tagFields['languagesTags'][0] }}</span></button>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">الشهادات المهنية المفضلة</label>
              <div class="tags-cloud-wrapper" id="certificationsTags">
                <button type="button" class="tag-add-btn" onclick="promptAddTag('certificationsTags', '{{ $tagFields['certificationsTags'][1] }}')"><span>{{ $tagFields['certificationsTags'][0] }}</span></button>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="additionalRequirements">شروط ومتطلبات إضافية</label>
            <textarea id="additionalRequirements" class="form-textarea" rows="2" placeholder="مثل: اجتياز اختبار تقني، أو توفر مشاريع على GitHub"></textarea>
          </div>
        </div>
      </section>

      {{-- 7. الراتب والمزايا --}}
      <section class="form-step-card" id="step7">
        <div class="step-card-header">
          <div class="step-header-right">
            <span class="step-number-badge">7</span>
            <div class="step-title-group">
              <h2 class="step-card-title">نطاق الراتب والمزايا الوظيفية</h2>
              <p class="step-card-desc">حزمة المكافآت والبدلات الخاصة بالفرصة</p>
            </div>
          </div>
        </div>
        <div class="step-card-body">
          <div class="form-grid-4">
            <div class="form-group">
              <label class="form-label" for="minSalary">الحد الأدنى للراتب</label>
              <input type="text" id="minSalary" class="form-input font-poppins" inputmode="numeric">
            </div>
            <div class="form-group">
              <label class="form-label" for="maxSalary">الحد الأقصى للراتب</label>
              <input type="text" id="maxSalary" class="form-input font-poppins" inputmode="numeric">
            </div>
            <div class="form-group">
              <label class="form-label" for="currencySelect">العملة</label>
              <select id="currencySelect" class="form-select">
                <option value="jod" selected>دينار أردني (JOD)</option>
                <option value="usd">دولار أمريكي (USD)</option>
                <option value="sar">ريال سعودي (SAR)</option>
                <option value="aed">درهم إماراتي (AED)</option>
                <option value="egp">جنيه مصري (EGP)</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="payPeriod">دورة الدفع</label>
              <select id="payPeriod" class="form-select">
                <option value="monthly" selected>شهرياً</option>
                <option value="yearly">سنوياً</option>
                <option value="hourly">بالساعة</option>
              </select>
            </div>
          </div>

          <label class="inline-check"><input type="checkbox" id="negotiableSalary"><span>الراتب قابل للتفاوض (يظهر "الراتب تنافسي يحدد بعد المقابلة" في البطاقة)</span></label>

          <div class="form-group">
            <label class="form-label">المزايا والتعويضات الإضافية</label>
            <div class="perks-checkbox-grid">
              @foreach($perks as $perk)
                <label class="perk-checkbox-label {{ $loop->index < 4 ? 'checked' : '' }}">
                  <input type="checkbox" {{ $loop->index < 4 ? 'checked' : '' }} style="display:none;">
                  <span class="perk-custom-checkbox">{{ $loop->index < 4 ? '✓' : '' }}</span>
                  <span class="perk-name">{{ $perk }}</span>
                </label>
              @endforeach
            </div>
          </div>
        </div>
      </section>
    </div>

    {{-- العمود الجانبي --}}
    <div class="job-side-column">

      <div class="side-panel-card">
        <div class="panel-header"><h3 class="panel-title"><span>جاهزية الوظيفة للتوصية</span></h3></div>
        <div class="readiness-gauge-box">
          <div class="gauge-circle-outer">
            <svg class="gauge-svg" viewBox="0 0 100 100">
              <defs>
                <linearGradient id="gaugeGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#35D0FF"/><stop offset="100%" stop-color="#2F68FF"/>
                </linearGradient>
              </defs>
              <circle class="gauge-bg-ring" cx="50" cy="50" r="45"></circle>
              <circle class="gauge-fill-ring" id="aiReadinessRing" cx="50" cy="50" r="45"></circle>
            </svg>
            <div class="gauge-center-text">
              <span class="gauge-percentage" id="aiReadinessPct">0%</span>
              <span class="gauge-label">جاهزة</span>
            </div>
          </div>
          <div class="ai-toggle-box">
            <div class="ai-toggle-info">
              <span class="ai-toggle-title">تضمين في محرك التوصيات AI</span>
              <span class="ai-toggle-sub">توجيه مباشر للطلاب المطابقين</span>
            </div>
            <label class="switch-control"><input type="checkbox" checked><span class="switch-slider"></span></label>
          </div>
        </div>
      </div>

      <div class="side-panel-card">
        <div class="panel-header"><h3 class="panel-title"><span>مواعيد الوظيفة</span></h3></div>
        <div class="form-group">
          <label class="form-label" for="scheduledPublishDate">تاريخ النشر المجدول</label>
          <input type="date" id="scheduledPublishDate" class="form-input">
        </div>
        <div class="form-group">
          <label class="form-label" for="applyDeadline">آخر موعد للتقديم <span class="req-star">*</span></label>
          <input type="date" id="applyDeadline" class="form-input">
        </div>
        <div class="form-group">
          <label class="form-label" for="workStartDate">تاريخ بدء العمل المتوقع</label>
          <input type="date" id="workStartDate" class="form-input">
        </div>
      </div>

      <div class="side-panel-card">
        <div class="panel-header"><h3 class="panel-title"><span>خيارات النشر والظهور</span></h3></div>
        <div class="publish-options">
          <label class="inline-check"><input type="checkbox" checked><span>إبراز الوظيفة في استكشاف الطلاب (Featured)</span></label>
          <label class="inline-check"><input type="checkbox" checked><span>إرسال تنبيه للطلاب المطابقين بنسبة 80%+</span></label>
          <label class="inline-check"><input type="checkbox"><span>إدراجها في نشرة الفرص الأسبوعية</span></label>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ========== الشريط السفلي الثابت ========== --}}
<div class="sticky-action-bar" id="jobActionBar" style="display:none;">
  <div class="action-bar-status"><span>أكمل الحقول الإلزامية (*) قبل نشر الوظيفة</span></div>
  <div class="action-bar-buttons">
    <button type="button" class="btn-bar-ghost" onclick="switchView('list')">إلغاء</button>
    <button type="button" class="btn-bar-outline" onclick="saveDraftJob()">حفظ كمسودة</button>
    <button type="button" class="btn-bar-outline" onclick="openStudentPreviewModal()">معاينة كما تظهر للطلاب</button>
    <button type="button" class="btn-bar-primary" onclick="publishJobNow()">نشر الوظيفة الآن</button>
  </div>
</div>

{{-- ========== النوافذ المنبثقة ========== --}}
<div class="modal-backdrop" id="modalStudentPreview">
  <div class="modal-dialog-box">
    <div class="modal-dialog-header">
      <h3 class="modal-title">معاينة بطاقة الوظيفة في واجهة الطالب</h3>
      <button type="button" class="modal-close-btn" onclick="closeStudentPreviewModal()" aria-label="إغلاق">✕</button>
    </div>
    <div class="modal-dialog-body">
      <div class="student-preview-card">
        <div class="sp-header">
          <div class="sp-company-info">
            <div class="sp-company-logo">NS</div>
            <div>
              <h4 id="spJobTitle" class="sp-title"></h4>
              <span id="spCompanyName" class="sp-company"></span>
            </div>
          </div>
        </div>
        <p id="spShortDesc" class="sp-desc"></p>
        <div class="sp-meta">
          <span>💼 نمط الدوام: <b id="spJobType"></b></span>
          <span>📍 نمط العمل: <b id="spWorkMode"></b></span>
          <span>💰 الراتب التقديري: <b id="spSalary"></b></span>
        </div>
        <div>
          <label class="sp-skills-label">المهارات المطلوبة للوظيفة:</label>
          <div class="tags-cloud-wrapper" id="spSkillsContainer"></div>
        </div>
      </div>
    </div>
    <div class="modal-dialog-footer">
      <button type="button" class="btn-bar-primary" onclick="closeStudentPreviewModal()">إغلاق المعاينة</button>
    </div>
  </div>
</div>

<div class="modal-backdrop" id="modalAddSkill">
  <div class="modal-dialog-box" style="max-width:480px;">
    <div class="modal-dialog-header">
      <h3 class="modal-title">إضافة مهارة جديدة</h3>
      <button type="button" class="modal-close-btn" onclick="closeAddSkillModal()" aria-label="إغلاق">✕</button>
    </div>
    <form onsubmit="submitNewSkill(event)">
      <div class="modal-dialog-body">
        <div class="form-group">
          <label class="form-label" for="modalSkillName">اسم المهارة <span class="req-star">*</span></label>
          <input type="text" id="modalSkillName" class="form-input" placeholder="مثال: Docker, FastAPI, NLP" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="modalSkillImportance">درجة الأهمية</label>
          <select id="modalSkillImportance" class="form-select">
            <option value="must">أساسية (Must)</option>
            <option value="important" selected>مهمة (Important)</option>
            <option value="nice">إضافية (Nice-to-have)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="modalSkillCategory">تصنيف المهارة</label>
          <select id="modalSkillCategory" class="form-select">
            <option value="تقنية (Technical)" selected>تقنية (Technical)</option>
            <option value="شخصية وناعمة (Soft Skills)">شخصية وناعمة (Soft Skills)</option>
            <option value="أدوات وحزم (Tools & Libraries)">أدوات وحزم (Tools &amp; Libraries)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="modalSkillWeight">أثر المهارة في المطابقة (%)</label>
          <input type="number" id="modalSkillWeight" class="form-input font-poppins" min="1" max="50" value="15">
        </div>
      </div>
      <div class="modal-dialog-footer">
        <button type="button" class="btn-bar-ghost" onclick="closeAddSkillModal()">إلغاء</button>
        <button type="submit" class="btn-bar-primary">إضافة المهارة</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-backdrop" id="modalJobDetails">
  <div class="modal-dialog-box" style="max-width:680px;">
    <div class="modal-dialog-header">
      <h3 class="modal-title"><span id="jdModalHeaderTitle">تفاصيل الوظيفة والفرصة</span></h3>
      <button type="button" class="modal-close-btn" onclick="closeJobDetailsModal()" aria-label="إغلاق">✕</button>
    </div>
    <div class="modal-dialog-body" id="jdModalContent"></div>
    <div class="modal-dialog-footer">
      <button type="button" class="btn-bar-ghost" onclick="closeJobDetailsModal()">إغلاق</button>
      <button type="button" class="btn-bar-outline" id="jdBtnEditAction" onclick="editJobFromModal()">تعديل في المحرر</button>
      <button type="button" class="btn-bar-primary" id="jdBtnStatusAction" onclick="toggleJobStatusFromModal()">تغيير الحالة</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="{{ asset('js/admin-JobManagement.js') }}"></script>
@endpush