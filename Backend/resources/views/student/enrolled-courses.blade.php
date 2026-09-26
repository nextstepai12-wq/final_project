<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>المساقات المسجلة — NextStep AI</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-student.css') }}">
<link rel="stylesheet" href="{{ asset('css/study-plan.css') }}">
</head>
<body>
@include('partials.navbar')
<div class="layout">
  <main class="main">
    <div class="plan-wrap">
    <div class="plan-head">
      <h1>المساقات المسجلة - {{ $major ? $major->title : 'غير محدد' }}</h1>
      <p>قائمة المواد التي قمت بإضافتها من خطتك الدراسية مصنفة حسب الفصل</p>
    </div>

    <div class="plan-table-wrap">
      <div id="enrolledContainer" class="semesters-grid">
        @if(isset($enrolledCourses) && $enrolledCourses->count() > 0)
          @foreach($enrolledCourses as $semester => $courses)
            <div class="semester-block">
              <h3>{{ $semester }}</h3>
              @foreach($courses as $studentCourse)
                <div class="course-row">
                  <span class="course-name">{{ $studentCourse->studyPlanCourse->course->name_ar ?? $studentCourse->studyPlanCourse->course->name ?? 'مادة غير معروفة' }}</span>
                  <span class="course-meta">
                    <span class="course-code">{{ $studentCourse->studyPlanCourse->course->code }}</span>
                    <span class="course-hours">{{ $studentCourse->studyPlanCourse->effective_credit_hours }} س</span>
                  </span>
                </div>
              @endforeach
            </div>
          @endforeach
        @else
          <p style="color: var(--muted); grid-column: span 2; text-align: center;">لم تقم بإضافة أي مادة بعد.</p>
        @endif
      </div>
    </div>
    
    <div style="margin-top: 20px;">
      <a href="{{ route('student.study-plan-view') }}" class="btn-compare">العودة للخطة الدراسية</a>
    </div>
  </main>
  @include('partials.student-sidebar')
</div>

</body>
</html>