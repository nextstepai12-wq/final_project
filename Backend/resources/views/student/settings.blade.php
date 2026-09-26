<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
  <title>إعدادات الحساب والخصوصية | NextStep AI</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/sidebar-student.css') }}">
  <link rel="stylesheet" href="{{ asset('css/student-settings.css') }}">
  <style>
    body {
      background-color: #F7FAFC !important;
      background-image: none !important;
      color: #1F2937 !important;
      min-height: 100vh;
    }
  </style>
</head>
<body>

  @include('partials.navbar')

  <div class="layout">
    <main class="main">

      <!-- Hero Card -->
=======
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>إعدادات الحساب والخصوصية | NextStep AI - خطوتك الذكية لمستقبلك الجامعي</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Unified Header CSS -->
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">

  <!-- Core & Page Specific CSS -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/student-settings.css') }}">
</head>
<body>

  <!-- ================= 1. الهيدر الموحد لصفحات الطالب ================= -->
  <script src="{{ asset('js/header-dashboard.js') }}"></script>

@php
  $profile = $user->profile;
  $avatarUrl = $profile?->avatar_path ? asset('storage/' . $profile->avatar_path) : asset('assets/student.png');
  $userInterestIds = old('academic_interests', $user->academicInterests->pluck('id')->all() ?? []);
  $scoreVal = old('high_school_score', $profile?->high_school_score ?? 91.5);
@endphp

  <!-- ================= 2. MAIN LAYOUT (الشبكة الموحدة مع السايدبار) ================= -->
  <div class="layout">

    <!-- ===== المحتوى الرئيسي لصفحة الإعدادات ===== -->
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

      <!-- رسائل التنبيه والنجاح من النظام -->
      @if (session('success'))
        <div class="toast-notification active" style="position: static; transform: none; opacity: 1; pointer-events: auto; margin-bottom: 8px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if (session('password_success'))
        <div class="toast-notification active" style="position: static; transform: none; opacity: 1; pointer-events: auto; margin-bottom: 8px;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <span>{{ session('password_success') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div style="background: #FEF2F2; border: 1.5px solid #FCA5A5; color: #DC2626; padding: 14px 18px; border-radius: 12px; margin-bottom: 8px; font-weight: 600; font-size: 13.5px;">
          <ul style="margin: 0; padding-right: 20px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- ----------------------------------------------------
           أ. بطاقة رأس الصفحة ومؤشر اكتمال الملف (Hero Header Card)
           ---------------------------------------------------- -->
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
      <section class="settings-hero-card">
        <div class="settings-hero-info">
          <div class="settings-badge-title-row">
            <h1 class="settings-title">إعدادات الحساب والخصوصية</h1>
            <span class="verified-badge">
<<<<<<< HEAD
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
              حساب الطالب
            </span>
          </div>
          <p class="settings-subtitle">قم بإدارة بياناتك الشخصية والأكاديمية، وإعدادات أمان حسابك الجامعي بسهولة.</p>
        </div>

        <div class="completion-box">
          <span class="completion-label">مستوى اكتمال الملف</span>
          <span class="completion-value">
            {{ $user->profile && $user->profile->high_school_score ? '100%' : '75%' }}
          </span>
        </div>
      </section>

      @if(session('success'))
        <div style="background: #EAFBF5; color: #0b8058; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #48E6B0;">
          {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div style="background: #FEE2E2; color: #B91C1C; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #FCA5A5;">
          <ul style="margin: 0; padding-right: 20px;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('student.settings.update') }}" method="POST" enctype="multipart/form-data" id="mainSettingsForm">
        @csrf
        @method('PUT')

        <!-- بطاقة المعلومات الشخصية والأساسية -->
=======
              <span class="badge-dot"></span>
              حساب موثق رسمياً
            </span>
          </div>
          <p class="settings-subtitle">قم بإدارة بياناتك الشخصية لتفضيلات <span class="highlight-cyan">الإرشاد الذكي</span>، وإعدادات أمان حسابك الجامعي بسهولة.</p>
        </div>

        <!-- مؤشر اكتمال الملف المتوافق مع شارات الإنجاز في الهوية -->
        <div class="completion-box">
          <div class="completion-ring-wrap">
            <svg class="completion-ring-svg" viewBox="0 0 36 36">
              <path class="completion-ring-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
              <path class="completion-ring-bar" stroke-dasharray="90, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
            </svg>
            <span class="completion-value-center">90%</span>
          </div>
          <div class="completion-meta">
            <span class="completion-label">اكتمال الملف</span>
            <span class="completion-desc">جاهز للترشيح والقبول</span>
          </div>
        </div>
      </section>

      <!-- نموذج حفظ وتحديث الإعدادات الرئيسي -->
      <form action="{{ route('student.settings.update') }}" method="POST" enctype="multipart/form-data" id="studentSettingsForm">
        @csrf
        @method('PUT')

        <!-- ----------------------------------------------------
             ب. بطاقة المعلومات الشخصية والأساسية (Personal Info)
             ---------------------------------------------------- -->
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
        <section class="settings-card">
          <div class="card-title-group">
            <div class="card-title-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 20c0-4 3.5-6 8-6s8 2 8 6"/>
              </svg>
            </div>
            <h2>المعلومات الشخصية والأساسية</h2>
          </div>

<<<<<<< HEAD
          <div class="avatar-profile-wrap">
            <div class="avatar-box" id="avatarBox">
              @if($user->profile && $user->profile->avatar_path)
                <img id="avatarImage" src="{{ asset('storage/' . $user->profile->avatar_path) }}" alt="صورة المستخدم" class="avatar-img" style="display: block;">
                <span class="avatar-initials" id="avatarInitials" style="display: none;">{{ mb_substr($user->name, 0, 1) }}</span>
              @else
                <img id="avatarImage" src="" alt="صورة المستخدم" class="avatar-img" style="display: none;">
                <span class="avatar-initials" id="avatarInitials">{{ mb_substr($user->name, 0, 1) }}</span>
              @endif
              
=======
          <!-- الصورة الرمزية المعتمدة -->
          <div class="avatar-profile-wrap">
            <div class="avatar-box" id="avatarBox">
              <span class="avatar-initials" id="avatarInitials">{{ mb_substr($user->name, 0, 2) }}</span>
              <img id="avatarImage" src="{{ $avatarUrl }}" alt="صورة {{ $user->name }}" class="avatar-img" onerror="this.style.display='none'; document.getElementById('avatarInitials').style.display='block';">
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
              <button type="button" class="avatar-cam-btn" id="camBtn" title="تغيير الصورة">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
              </button>
              <input type="file" name="avatar" id="photoInput" accept="image/png, image/jpeg, image/webp" style="display: none;">
            </div>
<<<<<<< HEAD
            
            <div class="avatar-details">
              <h4 class="avatar-heading">الصورة الرمزية المعتمدة</h4>
              <p class="avatar-desc">أفضل الامتدادات للمصادقة في نظامك الأكاديمي: JPG, PNG, WEBP. بحد أقصى 2MB.</p>
              <div class="avatar-actions">
                <button type="button" class="btn-link-primary" id="changePhotoLink">وضع صورة حديثة</button>
=======

            <div class="avatar-details">
              <h4 class="avatar-heading">الصورة الرمزية المعتمدة</h4>
              <p class="avatar-desc">أفضل الامتدادات للمصادقة في نظامك الأكاديمي: JPG, PNG, WEBP. بحد أقصى 5MB. يفضل استخدام وجهك بوضوح لتوثيق الشهادات.</p>
              <div class="avatar-actions">
                <button type="button" class="btn-link-primary" id="changePhotoLink">وضع صورة حديثة</button>
                <button type="button" class="btn-link-muted" id="removePhotoLink">إزالة الصورة</button>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
              </div>
            </div>
          </div>

<<<<<<< HEAD
          <div class="form-grid">
            <div class="form-group">
              <label for="fullName">الاسم الكامل</label>
              <input type="text" name="name" id="fullName" class="input-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
              <label for="userEmail">
                <span>البريد الإلكتروني الأساسي</span>
              </label>
              <input type="email" name="email" id="userEmail" class="input-control input-readonly" value="{{ old('email', $user->email) }}" readonly style="background: #f3f4f6;">
            </div>

            <div class="form-group">
              <label for="userPhone">رقم الهاتف</label>
              <input type="text" name="phone" id="userPhone" class="input-control ltr-input" value="{{ old('phone', $user->profile->phone ?? '') }}">
            </div>

            <div class="form-group">
              <label for="birthDate">تاريخ الميلاد</label>
              <input type="date" name="birth_date" id="birthDate" class="input-control" value="{{ old('birth_date', $user->profile->birth_date ?? '') }}">
            </div>

            <div class="form-group">
              <label for="location">المدينة</label>
              <input type="text" name="city" id="location" class="input-control" value="{{ old('city', $user->profile->city ?? '') }}">
            </div>
            
            <div class="form-group">
              <label for="gender">الجنس</label>
              <select name="gender" id="gender" class="input-control">
                <option value="">غير محدد</option>
                <option value="male" {{ old('gender', $user->profile->gender ?? '') == 'male' ? 'selected' : '' }}>ذكر</option>
                <option value="female" {{ old('gender', $user->profile->gender ?? '') == 'female' ? 'selected' : '' }}>أنثى</option>
              </select>
=======
          <!-- شبكة حقول الإدخال المصممة بموجب الهوية البصرية -->
          <div class="form-grid">
            <!-- حقل الاسم الكامل -->
            <div class="form-group">
              <label for="fullName">الاسم الكامل (رباعي)</label>
              <div class="input-with-icon">
                <input type="text" name="name" id="fullName" class="input-control" value="{{ old('name', $user->name) }}" required>
                <span class="input-affix">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                  </svg>
                </span>
              </div>
            </div>

            <!-- حقل البريد الإلكتروني -->
            <div class="form-group">
              <label for="userEmail">
                <span>البريد الإلكتروني الأساسي</span>
                <span class="field-badge-lock">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                  </svg>
                  معتمد في النظام
                </span>
              </label>
              <div class="input-with-icon">
                <input type="email" name="email" id="userEmail" class="input-control" value="{{ old('email', $user->email) }}" required>
                <span class="input-affix">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                  </svg>
                </span>
              </div>
            </div>

            <!-- حقل رقم الهاتف -->
            <div class="form-group">
              <label for="userPhone">رقم الهاتف (للتنبيهات وتأكيد القبول)</label>
              <div class="input-with-icon">
                <input type="text" name="phone" id="userPhone" class="input-control ltr-input" value="{{ old('phone', $profile?->phone ?? '+970 599 123 456') }}">
                <span class="input-affix">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                  </svg>
                </span>
              </div>
            </div>

            <!-- حقل الجنس -->
            <div class="form-group">
              <label for="userGender">الجنس</label>
              <div class="select-wrap">
                <select name="gender" id="userGender" class="input-control">
                  <option value="male" {{ old('gender', $profile?->gender) === 'male' ? 'selected' : '' }}>ذكر</option>
                  <option value="female" {{ old('gender', $profile?->gender) === 'female' ? 'selected' : '' }}>أنثى</option>
                </select>
                <span class="select-chevron">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </span>
              </div>
            </div>

            <!-- حقل تاريخ الميلاد -->
            <div class="form-group">
              <label for="birthDate">تاريخ الميلاد</label>
              <div class="input-with-icon">
                <input type="date" name="birth_date" id="birthDate" class="input-control" value="{{ old('birth_date', $profile?->birth_date ? \Carbon\Carbon::parse($profile->birth_date)->format('Y-m-d') : '2006-12-04') }}">
                <span class="input-affix">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                  </svg>
                </span>
              </div>
            </div>

            <!-- حقل الدولة والمدينة -->
            <div class="form-group">
              <label for="location">الدولة / المدينة</label>
              <div class="input-with-icon">
                <input type="text" name="city" id="location" class="input-control" value="{{ old('city', $profile?->city ?? 'فلسطين - رام الله') }}">
                <span class="input-affix">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg>
                </span>
              </div>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
            </div>
          </div>
        </section>

<<<<<<< HEAD
        <!-- بطاقة المعلومات الأكاديمية -->
=======
        <!-- ----------------------------------------------------
             ج. بطاقة المسار الأكاديمي والبيانات الجامعية (Academic Track)
             ---------------------------------------------------- -->
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
        <section class="settings-card">
          <div class="card-title-group">
            <div class="card-title-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
              </svg>
            </div>
<<<<<<< HEAD
            <h2>المعلومات الأكاديمية</h2>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label>معدل الثانوية العامة (%)</label>
              <input type="number" step="0.1" name="high_school_score" class="input-control" value="{{ old('high_school_score', $user->profile->high_school_score ?? '') }}">
            </div>

            <div class="form-group">
              <label>فرع الثانوية</label>
              <select name="high_school_branch_id" class="input-control">
                <option value="">اختر الفرع</option>
                @foreach ($branches as $branch)
                  <option value="{{ $branch->id }}" {{ old('high_school_branch_id', $user->profile->high_school_branch_id ?? '') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
              </select>
            </div>
            
            <div class="form-group">
              <label>سنة التخرج</label>
              <input type="number" name="graduation_year" class="input-control" value="{{ old('graduation_year', $user->profile->graduation_year ?? '') }}">
            </div>

            <div class="form-group">
              <label>الجامعة الحالية (إن وجد)</label>
              <select name="current_university_id" id="currentUniversitySelect" class="input-control">
                <option value="">غير ملتحق بجامعة</option>
                @foreach ($universities as $univ)
                  <option value="{{ $univ->id }}" {{ old('current_university_id', $user->profile->current_university_id ?? '') == $univ->id ? 'selected' : '' }}>{{ $univ->name }}</option>
                @endforeach
              </select>
            </div>
            
            <div class="form-group">
              <label>التخصص الحالي (إن وجد)</label>
              <select name="current_major_id" id="currentMajorSelect" class="input-control">
                <option value="">غير محدد</option>
                @foreach ($majors as $major)
                  <option value="{{ $major->id }}" data-university-id="{{ $major->faculty->university_id ?? '' }}" {{ old('current_major_id', $user->profile->current_major_id ?? '') == $major->id ? 'selected' : '' }}>{{ $major->title }}</option>
                @endforeach
              </select>
=======
            <h2>المسار الأكاديمي والبيانات الجامعية</h2>
          </div>

          <!-- شبكة حقول المسار الأكاديمي -->
          <div class="form-grid">
            <!-- 1. فرع الثانوية العامة (التوجيهي) -->
            <div class="form-group">
              <label for="highSchoolBranch">
                <span>فرع الثانوية العامة (التوجيهي)</span>
                <span class="badge-verified-field">معتمد للقبول</span>
              </label>
              <div class="select-wrap">
                <select name="high_school_branch_id" id="highSchoolBranch" class="input-control">
                  @if (isset($branches) && $branches->count())
                    @foreach ($branches as $branch)
                      <option value="{{ $branch->id }}" {{ old('high_school_branch_id', $profile?->high_school_branch_id) == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                      </option>
                    @endforeach
                  @else
                    <option value="1" selected>الفرع العلمي (تخصصات الهندسة، الحاسوب، والطب)</option>
                    <option value="2">الفرع الأدبي (العلوم الإنسانية، اللغات، والإعلام)</option>
                    <option value="3">فرع الريادة والأعمال (التجارة، المحاسبة، والتسويق)</option>
                    <option value="4">الفرع الصناعي (الهندسة التطبيقية والتقنية)</option>
                    <option value="5">الفرع التكنولوجي (البرمجة والاتصالات والشبكات)</option>
                  @endif
                </select>
                <span class="select-chevron">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </span>
              </div>
            </div>

            <!-- 2. معدل التوجيهي -->
            <div class="form-group">
              <label for="highSchoolScore">
                <span>معدل الثانوية العامة / التوجيهي</span>
                <span class="badge-gpa-tier" id="gpaTierBadge">مرتبة امتياز 🌟</span>
              </label>
              <div class="input-with-icon">
                <input type="number" name="high_school_score" id="highSchoolScore" class="input-control ltr-input" value="{{ $scoreVal }}" min="50" max="100" step="0.1" placeholder="مثال: 91.5">
                <span class="input-affix text-affix">%</span>
              </div>
            </div>

            <!-- 3. سنة التخرج -->
            <div class="form-group">
              <label for="graduationYear">سنة التخرج المقدرة</label>
              <div class="select-wrap">
                <select name="graduation_year" id="graduationYear" class="input-control">
                  @php $selectedYear = old('graduation_year', $profile?->graduation_year ?? 2026); @endphp
                  <option value="2027" {{ $selectedYear == 2027 ? 'selected' : '' }}>2027 (طالب أول ثانوي)</option>
                  <option value="2026" {{ $selectedYear == 2026 ? 'selected' : '' }}>صيف 2026 (توجيهي الدفعة الحالية)</option>
                  <option value="2025" {{ $selectedYear == 2025 ? 'selected' : '' }}>2025 (دفعة سابقة)</option>
                  <option value="2024" {{ $selectedYear == 2024 ? 'selected' : '' }}>2024 فما قبل</option>
                </select>
                <span class="select-chevron">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </span>
              </div>
            </div>

            <!-- 4. المدرسة الثانوية -->
            <div class="form-group">
              <label for="schoolName">المدرسة الثانوية</label>
              <div class="input-with-icon">
                <input type="text" id="schoolName" class="input-control" value="مدرسة ابن رشد الثانوية للبنين">
                <span class="input-affix">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                  </svg>
                </span>
              </div>
            </div>

            <!-- 5. الجامعة المفضلة / الحالية -->
            <div class="form-group">
              <label for="targetUniversity">الجامعة المرغوبة أو المقيد بها</label>
              <div class="select-wrap">
                <select name="current_university_id" id="targetUniversity" class="input-control">
                  @if (isset($universities) && $universities->count())
                    @foreach ($universities as $uni)
                      <option value="{{ $uni->id }}" {{ old('current_university_id', $profile?->current_university_id) == $uni->id ? 'selected' : '' }}>
                        {{ $uni->name }}
                      </option>
                    @endforeach
                  @else
                    <option value="1" selected>جامعة بيرزيت (Birzeit University)</option>
                    <option value="2">جامعة النجاح الوطنية - نابلس</option>
                    <option value="3">جامعة القدس - أبو ديس</option>
                    <option value="4">جامعة بوليتكنك فلسطين - الخليل</option>
                    <option value="5">الجامعة العربية الأمريكية (AAUP)</option>
                  @endif
                </select>
                <span class="select-chevron">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </span>
              </div>
            </div>

            <!-- 5. التخصص المستهدف -->
            <div class="form-group">
              <label for="targetMajor">التخصص الأكاديمي المرشح</label>
              <div class="select-wrap">
                <select name="current_major_id" id="targetMajor" class="input-control">
                  @if (isset($majors) && $majors->count())
                    @foreach ($majors as $maj)
                      <option value="{{ $maj->id }}" {{ old('current_major_id', $profile?->current_major_id) == $maj->id ? 'selected' : '' }}>
                        {{ $maj->title }}
                      </option>
                    @endforeach
                  @else
                    <option value="1" selected>هندسة البرمجيات والذكاء الاصطناعي</option>
                    <option value="2">علوم الحاسوب وتطوير الأنظمة (CS)</option>
                    <option value="3">الأمن السيبراني والشبكات المتقدمة</option>
                    <option value="4">علم البيانات والذكاء الاصطناعي التطبيقي</option>
                    <option value="5">الهندسة المعمارية والتصميم المستدام</option>
                  @endif
                </select>
                <span class="select-chevron">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </span>
              </div>
            </div>

            <!-- 6. المستوى الأكاديمي -->
            <div class="form-group">
              <label for="academicLevel">المستوى الأكاديمي الحالي</label>
              <div class="select-wrap">
                <select name="academic_level" id="academicLevel" class="input-control">
                  @php $currentLevel = old('academic_level', $profile?->academic_level ?? 'highschool_senior'); @endphp
                  <option value="highschool_senior" {{ $currentLevel === 'highschool_senior' ? 'selected' : '' }}>طالب ثانوية عامة / توجيهي (مرحلة التنسيق)</option>
                  <option value="freshman" {{ $currentLevel === 'freshman' ? 'selected' : '' }}>سنة أولى جامعية (سنافر)</option>
                  <option value="sophomore" {{ $currentLevel === 'sophomore' ? 'selected' : '' }}>سنة ثانية جامعية</option>
                  <option value="junior" {{ $currentLevel === 'junior' ? 'selected' : '' }}>سنة ثالثة جامعية</option>
                  <option value="senior" {{ $currentLevel === 'senior' ? 'selected' : '' }}>سنة رابعة / سنة التخرج</option>
                  <option value="graduate" {{ $currentLevel === 'graduate' ? 'selected' : '' }}>خريج جامعي يبحث عن دراسات عليا / منح</option>
                </select>
                <span class="select-chevron">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </span>
              </div>
            </div>

            <!-- 7. المعدل الجامعي GPA -->
            <div class="form-group">
              <label for="collegeGpa">
                <span>المعدل الجامعي GPA (للطلبة الجامعيين)</span>
                <span class="badge-optional-field">اختياري للجامعيين</span>
              </label>
              <div class="input-with-icon">
                <input type="number" name="gpa" id="collegeGpa" class="input-control ltr-input" value="{{ old('gpa', $profile?->gpa) }}" min="0" max="100" step="0.01" placeholder="مثال: 88 أو 3.85">
                <span class="input-affix">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
                </span>
              </div>
            </div>
          </div>

          <!-- سحابة الميول والاهتمامات التخصصية -->
          <div class="academic-interests-wrap">
            <div class="interests-head">
              <div class="interests-head-info">
                <h4>الميول والاهتمامات التخصصية (Smart Matching Tags)</h4>
                <p>تستخدمها خوارزمية NextStep AI لمطابقة التوصيات وفرص المنح بدقة عالية.</p>
              </div>
              <span class="interests-badge-count" id="interestsCount">{{ count($userInterestIds) ?: 5 }} اهتمامات مفعلة</span>
            </div>

            <div class="tags-cloud" id="tagsCloud">
              @if (isset($interests) && $interests->count())
                @foreach ($interests as $interest)
                  @php $isActive = in_array($interest->id, $userInterestIds); @endphp
                  <label class="tag-chip {{ $isActive ? 'active' : '' }}" style="cursor: pointer;">
                    <input type="checkbox" name="academic_interests[]" value="{{ $interest->id }}" {{ $isActive ? 'checked' : '' }} style="display: none;">
                    <span>{{ $interest->name }}</span>
                    <span class="tag-check">{{ $isActive ? '✓' : '+' }}</span>
                  </label>
                @endforeach
              @else
                <button type="button" class="tag-chip active" data-tag="ai">
                  <span>الذكاء الاصطناعي وتعلّم الآلة</span>
                  <span class="tag-check">✓</span>
                </button>
                <button type="button" class="tag-chip active" data-tag="software">
                  <span>هندسة البرمجيات وتطبيقات الويب</span>
                  <span class="tag-check">✓</span>
                </button>
                <button type="button" class="tag-chip active" data-tag="cyber">
                  <span>الأمن السيبراني والتحقيق الرقمي</span>
                  <span class="tag-check">✓</span>
                </button>
                <button type="button" class="tag-chip active" data-tag="cloud">
                  <span>الحوسبة السحابية وهندسة البيانات</span>
                  <span class="tag-check">✓</span>
                </button>
                <button type="button" class="tag-chip active" data-tag="robotics">
                  <span>الروبوتات والأنظمة الذكية</span>
                  <span class="tag-check">✓</span>
                </button>
                <button type="button" class="tag-chip" data-tag="uiux">
                  <span>تصميم تجربة المستخدم UI/UX</span>
                  <span class="tag-check">+</span>
                </button>
                <button type="button" class="tag-chip" data-tag="fintech">
                  <span>الريادة الرقمية وإدارة الأعمال</span>
                  <span class="tag-check">+</span>
                </button>
              @endif
            </div>
          </div>

          <!-- النبذة الشخصية (Bio) -->
          <div class="student-bio-wrap">
            <div class="bio-header-row">
              <label for="studentBioInput">النبذة الشخصية والأهداف الأكاديمية (Bio)</label>
              <span class="bio-char-counter" id="bioCharCounter">138 / 250 حرف</span>
            </div>
            <textarea id="studentBioInput" class="textarea-control" rows="3" maxlength="250" placeholder="اكتب نبذة مختصرة عن شغفك الدراسي، أهدافك المستقبلية...">طالب شغوف بعلوم البرمجة والذكاء الاصطناعي، أطمح لدراسة هندسة البرمجيات والمساهمة في بناء حلول تقنية تخدم المجتمع وسوق العمل العربي.</textarea>
            <span class="bio-hint">تظهر هذه النبذة في ملفك التعريفي الأكاديمي وتساعد مستشاري الجامعات على التعرف على طموحك.</span>
          </div>
        </section>

        <!-- ----------------------------------------------------
             د. بطاقة أمان الحساب وكلمة المرور (Security & Password)
             ---------------------------------------------------- -->
        <section class="settings-card">
          <div class="card-title-group">
            <div class="card-title-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              </svg>
            </div>
            <h2>أمان الحساب وكلمة المرور</h2>
          </div>

          <div class="security-grid">
            <!-- الصندوق الأيمن: كلمة المرور الحالية -->
            <div class="security-subcard">
              <div>
                <div class="password-box-head">
                  <h4 class="password-box-title">كلمة المرور الحالية</h4>
                  <span class="badge-updated">تم التحديث قبل 3 أشهر</span>
                </div>
                <p class="security-box-desc">يُنصح بتحديث كلمة المرور دورياً لحماية بيانات التنسيق والقبول الجامعي.</p>
                <div class="password-dots-display">••••••••••••••</div>
              </div>
              <button type="button" class="btn-navy" id="openPasswordModal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 2l-2 2m-1.5 1.5L12 11l-3-3 1.5-1.5 2-2M7 16l-4 4M3 20l1-1M5 22l1-1M15.5 8.5l-1.5-1.5"/>
                </svg>
                تغيير كلمة المرور الآن
              </button>
            </div>

            <!-- الصندوق الأيسر: مؤشر أمان الحساب والتحقق بخطوتين -->
            <div class="security-subcard">
              <div>
                <div class="score-header-row">
                  <span class="score-title">مؤشر أمان الحساب</span>
                  <span class="score-value-tag">90% - عالي جداً</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill" style="width: 90%;"></div>
                </div>
              </div>

              <div class="two-factor-row">
                <div class="two-factor-info">
                  <h5>التحقق بخطوتين (2FA)</h5>
                  <p>إرسال رمز إلى هاتفك برسالة نصية عند الدخول من جهاز جديد</p>
                </div>
                <label class="switch">
                  <input type="checkbox" checked id="twoFactorToggle">
                  <span class="slider"></span>
                </label>
              </div>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
            </div>
          </div>
        </section>

<<<<<<< HEAD
        <!-- شريط الإجراءات السفلي -->
        <div class="settings-actions-bar" style="margin-bottom: 25px;">
=======
        <!-- ----------------------------------------------------
             هـ. بطاقة تفضيلات الإشعارات والإرشاد الذكي
             ---------------------------------------------------- -->
        <section class="settings-card">
          <div class="card-title-group">
            <div class="card-title-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
              </svg>
            </div>
            <h2>تفضيلات الإشعارات والإرشاد الذكي</h2>
          </div>

          <div class="preferences-list">
            <!-- تفضيل 1: تنبيهات المنح -->
            <div class="preference-item">
              <div class="preference-info-group">
                <div class="pref-icon-box icon-blue">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                  </svg>
                </div>
                <div class="preference-text">
                  <h4>تنبيهات المنح الدراسية الجديدة</h4>
                  <p>استلام إشعار فوري عند توفر منحة تتوافق مع معدلك وتخصصك المحتمل.</p>
                </div>
              </div>
              <label class="switch">
                <input type="checkbox" checked id="prefScholarship">
                <span class="slider"></span>
              </label>
            </div>

            <!-- تفضيل 2: تحديثات المرشد الذكي -->
            <div class="preference-item">
              <div class="preference-info-group">
                <div class="pref-icon-box icon-mint">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                  </svg>
                </div>
                <div class="preference-text">
                  <h4>تحديثات المرشد الذكي اليومية</h4>
                  <p>نصائح مخصصة لاختيار المسارات والتوجيه، بناءً على جدولك الأكاديمي.</p>
                </div>
              </div>
              <label class="switch">
                <input type="checkbox" checked id="prefAiDaily">
                <span class="slider"></span>
              </label>
            </div>

            <!-- تفضيل 3: النشرة البريدية للأيام المفتوحة -->
            <div class="preference-item">
              <div class="preference-info-group">
                <div class="pref-icon-box icon-amber">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                  </svg>
                </div>
                <div class="preference-text">
                  <h4>النشرة البريدية للأيام المفتوحة بالجامعات</h4>
                  <p>ملخص أسبوعي بالفعاليات الجامعية وجلسات الإرشاد والقبول المباشرة.</p>
                </div>
              </div>
              <label class="switch">
                <input type="checkbox" id="prefNewsletter">
                <span class="slider"></span>
              </label>
            </div>
          </div>
        </section>

        <!-- ----------------------------------------------------
             و. شريط الإجراءات السفلي (Action Buttons)
             ---------------------------------------------------- -->
        <div class="settings-actions-bar">
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
          <button type="submit" class="btn-primary-save" id="saveChangesBtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
<<<<<<< HEAD
            حفظ التعديلات الأكاديمية والشخصية
          </button>
        </div>
      </form>

      <!-- بطاقة أمان الحساب وكلمة المرور -->
      <section class="settings-card">
        <div class="card-title-group">
          <div class="card-title-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>
          </div>
          <h2>أمان الحساب وكلمة المرور</h2>
        </div>

        @if(session('password_success'))
          <div style="background: #EAFBF5; color: #0b8058; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #48E6B0;">
            {{ session('password_success') }}
          </div>
        @endif

        <div class="security-grid">
          <div class="security-subcard">
            <div>
              <div class="password-box-head">
                <h4 class="password-box-title">كلمة المرور</h4>
              </div>
              <p class="security-box-desc">يُنصح بتحديث كلمة المرور دورياً لحماية بياناتك.</p>
              <div class="password-dots-display">••••••••••••••</div>
            </div>
            <button type="button" class="btn-navy" id="openPasswordModal">
              تغيير كلمة المرور الآن
            </button>
          </div>

          <div class="security-subcard">
            <div>
              <div class="score-header-row">
                <span class="score-title">مؤشر أمان الحساب</span>
                <span class="score-value-tag">محمي</span>
              </div>
              <div class="progress-track">
                <div class="progress-fill" style="width: 100%;"></div>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>

    @include('partials.student-sidebar')

  </div> <!-- /.layout -->

  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>

  <!-- نافذة تغيير كلمة المرور (MODAL) -->
=======
            حفظ التعديلات
          </button>
          <a href="{{ route('student.settings') }}" class="btn-secondary-cancel" id="cancelChangesBtn" style="text-align: center; text-decoration: none;">
            إلغاء التغييرات
          </a>
        </div>

      </form>

    </main>

    <!-- ================= 3. القائمة الجانبية الموحدة لصفحات الطالب (SIDEBAR) ================= -->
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
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
          المنح
        </a>
        <a href="{{ url('/student/study-plan') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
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
        <a href="{{ route('student.profile') }}" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.87 3.13-6 7-6s7 2.13 7 6"/></svg>
          ملفي الشخصي
        </a>
        <a href="{{ route('student.settings') }}" class="nav-item active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87M4.6 9a1.7 1.7 0 0 0-.34-1.87"/><path d="M12 3v.09M12 20.9V21M3 12h.09M20.9 12H21"/></svg>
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

  <!-- ================= 4. تذييل الصفحة (FOOTER) ================= -->
  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-links">
        <a href="{{ url('/help') }}">مركز المساعدة</a>
        <a href="{{ url('/privacy-policy') }}">سياسة الخصوصية</a>
        <a href="{{ url('/terms') }}">شروط الاستخدام</a>
      </div>
      <div class="footer-copy">
        <span>NextStep AI - جميع الحقوق محفوظة © 2026</span>
      </div>
    </div>
  </footer>

  <!-- ================= 5. نافذة تغيير كلمة المرور (MODAL) ================= -->
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
  <div class="modal-overlay" id="passwordModal">
    <div class="modal-card">
      <div class="modal-header">
        <div class="modal-title-group">
          <svg viewBox="0 0 24 24" fill="none" stroke="#173873" stroke-width="2" width="22" height="22">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
          <h3>تغيير كلمة المرور</h3>
        </div>
        <button type="button" class="modal-close-btn" id="closePasswordModal">✕</button>
      </div>

<<<<<<< HEAD
      <form action="{{ route('student.settings.password') }}" method="POST" class="modal-form">
        @csrf
        @method('PUT')
        
        <div class="form-group">
          <label>كلمة المرور الحالية</label>
          <input type="password" name="current_password" class="input-control" placeholder="••••••••••••" required>
        </div>

        <div class="form-group">
          <label>كلمة المرور الجديدة</label>
          <input type="password" name="password" class="input-control" placeholder="أدخل كلمة مرور قوية" required>
        </div>

        <div class="form-group">
          <label>تأكيد كلمة المرور الجديدة</label>
          <input type="password" name="password_confirmation" class="input-control" placeholder="أعد إدخال كلمة المرور" required>
        </div>

        <button type="submit" class="modal-submit-btn">تحديث كلمة المرور</button>
=======
      <!-- نموذج إدخال كلمة المرور -->
      <form action="{{ route('student.settings.password') }}" method="POST" id="passwordChangeForm" class="modal-form">
        @csrf
        @method('PUT')

        <div class="form-group">
          <label for="currentPassword">كلمة المرور الحالية</label>
          <input type="password" name="current_password" id="currentPassword" class="input-control" placeholder="••••••••••••" required>
        </div>

        <div class="form-group">
          <label for="newPassword">كلمة المرور الجديدة</label>
          <input type="password" name="password" id="newPassword" class="input-control" placeholder="أدخل كلمة مرور قوية" required>
        </div>

        <div class="form-group">
          <label for="confirmPassword">تأكيد كلمة المرور الجديدة</label>
          <input type="password" name="password_confirmation" id="confirmPassword" class="input-control" placeholder="أعد إدخال كلمة المرور" required>
        </div>

        <button type="submit" class="modal-submit-btn" id="submitPasswordBtn">تحديث كلمة المرور</button>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
      </form>
    </div>
  </div>

<<<<<<< HEAD
  <script src="{{ asset('js/header-dashboard.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Photo Upload Logic
      const photoInput = document.getElementById('photoInput');
      const camBtn = document.getElementById('camBtn');
      const changePhotoLink = document.getElementById('changePhotoLink');
      const avatarImage = document.getElementById('avatarImage');
      const avatarInitials = document.getElementById('avatarInitials');

      function triggerPhotoUpload() { photoInput.click(); }
      if (camBtn) camBtn.addEventListener('click', triggerPhotoUpload);
      if (changePhotoLink) changePhotoLink.addEventListener('click', triggerPhotoUpload);

      if (photoInput) {
        photoInput.addEventListener('change', function (e) {
          const file = e.target.files[0];
          if (file) {
            if (file.size > 2 * 1024 * 1024) {
              alert('حجم الصورة كبير جداً، يرجى اختيار ملف بحجم أقل من 2 ميجابايت.');
              photoInput.value = '';
=======
  <!-- ================= 6. الأزرار العائمة (FLOATING WIDGETS) ================= -->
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

  <!-- ================= 7. INTERACTIVE JAVASCRIPT ================= -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. Photo Upload & Preview
      const photoInput = document.getElementById('photoInput');
      const camBtn = document.getElementById('camBtn');
      const changePhotoLink = document.getElementById('changePhotoLink');
      const removePhotoLink = document.getElementById('removePhotoLink');
      const avatarImage = document.getElementById('avatarImage');
      const avatarInitials = document.getElementById('avatarInitials');

      function triggerPhotoUpload() {
        if (photoInput) photoInput.click();
      }

      if (camBtn) camBtn.addEventListener('click', triggerPhotoUpload);
      if (changePhotoLink) changePhotoLink.addEventListener('click', triggerPhotoUpload);

      if (photoInput) {
        photoInput.addEventListener('change', function (e) {
          const file = e.target.files && e.target.files[0];
          if (file) {
            if (file.size > 5 * 1024 * 1024) {
              alert('حجم الصورة كبير جداً، يرجى اختيار ملف بحجم أقل من 5 ميجابايت.');
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
              return;
            }
            const reader = new FileReader();
            reader.onload = function (event) {
<<<<<<< HEAD
              avatarImage.src = event.target.result;
              avatarImage.style.display = 'block';
              avatarInitials.style.display = 'none';
=======
              if (avatarImage) {
                avatarImage.src = event.target.result;
                avatarImage.style.display = 'block';
              }
              if (avatarInitials) avatarInitials.style.display = 'none';
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
            };
            reader.readAsDataURL(file);
          }
        });
      }

<<<<<<< HEAD
      // Password Modal Logic
=======
      if (removePhotoLink) {
        removePhotoLink.addEventListener('click', function () {
          if (avatarImage) {
            avatarImage.src = '';
            avatarImage.style.display = 'none';
          }
          if (avatarInitials) avatarInitials.style.display = 'block';
          if (photoInput) photoInput.value = '';
        });
      }

      // 2. Password Modal Logic
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
      const passwordModal = document.getElementById('passwordModal');
      const openPasswordModal = document.getElementById('openPasswordModal');
      const closePasswordModal = document.getElementById('closePasswordModal');

<<<<<<< HEAD
      if (openPasswordModal) openPasswordModal.addEventListener('click', () => passwordModal.classList.add('active'));
      if (closePasswordModal) closePasswordModal.addEventListener('click', () => passwordModal.classList.remove('active'));
      window.addEventListener('click', (e) => { if (e.target === passwordModal) passwordModal.classList.remove('active'); });

      // Majors filter by university
      const univSelect = document.getElementById('currentUniversitySelect');
      const majorSelect = document.getElementById('currentMajorSelect');
      
      if (univSelect && majorSelect) {
          const allOptions = Array.from(majorSelect.querySelectorAll('option:not([value=""])'));
          function filterMajors() {
              const selectedUnivId = univSelect.value;
              const currentMajor = majorSelect.value;
              majorSelect.innerHTML = '<option value="">غير محدد</option>';
              let hasValidMajor = false;
              
              if (selectedUnivId) {
                  majorSelect.disabled = false;
                  allOptions.forEach(opt => {
                      if (opt.getAttribute('data-university-id') == selectedUnivId) {
                          majorSelect.appendChild(opt.cloneNode(true));
                          if (opt.value == currentMajor) hasValidMajor = true;
                      }
                  });
              } else {
                  majorSelect.disabled = true;
              }
              majorSelect.value = hasValidMajor ? currentMajor : '';
          }
          univSelect.addEventListener('change', filterMajors);
          filterMajors();
      }
    });
  </script>
=======
      function openModal() {
        if (passwordModal) passwordModal.classList.add('active');
      }

      function closeModal() {
        if (passwordModal) passwordModal.classList.remove('active');
      }

      if (openPasswordModal) openPasswordModal.addEventListener('click', openModal);
      if (closePasswordModal) closePasswordModal.addEventListener('click', closeModal);

      window.addEventListener('click', function (e) {
        if (e.target === passwordModal) closeModal();
      });

      // 3. Academic Card: Score to GPA Tier Badge
      const scoreInput = document.getElementById('highSchoolScore');
      const gpaBadge = document.getElementById('gpaTierBadge');
      function updateGpaBadge() {
        if (!scoreInput || !gpaBadge) return;
        const val = parseFloat(scoreInput.value);
        if (isNaN(val)) {
          gpaBadge.textContent = 'أدخل المعدل';
          gpaBadge.style.background = '#F1F5F9';
          gpaBadge.style.color = '#64748B';
          return;
        }
        if (val >= 90) {
          gpaBadge.textContent = 'مرتبة امتياز 🌟';
          gpaBadge.style.background = 'var(--brand-mint-bg)';
          gpaBadge.style.color = 'var(--brand-mint-dark)';
        } else if (val >= 80) {
          gpaBadge.textContent = 'جيد جداً مرتفع ✨';
          gpaBadge.style.background = '#EFF6FF';
          gpaBadge.style.color = 'var(--brand-blue)';
        } else if (val >= 70) {
          gpaBadge.textContent = 'جيد 👍';
          gpaBadge.style.background = '#E0F2FE';
          gpaBadge.style.color = '#0284C7';
        } else {
          gpaBadge.textContent = 'مقبول 🎯';
          gpaBadge.style.background = '#FEF3C7';
          gpaBadge.style.color = '#D97706';
        }
      }
      if (scoreInput) {
        scoreInput.addEventListener('input', updateGpaBadge);
        updateGpaBadge();
      }

      // 4. Academic Interests Tags Cloud
      const tagsCloud = document.getElementById('tagsCloud');
      const interestsCount = document.getElementById('interestsCount');
      if (tagsCloud) {
        tagsCloud.addEventListener('change', function (e) {
          if (e.target && e.target.type === 'checkbox') {
            const chip = e.target.closest('.tag-chip');
            if (chip) {
              chip.classList.toggle('active', e.target.checked);
              const checkSpan = chip.querySelector('.tag-check');
              if (checkSpan) {
                checkSpan.textContent = e.target.checked ? '✓' : '+';
              }
            }
            const activeCount = tagsCloud.querySelectorAll('input[type="checkbox"]:checked').length;
            if (interestsCount) {
              interestsCount.textContent = `${activeCount} اهتمامات مفعلة`;
            }
          }
        });
      }

      // 5. Mobile Drawer Logic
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
        mobileDrawerOverlay.addEventListener('click', function (e) {
          if (e.target === mobileDrawerOverlay) closeDrawer();
        });
      }
    });
  </script>

>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
</body>
</html>
