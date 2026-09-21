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
  <link rel="stylesheet" href="{{ asset('css/sidebar-student.css') }}">
</head>
<body>

@include('partials.navbar')

@php
  $profile = $user->profile;
  $studentType = $profile?->student_type === 'university_student' ? 'طالب جامعي' : 'طالب توجيهي';
  $branchName = $profile?->highSchoolBranch?->name ?? $profile?->highSchoolBranch?->title;
  $studentMajor = $profile?->currentMajor?->title ?? ($branchName ? 'طالب ' . $branchName : $studentType);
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
              <button class="photo-edit-btn" id="photoEditBtn" type="button" title="تغيير الصورة">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
    <path d="M4 8a2 2 0 0 1 2-2h1l1.5-2h7L17 6h1a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/>
    <circle cx="12" cy="13" r="3.5"/>
  </svg>
              </button>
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
            <div class="field-group">
              <label><span>تفضيل الدرجة العلمية</span>
                <select name="preferred_degree_type">
                  <option value="not_sure" @selected(old('preferred_degree_type', $profile?->preferred_degree_type ?? 'not_sure') === 'not_sure')>ليس لدي فكرة (الكل)</option>
                  <option value="bachelor" @selected(old('preferred_degree_type', $profile?->preferred_degree_type) === 'bachelor')>بكالوريوس</option>
                  <option value="diploma" @selected(old('preferred_degree_type', $profile?->preferred_degree_type) === 'diploma')>دبلوم</option>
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
            <div class="field-group"><label><span>الجامعة الحالية</span><select name="current_university_id" id="currentUniversitySelect"><option value="">اختر الجامعة</option>@foreach ($universities as $university)<option value="{{ $university->id }}" @selected((string) old('current_university_id', $profile?->current_university_id) === (string) $university->id)>{{ $university->name }}</option>@endforeach</select></label></div>
            <div class="field-group"><label><span>التخصص الحالي</span><select name="current_major_id" id="currentMajorSelect"><option value="">اختر التخصص</option>@foreach ($majors as $major) @php $univId = $major->faculty?->university_id ?? $major->deanship?->university_id; @endphp <option value="{{ $major->id }}" data-university-id="{{ $univId }}" @selected((string) old('current_major_id', $profile?->current_major_id) === (string) $major->id)>{{ $major->title }}</option>@endforeach</select></label></div>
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
  @include('partials.student-sidebar')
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
  <!-- أيقونة المرشد الذكي -->
  <a href="#" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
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

document.addEventListener('DOMContentLoaded', function() {
    const univSelect = document.getElementById('currentUniversitySelect');
    const majorSelect = document.getElementById('currentMajorSelect');
    
    if (univSelect && majorSelect) {
        const allOptions = Array.from(majorSelect.querySelectorAll('option:not([value=""])'));
        
        function filterMajors() {
            const selectedUnivId = univSelect.value;
            const currentMajor = majorSelect.value;
            
            majorSelect.innerHTML = '<option value="">اختر التخصص</option>';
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
