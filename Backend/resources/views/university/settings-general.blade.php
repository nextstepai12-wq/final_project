<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>الملف العام — الإعدادات | NextStep AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboardcss/settings-dashboard.css') }}">

    <style>
        .settings-stepper-wrapper {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 2rem;
            align-items: start;
        }

        .settings-stepper {
            background: var(--white);
            border-radius: var(--radius);
            padding: 1.5rem 1.25rem;
            box-shadow: var(--shadow);
            position: sticky;
            top: 90px;
            border: 1px solid rgba(47,107,255,0.04);
        }

        .settings-stepper h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--gray);
            margin-bottom: 1.5rem;
            padding-bottom: .75rem;
            border-bottom: 1px solid var(--gray-bg);
        }

        .settings-stepper ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: .25rem;
            padding: 0;
            margin: 0;
        }

        .stepper-item-settings {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .75rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            background: transparent;
            width: 100%;
            text-align: right;
        }

        .stepper-item-settings:hover {
            background: var(--gray-bg);
        }

        .stepper-item-settings.active {
            background: rgba(47,107,255,0.06);
        }

        .stepper-item-settings.active h4 {
            color: var(--blue);
        }

        .stepper-dot {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid var(--gray-light);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .stepper-item-settings.active .stepper-dot {
            border-color: var(--blue);
            background: var(--blue);
        }

        .stepper-item-settings.active .stepper-dot .dot-inner {
            background: white;
        }

        .dot-inner {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--gray-light);
            transition: var(--transition);
        }

        .stepper-item-settings h4 {
            font-size: .9rem;
            font-weight: 600;
            color: var(--navy);
            margin: 0;
        }

        .stepper-item-settings p {
            font-size: .75rem;
            color: var(--gray);
            margin: .1rem 0 0;
        }

        .stepper-item-settings div {
            text-align: right;
        }

        .settings-section {
            background: var(--white);
            border-radius: var(--radius);
            padding: 1.75rem 2rem;
            box-shadow: var(--shadow);
            border: 1px solid rgba(47,107,255,0.04);
        }

        .settings-section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: .75rem;
            padding-bottom: .75rem;
            border-bottom: 2px solid var(--gray-bg);
            margin-bottom: 1.5rem;
        }

        .settings-section-title svg {
            width: 22px;
            height: 22px;
            color: var(--blue);
        }

        .field-group {
            margin-bottom: 1.25rem;
        }

        .field-group:last-child {
            margin-bottom: 0;
        }

        .field-group label {
            display: block;
            font-weight: 600;
            font-size: .9rem;
            color: var(--navy);
            margin-bottom: .4rem;
        }

        .field-group input,
        .field-group select,
        .field-group textarea {
            width: 100%;
            padding: .6rem 1rem;
            border: 1px solid var(--gray-bg);
            border-radius: var(--radius-sm);
            font-family: 'Cairo', sans-serif;
            font-size: .95rem;
            background: white;
            color: var(--navy);
            transition: var(--transition);
            outline: none;
            box-sizing: border-box;
        }

        .field-group input:focus,
        .field-group select:focus,
        .field-group textarea:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(47,107,255,0.12);
        }

        .field-group textarea {
            min-height: 110px;
            resize: vertical;
        }

        .field-hint {
            font-size: .8rem;
            color: var(--gray);
            margin-top: .3rem;
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        .image-upload-box {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .image-upload-preview {
            width: 84px;
            height: 84px;
            border-radius: var(--radius-sm);
            background: var(--gray-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            border: 1px dashed var(--gray-light);
        }

        .cover-preview {
            width: 140px;
        }

        .image-upload-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-upload-preview svg {
            width: 28px;
            height: 28px;
            color: var(--gray-light);
        }

        .image-upload-actions {
            display: flex;
            gap: .5rem;
        }

        .btn-upload {
            background: rgba(47,107,255,0.08);
            color: var(--blue);
            border: none;
            padding: .5rem 1.1rem;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: .85rem;
            cursor: pointer;
            font-family: 'Cairo', sans-serif;
        }

        .btn-upload:hover {
            background: rgba(47,107,255,0.16);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            padding-top: 1.5rem;
            border-top: 1px solid var(--gray-bg);
            margin-top: 1.5rem;
        }

        .btn-save-primary {
            background: var(--blue);
            color: white;
            border: none;
            padding: .75rem 2rem;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Cairo', sans-serif;
        }

        .btn-save-primary:hover {
            background: #1a4fcc;
        }

        .btn-cancel-outline {
            background: transparent;
            color: var(--gray);
            border: 1px solid var(--gray-bg);
            padding: .75rem 2rem;
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            font-family: 'Cairo', sans-serif;
        }

        .btn-cancel-outline:hover {
            background: var(--gray-bg);
        }

        .settings-panel {
            display: none;
            animation: settingsPanelFade .25s ease;
        }

        .settings-panel.active-panel {
            display: block;
        }

        @keyframes settingsPanelFade {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #eaf8ef;
            color: #19733b;
            border: 1px solid #bce8ca;
            padding: .8rem 1rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.25rem;
            font-size: .9rem;
        }

        .alert-error {
            background: #fff0f0;
            color: #b42318;
            border: 1px solid #f3c2c0;
            padding: .8rem 1rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.25rem;
            font-size: .9rem;
        }

        .alert-error ul {
            margin: 0;
            padding-right: 1.25rem;
        }

        .current-image-label {
            font-size: .75rem;
            color: var(--gray);
            margin-top: .4rem;
        }

        @media (max-width: 1200px) {
            .settings-stepper-wrapper {
                grid-template-columns: 1fr;
            }

            .settings-stepper {
                position: relative;
                top: 0;
            }

            .settings-stepper ul {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .stepper-item-settings {
                flex: 1;
                min-width: 180px;
            }
        }

        @media (max-width: 768px) {
            .settings-section {
                padding: 1.25rem;
            }

            .form-row-2 {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions button {
                width: 100%;
                justify-content: center;
            }

            .admin-page-head {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>

<body>

<header class="admin-topbar" id="adminTopbar"></header>

<div class="admin-layout">

    <aside class="admin-sidebar" id="adminSidebar"></aside>

    <main class="admin-main admin-main-content">

        <div class="admin-page-head">

            <div>
                <h1>الملف العام</h1>
                <p>
                    الشعار، صورة الغلاف، نبذة الجامعة، وبيانات التواصل.
                </p>
            </div>

            <button
                type="button"
                class="btn-cancel-outline"
                onclick="window.location.href='{{ url('/university/settings') }}'"
            >
                ← رجوع للإعدادات
            </button>

        </div>

        {{-- رسالة النجاح --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- أخطاء التحقق --}}
        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="settings-stepper-wrapper">

            {{-- القائمة الجانبية --}}
            <aside class="settings-stepper">

                <h3>أقسام الملف العام</h3>

                <ul id="stepperList">

                    <li
                        class="stepper-item-settings active"
                        data-target="panelIdentity"
                    >

                        <span class="stepper-dot">
                            <span class="dot-inner"></span>
                        </span>

                        <div>
                            <h4>بيانات الهوية</h4>
                            <p>الشعار، الغلاف، النبذة</p>
                        </div>

                    </li>

                    <li
                        class="stepper-item-settings"
                        data-target="panelContact"
                    >

                        <span class="stepper-dot">
                            <span class="dot-inner"></span>
                        </span>

                        <div>
                            <h4>التواصل</h4>
                            <p>بيانات التواصل والموقع</p>
                        </div>

                    </li>

                </ul>

            </aside>

            {{-- المحتوى --}}
            <div>

                {{-- ========================================= --}}
                {{-- بيانات الهوية --}}
                {{-- ========================================= --}}

                <section
                    class="settings-section settings-panel active-panel"
                    id="panelIdentity"
                >

                    <div class="settings-section-title">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path d="M21 15l-5-5L5 21"/>
                        </svg>

                        بيانات الهوية

                    </div>

                    {{-- الشعار --}}
                    <div class="field-group">

                        <label>شعار الجامعة</label>

                        <div class="image-upload-box">

                            <div
                                class="image-upload-preview"
                                id="logoPreview"
                            >

                                @if($university->logo)

                                    <img
                                        src="{{ asset('storage/' . $university->logo) }}"
                                        alt="شعار {{ $university->name }}"
                                    >

                                @else

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="M21 15l-5-5L5 21"/>
                                    </svg>

                                @endif

                            </div>

                            <div class="image-upload-actions">

                                <form
                                    action="{{ route('university.settings-general.logo') }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    id="logoForm"
                                >

                                    @csrf

                                    <input
                                        type="file"
                                        name="logo"
                                        id="logoInput"
                                        accept="image/jpeg,image/png,image/webp"
                                        style="display:none;"
                                    >

                                    <button
                                        type="button"
                                        class="btn-upload"
                                        onclick="document.getElementById('logoInput').click()"
                                    >
                                        رفع صورة
                                    </button>

                                </form>

                            </div>

                        </div>

                        <p class="field-hint">
                            مقاس مربّع يُفضّل 512×512، PNG أو JPG أو WEBP.
                        </p>

                    </div>

                    {{-- الغلاف --}}
                    <div class="field-group">

                        <label>صورة الغلاف</label>

                        <div class="image-upload-box">

                            <div
                                class="image-upload-preview cover-preview"
                                id="coverPreview"
                            >

                                @if($university->cover_image)

                                    <img
                                        src="{{ asset('storage/' . $university->cover_image) }}"
                                        alt="غلاف {{ $university->name }}"
                                    >

                                @else

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="M21 15l-5-5L5 21"/>
                                    </svg>

                                @endif

                            </div>

                            <div class="image-upload-actions">

                                <form
                                    action="{{ route('university.settings-general.cover') }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    id="coverForm"
                                >

                                    @csrf

                                    <input
                                        type="file"
                                        name="cover_image"
                                        id="coverInput"
                                        accept="image/jpeg,image/png,image/webp"
                                        style="display:none;"
                                    >

                                    <button
                                        type="button"
                                        class="btn-upload"
                                        onclick="document.getElementById('coverInput').click()"
                                    >
                                        رفع صورة
                                    </button>

                                </form>

                            </div>

                        </div>

                        <p class="field-hint">
                            مقاس أفقي يُفضّل 1600×600.
                        </p>

                    </div>

                    {{-- البيانات العامة --}}
                    <form
                        method="POST"
                        action="{{ route('university.settings-general.update') }}"
                        id="generalForm"
                    >

                        @csrf
                        @method('PUT')

                        <div class="field-group">

                            <label for="uniName">
                                اسم الجامعة
                            </label>

                            <input
                                type="text"
                                id="uniName"
                                name="name"
                                value="{{ old('name', $university->name) }}"
                                placeholder="اسم الجامعة"
                                required
                            >

                        </div>

                        <div class="field-group">

                            <label for="uniDescription">
                                نبذة عن الجامعة
                            </label>

                            <textarea
                                id="uniDescription"
                                name="description"
                                placeholder="اكتب نبذة تعريفية عن الجامعة..."
                            >{{ old('description', $university->description) }}</textarea>

                        </div>

                        <div class="field-group">

                            <label for="uniVisionMission">
                                الرؤية والرسالة
                            </label>

                            <textarea
                                id="uniVisionMission"
                                name="vision_mission"
                                placeholder="اكتب رؤية ورسالة الجامعة..."
                            >{{ old('vision_mission', $university->vision_mission) }}</textarea>

                        </div>

                        <div class="form-actions">

                            <button
                                type="button"
                                class="btn-cancel-outline"
                                onclick="window.location.href='{{ url('/university/settings') }}'"
                            >
                                إلغاء
                            </button>

                            <button
                                type="submit"
                                class="btn-save-primary"
                            >
                                حفظ التغييرات
                            </button>

                        </div>

                    </form>

                </section>


                {{-- ========================================= --}}
                {{-- التواصل --}}
                {{-- ========================================= --}}

                <section
                    class="settings-section settings-panel"
                    id="panelContact"
                >

                    <div class="settings-section-title">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2"/>
                            <path d="M16.92 22h3"/>
                            <path d="M14.05 7.95a16 16 0 0 1 2 2"/>
                            <path d="M8.09 9.91a16 16 0 0 0 6 6"/>
                            <path d="M5.27 3.27L3.9 4.64a2 2 0 0 0-.5 1.98"/>
                            <path d="M18.73 20.73l1.37-1.37a2 2 0 0 0 .5-1.98"/>
                        </svg>

                        بيانات التواصل

                    </div>

                    <form
                        method="POST"
                        action="{{ route('university.settings-general.update') }}"
                    >

                        @csrf
                        @method('PUT')

                        <div class="form-row-2">

                            <div class="field-group">

                                <label for="uniPhone">
                                    رقم التواصل
                                </label>

                                <input
                                    type="text"
                                    id="uniPhone"
                                    name="phone"
                                    value="{{ old('phone', $university->phone) }}"
                                    placeholder="مثال: 0590000000"
                                >

                            </div>

                            <div class="field-group">

                                <label for="uniEmail">
                                    البريد الإلكتروني
                                </label>

                                <input
                                    type="email"
                                    id="uniEmail"
                                    name="email"
                                    value="{{ old('email', $university->email) }}"
                                    placeholder="info@example.edu"
                                >

                            </div>

                        </div>

                        <div class="form-row-2">

                            <div class="field-group">

                                <label for="uniLocation">
                                    الموقع الجغرافي
                                </label>

                                <input
                                    type="text"
                                    id="uniLocation"
                                    name="location"
                                    value="{{ old('location', $university->location) }}"
                                    placeholder="المدينة، الدولة"
                                >

                            </div>

                            <div class="field-group">

                                <label for="uniWebsite">
                                    الموقع الإلكتروني
                                </label>

                                <input
                                    type="url"
                                    id="uniWebsite"
                                    name="website_url"
                                    value="{{ old('website_url', $university->website_url) }}"
                                    placeholder="https://example.edu"
                                >

                            </div>

                        </div>

                        <div class="field-group">

                            <label for="uniType">
                                نوع الجامعة
                            </label>

                            <input
                                type="text"
                                id="uniType"
                                name="type"
                                value="{{ old('type', $university->type) }}"
                                placeholder="مثال: حكومية، خاصة، أهلية..."
                            >

                            <p class="field-hint">
                                نوع الجامعة كما يظهر في بياناتها العامة.
                            </p>

                        </div>

                        <div class="form-actions">

                            <button
                                type="button"
                                class="btn-cancel-outline"
                                onclick="window.location.href='{{ url('/university/settings') }}'"
                            >
                                إلغاء
                            </button>

                            <button
                                type="submit"
                                class="btn-save-primary"
                            >
                                حفظ التغييرات
                            </button>

                        </div>

                    </form>

                </section>

            </div>

        </div>

    </main>
</div>

<div id="admin-footer-slot"></div>

<script src="{{ asset('js/admin-shell.js') }}"></script>

<script>
(function () {

    'use strict';

    /*
    |--------------------------------------------------------------------------
    | Tabs
    |--------------------------------------------------------------------------
    */

    const stepperItems = document.querySelectorAll('.stepper-item-settings');
    const panels = document.querySelectorAll('.settings-panel');

    function showPanel(targetId) {

        panels.forEach(function (panel) {
            panel.classList.toggle(
                'active-panel',
                panel.id === targetId
            );
        });

        stepperItems.forEach(function (item) {
            item.classList.toggle(
                'active',
                item.dataset.target === targetId
            );
        });
    }

    stepperItems.forEach(function (item) {

        item.addEventListener('click', function () {

            showPanel(item.dataset.target);

        });

    });


    /*
    |--------------------------------------------------------------------------
    | معاينة الشعار
    |--------------------------------------------------------------------------
    */

    const logoInput = document.getElementById('logoInput');
    const logoPreview = document.getElementById('logoPreview');

    if (logoInput) {

        logoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                logoPreview.innerHTML =
                    '<img src="' +
                    event.target.result +
                    '" alt="معاينة الشعار">';

            };

            reader.readAsDataURL(file);

            /*
            * رفع الملف مباشرة بعد اختياره
            */
            document.getElementById('logoForm').submit();

        });

    }


    /*
    |--------------------------------------------------------------------------
    | معاينة الغلاف
    |--------------------------------------------------------------------------
    */

    const coverInput = document.getElementById('coverInput');
    const coverPreview = document.getElementById('coverPreview');

    if (coverInput) {

        coverInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                coverPreview.innerHTML =
                    '<img src="' +
                    event.target.result +
                    '" alt="معاينة الغلاف">';

            };

            reader.readAsDataURL(file);

            /*
            * رفع الملف مباشرة بعد اختياره
            */
            document.getElementById('coverForm').submit();

        });

    }

})();
</script>
<script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ Route::has('university.statistics') ? route('university.statistics') : route('coming.soon') }}",
    support:       "{{ Route::has('university.support') ? route('university.support') : route('coming.soon') }}",
    settings:      "{{ Route::has('university.settings-dashboard') ? route('university.settings-dashboard') : route('coming.soon') }}",
    notifications: "{{ Route::has('university.notifications') ? route('university.notifications') : route('coming.soon') }}",
    addProgram:    "{{ route('coming.soon') }}",
    addDeanship:   "{{ route('coming.soon') }}",
    avatarUrl:     "{{ asset('assets/admin-avatar.png') }}"
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>
</body>
</html>
