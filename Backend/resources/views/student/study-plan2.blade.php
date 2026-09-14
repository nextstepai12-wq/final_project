<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>المواد المسجلة بالفصول — NextStep AI</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
<link href="{{ asset('css/header.css') }}" rel="stylesheet">
<link href="{{ asset('css/footer.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link href="{{ asset('css/study-plan.css') }}" rel="stylesheet">
<style>
@media (max-width:960px){.plan-layout{grid-template-columns:1fr}.plan-stats{flex-direction:row;flex-wrap:wrap}.plan-stats .stat-card{flex:1;min-width:140px}.progress-track{order:3}.sidebar{display:none}}
@media (max-width:640px){.semesters-grid{grid-template-columns:1fr}.schedule-row{grid-template-columns:repeat(2,1fr)}.plan-stats{flex-direction:column}.course-modal-meta-grid{grid-template-columns:repeat(2,1fr)}}
</style>
</head>
<body>
<script src="{{ asset('js/header-dashboard.js') }}"></script>

@php
  $totalCourses = $enrolledCourses->flatten()->count();
  $totalHours = $enrolledCourses->flatten()->sum(fn ($studentCourse) => $studentCourse->studyPlanCourse?->effective_credit_hours ?? 0);
@endphp

<div class="student-layout">
  <div class="plan-wrap">
    <div class="plan-head">
      <h1>المواد الدراسية المسجلة بالفصول</h1>
      <p>قائمة المواد التي قمت بإضافتها من خطتك الدراسية مصنفة حسب الفصل</p>
    </div>

    <div class="plan-stats">
      <div class="stat-card"><div class="stat-value">{{ $totalCourses }}</div><div class="stat-label">مواد مسجلة</div></div>
      <div class="stat-card"><div class="stat-value">{{ $totalHours }}</div><div class="stat-label">ساعة معتمدة</div></div>
    </div>

    <div class="plan-table-wrap">
      <div id="enrolledContainer" class="semesters-grid">
        @forelse ($enrolledCourses as $semester => $courses)
          <div class="semester-block">
            <h3>{{ $semester }}</h3>
            @foreach ($courses as $studentCourse)
              @php $planCourse = $studentCourse->studyPlanCourse; $course = $planCourse?->course; @endphp
              <div class="course-row" data-code="{{ $course?->code }}" data-name="{{ $course?->name_ar }}">
                <span class="course-name">{{ $course?->name_ar ?? 'مقرر غير معروف' }}</span>
                <span class="course-meta"><span class="course-code">{{ $course?->code ?? '—' }}</span><span class="course-hours">{{ $planCourse?->effective_credit_hours ?? 0 }} س</span></span>
              </div>
            @endforeach
          </div>
        @empty
          <p style="color: var(--muted); grid-column: span 2; text-align: center;">لم تقم بإضافة أي مادة بعد.</p>
        @endforelse
      </div>
    </div>

    <div style="margin-top:20px;"><a href="{{ route('pages.study-plan') }}" class="btn-compare">العودة للخطة الدراسية</a></div>
  </div>

  <aside class="sidebar">
    <div class="group-label">القائمة الرئيسية</div>
    <nav>
      <a href="{{ route('student.dashboard') }}" class="nav-item">لوحة الطالب</a>
      <a href="{{ route('pages.study-plan') }}" class="nav-item">الخطة الدراسية</a>
      <a href="{{ route('pages.quiz') }}" class="nav-item">الاختيار الذكي</a>
      <a href="{{ route('universities.index') }}" class="nav-item">الجامعات</a>
      <a href="../chatbot.html" class="nav-item">المساعد الذكي</a>
    </nav>
    <div class="group-label">حسابي</div>
    <nav>
      <a href="{{ route('student.profile') }}" class="nav-item">ملفي الشخصي</a>
      <a href="{{ route('pages.settings') }}" class="nav-item">الإعدادات</a>
    </nav>
  </aside>
</div>

<div class="floating-widgets"><a href="../chatbot.html" class="float-btn ai-guide-btn" aria-label="المرشد الذكي"><span class="tooltip">المرشد الذكي</span></a><a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب"><span class="tooltip">تواصل عبر واتساب</span></a></div>

<script>
const searchInput = document.getElementById('courseSearchInput');
if (searchInput) {
  searchInput.addEventListener('input', (event) => {
    const searchTerm = event.target.value.toLowerCase().trim();
    document.querySelectorAll('.course-row').forEach((row) => {
      row.style.display = row.textContent.toLowerCase().includes(searchTerm) ? '' : 'none';
    });
  });
}
</script>
</body>
</html>
