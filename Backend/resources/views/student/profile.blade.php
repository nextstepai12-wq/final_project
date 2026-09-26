<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ملفي الشخصي | NextStep AI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
  <link rel="stylesheet" href="{{ asset('css/sidebar-student.css') }}">

  <style>
    body {
      background-color: #F7FAFC !important;
      background-image: none !important;
      color: #1F2937 !important;
      min-height: 100vh;
    }
    .sidebar {
      height: 791px !important;
      border: 1px solid #E5E7EB !important;
      background: #FFFFFF !important;
      box-shadow: 0 4px 18px rgba(23, 56, 115, 0.05) !important;
      border-radius: 16px !important;
    }
  </style>
</head>
<body>

@include('partials.navbar')

@php
  $profile = $user->profile;
  $studentType = $profile?->student_type === 'university_student' ? 'طالب جامعي' : 'طالب توجيهي';
  $branchName = $profile?->highSchoolBranch?->name ?? $profile?->highSchoolBranch?->title;
  $studentMajor = $profile?->currentMajor?->title ?? ($branchName ? $branchName : 'غير محدد');
  $avatarUrl = $profile?->avatar_path ? asset('storage/' . $profile->avatar_path) : 'https://i.pravatar.cc/150?img=13';
  $gpaDisplay = $profile?->gpa !== null ? $profile->gpa . '%' : ($profile?->high_school_score !== null ? $profile->high_school_score . '%' : 'غير مضاف');
  $gpaRaw = $profile?->gpa ?? $profile?->high_school_score ?? null;
  $gradYear = $profile?->graduation_year ?? 2026;
@endphp

<div class="layout">
  <main class="main">

    <!-- أ. بطاقة الملف الشخصي العلوية (Hero Profile Card) -->
    <section class="prof-hero-card">
      <div class="prof-hero-top">
        <div class="prof-user-wrap">
          <div class="prof-avatar-box">
            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="prof-avatar-img" id="studentAvatarImg" onerror="this.src='https://i.pravatar.cc/150?img=13'">
            <div class="prof-verified-badge" title="حساب معتمد وموثق">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <button class="prof-cam-btn" id="btnChangeAvatar" title="تغيير الصورة الشخصية" aria-label="تغيير الصورة الشخصية">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </button>
            <input type="file" id="avatarFileInput" accept="image/*" style="display:none;">
          </div>

          <div class="prof-user-info">
            <div class="prof-title-row">
              <h1 class="prof-name" id="studentName">{{ $user->name }}</h1>
              <span class="prof-track-pill" id="studentTrack">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                {{ $studentType }}{{ $branchName ? ' — ' . $branchName : '' }}
              </span>
            </div>

            <p class="prof-user-bio" id="studentBio">
              المسار الأكاديمي نحو <strong id="studentTargetMajor">{{ $studentMajor }}</strong> • سنة القبول المقترحة <strong>{{ $gradYear }}/{{ $gradYear + 1 }}</strong>
            </p>

            <!-- HARDCODED: اكتمال الملف 85% -->
            <div class="prof-status-badges">
              <span class="prof-status-badge badge-mint">
                <span class="badge-dot"></span>
                <span>اكتمال الملف 85%</span>
              </span>
              <span class="prof-status-badge badge-muted">
                <span class="badge-dot"></span>
                <span>وحدة المساندة الأكاديمية</span>
              </span>
            </div>
          </div>
        </div>

        <div class="prof-hero-actions">
          <button class="prof-btn prof-btn-primary" id="btnShareProfile">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
            <span>مشاركة الملف</span>
          </button>
          <a href="{{ route('pages.settings') }}" class="prof-btn prof-btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            <span>تعديل البيانات</span>
          </a>
        </div>
      </div>

      <!-- شريط البيانات الخمسة -->
      <div class="prof-contact-grid">
        <div class="contact-box">
          <div class="contact-box-icon icon-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          </div>
          <div class="contact-box-content">
            <span class="contact-box-label">البريد الأكاديمي</span>
            <span class="contact-box-val" id="studentEmailVal">{{ $user->email }}</span>
          </div>
        </div>

        <div class="contact-box">
          <div class="contact-box-icon icon-mint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <div class="contact-box-content">
            <span class="contact-box-label">رقم الجوال</span>
            <span class="contact-box-val" id="studentPhoneVal" dir="ltr">{{ $profile?->phone ?? 'غير مضاف' }}</span>
          </div>
        </div>

        <div class="contact-box">
          <div class="contact-box-icon icon-cyan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
          <div class="contact-box-content">
            <span class="contact-box-label">تاريخ الميلاد</span>
            <span class="contact-box-val">{{ $profile?->birth_date ? $profile->birth_date->format('Y-m-d') : 'غير مضاف' }}</span>
          </div>
        </div>

        <div class="contact-box">
          <div class="contact-box-icon icon-amber">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-7-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <div class="contact-box-content">
            <span class="contact-box-label">المحافظة / الإقامة</span>
            <span class="contact-box-val" id="studentLocationVal">{{ $profile?->city ?? 'غير مضاف' }}، فلسطين</span>
          </div>
        </div>

        <!-- HARDCODED: المدرسة -->
        <div class="contact-box">
          <div class="contact-box-icon icon-purple">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </div>
          <div class="contact-box-content">
            <span class="contact-box-label">المدرسة الثانوية</span>
            <span class="contact-box-val" id="studentSchoolVal">غير مضاف</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ب. شبكة المؤشرات الأربعة (4 KPI Cards) -->
    <section class="prof-kpis-grid">
      <div class="prof-kpi-card">
        <div class="kpi-header">
          <div class="kpi-icon-wrap icon-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
          </div>
          <span class="kpi-label">المعدل التراكمي المتوقع</span>
        </div>
        <div class="kpi-body">
          <div class="kpi-val-row">
            <span class="kpi-val" id="studentGpaVal">{{ $gpaDisplay }}</span>
            @if($gpaRaw && $gpaRaw >= 85)
              <span class="kpi-tag tag-mint">مرتبة امتياز</span>
            @elseif($gpaRaw && $gpaRaw >= 75)
              <span class="kpi-tag tag-blue">مرتبة جيد جداً</span>
            @elseif($gpaRaw && $gpaRaw >= 65)
              <span class="kpi-tag tag-cyan">مرتبة جيد</span>
            @endif
          </div>
          <p class="kpi-desc">الحد الأدنى للفرع العلمي: <strong>65%</strong></p>
        </div>
      </div>

      <div class="prof-kpi-card">
        <div class="kpi-header">
          <div class="kpi-icon-wrap icon-mint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
          <span class="kpi-label">التخرج المتوقع</span>
        </div>
        <div class="kpi-body">
          <div class="kpi-val-row">
            <span class="kpi-val text-navy">صيف {{ $gradYear }}</span>
            <span class="kpi-tag tag-cyan">الفصل القادم</span>
          </div>
          <!-- HARDCODED: عدد الأيام -->
          <p class="kpi-desc">متبقي على التقديم: <strong>130 يوماً</strong></p>
        </div>
      </div>

      <!-- HARDCODED: الجاهزية الجامعية -->
      <div class="prof-kpi-card">
        <div class="kpi-header">
          <div class="kpi-icon-wrap icon-cyan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
          </div>
          <span class="kpi-label">الجاهزية الجامعية العامة</span>
        </div>
        <div class="kpi-body">
          <div class="kpi-val-row">
            <span class="kpi-val text-blue">92%</span>
            <span class="kpi-tag tag-blue">توافق نوعي فائق</span>
          </div>
          <a href="{{ url('/results') }}" class="kpi-link">استعراض مصفوفة القدرات ←</a>
        </div>
      </div>

      <!-- HARDCODED: تقييم الميول -->
      <div class="prof-kpi-card">
        <div class="kpi-header">
          <div class="kpi-icon-wrap icon-purple">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </div>
          <span class="kpi-label">تقييم الميول الذكي</span>
        </div>
        <div class="kpi-body">
          <div class="kpi-val-row">
            <div class="kpi-val-text">
              <span class="status-dot-green"></span>
              <span>مكتمل ومُحدَّث</span>
            </div>
            <span class="kpi-tag tag-purple">نمط RIASEC معتمد وموثق</span>
          </div>
          <a href="javascript:void(0)" class="kpi-link" id="btnDownloadReport">تحميل التقرير التفصيلي (PDF)</a>
        </div>
      </div>
    </section>

    <!-- ج. الشبكة الرئيسية ثنائية الأعمدة -->
    <div class="prof-main-grid">

      <!-- العمود الأيمن -->
      <div class="prof-col-main">

        <!-- 1. أبعاد التقييم الستة - HARDCODED -->
        <section class="prof-card">
          <div class="prof-card-head">
            <div class="prof-card-title-group">
              <div class="prof-card-icon-title">
                <h2 class="prof-card-title">أبعاد التقييم الستة للطالب</h2>
              </div>
              <p class="prof-card-subtitle">تحليل دقيق وموضوعي لقدرات الطالب المتوسطة والعميقة استناداً لاختبار الميول المعتمد.</p>
            </div>
            <span class="prof-badge-outlined">نموذج التوافق الأكاديمي 4.0</span>
          </div>

          <div class="dimensions-list">
            @foreach($evaluationDimensions as $key => $dim)
            <div class="dim-item">
              <div class="dim-head">
                <div class="dim-title-wrap">
                  <span class="dim-icon-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
                  <span class="dim-name">{{ $dim['name'] ?? $key }}</span>
                </div>
                <span class="dim-score score-{{ $dim['color'] ?? 'blue' }}">{{ $dim['percentage'] ?? 0 }}%</span>
              </div>
              <div class="dim-bar-track">
                <div class="dim-bar-fill fill-{{ $dim['color'] ?? 'blue' }}" style="width: {{ $dim['percentage'] ?? 0 }}%;"></div>
              </div>
              <p class="dim-desc">{{ $dim['desc'] ?? '' }}</p>
            </div>
            @endforeach
          </div>
        </section>

        <!-- 2. تحليل المستشار الذكي -->
        <section class="prof-ai-core-card">
          <div class="ai-core-head">
            <div class="ai-core-title-box">
              <div class="ai-core-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
              </div>
              <div>
                <h3 class="ai-core-heading">تحليل المستشار الذكي (NextStep AI Core)</h3>
              </div>
            </div>
            @php $topMatch = $suggestedSpecializations[0]['match_percentage'] ?? 94; @endphp
            <span class="ai-core-tag">توصية فائقة التوافق ({{ $topMatch }}%)</span>
          </div>

          <p class="ai-core-text">
            يتطابق ملفك الأكاديمي تماماً مع المسارات التقنية والهندسية المتقدمة بنسبة توافق تصل إلى <strong>{{ $topMatch }}%</strong>. مما يرجح تخصصات {{ $suggestedSpecializations[0]['title'] ?? 'علوم الحاسوب' }} كمسار أول لمستقبلك لتحقيق أعلى فرص التميز والقبول.
          </p>

          <div class="ai-core-actions">
            <a href="{{ route('universities.index') }}" class="prof-btn prof-btn-primary">
              <span>استعراض الجامعات المتطابقة (18 جامعة)</span>
              <span>←</span>
            </a>
          </div>
        </section>

        <!-- 3. الاهتمامات والمهارات -->
        <section class="prof-card">
          <style>
            .skills-interactive-area {
                background: #F8FAFC; border: 1px solid #E5E7EB; border-radius: 12px; padding: 16px; margin-top: 15px;
            }
            .skills-badges-wrap { min-height: 40px; display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
            .skill-pill { 
                background: var(--blue, #2F68FF); color: white; padding: 6px 12px; border-radius: 9999px; 
                font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 6px; 
                box-shadow: 0 2px 4px rgba(47, 104, 255, 0.2); transition: 0.2s;
            }
            .skill-pill:hover { background: #1e52e0; transform: translateY(-1px); }
            .skill-remove-btn { 
                background: rgba(255,255,255,0.2); border: none; color: white; border-radius: 50%; 
                width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; 
                cursor: pointer; font-size: 12px; transition: 0.2s;
            }
            .skill-remove-btn:hover { background: rgba(255,255,255,0.4); }
            
            .skill-search-wrapper { position: relative; width: 100%; }
            .skill-search-input { 
                width: 100%; padding: 12px 40px 12px 16px; /* RTL padding */
                border: 1px solid #D1D5DB; border-radius: 8px; 
                font-family: inherit; font-size: 14px; color: #1F2937; 
                transition: all 0.2s ease; outline: none; background: #fff;
            }
            .skill-search-input:focus { 
                border-color: var(--blue, #2F68FF); box-shadow: 0 0 0 3px rgba(47, 104, 255, 0.15); 
            }
            .skill-search-icon { 
                position: absolute; right: 14px; top: 50%; transform: translateY(-50%); 
                color: #9CA3AF; width: 18px; height: 18px; pointer-events: none;
            }
            .skill-dropdown {
                position: absolute; top: calc(100% + 5px); left: 0; right: 0; z-index: 50;
                background: #fff; border: 1px solid #E5E7EB; border-radius: 8px;
                box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
                max-height: 220px; overflow-y: auto; display: none;
            }
            .skill-dropdown-item {
                padding: 12px 16px; font-size: 14px; color: #1F2937; cursor: pointer;
                transition: background 0.2s; display: flex; align-items: center; justify-content: space-between;
                border-bottom: 1px solid #F3F4F6;
            }
            .skill-dropdown-item:last-child { border-bottom: none; }
            .skill-dropdown-item:hover { background: #F3F4F6; color: var(--navy, #173873); }
            .skill-dropdown-add {
                color: var(--blue, #2F68FF); font-weight: 600; background: #F8FAFC;
            }
            .skill-dropdown-add:hover { background: #EFF6FF; }
            .empty-skills-msg { color: #6B7280; font-size: 13.5px; padding: 10px 0; width: 100%; text-align: center; }
          </style>

          <!-- الترويسة الأساسية -->
          <div class="prof-card-head">
            <div class="prof-card-title-group">
              <h2 class="prof-card-title">الاهتمامات والمهارات المستهدفة</h2>
              <p class="prof-card-subtitle">الكلمات المفتاحية والمهارات التي يتم على أساسها توليد ترشيحات التخصص.</p>
            </div>
          </div>

          <!-- منطقة التفاعل الحديثة -->
          <div class="skills-interactive-area">
            <div class="skills-badges-wrap" id="skillsContainer">
              @forelse ($user->skills as $skill)
                <div class="skill-pill" data-id="{{ $skill->id }}">
                  <span>{{ $skill->name }}</span>
                  <button class="skill-remove-btn" title="حذف">✕</button>
                </div>
              @empty
                <div class="empty-skills-msg" id="emptySkillsMsg">لم تقم بإضافة أي مهارات بعد، ابدأ بالبحث أدناه.</div>
              @endforelse
            </div>

            <div class="skill-search-wrapper">
              <svg class="skill-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="skillSearchInput" class="skill-search-input" placeholder="اكتب للبحث عن مهارة (مثال: برمجة، تحليل)..." autocomplete="off">
              <div id="skillSearchResults" class="skill-dropdown"></div>
            </div>
          </div>
        </section>

      </div>

      <!-- العمود الأيسر -->
      <div class="prof-col-side">

        <!-- 1. خطتك الأكاديمية - HARDCODED -->
        <section class="prof-plan-card">
          <span class="plan-card-badge">التخطيط المتزامن ذكياً • 130 يوماً متبقية</span>
          <h3 class="plan-card-title">خطتك الأكاديمية المصممة</h3>
          <p class="plan-card-desc">
            أعد المستشار الذكي خطة عمل تسريعية لـ 130 يوماً لبلوغ التفوق التنافسي في كليات الهندسة والحاسوب الموصوفة.
          </p>

          <ul class="plan-checklist">
            <li class="check-item done">
              <span class="check-icon">✓</span>
              <span>اختبار مواءمة المقاييس (مكتمل)</span>
            </li>
            <li class="check-item done">
              <span class="check-icon">✓</span>
              <span>تجربة الاختبار التدريبي التجريبي بالذكاء الاصطناعي</span>
            </li>
            <li class="check-item pending">
              <span class="check-icon">○</span>
              <span>حجز جلسة إرشاد وتوجيه مباشر مخصص</span>
            </li>
          </ul>

          <a href="{{ route('student.study-plan-view') }}" class="prof-btn-plan">
            <span>عرض الخطة الدراسية الكاملة</span>
            <span>←</span>
          </a>
        </section>

        <!-- 2. أعلى التخصصات مطابقة - HARDCODED -->
        <section class="prof-card">
          <div class="prof-side-card-head">
            <h3 class="prof-side-title">أعلى التخصصات مطابقة</h3>
            <span class="prof-badge-outlined">حسب ملفك</span>
          </div>

          <div class="spec-matches-list">
            @foreach($suggestedSpecializations as $spec)
            <div class="spec-match-item">
              <div class="spec-match-icon {{ $spec['bg_class'] ?? '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
              </div>
              <div class="spec-match-info">
                <div class="spec-match-name">{{ $spec['title'] }}</div>
                <span class="spec-match-univ">{{ $spec['description'] ?? 'البرمجة والتطوير' }}</span>
              </div>
              <span class="spec-match-pct pct-{{ str_contains($spec['bg_class'] ?? '', 'cs') ? 'mint' : (str_contains($spec['bg_class'] ?? '', 'se') ? 'blue' : 'cyan') }}">{{ $spec['match_percentage'] }}% توافق</span>
            </div>
            @endforeach
          </div>

          <a href="{{ url('/results') }}" class="spec-all-link">
            <span>استعراض كافة التخصصات والجامعات المتاحة</span>
            <span>←</span>
          </a>
        </section>

        <!-- 3. إعدادات الحساب والأمان -->
        <section class="prof-card">
          <div class="prof-side-card-head">
            <h3 class="prof-side-title">إعدادات الحساب والأمان</h3>
          </div>

          <div class="settings-quick-list">
            <a href="{{ route('pages.settings') }}" class="setting-quick-row">
              <div class="setting-row-content">
                <div class="setting-icon-box">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <span>تعديل بيانات الحساب الأكاديمي</span>
              </div>
              <span class="row-arrow">›</span>
            </a>

            <a href="{{ route('pages.settings') }}" class="setting-quick-row">
              <div class="setting-row-content">
                <div class="setting-icon-box">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </div>
                <span>تفضيلات الإشعارات والتنبيهات</span>
              </div>
              <span class="row-arrow">›</span>
            </a>

            <a href="{{ route('pages.settings') }}" class="setting-quick-row">
              <div class="setting-row-content">
                <div class="setting-icon-box">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <span>كلمة المرور والأمان الذاتي</span>
              </div>
              <span class="row-arrow">›</span>
            </a>

            <a href="javascript:void(0)" class="setting-quick-row" onclick="showToast('جاري تحضير ملف السجل الأكاديمي الرقمي...')">
              <div class="setting-row-content">
                <div class="setting-icon-box">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                </div>
                <span>تنزيل التقرير الأكاديمي الشامل (PDF)</span>
              </div>
              <span class="row-arrow">›</span>
            </a>
          </div>
        </section>

      </div>

    </div>

    <!-- د. شريط اعتماد وتكامل البيانات -->
    <section class="prof-verify-bar">
      <div class="verify-bar-right">
        <div class="verify-badge-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
        </div>
        <div class="verify-text-group">
          <h4 class="verify-title">اعتماد وتكامل البيانات الرسمية</h4>
          <p class="verify-desc">تمت مراجعة معدلات التوجيهي العامة ومعايير القبول ومطابقتها مع بوابات الجامعات الفلسطينية الشريكة وهيئة الاعتماد والجودة.</p>
        </div>
      </div>

      <div class="verify-bar-left">
        <div class="student-id-badge">
          <span>رقم هوية الطالب: <strong>{{ $user->id }}</strong></span>
        </div>
      </div>
    </section>

  </main>

  @include('partials.student-sidebar')
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>

<div class="floating-widgets">
  <a href="{{ url('chatbot') }}" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
    <img src="{{ asset('assets/chatbot.jpeg') }}" alt="المرشد الذكي" class="ai-guide-avatar">
    <span class="tooltip">المرشد الذكي</span>
  </a>
  <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
    <span class="tooltip">تواصل عبر واتساب</span>
  </a>
</div>

<!-- Toast Notification -->
<div class="prof-toast" id="profToast">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
  <span id="toastMessage">تم تنفيذ الإجراء بنجاح!</span>
</div>

<script>
  // Toast system
  let toastTimeout;
  function showToast(msg) {
    const toast = document.getElementById('profToast');
    const text = document.getElementById('toastMessage');
    if (!toast || !text) return;
    text.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => { toast.classList.remove('show'); }, 3500);
  }

  // Share profile
  const btnShareProfile = document.getElementById('btnShareProfile');
  if (btnShareProfile) {
    btnShareProfile.addEventListener('click', () => {
      navigator.clipboard.writeText(window.location.href).then(() => {
        showToast('تم نسخ رابط ملفك الأكاديمي إلى الحافظة بنجاح!');
      }).catch(() => {
        showToast('تم إعداد رابط الملف الشخصي للمشاركة.');
      });
    });
  }

  // Download report
  const btnDownloadReport = document.getElementById('btnDownloadReport');
  if (btnDownloadReport) {
    btnDownloadReport.addEventListener('click', () => {
      showToast('جاري توليد تقرير RIASEC والمصفوفة التحليلية بصيغة PDF...');
    });
  }

  // Avatar change
  const btnChangeAvatar = document.getElementById('btnChangeAvatar');
  const avatarFileInput = document.getElementById('avatarFileInput');
  const studentAvatarImg = document.getElementById('studentAvatarImg');

  if (btnChangeAvatar && avatarFileInput) {
    btnChangeAvatar.addEventListener('click', () => avatarFileInput.click());
    avatarFileInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (event) => {
          if (studentAvatarImg) studentAvatarImg.src = event.target.result;
          showToast('تم تحديث صورتك الشخصية بنجاح!');
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // إدارة مهارات واهتمامات الطالب (بحث محلي فوري)
  const skillsContainer = document.getElementById('skillsContainer');
  const searchInput = document.getElementById('skillSearchInput');
  const searchResults = document.getElementById('skillSearchResults');
  const emptySkillsMsg = document.getElementById('emptySkillsMsg');
  
  // تحميل كل المهارات من السيرفر كمتغير محلي لتسريع البحث
  const allSkills = {!! $allSkills->toJson() !!};

  if (searchInput && searchResults) {
    searchInput.addEventListener('focus', () => {
      searchResults.style.display = 'block';
      renderSkills(searchInput.value.trim());
    });
    
    searchInput.addEventListener('click', () => {
      searchResults.style.display = 'block';
      renderSkills(searchInput.value.trim());
    });

    document.addEventListener('click', (e) => {
      if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.style.display = 'none';
      }
    });

    // بحث فوري بدون أي تأخير
    searchInput.addEventListener('input', (e) => {
      searchResults.style.display = 'block';
      renderSkills(e.target.value.trim());
    });
  }

  function renderSkills(query) {
    searchResults.innerHTML = '';
    
    // فلترة المهارات محلياً
    const filtered = allSkills.filter(s => s.name.toLowerCase().includes(query.toLowerCase())).slice(0, 10);
    
    if (filtered.length > 0) {
      filtered.forEach(skill => {
        const item = document.createElement('div');
        item.className = 'skill-dropdown-item';
        item.textContent = skill.name;
        item.onclick = () => attachSkill(skill.name);
        searchResults.appendChild(item);
      });
    }
    
    // إضافة خيار مهارة جديدة إذا لم تكن مطابقة تماماً
    if (query && !filtered.some(s => s.name.toLowerCase() === query.toLowerCase())) {
      const addItem = document.createElement('div');
      addItem.className = 'skill-dropdown-item skill-dropdown-add';
      addItem.textContent = `+ إضافة "${query}"`;
      addItem.onclick = () => attachSkill(query);
      searchResults.appendChild(addItem);
    }
    
    if (searchResults.innerHTML === '') {
      searchResults.innerHTML = '<div style="padding: 10px 14px; font-size: 13.5px; color: #9CA3AF; text-align: center;">اكتب مهارة للبحث...</div>';
    }
  }

  function attachSkill(name) {
    searchResults.style.display = 'none';
    searchInput.value = '';
    
    const existing = Array.from(skillsContainer.querySelectorAll('.skill-pill span'))
                          .find(span => span.textContent.trim() === name);
    if(existing) return showToast('المهارة مضافة مسبقاً');

    if(emptySkillsMsg) emptySkillsMsg.style.display = 'none';

    // حفظ في قاعدة البيانات بالخلفية
    fetch(`{{ route('student.skills.attach') }}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ name: name })
    })
    .then(res => res.json())
    .then(data => {
      if(data.status === 'success') {
        const pill = document.createElement('div');
        pill.className = 'skill-pill';
        pill.dataset.id = data.skill.id;
        pill.innerHTML = `<span>${data.skill.name}</span><button class="skill-remove-btn" title="حذف">✕</button>`;
        skillsContainer.appendChild(pill);
        showToast(`تمت إضافة "${data.skill.name}" بنجاح!`);
      }
    });
  }

  if (skillsContainer) {
    skillsContainer.addEventListener('click', (e) => {
      if (e.target.classList.contains('skill-remove-btn')) {
        const pill = e.target.closest('.skill-pill');
        if (pill && pill.dataset.id) {
          const skillId = pill.dataset.id;
          const skillName = pill.querySelector('span').textContent;
          
          pill.remove(); // إزالة فورية من الشاشة
          if(skillsContainer.querySelectorAll('.skill-pill').length === 0 && emptySkillsMsg) {
             emptySkillsMsg.style.display = 'block';
          }
          
          fetch(`{{ route('student.skills.detach') }}`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: skillId })
          })
          .then(res => res.json())
          .then(data => {
            if(data.status === 'success') {
              showToast(`تمت إزالة "${skillName}"`);
            }
          });
        }
      }
    });
  }

  // Account dropdown
  document.addEventListener('DOMContentLoaded', function() {
    const trigger = document.getElementById('accountDropdownBtn');
    const dropdown = document.getElementById('accountDropdown');
    if (trigger && dropdown) {
      trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        const expanded = trigger.getAttribute('aria-expanded') === 'true';
        trigger.setAttribute('aria-expanded', !expanded);
        dropdown.classList.toggle('open');
      });
      document.addEventListener('click', function() {
        trigger.setAttribute('aria-expanded', 'false');
        dropdown.classList.remove('open');
      });
    }
  });
</script>
</body>
</html>
