@extends('layouts.student')

@section('title', 'لوحة الطالب | NextStep AI')

@push('styles')

<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-dashboard.css') }}">


  <!-- الهيدر الأساسي -->
  <link rel="stylesheet" href="../../css/header.css">
  <!-- قائمة الحساب المنسدلة في الهيدر -->
  <link rel="stylesheet" href="../../css/header-dashboard-account.css">
  <!-- التنسيقات المشتركة ومخطط السايدبار -->
  <link rel="stylesheet" href="../../css/app.css">
  <link rel="stylesheet" href="../../css/studentdashboard.css">
  <!-- التنسيقات الحديثة للوحة الطالب المطابقة لفيجما -->
  <link rel="stylesheet" href="../../css/student-dashboard.css">

<style>
   body {
      background: radial-gradient(circle at top left, rgba(53,208,255,0.18), transparent 28%),
                  radial-gradient(circle at bottom right, rgba(47,107,255,0.16), transparent 30%),
                  linear-gradient(135deg, #f4f8ff 0%, #eef4ff 45%, #f8fbff 100%) !important;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
  .sidebar {
    height: 791px !important;
    border: 1px solid var(--border-gray) !important;
  }
  .sidebar .nav-item.active {
    background: linear-gradient(135deg, #173873 0%, #2F68FF 100%) !important;
    color: #FFFFFF !important;
    box-shadow: 0 6px 18px rgba(47, 107, 255, 0.22) !important;
    font-weight: 700 !important;
  }
  .sidebar .nav-item.active svg {
    color: #FFFFFF !important;
    stroke: #FFFFFF !important;
  }
</style>
@endpush

@section('content')

    <!-- البانر الترحيبي الجليدي (Hero Welcome Banner) -->
    <section class="dash-hero">
      <div class="dash-hero-top">
        <div class="dash-hero-info">
          <div class="dash-badge">
            <span class="dash-badge-dot"></span>
            <span>منصة ذكية مخصصة لك • مبنية بنظام الهوية المستند</span>
          </div>
          <h1 class="dash-hero-title">
            مرحباً، {{ $studentData['name'] }} <span class="wave-emoji">👋</span>
          </h1>
          <p class="dash-hero-desc">
            اكتشف التخصص الأنسب لمستقبلك، واستكشف متطلبات القبول الجامعي، بناءً على نتائج اختبارك التحليلي، ومعدلك التراكمي (<strong class="highlight-grade">{{ $academicProfile['score_display'] ?? '—' }}</strong>).
          </p>
        </div>
      </div>
    </section>

    <!-- قسم التخصصات الأكثر توافقاً مع قدراتك -->
    <section class="dash-section" id="recommendations">
      <div class="dash-section-header">
        <div class="dash-section-title-wrap">
          <h2 class="dash-section-title">
            <span class="title-bar"></span>
            <span>التخصصات الأكثر توافقاً مع قدراتك</span>
          </h2>
          <p class="dash-section-subtitle">مصفوفة مع خوارزميات NextStep AI المتطورة بناءً على أدائك في الاختبار الذكي.</p>
        </div>
        <a href="{{ $hasCompletedQuiz ? url('/results') : route('student.quiz') }}" class="dash-section-link">
          <span>{{ $hasCompletedQuiz ? 'عرض كل التوصيات' : 'إجراء الاختبار' }}</span>
          <span class="link-arrow">&gt;</span>
        </a>
      </div>

      <!-- شبكة بطاقات التخصصات الثلاثة -->
      <div class="spec-cards-grid">
        @foreach ($suggestedSpecializations as $index => $spec)
          @php
              // تحديد الأصناف بناءً على الترتيب
              $cardClass = 'spec-card-third';
              $rankBadge = 'rank-teal';
              $iconBox = 'icon-box-teal';
              $fillColor = 'fill-teal';

              if ($index == 0) {
                  $cardClass = 'spec-card-first';
                  $rankBadge = 'rank-mint';
                  $iconBox = 'icon-box-blue';
                  $fillColor = 'fill-blue';
              } elseif ($index == 1) {
                  $cardClass = 'spec-card-second';
                  $rankBadge = 'rank-blue';
                  $iconBox = 'icon-box-cyan';
                  $fillColor = 'fill-cyan';
              }

              // استخراج نسبة التوافق
              $compatibility = $spec['match_percentage'] ?? 0;
          @endphp

          <article class="spec-card {{ $cardClass }}">
            <div class="spec-card-top">
              <span class="spec-rank-badge {{ $rankBadge }}">
                {{ $spec['rank'] }} • {{ $compatibility }}% توافق
              </span>
              <div class="spec-icon-box {{ $iconBox }}">
                @if ($index == 0)
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                @elseif ($index == 1)
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                @else
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                @endif
              </div>
            </div>

            <h3 class="spec-card-title">{{ $spec['title'] }}</h3>
            <p class="spec-card-desc">{{ $spec['description'] }}</p>

            <div class="spec-metric-wrap">
              <div class="spec-metric-labels">
                <span class="metric-title">مؤشر الملاءمة المهنية</span>
                <span class="metric-val">{{ $compatibility }}%</span>
              </div>
              <div class="spec-metric-track">
                <div class="spec-metric-fill {{ $fillColor }}" style="width: {{ $compatibility }}%;"></div>
              </div>
            </div>

            <a href="{{ $spec['detail_url'] ?? '#' }}" class="spec-cta-btn">
              اكتشف التخصص والجامعات
            </a>
          </article>
        @endforeach
      </div>

      <!-- صندوق التوجيه -->
      <div class="why-recommended-card">
        <div class="why-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
        </div>
        <div class="why-content">
          <h4 class="why-title">لماذا رُشحت لك هذه التخصصات؟</h4>
          <p class="why-desc">
            بينت النتائج امتلاكك مهارات عالية وقدرة فائقة على حل المشكلات. هذه المهارات تؤهلك بشكل مباشر للنجاح في التخصصات المقترحة لك.
          </p>
        </div>
      </div>
    </section>

    <!-- قسم أبعاد التقييم ومعلومات المسار الأكاديمي -->
    <div class="dash-two-cols">
      <!-- العمود الأيمن: أبعاد التقييم الستة -->
      <div class="dash-card dimensions-card">
        <div class="dash-card-header">
          <h3 class="dash-card-title">
            <span class="title-bar"></span>
            <span>أبعاد التقييم الستة للقدرات</span>
          </h3>
          <span class="badge-subtle">تحليل مخصص</span>
        </div>

        <div class="dimensions-list">
          @php
              $fillColors = ['fill-blue', 'fill-cyan', 'fill-mint', 'fill-slate', 'fill-gray', 'fill-blue'];
              $availableDimensions = collect($evaluationDimensions)
                  ->filter(fn ($dim) => $dim['percentage'] !== null);
          @endphp

          @forelse ($availableDimensions as $dim)
              <div class="dimension-item">
                  <div class="dim-info">
                      <span class="dim-name">{{ $dim['name'] }}</span>
                      <span class="dim-pct">{{ $dim['percentage'] }}%</span>
                  </div>
                  <div class="dim-bar-track">
                      <div class="dim-bar-fill {{ $fillColors[$loop->index % count($fillColors)] }}"
                           style="width: {{ $dim['percentage'] }}%;"></div>
                  </div>
              </div>
          @empty
              <p>أكملي الاستبيان لعرض أبعاد التقييم.</p>
          @endforelse
        </div>
      </div>

      <!-- العمود الأيسر: معلوماتك الأكاديمية والتقييم -->
      <div class="dash-card academic-card">
        <div class="dash-card-header">
          <h3 class="dash-card-title">
            <span class="title-bar"></span>
            <span>معلوماتك الأكاديمية والتقييم</span>
          </h3>
          <span class="badge-mint">مكتمل وموثق</span>
        </div>

        <div class="academic-info-list">
          <div class="academic-row">
            <div class="row-label-group">
              <span class="row-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="8" r="3.5"/>
                  <path d="M5 20c0-3.87 3.13-6 7-6s7 2.13 7 6"/>
                </svg>
              </span>
              <span class="row-label">اسم الطالب</span>
            </div>
            <span class="row-val">{{ $studentData['name'] }}</span>
          </div>

          <div class="academic-row">
            <div class="row-label-group">
              <span class="row-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                </svg>
              </span>
              <span class="row-label">الفرع الدراسي</span>
            </div>
            <span class="row-val">{{ $academicProfile['high_school_branch_name'] }}</span>
          </div>

          <div class="academic-row">
            <div class="row-label-group">
              <span class="row-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="9"/>
                  <circle cx="12" cy="12" r="4"/>
                </svg>
              </span>
              <span class="row-label">المعدل التراكمي</span>
            </div>
            <span class="row-val highlight">{{ $academicProfile['score_display'] }}</span>
          </div>

          <div class="academic-row">
            <div class="row-label-group">
              <span class="row-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                  <line x1="16" y1="2" x2="16" y2="6"/>
                  <line x1="8" y1="2" x2="8" y2="6"/>
                  <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
              </span>
              <span class="row-label">سنة التخرج</span>
            </div>
            <span class="row-val">{{ $academicProfile['graduation_year'] }}</span>
          </div>

          <div class="academic-row">
            <div class="row-label-group">
              <span class="row-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                  <polyline points="14 2 14 8 20 8"/>
                  <line x1="16" y1="13" x2="8" y2="13"/>
                  <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
              </span>
              <span class="row-label">تاريخ التسجيل</span>
            </div>
            <span class="row-val">{{ $registrationDate ?? '—' }}</span>
          </div>

          <div class="academic-row">
            <div class="row-label-group">
              <span class="row-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
              </span>
              <span class="row-label">مستوى التقدم</span>
            </div>
            <span class="row-val">{{ $progressLevel ?? '—' }}</span>
          </div>

          <div class="academic-row">
            <div class="row-label-group">
              <span class="row-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                  <polyline points="14 2 14 8 20 8"/>
                  <line x1="16" y1="13" x2="8" y2="13"/>
                  <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
              </span>
              <span class="row-label">تاريخ آخر اختبار</span>
            </div>
            <span class="row-val">{{ $lastAssessmentDate ?? '—' }}</span>
          </div>
        </div>

        <div class="academic-footer-link">
          <a href="{{ route('student.settings') }}">
            <span>تعديل بيانات المسار الأكاديمي</span>
            <span>←</span>
          </a>
        </div>
      </div>
    </div>

    <!-- بطاقة إعادة التقييم الذكي (Retake Quiz Card) -->
    <section class="retake-quiz-card">
      <div class="retake-content">
        <div class="retake-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 4 23 10 17 10"/>
            <polyline points="1 20 1 14 7 14"/>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
          </svg>
        </div>
        <div class="retake-text">
          <h4 class="retake-title">هل ترغب في {{ $hasCompletedQuiz ? 'تحديث تقييمك' : 'إجراء التقييم' }} أو إضافة مهارات جديدة؟</h4>
          <p class="retake-desc">يمكنك إجراء الاختبار الذكي للحصول على توصيات بناءً على طموحاتك واهتماماتك الحالية.</p>
        </div>
      </div>
      <a href="{{ route('student.quiz') }}" class="retake-btn">
        {{ $hasCompletedQuiz ? 'إعادة الاختبار الذكي' : 'بدء الاختبار الذكي' }}
      </a>
    </section>

    <!-- خطواتك القادمة لبناء مسارك الأكاديمي (Next Steps) -->
    <section class="next-steps-section">
      <div class="next-steps-header">
        <h3 class="next-steps-title">خطواتك القادمة لبناء مسارك الأكاديمي</h3>
        <p class="next-steps-subtitle">إرشادات موجهة لمساعدتك في الانتقال من مرحلة التقييم إلى التسجيل الجامعي الفعلي.</p>
      </div>

      <div class="next-steps-grid">
        <div class="next-step-card">
          <div class="step-icon-wrap icon-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 21h18"/>
              <path d="M5 21V7l7-4 7 4v14"/>
              <path d="M9 10a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v11H9V10z"/>
            </svg>
          </div>
          <h4 class="step-card-title">استكشف الجامعات المحلية</h4>
          <p class="step-card-desc">قارن بين الجامعات التي تقدم تعليم الحاسوب والهندسة حسب معايير الاعتماد والرسوم.</p>
          <a href="{{ route('universities.index') }}" class="step-card-link">
            <span>تصفح الجامعات</span>
            <span>←</span>
          </a>
        </div>

        <div class="next-step-card">
          <div class="step-icon-wrap icon-cyan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
              <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
            </svg>
          </div>
          <h4 class="step-card-title">اقرأ عن التخصص وسوق العمل</h4>
          <p class="step-card-desc">تعرف على المسميات والوظائف المستقبلية المتوقعة لتخصصك المفضل.</p>
          <a href="{{ route('universities.index') }}" class="step-card-link">
            <span>قراءة التقارير المهنية</span>
            <span>←</span>
          </a>
        </div>
        <div class="next-step-card">
          <div class="step-icon-wrap icon-mint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
          </div>
          <h4 class="step-card-title">استشر المرشد الأكاديمي</h4>
          <p class="step-card-desc">تحدث فورياً مع روبوت الذكاء الاصطناعي للإجابة عن أسئلتك حول البرامج الدراسية.</p>
          <a href="{{ url('chatbot') }}" class="step-card-link">
            <span>بدء المحادثة الذكية</span>
            <span>←</span>
          </a>
        </div>


      </div>
    </section>

@endsection
