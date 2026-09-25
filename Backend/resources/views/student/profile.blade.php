<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>ملفي الشخصي | NextStep AI - خطوتك الذكية لمستقبلك الجامعي</title>

  <!-- Google Fonts: Cairo للعناوين والنصوص العربية، Poppins للإنجليزية والأرقام -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- External CSS Stylesheets (نفس تسلسل هيدر وسايدبار المشروع المعتمد في student-settings) -->
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">

  <style>
    body {
      background-color: #F7FAFC !important;
      background-image: none !important;
      color: #1F2937 !important;
      min-height: 100vh;
      font-family: 'Cairo', sans-serif !important;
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

  <!-- ================= 1. الهيدر الموحد لمنظومة NextStep AI ================= -->
  <script src="{{ asset('js/header-dashboard.js') }}"></script>

@php
  $profile = $user->profile;
  $studentType = $profile?->student_type === 'university_student' ? 'طالب جامعي' : 'طالب توجيهي';
  $branchName = $profile?->highSchoolBranch?->name ?? $profile?->highSchoolBranch?->title;
  $avatarUrl = $profile?->avatar_path ? asset('storage/' . $profile->avatar_path) : asset('assets/student.png');
  $userInitials = mb_substr($user->name ?? 'أحمد', 0, 2);
  $gpaFormatted = $profile?->gpa !== null ? $profile->gpa . '%' : ($profile?->high_school_score !== null ? $profile->high_school_score . '%' : '91%');
  $phoneFormatted = $profile?->phone ?? '+970 59-912-3456';
  $cityFormatted = $profile?->city ?? 'غزة، فلسطين';
  $schoolFormatted = $profile?->currentUniversity?->name ?? ($profile?->currentMajor?->title ?? 'مدرسة ابن رشد الثانوية');
  $gradYearFormatted = $profile?->graduation_year ?? 'صيف 2026';
@endphp

  <!-- ================= 2. هيكل الصفحة (Layout: المحتوى الرئيسي + القائمة الجانبية) ================= -->
  <div class="layout">

    <!-- ================= المحتوى الرئيسي للملف الشخصي ================= -->
    <main class="main">

      <!-- شريط فتح القائمة الجانبية للشاشات الصغيرة (Mobile Drawer Trigger) -->
      <div class="mobile-sidebar-toggle-bar">
        <button type="button" class="btn-mobile-sidebar-trigger" id="btnOpenMobileDrawer">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
          <span>تصفح القائمة والخدمات الرئيسية</span>
        </button>
      </div>

      <!-- ----------------------------------------------------
           أ. بطاقة الملف الشخصي العلوية (Hero Profile Card)
           ---------------------------------------------------- -->
      <section class="prof-hero-card">
        <div class="prof-hero-top">
          <!-- تفاصيل الطالب وصورته -->
          <div class="prof-user-wrap">
            <div class="prof-avatar-box" id="profAvatarBox">
              <span class="prof-avatar-initials" id="profAvatarInitials" style="display:none;">{{ $userInitials }}</span>
              <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="prof-avatar-img" id="studentAvatarImg" onerror="this.style.display='none'; document.getElementById('profAvatarInitials').style.display='flex';">
              <!-- شارة التوثيق الخضراء أعلى اليمين -->
              <div class="prof-verified-badge" title="حساب معتمد وموثق">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
              <!-- زر تغيير الصورة أسفل اليسار -->
              <a href="{{ route('student.settings') }}" class="prof-cam-btn" id="btnChangeAvatar" title="تغيير الصورة الشخصية" aria-label="تغيير الصورة الشخصية" style="text-decoration:none;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
              </a>
            </div>

            <div class="prof-user-info">
              <div class="prof-title-row">
                <h1 class="prof-name" id="studentName">{{ $user->name }}</h1>
                <span class="prof-track-pill" id="studentTrack">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                  {{ $studentType }}{{ $branchName ? ' — ' . $branchName : ' — الفرع العلمي' }}
                </span>
              </div>

              <p class="prof-user-bio" id="studentBio">
                المسار الأكاديمي نحو <strong id="studentTargetMajor">{{ $profile?->currentMajor?->title ?? 'هندسة البرمجيات والذكاء الاصطناعي' }}</strong> • سنة القبول المقترحة <strong>{{ $profile?->graduation_year ?? '2026/2027' }}</strong>
              </p>

              <!-- الشارات الثلاث للحالة -->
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

          <!-- أزرار الإجراءات العلوية -->
          <div class="prof-hero-actions">
            <button class="prof-btn prof-btn-primary" id="btnShareProfile">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
              <span>مشاركة الملف</span>
            </button>
            <a href="{{ route('student.settings') }}" class="prof-btn prof-btn-outline" id="btnEditProfile" style="text-decoration:none;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              <span>تعديل السيرة الذاتية</span>
            </a>
          </div>
        </div>

        <!-- شريط البيانات الخمسة السفلية داخل بطاقة الهيرو -->
        <div class="prof-contact-grid">
          <!-- 1. البريد الإلكتروني -->
          <div class="contact-box">
            <div class="contact-box-icon icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </div>
            <div class="contact-box-content">
              <span class="contact-box-label">البريد الأكاديمي</span>
              <span class="contact-box-val" id="studentEmailVal">{{ $user->email }}</span>
            </div>
          </div>

          <!-- 2. الهاتف -->
          <div class="contact-box">
            <div class="contact-box-icon icon-mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </div>
            <div class="contact-box-content">
              <span class="contact-box-label">رقم الجوال</span>
              <span class="contact-box-val" id="studentPhoneVal" dir="ltr">{{ $phoneFormatted }}</span>
            </div>
          </div>

          <!-- 3. تاريخ الميلاد -->
          <div class="contact-box">
            <div class="contact-box-icon icon-cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="contact-box-content">
              <span class="contact-box-label">تاريخ الميلاد</span>
              <span class="contact-box-val">{{ $profile?->birth_date?->format('Y-m-d') ?? '12 أبريل 2006' }}</span>
            </div>
          </div>

          <!-- 4. المحافظة / الإقامة -->
          <div class="contact-box">
            <div class="contact-box-icon icon-amber">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-7-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div class="contact-box-content">
              <span class="contact-box-label">المحافظة / الإقامة</span>
              <span class="contact-box-val" id="studentLocationVal">{{ $cityFormatted }}</span>
            </div>
          </div>

          <!-- 5. المدرسة الثانوية -->
          <div class="contact-box">
            <div class="contact-box-icon icon-purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div class="contact-box-content">
              <span class="contact-box-label">المدرسة الثانوية</span>
              <span class="contact-box-val" id="studentSchoolVal">{{ $schoolFormatted }}</span>
            </div>
          </div>
        </div>
      </section>

      <!-- ----------------------------------------------------
           ب. شبكة المؤشرات الأربعة الرئيسية (4 KPI Cards Row)
           ---------------------------------------------------- -->
      <section class="prof-kpis-grid">
        <!-- 1. المعدل التراكمي المتوقع -->
        <div class="prof-kpi-card">
          <div class="kpi-header">
            <div class="kpi-icon-wrap icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
            </div>
            <span class="kpi-label">المعدل التراكمي</span>
          </div>
          <div class="kpi-body">
            <div class="kpi-val-row">
              <span class="kpi-val" id="studentGpaVal">{{ $gpaFormatted }}</span>
              <span class="kpi-tag tag-mint">مرتبة امتياز</span>
            </div>
            <p class="kpi-desc">الحد الأدنى للفرع العلمي: <strong>65%</strong></p>
          </div>
        </div>

        <!-- 2. التخرج المتوقع -->
        <div class="prof-kpi-card">
          <div class="kpi-header">
            <div class="kpi-icon-wrap icon-mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <span class="kpi-label">التخرج المتوقع</span>
          </div>
          <div class="kpi-body">
            <div class="kpi-val-row">
              <span class="kpi-val text-navy">{{ $gradYearFormatted }}</span>
              <span class="kpi-tag tag-cyan">الفصل القادم</span>
            </div>
            <p class="kpi-desc">متبقي على التقديم: <strong>130 يوماً</strong></p>
          </div>
        </div>

        <!-- 3. الجاهزية الجامعية العامة -->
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
            <a href="{{ url('/student/recommendations') }}" class="kpi-link">استعراض مصفوفة القدرات ←</a>
          </div>
        </div>

        <!-- 4. تقييم الميول الذكي -->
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
                <span>مكتمل ومُحدَّث</span>
              </div>
              <span class="kpi-tag tag-purple">نمط RIASEC معتمد وموثق</span>
            </div>
            <a href="javascript:void(0)" class="kpi-link" id="btnDownloadReport">تحميل التقرير التفصيلي (PDF)</a>
          </div>
        </div>
      </section>

      <!-- ----------------------------------------------------
           ج. الشبكة الرئيسية ثنائية الأعمدة (Two-Column Main Grid)
           ---------------------------------------------------- -->
      <div class="prof-main-grid">

        <!-- ================= العمود الأيمن (المحتوى التقييمي التحليلي الأوسع) ================= -->
        <div class="prof-col-main">

          <!-- 1. أبعاد التقييم الستة للطالب -->
          <section class="prof-card">
            <div class="prof-card-head">
              <div class="prof-card-title-group">
                <div class="prof-card-icon-title">
                  <h2 class="prof-card-title">أبعاد التقييم الستة للطالب</h2>
                </div>
                <p class="prof-card-subtitle">تحليل دقيق وموضوعي لقدرات الطالب استناداً لاختبار الميول المعتمد.</p>
              </div>
              <span class="prof-badge-outlined">نموذج التوافق الأكاديمي 4.0</span>
            </div>

            <!-- قائمة الأبعاد الستة مع أشرطة التقدم والشرح الدقيق -->
            <div class="dimensions-list">
              <!-- 1. البعد المنطقي والرياضي -->
              <div class="dim-item">
                <div class="dim-head">
                  <div class="dim-title-wrap">
                    <span class="dim-icon-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
                    <span class="dim-name">البعد المنطقي والرياضي (Analytical)</span>
                  </div>
                  <span class="dim-score score-mint">90%</span>
                </div>
                <div class="dim-bar-track">
                  <div class="dim-bar-fill fill-mint" style="width: 90%;"></div>
                </div>
                <p class="dim-desc">قدرة استثنائية في الربط بين المعادلات الحسابية المتقدمة واستخراج الأنماط العددية والمعادلات الهندسية المعقدة.</p>
              </div>

              <!-- 2. البعد التقني والتكنولوجي -->
              <div class="dim-item">
                <div class="dim-head">
                  <div class="dim-title-wrap">
                    <span class="dim-icon-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
                    <span class="dim-name">البعد التقني والتكنولوجي (Technical)</span>
                  </div>
                  <span class="dim-score score-blue">85%</span>
                </div>
                <div class="dim-bar-track">
                  <div class="dim-bar-fill fill-blue" style="width: 85%;"></div>
                </div>
                <p class="dim-desc">استيعاب سريع للأنظمة الرقمية، لغات البرمجة، وبناء وتعديل قواعد البيانات وتفكيك المشكلات المنطقية للنظم البرمجية.</p>
              </div>

              <!-- 3. البعد الإبداعي والابتكاري -->
              <div class="dim-item">
                <div class="dim-head">
                  <div class="dim-title-wrap">
                    <span class="dim-icon-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
                    <span class="dim-name">البعد الإبداعي والابتكاري (Creative)</span>
                  </div>
                  <span class="dim-score score-cyan">78%</span>
                </div>
                <div class="dim-bar-track">
                  <div class="dim-bar-fill fill-cyan" style="width: 78%;"></div>
                </div>
                <p class="dim-desc">مرونة عالية وتفكير مرن في توليد حلول غير نمطية وتصميم تجارب مستخدم متميزة وتخيل تصاميم برمجية تفاعلية جديدة.</p>
              </div>

              <!-- 4. البعد العملي والتطبيقي -->
              <div class="dim-item">
                <div class="dim-head">
                  <div class="dim-title-wrap">
                    <span class="dim-icon-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
                    <span class="dim-name">البعد العملي والتطبيقي (Practical)</span>
                  </div>
                  <span class="dim-score score-sky">70%</span>
                </div>
                <div class="dim-bar-track">
                  <div class="dim-bar-fill fill-sky" style="width: 70%;"></div>
                </div>
                <p class="dim-desc">إمكانية تحويل المفاهيم النظرية إلى نماذج محاكاة ومشاريع عملية واقعية، واستعداد لاختبار أدوات الذكاء الاصطناعي.</p>
              </div>

              <!-- 5. البعد التواصلي والاجتماعي -->
              <div class="dim-item">
                <div class="dim-head">
                  <div class="dim-title-wrap">
                    <span class="dim-icon-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
                    <span class="dim-name">البعد التواصلي والاجتماعي (Communication)</span>
                  </div>
                  <span class="dim-score score-amber">60%</span>
                </div>
                <div class="dim-bar-track">
                  <div class="dim-bar-fill fill-amber" style="width: 60%;"></div>
                </div>
                <p class="dim-desc">مستوى مقبول في العرض والتقديم ومشاركة الأفكار ومناقشتها ضمن فرق العمل وتنسيق المهام مع الزملاء بفاعلية.</p>
              </div>

              <!-- 6. البعد القيادي واتخاذ القرار -->
              <div class="dim-item">
                <div class="dim-head">
                  <div class="dim-title-wrap">
                    <span class="dim-icon-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
                    <span class="dim-name">البعد القيادي واتخاذ القرار (Leadership)</span>
                  </div>
                  <span class="dim-score score-purple">55%</span>
                </div>
                <div class="dim-bar-track">
                  <div class="dim-bar-fill fill-purple" style="width: 55%;"></div>
                </div>
                <p class="dim-desc">إمكانات فردية واعدة قابلة للتطوير والممارسة في تنظيم الوقت وإدارة الأولويات وتوجيه الجهود نحو الأهداف الأكاديمية المرسومة.</p>
              </div>
            </div>
          </section>

          <!-- 2. تحليل المستشار الذكي NextStep AI Core -->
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
              <span class="ai-core-tag">توصية فائقة التوافق (94%)</span>
            </div>

            <p class="ai-core-text">
              يتطابق ملفك الأكاديمي تماماً مع المسارات التقنية والهندسية المتقدمة بنسبة توافق تصل إلى <strong>94%</strong>. مما يرجح تخصصات علوم الحاسوب (Computer Science) وهندسة البرمجيات (Software Engineering) كمسار أول لمستقبلك لتحقيق أعلى فرص التميز والقبول، وننصح بالتركيز على بناء مشاريع تقنية حقيقية لاكتساب خبرة مبكرة تعزز فرص المنح والتنافسية.
            </p>

            <div class="ai-core-actions">
              <a href="{{ route('universities.index') }}" class="prof-btn prof-btn-primary">
                <span>استعراض الجامعات المتطابقة (18 جامعة)</span>
                <span>←</span>
              </a>
              <a href="javascript:void(0)" class="ai-core-link" onclick="showToast('تم فتح محدد المعايير المرجحة')">تخصيص المعايير المرجحة</a>
            </div>
          </section>

          <!-- 3. الاهتمامات والمهارات المستهدفة -->
          <section class="prof-card">
            <div class="prof-card-head">
              <div class="prof-card-title-group">
                <h2 class="prof-card-title">الاهتمامات والمهارات المستهدفة</h2>
                <p class="prof-card-subtitle">الكلمات المفتاحية والمهارات التي يتم على أساسها توليد ترشيحات التخصص والمستشار التفاعلي.</p>
              </div>
              <a href="{{ route('student.settings') }}" class="prof-btn-sm-outline" style="text-decoration:none;">
                <span>+ تعديل الاهتمامات</span>
              </a>
            </div>

            <div class="skills-badges-wrap" id="skillsContainer">
              @forelse ($user->academicInterests as $interest)
                <div class="skill-pill">
                  <span>{{ $interest->name ?? $interest->title }}</span>
                </div>
              @empty
                <div class="skill-pill">
                  <span>الذكاء الاصطناعي (AI)</span>
                </div>
                <div class="skill-pill">
                  <span>تطوير الويب الشامل (Full Stack)</span>
                </div>
                <div class="skill-pill">
                  <span>الأمن السيبراني والشبكات</span>
                </div>
                <div class="skill-pill">
                  <span>تحليل البيانات الكبيرة</span>
                </div>
                <div class="skill-pill">
                  <span>التفكير الرياضي والخوارزميات</span>
                </div>
                <div class="skill-pill">
                  <span>حل المشكلات المعقدة (Problem Solving)</span>
                </div>
                <div class="skill-pill">
                  <span>تعلم الآلة (Machine Learning)</span>
                </div>
                <div class="skill-pill">
                  <span>إنترنت الأشياء (IoT)</span>
                </div>
              @endforelse
            </div>
          </section>

        </div>

        <!-- ================= العمود الأيسر (الخطة، التخصصات، والإعدادات السريعة) ================= -->
        <div class="prof-col-side">

          <!-- 1. خطتك الأكاديمية المصممة (بطاقة ملكية كحلية مميزة) -->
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

            <a href="{{ route('scholarships.index') }}" class="plan-link-secondary">استكشاف المنح وتسهيلات القبول</a>
          </section>

          <!-- 2. أعلى التخصصات مطابقة -->
          <section class="prof-card">
            <div class="prof-side-card-head">
              <h3 class="prof-side-title">أعلى التخصصات مطابقة</h3>
              <span class="prof-badge-outlined">حسب ملفك</span>
            </div>

            <div class="spec-matches-list">
              <!-- تخصص 1 -->
              <div class="spec-match-item">
                <div class="spec-match-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </div>
                <div class="spec-match-info">
                  <div class="spec-match-name">هندسة البرمجيات</div>
                  <span class="spec-match-univ">الجامعة الإسلامية / بيرزيت</span>
                </div>
                <span class="spec-match-pct pct-mint">95% توافق تام</span>
              </div>

              <!-- تخصص 2 -->
              <div class="spec-match-item">
                <div class="spec-match-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                </div>
                <div class="spec-match-info">
                  <div class="spec-match-name">علوم الحاسوب والذكاء الاصطناعي</div>
                  <span class="spec-match-univ">الجامعة الإسلامية / بيرزيت</span>
                </div>
                <span class="spec-match-pct pct-blue">92% توافق عالي</span>
              </div>

              <!-- تخصص 3 -->
              <div class="spec-match-item">
                <div class="spec-match-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <div class="spec-match-info">
                  <div class="spec-match-name">الأمن السيبراني والتحري الرقمي</div>
                  <span class="spec-match-univ">جامعة بوليتكنك فلسطين</span>
                </div>
                <span class="spec-match-pct pct-cyan">88% توافق قوي</span>
              </div>
            </div>

            <a href="{{ url('/student/recommendations') }}" class="spec-all-link">
              <span>استعراض كافة التخصصات والجامعات المتاحة (18)</span>
              <span>←</span>
            </a>
          </section>

          <!-- 3. إعدادات الحساب والأمان السريعة -->
          <section class="prof-card">
            <div class="prof-side-card-head">
              <h3 class="prof-side-title">إعدادات الحساب والأمان</h3>
            </div>

            <div class="settings-quick-list">
              <a href="{{ route('student.settings') }}" class="setting-quick-row">
                <div class="setting-row-content">
                  <div class="setting-icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                  </div>
                  <span>تعديل بيانات الحساب الأكاديمي</span>
                </div>
                <span class="row-arrow">›</span>
              </a>

              <a href="{{ url('/notifications') }}" class="setting-quick-row">
                <div class="setting-row-content">
                  <div class="setting-icon-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                  </div>
                  <span>تفضيلات الإشعارات والتنبيهات</span>
                </div>
                <span class="row-arrow">›</span>
              </a>

              <a href="{{ route('student.settings') }}#security" class="setting-quick-row">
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

      <!-- ----------------------------------------------------
           د. شريط اعتماد وتكامل البيانات الرسمي (Verification Bar)
           ---------------------------------------------------- -->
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
            <span>رقم هوية الطالب: <strong>{{ $profile?->national_id ?? '402818239' }}</strong></span>
          </div>
          <button class="prof-btn-sm-navy" onclick="showToast('سجل التدقيق محدث ومقفل رقمياً بتوقيع 256-bit')">
            <span>سجل التحديثات الأكاديمية</span>
          </button>
        </div>
      </section>

      <!-- ----------------------------------------------------
           هـ. الفوتر النظامي الموحد (Legal Footer)
           ---------------------------------------------------- -->
      <footer class="prof-legal-footer">
        <div class="legal-content">
          <div class="legal-right">
            <svg class="legal-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            <span>منصة استشارات جامعية معتمدة من هيئة تقييم التعليم والتدريب © 2026 NextStep AI • جميع الحقوق محفوظة</span>
          </div>
          <div class="legal-links">
            <a href="{{ url('/help') }}">مركز المساعدة</a>
            <span class="sep">•</span>
            <a href="{{ url('/privacy-policy') }}">سياسة الخصوصية</a>
            <span class="sep">•</span>
            <a href="{{ url('/terms') }}">شروط وأحكام الاستخدام</a>
          </div>
        </div>
      </footer>

    </main>

    <!-- ================= 3. القائمة الجانبية الموحدة لصفحات الطالب (SIDEBAR) ================= -->
    <!-- متطابقة تماماً 100% مع صفحة student-settings.html ومعايير الهوية البصرية -->
    <aside class="sidebar">
      <div class="group-label">القائمة الرئيسية</div>
      <nav>
        <a href="{{ route('student.dashboard') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
          لوحة الطالب
        </a>
        <a href="{{ url('/student/recommendations') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          التوصيات
        </a>
        <a href="{{ url('/quiz') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="0.6" fill="currentColor"/></svg>
          الاختيار الذكي
        </a>
        <a href="{{ url('/universities') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l4 8H8l4-8z"/><rect x="4" y="14" width="16" height="7" rx="1.5"/></svg>
          الجامعات
        </a>
        <a href="{{ url('/chatbot') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-8.8 8.4 8.5 8.5 0 0 1-4-1L3 20l1.1-4A8.4 8.4 0 1 1 21 11.5z"/></svg>
          المساعد الذكي
        </a>
        <a href="{{ url('/scholarships') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
          المنح
        </a>
        <a href="{{ url('/student/study-plan') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          الخطة الدراسية
        </a>
      </nav>

      <div class="group-label">أدواتي</div>
      <nav>
        <a href="{{ url('/student/favorites') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17.3l-6.2 3.6 1.6-7L2 9.2l7.1-.6L12 2l2.9 6.6 7.1.6-5.4 4.7 1.6 7z"/></svg>
          المفضلة
        </a>
      </nav>

      <div class="group-label">حسابي</div>
      <nav>
        <a href="{{ route('student.profile') }}" class="nav-item active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.87 3.13-6 7-6s7 2.13 7 6"/></svg>
          ملفي الشخصي
        </a>
        <a href="{{ route('student.settings') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          الإعدادات
        </a>
        <hr>
        <form method="POST" action="{{ route('logout') }}" id="logoutForm">
          @csrf
          <button type="submit" class="nav-item logout" style="background: none; border: none; width: 100%; text-align: right; cursor: pointer;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
            تسجيل الخروج
          </button>
        </form>
      </nav>
    </aside>

  </div> <!-- /.layout -->

  <!-- درج القائمة الجانبية للشاشات الصغيرة (Mobile Drawer) -->
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay">
    <div class="mobile-drawer-container">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">القائمة والخدمات</span>
        <button type="button" class="btn-close-drawer" id="btnCloseMobileDrawer" aria-label="إغلاق القائمة">✕</button>
      </div>
      <div class="mobile-drawer-body sidebar" id="mobileDrawerBody"></div>
    </div>
  </div>

  <!-- ================= 4. الأزرار العائمة (FLOATING WIDGETS) ================= -->
  <!-- متطابقة تماماً 100% مع صفحات الطالب student-settings و student-dashboard -->
  <div class="floating-widgets">
    <!-- أيقونة المرشد الذكي -->
    <a href="{{ url('/chatbot') }}" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
      <img src="{{ asset('assets/chatbot.jpeg') }}" alt="المرشد الذكي" class="ai-guide-avatar">
      <span class="tooltip">المرشد الذكي</span>
    </a>

    <!-- أيقونة واتساب -->
    <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب">
      <svg viewBox="0 0 24 24" fill="currentColor">
        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
      </svg>
      <span class="tooltip">تواصل عبر واتساب</span>
    </a>
  </div>

  <!-- ================= 6. تنبيه الإشعار العائم (Toast Notification) ================= -->
  <div class="prof-toast" id="profToast">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toastMessage">تم تنفيذ الإجراء بنجاح!</span>
  </div>

  <!-- ================= 7. جافاسكريبت التفاعلية (Interactions) ================= -->
  <script>
    // نظام إظهار التنبيهات المنبثقة السلسة (Toast)
    let toastTimeout;
    function showToast(msg) {
      const toast = document.getElementById('profToast');
      const text = document.getElementById('toastMessage');
      if (!toast || !text) return;
      text.textContent = msg;
      toast.classList.add('show');
      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        toast.classList.remove('show');
      }, 3500);
    }

    // زر مشاركة الملف الشخصي: نسخ الرابط وإشعار المستخدم
    const btnShareProfile = document.getElementById('btnShareProfile');
    if (btnShareProfile) {
      btnShareProfile.addEventListener('click', () => {
        const shareUrl = window.location.href;
        navigator.clipboard.writeText(shareUrl).then(() => {
          showToast('تم نسخ رابط ملفك الأكاديمي الموثق إلى الحافظة بنجاح!');
        }).catch(() => {
          showToast('تم إعداد رابط الملف الشخصي للمشاركة.');
        });
      });
    }

    // زر تحميل التقرير التفصيلي
    const btnDownloadReport = document.getElementById('btnDownloadReport');
    if (btnDownloadReport) {
      btnDownloadReport.addEventListener('click', () => {
        showToast('جاري توليد تقرير RIASEC والمصفوفة التحليلية بصيغة PDF...');
      });
    }

    // إدارة القائمة الجانبية للشاشات الصغيرة (Mobile Drawer)
    const btnOpenMobileDrawer = document.getElementById('btnOpenMobileDrawer');
    const btnCloseMobileDrawer = document.getElementById('btnCloseMobileDrawer');
    const mobileDrawerOverlay = document.getElementById('mobileDrawerOverlay');
    const mobileDrawerBody = document.getElementById('mobileDrawerBody');
    const desktopSidebar = document.querySelector('aside.sidebar');

    if (desktopSidebar && mobileDrawerBody) {
      mobileDrawerBody.innerHTML = desktopSidebar.innerHTML;
    }

    function openDrawer() {
      if (mobileDrawerOverlay) mobileDrawerOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
      if (mobileDrawerOverlay) mobileDrawerOverlay.classList.remove('active');
      document.body.style.overflow = '';
    }

    if (btnOpenMobileDrawer) btnOpenMobileDrawer.addEventListener('click', openDrawer);
    if (btnCloseMobileDrawer) btnCloseMobileDrawer.addEventListener('click', closeDrawer);
    if (mobileDrawerOverlay) {
      mobileDrawerOverlay.addEventListener('click', (e) => {
        if (e.target === mobileDrawerOverlay) closeDrawer();
      });
    }
  </script>

</body>
</html>
