@extends('layouts.student')

@section('title', 'نتائج الاستبيان والتوصيات الذكية | NextStep AI')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/results.css') }}?v=7.0">
@endpush

@section('content')

  <!-- ======================= MAIN ======================= -->
  <main class="results-wrap">
    <div class="results-inner">

      <!-- INTRO -->
      <section class="results-intro">
        <div class="results-intro-content">
          <h1 class="results-title">نتائج استكشافك الأكاديمي وتوصيات الذكاء الاصطناعي</h1>
        </div>

        <div class="results-journey" aria-label="مراحل رحلة الاستكشاف">
          <div class="journey-step is-done">
            <div class="journey-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div>
            <span class="journey-label">الاختبار الذكي</span>
            <span class="journey-status">مكتمل</span>
          </div>
          <div class="journey-line is-done"></div>

          <div class="journey-step is-done">
            <div class="journey-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg></div>
            <span class="journey-label">تحليل القدرات</span>
            <span class="journey-status">مكتمل</span>
          </div>
          <div class="journey-line is-active"></div>

          <div class="journey-step is-current">
            <div class="journey-circle"><span class="pulse-core"></span></div>
            <span class="journey-label">النتائج والتوصيات</span>
            <span class="journey-status">أنتِ هنا الآن</span>
          </div>
          <div class="journey-line"></div>

          <div class="journey-step is-upcoming">
            <div class="journey-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <span class="journey-label">الخطة والجامعة</span>
            <span class="journey-status">الخطوة القادمة</span>
          </div>
        </div>
      </section>

      <!-- ======================= DASHBOARD ======================= -->
      <div class="results-dashboard">

        <!-- ===== MAIN COLUMN ===== -->
        <div class="dash-main">

          <!-- TOP MATCH -->
          <article class="top-match">
            <div class="match-circle-wrap">
              <svg class="match-ring" viewBox="0 0 140 140" aria-hidden="true">
                <circle class="ring-track" cx="70" cy="70" r="58"></circle>
                <circle class="ring-fill" cx="70" cy="70" r="58" stroke-dasharray="364.4" stroke-dashoffset="364.4"></circle>
              </svg>
              <div class="match-circle">
                <div class="pct">—<span>%</span></div>
                <div class="pct-label">نسبة التوافق</div>
              </div>
            </div>

            <div class="top-match-info">
              <div class="top-match-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l9 4.5-9 4.5-9-4.5z"/><path d="M3 6.5v6c0 2.5 4 4.5 9 4.5s9-2 9-4.5v-6"/></svg>
                <span>التخصص الأول المقترح</span>
              </div>

              <h2 class="top-match-name">جارٍ تحميل النتيجة...</h2>
              <p class="top-match-desc"></p>

              <div class="top-match-tags" id="heroTags" hidden>
                <span class="match-tag-pill">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                  <span id="heroTagPct"></span>
                </span>
                <span class="match-tag-pill">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
                  <span id="heroTagFaculty"></span>
                </span>
                <span class="match-tag-pill">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                  <span id="heroTagDegree"></span>
                </span>
              </div>

              <div class="top-match-rating" id="heroRating" hidden>
                <div class="stars" id="heroStars">
                  <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                  <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                  <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                  <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                  <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <span class="rating-note" id="heroRatingNote"></span>
              </div>
            </div>
          </article>

          <!-- TOP MAJORS -->
          <section id="majorsSection">
            <div class="section-title">
              <div class="section-title-start">
                <span class="section-dot"></span>
                <h3>التخصصات الأعلى توافقًا</h3>
              </div>
              <span class="section-title-note">اضغطي على أي تخصص لعرض تفاصيل التوافق</span>
            </div>

            <div class="uni-grid" id="majorsGrid"></div>
          </section>

          <!-- SKILLS -->
          <section>
            <div class="section-title">
              <div class="section-title-start">
                <span class="section-dot"></span>
                <h3>تحليل المهارات ونقاط القوة</h3>
              </div>
              <span class="section-title-note">مقارنة أدائك مقابل المتوسط العام للطلبة</span>
            </div>

            <div class="skills-row">
              <div class="skills-card radar-card">
                <div class="skills-card-head" style="width:100%;">
                  <h4>مقارنة مهاراتك العامة</h4>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>

                <svg class="radar-chart" viewBox="0 0 240 240" aria-label="رسم بياني لمقارنة المهارات">
                  <polygon class="radar-grid" points="120,35 193.6,77.5 193.6,162.5 120,205 46.4,162.5 46.4,77.5"></polygon>
                  <polygon class="radar-grid" points="120,77.5 156.8,98.75 156.8,141.25 120,162.5 83.2,141.25 83.2,98.75"></polygon>

                  <line class="radar-axis" x1="120" y1="120" x2="120" y2="35"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="193.6" y2="77.5"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="193.6" y2="162.5"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="120" y2="205"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="46.4" y2="162.5"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="46.4" y2="77.5"></line>

                  <polygon class="radar-avg" id="radarAvg" points="120,120 120,120 120,120 120,120 120,120 120,120"></polygon>
                  <polygon class="radar-you" id="radarYou" points="120,120 120,120 120,120 120,120 120,120 120,120"></polygon>

                  <text class="radar-label" x="120" y="18" text-anchor="middle"></text>
                  <text class="radar-label" x="212" y="70" text-anchor="start"></text>
                  <text class="radar-label" x="212" y="174" text-anchor="start"></text>
                  <text class="radar-label" x="120" y="226" text-anchor="middle"></text>
                  <text class="radar-label" x="28" y="174" text-anchor="end"></text>
                  <text class="radar-label" x="28" y="70" text-anchor="end"></text>
                </svg>

                <div class="radar-legend">
                  <span><i class="legend-dot legend-you"></i> أنتِ (نتيجتك)</span>
                  <span id="legendAvgWrap"><i class="legend-dot legend-avg"></i> المتوسط العام</span>
                </div>
              </div>

              <div class="skills-card strength-card">
                <div class="skills-card-head">
                  <h4>نقاط القوة الأكاديمية والمهنية</h4>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                </div>

                <div class="strength-list">
                  <div class="strength-row"><span class="strength-label">—</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row"><span class="strength-label">—</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row"><span class="strength-label">—</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row"><span class="strength-label">—</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row"><span class="strength-label">—</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row"><span class="strength-label">—</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                </div>
              </div>
            </div>
          </section>

          <!-- OTHER MAJORS -->
          <section id="otherMajorsSection">
            <div class="section-title">
              <div class="section-title-start">
                <span class="section-dot"></span>
                <h3>تخصصات أخرى تناسب معدلك</h3>
              </div>
            </div>

            <div class="majors-card">
              <div class="majors-list" id="otherMajorsList"></div>
            </div>
          </section>

        </div>

        <!-- ===== SIDEBAR ===== -->
        <aside class="dash-side">

          <div class="side-card summary-card">
            <div class="side-card-head">
              <div class="head-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
              </div>
              <h4>ملخص التقييم</h4>
            </div>

            <div class="summary-rows">
              <div class="summary-row"><span>تاريخ الاختبار</span><b id="sumDate">—</b></div>
              <div class="summary-row"><span>عدد الأسئلة</span><b id="sumQuestions">—</b></div>
              <div class="summary-row"><span>الوقت المستغرق</span><b id="sumDuration">—</b></div>
              <div class="summary-row"><span>الحالة</span><span class="status-pill">مكتمل</span></div>
            </div>
          </div>

          <div class="side-card next-card">
            <div class="side-card-head">
              <div class="head-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
              </div>
              <h4>خطوتك التالية</h4>
            </div>

            <p>اكتشفي خطتك الدراسية المقترحة وتعرفي على متطلبات القبول في الجامعات التي تناسب تخصصك.</p>

            <button type="button" class="btn-next-cta" id="btnConfirmReg">
              <span>أكدي تسجيلي</span>
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
          </div>

        </aside>
      </div>

      <!-- ======================= ACTIONS ======================= -->
      <div class="results-actions">
        <a href="{{ route('student.quiz') }}" class="btn-action btn-retake">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
          <span>إعادة الاختبار</span>
        </a>

        <button type="button" class="btn-action btn-plan" id="btnOpenPlanModal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          <span>استعراض الخطة الدراسية</span>
        </button>

        <a href="{{ route('student.chatbot') }}" class="btn-action btn-primary-cta">
          <span>تواصل مع المرشد الذكي</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </a>
      </div>

    </div>
  </main>

  <!-- ======================= CARD TEMPLATE ======================= -->
  <template id="majorCardTpl">
    <div class="uni-card" role="button" tabindex="0">
      <div class="uni-card-top">
        <div class="uni-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="uni-pct"></div>
      </div>
      <div class="uni-bar"><div class="uni-bar-fill"></div></div>
      <div class="uni-name"></div>
      <div class="uni-university" style="font-size:12px;opacity:.75;margin-top:2px;"></div>
      <div class="uni-bottom-row">
        <span class="uni-tier-label"></span>
        <span class="uni-cta-hint">عرض التفاصيل ←</span>
      </div>
    </div>
  </template>

  <!-- ======================= STUDY PLAN MODAL ======================= -->
  <div class="match-modal-overlay" id="studyPlanModalOverlay" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="plan-modal-box">
      <button class="match-modal-close" id="studyPlanModalClose" type="button" aria-label="إغلاق">&times;</button>

      <div class="plan-modal-header">
        <div class="plan-modal-badge-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div>
          <h2 class="plan-modal-title">الخطة الدراسية للتخصص</h2>
          <p class="plan-modal-subtitle">مسار التخصص الموصى به: <b id="planModalMajorName" class="plan-modal-major-highlight">—</b></p>
        </div>
      </div>

      <div class="plan-modal-kpis">
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num" id="planModalTotalHours">—</span><span class="plan-kpi-lbl">ساعة معتمدة إجمالية</span></div>
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num" id="planModalYears">—</span><span class="plan-kpi-lbl">سنوات دراسية</span></div>
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num" id="planModalDegree">بكالوريوس</span><span class="plan-kpi-lbl">الدرجة الأكاديمية</span></div>
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num" id="planModalMatchPct" style="color:#059669;">—</span><span class="plan-kpi-lbl">نسبة التوافق مع قدراتك</span></div>
      </div>

      <div class="plan-modal-filter-bar">
        <div class="plan-modal-search-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="planModalSearchInput" placeholder="ابحث في المساقات بالاسم أو الرمز...">
        </div>
        <div class="plan-modal-pills" id="planModalFilterPills">
          <button type="button" class="plan-pill-btn active" data-filter="all">جميع المساقات</button>
          <button type="button" class="plan-pill-btn" data-filter="required">إجباري</button>
          <button type="button" class="plan-pill-btn" data-filter="elective">اختياري</button>
        </div>
      </div>

      <div class="plan-year-tabs" id="planYearTabs"></div>

      <div class="plan-modal-body" id="planModalBody"></div>

      <div class="plan-modal-footer">
        <button type="button" class="btn-plan-modal-secondary" id="btnPlanModalPrint">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
          <span>طباعة الخطة</span>
        </button>

        <a href="{{ route('student.chatbot') }}" class="btn-plan-modal-chat">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>استشيري المرشد الذكي حول الخطة</span>
        </a>

        <button type="button" class="btn-plan-modal-close-action" id="btnPlanModalCloseAction"><span>إغلاق</span></button>
      </div>
    </div>
  </div>

  <!-- ======================= MAJOR DETAILS MODAL ======================= -->
  <div class="match-modal-overlay" id="resMatchModalOverlay" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="match-modal-box">
      <button class="match-modal-close" id="resMatchModalClose" type="button" aria-label="إغلاق">&times;</button>

      <div class="match-modal-circle">
        <div class="match-modal-pct" id="resMatchPct">—<span>%</span></div>
      </div>

      <span class="match-modal-tier" id="resMatchTier">—</span>

      <h3 id="resMatchUniName">—</h3>

      <p class="match-modal-major-label">التفاصيل: <b id="resMatchMajor">—</b></p>

      <p class="match-modal-desc" id="resMatchDesc">—</p>

      <div class="match-modal-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
        <span>هذه النسبة محسوبة بناءً على نتيجة استبيانك الذكي</span>
      </div>

      <button type="button" class="match-modal-retake" id="btnConfirmFromMajorModal" style="margin-top:10px;background:var(--ns-mint);color:#071233;border:none;">
        <span>أكدي تسجيلي في هذا التخصص ←</span>
      </button>
    </div>
  </div>

  <!-- ======================= REGISTRATION MODAL ======================= -->
  <div class="match-modal-overlay" id="regConfirmModalOverlay" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="reg-modal-box">
      <button class="match-modal-close" id="regConfirmModalClose" type="button" aria-label="إغلاق">&times;</button>

      <div class="reg-modal-badge-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
      </div>

      <h3 class="reg-modal-title">تأكيد التسجيل الأكاديمي</h3>
      <p class="reg-modal-subtitle">اختاري الجامعة ثم التخصص، وأدخلي رقمك الجامعي لتأكيد تسجيلك:</p>

      <div class="reg-cards-summary">
        <!-- الجامعة أولاً -->
        <div class="reg-summary-item reg-uni-item">
          <div class="reg-item-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
          </div>
          <div class="reg-item-details">
            <span class="reg-item-tag">الجامعة</span>
            <div class="reg-uni-select-wrap">
              <select id="regModalUniSelect" class="reg-uni-select" aria-label="اختر الجامعة">
                <option value="">اختاري الجامعة</option>
                @foreach ($universities as $university)
                  <option value="{{ $university->id }}">{{ $university->name }}</option>
                @endforeach
              </select>
            </div>
            <span class="reg-item-sub">المقر الأكاديمي: <b>فلسطين</b></span>
          </div>
        </div>

        <!-- ثم التخصص (يتعبى حسب الجامعة) -->
        <div class="reg-summary-item reg-major-item">
          <div class="reg-item-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          </div>
          <div class="reg-item-details">
            <span class="reg-item-tag">التخصص</span>
            <div class="reg-uni-select-wrap">
              <select id="regModalMajorSelect" class="reg-uni-select" aria-label="اختر التخصص" disabled>
                <option value="">اختاري الجامعة أولاً</option>
              </select>
            </div>
            <span class="reg-item-sub">نسبة التوافق: <b id="regModalMajorPct">—</b></span>
          </div>
        </div>
      </div>

      <form class="reg-modal-form" id="regConfirmForm">
        <div class="reg-form-row">
          <label for="regStudentName">اسم الطالب / الطالبة</label>
          <div class="reg-input-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <input type="text" id="regStudentName" value="{{ auth()->user()->name ?? '' }}" readonly>
          </div>
        </div>

        <div class="reg-form-row">
          <label for="regStudentEmail">البريد الإلكتروني</label>
          <div class="reg-input-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <input type="email" id="regStudentEmail" value="{{ auth()->user()->email ?? '' }}" readonly>
          </div>
        </div>

        <div class="reg-form-row">
          <label for="regUniNumber">الرقم الجامعي</label>
          <div class="reg-input-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 10h4M7 14h10"/></svg>
            <input type="text" id="regUniNumber" dir="ltr" maxlength="30" placeholder="أدخل رقمك الجامعي" autocomplete="off">
          </div>
        </div>

        <div class="reg-success-msg" id="regSuccessMsg" style="display:none;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <span id="regSuccessText"></span>
        </div>

        <div class="reg-modal-actions">
          <button type="submit" class="btn-confirm-submit" id="btnSubmitReg">
            <span>تأكيد التسجيل الآن</span>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

  /* ===================== Config ===================== */
  const CFG = {
    resultsUrl : @json(route('student.results.data')),
    loginUrl   : @json(url('/login')),
    planUrl    : @json(url('/student/study-plan-data')),
    regEndpoint: @json(route('student.registration.confirm')),
    regRedirect: @json(route('student.study-plan-view')),
    existingUniNumber: @json(auth()->user()?->profile?->student_number),
  };

  const ALL_MAJORS   = @json($majors);       // [{id,title,university_id}]
  const UNIVERSITIES = @json($universities); // [{id,name}]
  const uniName    = id => UNIVERSITIES.find(u => Number(u.id) === Number(id))?.name || '';
  const majorUniId = id => ALL_MAJORS.find(m => Number(m.id) === Number(id))?.university_id ?? null;

  const DIMENSIONS = [
    ['analytical',    'التفكير التحليلي'],
    ['technical',     'المهارات التقنية'],
    ['practical',     'الجانب العملي'],
    ['creative',      'الإبداع'],
    ['communicative', 'التواصل'],
    ['leadership',    'القيادة'],
  ];

  /* ===================== State ===================== */
  const state = {
    top: null, topScore: 0,
    recs: [], others: [],
    uniNumber: CFG.existingUniNumber,
    plan: null, year: 1, filter: 'all', search: '',
  };

  /* ===================== Helpers ===================== */
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const clamp = n => Math.max(0, Math.min(100, Number(n) || 0));
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
  const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';
  const tierFor = score =>
    score >= 80 ? ['high',   'توافق عالي'] :
    score >= 60 ? ['good',   'توافق جيد']  :
                  ['medium', 'توافق متوسط'];

  const openOverlay  = o => { if (!o) return; o.classList.add('open');    o.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; };
  const closeOverlay = o => { if (!o) return; o.classList.remove('open'); o.setAttribute('aria-hidden', 'true');  document.body.style.overflow = ''; };

  /* ===================== Elements ===================== */
  const el = {
    topName: $('.top-match-name'), topDesc: $('.top-match-desc'),
    topPct: $('.match-circle .pct'), ring: $('.ring-fill'),
    grid: $('#majorsGrid'), cardTpl: $('#majorCardTpl'),
    matchOverlay: $('#resMatchModalOverlay'),
    planOverlay: $('#studyPlanModalOverlay'),
    regOverlay: $('#regConfirmModalOverlay'),
    majorSelect: $('#regModalMajorSelect'), majorPct: $('#regModalMajorPct'),
    uniSelect: $('#regModalUniSelect'), uniNumber: $('#regUniNumber'),
    planBody: $('#planModalBody'), planSearch: $('#planModalSearchInput'),
    pills: $$('#planModalFilterPills .plan-pill-btn'),
  };

  /* ===================== Overlays ===================== */
  function wireOverlay(overlay, ...btns) {
    if (!overlay) return;
    btns.forEach(b => b && b.addEventListener('click', () => closeOverlay(overlay)));
    overlay.addEventListener('click', e => { if (e.target === overlay) closeOverlay(overlay); });
  }
  wireOverlay(el.matchOverlay, $('#resMatchModalClose'));
  wireOverlay(el.planOverlay,  $('#studyPlanModalClose'), $('#btnPlanModalCloseAction'));
  wireOverlay(el.regOverlay,   $('#regConfirmModalClose'));
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    [el.matchOverlay, el.planOverlay, el.regOverlay].forEach(o => o?.classList.contains('open') && closeOverlay(o));
  });

  /* ===================== Registration modal ===================== */
  function showRegMsg(text, isError = false) {
    const box = $('#regSuccessMsg');
    $('#regSuccessText').textContent = text;
    box.classList.toggle('is-error', isError);
    box.style.display = 'flex';
  }

  const syncMajorPct = () => {
    el.majorPct.textContent = el.majorSelect.selectedOptions[0]?.dataset.pct || '—';
  };

  // يبني قائمة التخصصات حسب الجامعة المختارة فقط
  function fillMajorSelect(preferredMajorId = null) {
    const uid = Number(el.uniSelect.value) || null;
    el.majorSelect.innerHTML = '';

    if (!uid) {
      el.majorSelect.disabled = true;
      el.majorSelect.add(new Option('اختاري الجامعة أولاً', ''));
      el.majorPct.textContent = '—';
      return;
    }

    const recById = new Map(state.recs.map(m => [String(m.major_id), m]));
    const rows = ALL_MAJORS
      .filter(m => Number(m.university_id) === uid)
      .map(m => ({ m, rec: recById.get(String(m.id)) }))
      .sort((a, b) => clamp(b.rec?.match_percentage) - clamp(a.rec?.match_percentage));

    if (!rows.length) {
      el.majorSelect.disabled = true;
      el.majorSelect.add(new Option('لا توجد تخصصات لهذه الجامعة', ''));
      el.majorPct.textContent = '—';
      return;
    }

    el.majorSelect.disabled = false;
    el.majorSelect.add(new Option('اختاري التخصص', ''));
    rows.forEach(({ m, rec }) => {
      const s = rec ? clamp(rec.match_percentage) : null;
      const opt = new Option(s !== null ? `${m.title} (${s}% - ${tierFor(s)[1]})` : m.title, m.id);
      opt.dataset.title = m.title;
      opt.dataset.pct = s !== null ? `${s}% (${tierFor(s)[1]})` : 'غير محسوبة';
      el.majorSelect.add(opt);
    });

    if (preferredMajorId && [...el.majorSelect.options].some(o => o.value === String(preferredMajorId))) {
      el.majorSelect.value = String(preferredMajorId);
    }
    syncMajorPct();
  }

  el.uniSelect.addEventListener('change', () => fillMajorSelect());
  el.majorSelect.addEventListener('change', syncMajorPct);

  function openRegModal(majorId) {
    if (!state.top) return;
    const wanted = majorId || state.top.major_id || '';
    const uid = majorUniId(wanted);

    el.uniSelect.value = uid ? String(uid) : '';
    fillMajorSelect(wanted);
    el.uniNumber.value = state.uniNumber || '';

    $('#regSuccessMsg').style.display = 'none';
    const btn = $('#btnSubmitReg');
    btn.disabled = false; btn.style.opacity = '';
    btn.innerHTML = '<span>تأكيد التسجيل الآن</span>';
    openOverlay(el.regOverlay);
  }

  $('#btnConfirmReg').addEventListener('click', () => {
    if (!state.top) return alert('النتائج غير جاهزة بعد.');
    openRegModal();
  });

  $('#btnConfirmFromMajorModal').addEventListener('click', e => {
    const majorId = e.currentTarget.dataset.major;
    closeOverlay(el.matchOverlay);
    setTimeout(() => openRegModal(majorId), 150);
  });

  $('#regConfirmForm').addEventListener('submit', async e => {
    e.preventDefault();
    const btn = $('#btnSubmitReg');
    const number = el.uniNumber.value.trim();

    if (!CFG.regEndpoint)      return showRegMsg('خدمة التسجيل غير متاحة حالياً.', true);
    if (!el.uniSelect.value)   return showRegMsg('اختاري الجامعة أولاً.', true);
    if (!el.majorSelect.value) return showRegMsg('اختاري التخصص.', true);
    if (!number)               return showRegMsg('أدخلي رقمك الجامعي.', true);

    btn.disabled = true; btn.style.opacity = '.7';
    const uniOpt = el.uniSelect.selectedOptions[0];
    const majorOpt = el.majorSelect.selectedOptions[0];

    try {
      const res = await fetch(CFG.regEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
        credentials: 'same-origin',
        body: JSON.stringify({
          university_id: Number(el.uniSelect.value),
          major_id: Number(el.majorSelect.value),
          student_number: number,
        }),
      });
      const result = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(Object.values(result.errors || {})[0]?.[0] || result.message || 'تعذر حفظ التسجيل.');

      state.uniNumber = result.student_number || number;
      showRegMsg(`تم تأكيد تسجيلك في (${majorOpt.dataset.title || majorOpt.text}) — ${uniOpt.text}. رقمك الجامعي: ${state.uniNumber}`);
      btn.innerHTML = '<span>تم تأكيد التسجيل ✔</span>';
      if (CFG.regRedirect) setTimeout(() => { window.location.href = CFG.regRedirect; }, 2500);
    } catch (err) {
      console.error(err);
      btn.disabled = false; btn.style.opacity = '';
      showRegMsg(err.message || 'تعذر تأكيد التسجيل، حاولي مرة أخرى.', true);
    }
  });

  /* ===================== Study plan modal (من القاعدة) ===================== */
  const hoursOf = list => list.reduce((t, c) => t + (Number(c.hours) || 0), 0);
  const semName = n => `الفصل الدراسي ${({1:'الأول',2:'الثاني',3:'الصيفي'})[n] || n}`;

  const byYearSem = () => {
    const years = {};
    (state.plan?.courses || []).forEach(c => { ((years[c.year] ??= {})[c.semester] ??= []).push(c); });
    return years;
  };

  function buildYearTabs() {
    const grouped = byYearSem();
    const years = Object.keys(grouped).map(Number).sort((a, b) => a - b);
    const names = ['الأولى','الثانية','الثالثة','الرابعة','الخامسة','السادسة','السابعة'];
    $('#planYearTabs').innerHTML = years.map((y, i) => {
      const h = hoursOf(Object.values(grouped[y]).flat());
      return `<button type="button" class="plan-year-tab ${i === 0 ? 'active' : ''}" data-year="${y}"><span>السنة ${names[y-1] || y}</span><small>${h} ساعة معتمدة</small></button>`;
    }).join('');
    state.year = years[0] || 1;
    $('#planModalYears').textContent = years.length || '—';
    $$('#planYearTabs .plan-year-tab').forEach(tab => tab.addEventListener('click', () => {
      $$('#planYearTabs .plan-year-tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      state.year = parseInt(tab.dataset.year, 10);
      renderPlan();
    }));
  }

  function renderPlan() {
    const query = state.search.trim().toLowerCase();
    const sems = byYearSem()[state.year] || {};
    let html = '', rendered = 0;

    Object.keys(sems).map(Number).sort((a, b) => a - b).forEach(n => {
      const all = sems[n];
      const list = all.filter(c => {
        const okCat = state.filter === 'all'
          || (state.filter === 'elective' && c.elective)
          || (state.filter === 'required' && !c.elective);
        const okQ = !query || (c.name || '').toLowerCase().includes(query) || (c.code || '').toLowerCase().includes(query);
        return okCat && okQ;
      });
      rendered += list.length;

      html += `
        <div class="plan-semester-card">
          <div class="plan-semester-title-row">
            <h3 class="plan-semester-title"><span>${esc(semName(n))}</span></h3>
            <span class="plan-semester-hours">${hoursOf(all)} ساعة معتمدة (${all.length} مساقات)</span>
          </div>
          <div class="plan-courses-list">
            ${list.length ? list.map(c => {
              const pre = Array.isArray(c.prereq) ? c.prereq : [];
              return `
              <div class="plan-course-row">
                <div class="plan-course-right">
                  <span class="plan-course-code">${esc(c.code || '—')}</span>
                  <div class="plan-course-info">
                    <span class="plan-course-name">${esc(c.name || '')}</span>
                    <span class="plan-course-prereq">المتطلب السابق: <strong>${esc(pre.length ? pre.join('، ') : 'لا يوجد')}</strong></span>
                  </div>
                </div>
                <div class="plan-course-left">
                  <span class="plan-course-badge ${c.elective ? 'badge-elective' : 'badge-major-req'}">${c.elective ? 'اختياري' : 'إجباري'}</span>
                  <span class="plan-course-hours">${esc(c.hours ?? 0)} س</span>
                </div>
              </div>`;
            }).join('')
            : '<div style="padding:16px;text-align:center;">لا توجد مساقات تطابق الفلترة أو البحث.</div>'}
          </div>
        </div>`;
    });

    el.planBody.innerHTML = (rendered || !query) ? html : '<div style="padding:36px;text-align:center;">لم يتم العثور على أي مساق.</div>';
  }

  $('#btnOpenPlanModal').addEventListener('click', async () => {
    if (!state.top) return alert('النتائج غير جاهزة بعد.');

    $('#planModalMajorName').textContent = state.top.title || '';
    $('#planModalDegree').textContent    = state.top.degree_type || 'بكالوريوس';
    $('#planModalMatchPct').textContent  = `${state.topScore}%`;
    $('#planModalTotalHours').textContent = '—';
    $('#planModalYears').textContent      = '—';
    $('#planYearTabs').innerHTML = '';
    state.filter = 'all'; state.search = ''; el.planSearch.value = '';
    el.pills.forEach(p => p.classList.toggle('active', p.dataset.filter === 'all'));

    el.planBody.innerHTML = '<div style="padding:30px;text-align:center;">جارٍ تحميل الخطة...</div>';
    openOverlay(el.planOverlay);

    try {
      const uid = majorUniId(state.top.major_id);
      const qs  = uid ? `?university_id=${encodeURIComponent(uid)}` : '';
      const res = await fetch(`${CFG.planUrl}/${encodeURIComponent(state.top.major_id)}${qs}`, {
        headers: { Accept: 'application/json' }, credentials: 'same-origin',
      });
      if (!res.ok) throw new Error('plan request failed');
      state.plan = await res.json();
    } catch (err) { console.error(err); state.plan = null; }

    if (!state.plan?.available) {
      el.planBody.innerHTML = '<div style="padding:36px;text-align:center;">الخطة الدراسية لهذا التخصص غير متوفرة حالياً.</div>';
      return;
    }
    $('#planModalTotalHours').textContent = state.plan.total_hours;
    buildYearTabs();
    renderPlan();
  });

  el.pills.forEach(pill => pill.addEventListener('click', () => {
    el.pills.forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    state.filter = pill.dataset.filter || 'all';
    renderPlan();
  }));
  el.planSearch.addEventListener('input', e => { state.search = e.target.value; renderPlan(); });
  $('#btnPlanModalPrint').addEventListener('click', () => window.print());

  /* ===================== Renderers ===================== */
  function renderHero(top) {
    const [, tierText] = tierFor(state.topScore);
    el.topName.textContent = top.title || 'تخصص غير محدد';
    el.topDesc.textContent = top.ai_feedback || top.description || '';
    el.topPct.innerHTML = `${state.topScore}<span>%</span>`;
    el.ring.style.strokeDashoffset = (364.4 * (1 - state.topScore / 100)).toFixed(1);

    $('#heroTagPct').textContent = `${tierText} ${state.topScore}%`;
    $('#heroTagFaculty').textContent =
      [uniName(top.university_id ?? majorUniId(top.major_id)), top.deanship_name].filter(Boolean).join(' — ') || 'جامعي';
    $('#heroTagDegree').textContent = top.degree_type || '';
    $('#heroTags').hidden = false;

    const filled = Math.max(1, Math.round(state.topScore / 20));
    $$('#heroStars svg').forEach((s, i) => { s.style.opacity = i < filled ? '1' : '0.25'; });
    $('#heroRatingNote').textContent =
      state.topScore >= 80 ? 'مطابقة عالية مع مهاراتك وميولك' :
      state.topScore >= 60 ? 'مطابقة جيدة مع مهاراتك وميولك'  :
                             'مطابقة متوسطة مع مهاراتك وميولك';
    $('#heroRating').hidden = false;
  }

  function openMajorModal(major) {
    const score = clamp(major.match_percentage);
    const [tier, tierText] = tierFor(score);

    $('#resMatchPct').innerHTML = `${score}<span>%</span>`;
    const tierEl = $('#resMatchTier');
    tierEl.textContent = tierText;
    tierEl.className = `match-modal-tier tier-${tier}`;
    $('#resMatchUniName').textContent = major.title || '';

    const mu = major.university_id ?? majorUniId(major.major_id);
    $('#resMatchMajor').textContent =
      [uniName(mu), major.degree_type, major.deanship_name].filter(Boolean).join(' — ');

    const extra = [];
    if (major.min_high_school_score) extra.push(`أدنى معدل قبول: ${major.min_high_school_score}%`);
    if (major.total_credit_hours)    extra.push(`الساعات المعتمدة: ${major.total_credit_hours}`);
    const desc = $('#resMatchDesc');
    desc.textContent = [major.ai_feedback || major.description || '', extra.join(' | ')].filter(Boolean).join('\n\n');
    desc.style.whiteSpace = 'pre-line';

    $('#btnConfirmFromMajorModal').dataset.major = major.major_id || '';
    openOverlay(el.matchOverlay);
  }

  function renderCards() {
    el.grid.replaceChildren();
    state.recs.slice(0, 6).forEach(major => {
      const score = clamp(major.match_percentage);
      const [tier, tierText] = tierFor(score);
      const card = el.cardTpl.content.firstElementChild.cloneNode(true);

      card.dataset.tier = tier;
      card.dataset.majorId = major.major_id;
      $('.uni-pct', card).innerHTML = `${score}<span>%</span>`;
      $('.uni-pct', card).classList.add(`tier-${tier}`);
      $('.uni-bar-fill', card).style.width = `${score}%`;
      $('.uni-bar-fill', card).classList.add(`tier-${tier}-bg`);
      $('.uni-name', card).textContent = major.title || 'تخصص غير محدد';
      $('.uni-university', card).textContent = uniName(major.university_id ?? majorUniId(major.major_id));
      $('.uni-tier-label', card).textContent = tierText;
      $('.uni-tier-label', card).classList.add(`tier-${tier}`);

      card.addEventListener('click', () => openMajorModal(major));
      card.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openMajorModal(major); } });
      el.grid.append(card);
    });
  }

  /* المتوسط يُعرض فقط إذا رجع من الـ API (بدون قيم وهمية) */
  function renderSkills(data, top) {
    const skills  = data.skills || {};
    const student = skills.student
      || Object.fromEntries(DIMENSIONS.map(([k]) => [k, clamp((Number(top.profile?.[k]) || 0) * 33.33)])); // fallback (0-3)
    const average = skills.average || null;

    const youScores = DIMENSIONS.map(([k]) => Math.round(clamp(student[k])));
    const avgScores = average ? DIMENSIONS.map(([k]) => Math.round(clamp(average[k]))) : null;

    const CX = 120, CY = 120, R = 85;
    const pts = vals => vals.map((v, i) => {
      const a = (-90 + 60 * i) * Math.PI / 180, r = R * clamp(v) / 100;
      return `${(CX + r * Math.cos(a)).toFixed(1)},${(CY + r * Math.sin(a)).toFixed(1)}`;
    }).join(' ');

    $('#radarYou').setAttribute('points', pts(youScores));
    if (avgScores) {
      $('#radarAvg').setAttribute('points', pts(avgScores));
    } else {
      $('#radarAvg').style.display = 'none';
      $('#legendAvgWrap').style.display = 'none';
    }
    $$('.radar-label').forEach((t, i) => { if (DIMENSIONS[i]) t.textContent = DIMENSIONS[i][1]; });

    const sorted = DIMENSIONS.map(([, label], i) => ({ label, score: youScores[i] })).sort((a, b) => b.score - a.score);
    $$('.strength-row').forEach((row, i) => {
      const item = sorted[i];
      if (!item) return;
      $('.strength-label', row).textContent = item.label;
      $('.strength-bar-fill', row).style.width = `${item.score}%`;
      $('.strength-pct', row).textContent = `${item.score}%`;
    });
  }

  function renderOthers() {
    const list = $('#otherMajorsList');
    list.replaceChildren();
    const titles = state.others.map(m => m.title).filter(Boolean);
    if (!titles.length) { $('#otherMajorsSection').hidden = true; return; }
    titles.forEach(title => {
      const chip = document.createElement('span');
      chip.className = 'major-chip';
      chip.innerHTML = '<span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>';
      chip.append(document.createTextNode(title));
      list.append(chip);
    });
  }

  function renderSummary(summary = {}) {
    $('#sumDate').textContent = summary.completed_at
      ? new Intl.DateTimeFormat('ar', { dateStyle: 'long' }).format(new Date(summary.completed_at))
      : 'غير متاح';
    $('#sumQuestions').textContent = `${summary.answered_questions || 0} سؤال`;
    $('#sumDuration').textContent  = summary.duration_minutes ? `${summary.duration_minutes} دقائق` : 'غير متاح';
  }

  /* ===================== Init ===================== */
  (async function init() {
    let data;
    try {
      const res = await fetch(CFG.resultsUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
      if (res.status === 401) { window.location.href = CFG.loginUrl; return; }
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      data = await res.json();
    } catch (err) {
      console.error('تعذر تحميل نتيجة الاستبيان:', err);
      el.topName.textContent = 'تعذر تحميل النتيجة';
      el.topDesc.textContent = 'حدّثي الصفحة وحاولي مرة أخرى.';
      return;
    }

    state.recs   = data.recommendations || [];
    state.others = data.other_majors || [];
    const top = data.top_match || state.recs[0];

    if (!data.has_results || !top) {
      el.topName.textContent = 'لا توجد نتائج بعد';
      el.topDesc.textContent = data.message || 'أكملي الاستبيان لعرض نتيجتك.';
      el.topPct.innerHTML = '—<span>%</span>';
      return;
    }

    state.top = top;
    state.topScore = clamp(top.match_percentage);

    renderHero(top);
    renderCards();
    renderSkills(data, top);
    renderOthers();
    renderSummary(data.summary);
  })();

});
</script>
@endpush
