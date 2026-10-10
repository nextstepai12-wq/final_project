<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>نتائج الاستبيان والتوصيات الذكية — NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}?v=7.0">
  <link rel="stylesheet" href="{{ asset('css/results.css') }}?v=7.0">
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}?v=7.0">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
</head>
<body class="results-page">

  <!-- ======================= HEADER ======================= -->
  @include('partials.header')
  <script src="{{ asset('js/header-index.js') }}"></script>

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

          <!-- TOP MAJORS (cards are generated from the API) -->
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
                  <span><i class="legend-dot legend-avg"></i> المتوسط العام</span>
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
        {{-- غيّري أسماء الـ routes حسب مشروعك. إذا الـ route مش موجود بيظهر # بدل ما تنهار الصفحة --}}
        <a href="{{ Route::has('quiz') ? route('quiz') : '#' }}" class="btn-action btn-retake">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
          <span>إعادة الاختبار</span>
        </a>

        <button type="button" class="btn-action btn-plan" id="btnOpenPlanModal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          <span>استعراض الخطة الدراسية</span>
        </button>

        <a href="{{ Route::has('chatbot') ? route('chatbot') : '#' }}" class="btn-action btn-primary-cta">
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
          <h2 class="plan-modal-title">الخطة الدراسية الأكاديمية الاسترشادية</h2>
          <p class="plan-modal-subtitle">مسار التخصص الموصى به: <b id="planModalMajorName" class="plan-modal-major-highlight">—</b></p>
        </div>
      </div>

      <div class="plan-modal-kpis">
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num" id="planModalTotalHours">132</span><span class="plan-kpi-lbl">ساعة معتمدة إجمالية</span></div>
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num">4</span><span class="plan-kpi-lbl">سنوات (8 فصول دراسية)</span></div>
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num" id="planModalDegree">بكالوريوس</span><span class="plan-kpi-lbl">الدرجة الأكاديمية</span></div>
        <div class="plan-modal-kpi-item"><span class="plan-kpi-num" id="planModalMatchPct" style="color:#059669;">—</span><span class="plan-kpi-lbl">نسبة التوافق مع قدراتك</span></div>
      </div>

      <div class="plan-modal-filter-bar">
        <div class="plan-modal-search-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="planModalSearchInput" placeholder="ابحث في المساقات بالاسم أو الرمز (مثل CS101 أو خوارزميات)...">
        </div>
        <div class="plan-modal-pills" id="planModalFilterPills">
          <button type="button" class="plan-pill-btn active" data-filter="all">جميع المساقات</button>
          <button type="button" class="plan-pill-btn" data-filter="major-req">إجباري تخصص</button>
          <button type="button" class="plan-pill-btn" data-filter="col-req">إجباري كلية</button>
          <button type="button" class="plan-pill-btn" data-filter="uni-req">متطلب جامعة</button>
          <button type="button" class="plan-pill-btn" data-filter="elective">اختياري</button>
        </div>
      </div>

      <div class="plan-year-tabs" id="planYearTabs">
        <button type="button" class="plan-year-tab active" data-year="1"><span>السنة الأولى</span><small></small></button>
        <button type="button" class="plan-year-tab" data-year="2"><span>السنة الثانية</span><small></small></button>
        <button type="button" class="plan-year-tab" data-year="3"><span>السنة الثالثة</span><small></small></button>
        <button type="button" class="plan-year-tab" data-year="4"><span>السنة الرابعة</span><small></small></button>
      </div>

      <div class="plan-modal-body" id="planModalBody"></div>

      <div class="plan-modal-footer">
        <button type="button" class="btn-plan-modal-secondary" id="btnPlanModalPrint">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
          <span>طباعة الخطة</span>
        </button>

        <a href="{{ Route::has('chatbot') ? route('chatbot') : '#' }}" class="btn-plan-modal-chat">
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
      <p class="reg-modal-subtitle">اختاري التخصص والجامعة اللذين ترغبين بتأكيدهما بناءً على نتائج استبيانك:</p>

      <div class="reg-cards-summary">
        <div class="reg-summary-item reg-major-item">
          <div class="reg-item-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
          </div>
          <div class="reg-item-details">
            <span class="reg-item-tag">التخصص</span>
            <div class="reg-uni-select-wrap">
              <select id="regModalMajorSelect" class="reg-uni-select" aria-label="اختر التخصص"></select>
            </div>
            <span class="reg-item-sub">نسبة التوافق: <b id="regModalMajorPct">—</b></span>
          </div>
        </div>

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

  <!-- ======================= FOOTER ======================= -->
  @include('partials.footer')
  <script src="{{ asset('js/floating-widgets.js') }}"></script>

  <!-- ======================= SCRIPT ======================= -->
  <script>
  document.addEventListener('DOMContentLoaded', async () => {

    /* ---------- Config ---------- */
    const RESULTS_URL  = '/student/results/data';
    const LOGIN_URL    = '/login';
    const REG_ENDPOINT = @json(route('student.registration.confirm'));
    const REG_REDIRECT = @json(route('student.study-plan-view'));

    // المتوسط العام (قيم افتراضية لحد ما يكون عندك متوسط حقيقي من الداتابيس)
    const AVG_SCORES = { analytical: 62, technical: 58, practical: 60, creative: 55, communicative: 60, leadership: 57 };

    // الأبعاد الستة (بنفس ترتيب محاور الرادار)
    const DIMENSIONS = [
      ['analytical',    'التفكير التحليلي'],
      ['technical',     'المهارات التقنية'],
      ['practical',     'الجانب العملي'],
      ['creative',      'الإبداع'],
      ['communicative', 'التواصل'],
      ['leadership',    'القيادة'],
    ];

    /* ---------- Helpers ---------- */
    const $  = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => [...r.querySelectorAll(s)];
    const clamp = n => Math.max(0, Math.min(100, Number(n) || 0));
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
    const tierFor = score =>
      score >= 80 ? ['high',   'توافق عالي'] :
      score >= 60 ? ['good',   'توافق جيد']  :
                    ['medium', 'توافق متوسط'];

    function openOverlay(el)  { if (!el) return; el.classList.add('open');    el.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
    function closeOverlay(el) { if (!el) return; el.classList.remove('open'); el.setAttribute('aria-hidden', 'true');  document.body.style.overflow = ''; }

    function wireOverlay(overlay, ...closeButtons) {
      if (!overlay) return;
      closeButtons.forEach(b => b && b.addEventListener('click', () => closeOverlay(overlay)));
      overlay.addEventListener('click', e => { if (e.target === overlay) closeOverlay(overlay); });
      document.addEventListener('keydown', e => { if (e.key === 'Escape' && overlay.classList.contains('open')) closeOverlay(overlay); });
    }

    /* ---------- Elements ---------- */
    const topName = $('.top-match-name');
    const topDesc = $('.top-match-desc');
    const topPct  = $('.match-circle .pct');
    const ring    = $('.ring-fill');
    const grid    = $('#majorsGrid');
    const cardTpl = $('#majorCardTpl');

    const matchOverlay = $('#resMatchModalOverlay');
    const planOverlay  = $('#studyPlanModalOverlay');
    const regOverlay   = $('#regConfirmModalOverlay');

    wireOverlay(matchOverlay, $('#resMatchModalClose'));
    wireOverlay(planOverlay,  $('#studyPlanModalClose'), $('#btnPlanModalCloseAction'));
    wireOverlay(regOverlay,   $('#regConfirmModalClose'));

    /* ---------- Footer YouTube popover ---------- */
    const trigger = $('.soon-trigger');
    const wrapper = $('.popover-wrapper');
    if (trigger && wrapper) {
      trigger.addEventListener('click', e => { e.preventDefault(); wrapper.classList.toggle('active'); });
      document.addEventListener('click', e => { if (!wrapper.contains(e.target)) wrapper.classList.remove('active'); });
    }

    /* ---------- Fetch ---------- */
    let data;
    try {
      const response = await fetch(RESULTS_URL, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
      if (response.status === 401) { window.location.href = LOGIN_URL; return; }
      if (!response.ok) throw new Error('تعذر جلب النتائج');
      data = await response.json();
    } catch (err) {
      console.error('تعذر تحميل نتيجة الاستبيان:', err);
      if (topName) topName.textContent = 'تعذر تحميل النتيجة';
      if (topDesc) topDesc.textContent = 'حدّثي الصفحة وحاولي مرة أخرى.';
      return;
    }

    const recommendations = data.recommendations || [];
    const otherMajors = data.other_majors || [];
    const top = data.top_match || recommendations[0];

    if (!data.has_results || !top) {
      if (topName) topName.textContent = 'لا توجد نتائج بعد';
      if (topDesc) topDesc.textContent = data.message || 'أكملي الاستبيان لعرض نتيجتك.';
      if (topPct)  topPct.innerHTML = '—<span>%</span>';
      return;
    }

    /* ---------- Hero ---------- */
    const topScore = clamp(top.match_percentage);
    const [, topTierText] = tierFor(topScore);

    topName.textContent = top.title || 'تخصص غير محدد';
    topDesc.textContent = top.ai_feedback || top.description || '';
    topPct.innerHTML = `${topScore}<span>%</span>`;
    ring.style.strokeDashoffset = (364.4 * (1 - topScore / 100)).toFixed(1);

    $('#heroTagPct').textContent     = `${topTierText} ${topScore}%`;
    $('#heroTagFaculty').textContent = top.deanship_name || 'جامعي';
    $('#heroTagDegree').textContent  = top.degree_type || '';
    $('#heroTags').hidden = false;

    const stars = $$('#heroStars svg');
    const filled = Math.max(1, Math.round(topScore / 20));
    stars.forEach((s, i) => { s.style.opacity = i < filled ? '1' : '0.25'; });
    $('#heroRatingNote').textContent =
      topScore >= 80 ? 'مطابقة عالية مع مهاراتك وميولك' :
      topScore >= 60 ? 'مطابقة جيدة مع مهاراتك وميولك'  :
                       'مطابقة متوسطة مع مهاراتك وميولك';
    $('#heroRating').hidden = false;

    /* ---------- Major cards ---------- */
    grid.replaceChildren();
    const cardsData = recommendations.slice(0, 6);

    function openMajorModal(major) {
      const score = clamp(major.match_percentage);
      const [tier, tierText] = tierFor(score);

      $('#resMatchPct').innerHTML = `${score}<span>%</span>`;
      const tierEl = $('#resMatchTier');
      tierEl.textContent = tierText;
      tierEl.className = `match-modal-tier tier-${tier}`;
      $('#resMatchUniName').textContent = major.title || '';
      $('#resMatchMajor').textContent = [major.degree_type, major.deanship_name].filter(Boolean).join(' — ');

      const extra = [];
      if (major.min_high_school_score) extra.push(`أدنى معدل قبول: ${major.min_high_school_score}%`);
      if (major.total_credit_hours)    extra.push(`الساعات المعتمدة: ${major.total_credit_hours}`);
      $('#resMatchDesc').textContent =
        [major.ai_feedback || major.description || '', extra.join(' | ')].filter(Boolean).join('\n\n');
      $('#resMatchDesc').style.whiteSpace = 'pre-line';

      // نخزّن الـ id (مش العنوان)
      $('#btnConfirmFromMajorModal').dataset.major = major.major_id || '';
      openOverlay(matchOverlay);
    }

    cardsData.forEach(major => {
      const score = clamp(major.match_percentage);
      const [tier, tierText] = tierFor(score);
      const card = cardTpl.content.firstElementChild.cloneNode(true);

      card.dataset.tier = tier;
      card.dataset.majorId = major.major_id;
      $('.uni-pct', card).innerHTML = `${score}<span>%</span>`;
      $('.uni-pct', card).classList.add(`tier-${tier}`);
      $('.uni-bar-fill', card).style.width = `${score}%`;
      $('.uni-bar-fill', card).classList.add(`tier-${tier}-bg`);
      $('.uni-name', card).textContent = major.title || 'تخصص غير محدد';
      $('.uni-tier-label', card).textContent = tierText;
      $('.uni-tier-label', card).classList.add(`tier-${tier}`);

      card.addEventListener('click', () => openMajorModal(major));
      card.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openMajorModal(major); } });
      grid.append(card);
    });

    /* ---------- Skills: radar + strengths ---------- */
    const toScore = v => Math.round(clamp((Number(v) || 0) * 33.33));
    const profile = top.profile || {};
    const youScores = DIMENSIONS.map(([key]) => toScore(profile[key]));
    const avgScores = DIMENSIONS.map(([key]) => AVG_SCORES[key]);

    const CX = 120, CY = 120, R = 85;
    const radarPoints = vals => vals.map((v, i) => {
      const a = (-90 + 60 * i) * Math.PI / 180;
      const r = R * clamp(v) / 100;
      return `${(CX + r * Math.cos(a)).toFixed(1)},${(CY + r * Math.sin(a)).toFixed(1)}`;
    }).join(' ');

    $('#radarYou').setAttribute('points', radarPoints(youScores));
    $('#radarAvg').setAttribute('points', radarPoints(avgScores));
    $$('.radar-label').forEach((el, i) => { if (DIMENSIONS[i]) el.textContent = DIMENSIONS[i][1]; });

    const sorted = DIMENSIONS
      .map(([key, label], i) => ({ label, score: youScores[i] }))
      .sort((a, b) => b.score - a.score);

    $$('.strength-row').forEach((row, i) => {
      const item = sorted[i];
      if (!item) return;
      $('.strength-label', row).textContent = item.label;
      $('.strength-bar-fill', row).style.width = `${item.score}%`;
      $('.strength-pct', row).textContent = `${item.score}%`;
    });

    /* ---------- Other majors (chips) ---------- */
    const otherTitles = otherMajors.map(m => m.title).filter(Boolean);
    const otherList = $('#otherMajorsList');
    otherList.replaceChildren();
    if (!otherTitles.length) {
      $('#otherMajorsSection').hidden = true;
    } else {
      otherTitles.forEach(title => {
        const chip = document.createElement('span');
        chip.className = 'major-chip';
        chip.innerHTML = '<span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>';
        chip.append(document.createTextNode(title));
        otherList.append(chip);
      });
    }

    /* ---------- Summary ---------- */
    const summary = data.summary || {};
    $('#sumDate').textContent = summary.completed_at
      ? new Intl.DateTimeFormat('ar', { dateStyle: 'long' }).format(new Date(summary.completed_at))
      : 'غير متاح';
    $('#sumQuestions').textContent = `${summary.answered_questions || 0} سؤال`;
    $('#sumDuration').textContent  = summary.duration_minutes ? `${summary.duration_minutes} دقائق` : 'غير متاح';

    /* ---------- Save locally (used by other pages) ---------- */
    try {
      localStorage.setItem('nextstep_quiz_result', JSON.stringify({
        topMajor: { name: top.title, percent: topScore, description: top.ai_feedback || top.description || '' },
        recommendations,
        otherMajors,
        takenAt: Date.now()
      }));
    } catch (err) { console.warn('تعذر حفظ النتيجة محليًا:', err); }

    /* =====================================================
       Registration modal
    ===================================================== */
    const majorSelect = $('#regModalMajorSelect');
    const majorPctEl  = $('#regModalMajorPct');
    const uniSelect   = $('#regModalUniSelect');

    // التوصيات (مع النسبة)
    recommendations.forEach(m => {
      if (!m.major_id) return;
      const s = clamp(m.match_percentage);
      const opt = new Option(`${m.title} (${s}% - ${tierFor(s)[1]})`, m.major_id);
      opt.dataset.title = m.title;
      opt.dataset.pct = `${s}% (${tierFor(s)[1]})`;
      opt.dataset.universityId = m.university_id ?? '';
      majorSelect.add(opt);
    });

    // التخصصات الأخرى (بدون نسبة) — لازم الـ API يرجّع major_id
    otherMajors.forEach(m => {
      if (!m.title || !m.major_id) return;
      const opt = new Option(m.title, m.major_id);
      opt.dataset.title = m.title;
      opt.dataset.pct = 'غير محسوبة';
      opt.dataset.universityId = m.university_id ?? '';
      majorSelect.add(opt);
    });

    const syncMajorPct = () => {
      const o = majorSelect.options[majorSelect.selectedIndex];
      majorPctEl.textContent = o?.dataset.pct || '—';
    };

    const syncUniFromMajor = () => {
      const uid = majorSelect.selectedOptions[0]?.dataset.universityId;
      if (uid) uniSelect.value = uid;
    };

    majorSelect.addEventListener('change', () => {
      syncMajorPct();
      syncUniFromMajor();
    });

    function openRegModal(majorId) {
      const wanted = String(majorId || top.major_id || '');
      const idx = [...majorSelect.options].findIndex(o => o.value === wanted);
      majorSelect.selectedIndex = idx >= 0 ? idx : 0;
      syncMajorPct();
      syncUniFromMajor();

      $('#regSuccessMsg').style.display = 'none';
      const btn = $('#btnSubmitReg');
      btn.disabled = false;
      btn.style.opacity = '';
      btn.innerHTML = '<span>تأكيد التسجيل الآن</span>';
      openOverlay(regOverlay);
    }

    $('#btnConfirmReg').addEventListener('click', () => openRegModal());

    $('#btnConfirmFromMajorModal').addEventListener('click', e => {
      const majorId = e.currentTarget.dataset.major;
      closeOverlay(matchOverlay);
      setTimeout(() => openRegModal(majorId), 150);
    });

    $('#regConfirmForm').addEventListener('submit', async e => {
      e.preventDefault();
      const btn = $('#btnSubmitReg');
      const msgBox = $('#regSuccessMsg');
      const msgText = $('#regSuccessText');

      if (!uniSelect.value || !majorSelect.value) {
        msgText.textContent = 'اختاري الجامعة والتخصص أولاً.';
        msgBox.style.display = 'flex';
        return;
      }

      btn.disabled = true;
      btn.style.opacity = '.7';

      const uniOpt   = uniSelect.options[uniSelect.selectedIndex];
      const majorOpt = majorSelect.options[majorSelect.selectedIndex];

      const payload = {
        university_id: Number(uniSelect.value),
        major_id: Number(majorSelect.value)
      };

      try {
        const res = await fetch(REG_ENDPOINT, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content
          },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        });

        const result = await res.json().catch(() => ({}));
        if (!res.ok) {
          throw new Error(result.message || Object.values(result.errors || {})[0]?.[0] || 'تعذر حفظ التسجيل.');
        }

        try { localStorage.setItem('nextstep_confirmed_registration', JSON.stringify(payload)); } catch (_) {}

        msgText.textContent = `تم تأكيد رغبتك بدراسة (${majorOpt.dataset.title || majorOpt.text}) في (${uniOpt.text}) بنجاح!`;
        msgBox.style.display = 'flex';
        btn.innerHTML = '<span>تم تأكيد التسجيل ✔</span>';
        if (REG_REDIRECT) setTimeout(() => { window.location.href = REG_REDIRECT; }, 1500);
      } catch (err) {
        console.error(err);
        btn.disabled = false;
        btn.style.opacity = '';
        msgText.textContent = err.message || 'تعذر تأكيد التسجيل، حاولي مرة أخرى.';
        msgBox.style.display = 'flex';
      }
    });

    /* =====================================================
       Study plan modal
       (بيانات استرشادية ثابتة — بدك تربطيها بالداتابيس لاحقًا)
    ===================================================== */
    const CAT_LABEL = { 'major-req': 'إجباري تخصص', 'col-req': 'إجباري كلية', 'uni-req': 'متطلب جامعة', 'elective': 'اختياري' };
    // [code, name, prereq, hours, cat, customLabel?]
    const PLAN = {
      1: { semesters: [
        { name: 'الفصل الدراسي الأول', color: '#2F68FF', courses: [
          ['CS101','مقدمة في البرمجة وحل المشكلات (Intro to Python)','لا يوجد',3,'major-req'],
          ['MATH101','تفاضل وتكامل 1 (Calculus I)','لا يوجد',3,'col-req'],
          ['ENG101','مهارات اللغة الإنجليزية العامة (English I)','لا يوجد',3,'uni-req'],
          ['CS102','مهارات الحاسوب وتطبيقات المكاتب المتقدمة','لا يوجد',3,'uni-req'],
          ['ARAB101','مهارات اللغة العربية والتعبير','لا يوجد',2,'uni-req'],
          ['UNI101','التفكير النقدي ومهارات الحياة الجامعية','لا يوجد',2,'uni-req']
        ]},
        { name: 'الفصل الدراسي الثاني', color: '#10B981', courses: [
          ['CS103','البرمجة كائنية التوجه (OOP - Java)','CS101',3,'major-req'],
          ['MATH102','تفاضل وتكامل 2 (Calculus II)','MATH101',3,'col-req'],
          ['PHYS101','فيزياء عامة للعلوم والتكنولوجيا (Physics)','لا يوجد',3,'col-req'],
          ['CS104','الرياضيات المتقطعة (Discrete Mathematics)','لا يوجد',3,'major-req'],
          ['ENG102','مهارات اللغة الإنجليزية المتقدمة والتقنية','ENG101',3,'uni-req'],
          ['ISLM101','الثقافة الإسلامية وقضايا معاصرة','لا يوجد',2,'uni-req']
        ]}
      ]},
      2: { semesters: [
        { name: 'الفصل الدراسي الأول', color: '#8B5CF6', courses: [
          ['CS201','هياكل البيانات والخوارزميات (Data Structures)','CS103',3,'major-req'],
          ['CS202','تنظيم وعمارة الحاسوب (Computer Architecture)','CS104',3,'major-req'],
          ['MATH201','الجبر الخطي والمصفوفات (Linear Algebra)','MATH101',3,'col-req'],
          ['STAT201','الاحتمالات والإحصاء التطبيقي للحوسبة','MATH101',3,'col-req'],
          ['CS203','تقنيات وتطوير تطبيقات الويب (Web Technologies)','CS101',3,'major-req'],
          ['ELEC201','مساق اختياري كلية 1','لا يوجد',3,'elective','اختياري كلية']
        ]},
        { name: 'الفصل الدراسي الثاني', color: '#F59E0B', courses: [
          ['CS204','نظم قواعد البيانات وتصميمها (Database Systems - SQL)','CS201',3,'major-req'],
          ['CS205','نظم التشغيل والعمليات (Operating Systems)','CS202',3,'major-req'],
          ['CS206','تصميم وتحليل الخوارزميات المتقدمة (Algorithms)','CS201',3,'major-req'],
          ['SWE201','أساسيات هندسة البرمجيات ودورة حياتها','CS103',3,'major-req'],
          ['ELEC202','مساق اختياري جامعة 1','لا يوجد',3,'elective','اختياري جامعة'],
          ['ENV101','البيئة والمجتمع والتنمية المستدامة','لا يوجد',2,'uni-req']
        ]}
      ]},
      3: { semesters: [
        { name: 'الفصل الدراسي الأول', color: '#EC4899', courses: [
          ['CS301','شبكات الحاسوب والاتصالات الرقمية (Networks)','CS205',3,'major-req'],
          ['CS302','الذكاء الاصطناعي وتعلم الآلة (AI & Machine Learning)','CS201',3,'major-req'],
          ['CS303','أمن المعلومات والأمن السيبراني (Cybersecurity)','CS201',3,'major-req'],
          ['CS304','نظرية الحوسبة واللغات الصورية (Computation)','CS104',3,'major-req'],
          ['ELEC301','اختياري تخصص: معالجة اللغات الطبيعية (NLP)','CS302',3,'elective','اختياري تخصص'],
          ['RES301','مناهج البحث العلمي وأخلاقيات المهنة','60 ساعة',2,'col-req']
        ]},
        { name: 'الفصل الدراسي الثاني', color: '#06B6D4', courses: [
          ['CS305','الحوسبة السحابية وهندسة الأنظمة (Cloud Computing)','CS301',3,'major-req'],
          ['CS306','تطوير تطبيقات الهواتف الذكية (Mobile Apps)','CS201',3,'major-req'],
          ['CS307','علم وتحليل البيانات الضخمة (Big Data)','CS204',3,'major-req'],
          ['ELEC302','اختياري تخصص: الرؤية الحاسوبية (Computer Vision)','CS302',3,'elective','اختياري تخصص'],
          ['ELEC303','مساق اختياري تخصص 3','لا يوجد',3,'elective','اختياري تخصص'],
          ['PRAC301','التدريب الميداني والعملي في الشركات التكنولوجية','90 ساعة',2,'major-req','تدريب عملي']
        ]}
      ]},
      4: { semesters: [
        { name: 'الفصل الدراسي الأول', color: '#3B82F6', courses: [
          ['CS401','مشروع التخرج 1 — البحث والتحليل والتصميم (Capstone I)','95 ساعة',3,'major-req'],
          ['CS402','الأنظمة الموزعة والمعالجة المتوازية (Distributed Systems)','CS301',3,'major-req'],
          ['ELEC401','اختياري تخصص: تقنيات البلوكشين وتطبيقاتها الحديثة','CS201',3,'elective','اختياري تخصص'],
          ['ELEC402','اختياري تخصص: تصميم واجهات وتجربة المستخدم (UI/UX)','لا يوجد',3,'elective','اختياري تخصص'],
          ['ELEC403','مساق اختياري جامعة 2','لا يوجد',3,'elective','اختياري جامعة']
        ]},
        { name: 'الفصل الدراسي الثاني (فصل التخرج)', color: '#10B981', courses: [
          ['CS403','مشروع التخرج 2 — التنفيذ والاختبار والمناقشة (Capstone II)','CS401',3,'major-req'],
          ['CS404','ريادة الأعمال وإدارة المشاريع الرقمية','لا يوجد',3,'col-req'],
          ['CS405','إنترنت الأشياء والأنظمة الذكية المدمجة (IoT)','CS301',3,'elective','اختياري تخصص'],
          ['SEM401','سيمينار وبحوث متقدمة في علوم الحاسوب','CS401',3,'major-req'],
          ['ELEC404','مساق اختياري حر','لا يوجد',3,'elective','اختياري حر']
        ]}
      ]}
    };

    const sumHours  = sem => sem.courses.reduce((t, c) => t + c[3], 0);
    const yearHours = y => PLAN[y].semesters.reduce((t, s) => t + sumHours(s), 0);
    const totalHours = [1, 2, 3, 4].reduce((t, y) => t + yearHours(y), 0);

    const planBody   = $('#planModalBody');
    const planSearch = $('#planModalSearchInput');
    const yearTabs   = $$('#planYearTabs .plan-year-tab');
    const pills      = $$('#planModalFilterPills .plan-pill-btn');
    let activeYear = 1, activeFilter = 'all', activeSearch = '';

    yearTabs.forEach(tab => { $('small', tab).textContent = `${yearHours(tab.dataset.year)} ساعة معتمدة`; });

    function renderPlan() {
      const query = activeSearch.trim().toLowerCase();
      let html = '<div style="padding:10px 14px;margin-bottom:12px;border-radius:10px;background:var(--ns-light);font-size:12.5px;color:var(--ns-gray);">خطة استرشادية نموذجية — قد تختلف المساقات والساعات حسب الجامعة والتخصص.</div>';
      let rendered = 0;

      PLAN[activeYear].semesters.forEach(sem => {
        const list = sem.courses.filter(c => {
          const [code, name, prereq, , cat] = c;
          const okCat = activeFilter === 'all' || cat === activeFilter;
          const okQ = !query || name.toLowerCase().includes(query) || code.toLowerCase().includes(query) || prereq.toLowerCase().includes(query);
          return okCat && okQ;
        });
        rendered += list.length;

        html += `
          <div class="plan-semester-card">
            <div class="plan-semester-title-row">
              <h3 class="plan-semester-title">
                <span class="plan-semester-accent-dot" style="background:${sem.color};"></span>
                <span>${esc(sem.name)}</span>
              </h3>
              <span class="plan-semester-hours">${sumHours(sem)} ساعة معتمدة (${sem.courses.length} مساقات)</span>
            </div>
            <div class="plan-courses-list">`;

        if (!list.length) {
          html += '<div style="padding:16px;text-align:center;color:var(--ns-gray);font-size:13px;background:var(--ns-light);border-radius:8px;">لا توجد مساقات في هذا الفصل تطابق الفلترة أو البحث الحالي.</div>';
        } else {
          list.forEach(([code, name, prereq, hours, cat, label]) => {
            const badge = cat === 'col-req' ? 'badge-col-req' : cat === 'uni-req' ? 'badge-uni-req' : cat === 'elective' ? 'badge-elective' : 'badge-major-req';
            html += `
              <div class="plan-course-row">
                <div class="plan-course-right">
                  <span class="plan-course-code">${esc(code)}</span>
                  <div class="plan-course-info">
                    <span class="plan-course-name">${esc(name)}</span>
                    <span class="plan-course-prereq">المتطلب السابق: <strong>${esc(prereq)}</strong></span>
                  </div>
                </div>
                <div class="plan-course-left">
                  <span class="plan-course-badge ${badge}">${esc(label || CAT_LABEL[cat])}</span>
                  <span class="plan-course-hours">${hours} س</span>
                </div>
              </div>`;
          });
        }
        html += '</div></div>';
      });

      if (!rendered && query) {
        html = `
          <div style="padding:36px 20px;text-align:center;color:var(--ns-gray);background:var(--ns-light);border-radius:16px;border:1.5px dashed var(--ns-border);">
            <h4 style="margin:0 0 6px;color:var(--ns-navy);font-size:15px;">لم يتم العثور على أي مساق</h4>
            <p style="margin:0;font-size:13px;">لا توجد مساقات تطابق "${esc(activeSearch)}" في هذه السنة. جرّبي كلمة بحث أخرى أو سنة أخرى.</p>
          </div>`;
      }
      planBody.innerHTML = html;
    }

    $('#btnOpenPlanModal').addEventListener('click', () => {
      $('#planModalMajorName').textContent  = top.title || '';
      $('#planModalDegree').textContent     = top.degree_type || 'بكالوريوس';
      $('#planModalMatchPct').textContent   = `${topScore}%`;
      $('#planModalTotalHours').textContent = totalHours;

      activeYear = 1; activeFilter = 'all'; activeSearch = '';
      planSearch.value = '';
      yearTabs.forEach(t => t.classList.toggle('active', t.dataset.year === '1'));
      pills.forEach(p => p.classList.toggle('active', p.dataset.filter === 'all'));
      renderPlan();
      openOverlay(planOverlay);
    });

    yearTabs.forEach(tab => tab.addEventListener('click', () => {
      yearTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      activeYear = parseInt(tab.dataset.year || '1', 10);
      renderPlan();
    }));

    pills.forEach(pill => pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      activeFilter = pill.dataset.filter || 'all';
      renderPlan();
    }));

    planSearch.addEventListener('input', e => { activeSearch = e.target.value; renderPlan(); });
    $('#btnPlanModalPrint').addEventListener('click', () => window.print());
  });
  </script>

</body>
</html>