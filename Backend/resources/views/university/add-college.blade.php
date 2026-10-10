<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ isset($faculty) ? 'تعديل بيانات الكلية' : 'إضافة كلية جديدة' }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- الخطوط -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- CSS المشترك فقط -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
  <!-- بنستخدم نفس ستايل صفحة إضافة العمادة، ما في حاجة لملف CSS جديد -->
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/add-program.css') }}">

</head>

<body>

<!-- =========================================================
     TOP BAR
========================================================= -->

<header class="admin-topbar" id="adminTopbar"></header>


<!-- =========================================================
     PAGE
========================================================= -->

<div class="admin-layout">

  <!-- ======================= SIDEBAR ======================= -->
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <!-- ======================= MAIN CONTENT ======================= -->
  <main class="add-program-page admin-main admin-main-content">

  <!-- Breadcrumb -->

  <div class="admin-breadcrumb">

    <a href="{{ route('university.academic-content') }}">
      الكليات
    </a>

    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
      <path d="M15 18l-6-6 6-6"/>
    </svg>

    <span class="current">
      {{ isset($faculty) ? 'تعديل كلية' : 'إضافة كلية جديدة' }}
    </span>

  </div>


  <!-- Page Header -->

  <div class="admin-page-head">

    <div>
      <h1>{{ isset($faculty) ? 'تعديل بيانات الكلية' : 'إضافة كلية جديدة' }}</h1>

      <p>
        @if (isset($faculty))
          حدّث بيانات الكلية. أي تغيير  ينعكس على صفحات العمادات والتخصصات المرتبطة بهذه الكلية.
        @else
          أضف بيانات الكلية وتفاصيلها الأساسية. هذه البيانات تُستخدم
          لربط العمادات والتخصصات الأكاديمية بالكلية وعرضها بشكل كامل للطلاب.
        @endif
      </p>
    </div>

  </div>


  @if ($errors->any())
    <div class="alert alert-error">
      <strong>يوجد مشكلة ببيانات الفورم:</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif


  <!-- =======================================================
       MAIN LAYOUT
  ======================================================== -->

  <div class="form-layout">


    <!-- =====================================================
         STEPPER
    ====================================================== -->

    <aside class="form-stepper">

      <h3>خطوات الإضافة</h3>

      <ul id="stepperList">

        <li
          class="stepper-item active"
          data-target="sectionBasic"
        >
          <span class="stepper-dot">
            <span class="dot-inner"></span>
          </span>

          <div>
            <h4>المعلومات الأساسية</h4>
            <p>الاسم، العميد، الرمز، الشعار</p>
          </div>
        </li>


        <li
          class="stepper-item"
          data-target="sectionDescription"
        >
          <span class="stepper-dot">
            <span class="dot-inner"></span>
          </span>

          <div>
            <h4>الوصف</h4>
            <p>نبذة عن الكلية</p>
          </div>
        </li>

      </ul>

    </aside>


    <!-- =====================================================
         FORM
    ====================================================== -->

    <form
      class="form-canvas"
      id="collegeForm"
      method="POST"
      action="{{ isset($faculty) ? route('university.faculties.update', $faculty) : route('university.faculties.store') }}"
      enctype="multipart/form-data"
      novalidate
    >

      @csrf

      @if (isset($faculty))
        @method('PUT')
      @endif


      <!-- ===================================================
           BASIC
      ==================================================== -->

      <section
        class="admin-panel"
        id="sectionBasic"
      >

        <div class="form-section-title">

          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="12" rx="2"/>
            <path d="M8 21h8M12 17v4"/>
          </svg>

          المعلومات الأساسية

        </div>


        <!-- اسم الكلية -->

        <div class="field-group">

          <label for="collegeName">
            اسم الكلية
          </label>

          <input
            type="text"
            id="collegeName"
            name="name"
            value="{{ old('name', $faculty->name ?? '') }}"
            placeholder="مثال: كلية الهندسة وتكنولوجيا المعلومات"
            required
          >

          @error('name')
            <p class="field-error">{{ $message }}</p>
          @enderror

        </div>


        <!-- اسم عميد الكلية ورمز الكلية -->

        <div class="form-row-2">

          <div class="field-group">

            <label for="collegeDeanName">
              اسم عميد الكلية
              <span class="optional">(اختياري)</span>
            </label>

            <input
              type="text"
              id="collegeDeanName"
              name="dean_name"
              value="{{ old('dean_name', $faculty->dean_name ?? '') }}"
              placeholder="مثال: د. أحمد العلي"
            >

            @error('dean_name')
              <p class="field-error">{{ $message }}</p>
            @enderror

          </div>


          <div class="field-group">

            <label for="collegeCode">
              رمز الكلية
              <span class="optional">(اختياري)</span>
            </label>

            <input
              type="text"
              id="collegeCode"
              name="code"
              value="{{ old('code', $faculty->code ?? '') }}"
              placeholder="مثال: ENG"
            >

            @error('code')
              <p class="field-error">{{ $message }}</p>
            @enderror

          </div>

        </div>


        <!-- البريد الإلكتروني -->

        <div class="field-group">

          <label for="collegeEmail">
            البريد الإلكتروني
            <span class="optional">(اختياري)</span>
          </label>

          <input
            type="email"
            id="collegeEmail"
            name="email"
            value="{{ old('email', $faculty->email ?? '') }}"
            placeholder="engineering@university.edu"
          >

          @error('email')
            <p class="field-error">{{ $message }}</p>
          @enderror

        </div>


        <!-- شعار الكلية -->

        <div class="field-group">

          <label for="collegeLogoFile">
            شعار الكلية
            <span class="optional">(اختياري)</span>
          </label>

          <div
            class="study-plan-upload"
            id="collegeLogoUpload"
          >

            <input
              type="file"
              id="collegeLogoFile"
              name="cover_image"
              accept=".png,.jpg,.jpeg,.webp"
              hidden
            >

            <label
              for="collegeLogoFile"
              class="study-plan-dropzone"
            >

              <span class="study-plan-icon">

                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                  <path d="M14 2v6h6"/>
                  <path d="M12 18v-6"/>
                  <path d="M9 15l3-3 3 3"/>
                </svg>

              </span>

              <span class="study-plan-text">

                <strong>
                  إضافة شعار الكلية
                </strong>

                <small>
                  PNG أو JPG أو WEBP — الحد الأقصى 5MB
                </small>

              </span>

            </label>


            <!-- الملف المختار / الشعار الحالي -->

            <div
              class="study-plan-file"
              id="collegeLogoFileRow"
              @if (empty($faculty->cover_image ?? null)) hidden @endif
            >

              <div class="study-plan-file-info">

                <span class="study-plan-file-icon">

                  <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                  </svg>

                </span>

                <div>

                  <strong id="collegeLogoFileName">
                    {{ !empty($faculty->cover_image ?? null) ? 'الشعار الحالي' : '—' }}
                  </strong>

                  <small id="collegeLogoFileSize">
                    —
                  </small>

                </div>

              </div>


              <button
                type="button"
                class="study-plan-remove"
                id="removeCollegeLogo"
                aria-label="حذف الشعار"
              >

                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path d="M18 6L6 18M6 6l12 12"/>
                </svg>

              </button>

            </div>

          </div>

          @if (!empty($faculty->cover_image ?? null))
            <p class="field-hint">
              الشعار الحالي مرفوع، رفع شعار جديد يتم استبداله. تركه بدون تغيير  يبقّي الشعار الحالي.
            </p>
          @else
            <p class="field-hint">
              رفع شعار الكلية اختياري، ويظهر بجانب اسمها بصفحة الكليات وصفحات العمادات والتخصصات التابعة لها.
            </p>
          @endif

          @error('cover_image')
            <p class="field-error">{{ $message }}</p>
          @enderror

        </div>

      </section>


      <!-- ===================================================
           DESCRIPTION
      ==================================================== -->

      <section
        class="admin-panel"
        id="sectionDescription"
      >

        <div class="form-section-title">

          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <path d="M14 2v6h6M9 13h6M9 17h6"/>
          </svg>

          الوصف

        </div>


        <div class="field-group">

          <label for="collegeDescription">
            نبذة عن الكلية
            <span class="optional">(اختياري)</span>
          </label>

          <textarea
            id="collegeDescription"
            name="description"
            placeholder="نبذة مختصرة عن رؤية الكلية والعمادات والتخصصات التابعة لها..."
          >{{ old('description', $faculty->description ?? '') }}</textarea>

          @error('description')
            <p class="field-error">{{ $message }}</p>
          @enderror

        </div>

      </section>


      <!-- ===================================================
           ACTIONS
      ==================================================== -->

      <div class="form-actions">

        <button
          type="submit"
          class="btn-save-primary"
          id="saveBtn"
        >

          <span>{{ isset($faculty) ? 'حفظ التعديلات' : 'نشر الكلية' }}</span>

          <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
          >
            <path d="M5 12h14M13 5l7 7-7 7"/>
          </svg>

        </button>


        <button
          type="button"
          class="btn-cancel-outline"
          onclick="window.location.href='{{ route('university.academic-content') }}'"
        >
          إلغاء
        </button>

      </div>

    </form>

  </div>

  </main>

</div>
<!-- إغلاق admin-layout -->


<!-- =========================================================
     JAVASCRIPT
     ملاحظة: كل منطق الحفظ صار حقيقي عبر POST/PUT مباشرة للسيرفر،
     الجافاسكريبت هون بس لتحسين تجربة الاستخدام (preview الشعار، الـ stepper)
========================================================= -->

<script>

document.addEventListener('DOMContentLoaded', () => {

  /* =========================================================
     STEPPER
  ========================================================= */

  document
    .querySelectorAll('.stepper-item')
    .forEach(item => {

      item.addEventListener('click', () => {

        const target =
          document.getElementById(item.dataset.target);

        if (!target) return;

        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });

      });

    });


  const sections = [
    document.getElementById('sectionBasic'),
    document.getElementById('sectionDescription')
  ];


  const stepperItems =
    document.querySelectorAll('.stepper-item');


  const observer =
    new IntersectionObserver(
      entries => {

        entries.forEach(entry => {

          if (!entry.isIntersecting) return;

          const id = entry.target.id;

          stepperItems.forEach(item => {

            item.classList.toggle(
              'active',
              item.dataset.target === id
            );

          });

        });

      },
      { threshold: 0.25 }
    );


  sections.forEach(section => {
    if (section) observer.observe(section);
  });


  /* =========================================================
     LOGO UPLOAD PREVIEW (تحقق بالفرونت فقط، التحقق الفعلي بالباك اند)
  ========================================================= */

  const collegeLogoFile =
    document.getElementById('collegeLogoFile');

  const collegeLogoFileRow =
    document.getElementById('collegeLogoFileRow');

  const collegeLogoFileName =
    document.getElementById('collegeLogoFileName');

  const collegeLogoFileSize =
    document.getElementById('collegeLogoFileSize');

  const removeCollegeLogo =
    document.getElementById('removeCollegeLogo');


  const MAX_FILE_SIZE = 5 * 1024 * 1024;

  const allowedExtensions = ['png', 'jpg', 'jpeg', 'webp'];


  function formatFileSize(bytes) {

    if (bytes < 1024) return `${bytes} B`;

    if (bytes < 1024 * 1024) {
      return `${(bytes / 1024).toFixed(1)} KB`;
    }

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;

  }


  function clearCollegeLogo() {

    collegeLogoFile.value = '';
    collegeLogoFileRow.hidden = true;

  }


  collegeLogoFile.addEventListener('change', () => {

    const file = collegeLogoFile.files[0];

    if (!file) return;

    const extension =
      file.name.split('.').pop().toLowerCase();

    if (!allowedExtensions.includes(extension)) {

      clearCollegeLogo();

      alert('شعار الكلية يجب أن يكون PNG أو JPG أو WEBP.');

      return;

    }

    if (file.size > MAX_FILE_SIZE) {

      clearCollegeLogo();

      alert('الحد الأقصى لحجم شعار الكلية هو 5 ميجابايت.');

      return;

    }

    collegeLogoFileName.textContent = file.name;
    collegeLogoFileSize.textContent = formatFileSize(file.size);
    collegeLogoFileRow.hidden = false;

  });


  removeCollegeLogo.addEventListener('click', clearCollegeLogo);

});

</script>

 <script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ route('university.statistics') }}",
    support:       "{{route('university.support')}}",
    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications')}}",
    addProgram:    "{{ route('university.majors') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl: @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png')),

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>
</body>
</html>
