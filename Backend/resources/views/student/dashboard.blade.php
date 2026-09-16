<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة الطالب | NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- CSS الخاص بالهيدر واللوحة -->
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
</head>
<body>

<script>
  window.currentUser = {
    name: @json($studentData['name'] ?? $user->name ?? 'طالب'),
    role: @json($academicProfile['student_type'] ?? 'حساب طالب'),
    avatar: @json($studentData['avatar_url'] ?? 'https://i.pravatar.cc/150?img=13')
  };
</script>
<script src="{{ asset('js/header-dashboard.js') }}"></script>

<div class="layout">
  <!-- ===== MAIN CONTENT ===== -->
  <main class="main">
    <div class="welcome">
      <div class="welcome-badge">
        <span class="pulse-dot"></span> منصة ذكية مخصصة لك
      </div>
      <h1>مرحباً، {{ $studentData['name'] }}</h1>
      <p>اكتشف التخصص الأنسب لك، واستكشف الجامعات، واحصل على توصيات ذكية مبنية على شخصيتك ومهاراتك.</p>
    </div>

    <!-- Suggested specializations -->
    <section class="card">
      <div class="card-head">
        <h2>التخصصات المقترحة لك</h2>
        <a href="{{ $hasCompletedQuiz ? url('/results') : route('pages.quiz') }}" class="link-btn">
          {{ $hasCompletedQuiz ? 'عرض الكل' : 'إجراء الاختبار' }}
        </a>
      </div>
      <div class="spec-grid">
        @foreach ($suggestedSpecializations as $spec)
        <div class="spec-card {{ $spec['bg_class'] }}">
          <span class="rank">{{ $spec['rank'] }}</span>
          <span class="icon-circle">
            @if ($loop->index == 0)
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
            @elseif ($loop->index == 1)
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 4l-5 8 5 8M16 4l5 8-5 8"/></svg>
            @else
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            @endif
          </span>
          <h3>{{ $spec['title'] }}</h3>
          <p>{{ $spec['description'] }}</p>
          <div class="cta">
            <a href="{{ $spec['detail_url'] }}" style="color: inherit; text-decoration: none;">اكتشف التخصص</a>
          </div>
        </div>
        @endforeach
      </div>
    </section>

    <!-- Assessment dimensions + basic info -->
    <section class="row-2">
      <div class="card">
        <div class="card-head"><h2>أبعاد التقييم الستة</h2></div>
        @foreach ($evaluationDimensions as $key => $dim)
        <div class="bar-item">
          <div class="bar-top">
            <span>{{ $dim['name'] }}</span>
            <span class="pct">{{ $dim['percentage'] }}%</span>
          </div>
          <div class="bar-track">
            <div class="bar-fill" style="width:{{ $dim['percentage'] }}%"></div>
          </div>
        </div>
        @endforeach
      </div>

      <div class="card">
        <div class="card-head"><h2>معلوماتك الأساسية</h2></div>
        <div class="info-list">
          <div class="info-row">
            <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.87 3.13-6 7-6s7 2.13 7 6"/></svg></span>
            <span class="lbl">الاسم</span>
            <span class="val">{{ $studentData['name'] }}</span>
          </div>
          <div class="info-row">
            <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 4v16"/></svg></span>
            <span class="lbl">الفرع الدراسي</span>
            <span class="val">{{ $academicProfile['high_school_branch_name'] }}</span>
          </div>
          <div class="info-row">
            <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h4l3 8 4-16 3 8h4"/></svg></span>
            <span class="lbl">المعدل التراكمي</span>
            <span class="val">{{ $academicProfile['score_display'] }}</span>
          </div>
          <div class="info-row">
            <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 3v3M16 3v3"/></svg></span>
            <span class="lbl">سنة التخرج</span>
            <span class="val">{{ $academicProfile['graduation_year'] }}</span>
          </div>
        </div>
        <a href="{{ route('pages.settings') }}" class="edit-link">تعديل المعلومات</a>
      </div>
       <section class="card">
          <div class="card-head"><h2>بيانات التقييم والاختيار</h2></div>
          <div class="settings-list" style="display:flex; flex-direction:column; gap:12px;">
            <div class="stat-box">
              <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span>
              <div><span class="lbl">أخر تقييم مكتمل</span><span class="val">{{ $lastAssessmentDate ?? '—' }}</span></div>
            </div>
            <div class="stat-box">
              <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 3v3M16 3v3"/></svg></span>
              <div><span class="lbl">تاريخ التسجيل</span><span class="val">{{ $registrationDate ?? '—' }}</span></div>
            </div>
            <div class="stat-box">
              <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 3v3M16 3v3"/></svg></span>
              <div><span class="lbl">تاريخ التسليم</span><span class="val">{{ $submissionDate ?? '—' }}</span></div>
            </div>
            <div class="stat-box">
              <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20V10M18 20V4M6 20v-6"/></svg></span>
              <div><span class="lbl">مستوى التقدم</span><span class="val">{{ $progressLevel ?? '—' }}</span></div>
            </div>
          </div>
        </section>
    </section>

    <!-- Retake assessment -->
    <section class="card retake-card">
      <div style="display:flex; align-items:center; gap:14px;">
        <span class="icon-circle">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 4v5h-5"/></svg>
        </span>
        <div class="txt">
          <h4>هل ترغب في {{ $hasCompletedQuiz ? 'إعادة التقييم' : 'بدء التقييم الذكي' }}؟</h4>
          <p>يمكنك إجراء الاختبار للحصول على توصيات دقيقة مبنية على شخصيتك ومعدلك.</p>
        </div>
      </div>
      <a href="{{ route('pages.quiz') }}" class="btn-outline">
        {{ $hasCompletedQuiz ? 'إعادة التقييم الذكي' : 'بدء التقييم الذكي' }}
        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 4v5h-5"/></svg>
      </a>
    </section>

    <!-- Next steps -->
    <section class="card next-steps-card">
      <div class="card-head"><h2>خطواتك القادمة</h2></div>
      <div class="next-steps-grid">
        <div class="next-step-item">
          <span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/></svg></span>
          <h5>استكشف الجامعات</h5>
          <p>تصفح الجامعات التي تقدم تخصصك المفضل.</p>
          <a href="{{ route('universities.index') }}" class="go">استكشاف ←</a>
        </div>
        <div class="next-step-item">
          <span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V5a2 2 0 0 1 2-2h8l6 6v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/><path d="M14 3v6h6"/></svg></span>
          <h5>اقرأ عن التخصصات</h5>
          <p>تعرف على تفاصيل كل تخصص ومستقبل العمل.</p>
          <a href="{{ route('universities.index') }}" class="go">قراءة المزيد ←</a>
        </div>
        <div class="next-step-item">
          <span class="icon-circle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-8.8 8.4 8.5 8.5 0 0 1-4-1L3 20l1.1-4A8.4 8.4 0 1 1 21 11.5z"/></svg></span>
          <h5>تحدث مع المساعد الذكي</h5>
          <p>اسأل عن أي استفسار حول تخصصك ومستقبلك.</p>
          <a href="../chatbot.html" class="go">ابدأ المحادثة ←</a>
        </div>
      </div>
    </section>
  </main>

  @include('partials.student-sidebar')
</div>

<div class="floating-widgets">
  <a href="#" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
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
