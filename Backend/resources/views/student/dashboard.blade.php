<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة الطالب | NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- CSS الخاص بالهيدر واللوحة -->
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-student.css') }}">

<style>
  body {
    background: radial-gradient(circle at top left, rgba(53,208,255,0.18), transparent 28%),
                radial-gradient(circle at bottom right, rgba(47,107,255,0.16), transparent 30%),
                linear-gradient(135deg, #f4f8ff 0%, #eef4ff 45%, #f8fbff 100%) !important;
    min-height: 100vh;
  }
  .sidebar {
    height: 791px !important;
    border: 1px solid var(--border-gray) !important;
  }
</style>
</head>
<body>

@include('partials.navbar')

<div class="layout">
  <!-- ===== MAIN CONTENT ===== -->
  <main class="main">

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

        <div class="dash-hero-actions">
          <a href="#recommendations" class="dash-btn dash-btn-primary">استعراض التوصيات</a>
          <a href="{{ $hasCompletedQuiz ? route('pages.quiz') : route('pages.quiz') }}" class="dash-btn dash-btn-outline">{{ $hasCompletedQuiz ? 'إعادة التقييم' : 'بدء التقييم' }}</a>
        </div>
      </div>

      <!-- بطاقات الإحصائيات السريعة الثلاثية داخل البانر -->
      <div class="dash-hero-stats">
        <div class="dash-stat-item">
          <div class="dash-stat-icon icon-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/>
              <polyline points="12 6 12 12 16 14"/>
            </svg>
          </div>
          <div class="dash-stat-content">
            <div class="dash-stat-label">اختبار الذكاء المكتمل</div>
            <div class="dash-stat-val">120 سؤال تحليلي</div>
          </div>
        </div>

        <div class="dash-stat-item">
          <div class="dash-stat-icon icon-mint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
          </div>
          <div class="dash-stat-content">
            <div class="dash-stat-label">تحليل نمط الشخصية</div>
            <div class="dash-stat-val">تقييم هولاند الشامل (RIASEC)</div>
          </div>
        </div>

        <div class="dash-stat-item">
          <div class="dash-stat-icon icon-cyan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
              <path d="M6 12v5c3 3 9 3 12 0v-5"/>
            </svg>
          </div>
          <div class="dash-stat-content">
            <div class="dash-stat-label">استكشاف الفرص الدراسية</div>
            <div class="dash-stat-val">+180 تخصص معتمد</div>
          </div>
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
        <a href="{{ $hasCompletedQuiz ? url('/results') : route('pages.quiz') }}" class="dash-section-link">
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
          @endphp
          @foreach ($evaluationDimensions as $key => $dim)
          <div class="dimension-item">
            <div class="dim-info">
              <span class="dim-name">{{ $dim['name'] }}</span>
              <span class="dim-pct">{{ $dim['percentage'] }}%</span>
            </div>
            <div class="dim-bar-track">
              <div class="dim-bar-fill {{ $fillColors[$loop->index % count($fillColors)] }}" style="width: {{ $dim['percentage'] }}%;"></div>
            </div>
          </div>
          @endforeach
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
          <a href="{{ route('pages.settings') }}">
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
      <a href="{{ route('pages.quiz') }}" class="retake-btn">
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

  </main>

  @include('partials.student-sidebar')
</div>

<!-- الأزرار العائمة (FLOATING WIDGETS) -->
<div class="floating-widgets">
  <a href="{{ url('chatbot') }}" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
    <img src="{{ asset('assets/chatbot.jpeg') }}" alt="المرشد الذكي" class="ai-guide-avatar">
    <span class="tooltip">المرشد الذكي</span>
  </a>

  <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب">
    <svg viewBox="0 0 24 24" fill="currentColor">
      <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
    </svg>
    <span class="tooltip">تواصل عبر واتساب</span>
  </a>
</div>

</body>
</html>
