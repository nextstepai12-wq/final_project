<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>نتائج الاستبيان — NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/results.css') }}">
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">


</head>
<body>

<!-- ======================= HEADER ======================= -->
@include('partials.header')
<script src="{{ asset('js/header-index.js') }}"></script>
<!-- ======================= RESULTS ======================= -->
<div class="results-wrap">
  <div class="results-inner">

    <!-- INTRO: no local header here — page relies on the shared
         header-index.js like the rest of the site. Only a small
         status badge marks that the test was already submitted. -->
    <div class="results-intro">

      <div class="results-intro-row">
        <span class="results-eyebrow">
          <i class="eyebrow-dot"></i>
          قدمتِ الاختبار بنجاح
        </span>

        <p class="results-lead">
          أحسنتِ! لقد أكملتِ الاختبار الذكي بنجاح، وهذه نظرة شاملة على أدائك ومهاراتك وأقرب التخصصات والجامعات لك.
        </p>
      </div>

      <!-- Signature journey strip: mirrors the path / point / destination
           motif from the universities hero map, scaled to a dashboard header -->


    </div>


    <!-- ======================= DASHBOARD ======================= -->
    <div class="results-dashboard">

      <!-- ===== MAIN (LEFT) COLUMN ===== -->
      <div class="dash-main">

        <!-- Top match: main recommended major -->
        <div class="top-match">

          <div class="match-circle-wrap">
            <svg class="match-ring" viewBox="0 0 140 140">
              <circle class="ring-track" cx="70" cy="70" r="60"></circle>
              <circle class="ring-fill" cx="70" cy="70" r="60"
                stroke-dasharray="377" stroke-dashoffset="22.6"></circle>
            </svg>
            <div class="match-circle">
              <div class="pct">94<span>%</span></div>
              <div class="pct-label">نسبة التوافق</div>
            </div>
          </div>

          <div class="top-match-info">
            <span class="top-match-tag">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 2l9 4.5-9 4.5-9-4.5 9-4.5z"/><path d="M3 6.5v6c0 2.5 4 4.5 9 4.5s9-2 9-4.5v-6"/></svg>
              التخصص الأول المقترح
            </span>

            <div class="top-match-name">علوم الحاسوب</div>

            <p class="top-match-desc">تخصص يناسب تفكيرك المنطقي وشغفك بحل المشاكل باستخدام التكنولوجيا، وفيه فرص عمل واسعة ومتنوعة.</p>

            <div class="top-match-stars" aria-label="تقييم 5 من 5">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
          </div>

          <div class="top-match-art">
            <svg viewBox="0 0 120 120" fill="none">
              <circle cx="60" cy="60" r="52" fill="rgba(255,255,255,.06)"/>
              <circle cx="60" cy="60" r="36" fill="rgba(255,255,255,.09)"/>
              <path d="M60 40l32 16-32 16-32-16 32-16z" stroke="rgba(255,255,255,.85)" stroke-width="2.2" stroke-linejoin="round"/>
              <path d="M42 60v14c0 5 8 10 18 10s18-5 18-10V60" stroke="rgba(255,255,255,.85)" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
          </div>

        </div>

        <!-- University compatibility -->
        <div class="section-title">
          <span class="section-title-main"><span class="dot"></span>نسبة التوافق مع الجامعات</span>
          <span class="section-title-note">اضغطي على أي جامعة لتفاصيل التوافق</span>
        </div>

        <div class="uni-grid">

          <div class="uni-card" data-uni-id="1">
            <div class="uni-card-top">
              <div class="uni-icon tier-high-bg" style="background:rgba(52,211,153,0.14);color:var(--uni-mint);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
              </div>
              <div class="uni-pct tier-high">92<span>%</span></div>
            </div>
            <div class="uni-bar"><div class="uni-bar-fill tier-high-bg" style="width:92%;"></div></div>
            <div class="uni-name">جامعة النجاح الوطنية</div>
            <div class="uni-tier-label tier-high">توافق عالي</div>
          </div>

          <div class="uni-card" data-uni-id="6">
            <div class="uni-card-top">
              <div class="uni-icon" style="background:rgba(2,132,199,0.1);color:var(--uni-blue);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
              </div>
              <div class="uni-pct tier-good">68<span>%</span></div>
            </div>
            <div class="uni-bar"><div class="uni-bar-fill tier-good-bg" style="width:68%;"></div></div>
            <div class="uni-name">جامعة القدس</div>
            <div class="uni-tier-label tier-good">توافق جيد</div>
          </div>

          <div class="uni-card" data-uni-id="2">
            <div class="uni-card-top">
              <div class="uni-icon" style="background:rgba(100,116,139,0.12);color:var(--uni-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
              </div>
              <div class="uni-pct tier-medium">45<span>%</span></div>
            </div>
            <div class="uni-bar"><div class="uni-bar-fill tier-medium-bg" style="width:45%;"></div></div>
            <div class="uni-name">جامعة بيرزيت</div>
            <div class="uni-tier-label tier-medium">توافق متوسط</div>
          </div>

        </div>


        <!-- Skills: radar + strengths -->
        <div class="section-title">
          <span class="section-title-main"><span class="dot"></span>ليش هاد التوافق؟</span>
          <span class="section-title-note">تحليل مهاراتك مقابل المتوسط العام</span>
        </div>

        <div class="skills-row">

          <div class="skills-card radar-card">

            <h3>مقارنة مهاراتك</h3>

            <svg class="radar-chart" viewBox="0 0 240 240">

              <!-- شبكة خلفية -->
              <polygon class="radar-grid" points="120,35 193.6,77.5 193.6,162.5 120,205 46.4,162.5 46.4,77.5"></polygon>
              <polygon class="radar-grid" points="120,77.5 156.8,98.75 156.8,141.25 120,162.5 83.2,141.25 83.2,98.75"></polygon>

              <!-- محاور -->
              <line class="radar-axis" x1="120" y1="120" x2="120" y2="35"></line>
              <line class="radar-axis" x1="120" y1="120" x2="193.6" y2="77.5"></line>
              <line class="radar-axis" x1="120" y1="120" x2="193.6" y2="162.5"></line>
              <line class="radar-axis" x1="120" y1="120" x2="120" y2="205"></line>
              <line class="radar-axis" x1="120" y1="120" x2="46.4" y2="162.5"></line>
              <line class="radar-axis" x1="120" y1="120" x2="46.4" y2="77.5"></line>

              <!-- المتوسط العام -->
              <polygon class="radar-avg" points="120,62.2 167.1,92.8 164.2,145.5 120,169.3 71.4,148.1 68.5,90.3"></polygon>

              <!-- أنت -->
              <polygon class="radar-you" points="120,38.4 187,81.3 184.8,157.4 120,192.3 61.1,154 51.5,80.5"></polygon>

              <!-- تسميات المحاور -->
              <text class="radar-label" x="120" y="16" text-anchor="middle">التفكير التحليلي</text>
              <text class="radar-label" x="212" y="66" text-anchor="start">حل المشكلات</text>
              <text class="radar-label" x="212" y="176" text-anchor="start">الرياضيات</text>
              <text class="radar-label" x="120" y="228" text-anchor="middle">البرمجة</text>
              <text class="radar-label" x="28" y="176" text-anchor="end">الإبداع</text>
              <text class="radar-label" x="28" y="66" text-anchor="end">الأداء الأكاديمي</text>

            </svg>

            <div class="radar-legend">
              <span><i class="legend-dot legend-you"></i> أنت</span>
              <span><i class="legend-dot legend-avg"></i> المتوسط العام</span>
            </div>

          </div>


          <div class="skills-card strength-card">

            <div class="strength-card-head">
              <h3>نقاط القوة</h3>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
            </div>

            <div class="strength-list">

              <div class="strength-row">
                <span class="strength-label">التفكير التحليلي</span>
                <div class="strength-bar"><div class="strength-bar-fill" style="width:96%;"></div></div>
                <span class="strength-pct">96%</span>
              </div>

              <div class="strength-row">
                <span class="strength-label">حل المشكلات</span>
                <div class="strength-bar"><div class="strength-bar-fill" style="width:91%;"></div></div>
                <span class="strength-pct">91%</span>
              </div>

              <div class="strength-row">
                <span class="strength-label">الرياضيات</span>
                <div class="strength-bar"><div class="strength-bar-fill" style="width:88%;"></div></div>
                <span class="strength-pct">88%</span>
              </div>

              <div class="strength-row">
                <span class="strength-label">البرمجة</span>
                <div class="strength-bar"><div class="strength-bar-fill" style="width:85%;"></div></div>
                <span class="strength-pct">85%</span>
              </div>

              <div class="strength-row">
                <span class="strength-label">الإبداع</span>
                <div class="strength-bar"><div class="strength-bar-fill" style="width:80%;"></div></div>
                <span class="strength-pct">80%</span>
              </div>

              <div class="strength-row">
                <span class="strength-label">الأداء الأكاديمي</span>
                <div class="strength-bar"><div class="strength-bar-fill" style="width:93%;"></div></div>
                <span class="strength-pct">93%</span>
              </div>

            </div>

          </div>

        </div>


        <!-- Other suggested majors -->
        <div class="section-title">
          <span class="section-title-main"><span class="dot"></span>تخصصات أخرى تناسبك</span>
        </div>
        <div class="majors-card">
          <div class="majors-list">
            <span class="major-chip">
              <span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>
              الذكاء الاصطناعي
            </span>
            <span class="major-chip">
              <span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>
              الأمن السيبراني
            </span>
            <span class="major-chip">
              <span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>
              هندسة الحاسوب
            </span>
            <span class="major-chip">
              <span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>
              علم البيانات
            </span>
            <span class="major-chip">
              <span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>
              نظم المعلومات
            </span>
          </div>
        </div>

      </div>


      <!-- ===== SIDEBAR (RIGHT) COLUMN ===== -->
      <div class="dash-side">

        <div class="side-card">
          <div class="side-card-head">
            <h3>ملخص النتيجة</h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12h6M9 16h6M9 8h6M5 4h14a1 1 0 0 1 1 1v15l-3-2-3 2-3-2-3 2-3-2-3 2V5a1 1 0 0 1 1-1z"/></svg>
          </div>

          <div class="summary-row">
            <span>تاريخ الاختبار</span>
            <b>16 أغسطس 2026</b>
          </div>

          <div class="summary-row">
            <span>عدد الأسئلة</span>
            <b>24 سؤال</b>
          </div>

          <div class="summary-row">
            <span>الوقت المستغرق</span>
            <b>12 دقيقة</b>
          </div>

          <div class="summary-row">
            <span>الحالة</span>
            <span class="status-pill">مكتمل</span>
          </div>
        </div>


        <div class="side-card next-card">
          <div class="side-card-head">
            <h3>خطوتك التالية</h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
          </div>

          <div class="next-art">
            <svg viewBox="0 0 100 100" fill="none">
              <circle cx="50" cy="50" r="42" stroke="rgba(255,255,255,.35)" stroke-width="2"/>
              <circle cx="50" cy="50" r="27" stroke="rgba(255,255,255,.55)" stroke-width="2"/>
              <circle cx="50" cy="50" r="12" fill="rgba(255,255,255,.9)"/>
            </svg>
          </div>

          <p>استكشفي التخصصات والجامعات المتوافقة معك وابدئي رحلتك الجامعية من هون.</p>

          <a href="universities.html" class="next-cta">استكشفي الآن ←</a>
        </div>


        <div class="side-card quote-card">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M7.17 6A5.17 5.17 0 0 0 2 11.17V18h6.83v-6.83H4.83A2.17 2.17 0 0 1 7 9a2 2 0 0 0 .17-3zM17.17 6A5.17 5.17 0 0 0 12 11.17V18h6.83v-6.83h-4A2.17 2.17 0 0 1 17 9a2 2 0 0 0 .17-3z"/></svg>
          <p>مستقبلك يُصنع من قراراتك اليوم، وأنتِ على الطريق الصحيح!</p>
        </div>

      </div>

    </div>


    <!-- Actions -->
    <div class="results-actions">
      <a href="quiz.html" class="btn-retake">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
        إعادة الاختبار
      </a>
      <a href="../fronted/chatbot.html" class="btn-continue">
        تواصل مع مرشد
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      </a>
    </div>

  </div>
</div>


<!-- ======================= MATCH PERCENTAGE MODAL (نسبة التوافق مع الجامعة) ======================= -->
<div class="match-modal-overlay" id="resMatchModalOverlay">
  <div class="match-modal-box">

    <button class="match-modal-close" id="resMatchModalClose" type="button" aria-label="إغلاق">&times;</button>

    <div class="match-modal-circle">
      <div class="match-modal-pct" id="resMatchPct">—<span>%</span></div>
    </div>

    <span class="match-modal-tier" id="resMatchTier">—</span>

    <h3 id="resMatchUniName">—</h3>

    <p class="match-modal-major-label">
      التخصص المقترح: <b id="resMatchMajor">—</b>
    </p>

    <p id="resMatchDesc">—</p>

    <div class="match-modal-note">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 16v-4M12 8h.01"/><circle cx="12" cy="12" r="10"/></svg>
      <span>هاي النسبة محسوبة بناءً على نتيجة استبيانك الذكي</span>
    </div>

    <a href="#" id="resMatchCta" class="match-modal-retake">شاهدي صفحة الجامعة ←</a>

  </div>
</div>
@include('partials.footer')

<!-- ======================= FOOTER ======================= -->
<script>
document.addEventListener('DOMContentLoaded', async () => {
  const topName = document.querySelector('.top-match-name');
  const topDesc = document.querySelector('.top-match-desc');
  const topPercent = document.querySelector('.match-circle .pct');
  const ring = document.querySelector('.ring-fill');
  const grid = document.querySelector('.uni-grid');
  const cards = [...document.querySelectorAll('.uni-grid .uni-card')];

  if (topName) topName.textContent = 'جارٍ تحميل النتيجة...';
  if (topDesc) topDesc.textContent = '';
  cards.forEach(card => card.hidden = true);

  const trigger = document.querySelector('.soon-trigger');
  const wrapper = document.querySelector('.popover-wrapper');

  if (trigger && wrapper) {
    trigger.addEventListener('click', event => {
      event.preventDefault();
      wrapper.classList.toggle('active');
    });

    document.addEventListener('click', event => {
      if (!wrapper.contains(event.target) && !trigger.contains(event.target)) {
        wrapper.classList.remove('active');
      }
    });
  }

  try {
    const response = await fetch('/student/results/data', {
      headers: { Accept: 'application/json' }
    });

    if (response.status === 401) {
      window.location.href = '/login';
      return;
    }

    if (!response.ok) throw new Error('تعذر جلب النتائج');

    const data = await response.json();
    const recommendations = data.recommendations || [];
    const top = data.top_match || recommendations[0];

    if (!data.has_results || !top) {
      if (topName) topName.textContent = 'لا توجد نتائج بعد';
      if (topDesc) topDesc.textContent = data.message || 'أكمل الاستبيان لعرض نتيجتك.';
      return;
    }

    if (topName) topName.textContent = top.title || 'تخصص غير محدد';
    if (topDesc) topDesc.textContent = top.ai_feedback || top.description || '';

    const topScore = Math.max(0, Math.min(100, Number(top.match_percentage) || 0));
    if (topPercent) topPercent.innerHTML = `${topScore}<span>%</span>`;
    if (ring) ring.style.strokeDashoffset = `${377 * (1 - topScore / 100)}`;

    const sectionHeading = grid?.previousElementSibling?.querySelector('.section-title-main');
    if (sectionHeading?.lastChild) {
      sectionHeading.lastChild.textContent = 'التخصصات الأعلى توافقًا';
    }

    const tierFor = score =>
      score >= 80 ? ['tier-high', 'توافق عالي'] :
      score >= 60 ? ['tier-good', 'توافق جيد'] :
      ['tier-medium', 'توافق متوسط'];

    cards.forEach((card, index) => {
      const major = recommendations[index];
      if (!major) return;

      card.hidden = false;
      card.dataset.majorId = major.major_id;

      const score = Math.max(0, Math.min(100, Number(major.match_percentage) || 0));
      const [tierClass, tierText] = tierFor(score);

      card.querySelector('.uni-name').textContent = major.title || 'تخصص غير محدد';

      const percent = card.querySelector('.uni-pct');
      percent.classList.remove('tier-high', 'tier-good', 'tier-medium');
      percent.classList.add(tierClass);
      percent.innerHTML = `${score}<span>%</span>`;

      const label = card.querySelector('.uni-tier-label');
      label.classList.remove('tier-high', 'tier-good', 'tier-medium');
      label.classList.add(tierClass);
      label.textContent = tierText;

      const bar = card.querySelector('.uni-bar-fill');
      if (bar) {
        bar.classList.remove('tier-high-bg', 'tier-good-bg', 'tier-medium-bg');
        bar.classList.add(`${tierClass}-bg`);
        bar.style.width = `${score}%`;
      }
    });

    const labels = {
      analytical: 'التفكير التحليلي',
      technical: 'المهارات التقنية',
      creative: 'الإبداع',
      practical: 'الجانب العملي',
      communicative: 'التواصل',
      leadership: 'القيادة'
    };

    const dimensions = Object.keys(labels);
    document.querySelectorAll('.strength-row').forEach((row, index) => {
      const dimension = dimensions[index];
      if (!dimension) return;

      const score = Math.max(
        0,
        Math.min(100, Math.round((Number(top.profile?.[dimension]) || 0) * 33.33))
      );

      row.querySelector('.strength-label').textContent = labels[dimension];
      row.querySelector('.strength-bar-fill').style.width = `${score}%`;
      row.querySelector('.strength-pct').textContent = `${score}%`;
    });

    const chips = document.querySelector('.majors-list');
    const template = chips?.querySelector('.major-chip');
    if (chips && template) {
      chips.replaceChildren();

      (data.other_majors || []).forEach(item => {
        const chip = template.cloneNode(true);
        [...chip.childNodes]
          .filter(node => node.nodeType === Node.TEXT_NODE)
          .forEach(node => node.remove());
        chip.append(document.createTextNode(item.title || ''));
        chips.append(chip);
      });
    }

    const summaryRows = document.querySelectorAll('.dash-side .summary-row');
    const summary = data.summary || {};
    if (summaryRows[0]) {
      summaryRows[0].querySelector('b').textContent = summary.completed_at
        ? new Intl.DateTimeFormat('ar').format(new Date(summary.completed_at))
        : 'غير متاح';
    }
    if (summaryRows[1]) {
      summaryRows[1].querySelector('b').textContent =
        `${summary.answered_questions || 0} سؤال`;
    }
    if (summaryRows[2]) {
      summaryRows[2].querySelector('b').textContent =
        `${summary.duration_minutes || 0} دقائق`;
    }

    try {
      localStorage.setItem('nextstep_quiz_result', JSON.stringify({
        topMajor: {
          name: top.title,
          percent: topScore,
          description: top.ai_feedback || top.description || ''
        },
        recommendations,
        otherMajors: data.other_majors || [],
        takenAt: Date.now()
      }));
    } catch (error) {
      console.warn('تعذر حفظ النتيجة محليًا:', error);
    }

    const overlay = document.getElementById('resMatchModalOverlay');
    const closeButton = document.getElementById('resMatchModalClose');

    if (overlay && closeButton) {
      closeButton.addEventListener('click', () => overlay.classList.remove('open'));
      overlay.addEventListener('click', event => {
        if (event.target === overlay) overlay.classList.remove('open');
      });

      cards.forEach((card, index) => {
        card.addEventListener('click', () => {
          const major = recommendations[index];
          if (!major) return;

          document.getElementById('resMatchPct').innerHTML =
            `${major.match_percentage}<span>%</span>`;
          document.getElementById('resMatchTier').textContent =
            tierFor(Number(major.match_percentage) || 0)[1];
          document.getElementById('resMatchUniName').textContent = major.title;
          document.getElementById('resMatchMajor').textContent =
            major.degree_type || major.deanship_name || '';
          document.getElementById('resMatchDesc').textContent =
            major.ai_feedback || major.description || '';

          const cta = document.getElementById('resMatchCta');
          if (cta) cta.hidden = true;

          overlay.classList.add('open');
        });
      });
    }
  } catch (error) {
    console.error('تعذر تحميل نتيجة الاستبيان:', error);
    if (topName) topName.textContent = 'تعذر تحميل النتيجة';
    if (topDesc) topDesc.textContent = 'حدّث الصفحة وحاول مرة أخرى.';
  }
});
</script>





</body>
</html>
