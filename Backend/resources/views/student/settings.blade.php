@extends('layouts.student')

@section('title', 'إعدادات الحساب والخصوصية | NextStep AI')

@push('styles')

    <link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student-settings.css') }}">

@endpush


@php
    $profile = $user->profile;

    $selectedInterestIds = $user->academicInterests
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->toArray();
@endphp


@section('content')
        {{-- ================= تنبيهات الجلسة ================= --}}
        @if(session('success'))
            <div class="session-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('password_success'))
            <div class="session-alert success">
                {{ session('password_success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="session-alert error">
                <strong>يرجى تصحيح الأخطاء التالية:</strong>

                <ul class="session-alert-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- ================= زر فتح القائمة (موبايل) ================= --}}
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
             FORM الأساسي
        ====================================================== --}}
        <form
            action="{{ route('student.settings.update') }}"
            method="POST"
            enctype="multipart/form-data"
            id="mainSettingsForm"
            class="settings-form"
        >
            @csrf
            @method('PUT')


            {{-- ================= HERO ================= --}}
            <section class="settings-hero-card">

                <div class="settings-hero-info">
                    <div class="settings-badge-title-row">
                        <h1 class="settings-title">إعدادات الحساب والخصوصية</h1>

                        <span class="verified-badge">
                            <span class="badge-dot"></span>
                            حساب موثق رسمياً
                        </span>
                    </div>

                    <p class="settings-subtitle">
                        قم بإدارة بياناتك الشخصية لتفضيلات
                        <span class="highlight-cyan">الإرشاد الذكي</span>،
                        وإعدادات أمان حسابك الجامعي بسهولة.
                    </p>
                </div>

                <div class="completion-box">
                    <div class="completion-ring-wrap">
                        <svg class="completion-ring-svg" viewBox="0 0 36 36">
                            <path
                                class="completion-ring-bg"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            />
                            <path
                                class="completion-ring-bar"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            />
                        </svg>

                        <span class="completion-value-center">90%</span>
                    </div>

                    <div class="completion-meta">
                        <span class="completion-label">اكتمال الملف</span>
                        <span class="completion-desc">جاهز للترشيح والقبول</span>
                    </div>
                </div>

            </section>


            {{-- ================= المعلومات الشخصية ================= --}}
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


                {{-- Avatar --}}
                <div class="avatar-profile-wrap">

                    <div class="avatar-box" id="avatarBox">

                        @if($profile && $profile->avatar_path)
                            <img
                                id="avatarImage"
                                src="{{ asset('storage/' . $profile->avatar_path) }}"
                                alt="صورة {{ $user->name }}"
                                class="avatar-img"
                            >
                            <span class="avatar-initials is-hidden" id="avatarInitials">
                                {{ mb_substr($user->name, 0, 2) }}
                            </span>
                        @else
                            <span class="avatar-initials" id="avatarInitials">
                                {{ mb_substr($user->name, 0, 2) }}
                            </span>
                            <img
                                id="avatarImage"
                                src=""
                                alt="صورة {{ $user->name }}"
                                class="avatar-img is-hidden"
                            >
                        @endif

                        <button type="button" class="avatar-cam-btn" id="camBtn" title="تغيير الصورة">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                        </button>

                        <input
                            type="file"
                            name="avatar"
                            id="photoInput"
                            class="visually-hidden-input"
                            accept="image/png, image/jpeg, image/webp"
                        >
                    </div>

                    <div class="avatar-details">
                        <h4 class="avatar-heading">الصورة الرمزية المعتمدة</h4>

                        <p class="avatar-desc">
                            أفضل الامتدادات للمصادقة في نظامك الأكاديمي:
                            JPG, PNG, WEBP. بحد أقصى 2MB.
                        </p>

                        <div class="avatar-actions">
                            <button type="button" class="btn-link-primary" id="changePhotoLink">
                                وضع صورة حديثة
                            </button>
                            <button type="button" class="btn-link-muted" id="removePhotoLink">
                                إزالة الصورة
                            </button>
                        </div>
                    </div>

                </div>


                {{-- Personal fields --}}
                <div class="form-grid">

                    {{-- Name --}}
                    <div class="form-group">
                        <label for="fullName">الاسم الكامل (رباعي)</label>

                        <div class="input-with-icon">
                            <input
                                type="text"
                                name="name"
                                id="fullName"
                                class="input-control"
                                value="{{ old('name', $user->name) }}"
                                required
                            >
                            <span class="input-affix">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                        </div>

                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Username --}}
                    <div class="form-group">
                        <label for="userName">اسم المستخدم / المعرّف التعريفي</label>

                        <div class="input-with-icon">
                            <input
                                type="text"
                                name="username"
                                id="userName"
                                class="input-control"
                                value="{{ old('username', $user->username) }}"
                                maxlength="100"
                            >
                            <span class="input-affix text-affix">@</span>
                        </div>

                        @error('username')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- Email --}}
                    <div class="form-group">
                        <label for="userEmail">
                            <span>البريد الإلكتروني الأساسي</span>

                            <span class="field-badge-lock">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                محمي وغير قابل للتعديل
                            </span>
                        </label>

                        <div class="input-with-icon">
                            <input
                                type="email"
                                name="email"
                                id="userEmail"
                                class="input-control input-readonly"
                                value="{{ old('email', $user->email) }}"
                                readonly
                            >
                            <span class="input-affix">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </span>
                        </div>
                    </div>


                    {{-- Phone --}}
                    <div class="form-group">
                        <label for="userPhone">رقم الهاتف (للتنبيهات وتأكيد القبول)</label>

                        <div class="input-with-icon">
                            <input
                                type="text"
                                name="phone"
                                id="userPhone"
                                class="input-control ltr-input"
                                value="{{ old('phone', $profile->phone ?? '') }}"
                            >
                            <span class="input-affix">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                            </span>
                        </div>
                    </div>


                    {{-- Birth date --}}
                    <div class="form-group">
                        <label for="birthDate">تاريخ الميلاد</label>

                        <div class="input-with-icon">
                            <input
                                type="date"
                                name="birth_date"
                                id="birthDate"
                                class="input-control"
                                value="{{ old('birth_date', optional($profile?->birth_date)->format('Y-m-d')) }}"
                            >
                            <span class="input-affix">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                            </span>
                        </div>
                    </div>


                    {{-- City --}}
                    <div class="form-group">
                        <label for="location">الدولة / المدينة</label>

                        <div class="input-with-icon">
                            <input
                                type="text"
                                name="city"
                                id="location"
                                class="input-control"
                                value="{{ old('city', $profile->city ?? '') }}"
                            >
                            <span class="input-affix">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </span>
                        </div>
                    </div>

                </div>

            </section>


            {{-- ================= المسار الأكاديمي ================= --}}
            <section class="settings-card">

                <div class="card-title-group">
                    <div class="card-title-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h2>المسار الأكاديمي والبيانات الجامعية</h2>
                </div>


                <div class="form-grid">

                    {{-- High School Branch --}}
                    <div class="form-group">
                        <label for="highSchoolBranch">
                            <span>فرع الثانوية العامة (التوجيهي)</span>
                            <span class="badge-verified-field">معتمد للقبول</span>
                        </label>

                        <div class="select-wrap">
                            <select
                                name="high_school_branch_id"
                                id="highSchoolBranch"
                                class="input-control"
                            >
                                <option value="">اختر الفرع</option>

                                @foreach($branches as $branch)
                                    <option
                                        value="{{ $branch->id }}"
                                        {{ old('high_school_branch_id', $profile->high_school_branch_id ?? '') == $branch->id ? 'selected' : '' }}
                                    >
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>

                            <span class="select-chevron">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </span>
                        </div>
                    </div>


                    {{-- High School Score --}}
                    <div class="form-group">
                        <label for="highSchoolScore">
                            <span>معدل الثانوية العامة / التوجيهي</span>
                            <span class="badge-gpa-tier tier-empty" id="gpaTierBadge">أدخل المعدل</span>
                        </label>

                        <div class="input-with-icon">
                            <input
                                type="number"
                                name="high_school_score"
                                id="highSchoolScore"
                                class="input-control ltr-input"
                                value="{{ old('high_school_score', $profile->high_school_score ?? '') }}"
                                min="0"
                                max="100"
                                step="0.1"
                                placeholder="مثال: 91.5"
                            >
                            <span class="input-affix text-affix">%</span>
                        </div>
                    </div>


                    {{-- Graduation Year --}}
                    <div class="form-group">
                        <label for="graduationYear">سنة التخرج المقدرة</label>

                        <div class="select-wrap">
                            <select
                                name="graduation_year"
                                id="graduationYear"
                                class="input-control"
                            >
                                <option value="">اختر سنة التخرج</option>

                                @for($year = now()->year + 5; $year >= 1900; $year--)
                                    <option
                                        value="{{ $year }}"
                                        {{ old('graduation_year', $profile->graduation_year ?? '') == $year ? 'selected' : '' }}
                                    >
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>

                            <span class="select-chevron">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="6 9 12 15 18 9"/>
                                </svg>
                            </span>
                        </div>
                    </div>


                    {{-- High School Name --}}
                    <div class="form-group">
                        <label for="schoolName">المدرسة الثانوية</label>

                        <div class="input-with-icon">
                            <input
                                type="text"
                                name="high_school_name"
                                id="schoolName"
                                class="input-control"
                                value="{{ old('high_school_name', $profile->high_school_name ?? '') }}"
                                maxlength="255"
                                placeholder="اسم المدرسة الثانوية"
                            >
                            <span class="input-affix">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                </svg>
                            </span>
                        </div>
                    </div>

{{-- Current Year --}}
<div class="form-group">
    <label for="currentYear">السنة الدراسية الحالية</label>

    <div class="select-wrap">
        <select name="current_year" id="currentYear" class="input-control">
            <option value="">اختر السنة</option>
            @foreach([1 => 'الأولى', 2 => 'الثانية', 3 => 'الثالثة', 4 => 'الرابعة', 5 => 'الخامسة', 6 => 'السادسة'] as $k => $label)
                <option value="{{ $k }}" {{ old('current_year', $profile->current_year ?? '') == $k ? 'selected' : '' }}>
                    السنة {{ $label }}
                </option>
            @endforeach
        </select>

        <span class="select-chevron">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </span>
    </div>
    @error('current_year') <span class="field-error">{{ $message }}</span> @enderror
</div>


{{-- Current Semester --}}
<div class="form-group">
    <label for="currentSemester">الفصل الحالي</label>

    <div class="select-wrap">
        <select name="current_semester" id="currentSemester" class="input-control">
            <option value="">اختر الفصل</option>
            @foreach([1 => 'الأول', 2 => 'الثاني', 3 => 'الصيفي'] as $k => $label)
                <option value="{{ $k }}" {{ old('current_semester', $profile->current_semester ?? '') == $k ? 'selected' : '' }}>
                    الفصل {{ $label }}
                </option>
            @endforeach
        </select>

        <span class="select-chevron">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </span>
    </div>
    @error('current_semester') <span class="field-error">{{ $message }}</span> @enderror
</div>
                    {{-- College GPA --}}
                    <div class="form-group">
                        <label for="collegeGpa">
                            <span>المعدل الجامعي GPA</span>
                            <span class="badge-optional-field">اختياري للجامعيين</span>
                        </label>

                        <div class="input-with-icon">
                            <input
                                type="number"
                                name="gpa"
                                id="collegeGpa"
                                class="input-control ltr-input"
                                value="{{ old('gpa', $profile->gpa ?? '') }}"
                                min="0"
                                max="100"
                                step="0.01"
                                placeholder="مثال: 3.85 أو 88"
                            >
                            <span class="input-affix">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 20v-6"/>
                                    <path d="M6 20V10"/>
                                    <path d="M18 20V4"/>
                                </svg>
                            </span>
                        </div>
                    </div>

                </div>


                {{-- ========== INTERESTS ========== --}}
                <div class="academic-interests-wrap">

                    <div class="interests-head">
                        <div class="interests-head-info">
                            <h4>الميول والاهتمامات التخصصية (Smart Matching Tags)</h4>
                            <p>
                                تستخدمها خوارزمية NextStep AI لمطابقة
                                التوصيات وفرص المنح والمعارض بدقة عالية.
                            </p>
                        </div>

                        <span class="interests-badge-count" id="interestsCount">
                            0 اهتمامات مفعلة
                        </span>
                    </div>

                    <div class="tags-cloud" id="tagsCloud">
@foreach($interests as $interest)
    @php $isActive = in_array((int) $interest->id, $selectedInterestIds, true); @endphp

    <button type="button"
            class="tag-chip {{ $isActive ? 'active' : '' }}"
            data-interest-id="{{ $interest->id }}"
            @if($interest->description) title="{{ $interest->description }}" @endif>
        <span>{{ $interest->name }}</span>
        <span class="tag-check">{{ $isActive ? '✓' : '+' }}</span>
    </button>
@endforeach

                    </div>

                    {{-- يتم تعبئتها ديناميكياً من الـ JS --}}
                    <div id="interestInputs"></div>

                </div>


                {{-- ========== BIO ========== --}}
                <div class="student-bio-wrap">

                    <div class="bio-header-row">
                        <label for="studentBioInput">النبذة الشخصية والأهداف الأكاديمية (Bio)</label>
                        <span class="bio-char-counter" id="bioCharCounter">0 / 2000 حرف</span>
                    </div>

                    <textarea
                        name="bio"
                        id="studentBioInput"
                        class="textarea-control"
                        rows="3"
                        maxlength="2000"
                        placeholder="اكتب نبذة مختصرة عن شغفك الدراسي، أهدافك المستقبلية..."
                    >{{ old('bio', $profile->bio ?? '') }}</textarea>

                    <span class="bio-hint">
                        تظهر هذه النبذة في ملفك التعريفي الأكاديمي
                        وتساعد مستشاري الجامعات على التعرف على طموحك.
                    </span>

                </div>

            </section>


            {{-- ================= الأمان ================= --}}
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
                    <div class="security-subcard">

                        <div>
                            <div class="password-box-head">
                                <h4 class="password-box-title">كلمة المرور الحالية</h4>
                                <span class="badge-updated">محمية</span>
                            </div>

                            <p class="security-box-desc">
                                يُنصح بتحديث كلمة المرور دورياً
                                لحماية بيانات التنسيق والقبول الجامعي.
                            </p>

                            <div class="password-dots-display">••••••••••••••</div>
                        </div>

                        <button type="button" class="btn-navy" id="openPasswordModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 2l-2 2m-1.5 1.5L12 11l-3-3 1.5-1.5 2-2M7 16l-4 4M3 20l1-1M5 22l1-1M15.5 8.5l-1.5-1.5"/>
                            </svg>
                            تغيير كلمة المرور الآن
                        </button>

                    </div>
                </div>

            </section>


            {{-- ================= الإشعارات ================= --}}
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

                {{-- هذه التفضيلات حالياً UI فقط (لا يوجد جدول لحفظها في قاعدة البيانات) --}}
                <div class="preferences-list">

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


            {{-- ================= الأزرار ================= --}}
            <div class="settings-actions-bar">

                <button type="submit" class="btn-primary-save" id="saveChangesBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    حفظ التعديلات
                </button>

                <button type="button" class="btn-secondary-cancel" id="cancelChangesBtn">
                    إلغاء التغييرات
                </button>

            </div>

        </form>


        {{-- ================= الفوتر ================= --}}
        <footer class="prof-legal-footer">
            <div class="legal-content">

                <div class="legal-right">
                    <svg class="legal-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>

                    <span>
                        منصة استشارات جامعية معتمدة من هيئة تقييم التعليم والتدريب
                        © 2026 NextStep AI • جميع الحقوق محفوظة
                    </span>
                </div>

                <div class="legal-links">
                    <a href="{{ url('/help') }}">مركز المساعدة</a>
                    <span class="sep">•</span>
                    <a href="{{ url('/privacy-policy') }}">سياسة الخصوصية</a>
                    <span class="sep">•</span>
                    <a href="{{ url('/terms') }}">شروط الاستخدام</a>
                </div>

            </div>
        </footer>




{{-- =========================================================
     MOBILE DRAWER
========================================================== --}}
<div class="mobile-drawer-overlay" id="mobileDrawerOverlay">
    <div class="mobile-drawer-container">

        <div class="mobile-drawer-header">
            <span class="mobile-drawer-title">القائمة والخدمات</span>

            <button type="button" class="btn-close-drawer" id="btnCloseMobileDrawer" aria-label="إغلاق القائمة">
                ×
            </button>
        </div>

        <div class="mobile-drawer-body sidebar" id="mobileDrawerBody"></div>

    </div>
</div>
@endsection




@push('modals')
{{-- =========================================================
     PASSWORD MODAL
========================================================== --}}
<div class="modal-overlay {{ session('password_success') ? 'active' : '' }}" id="passwordModal">
    <div class="modal-card">

        <div class="modal-header">
            <div class="modal-title-group">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <h3>تغيير كلمة المرور</h3>
            </div>

            <button type="button" class="modal-close-btn" id="closePasswordModal">×</button>
        </div>


        @if(session('password_success'))

            <div class="modal-success-screen is-visible" id="modalSuccessScreen">

                <div class="success-icon-circle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>

                <h4 class="success-title">تم تغيير كلمة المرور بنجاح!</h4>

                <p class="success-desc">تم حفظ كلمة المرور الجديدة وتأمين حسابك.</p>

                <button type="button" class="success-btn" id="finishSuccessBtn">
                    حسناً، فهمت
                </button>

            </div>

        @else

            <form
                action="{{ route('student.settings.password') }}"
                method="POST"
                id="passwordChangeForm"
                class="modal-form"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="currentPassword">كلمة المرور الحالية</label>
                    <input
                        type="password"
                        name="current_password"
                        id="currentPassword"
                        class="input-control"
                        placeholder="••••••••••••"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="newPassword">كلمة المرور الجديدة</label>
                    <input
                        type="password"
                        name="password"
                        id="newPassword"
                        class="input-control"
                        placeholder="أدخل كلمة مرور قوية"
                        minlength="6"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="confirmPassword">تأكيد كلمة المرور الجديدة</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="confirmPassword"
                        class="input-control"
                        placeholder="أعد إدخال كلمة المرور"
                        minlength="6"
                        required
                    >
                </div>

                <button type="submit" class="modal-submit-btn" id="submitPasswordBtn">
                    تحديث كلمة المرور
                </button>
            </form>

        @endif

    </div>
</div>


{{-- =========================================================
     TOAST
========================================================== --}}
<div class="toast-notification" id="toastNotification">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
        <polyline points="22 4 12 14.01 9 11.01"/>
    </svg>

    <span id="toastMessage">تم حفظ التعديلات بنجاح!</span>
</div>

@endpush

{{-- =========================================================
     SCRIPTS
========================================================== --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Helpers ---------- */

    function showToast(message) {
        const toast    = document.getElementById('toastNotification');
        const toastMsg = document.getElementById('toastMessage');

        if (!toast || !toastMsg) return;

        toastMsg.textContent = message;
        toast.classList.add('active');

        setTimeout(function () {
            toast.classList.remove('active');
        }, 3200);
    }


    /* ---------- Photo upload ---------- */

    const photoInput      = document.getElementById('photoInput');
    const camBtn          = document.getElementById('camBtn');
    const changePhotoLink = document.getElementById('changePhotoLink');
    const removePhotoLink = document.getElementById('removePhotoLink');
    const avatarImage     = document.getElementById('avatarImage');
    const avatarInitials  = document.getElementById('avatarInitials');

    function triggerPhotoUpload() {
        if (photoInput) photoInput.click();
    }

    if (camBtn) camBtn.addEventListener('click', triggerPhotoUpload);
    if (changePhotoLink) changePhotoLink.addEventListener('click', triggerPhotoUpload);

    if (photoInput) {
        photoInput.addEventListener('change', function (e) {
            const file = e.target.files && e.target.files[0];

            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('حجم الصورة كبير جداً، يرجى اختيار صورة بحجم أقل من 2 ميجابايت.');
                photoInput.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                if (avatarImage) {
                    avatarImage.src = event.target.result;
                    avatarImage.classList.remove('is-hidden');
                }

                if (avatarInitials) {
                    avatarInitials.classList.add('is-hidden');
                }
            };

            reader.readAsDataURL(file);
        });
    }

    if (removePhotoLink) {
        removePhotoLink.addEventListener('click', function () {
            if (avatarImage) {
                avatarImage.src = '';
                avatarImage.classList.add('is-hidden');
            }

            if (avatarInitials) {
                avatarInitials.classList.remove('is-hidden');
            }

            if (photoInput) photoInput.value = '';

            showToast('تمت إزالة الصورة من المعاينة. احفظ التعديلات لتأكيد التغيير.');
        });
    }


    /* ---------- Password modal ---------- */

    const passwordModal      = document.getElementById('passwordModal');
    const openPasswordModal  = document.getElementById('openPasswordModal');
    const closePasswordModal = document.getElementById('closePasswordModal');
    const finishSuccessBtn   = document.getElementById('finishSuccessBtn');

    function openModal() {
        if (passwordModal) passwordModal.classList.add('active');
    }

    function closeModal() {
        if (passwordModal) passwordModal.classList.remove('active');
    }

    if (openPasswordModal) openPasswordModal.addEventListener('click', openModal);
    if (closePasswordModal) closePasswordModal.addEventListener('click', closeModal);
    if (finishSuccessBtn) finishSuccessBtn.addEventListener('click', closeModal);

    window.addEventListener('click', function (e) {
        if (e.target === passwordModal) closeModal();
    });


    /* ---------- Main form submit ---------- */

    const mainForm       = document.getElementById('mainSettingsForm');
    const saveChangesBtn = document.getElementById('saveChangesBtn');

    if (mainForm && saveChangesBtn) {
        mainForm.addEventListener('submit', function () {
            saveChangesBtn.disabled = true;
            saveChangesBtn.textContent = 'جاري الحفظ...';
        });
    }


    /* ---------- Cancel ---------- */

    const cancelChangesBtn = document.getElementById('cancelChangesBtn');

    if (cancelChangesBtn) {
        cancelChangesBtn.addEventListener('click', function () {
            window.location.reload();
        });
    }


    /* ---------- High school score badge ---------- */

    const scoreInput = document.getElementById('highSchoolScore');
    const gpaBadge   = document.getElementById('gpaTierBadge');

    function setGpaBadge(tierClass, text) {
        gpaBadge.className = 'badge-gpa-tier ' + tierClass;
        gpaBadge.textContent = text;
    }

    function updateGpaBadge() {
        if (!scoreInput || !gpaBadge) return;

        const val = parseFloat(scoreInput.value);

        if (isNaN(val))      setGpaBadge('tier-empty', 'أدخل المعدل');
        else if (val >= 90)  setGpaBadge('tier-excellent', 'مرتبة امتياز');
        else if (val >= 80)  setGpaBadge('tier-vgood', 'جيد جداً مرتفع');
        else if (val >= 70)  setGpaBadge('tier-good', 'جيد');
        else                 setGpaBadge('tier-pass', 'مقبول');
    }

    if (scoreInput) {
        scoreInput.addEventListener('input', updateGpaBadge);
        updateGpaBadge();
    }


    /* ---------- Academic interests ---------- */

    const tagsCloud      = document.getElementById('tagsCloud');
    const interestsCount = document.getElementById('interestsCount');
    const interestInputs = document.getElementById('interestInputs');

    function rebuildInterestInputs() {
        if (!tagsCloud || !interestInputs) return;

        interestInputs.innerHTML = '';

        const selectedIds = new Set();

        tagsCloud.querySelectorAll('.tag-chip.active').forEach(function (chip) {
            const id = chip.dataset.interestId;
            if (id) selectedIds.add(id);
        });

        selectedIds.forEach(function (id) {
            const input = document.createElement('input');

            input.type  = 'hidden';
            input.name  = 'academic_interests[]';
            input.value = id;

            interestInputs.appendChild(input);
        });

        if (interestsCount) {
            interestsCount.textContent = selectedIds.size + ' اهتمامات مفعلة';
        }
    }

    if (tagsCloud) {
        tagsCloud.addEventListener('click', function (e) {
            const chip = e.target.closest('.tag-chip');

            if (!chip) return;

            /* chip بدون اهتمام فعلي في قاعدة البيانات لا يُرسل لـ Laravel */
            if (!chip.dataset.interestId) {
                showToast('هذا الاهتمام غير مرتبط حالياً ببيانات قاعدة البيانات.');
                return;
            }

            chip.classList.toggle('active');

            const checkSpan = chip.querySelector('.tag-check');

            if (checkSpan) {
                checkSpan.textContent = chip.classList.contains('active') ? '✓' : '+';
            }

            rebuildInterestInputs();
        });

        rebuildInterestInputs();
    }


    /* ---------- Bio counter ---------- */

    const bioInput   = document.getElementById('studentBioInput');
    const bioCounter = document.getElementById('bioCharCounter');

    function updateBioCounter() {
        if (!bioInput || !bioCounter) return;
        bioCounter.textContent = bioInput.value.length + ' / 2000 حرف';
    }

    if (bioInput) {
        bioInput.addEventListener('input', updateBioCounter);
        updateBioCounter();
    }


    /* ---------- Mobile drawer ---------- */

    const btnOpenMobileDrawer  = document.getElementById('btnOpenMobileDrawer');
    const btnCloseMobileDrawer = document.getElementById('btnCloseMobileDrawer');
    const mobileDrawerOverlay  = document.getElementById('mobileDrawerOverlay');
    const mobileDrawerBody     = document.getElementById('mobileDrawerBody');
  const desktopSidebar = document.querySelector('aside.sidebar');
if (desktopSidebar && mobileDrawerBody) {
    mobileDrawerBody.innerHTML = desktopSidebar.innerHTML;
}
    function openDrawer() {
        if (mobileDrawerOverlay) mobileDrawerOverlay.classList.add('active');
        document.body.classList.add('no-scroll');
    }

    function closeDrawer() {
        if (mobileDrawerOverlay) mobileDrawerOverlay.classList.remove('active');
        document.body.classList.remove('no-scroll');
    }

    if (btnOpenMobileDrawer) btnOpenMobileDrawer.addEventListener('click', openDrawer);
    if (btnCloseMobileDrawer) btnCloseMobileDrawer.addEventListener('click', closeDrawer);

    if (mobileDrawerOverlay) {
        mobileDrawerOverlay.addEventListener('click', function (e) {
            if (e.target === mobileDrawerOverlay) closeDrawer();
        });
    }


    /* ---------- Notification preferences (UI فقط) ---------- */

    ['prefScholarship', 'prefAiDaily', 'prefNewsletter'].forEach(function (id) {
        const element = document.getElementById(id);

        if (!element) return;

        element.addEventListener('change', function () {
            showToast(this.checked ? 'تم تفعيل التفضيل.' : 'تم إيقاف التفضيل.');
        });
    });


    /* ---------- فتح نافذة كلمة المرور عند وجود أخطاء ---------- */

    @if($errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation'))
        openModal();
    @endif

});
</script>
@endpush
