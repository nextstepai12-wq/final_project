@extends('layouts.student')

@section('title', 'ملفي الشخصي | NextStep AI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile-extra.css') }}">
@endpush

@section('content')

@php
    use Illuminate\Support\Str;

    $profile  = $user->profile;
    $skills   = $skills ?? collect();
    $academicInterests = $user->academicInterests ?? collect();

    $isUniversity = $profile?->student_type === 'university_student';

    $studentType = match ($profile?->student_type) {
        'university_student'  => 'طالب جامعي',
        'high_school_student' => 'طالب توجيهي',
        default               => 'غير محدد',
    };

    $branchName = $profile?->highSchoolBranch?->name
        ?? $profile?->highSchoolBranch?->title
        ?? null;

    $avatarUrl = null;
    if ($profile?->avatar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->avatar_path)) {
        $avatarUrl = asset('storage/' . ltrim($profile->avatar_path, '/')) . '?v=' . optional($profile->updated_at)->timestamp;
    } elseif (file_exists(public_path('assets/student.png'))) {
        $avatarUrl = asset('assets/student.png');
    }

    $userInitials = mb_substr(trim($user->name ?? ''), 0, 2);

    $unknown = 'غير محدد';

    $phone      = $profile?->phone ?: $unknown;
    $city       = $profile?->city ?: $unknown;
    $birthDate  = $profile?->birth_date ? $profile->birth_date->format('Y-m-d') : $unknown;
    $university = $profile?->currentUniversity?->name ?? $unknown;
    $major      = $profile?->currentMajor?->title ?? $unknown;
    $level      = $profile?->academic_level ?: $unknown;
    $gradYear   = $profile?->graduation_year ?? $unknown;
    $hsBranch   = $branchName ?? $unknown;
    $hsName     = $profile?->high_school_name ?: $unknown;

    $gpa = $profile?->gpa !== null
        ? number_format((float) $profile->gpa, 2)
        : $unknown;

    $hsScore = $profile?->high_school_score !== null
        ? number_format((float) $profile->high_school_score, 2) . '%'
        : $unknown;

    /* مستوى المهارة: نفترض مقياس 1–5. عدّل الحدود لو مقياسك مختلف */
    $skillLevel = function ($raw) {
        if ($raw === null || $raw === '') return null;
        if (is_numeric($raw)) {
            $n = (float) $raw;
            if ($n >= 4) return ['متقدم', 'level-blue'];
            if ($n >= 3) return ['متوسط', 'level-cyan'];
            return ['مبتدئ', 'level-gray'];
        }
        return [(string) $raw, 'level-gray'];
    };

    /* هوية الطالب مخفية جزئياً */
    $nationalId = $profile?->national_id;
    $studentNumber = $profile?->student_number;
    $maskedId   = $nationalId
        ? str_repeat('*', max(strlen($nationalId) - 3, 0)) . substr($nationalId, -3)
        : null;

    /* بنود اكتمال الملف (تُحسب من قاعدة البيانات) */
    $personalDone = $profile && $profile->phone && $profile->birth_date && $profile->city;

    $academicDone = $isUniversity
        ? ($profile?->current_university_id && $profile?->current_major_id && $profile?->gpa !== null)
        : ($profile?->high_school_branch_id && $profile?->high_school_score !== null && $profile?->graduation_year);

    $completionTasks = [
        ['label' => 'المعلومات الشخصية',        'done' => (bool) $personalDone],
        ['label' => 'المعلومات الأكاديمية',      'done' => (bool) $academicDone],
        ['label' => 'الصورة الشخصية',            'done' => (bool) $profile?->avatar_path],
        ['label' => 'النبذة الشخصية',            'done' => (bool) $profile?->bio],
        ['label' => 'المهارات',                  'done' => $skills->isNotEmpty()],
        ['label' => 'الاهتمامات الأكاديمية',     'done' => $academicInterests->isNotEmpty()],
    ];

    $doneCount  = collect($completionTasks)->where('done', true)->count();
    $totalCount = count($completionTasks);
    $percent    = (int) round(($doneCount / $totalCount) * 100);
    $remaining  = $totalCount - $doneCount;
@endphp

<div class="prof-page-root" id="profilePageRoot" data-user-id="{{ $user->id }}">

  {{-- شريط فتح القائمة الجانبية للشاشات الصغيرة --}}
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


  {{-- =====================================================
       أ. بطاقة الملف الشخصي العلوية (Hero)
  ====================================================== --}}
  <section class="prof-hero-card">
    <div class="prof-hero-top">
      <div class="prof-user-wrap">

        <div class="prof-avatar-box" id="profAvatarBox">
          <span class="prof-avatar-initials {{ $avatarUrl ? 'is-hidden' : '' }}" id="profAvatarInitials">{{ $userInitials }}</span>
          @if($avatarUrl)
            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="prof-avatar-img" id="studentAvatarImg">
          @endif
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
            @if($profile?->currentMajor)
              المسار الأكاديمي: <strong>{{ $major }}</strong>
              @if($profile?->graduation_year)
                • سنة التخرج <strong>{{ $profile->graduation_year }}</strong>
              @endif
            @elseif($profile?->bio)
              {{ Str::limit($profile->bio, 220) }}
            @else
              لم تتم إضافة نبذة شخصية بعد.
            @endif
          </p>
        </div>

      </div>
    </div>
  </section>


  {{-- =====================================================
       ج. الشبكة الرئيسية ثنائية الأعمدة
  ====================================================== --}}
  <div class="prof-main-grid">

    {{-- ================= العمود الأيمن ================= --}}
    <div class="prof-col-main">

      {{-- 1. المعلومات الشخصية --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <h2 class="prof-section-title">المعلومات الشخصية</h2>
          </div>

          <a href="{{ route('student.settings') }}" class="prof-action-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            <span>تعديل</span>
          </a>
        </div>

        <div class="info-fields-grid-2">
          <div class="info-field-box">
            <span class="field-label">الاسم</span>
            <span class="field-value" id="valName">{{ $user->name }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">البريد الإلكتروني</span>
            <span class="field-value" id="valEmail">{{ $user->email }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">رقم الهاتف</span>
            <span class="field-value" id="valPhone" dir="ltr">{{ $phone }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">تاريخ الميلاد</span>
            <span class="field-value" id="valDob">{{ $birthDate }}</span>
          </div>
          <div class="info-field-box full-width">
            <span class="field-label">المدينة</span>
            <span class="field-value" id="valCity">
              <span>{{ $city }}</span>
              <svg class="icon-pin-red" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
          </div>
        </div>
      </section>


      {{-- 2. المعلومات الأكاديمية --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </span>
            <h2 class="prof-section-title">المعلومات الأكاديمية</h2>
          </div>

          <a href="{{ route('student.settings') }}" class="prof-action-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            <span>تعديل المعلومات الأكاديمية</span>
          </a>
        </div>

        <div class="info-fields-grid-2">
          <div class="info-field-box full-width">
            <span class="field-label">الجامعة</span>
            <span class="field-value" id="valUniversity">{{ $university }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">التخصص</span>
            <span class="field-value" id="valMajor">{{ $major }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">المستوى الأكاديمي</span>
            <span class="field-value field-value-level" id="valLevel">{{ $level }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">المعدل التراكمي</span>
            <div class="field-value-gpa-wrap">
              <span class="gpa-score-text" id="valGpa">{{ $gpa }}</span>
            </div>
          </div>
          <div class="info-field-box">
            <span class="field-label">سنة التخرج المتوقعة</span>
            <span class="field-value en-val" id="valGradYear">{{ $gradYear }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">فرع الثانوية</span>
            <span class="field-value" id="valBranch">{{ $hsBranch }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">معدل الثانوية العامة (توجيهي)</span>
            <span class="field-value en-val" id="valHsScore">{{ $hsScore }}</span>
          </div>
          <div class="info-field-box">
            <span class="field-label">المدرسة الثانوية</span>
            <span class="field-value" id="valHsName">{{ $hsName }}</span>
          </div>
        </div>
      </section>


      {{-- 3. الخبرات (من قاعدة البيانات) --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            </span>
            <h2 class="prof-section-title">الخبرات</h2>
          </div>

          <button type="button" class="prof-action-btn-solid" data-action="add-exp">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>إضافة خبرة</span>
          </button>
        </div>

        <div class="experiences-list" id="experiencesList"></div>
      </section>


      {{-- 4. المشاريع (من قاعدة البيانات) --}}
      <section class="prof-section-card prof-projects-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </span>
            <h2 class="prof-section-title">المشاريع</h2>
          </div>

          <button type="button" class="prof-action-btn-solid" data-action="add-project">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>إضافة مشروع</span>
          </button>
        </div>

        <div class="projects-two-grid" id="projectsGrid"></div>
      </section>

    </div>


    {{-- ================= العمود الأيسر ================= --}}
    <div class="prof-col-side">

      {{-- 1. السيرة الذاتية --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </span>
            <h2 class="prof-section-title">السيرة الذاتية</h2>
          </div>
        </div>

        <div class="cv-file-card">
          <div class="cv-file-top">
            <span class="cv-pdf-badge">PDF</span>
            <div class="cv-file-info">
              <span class="cv-file-name">سيرة ذاتية مولّدة من ملفك</span>
              <span class="cv-file-meta">تُبنى تلقائياً من بياناتك وخبراتك ومشاريعك</span>
            </div>
          </div>

          <div class="cv-actions-row">
            <button type="button" class="cv-btn-preview" data-action="preview-cv">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              <span>معاينة وطباعة</span>
            </button>
          </div>
        </div>
      </section>


      {{-- 2. المهارات (من قاعدة البيانات) --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6"/><path d="M10 22h4"/><path d="M12 2a7 7 0 0 0-7 7c0 2.38 1.19 4.47 3 5.74V17a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-2.26c1.81-1.27 3-3.36 3-5.74a7 7 0 0 0-7-7z"/></svg>
            </span>
            <h2 class="prof-section-title">المهارات</h2>
          </div>
        </div>

        <div class="skills-match-alert">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
          <span>تدعم توصيات ومطابقة الوظائف الذكية</span>
        </div>

        <div class="skills-pills-cloud" id="skillsCloud">
          @forelse($skills as $skill)
            @php
                $skillName = $skill->name_ar ?: ($skill->name_en ?: $skill->name);
                $lvl = $skillLevel($skill->skill_level ?? null);
            @endphp

            <div class="skill-cloud-tag">
              <span>{{ $skillName }}</span>
              @if($lvl)
                <span class="skill-level-tag {{ $lvl[1] }}">{{ $lvl[0] }}</span>
              @endif
            </div>
          @empty
            <p class="prof-empty-note">لم تتم إضافة مهارات حتى الآن.</p>
          @endforelse
        </div>
      </section>


      {{-- 3. تفضيلات العمل --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
            </span>
            <h2 class="prof-section-title">تفضيلات العمل</h2>
          </div>
        </div>

        <div class="work-pref-block">
          <div class="work-pref-label">نوع العمل</div>
          <div class="work-pills-row" id="workTypePills"></div>
        </div>

        <div class="work-pref-block">
          <div class="work-pref-label">نوع التوظيف</div>
          <div class="work-pills-row" id="employmentTypePills"></div>
        </div>
      </section>


      {{-- 4. المواقع المفضلة --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <h2 class="prof-section-title">المواقع المفضلة</h2>
          </div>

          <button type="button" class="prof-action-link" data-action="add-location">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>إضافة موقع</span>
          </button>
        </div>

        <div class="locations-pills-cloud" id="locationsCloud"></div>
      </section>


      {{-- 5. اللغات --}}
      <section class="prof-section-card">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </span>
            <h2 class="prof-section-title">اللغات</h2>
          </div>

          <button type="button" class="prof-action-link" data-action="add-language">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>إضافة لغة</span>
          </button>
        </div>

        <div class="languages-items-list" id="languagesList"></div>
      </section>


      {{-- 6. أكمل ملفك (محسوب من قاعدة البيانات) --}}
      <section class="prof-section-card" id="completeProfileCard">
        <div class="prof-section-header">
          <div class="prof-section-title-wrap">
            <span class="prof-section-icon icon-indigo">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            <h2 class="prof-section-title">أكمل ملفك ({{ $percent }}%)</h2>
          </div>

          @if($remaining === 0)
            <span class="complete-header-badge badge-completed-success">الملف مكتمل ✓</span>
          @else
            <span class="complete-header-badge">
              {{ $remaining === 1 ? 'متبقية خطوة واحدة' : 'متبقي ' . $remaining . ' خطوات' }}
            </span>
          @endif
        </div>

        <p class="complete-desc-text">
          @if($remaining === 0)
            تم استكمال كافة البيانات بنجاح! ملفك جاهز لأعلى دقة في التوصيات.
          @else
            أكمل بياناتك لتحسين توصيات التخصصات والمنح.
          @endif
        </p>

        <div class="complete-checklist-group">
          @foreach($completionTasks as $task)
            @if($task['done'])
              <div class="complete-task-row done">
                <span class="task-icon-done"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><polyline points="20 6 9 17 4 12"/></svg></span>
                <span>{{ $task['label'] }}</span>
              </div>
            @else
              <a href="{{ route('student.settings') }}" class="complete-task-row pending">
                <span class="task-icon-pending"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><circle cx="12" cy="12" r="9"/></svg></span>
                <span>{{ $task['label'] }}</span>
              </a>
            @endif
          @endforeach
        </div>

        @if($remaining === 0)
          <span class="btn-complete-profile-action btn-completed-green">
            <span>تم إكمال الملف بنجاح (100%) ✓</span>
          </span>
        @else
          <a href="{{ route('student.settings') }}" class="btn-complete-profile-action">
            <span>إكمال الملف</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        @endif
      </section>

    </div>
  </div>


  {{-- =====================================================
       أقسام العرض الكامل
  ====================================================== --}}
  <div class="prof-full-sections">

    {{-- الاهتمامات والأهداف --}}
    <section class="prof-section-card">
      <div class="prof-section-header">
        <div class="prof-section-title-wrap">
          <span class="prof-section-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </span>
          <h2 class="prof-section-title">الاهتمامات والأهداف</h2>
        </div>

        <a href="{{ route('student.settings') }}" class="prof-action-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          <span>تعديل الاهتمامات</span>
        </a>
      </div>

      <div class="interests-group-block">
        <h3 class="interests-group-title">الاهتمامات الأكاديمية والمهنية (Interests)</h3>

        <div class="interests-pills-row">
          @forelse($academicInterests as $interest)
            <span class="interest-tag-pill">{{ $interest->name }}</span>
          @empty
            <p class="prof-empty-note">لم تتم إضافة اهتمامات أكاديمية حتى الآن.</p>
          @endforelse
        </div>
      </div>

      <div class="interests-group-block">
        <div class="group-title-row">
          <h3 class="interests-group-title">الأهداف المهنية المستهدفة (Target Roles)</h3>

          <button type="button" class="prof-action-link" data-action="add-target">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>إضافة هدف</span>
          </button>
        </div>

        <div class="interests-pills-row" id="targetRolesList"></div>
      </div>
    </section>


    {{-- تفضيلات المنح --}}
    <section class="prof-section-card">
      <div class="prof-section-header has-subtitle">
        <div class="prof-section-title-wrap vertical">
          <div class="title-row">
            <span class="prof-section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
            </span>
            <h2 class="prof-section-title">تفضيلات المنح</h2>
          </div>
          <p class="prof-section-subtitle">معايير ملفك لمطابقة محرك المنح الدراسية دون عرض النتائج هنا</p>
        </div>

        <button type="button" class="prof-action-link" data-action="edit-scholarship">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          <span>تعديل التفضيلات</span>
        </button>
      </div>

      <div class="scholarship-pref-group">
        <div class="pref-group-label">مستوى الدراسة المستهدف</div>
        <div class="pref-pills-wrap" id="degreeLevelsWrap"></div>
      </div>

      <div class="scholarship-pref-group">
        <div class="pref-group-label">المجالات المفضلة للمنح</div>
        <div class="pref-pills-wrap" id="scholarshipFieldsWrap"></div>
      </div>

      <div class="scholarship-pref-group">
        <div class="pref-group-label">الدول / المناطق المفضلة</div>
        <div class="pref-pills-wrap" id="scholarshipLocationsWrap"></div>
      </div>
    </section>

  </div>


  {{-- =====================================================
       د. شريط اعتماد وتكامل البيانات
  ====================================================== --}}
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
@if($studentNumber)
  <div class="student-id-badge">
    <span>الرقم الجامعي: <strong dir="ltr">{{ $studentNumber }}</strong></span>
  </div>
@endif    @if($maskedId)
      <div class="verify-bar-left">
        <div class="student-id-badge">
          <span>رقم هوية الطالب: <strong dir="ltr">{{ $maskedId }}</strong></span>
        </div>
      </div>
    @endif
  </section>


  {{-- =====================================================
       هـ. الفوتر
  ====================================================== --}}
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

</div>
{{-- نهاية .prof-page-root --}}

@endsection


@push('scripts')

  {{-- درج القائمة الجانبية للموبايل --}}
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay">
    <div class="mobile-drawer-container">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">القائمة والخدمات</span>
        <button type="button" class="btn-close-drawer" id="btnCloseMobileDrawer" aria-label="إغلاق القائمة">✕</button>
      </div>
      <div class="mobile-drawer-body sidebar" id="mobileDrawerBody"></div>
    </div>
  </div>

  {{-- Toast --}}
  <div class="prof-toast" id="profToast">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
    <span id="toastMessage">تم تنفيذ الإجراء بنجاح!</span>
  </div>


  {{-- ================= النوافذ المنبثقة ================= --}}

  {{-- إضافة / تعديل خبرة --}}
  <div class="prof-modal-backdrop" id="modalExperience">
    <div class="prof-modal">
      <div class="prof-modal-head">
        <h3 class="prof-modal-title" id="expModalTitle">إضافة خبرة مهنية جديدة</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalExperience">&times;</button>
      </div>
      <form id="formExp" autocomplete="off">
        <input type="hidden" id="expEditId" value="">
        <div class="prof-modal-body">
          <div class="prof-field-group">
            <label class="prof-field-label" for="expTitle">المسمى الوظيفي / التدريبي</label>
            <input type="text" class="prof-field-input" id="expTitle" maxlength="120" required>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="expType">نوع الخبرة / البرنامج</label>
<select class="prof-field-input" id="expType" required>
  <option value="" disabled selected>اختر النوع</option>
  <option value="full_time">دوام كامل</option>
  <option value="part_time">دوام جزئي</option>
  <option value="internship">تدريب</option>
  <option value="freelance">عمل حر</option>
  <option value="volunteer">تطوع</option>
  <option value="training">دورة تدريبية</option>
  <option value="other">أخرى</option>
</select>          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="expCompany">اسم الشركة أو المؤسسة</label>
            <input type="text" class="prof-field-input" id="expCompany" maxlength="120" required>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="expStart">تاريخ البداية</label>
            <input type="date" class="prof-field-input" id="expStart" required>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="expEnd">تاريخ النهاية</label>
            <input type="date" class="prof-field-input" id="expEnd">
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label"><input type="checkbox" id="expCurrent"> ما زلت أعمل هنا حالياً</label>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="expDesc">الوصف والمهام المنجزة</label>
            <textarea class="prof-field-input" id="expDesc" rows="3" maxlength="600" required></textarea>
          </div>
        </div>
        <div class="prof-modal-foot">
          <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalExperience">إلغاء</button>
          <button type="submit" class="prof-btn prof-btn-primary" id="expSubmitBtn">إضافة الخبرة</button>
        </div>
      </form>
    </div>
  </div>

  {{-- إضافة مشروع --}}
  <div class="prof-modal-backdrop" id="modalProject">
    <div class="prof-modal">
      <div class="prof-modal-head">
        <h3 class="prof-modal-title">إضافة مشروع جديد</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalProject">&times;</button>
      </div>
      <form id="formProject" autocomplete="off">
        <div class="prof-modal-body">
          <div class="prof-field-group">
            <label class="prof-field-label" for="projTitle">عنوان المشروع</label>
            <input type="text" class="prof-field-input" id="projTitle" maxlength="120" required>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="projRole">دورك في المشروع</label>
            <input type="text" class="prof-field-input" id="projRole" maxlength="100" placeholder="مثال: مطوّر Backend">
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="projDesc">نبذة عن المشروع</label>
            <textarea class="prof-field-input" id="projDesc" rows="3" maxlength="600" required></textarea>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="projTech">التقنيات المستخدمة (مفصولة بفواصل)</label>
            <input type="text" class="prof-field-input" id="projTech" placeholder="Python, FastAPI, Docker">
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="projLink">رابط المستودع أو المعاينة</label>
            <input type="url" class="prof-field-input" id="projLink" placeholder="https://github.com/..." dir="ltr">
          </div>
        </div>
        <div class="prof-modal-foot">
          <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalProject">إلغاء</button>
          <button type="submit" class="prof-btn prof-btn-primary">إضافة المشروع</button>
        </div>
      </form>
    </div>
  </div>

  {{-- معاينة مشروع --}}
  <div class="prof-modal-backdrop" id="modalProjectPreview">
    <div class="prof-modal prof-modal-lg">
      <div class="prof-modal-head">
        <h3 class="prof-modal-title" id="projPreviewTitle">تفاصيل المشروع</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalProjectPreview">&times;</button>
      </div>
      <div class="prof-modal-body modal-body-stack">
        <div class="proj-preview-status-strip">
          <span class="project-category-badge cat-mint" id="projPreviewCategory"></span>
        </div>

        <div class="proj-preview-block">
          <div class="proj-preview-block-title"><span>نظرة عامة على المشروع</span></div>
          <p class="proj-preview-text" id="projPreviewDesc"></p>
        </div>

        <div class="proj-preview-block">
          <div class="proj-preview-block-title"><span>التقنيات والأدوات المستخدمة</span></div>
          <div class="project-tech-tags-wrap mt-6" id="projPreviewTechs"></div>
        </div>
      </div>
      <div class="prof-modal-foot modal-foot-light">
        <a href="#" class="prof-btn prof-btn-primary is-hidden" id="projPreviewLink" target="_blank" rel="noopener noreferrer">
          <span>فتح رابط المشروع</span>
        </a>
        <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalProjectPreview">إغلاق</button>
      </div>
    </div>
  </div>

  {{-- إضافة لغة --}}
  <div class="prof-modal-backdrop" id="modalLanguage">
    <div class="prof-modal">
      <div class="prof-modal-head">
        <h3 class="prof-modal-title">إضافة لغة جديدة</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalLanguage">&times;</button>
      </div>
      <form id="formLanguage" autocomplete="off">
        <div class="prof-modal-body">
          <div class="prof-field-group">
            <label class="prof-field-label" for="langName">اسم اللغة</label>
            <input type="text" class="prof-field-input" id="langName" maxlength="40" required>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="langLevel">مستوى الإتقان والتصنيف</label>
            <input type="text" class="prof-field-input" id="langLevel" maxlength="40" placeholder="مثال: متوسط B1" required>
          </div>
        </div>
        <div class="prof-modal-foot">
          <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalLanguage">إلغاء</button>
          <button type="submit" class="prof-btn prof-btn-primary">إضافة اللغة</button>
        </div>
      </form>
    </div>
  </div>

  {{-- إضافة موقع --}}
  <div class="prof-modal-backdrop" id="modalLocation">
    <div class="prof-modal">
      <div class="prof-modal-head">
        <h3 class="prof-modal-title">إضافة موقع جغرافي مفضل</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalLocation">&times;</button>
      </div>
      <form id="formLocation" autocomplete="off">
        <div class="prof-modal-body">
          <div class="prof-field-group">
            <label class="prof-field-label" for="locCountry">الدولة</label>
            <input type="text" class="prof-field-input" id="locCountry" maxlength="80" required>
          </div>
          <div class="prof-field-group">
            <label class="prof-field-label" for="locCity">المدينة (اختياري)</label>
            <input type="text" class="prof-field-input" id="locCity" maxlength="80">
          </div>
        </div>
        <div class="prof-modal-foot">
          <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalLocation">إلغاء</button>
          <button type="submit" class="prof-btn prof-btn-primary">إضافة الموقع</button>
        </div>
      </form>
    </div>
  </div>

  {{-- إضافة هدف مهني --}}
  <div class="prof-modal-backdrop" id="modalTarget">
    <div class="prof-modal">
      <div class="prof-modal-head">
        <h3 class="prof-modal-title">إضافة هدف مهني مستهدف</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalTarget">&times;</button>
      </div>
      <form id="formTarget" autocomplete="off">
        <div class="prof-modal-body">
          <div class="prof-field-group">
            <label class="prof-field-label" for="targetName">المسمى الوظيفي المستهدف</label>
            <input type="text" class="prof-field-input" id="targetName" maxlength="120" list="targetRolesDatalist" placeholder="ابدأ الكتابة واختر من القائمة" required>
            <datalist id="targetRolesDatalist"></datalist>
          </div>

          <div class="prof-field-group">
            <span class="suggest-label">اقتراحات (انقر للاختيار):</span>
            <div class="pref-pills-wrap pill-gap" id="targetSuggestions"></div>
          </div>
        </div>
        <div class="prof-modal-foot">
          <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalTarget">إلغاء</button>
          <button type="submit" class="prof-btn prof-btn-primary">إضافة إلى الملف</button>
        </div>
      </form>
    </div>
  </div>

  {{-- تعديل تفضيلات المنح --}}
  <div class="prof-modal-backdrop" id="modalScholarship">
    <div class="prof-modal prof-modal-md">
      <div class="prof-modal-head">
        <h3 class="prof-modal-title">تعديل تفضيلات المنح الدراسية</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalScholarship">&times;</button>
      </div>
      <form id="formScholarship" autocomplete="off">
        <div class="prof-modal-body modal-body-stack">

          <div class="prof-field-group">
            <span class="prof-field-label">مستوى الدراسة المستهدف للمنح</span>
            <div class="pref-pills-wrap pill-gap mt-4" id="modalDegreeWrap"></div>
          </div>

          <div class="prof-field-group">
            <span class="prof-field-label">المجالات المفضلة للمنح</span>
            <div class="pref-pills-wrap pill-gap mb-8" id="modalFieldsWrap"></div>

            <div class="pref-add-inline-row">
              <input type="text" class="prof-field-input flex-1" id="inpNewField" maxlength="60" placeholder="أدخل مجالاً جديداً">
              <button type="button" class="prof-btn prof-btn-primary btn-inline-add" data-action="draft-add-field-input">+ إضافة</button>
            </div>

            <div class="mt-8">
              <span class="suggest-label">اقتراحات سريعة:</span>
              <div class="pref-pills-wrap pill-gap-sm mt-4">
                @foreach(['الذكاء الاصطناعي', 'علم البيانات', 'علوم الحاسوب', 'هندسة البرمجيات', 'الأمن السيبراني', 'الأنظمة المدمجة'] as $f)
                  <button type="button" class="suggestion-pill-btn" data-action="draft-add-field" data-value="{{ $f }}">+ {{ $f }}</button>
                @endforeach
              </div>
            </div>
          </div>

          <div class="prof-field-group">
            <span class="prof-field-label">الدول والمناطق الجغرافية المفضلة</span>
            <div class="pref-pills-wrap pill-gap mb-8" id="modalLocsWrap"></div>

            <div class="pref-add-inline-row">
              <input type="text" class="prof-field-input flex-1" id="inpNewLoc" maxlength="60" placeholder="أدخل دولة أو منطقة">
              <button type="button" class="prof-btn prof-btn-primary btn-inline-add" data-action="draft-add-loc-input">+ إضافة</button>
            </div>

            <div class="mt-8">
              <span class="suggest-label">اقتراحات شائعة:</span>
              <div class="pref-pills-wrap pill-gap-sm mt-4">
                @foreach(['فلسطين', 'تركيا', 'أوروبا / بريطانيا', 'ألمانيا', 'كندا / أمريكا', 'عن بُعد / برامج دولية'] as $l)
                  <button type="button" class="suggestion-pill-btn" data-action="draft-add-loc" data-value="{{ $l }}">+ {{ $l }}</button>
                @endforeach
              </div>
            </div>
          </div>

        </div>
        <div class="prof-modal-foot">
          <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalScholarship">إلغاء</button>
          <button type="submit" class="prof-btn prof-btn-primary">حفظ تفضيلات المنح</button>
        </div>
      </form>
    </div>
  </div>

  {{-- معاينة السيرة الذاتية --}}
  <div class="prof-modal-backdrop" id="modalCv">
    <div class="prof-modal prof-modal-xl">
      <div class="prof-modal-head modal-head-between">
        <h3 class="prof-modal-title modal-title-flush">معاينة السيرة الذاتية</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalCv">&times;</button>
      </div>
      <div class="prof-modal-body modal-body-cv">
        <div id="cvPreviewPaper" class="cv-document-paper"></div>
      </div>
      <div class="prof-modal-foot modal-foot-white">
        <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalCv">إغلاق</button>
        <button type="button" class="prof-btn prof-btn-primary" data-action="print-cv">
          <span>طباعة / حفظ PDF</span>
        </button>
      </div>
    </div>
  </div>

  {{-- تأكيد الحذف --}}
  <div class="prof-modal-backdrop" id="modalConfirm">
    <div class="prof-modal prof-modal-sm">
      <div class="prof-modal-head modal-head-danger">
        <h3 class="prof-modal-title modal-title-flush" id="confirmTitle">تأكيد الحذف</h3>
        <button type="button" class="prof-modal-close" data-action="close-modal" data-target="modalConfirm">&times;</button>
      </div>
      <div class="prof-modal-body modal-body-pad">
        <p class="confirm-message" id="confirmMessage"></p>
      </div>
      <div class="prof-modal-foot modal-foot-light">
        <button type="button" class="prof-btn prof-btn-outline" data-action="close-modal" data-target="modalConfirm">إلغاء</button>
        <button type="button" class="prof-btn btn-danger" id="btnConfirmAction">تأكيد الحذف</button>
      </div>
    </div>
  </div>


{{-- بيانات البروفايل من قاعدة البيانات + روابط الـ API --}}
<script>
  window.PROFILE_DATA = @json($profileData);
  window.PROFILE_ROUTES = {
    experience: { store: "{{ route('student.pd.experiences.store') }}", item: "{{ route('student.pd.experiences.update', '__ID__') }}" },
    project:    { store: "{{ route('student.pd.projects.store') }}",    item: "{{ route('student.pd.projects.destroy', '__ID__') }}" },
    language:   { store: "{{ route('student.pd.languages.store') }}",   item: "{{ route('student.pd.languages.destroy', '__ID__') }}" },
    location:   { store: "{{ route('student.pd.locations.store') }}",   item: "{{ route('student.pd.locations.destroy', '__ID__') }}" },
    target:     { store: "{{ route('student.pd.goals.store') }}",       item: "{{ route('student.pd.goals.destroy', '__ID__') }}" },
    work:       "{{ route('student.pd.work.update') }}",
    scholarship:"{{ route('student.pd.scholarship.update') }}"
  };
</script>

<script>
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* ------------------------------------------------------------------
       Helpers
    ------------------------------------------------------------------ */
    const $ = (id) => document.getElementById(id);

    const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    const emptyNote = (msg) => '<p class="prof-empty-note">' + esc(msg) + '</p>';
    const R = window.PROFILE_ROUTES;
    const itemUrl = (tpl, id) => tpl.replace('__ID__', encodeURIComponent(id));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    /* كل عمليات الحفظ تمر من هنا؛ أي فشل يرمي خطأ ولا تظهر رسالة نجاح */
    async function api(method, url, body) {
      const res = await fetch(url, {
        method: method,
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf || ''
        },
        body: body === undefined ? undefined : JSON.stringify(body)
      });

      let data = {};
      try { data = await res.json(); } catch (e) { /* not json */ }

      if (!res.ok || data.success === false) {
        let msg = data.message || 'تعذر الحفظ (رمز الخطأ ' + res.status + ')';
        if (data.errors) {
          const first = Object.values(data.errors)[0];
          if (first && first[0]) msg = first[0];
        }
        throw new Error(msg);
      }
      return data;
    }

    async function guarded(btn, fn) {
      if (btn) btn.disabled = true;
      try { await fn(); }
      catch (err) { showToast(err.message || 'تعذر الحفظ'); }
      finally { if (btn) btn.disabled = false; }
    }

    /* ------------------------------------------------------------------
       Toast
    ------------------------------------------------------------------ */
    let toastTimer;

    function showToast(msg) {
      const toast = $('profToast');
      const text = $('toastMessage');
      if (!toast || !text) return;

      text.textContent = msg;
      toast.classList.add('show');

      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 3500);
    }

    window.showToast = showToast;

    /* ------------------------------------------------------------------
       Modals
    ------------------------------------------------------------------ */
    function openModal(id) {
      const m = $(id);
      if (!m) return;
      m.classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
      const m = $(id);
      if (m) m.classList.remove('open');
      if (!document.querySelector('.prof-modal-backdrop.open')) {
        document.body.style.overflow = '';
      }
    }

    document.querySelectorAll('.prof-modal-backdrop').forEach(function (backdrop) {
      backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) closeModal(backdrop.id);
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      document.querySelectorAll('.prof-modal-backdrop.open').forEach(function (m) { closeModal(m.id); });
    });

    /* تأكيد الحذف */
    let pendingConfirm = null;

    function askDelete(title, message, onConfirm) {
      $('confirmTitle').textContent = title;
      $('confirmMessage').textContent = message;
      pendingConfirm = onConfirm;
      openModal('modalConfirm');
    }

    $('btnConfirmAction').addEventListener('click', function () {
      const fn = pendingConfirm;
      pendingConfirm = null;
      closeModal('modalConfirm');
      if (typeof fn === 'function') fn();
    });

    /* ------------------------------------------------------------------
       Avatar fallback
    ------------------------------------------------------------------ */
    const avatarImg = $('studentAvatarImg');
    const avatarInitials = $('profAvatarInitials');

    function showAvatarFallback() {
      if (avatarImg) avatarImg.classList.add('is-hidden');
      if (avatarInitials) avatarInitials.classList.remove('is-hidden');
    }

    if (avatarImg) {
      avatarImg.addEventListener('error', showAvatarFallback);
      if (avatarImg.complete && avatarImg.naturalWidth === 0) showAvatarFallback();
    }

    /* ------------------------------------------------------------------
       Mobile drawer
    ------------------------------------------------------------------ */
    const drawerOverlay = $('mobileDrawerOverlay');
    const drawerBody = $('mobileDrawerBody');
    const desktopSidebar = document.querySelector('aside.sidebar');

    if (desktopSidebar && drawerBody) drawerBody.innerHTML = desktopSidebar.innerHTML;

    function openDrawer() {
      if (drawerOverlay) drawerOverlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
      if (drawerOverlay) drawerOverlay.classList.remove('active');
      document.body.style.overflow = '';
    }

    if ($('btnOpenMobileDrawer')) $('btnOpenMobileDrawer').addEventListener('click', openDrawer);
    if ($('btnCloseMobileDrawer')) $('btnCloseMobileDrawer').addEventListener('click', closeDrawer);

    if (drawerOverlay) {
      drawerOverlay.addEventListener('click', function (e) {
        if (e.target === drawerOverlay) closeDrawer();
      });
    }

    /* ------------------------------------------------------------------
       State (من قاعدة البيانات فقط)
    ------------------------------------------------------------------ */
    const WORK_TYPES = [
      { key: 'remote', label: 'عن بُعد - Remote' },
      { key: 'hybrid', label: 'هجين - Hybrid' },
      { key: 'onsite', label: 'حضوري - On-site' }
    ];
    const EMP_TYPES = [
      { key: 'full_time',  label: 'دوام كامل - Full-time' },
      { key: 'internship', label: 'تدريب - Internship' },
      { key: 'part_time',  label: 'دوام جزئي - Part-time' }
    ];
    const DEGREES = ['بكالوريوس - Bachelor', 'ماجستير - Master', 'دكتوراه - PhD', 'أبحاث وزمالات'];
const EXP_TYPE_LABELS = {
  full_time: 'دوام كامل', part_time: 'دوام جزئي', internship: 'تدريب',
  freelance: 'عمل حر', volunteer: 'تطوع', training: 'دورة تدريبية', other: 'أخرى'
};
const expTypeLabel = (k) => EXP_TYPE_LABELS[k] || k || '';
    const DB = window.PROFILE_DATA || {};
    const TARGET_SUGGESTIONS = (DB.jobRoles || []).slice(0, 10);

    const state = {
      experiences: DB.experiences || [],
      projects:    DB.projects    || [],
      languages:   DB.languages   || [],
      locations:   DB.locations   || [],
      targets:     DB.targets     || [],
      work:        DB.work        || { type: [], employment: [] },
      scholarship: DB.scholarship || { degree: '', fields: [], locations: [] }
    };

    const sameId = (a, b) => String(a) === String(b);

    /* ------------------------------------------------------------------
       الخبرات
    ------------------------------------------------------------------ */
    const ICON_EDIT = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>';
    const ICON_TRASH = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>';

    function renderExperiences() {
      const box = $('experiencesList');
      if (!box) return;

      if (!state.experiences.length) {
        box.innerHTML = emptyNote('لم تُضف أي خبرات بعد.');
        return;
      }

      box.innerHTML = state.experiences.map(function (x) {
        return '' +
          '<div class="experience-card-item">' +
            '<div class="experience-header-row">' +
              '<div class="experience-title-area">' +
                '<div class="exp-title-row">' +
                  '<span class="exp-job-title">' + esc(x.title) + '</span>' +
                  (x.type ? '<span class="exp-type-tag tag-cyan-exp">' + esc(x.type) + '</span>' : '') +
                '</div>' +
                '<span class="exp-company-name">' + esc(x.company) + '</span>' +
              '</div>' +
              '<div class="experience-actions-side">' +
                '<span class="exp-date-pill">' + esc(x.period) + '</span>' +
                '<button type="button" class="btn-icon-action" title="تعديل" data-action="edit-exp" data-id="' + esc(x.id) + '">' + ICON_EDIT + '</button>' +
                '<button type="button" class="btn-icon-action delete" title="حذف" data-action="delete-exp" data-id="' + esc(x.id) + '">' + ICON_TRASH + '</button>' +
              '</div>' +
            '</div>' +
            '<p class="experience-desc-text">' + esc(x.desc) + '</p>' +
          '</div>';
      }).join('');
    }

    function syncExpCurrent() {
      const cur = $('expCurrent').checked;
      $('expEnd').disabled = cur;
      if (cur) $('expEnd').value = '';
    }

    $('expCurrent').addEventListener('change', syncExpCurrent);

    function openExpModal(item) {
      $('formExp').reset();
      $('expEditId').value = item ? item.id : '';
      $('expModalTitle').textContent = item ? 'تعديل الخبرة المهنية' : 'إضافة خبرة مهنية جديدة';
      $('expSubmitBtn').textContent = item ? 'حفظ التعديلات' : 'إضافة الخبرة';

      if (item) {
        $('expTitle').value = item.title || '';
        $('expType').value = item.type || '';
        $('expCompany').value = item.company || '';
        $('expStart').value = item.start || '';
        $('expEnd').value = item.end || '';
        $('expCurrent').checked = !!item.current;
        $('expDesc').value = item.desc || '';
      }

      syncExpCurrent();
      openModal('modalExperience');
    }

    $('formExp').addEventListener('submit', function (e) {
      e.preventDefault();

      const body = {
        title: $('expTitle').value.trim(),
        type: $('expType').value.trim() || null,
        company: $('expCompany').value.trim(),
        start_date: $('expStart').value,
        is_current: $('expCurrent').checked,
        end_date: $('expEnd').value || null,
        description: $('expDesc').value.trim()
      };

      const editId = $('expEditId').value;

      guarded($('expSubmitBtn'), async function () {
        if (editId) {
          const res = await api('PUT', itemUrl(R.experience.item, editId), body);
          const i = state.experiences.findIndex(function (x) { return sameId(x.id, editId); });
          if (i !== -1) state.experiences[i] = res.item;
          showToast('تم تحديث الخبرة بنجاح!');
        } else {
          const res = await api('POST', R.experience.store, body);
          state.experiences.unshift(res.item);
          showToast('تمت إضافة الخبرة بنجاح!');
        }
        renderExperiences();
        closeModal('modalExperience');
      });
    });

    /* ------------------------------------------------------------------
       المشاريع
    ------------------------------------------------------------------ */
    function renderProjects() {
      const box = $('projectsGrid');
      if (!box) return;

      if (!state.projects.length) {
        box.innerHTML = emptyNote('لم تُضف أي مشاريع بعد.');
        return;
      }

      box.innerHTML = state.projects.map(function (p) {
        const techs = (p.techs || []).map(function (t) {
          return '<span class="tech-tag-pill">' + esc(t) + '</span>';
        }).join(' ');

        return '' +
          '<div class="project-box-card">' +
            '<div class="project-card-top">' +
              '<span class="project-category-badge cat-mint">' + esc(p.role || 'مشروع تخصصي') + '</span>' +
              '<button type="button" class="btn-icon-action delete" title="حذف" data-action="delete-project" data-id="' + esc(p.id) + '">' + ICON_TRASH + '</button>' +
            '</div>' +
            '<h3 class="project-card-title">' + esc(p.title) + '</h3>' +
            '<p class="project-card-desc">' + esc(p.desc) + '</p>' +
            '<div class="project-tech-tags-wrap">' + techs + '</div>' +
            '<div class="project-card-footer">' +
              '<span class="project-status-text">مشروع</span>' +
              '<button type="button" class="project-footer-link" data-action="preview-project" data-id="' + esc(p.id) + '">' +
                '<span>عرض التفاصيل</span>' +
              '</button>' +
            '</div>' +
          '</div>';
      }).join('');
    }

    $('formProject').addEventListener('submit', function (e) {
      e.preventDefault();

      const body = {
        title: $('projTitle').value.trim(),
        role: $('projRole').value.trim() || null,
        description: $('projDesc').value.trim(),
        techs: $('projTech').value.split(',').map(function (t) { return t.trim(); }).filter(Boolean),
        link: $('projLink').value.trim() || null
      };

      guarded(e.submitter, async function () {
        const res = await api('POST', R.project.store, body);
        state.projects.unshift(res.item);
        renderProjects();
        closeModal('modalProject');

        if (res.skipped_techs && res.skipped_techs.length) {
          showToast('تم حفظ المشروع، لكن تعذر ربط التقنيات: ' + res.skipped_techs.join('، '));
        } else {
          showToast('تمت إضافة المشروع بنجاح!');
        }
      });
    });

    function previewProject(id) {
      const p = state.projects.find(function (x) { return sameId(x.id, id); });
      if (!p) return;

      $('projPreviewTitle').textContent = p.title;
      $('projPreviewCategory').textContent = p.role || 'مشروع تخصصي';
      $('projPreviewDesc').textContent = p.desc;
      $('projPreviewTechs').innerHTML = (p.techs || []).map(function (t) {
        return '<span class="tech-tag-pill">' + esc(t) + '</span>';
      }).join(' ');

      const link = $('projPreviewLink');
      if (p.link && /^https?:\/\//i.test(p.link)) {
        link.href = p.link;
        link.classList.remove('is-hidden');
      } else {
        link.classList.add('is-hidden');
      }

      openModal('modalProjectPreview');
    }

    /* ------------------------------------------------------------------
       اللغات
    ------------------------------------------------------------------ */
    function applyWidths() {
      document.querySelectorAll('[data-width]').forEach(function (el) {
        el.style.width = el.dataset.width + '%';
      });
    }

    function renderLanguages() {
      const box = $('languagesList');
      if (!box) return;

      if (!state.languages.length) {
        box.innerHTML = emptyNote('لم تُضف أي لغات بعد.');
        return;
      }

      box.innerHTML = state.languages.map(function (l) {
        return '' +
          '<div class="language-stat-box">' +
            '<div class="lang-stat-header">' +
              '<span class="lang-stat-name">' + esc(l.name) + '</span>' +
              '<span class="lang-stat-badge cyan">' + esc(l.level) + '</span>' +
              '<button type="button" class="chip-del-btn" title="حذف" data-action="remove-language" data-id="' + esc(l.id) + '">&times;</button>' +
            '</div>' +
            '<div class="lang-progress-track">' +
              '<div class="lang-progress-fill cyan" data-width="' + esc(l.pct) + '"></div>' +
            '</div>' +
          '</div>';
      }).join('');

      applyWidths();
    }

    $('formLanguage').addEventListener('submit', function (e) {
      e.preventDefault();

      const body = { name: $('langName').value.trim(), level: $('langLevel').value.trim() };

      guarded(e.submitter, async function () {
        const res = await api('POST', R.language.store, body);
        state.languages.push(res.item);
        renderLanguages();
        closeModal('modalLanguage');
        showToast('تمت إضافة اللغة بنجاح!');
      });
    });

    /* ------------------------------------------------------------------
       تفضيلات العمل
    ------------------------------------------------------------------ */
    function renderWork() {
      [
        ['workTypePills', 'type', WORK_TYPES, 'blue'],
        ['employmentTypePills', 'employment', EMP_TYPES, 'cyan']
      ].forEach(function (cfg) {
        const box = $(cfg[0]);
        if (!box) return;

        box.innerHTML = cfg[2].map(function (opt) {
          const on = state.work[cfg[1]].indexOf(opt.key) !== -1;
          return '<span class="work-pill-item ' + (on ? 'active-' + cfg[3] : 'inactive') + '"' +
                 ' data-action="toggle-work" data-key="' + cfg[1] + '" data-value="' + esc(opt.key) + '">' +
                 esc(opt.label) + (on ? ' ✓' : '') + '</span>';
        }).join('');
      });
    }

    let workBusy = false;

    async function toggleWork(key, value) {
      if (workBusy) return;
      workBusy = true;

      const next = { type: state.work.type.slice(), employment: state.work.employment.slice() };
      const i = next[key].indexOf(value);
      if (i === -1) next[key].push(value); else next[key].splice(i, 1);

      try {
        const res = await api('PUT', R.work, next);
        state.work = res.work;
        renderWork();
      } catch (err) {
        showToast(err.message || 'تعذر الحفظ');
      } finally {
        workBusy = false;
      }
    }

    /* ------------------------------------------------------------------
       المواقع المفضلة
    ------------------------------------------------------------------ */
    function renderLocations() {
      const box = $('locationsCloud');
      if (!box) return;

      if (!state.locations.length) {
        box.innerHTML = emptyNote('لم تُضف مواقع مفضلة بعد.');
        return;
      }

      box.innerHTML = state.locations.map(function (l) {
        return '<span class="location-cloud-pill default-pill">' + esc(l.name) +
               ' <button type="button" class="chip-del-btn" title="حذف" data-action="remove-location" data-id="' + esc(l.id) + '">&times;</button>' +
               '</span>';
      }).join('');
    }

    $('formLocation').addEventListener('submit', function (e) {
      e.preventDefault();

      const body = { country: $('locCountry').value.trim(), city: $('locCity').value.trim() || null };

      guarded(e.submitter, async function () {
        const res = await api('POST', R.location.store, body);
        state.locations.push(res.item);
        renderLocations();
        closeModal('modalLocation');
        showToast('تمت إضافة الموقع بنجاح!');
      });
    });

    /* ------------------------------------------------------------------
       الأهداف المهنية (من جدول job_roles)
    ------------------------------------------------------------------ */
    function renderTargets() {
      const box = $('targetRolesList');
      if (!box) return;

      if (!state.targets.length) {
        box.innerHTML = emptyNote('لم تُضف أهدافاً مهنية بعد.');
        return;
      }

      box.innerHTML = state.targets.map(function (t) {
        return '<span class="target-role-pill">' + esc(t.name) +
               ' <button type="button" class="pill-del-btn" title="حذف" data-action="remove-target" data-id="' + esc(t.id) + '">&times;</button></span>';
      }).join('');
    }

    function renderTargetSuggestions() {
      const box = $('targetSuggestions');
      if (box) {
        box.innerHTML = TARGET_SUGGESTIONS.map(function (t) {
          return '<button type="button" class="suggestion-pill-btn" data-action="pick-target" data-value="' + esc(t) + '">+ ' + esc(t) + '</button>';
        }).join('');
      }

      const list = $('targetRolesDatalist');
      if (list) {
        list.innerHTML = (DB.jobRoles || []).map(function (t) { return '<option value="' + esc(t) + '"></option>'; }).join('');
      }
    }

    $('formTarget').addEventListener('submit', function (e) {
      e.preventDefault();

      const name = $('targetName').value.trim();
      if (!name) return;

      guarded(e.submitter, async function () {
        const res = await api('POST', R.target.store, { name: name });
        state.targets.push(res.item);
        renderTargets();
        closeModal('modalTarget');
        showToast('تمت إضافة الهدف المهني.');
      });
    });

    /* ------------------------------------------------------------------
       تفضيلات المنح
    ------------------------------------------------------------------ */
    let draft = null;

    function degreePills(current, action) {
      return DEGREES.map(function (d) {
        const on = current === d;
        return '<button type="button" class="pref-pill-btn' + (on ? ' active-blue' : '') + '"' +
               ' data-action="' + action + '" data-value="' + esc(d) + '">' +
               esc(d) + (on ? ' (محدد) ✓' : '') + '</button>';
      }).join('');
    }

    function chips(list, cls, removeAction) {
      if (!list.length) return emptyNote('لا يوجد عناصر محددة.');
      return list.map(function (v) {
        return '<span class="' + cls + '">' + esc(v) +
               ' <button type="button" class="chip-del-btn" title="إزالة" data-action="' + removeAction + '" data-value="' + esc(v) + '">&times;</button></span>';
      }).join('');
    }

    function renderScholarship() {
      const s = state.scholarship;
      if ($('degreeLevelsWrap')) $('degreeLevelsWrap').innerHTML = degreePills(s.degree, 'toggle-degree');
      if ($('scholarshipFieldsWrap')) $('scholarshipFieldsWrap').innerHTML = chips(s.fields, 'pref-pill-cyan', 'remove-field');
      if ($('scholarshipLocationsWrap')) $('scholarshipLocationsWrap').innerHTML = chips(s.locations, 'pref-pill-location', 'remove-sloc');
    }

    function renderDraft() {
      $('modalDegreeWrap').innerHTML = degreePills(draft.degree, 'draft-degree');
      $('modalFieldsWrap').innerHTML = chips(draft.fields, 'pref-pill-cyan', 'draft-remove-field');
      $('modalLocsWrap').innerHTML = chips(draft.locations, 'pref-pill-location', 'draft-remove-loc');
    }

    function draftAdd(list, value) {
      const v = (value || '').trim();
      if (!v) return;
      if (list.indexOf(v) !== -1) { showToast('مضاف مسبقاً.'); return; }
      list.push(v);
      renderDraft();
    }

    function removeFrom(list, value) {
      const i = list.indexOf(value);
      if (i !== -1) list.splice(i, 1);
    }

    async function saveScholarship(next, onDone) {
      try {
        const res = await api('PUT', R.scholarship, next);
        state.scholarship = res.scholarship;
        renderScholarship();
        if (onDone) onDone();
      } catch (err) {
        showToast(err.message || 'تعذر الحفظ');
      }
    }

    $('formScholarship').addEventListener('submit', function (e) {
      e.preventDefault();

      guarded(e.submitter, async function () {
        const res = await api('PUT', R.scholarship, draft);
        state.scholarship = res.scholarship;
        renderScholarship();
        closeModal('modalScholarship');
        showToast('تم حفظ تفضيلات المنح بنجاح!');
      });
    });

    /* ------------------------------------------------------------------
       معاينة السيرة الذاتية
    ------------------------------------------------------------------ */
    function text(id, fallback) {
      const el = $(id);
      return el ? el.textContent.replace(/\s+/g, ' ').trim() : (fallback || '');
    }

    function buildCv() {
      const name = text('valName');
      const track = text('studentTrack');
      const email = text('valEmail');
      const phone = text('valPhone');
      const city = text('valCity');
      const univ = text('valUniversity');
      const major = text('valMajor');
      const gpa = text('valGpa');
      const hsScore = text('valHsScore');

      const exps = state.experiences.map(function (x) {
        return '<div class="cv-paper-item">' +
          '<div class="cv-paper-item-head"><span class="cv-paper-item-title">' + esc(x.title) +
          (x.type ? ' <span class="cv-paper-badge">' + esc(x.type) + '</span>' : '') + '</span>' +
          '<span class="cv-paper-date">' + esc(x.period) + '</span></div>' +
          '<div class="cv-paper-item-sub">' + esc(x.company) + '</div>' +
          '<p class="cv-paper-desc">' + esc(x.desc) + '</p></div>';
      }).join('') || '<p class="cv-paper-empty">لا توجد خبرات مسجلة حالياً.</p>';

      const projs = state.projects.map(function (p) {
        return '<div class="cv-paper-item">' +
          '<div class="cv-paper-item-head"><span class="cv-paper-item-title">' + esc(p.title) + '</span></div>' +
          '<p class="cv-paper-desc">' + esc(p.desc) + '</p>' +
          ((p.techs || []).length ? '<div class="cv-paper-techs">التقنيات: ' + esc(p.techs.join(' • ')) + '</div>' : '') +
          '</div>';
      }).join('');

      const skills = Array.prototype.map.call(document.querySelectorAll('#skillsCloud .skill-cloud-tag'), function (t) {
        return '<span class="cv-paper-skill-chip">' + esc(t.textContent.replace(/\s+/g, ' ').trim()) + '</span>';
      }).join(' ');

      $('cvPreviewPaper').innerHTML =
        '<div class="cv-paper-header"><div class="cv-paper-info">' +
          '<h2 class="cv-paper-name">' + esc(name) + '</h2>' +
          '<div class="cv-paper-headline">' + esc(track) + '</div>' +
          '<div class="cv-paper-contact"><span>' + esc(email) + '</span><span>' + esc(phone) + '</span><span>' + esc(city) + '</span></div>' +
        '</div></div>' +

        '<div class="cv-paper-section"><h4 class="cv-paper-sect-title">المؤهل الأكاديمي</h4>' +
          '<div class="cv-paper-item"><div class="cv-paper-item-head">' +
            '<span class="cv-paper-item-title">' + esc(major) + ' — ' + esc(univ) + '</span>' +
            '<span class="cv-paper-date">المعدل: ' + esc(gpa) + '</span></div>' +
            '<div class="cv-paper-item-sub">معدل الثانوية العامة: ' + esc(hsScore) + '</div></div></div>' +

        '<div class="cv-paper-section"><h4 class="cv-paper-sect-title">الخبرات</h4>' + exps + '</div>' +

        (projs ? '<div class="cv-paper-section"><h4 class="cv-paper-sect-title">المشاريع</h4>' + projs + '</div>' : '') +

        (skills ? '<div class="cv-paper-section"><h4 class="cv-paper-sect-title">المهارات</h4><div class="cv-paper-skills-wrap">' + skills + '</div></div>' : '');
    }

    /* ------------------------------------------------------------------
       Delegated click handler
    ------------------------------------------------------------------ */
    document.addEventListener('click', function (e) {
      const el = e.target.closest('[data-action]');
      if (!el) return;

      const action = el.dataset.action;
      const id = el.dataset.id;
      const value = el.dataset.value;

      switch (action) {

        case 'close-modal': closeModal(el.dataset.target); break;

        /* خبرات */
        case 'add-exp': openExpModal(null); break;
        case 'edit-exp':
          openExpModal(state.experiences.find(function (x) { return sameId(x.id, id); }));
          break;
        case 'delete-exp':
          askDelete('حذف الخبرة', 'هل أنت متأكد من حذف هذه الخبرة؟ لا يمكن التراجع عن هذا الإجراء.', async function () {
            try {
              await api('DELETE', itemUrl(R.experience.item, id));
              state.experiences = state.experiences.filter(function (x) { return !sameId(x.id, id); });
              renderExperiences();
              showToast('تم حذف الخبرة.');
            } catch (err) { showToast(err.message); }
          });
          break;

        /* مشاريع */
        case 'add-project': $('formProject').reset(); openModal('modalProject'); break;
        case 'preview-project': previewProject(id); break;
        case 'delete-project':
          askDelete('حذف المشروع', 'هل أنت متأكد من حذف هذا المشروع؟', async function () {
            try {
              await api('DELETE', itemUrl(R.project.item, id));
              state.projects = state.projects.filter(function (x) { return !sameId(x.id, id); });
              renderProjects();
              showToast('تم حذف المشروع.');
            } catch (err) { showToast(err.message); }
          });
          break;

        /* لغات */
        case 'add-language': $('formLanguage').reset(); openModal('modalLanguage'); break;
        case 'remove-language':
          api('DELETE', itemUrl(R.language.item, id)).then(function () {
            state.languages = state.languages.filter(function (x) { return !sameId(x.id, id); });
            renderLanguages();
            showToast('تم حذف اللغة.');
          }).catch(function (err) { showToast(err.message); });
          break;

        /* مواقع */
        case 'add-location': $('formLocation').reset(); openModal('modalLocation'); break;
        case 'remove-location':
          api('DELETE', itemUrl(R.location.item, id)).then(function () {
            state.locations = state.locations.filter(function (x) { return !sameId(x.id, id); });
            renderLocations();
            showToast('تم حذف الموقع.');
          }).catch(function (err) { showToast(err.message); });
          break;

        /* تفضيلات العمل */
        case 'toggle-work': toggleWork(el.dataset.key, value); break;

        /* أهداف */
        case 'add-target': $('formTarget').reset(); openModal('modalTarget'); $('targetName').focus(); break;
        case 'pick-target': $('targetName').value = value; $('targetName').focus(); break;
        case 'remove-target':
          api('DELETE', itemUrl(R.target.item, id)).then(function () {
            state.targets = state.targets.filter(function (x) { return !sameId(x.id, id); });
            renderTargets();
            showToast('تم حذف الهدف.');
          }).catch(function (err) { showToast(err.message); });
          break;

        /* منح - الصفحة الرئيسية (كل تغيير يُحفظ فوراً في قاعدة البيانات) */
        case 'toggle-degree': {
          const next = JSON.parse(JSON.stringify(state.scholarship));
          next.degree = next.degree === value ? '' : value;
          saveScholarship(next);
          break;
        }
        case 'remove-field': {
          const next = JSON.parse(JSON.stringify(state.scholarship));
          removeFrom(next.fields, value);
          saveScholarship(next);
          break;
        }
        case 'remove-sloc': {
          const next = JSON.parse(JSON.stringify(state.scholarship));
          removeFrom(next.locations, value);
          saveScholarship(next);
          break;
        }

        /* منح - النافذة (مسودة تُحفظ عند الضغط على حفظ) */
        case 'edit-scholarship':
          draft = JSON.parse(JSON.stringify(state.scholarship));
          renderDraft();
          openModal('modalScholarship');
          break;
        case 'draft-degree': draft.degree = draft.degree === value ? '' : value; renderDraft(); break;
        case 'draft-remove-field': removeFrom(draft.fields, value); renderDraft(); break;
        case 'draft-remove-loc': removeFrom(draft.locations, value); renderDraft(); break;
        case 'draft-add-field': draftAdd(draft.fields, value); break;
        case 'draft-add-loc': draftAdd(draft.locations, value); break;
        case 'draft-add-field-input': draftAdd(draft.fields, $('inpNewField').value); $('inpNewField').value = ''; break;
        case 'draft-add-loc-input': draftAdd(draft.locations, $('inpNewLoc').value); $('inpNewLoc').value = ''; break;

        /* السيرة الذاتية */
        case 'preview-cv': buildCv(); openModal('modalCv'); break;
        case 'print-cv': window.print(); break;
      }
    });

    /* Enter داخل حقول الإضافة السريعة لا يرسل النموذج */
    [['inpNewField', 'draft-add-field-input'], ['inpNewLoc', 'draft-add-loc-input']].forEach(function (pair) {
      const input = $(pair[0]);
      if (!input) return;
      input.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const btn = document.querySelector('[data-action="' + pair[1] + '"]');
        if (btn) btn.click();
      });
    });

    /* ------------------------------------------------------------------
       Init
    ------------------------------------------------------------------ */
    renderExperiences();
    renderProjects();
    renderLanguages();
    renderWork();
    renderLocations();
    renderTargets();
    renderTargetSuggestions();
    renderScholarship();
  });
})();
</script>

@endpush
