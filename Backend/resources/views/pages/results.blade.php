<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>نتائج الاستبيان — NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/header.css') }}" rel="stylesheet">
<link href="{{ asset('css/header-dashboard-account.css') }}" rel="stylesheet">
<link href="{{ asset('css/results.css') }}" rel="stylesheet">
<link href="{{ asset('css/footer.css') }}" rel="stylesheet">
<style>
  .results-state[data-state="loading"] .results-empty,
  .results-state[data-state="loading"] .results-dashboard-inner,
  .results-state[data-state="empty"] .results-loading,
  .results-state[data-state="empty"] .results-dashboard-inner,
  .results-state[data-state="ready"] .results-loading,
  .results-state[data-state="ready"] .results-empty {
    display: none !important;
  }
</style>
</head>
<body style="padding-top: 80px;">

<!-- ======================= HEADER ======================= -->
@include('partials.navbar')

<div class="results-wrap">
  <div class="results-inner">
    <div class="results-state" data-state="loading">
      <div class="results-loading" id="resultsLoading">
        <div class="top-match" style="justify-content:center;min-height:72px;padding:18px;">
          <div class="pct"><span>...</span></div>
        </div>
      </div>

      <div class="results-empty" id="resultsEmpty">
        <div class="top-match" style="justify-content:center;min-height:220px;">
          <div class="top-match-info" style="text-align:center;max-width:560px;">
            <span class="top-match-tag">لا توجد نتائج بعد</span>
            <div class="top-match-name">لم تُكمل الاستبيان بعد</div>
            <p class="top-match-desc">أجب على الأسئلة أولاً لعرض التخصصات الأنسب لك.</p>
            <div class="results-actions" style="justify-content:center;">
              <a href="{{ route('pages.quiz') }}" class="btn-continue">ابدأ الاختبار الآن</a>
            </div>
          </div>
        </div>
      </div>

      <div class="results-dashboard-inner">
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
        </div>

        <div class="results-dashboard">
          <div class="dash-main">
            <div class="top-match">
              <div class="match-circle-wrap">
                <svg class="match-ring" viewBox="0 0 140 140">
                  <circle class="ring-track" cx="70" cy="70" r="60"></circle>
                  <circle class="ring-fill" cx="70" cy="70" r="60" stroke-dasharray="377" stroke-dashoffset="22.6"></circle>
                </svg>
                <div class="match-circle">
                  <div class="pct"><span class="match-percent">94</span><span>%</span></div>
                  <div class="pct-label">نسبة التوافق</div>
                </div>
              </div>

              <div class="top-match-info">
                <span class="top-match-tag">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 2l9 4.5-9 4.5-9-4.5 9-4.5z"/><path d="M3 6.5v6c0 2.5 4 4.5 9 4.5s9-2 9-4.5v-6"/></svg>
                  <span class="top-match-label">التخصص الأول المقترح</span>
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
                
                <div style="margin-top: 20px;">
                  <a href="#" id="topMatchLink" class="btn-continue" style="display:inline-flex; width:auto; padding: 12px 28px; font-size:14px; background:#2f6bff; color:#fff; border-radius:12px; font-weight:800; text-decoration:none;">اكتشاف التخصص وتفاصيله</a>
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

            <div class="section-title">
              <span class="section-title-main"><span class="dot"></span>نسبة التوافق مع الجامعات</span>
              <span class="section-title-note">اضغطي على أي جامعة لتفاصيل التوافق</span>
            </div>

            <div class="uni-grid" id="recommendationsGrid">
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

            <div class="section-title">
              <span class="section-title-main"><span class="dot"></span>ليش هاد التوافق؟</span>
              <span class="section-title-note">تحليل مهاراتك مقابل المتوسط العام</span>
            </div>

            <div class="skills-row">
              <div class="skills-card radar-card">
                <h3>مقارنة مهاراتك</h3>

                <svg class="radar-chart" viewBox="0 0 240 240">
                  <polygon class="radar-grid" points="120,35 193.6,77.5 193.6,162.5 120,205 46.4,162.5 46.4,77.5"></polygon>
                  <polygon class="radar-grid" points="120,77.5 156.8,98.75 156.8,141.25 120,162.5 83.2,141.25 83.2,98.75"></polygon>
                  <line class="radar-axis" x1="120" y1="120" x2="120" y2="35"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="193.6" y2="77.5"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="193.6" y2="162.5"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="120" y2="205"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="46.4" y2="162.5"></line>
                  <line class="radar-axis" x1="120" y1="120" x2="46.4" y2="77.5"></line>
                  <polygon class="radar-avg" points="120,62.2 167.1,92.8 164.2,145.5 120,169.3 71.4,148.1 68.5,90.3"></polygon>
                  <polygon class="radar-you" points="120,38.4 187,81.3 184.8,157.4 120,192.3 61.1,154 51.5,80.5"></polygon>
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
                  <div class="strength-row" data-trait="analytical"><span class="strength-label">التفكير التحليلي</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row" data-trait="leadership"><span class="strength-label">القيادة</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row" data-trait="technical"><span class="strength-label">المهارات التقنية</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row" data-trait="communicative"><span class="strength-label">التواصل</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row" data-trait="creative"><span class="strength-label">الإبداع</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                  <div class="strength-row" data-trait="precision"><span class="strength-label">الدقة والتنظيم</span><div class="strength-bar"><div class="strength-bar-fill" style="width:0%;"></div></div><span class="strength-pct">0%</span></div>
                </div>
              </div>
            </div>

            <div class="section-title">
              <span class="section-title-main"><span class="dot"></span>تخصصات أخرى تناسبك</span>
            </div>
            <div class="majors-card">
              <div class="majors-list" id="otherMajorsList">
                <span class="major-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>الذكاء الاصطناعي</span>
                <span class="major-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>الأمن السيبراني</span>
                <span class="major-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>هندسة الحاسوب</span>
                <span class="major-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>علم البيانات</span>
                <span class="major-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>نظم المعلومات</span>
              </div>
            </div>
          </div>

          <div class="dash-side">
            <div class="side-card">
              <div class="side-card-head">
                <h3>ملخص النتيجة</h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12h6M9 16h6M9 8h6M5 4h14a1 1 0 0 1 1 1v15l-3-2-3 2-3-2-3 2-3-2-3 2V5a1 1 0 0 1 1-1z"/></svg>
              </div>

              <div class="summary-row"><span>تاريخ الاختبار</span><b id="summaryDate">غير متاح</b></div>
              <div class="summary-row"><span>عدد الأسئلة</span><b id="summaryQuestions">غير متاح</b></div>
              <div class="summary-row"><span>الوقت المستغرق</span><b id="summaryDuration">غير متاح</b></div>
              <div class="summary-row"><span>الحالة</span><span class="status-pill">مكتمل</span></div>
            </div>

            <div class="side-card next-card">
              <div class="side-card-head">
                <h3>خطوتك التالية</h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
              </div>

              <div class="next-art">
                <svg viewBox="0 0 100 100" fill="none"><circle cx="50" cy="50" r="42" stroke="rgba(255,255,255,.35)" stroke-width="2"/><circle cx="50" cy="50" r="27" stroke="rgba(255,255,255,.55)" stroke-width="2"/><circle cx="50" cy="50" r="12" fill="rgba(255,255,255,.9)"/></svg>
              </div>

              <p>استكشفي التخصصات والجامعات المتوافقة معك وابدئي رحلتك الجامعية من هون.</p>

              <a href="{{ route('universities.index') }}" class="next-cta">استكشفي الآن ←</a>
            </div>

            <div class="side-card quote-card">
              <svg viewBox="0 0 24 24" fill="currentColor"><path d="M7.17 6A5.17 5.17 0 0 0 2 11.17V18h6.83v-6.83H4.83A2.17 2.17 0 0 1 7 9a2 2 0 0 0 .17-3zM17.17 6A5.17 5.17 0 0 0 12 11.17V18h6.83v-6.83h-4A2.17 2.17 0 0 1 17 9a2 2 0 0 0 .17-3z"/></svg>
              <p>مستقبلك يُصنع من قراراتك اليوم، وأنتِ على الطريق الصحيح!</p>
            </div>
          </div>
        </div>

        <div class="results-actions">
          <a href="{{ route('pages.quiz') }}" class="btn-retake">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M23 4v6h-6M1 20v-6h6"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
            إعادة الاختبار
          </a>
          <a href="{{ route('universities.index') }}" class="btn-continue">
            تواصل مع مرشد
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ======================= FOOTER ======================= -->
@include('partials.footer')

<script>
document.addEventListener('DOMContentLoaded', async function () {
  const dashboard = document.querySelector('.results-state');
  if (!dashboard) return;

  const resultsPanel = dashboard.querySelector('.results-dashboard-inner');
  const topName = resultsPanel.querySelector('.top-match-name');
  const topDesc = resultsPanel.querySelector('.top-match-desc');
  const topPercent = resultsPanel.querySelector('.match-percent');
  const topTag = resultsPanel.querySelector('.top-match-label');
  const ringFill = resultsPanel.querySelector('.ring-fill');
  const grid = document.getElementById('recommendationsGrid');
  const majorsList = document.getElementById('otherMajorsList');
  const summaryDate = document.getElementById('summaryDate');
  const summaryQuestions = document.getElementById('summaryQuestions');
  const summaryDuration = document.getElementById('summaryDuration');

  try {
    const response = await fetch('/results/data', {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    if (response.status === 401) {
      document.getElementById('resultsEmpty').innerHTML = `
        <div class="top-match" style="justify-content:center;min-height:220px;">
          <div class="top-match-info" style="text-align:center;max-width:560px;">
            <span class="top-match-tag">يلزم تسجيل الدخول</span>
            <div class="top-match-name">سجّل دخولك لعرض نتيجتك</div>
            <p class="top-match-desc">نتيجتك محفوظة لحسابك، وسنظهر النسبة والتحليل فور تسجيل الدخول.</p>
            <div class="results-actions" style="justify-content:center;">
              <a href="{{ route('login') }}" class="btn-continue">تسجيل الدخول</a>
            </div>
          </div>
        </div>`;
      dashboard.setAttribute('data-state', 'empty');
      return;
    }

    if (!response.ok) {
      dashboard.setAttribute('data-state', 'empty');
      return;
    }

    const data = await response.json();

    if (!data.has_results || !data.recommendations || data.recommendations.length === 0) {
      dashboard.setAttribute('data-state', 'empty');
      return;
    }

    const top = data.top_match || data.recommendations[0];
    const profile = top.profile || {};
    const summary = data.summary || {};
    if (topName) topName.textContent = top.title || 'تخصص غير محدد';
    if (topDesc) topDesc.textContent = top.ai_feedback || top.description || 'لا توجد تفاصيل إضافية.';
    const matchPercentage = Math.max(0, Math.min(100, Number(top.match_percentage || 0)));
    if (topPercent) topPercent.textContent = Number(matchPercentage.toFixed(1));
    if (ringFill) {
      ringFill.style.strokeDashoffset = `${377 * (1 - matchPercentage / 100)}`;
    }
    
    const topMatchLink = document.getElementById('topMatchLink');
    if (topMatchLink && top.major_id) {
        topMatchLink.href = '/majors/' + top.major_id;
    }

    if (topTag && top.deanship_name) {
      topTag.textContent = `التخصص الأول المقترح — ${top.deanship_name}`;
    }
    if (summaryDate && summary.completed_at) {
      summaryDate.textContent = new Intl.DateTimeFormat('ar', {
        day: 'numeric', month: 'long', year: 'numeric'
      }).format(new Date(summary.completed_at));
    }
    if (summaryQuestions && Number.isFinite(Number(summary.answered_questions))) {
      summaryQuestions.textContent = `${summary.answered_questions} سؤال`;
    }
    if (summaryDuration && summary.duration_minutes) {
      summaryDuration.textContent = `${summary.duration_minutes} دقيقة`;
    }

    document.querySelectorAll('.strength-row[data-trait]').forEach(row => {
      const trait = row.dataset.trait;
      const score = Math.max(0, Math.min(100, Number(profile[trait] || 0)));
      const roundedScore = Math.round(score);
      row.querySelector('.strength-bar-fill').style.width = `${roundedScore}%`;
      row.querySelector('.strength-pct').textContent = `${roundedScore}%`;
    });

    if (grid) {
      const cards = Array.from(grid.querySelectorAll('.uni-card'));
      const recs = data.recommendations || [];
      recs.forEach((rec, index) => {
        const card = cards[index] || document.createElement('div');
        if (!card.classList.contains('uni-card')) {
          card.className = 'uni-card';
          grid.appendChild(card);
        }
        card.dataset.uniId = index + 1;
        const pct = Math.max(0, Math.min(100, Number(rec.match_percentage || 0)));
        card.innerHTML = `
          <div class="uni-card-top">
            <div class="uni-icon" style="background:rgba(2,132,199,0.1);color:var(--uni-blue);">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
            </div>
            <div class="uni-pct ${pct >= 80 ? 'tier-high' : pct >= 60 ? 'tier-good' : 'tier-medium'}">${Number(pct.toFixed(1))}<span>%</span></div>
          </div>
          <div class="uni-bar"><div class="uni-bar-fill ${pct >= 80 ? 'tier-high-bg' : pct >= 60 ? 'tier-good-bg' : 'tier-medium-bg'}" style="width:${Math.round(pct)}%;"></div></div>
          <div class="uni-name">${rec.title || 'تخصص غير محدد'}</div>
          <div class="uni-tier-label ${pct >= 80 ? 'tier-high' : pct >= 60 ? 'tier-good' : 'tier-medium'}">${pct >= 80 ? 'توافق عالي' : pct >= 60 ? 'توافق جيد' : 'توافق متوسط'}</div>
        `;
      });

      while (cards.length > recs.length) {
        const extra = cards.pop();
        if (extra) extra.remove();
      }
    }

    if (majorsList) {
      const names = (data.other_majors || []).map(item => item.title).filter(Boolean);
      majorsList.innerHTML = names.length ? names.map(name => `
        <span class="major-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>${name}</span>
      `).join('') : '<span class="major-chip"><span class="chip-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></span>تخصصات إضافية قيد التحليل</span>';
    }

    dashboard.setAttribute('data-state', 'ready');
  } catch (error) {
    console.error('Error loading results:', error);
    dashboard.setAttribute('data-state', 'empty');
  }
});
</script>
</body>
</html>
