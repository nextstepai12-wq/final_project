@extends('layouts.app')

@section('title', $major->title . ' — NextStep AI')

@push('styles')
<link href="{{ asset('css/specialization-detail.css') }}" rel="stylesheet">
<style>
/* =====================================================================
   🧭 هوية "البوصلة" — طبقة تصميم إضافية فوق specialization-detail.css
   ===================================================================== */

:root{ --spark:#f59e0b; }

/* ---------- الهيرو: 4 مرباعات معلومات + بوصلة التوافق ---------- */
.spec-hero-stats{ grid-template-columns: repeat(4, 1fr) auto; align-items:center; gap:14px; }
.spec-hero-stats.no-match{ grid-template-columns: repeat(4, 1fr); }
@media (max-width:900px){
  .spec-hero-stats{ grid-template-columns: repeat(2, 1fr); }
  .spec-hero-stats .gauge-box{ grid-column: 1 / -1; }
}
@media (max-width:640px){ .spec-hero-stats{ grid-template-columns: 1fr; } }

.gauge-box{
  display:flex; flex-direction:column; align-items:center; justify-content:center;
  gap:6px; padding:8px;
}
.gauge-wrap{ position:relative; width:112px; height:112px; }
.gauge-wrap svg{ width:112px; height:112px; transform:rotate(-90deg); }
.gauge-track{ fill:none; stroke:var(--border,#e2e8f0); stroke-width:9; }
.gauge-fill{
  fill:none; stroke:#10b981; stroke-width:9; stroke-linecap:round;
  stroke-dasharray:301; stroke-dashoffset:301;
  transition:stroke-dashoffset 1.2s cubic-bezier(.22,1,.36,1);
}
@media (prefers-reduced-motion:reduce){ .gauge-fill{ transition:none; } }
.gauge-center{
  position:absolute; inset:0; display:flex; flex-direction:column;
  align-items:center; justify-content:center;
}
.gauge-center b{ font-family:'Poppins',sans-serif; font-weight:800; font-size:21px; color:#10b981; }
.gauge-center span{ font-size:9.5px; color:var(--gray,#64748b); }
.gauge-box > .gauge-label{ font-size:11.5px; font-weight:700; color:var(--gray,#64748b); }

/* ---------- خارطة الطريق: مسار زمني من أول سنة للسوق ---------- */
.roadmap-section{ max-width:1080px; margin:32px auto 0; padding:0 16px; }
.roadmap-header{
  display:flex; align-items:center; justify-content:space-between;
  gap:12px; margin-bottom:24px; flex-wrap:wrap;
}
.roadmap-header h2{ font-size:18px; color:var(--navy,#0f172a); font-weight:800; margin-bottom:0; }
.roadmap-actions{ display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

.view-plan-btn{
  display:inline-flex; align-items:center; gap:8px;
  background:rgba(47,107,255,.08); color:var(--blue,#2f6bff); font-weight:700;
  font-size:12.5px; padding:9px 16px; border-radius:10px; border:none; cursor:pointer;
  font-family:'Cairo',sans-serif; transition:background .2s ease;
}
.view-plan-btn:hover{ background:rgba(47,107,255,.15); }
.view-plan-btn svg{ flex-shrink:0; }

.roadmap-track{
  position:relative; display:flex; justify-content:space-between; gap:8px;
}
.roadmap-track::before{
  content:""; position:absolute; top:20px; right:5%; left:5%; height:2px;
  background:repeating-linear-gradient(90deg, var(--border,#e2e8f0) 0 8px, transparent 8px 14px);
  z-index:0;
}
.roadmap-stop{
  position:relative; z-index:1; flex:1; display:flex; flex-direction:column; align-items:center;
  text-align:center; gap:10px;
}
.roadmap-dot{
  width:40px; height:40px; border-radius:50%;
  background:#fff; border:2.5px solid var(--blue,#2f6bff); color:var(--blue,#2f6bff);
  display:flex; align-items:center; justify-content:center; font-weight:800;
  font-family:'Poppins',sans-serif; font-size:14px; flex-shrink:0;
}
.roadmap-stop:last-child .roadmap-dot{ background:#10b981; border-color:#10b981; color:#fff; }
.roadmap-stop h4{ font-size:12.5px; font-weight:800; color:var(--navy,#0f172a); }
.roadmap-stop p{ font-size:11px; color:var(--gray,#64748b); line-height:1.6; max-width:130px; }

@media (max-width:700px){
  .roadmap-track{ flex-direction:column; align-items:flex-start; gap:22px; }
  .roadmap-track::before{ top:5%; bottom:5%; right:19px; left:auto; width:2px; height:auto; background:repeating-linear-gradient(180deg, var(--border,#e2e8f0) 0 8px, transparent 8px 14px); }
  .roadmap-stop{ flex-direction:row; text-align:right; }
  .roadmap-stop p{ max-width:none; }
}

/* ---------- نافذة منبثقة: عرض الخطة الدراسية ---------- */
.plan-modal-overlay{
  position:fixed; inset:0; background:rgba(15,23,42,.55); backdrop-filter:blur(2px);
  display:none; align-items:center; justify-content:center; z-index:1000; padding:20px;
}
.plan-modal-overlay.open{ display:flex; animation:fadeUp .25s ease both; }
.plan-modal{
  position:relative; background:#fff; border-radius:18px; max-width:420px; width:100%;
  padding:32px 28px; text-align:center; box-shadow:0 20px 50px rgba(15,23,42,.25);
}
.plan-modal-close{
  position:absolute; top:14px; left:14px; background:none; border:none; cursor:pointer;
  color:var(--gray,#64748b); padding:4px; line-height:0;
}
.plan-modal-icon{
  width:52px; height:52px; border-radius:14px; background:rgba(47,107,255,.1); color:var(--blue,#2f6bff);
  display:flex; align-items:center; justify-content:center; margin:0 auto 14px;
}
.plan-modal h3{ font-size:16px; font-weight:800; color:var(--navy,#0f172a); margin-bottom:8px; }
.plan-modal p{ font-size:12.5px; color:var(--gray,#64748b); line-height:1.9; margin-bottom:20px; }
.plan-modal p.plan-modal-text{ text-align:right; margin-bottom:0; }

.plan-modal-wide{ max-width:560px; max-height:85vh; overflow-y:auto; }
.plan-years{ display:flex; flex-direction:column; gap:16px; text-align:right; }
.plan-year h4{
  display:flex; align-items:center; gap:8px; font-size:13.5px; font-weight:800;
  color:var(--navy,#0f172a); margin-bottom:8px;
}
.plan-year-num{
  width:22px; height:22px; border-radius:50%; background:rgba(47,107,255,.1); color:var(--blue,#2f6bff);
  display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; flex-shrink:0;
}
.plan-year ul{ list-style:none; padding-right:30px; margin:0; display:flex; flex-direction:column; gap:6px; }
.plan-year ul li{ font-size:12.5px; color:var(--gray,#64748b); line-height:1.6; position:relative; }
.plan-year ul li::before{
  content:""; position:absolute; right:-14px; top:7px; width:5px; height:5px;
  border-radius:50%; background:var(--blue,#2f6bff);
}

/* ---------- المهارات ---------- */
.skill-card-icon{ position:relative; }
.skill-card-icon::after{
  content:""; position:absolute; inset:-4px; border-radius:14px;
  border:1.5px dashed rgba(47,107,255,.35);
}
.skill-card:nth-child(4n+2) .skill-card-icon::after{ border-color:rgba(16,185,129,.4); }
.skill-card:nth-child(4n+3) .skill-card-icon::after{ border-color:rgba(245,158,11,.4); }
.skill-card:nth-child(4n+4) .skill-card-icon::after{ border-color:rgba(53,208,255,.5); }

/* ---------- حركة دخول خفيفة للأقسام ---------- */
.spec-hero-box, .info-card, .skill-card, .roadmap-stop{
  animation:fadeUp .5s ease both;
}
.info-card:nth-child(2){ animation-delay:.08s; }
.info-card:nth-child(3){ animation-delay:.16s; }
.skill-card:nth-child(2){ animation-delay:.06s; }
.skill-card:nth-child(3){ animation-delay:.12s; }
.skill-card:nth-child(4){ animation-delay:.18s; }
.roadmap-stop:nth-child(2){ animation-delay:.08s; }
.roadmap-stop:nth-child(3){ animation-delay:.16s; }
.roadmap-stop:nth-child(4){ animation-delay:.24s; }
@keyframes fadeUp{ from{ opacity:0; transform:translateY(10px);} to{ opacity:1; transform:translateY(0);} }
@media (prefers-reduced-motion:reduce){
  .spec-hero-box, .info-card, .skill-card, .roadmap-stop{ animation:none; }
}

.spec-overview{
  max-width:1080px; margin:28px auto 0; padding:0 16px;
}
.spec-overview p{
  background:#fff; border:1px solid var(--border,#e2e8f0); border-radius:16px;
  padding:18px 22px; font-size:13.5px; line-height:1.9; color:var(--gray,#64748b);
  position:relative;
}
</style>
@endpush

@section('content')

<!-- ======================= BREADCRUMB ======================= -->
<div class="spec-breadcrumb">
  <a href="{{ route('universities.index') }}">الجامعات</a>
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
  @if($major->faculty && $major->faculty->university)
    <a href="{{ route('universities.show', $major->faculty->university->id) }}">{{ $major->faculty->university->name }}</a>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
  @endif
  <span class="current">{{ $major->title }}</span>
</div>

<!-- ======================= HERO ======================= -->
<div class="spec-hero">
  <div class="spec-hero-box">
    <div class="spec-hero-top">
      <div class="spec-hero-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
      </div>
      <div class="spec-hero-title">
        <h1>{{ $major->title }}</h1>
        <p>بكالوريوس · {{ $major->faculty ? $major->faculty->name : 'الكلية غير محددة' }}</p>
        @auth
          @php($majorSaved = auth()->user()->favorites()->where('favorite_type', 'major')->where('favorite_id', $major->id)->exists())
          <form method="POST" action="{{ route($majorSaved ? 'favorites.destroy' : 'favorites.store', ['type' => 'major', 'id' => $major->id]) }}">
            @csrf
            @if($majorSaved) @method('DELETE') @endif
            <button class="view-plan-btn" type="submit">{{ $majorSaved ? 'إزالة من المفضلة' : 'حفظ التخصص' }}</button>
          </form>
        @else
          <a class="view-plan-btn" href="{{ route('login') }}">سجل الدخول لحفظ التخصص</a>
        @endauth
      </div>
    </div>

    <div class="spec-hero-stats {{ $matchPercent !== null ? '' : 'no-match' }}">
      <div class="spec-stat-box"><b>{{ $major->total_credit_hours ? round($major->total_credit_hours / 30) . ' سنوات' : '4 سنوات' }}</b><span>مدة الدراسة</span></div>
      <div class="spec-stat-box"><b>{{ $major->min_high_school_score ? $major->min_high_school_score . '%' : '—' }}</b><span>معدل القبول</span></div>
      <div class="spec-stat-box"><b>{{ $major->highSchoolBranches->isNotEmpty() ? $major->highSchoolBranches->pluck('name')->join('، ') : 'علمي' }}</b><span>الفرع الدراسي المطلوب</span></div>
      <div class="spec-stat-box"><b>{{ $major->credit_hour_fee ? $major->credit_hour_fee . ' $' : '—' }}</b><span>سعر الساعة</span></div>
      @if($matchPercent !== null)
      <div class="gauge-box">
        <div class="gauge-wrap">
          <svg viewBox="0 0 112 112">
            <circle class="gauge-track" cx="56" cy="56" r="48"/>
            <circle class="gauge-fill" id="gaugeFill" cx="56" cy="56" r="48"/>
          </svg>
          <div class="gauge-center"><b id="gaugeValue">0%</b><span>توافق</span></div>
        </div>
        <span class="gauge-label">نسبة توافقك مع التخصص</span>
      </div>
      @endif
    </div>
  </div>
</div>

<!-- ======================= INFO CARDS ======================= -->
<div class="spec-section">
  <div class="info-grid">
    <div class="info-card">
      <div class="info-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="0.5" fill="currentColor"/></svg>
      </div>
      <h3>أهداف التخصص</h3>
      <p>{{ $major->description ?? 'إعداد كوادر قادرة على تصميم وبرمجة الأنظمة الذكية، وتحليل المشكلات التقنية وحلّها بأساليب علمية حديثة.' }}</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-3V5a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v2H4a1 1 0 0 0-1 1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a1 1 0 0 0-1-1z"/><path d="M9 5h6v2H9z"/></svg>
      </div>
      <h3>فرص العمل بعد التخرج</h3>
      <p>{{ $major->career_opportunities ?? 'مطوّر برمجيات، مهندس بيانات، محلل أنظمة، أخصائي أمن سيبراني، أو ريادة مشروعك التقني الخاص.' }}</p>
    </div>
    <div class="info-card">
      <div class="info-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
      </div>
      <h3>مؤهلات يجب أن تمتلكها</h3>
      <p>تفكير منطقي وحل مشكلات، إجادة أساسيات الرياضيات، وصبر على التعلّم الذاتي المستمر.</p>
    </div>
  </div>
</div>

<!-- ======================= ROADMAP ======================= -->
<div class="roadmap-section">
  <div class="roadmap-header">
    <h2>مسارك بعد الالتحاق بالتخصص</h2>
    <div class="roadmap-actions">
      <button type="button" class="view-plan-btn" id="viewOverviewBtn">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 16v-5M12 8h.01"/></svg>
        <span>نبذة عن التخصص</span>
      </button>
      <button type="button" class="view-plan-btn" id="viewPlanBtn">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
        <span>شاهد الخطة</span>
      </button>
    </div>
  </div>
  <div class="roadmap-track" id="roadmapTrack">
    <div class="roadmap-stop">
      <div class="roadmap-dot">1</div>
      <h4>السنة الأولى والثانية</h4>
      <p>أساسيات البرمجة والرياضيات ومبادئ علوم الحاسوب.</p>
    </div>
    <div class="roadmap-stop">
      <div class="roadmap-dot">2</div>
      <h4>السنة الثالثة</h4>
      <p>تخصص أعمق: أنظمة، شبكات، قواعد بيانات، ومشاريع تطبيقية.</p>
    </div>
    <div class="roadmap-stop">
      <div class="roadmap-dot">3</div>
      <h4>التدريب العملي</h4>
      <p>تدريب ميداني بشركة تقنية لبناء خبرة حقيقية بسوق العمل.</p>
    </div>
    <div class="roadmap-stop">
      <div class="roadmap-dot">✓</div>
      <h4>التخرج وسوق العمل</h4>
      <p>البدء بأول وظيفة أو مشروع خاص بمجال البرمجة والتقنية.</p>
    </div>
  </div>
</div>

<!-- ======================= SKILLS ======================= -->
<div class="spec-section">
  <h2>المهارات والتعليم الأساسي</h2>
  <div class="skills-grid" id="skillsGrid">
    <div class="skill-card">
      <div class="skill-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg>
      </div>
      <h3>البرمجة والتطوير</h3>
      <p>تعلّم لغات مثل Python وJava وبناء تطبيقات ويب وموبايل متكاملة.</p>
    </div>
    <div class="skill-card">
      <div class="skill-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18M3 9h6"/></svg>
      </div>
      <h3>تصميم الواجهات</h3>
      <p>تصميم تجارب مستخدم سهلة وجذابة (UI/UX) للتطبيقات والمواقع.</p>
    </div>
    <div class="skill-card">
      <div class="skill-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></svg>
      </div>
      <h3>قواعد البيانات</h3>
      <p>تصميم وإدارة قواعد بيانات فعّالة وآمنة للأنظمة المختلفة.</p>
    </div>
    <div class="skill-card">
      <div class="skill-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-4z"/></svg>
      </div>
      <h3>أمن المعلومات</h3>
      <p>أساسيات حماية الأنظمة والبيانات من الاختراق والتهديدات الرقمية.</p>
    </div>
  </div>
</div>

<!-- ======================= CTA ======================= -->
<div class="spec-cta">
  <div class="spec-cta-box">
    <p>مش متأكد/ة إذا هاد التخصص مناسب إلك؟ خدي استبيانك الذكي واعرفي نسبة توافقك بدقة.</p>
    <a href="{{ route('student.quiz') }}" class="btn-start-quiz">
أعد الاختبار الذكي
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
    </a>
  </div>
</div>

<!-- ======================= نافذة منبثقة: نبذة عن التخصص ======================= -->
<div class="plan-modal-overlay" id="overviewModalOverlay">
  <div class="plan-modal" role="dialog" aria-modal="true" aria-labelledby="overviewModalTitle">
    <button type="button" class="plan-modal-close" id="overviewModalClose" aria-label="إغلاق">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l18 18"/></svg>
    </button>
    <div class="plan-modal-icon">
      <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 16v-5M12 8h.01"/></svg>
    </div>
    <h3 id="overviewModalTitle">نبذة عن التخصص</h3>
    <p id="overviewModalText" class="plan-modal-text">{{ $major->description ?? 'تخصص علوم الحاسوب من التخصصات الأكثر طلبًا حاليًا...' }}</p>
  </div>
</div>

<!-- ======================= نافذة منبثقة: الخطة الدراسية ======================= -->
<div class="plan-modal-overlay" id="planModalOverlay">
  <div class="plan-modal plan-modal-wide" role="dialog" aria-modal="true" aria-labelledby="planModalTitle">
    <button type="button" class="plan-modal-close" id="planModalClose" aria-label="إغلاق">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l18 18"/></svg>
    </button>
    <div class="plan-modal-icon">
      <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
    </div>
    <h3 id="planModalTitle">الخطة الدراسية</h3>
    <p class="plan-modal-text" style="text-align:center;margin-bottom:18px;">الخطة الدراسية الكاملة لتخصص <span id="planModalMajorName">{{ $major->title }}</span> موزّعة على سنوات الدراسة:</p>
    <div class="plan-years" id="planYears">
      <div class="plan-year">
        <h4><span class="plan-year-num">1</span> السنة الأولى</h4>
        <ul>
          <li>مقدمة في البرمجة</li>
          <li>أساسيات الرياضيات</li>
          <li>مبادئ علوم الحاسوب</li>
          <li>مهارات اتصال ولغة إنجليزية</li>
        </ul>
      </div>
      <div class="plan-year">
        <h4><span class="plan-year-num">2</span> السنة الثانية</h4>
        <ul>
          <li>هياكل البيانات والخوارزميات</li>
          <li>قواعد البيانات</li>
          <li>أنظمة التشغيل</li>
          <li>الرياضيات المتقطعة</li>
        </ul>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  'use strict';
  function wireModal(overlayId, openBtnId, closeBtnId){
    const overlay  = document.getElementById(overlayId);
    const openBtn  = document.getElementById(openBtnId);
    const closeBtn = document.getElementById(closeBtnId);
    if (!overlay || !openBtn || !closeBtn) return;
    function openModal(){ overlay.classList.add('open'); }
    function closeModal(){ overlay.classList.remove('open'); }
    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', function(e){ if (e.target === overlay) closeModal(); });
    document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });
  }
  wireModal('overviewModalOverlay', 'viewOverviewBtn', 'overviewModalClose');
  wireModal('planModalOverlay', 'viewPlanBtn', 'planModalClose');
})();

(function animateGauge(){
  const matchPercent = {{ isset($matchPercent) ? round($matchPercent) : 0 }};
  const circle = document.getElementById('gaugeFill');
  const valueLabel = document.getElementById('gaugeValue');
  if(!circle || !valueLabel) return;
  const circumference = 2 * Math.PI * 48; // ≈ 301.6
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const offset = circumference - (matchPercent / 100) * circumference;

  requestAnimationFrame(() => {
    circle.style.strokeDashoffset = offset;
  });

  if (prefersReduced) {
    valueLabel.textContent = matchPercent + '%';
    return;
  }

  let startTime = null;
  function updateNumber(timestamp) {
    if (!startTime) startTime = timestamp;
    const progress = Math.min((timestamp - startTime) / 1200, 1);
    valueLabel.textContent = Math.floor(progress * matchPercent) + '%';
    if (progress < 1) requestAnimationFrame(updateNumber);
    else valueLabel.textContent = matchPercent + '%';
  }
  requestAnimationFrame(updateNumber);
})();
</script>
@endpush
