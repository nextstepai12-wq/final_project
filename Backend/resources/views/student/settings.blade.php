<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إعدادات الحساب | NextStep AI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/student-settings.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<script src="{{ asset('js/header-dashboard.js') }}"></script>

@php
  $profile = $user->profile;
  $avatarUrl = $profile?->avatar_path ? asset('storage/' . $profile->avatar_path) : 'https://i.pravatar.cc/150?img=13';
@endphp

<div class="layout">
  <main class="main">
    <div class="settings-grid">
      <section class="card personal-card">
        <div class="card-head"><h2>المعلومات الشخصية</h2></div>

        @if (session('success'))
          <div class="photo-status">{{ session('success') }}</div>
        @endif

        <form action="{{ route('student.settings.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="profile-photo-section">
            <div class="profile-photo-wrap">
              <img id="profileImage" src="{{ $avatarUrl }}" alt="صورة {{ $user->name }}">
              <button class="photo-edit-btn" id="photoEditBtn" type="button" title="تغيير الصورة">📷</button>
              <input type="file" id="photoInput" name="avatar" accept="image/png, image/jpeg">
            </div>
            <div class="photo-info">
              <div class="photo-title">{{ $user->name }}</div>
              <div class="photo-hint">JPG, PNG · حد أقصى 2MB</div>
              <span class="photo-status" id="photoStatus">✓ الصورة مفعلة</span>
            </div>
          </div>

          <div class="personal-grid">
            <div class="field-group">
              <label><span>اسم المستخدم</span><input name="name" value="{{ old('name', $user->name) }}" required></label>
            </div>
            <div class="field-group">
              <label><span>البريد الإلكتروني</span><input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
            </div>
            <div class="field-group">
              <label><span>رقم الهاتف</span><input name="phone" value="{{ old('phone', $profile?->phone) }}"></label>
            </div>
            <div class="field-group">
              <label><span>الجنس</span>
                <select name="gender">
                  <option value="" @selected(old('gender', $profile?->gender) === null)>اختر الجنس</option>
                  <option value="male" @selected(old('gender', $profile?->gender) === 'male')>ذكر</option>
                  <option value="female" @selected(old('gender', $profile?->gender) === 'female')>أنثى</option>
                </select>
              </label>
            </div>
            <div class="field-group readonly">
              <label><span>الاسم الكامل</span><input value="{{ $user->name }}" readonly></label>
            </div>
            <div class="field-group">
              <label><span>تاريخ الميلاد</span><input type="date" name="birth_date" value="{{ old('birth_date', $profile?->birth_date?->format('Y-m-d')) }}"></label>
            </div>
            <div class="field-group password-field">
              <label><span>الدولة</span><input value="فلسطين" readonly></label>
              <button class="password-trigger-btn" id="openPasswordModal" type="button"><span class="icon">🔑</span>تغيير كلمة المرور</button>
            </div>
          </div>

          <div class="personal-grid">
            <div class="field-group"><label><span>الجامعة الحالية</span><select name="current_university_id"><option value="">اختر الجامعة</option>@foreach ($universities as $university)<option value="{{ $university->id }}" @selected((string) old('current_university_id', $profile?->current_university_id) === (string) $university->id)>{{ $university->name }}</option>@endforeach</select></label></div>
            <div class="field-group"><label><span>التخصص الحالي</span><select name="current_major_id"><option value="">اختر التخصص</option>@foreach ($majors as $major)<option value="{{ $major->id }}" @selected((string) old('current_major_id', $profile?->current_major_id) === (string) $major->id)>{{ $major->title }}</option>@endforeach</select></label></div>
            <div class="field-group"><label><span>المستوى الأكاديمي</span><input name="academic_level" value="{{ old('academic_level', $profile?->academic_level) }}"></label></div>
            <div class="field-group"><label><span>المعدل الجامعي GPA</span><input type="number" name="gpa" min="0" max="100" step="0.01" value="{{ old('gpa', $profile?->gpa) }}"></label></div>
          </div>

          <div class="field-group">
            <label><span>الاهتمامات والميول</span>
              <select name="academic_interests[]" multiple>
                @foreach ($interests as $interest)
                  <option value="{{ $interest->id }}" @selected(in_array($interest->id, old('academic_interests', $user->academicInterests->pluck('id')->all())))>{{ $interest->name }}</option>
                @endforeach
              </select>
            </label>
          </div>

          <button class="primary-btn" type="submit">حفظ التغييرات</button>
        </form>
      </section>
    </div>
  </main>

  <aside class="sidebar">
    <div class="group-label">القائمة الرئيسية</div>
    <nav>
      <a href="{{ route('student.dashboard') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>لوحة الطالب</a>
      <a href="#" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>النتائج والتوصيات</a>
      <a href="{{ route('pages.quiz') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="0.6" fill="currentColor"/></svg>الاختيار الذكي</a>
      <a href="{{ route('universities.index') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l4 8H8l4-8z"/><rect x="4" y="14" width="16" height="7" rx="1.5"/></svg>الجامعات</a>
      {{-- TODO: إبقاء رابط المساعد الذكي ثابتاً مؤقتاً - لا يوجد Route/View داخل Laravel حالياً. --}}
      <a href="../chatbot.html" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-8.8 8.4 8.5 8.5 0 0 1-4-1L3 20l1.1-4A8.4 8.4 0 1 1 21 11.5z"/></svg>المساعد الذكي</a>
      <a href="../student/scholarships.html" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>المنح</a>
    </nav>
    <div class="group-label">أدواتي</div>
    <nav>
      <a href="{{ route('pages.favorites') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17.3l-6.2 3.6 1.6-7L2 9.2l7.1-.6L12 2l2.9 6.6 7.1.6-5.4 4.7 1.6 7z"/></svg>المفضلة</a>
      <a href="#" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>المقارنات</a>
    </nav>
    <div class="group-label">حسابي</div>
    <nav>
      <a href="{{ route('student.profile') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.87 3.13-6 7-6s7 2.13 7 6"/></svg>ملفي الشخصي</a>
      <a href="{{ route('pages.settings') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87M4.6 9a1.7 1.7 0 0 0-.34-1.87"/><path d="M12 3v.09M12 20.9V21M3 12h.09M20.9 12H21"/></svg>الإعدادات</a>
      <hr>
      <a href="{{ route('logout') }}" class="nav-item logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>تسجيل الخروج</a>
    </nav>
  </aside>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>

<div class="modal-overlay" id="passwordModal">
  <div class="modal">
    <div id="passwordForm">
      <div class="modal-head"><h3><span class="icon">🔑</span> تغيير كلمة المرور</h3><button class="modal-close" id="closePasswordModal" type="button">✕</button></div>
      <form action="{{ route('student.settings.password') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="field-group"><label><span>كلمة المرور الحالية</span><input type="password" name="current_password" id="currentPassword" placeholder="أدخل كلمة المرور الحالية" required></label></div>
        <div class="field-group"><label><span>كلمة المرور الجديدة</span><input type="password" name="password" id="newPassword" placeholder="أدخل كلمة المرور الجديدة" required></label></div>
        <div class="field-group"><label><span>تأكيد كلمة المرور الجديدة</span><input type="password" name="password_confirmation" id="confirmPassword" placeholder="أعد إدخال كلمة المرور الجديدة" required></label></div>
        <button class="modal-btn" id="changePasswordBtn" type="submit">تغيير كلمة المرور</button>
      </form>
    </div>
    <div class="success-message" id="successMessage"><span class="success-icon">✅</span><span class="success-title">تم تغيير كلمة المرور بنجاح!</span><span class="success-desc">تم تحديث كلمة المرور الخاصة بك. يمكنك الآن استخدام كلمة المرور الجديدة لتسجيل الدخول.</span><button class="success-close-btn" id="successCloseBtn" type="button">حسناً</button></div>
  </div>
</div>

<div class="floating-widgets">
  <a href="../Frontend/fronted/auth/login.html" class="float-btn ai-guide-btn" aria-label="المرشد الذكي"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a10 10 0 0 1 7.54 16.6l1.46 3.4-3.4-1.46A10 10 0 1 1 12 2z"/><path d="M8 12h8M12 8v8"/></svg><span class="tooltip">المرشد الذكي</span></a>
  <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg><span class="tooltip">تواصل عبر واتساب</span></a>
</div>

<script>
const trigger = document.getElementById('accountTrigger');
const dropdown = document.getElementById('accountDropdown');
if (trigger && dropdown) {
  trigger.addEventListener('click', (e) => { e.stopPropagation(); const isOpen = dropdown.classList.toggle('open'); trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false'); });
  document.addEventListener('click', (e) => { if (!dropdown.contains(e.target) && !trigger.contains(e.target)) { dropdown.classList.remove('open'); trigger.setAttribute('aria-expanded', 'false'); } });
}
const photoEditBtn = document.getElementById('photoEditBtn');
const photoInput = document.getElementById('photoInput');
const profileImage = document.getElementById('profileImage');
const photoStatus = document.getElementById('photoStatus');
photoEditBtn.addEventListener('click', () => photoInput.click());
photoInput.addEventListener('change', (e) => { const file = e.target.files[0]; if (!file) return; if (file.size > 2 * 1024 * 1024) { alert('حجم الصورة يتجاوز 2MB. الرجاء اختيار صورة أصغر.'); photoInput.value = ''; return; } if (!file.type.match(/image\/(png|jpeg)/)) { alert('الصيغ المدعومة: JPG, PNG فقط.'); photoInput.value = ''; return; } const reader = new FileReader(); reader.onload = (event) => { profileImage.src = event.target.result; photoStatus.textContent = '✓ تم تغيير الصورة'; photoStatus.style.color = '#27ae60'; photoStatus.style.background = 'rgba(39, 174, 96, 0.12)'; }; reader.readAsDataURL(file); });
const modal = document.getElementById('passwordModal');
const openModalBtn = document.getElementById('openPasswordModal');
const closeModalBtn = document.getElementById('closePasswordModal');
const successCloseBtn = document.getElementById('successCloseBtn');
function openModal() { modal.classList.add('open'); document.body.style.overflow = 'hidden'; }
function closeModal() { modal.classList.remove('open'); document.body.style.overflow = ''; }
openModalBtn.addEventListener('click', openModal);
closeModalBtn.addEventListener('click', closeModal);
successCloseBtn.addEventListener('click', closeModal);
modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });
</script>
</body>
</html>
