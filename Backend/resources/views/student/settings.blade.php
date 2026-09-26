<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
      <section class="settings-hero-card">
        <div class="settings-hero-info">
          <div class="settings-badge-title-row">
            <h1 class="settings-title">إعدادات الحساب والخصوصية</h1>
            <span class="verified-badge">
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

          <div class="avatar-profile-wrap">
            <div class="avatar-box" id="avatarBox">
              @if($user->profile && $user->profile->avatar_path)
                <img id="avatarImage" src="{{ asset('storage/' . $user->profile->avatar_path) }}" alt="صورة المستخدم" class="avatar-img" style="display: block;">
                <span class="avatar-initials" id="avatarInitials" style="display: none;">{{ mb_substr($user->name, 0, 1) }}</span>
              @else
                <img id="avatarImage" src="" alt="صورة المستخدم" class="avatar-img" style="display: none;">
                <span class="avatar-initials" id="avatarInitials">{{ mb_substr($user->name, 0, 1) }}</span>
              @endif
              
              <button type="button" class="avatar-cam-btn" id="camBtn" title="تغيير الصورة">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                  <circle cx="12" cy="13" r="4"/>
                </svg>
              </button>
              <input type="file" name="avatar" id="photoInput" accept="image/png, image/jpeg, image/webp" style="display: none;">
            </div>
            
            <div class="avatar-details">
              <h4 class="avatar-heading">الصورة الرمزية المعتمدة</h4>
              <p class="avatar-desc">أفضل الامتدادات للمصادقة في نظامك الأكاديمي: JPG, PNG, WEBP. بحد أقصى 2MB.</p>
              <div class="avatar-actions">
                <button type="button" class="btn-link-primary" id="changePhotoLink">وضع صورة حديثة</button>
              </div>
            </div>
          </div>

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
            </div>
          </div>
        </section>

        <!-- بطاقة المعلومات الأكاديمية -->
        <section class="settings-card">
          <div class="card-title-group">
            <div class="card-title-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
              </svg>
            </div>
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
            </div>
          </div>
        </section>

        <!-- شريط الإجراءات السفلي -->
        <div class="settings-actions-bar" style="margin-bottom: 25px;">
          <button type="submit" class="btn-primary-save" id="saveChangesBtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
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
      </form>
    </div>
  </div>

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
              return;
            }
            const reader = new FileReader();
            reader.onload = function (event) {
              avatarImage.src = event.target.result;
              avatarImage.style.display = 'block';
              avatarInitials.style.display = 'none';
            };
            reader.readAsDataURL(file);
          }
        });
      }

      // Password Modal Logic
      const passwordModal = document.getElementById('passwordModal');
      const openPasswordModal = document.getElementById('openPasswordModal');
      const closePasswordModal = document.getElementById('closePasswordModal');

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
</body>
</html>
