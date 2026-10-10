@extends('layouts.student')

@section('title', 'المفضلة — NextStep AI')

{{-- نفس الهيدر المستخدم في صفحات الطالب الجديدة --}}
@section('header')
    @include('partials.header')
    <script src="{{ asset('js/header-index.js') }}"></script>
@endsection

@push('styles')
    <link href="{{ asset('css/studentdashboard.css') }}" rel="stylesheet">
    <link href="{{ asset('css/favorites.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #F7FAFC !important;
            background-image: none !important;
            color: #1F2937 !important;
            font-family: 'Cairo', sans-serif !important;
        }

        /* درج الموبايل بياخد كلاس sidebar،
           لذلك نلغي الـ sticky والارتفاع الثابت */
        .mobile-drawer-body.sidebar {
            position: static !important;
            height: auto !important;
            overflow-y: visible !important;
        }
    </style>
@endpush


@section('content')

    {{-- زر فتح قائمة الطالب على الموبايل --}}
    <div class="mobile-sidebar-toggle-bar">
        <button
            type="button"
            class="btn-mobile-sidebar-trigger"
            id="btnOpenMobileDrawer"
        >
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            >
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>

            <span>تصفح القائمة والخدمات الرئيسية</span>
        </button>
    </div>


    {{-- =========================
         HERO
    ========================== --}}
    <section class="fav-hero-banner">

        <div class="fav-hero-content">

            <div class="fav-hero-badge">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
                </svg>

                <span>قسم التخصيص الذكي NextStep</span>
            </div>

            <h1>مكتبتك ومفضلتك الأكاديمية</h1>

            <p>
                الجامعات والتخصصات والمنح التي حفظتها، في مكان واحد للعودة إليها ومتابعتها.
            </p>

        </div>


        <div class="fav-hero-stats">

            <div class="fav-stat-item">

                <div
                    class="fav-stat-num"
                    id="heroSavedCount"
                >
                    {{ $universities->count() + $majors->count() + $articles->count() + $scholarships->count() }}
                </div>

                <div class="fav-stat-label">
                    عنصر محفوظ
                </div>

            </div>

        </div>

    </section>


    {{-- =========================
         SUCCESS MESSAGE
    ========================== --}}
    @if(session('success'))
        <div
            class="alert alert-success"
            role="status"
        >
            {{ session('success') }}
        </div>
    @endif


    {{-- =========================
         TOOLBAR
    ========================== --}}
    <div class="fav-toolbar">

        <div
            class="fav-tabs-group"
            id="favTabsGroup"
            role="tablist"
            aria-label="تصنيف المفضلة"
        >

            <button
                class="fav-tab-pill active"
                data-tab="all"
                type="button"
                role="tab"
                aria-selected="true"
            >
                الكل

                <span
                    class="pill-badge"
                    id="allCount"
                >
                    0
                </span>
            </button>


            <button
                class="fav-tab-pill"
                data-tab="unis"
                type="button"
                role="tab"
                aria-selected="false"
            >
                الجامعات

                <span
                    class="pill-badge"
                    id="unisCount"
                >
                    {{ $universities->count() }}
                </span>
            </button>


            <button
                class="fav-tab-pill"
                data-tab="majors"
                type="button"
                role="tab"
                aria-selected="false"
            >
                التخصصات

                <span
                    class="pill-badge"
                    id="majorsCount"
                >
                    {{ $majors->count() }}
                </span>
            </button>


            <button
                class="fav-tab-pill"
                data-tab="articles"
                type="button"
                role="tab"
                aria-selected="false"
            >
                المقالات والدلائل

                <span
                    class="pill-badge"
                    id="articlesCount"
                >
                    {{ $articles->count() }}
                </span>
            </button>


            <button
                class="fav-tab-pill"
                data-tab="scholarships"
                type="button"
                role="tab"
                aria-selected="false"
            >
                المنح الدراسية

                <span
                    class="pill-badge"
                    id="scholarshipsCount"
                >
                    {{ $scholarships->count() }}
                </span>
            </button>

        </div>


        <label class="fav-search-wrap">

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            >
                <circle cx="11" cy="11" r="8"/>
                <path d="m21 21-4.35-4.35"/>
            </svg>

            <input
                type="search"
                id="favSearchInput"
                placeholder="ابحث في مفضلتك..."
                aria-label="بحث في المفضلة"
            >

        </label>

    </div>


    {{-- =========================
         UNIVERSITIES
    ========================== --}}
    <section
        class="fav-section"
        data-section="unis"
    >

        <div class="fav-section-head">

            <div class="fav-section-title-wrap">

                <span class="fav-section-icon blue">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/>
                    </svg>

                </span>

                <h2>
                    الجامعات والكليات المحفوظة
                </h2>

            </div>


            <a
                href="{{ route('universities.index') }}"
                class="fav-view-all"
            >
                استكشاف كافة الجامعات ›
            </a>

        </div>


        <div
            class="fav-grid"
            id="unisGrid"
        >

            @foreach($universities as $university)

                <article
                    class="fav-uni-card"
                    data-favorite-item
                >

                    <div class="fav-uni-thumb">

                        @if($university->logo || $university->cover_image)

                            <img
                                src="{{ filter_var($university->logo ?: $university->cover_image, FILTER_VALIDATE_URL)
                                    ? ($university->logo ?: $university->cover_image)
                                    : asset(ltrim($university->logo ?: $university->cover_image, '/')) }}"
                                alt="{{ $university->name }}"
                                loading="lazy"
                            >

                        @else

                            <div
                                class="fav-uni-placeholder"
                                aria-hidden="true"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/>
                                </svg>
                            </div>

                        @endif


                        <form
                            method="POST"
                            action="{{ route('favorites.destroy', ['type' => 'university', 'id' => $university->id]) }}"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                class="fav-bookmark-btn"
                                aria-label="إزالة من المفضلة"
                                title="إزالة من المفضلة"
                                type="submit"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                                </svg>
                            </button>

                        </form>


                        <span
                            class="fav-badge-pill {{ $university->sector === 'private' ? 'priv' : 'gov' }}"
                        >
                            {{
                                [
                                    'government' => 'حكومية',
                                    'private' => 'خاصة',
                                    'nonprofit' => 'أهلية'
                                ][$university->sector]
                                ?? ($university->type === 'college'
                                    ? 'كلية مستقلة'
                                    : 'جامعة')
                            }}
                        </span>

                    </div>


                    <div class="fav-uni-body">

                        <div class="fav-uni-title-row">

                            <h3>
                                {{ $university->name }}
                            </h3>

                            <span class="fav-rating-pill">
                                {{ $university->type === 'college' ? 'كلية' : 'جامعة' }}
                            </span>

                        </div>


                        <span class="fav-uni-location">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>

                            {{ $university->location ?: 'الموقع غير محدد' }}

                        </span>

                    </div>


                    <div class="fav-card-foot">

                        <button
                            class="fav-quick-btn"
                            type="button"
                            data-title="{{ $university->name }}"
                            data-location="{{ $university->location ?: 'الموقع غير محدد' }}"
                            data-description="{{ $university->description ?: '' }}"
                            data-url="{{ route('universities.show', $university->id) }}"
                        >
                            معاينة سريعة
                        </button>


                        <a
                            href="{{ route('universities.show', $university->id) }}"
                            class="fav-detail-link"
                        >
                            التفاصيل الكاملة ›
                        </a>

                    </div>

                </article>

            @endforeach


            <div
                class="fav-empty"
                data-empty-state
            >

                <div class="empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
                    </svg>

                </div>

                <h3>
                    ما في جامعات مفضلة بعد
                </h3>

                <p>
                    احفظ الجامعة التي تناسبك لتظهر هنا.
                </p>

            </div>

        </div>

    </section>


    {{-- =========================
         MAJORS
    ========================== --}}
    <section
        class="fav-section"
        data-section="majors"
    >

        <div class="fav-section-head">

            <div class="fav-section-title-wrap">

                <span class="fav-section-icon purple">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <rect x="4" y="4" width="16" height="16" rx="2"/>
                        <path d="M9 4v16M4 9h5"/>
                    </svg>

                </span>

                <h2>
                    التخصصات الأكاديمية المحفوظة
                </h2>

            </div>


            <a
                href="{{ route('student.recommendations') }}"
                class="fav-view-all"
            >
                استكشاف التوصيات ›
            </a>

        </div>


        <div
            class="fav-grid"
            id="majorsGrid"
        >

            @foreach($majors as $major)

                <article
                    class="fav-major-card"
                    data-favorite-item
                >

                    <div class="fav-major-head">

                        <span class="fav-major-icon-box purple">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <rect x="3" y="4" width="18" height="12" rx="2"/>
                                <path d="M8 20h8M12 16v4"/>
                            </svg>

                        </span>


                        <form
                            method="POST"
                            action="{{ route('favorites.destroy', ['type' => 'major', 'id' => $major->id]) }}"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                class="fav-bookmark-btn"
                                aria-label="إزالة من المفضلة"
                                title="إزالة من المفضلة"
                                type="submit"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                                </svg>
                            </button>

                        </form>

                    </div>


                    <h3>
                        {{ $major->title }}
                    </h3>


                    <p class="fav-major-dept">
                        {{ $major->faculty?->name ?? $major->deanship?->name ?? 'تخصص أكاديمي' }}
                    </p>


                    <div>

                        <span class="fav-match-tag">

                            {{
                                isset($majorMatches[$major->id])
                                    ? 'توافق ' . number_format((float) $majorMatches[$major->id], 0) . '%'
                                    : 'محفوظ في قائمتك'
                            }}

                        </span>

                    </div>


                    <div class="fav-major-foot">

                        <span class="fav-duration-badge">
                            {{
                                $major->duration_years
                                    ? $major->duration_years . ' سنوات دراسية'
                                    : ($major->degree_type ?: 'تخصص أكاديمي')
                            }}
                        </span>


                        <a
                            href="{{ route('majors.show', $major->id) }}"
                            class="fav-plan-btn"
                        >
                            التفاصيل والخطة +
                        </a>

                    </div>

                </article>

            @endforeach


            <div
                class="fav-empty"
                data-empty-state
            >

                <div class="empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M12 21s-7.5-4.9-10-9.3C.4 8 2.1 4 6 4c2 0 3.6 1 4 2.5C10.4 5 12 4 14 4c3.9 0 5.6 4 4 7.7C19.5 16.1 12 21 12 21z"/>
                    </svg>

                </div>

                <h3>
                    ما في تخصصات مفضلة بعد
                </h3>

                <p>
                    احفظ تخصصًا للعودة إليه ومتابعة تفاصيله.
                </p>

            </div>

        </div>

    </section>


    {{-- =========================
         ARTICLES
    ========================== --}}
    <section
        class="fav-section"
        data-section="articles"
    >

        <div class="fav-section-head">

            <div class="fav-section-title-wrap">

                <span class="fav-section-icon teal">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>

                </span>

                <h2>
                    المقالات والدلائل الإرشادية
                </h2>

            </div>

        </div>


        <div
            class="fav-grid"
            id="articlesGrid"
        >

            @foreach($articles as $article)

                <article
                    class="fav-article-card"
                    data-favorite-item
                >

                    <div class="fav-article-thumb">

                        @if($article->image_url)

                            <img
                                src="{{ $article->image_url }}"
                                alt="{{ $article->title }}"
                                loading="lazy"
                            >

                        @endif


                        <form
                            method="POST"
                            action="{{ route('favorites.destroy', ['type' => 'article', 'id' => $article->id]) }}"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                class="fav-bookmark-btn"
                                aria-label="إزالة من المفضلة"
                                title="إزالة من المفضلة"
                                type="submit"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                                </svg>
                            </button>

                        </form>


                        <span class="fav-tag-badge teal">
                            {{ $article->category ?: 'دليل إرشادي' }}
                        </span>

                    </div>


                    <div class="fav-article-body">

                        <h3>
                            {{ $article->title }}
                        </h3>

                        <p>
                            {{ $article->summary }}
                        </p>

                    </div>


                    <div class="fav-article-foot">

                        <span class="fav-read-time">
                            {{ $article->read_minutes }} دقائق قراءة
                        </span>


                        @if($article->url)

                            <a
                                href="{{ $article->url }}"
                                class="fav-detail-link"
                            >
                                قراءة المقال ›
                            </a>

                        @else

                            <span class="fav-detail-link">
                                قراءة المقال ›
                            </span>

                        @endif

                    </div>

                </article>

            @endforeach


            <div
                class="fav-empty"
                data-empty-state
            >

                <div class="empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>

                </div>

                <h3>
                    لا توجد مقالات محفوظة
                </h3>

                <p>
                    احفظ دليلًا إرشاديًا لتتمكن من العودة إليه لاحقًا.
                </p>

            </div>

        </div>

    </section>


    {{-- =========================
         SCHOLARSHIPS
    ========================== --}}
    <section
        class="fav-section"
        data-section="scholarships"
    >

        <div class="fav-section-head">

            <div class="fav-section-title-wrap">

                <span class="fav-section-icon navy">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M12 2l9 4.9V17L12 22l-9-5V6.9L12 2z"/>
                        <path d="M12 22V12"/>
                    </svg>

                </span>

                <h2>
                    المنح الدراسية المحفوظة
                </h2>

            </div>


            <a
                href="{{ url('/scholarships') }}"
                class="fav-view-all"
            >
                استكشاف المنح ›
            </a>

        </div>


        <div
            class="fav-grid"
            id="scholarshipsGrid"
        >

            @foreach($scholarships as $scholarship)

                <article
                    class="fav-scholarship-card"
                    data-favorite-item
                >

                    <div class="fav-scholarship-thumb">

                        @if($scholarship->cover_image)

                            <img
                                src="{{ filter_var($scholarship->cover_image, FILTER_VALIDATE_URL)
                                    ? $scholarship->cover_image
                                    : asset(ltrim($scholarship->cover_image, '/')) }}"
                                alt="{{ $scholarship->title }}"
                                loading="lazy"
                            >

                        @else

                            <svg
                                class="hero-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M12 3l4 8H8l4-8z"/>
                                <rect x="4" y="14" width="16" height="7" rx="1.5"/>
                            </svg>

                        @endif


                        <form
                            method="POST"
                            action="{{ route('favorites.destroy', ['type' => 'scholarship', 'id' => $scholarship->id]) }}"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                class="fav-bookmark-btn"
                                aria-label="إزالة من المفضلة"
                                title="إزالة من المفضلة"
                                type="submit"
                            >
                                <svg viewBox="0 0 24 24">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                                </svg>
                            </button>

                        </form>


                        <span class="fav-badge-pill gov">
                            {{ $scholarship->discount_percentage }}% تمويل
                        </span>

                    </div>


                    <div class="fav-scholarship-body">

                        <a
                            class="fav-scholarship-title-link"
                            href="{{ route('scholarships.index') . '#scholarships/' . $scholarship->id }}"
                        >

                            <h3>
                                {{ $scholarship->title }}
                            </h3>

                        </a>


                        <div class="fav-scholarship-meta">

                            <span>
                                {{ $scholarship->provider ?: $scholarship->type }}
                            </span>


                            @if($scholarship->deadline)

                                <span class="fav-deadline">
                                    ينتهي: {{ $scholarship->deadline }}
                                </span>

                            @endif

                        </div>

                    </div>


                    <div class="fav-card-foot">

                        <button
                            class="fav-quick-btn"
                            type="button"
                            data-title="{{ $scholarship->title }}"
                            data-location="{{ $scholarship->provider ?: 'منحة دراسية' }}"
                            data-description="{{ $scholarship->description ?: '' }}"
                            data-url="{{ route('scholarships.index') . '#scholarships/' . $scholarship->id }}"
                        >
                            معاينة
                        </button>


                        <a
                            href="{{ route('scholarships.index') . '#scholarships/' . $scholarship->id }}"
                            class="fav-detail-link"
                        >
                            شروط التقديم ›
                        </a>

                    </div>

                </article>

            @endforeach


            <div
                class="fav-empty"
                data-empty-state
            >

                <div class="empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M12 2l9 4.9V17L12 22l-9-5V6.9L12 2z"/>
                    </svg>

                </div>

                <h3>
                    ما في منح مفضلة بعد
                </h3>

                <p>
                    احفظ المنح التي تناسبك لمراجعتها لاحقًا.
                </p>

            </div>

        </div>

    </section>


    {{-- =========================
         ALL EMPTY
    ========================== --}}
    <div
        class="fav-empty"
        id="allEmpty"
    >

        <div class="empty-icon">

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            >
                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
            </svg>

        </div>

        <h3>
            قائمة المفضلة فارغة حالياً
        </h3>

        <p>
            احفظ جامعة أو تخصصًا أو منحة لتظهر هنا.
        </p>

    </div>


    {{-- =========================
         QUICK PREVIEW MODAL
    ========================== --}}
    <div
        class="fav-quick-overlay"
        id="favUniModalOverlay"
        aria-hidden="true"
    >

        <div
            class="fav-quick-box"
            role="dialog"
            aria-modal="true"
            aria-labelledby="favUniModalName"
        >

            <button
                class="fav-quick-close"
                id="favUniModalClose"
                type="button"
                aria-label="إغلاق"
            >
                &times;
            </button>


            <h3 id="favUniModalName">
                —
            </h3>


            <span
                class="fav-uni-location"
                id="favUniModalLocation"
            >
                —
            </span>


            <p
                id="favUniModalDesc"
                class="fav-quick-desc"
            ></p>


            <a
                href="#"
                id="favUniModalMoreBtn"
                class="fav-quick-more-btn"
            >
                شاهد التفاصيل الكاملة ←
            </a>

        </div>

    </div>

@endsection


@push('scripts')

    {{-- =========================
         MOBILE DRAWER
    ========================== --}}
    <div
        class="mobile-drawer-overlay"
        id="mobileDrawerOverlay"
    >

        <div class="mobile-drawer-container">

            <div class="mobile-drawer-header">

                <span class="mobile-drawer-title">
                    القائمة والخدمات
                </span>

                <button
                    type="button"
                    class="btn-close-drawer"
                    id="btnCloseMobileDrawer"
                    aria-label="إغلاق القائمة"
                >
                    ✕
                </button>

            </div>


            <div
                class="mobile-drawer-body sidebar"
                id="mobileDrawerBody"
            ></div>

        </div>

    </div>


    <script>
        (() => {

            /* =========================================
               MOBILE DRAWER
            ========================================== */

            const btnOpenMobileDrawer =
                document.getElementById('btnOpenMobileDrawer');

            const btnCloseMobileDrawer =
                document.getElementById('btnCloseMobileDrawer');

            const mobileDrawerOverlay =
                document.getElementById('mobileDrawerOverlay');

            const mobileDrawerBody =
                document.getElementById('mobileDrawerBody');

            const desktopSidebar =
                document.querySelector('aside.sidebar');


            if (desktopSidebar && mobileDrawerBody) {
                mobileDrawerBody.innerHTML =
                    desktopSidebar.innerHTML;
            }


            function openDrawer() {

                if (mobileDrawerOverlay) {
                    mobileDrawerOverlay.classList.add('active');
                }

                document.body.style.overflow = 'hidden';
            }


            function closeDrawer() {

                if (mobileDrawerOverlay) {
                    mobileDrawerOverlay.classList.remove('active');
                }

                document.body.style.overflow = '';
            }


            if (btnOpenMobileDrawer) {
                btnOpenMobileDrawer.addEventListener(
                    'click',
                    openDrawer
                );
            }


            if (btnCloseMobileDrawer) {
                btnCloseMobileDrawer.addEventListener(
                    'click',
                    closeDrawer
                );
            }


            if (mobileDrawerOverlay) {

                mobileDrawerOverlay.addEventListener(
                    'click',
                    (event) => {

                        if (
                            event.target === mobileDrawerOverlay
                        ) {
                            closeDrawer();
                        }

                    }
                );

            }


            /* =========================================
               FAVORITES TABS
            ========================================== */

            const tabs = [
                ...document.querySelectorAll('.fav-tab-pill')
            ];

            const sections = [
                ...document.querySelectorAll('.fav-section')
            ];


            const counts = {

                unis:
                    document.querySelectorAll(
                        '#unisGrid [data-favorite-item]'
                    ).length,

                majors:
                    document.querySelectorAll(
                        '#majorsGrid [data-favorite-item]'
                    ).length,

                articles:
                    document.querySelectorAll(
                        '#articlesGrid [data-favorite-item]'
                    ).length,

                scholarships:
                    document.querySelectorAll(
                        '#scholarshipsGrid [data-favorite-item]'
                    ).length

            };


            const total =
                Object.values(counts).reduce(
                    (sum, count) => sum + count,
                    0
                );


            const activeTab = () => {

                return (
                    document.querySelector(
                        '.fav-tab-pill.active'
                    )?.dataset.tab || 'all'
                );

            };


            /* تحديث الأعداد */

            for (
                const [key, count]
                of Object.entries(counts)
            ) {

                const badge =
                    document.getElementById(
                        `${key}Count`
                    );

                if (badge) {
                    badge.textContent = count;
                }

            }


            const allCount =
                document.getElementById('allCount');

            if (allCount) {
                allCount.textContent = total;
            }


            const heroSavedCount =
                document.getElementById(
                    'heroSavedCount'
                );

            if (heroSavedCount) {
                heroSavedCount.textContent = total;
            }


            /* =========================================
               SHOW / HIDE SECTIONS
            ========================================== */

            function updateSections() {

                const tab = activeTab();


                sections.forEach(section => {

                    const key =
                        section.dataset.section;

                    const hasItems =
                        counts[key] > 0;


                    section.style.display =
                        tab === key
                            ? 'block'
                            : (
                                tab === 'all' && hasItems
                                    ? 'block'
                                    : 'none'
                            );


                    const emptyState =
                        section.querySelector(
                            '[data-empty-state]'
                        );


                    if (emptyState) {

                        emptyState.classList.toggle(
                            'show',
                            tab === key && !hasItems
                        );

                    }

                });


                const allEmpty =
                    document.getElementById(
                        'allEmpty'
                    );


                if (allEmpty) {

                    allEmpty.classList.toggle(
                        'show',
                        tab === 'all' && total === 0
                    );

                }

            }


            /* =========================================
               TAB EVENTS
            ========================================== */

            tabs.forEach(tab => {

                tab.addEventListener(
                    'click',
                    () => {

                        tabs.forEach(item => {

                            const active =
                                item === tab;

                            item.classList.toggle(
                                'active',
                                active
                            );

                            item.setAttribute(
                                'aria-selected',
                                String(active)
                            );

                        });


                        updateSections();

                    }
                );

            });


            /* =========================================
               SEARCH
            ========================================== */

            const searchInput =
                document.getElementById(
                    'favSearchInput'
                );


            if (searchInput) {

                searchInput.addEventListener(
                    'input',
                    event => {

                        const query =
                            event.target.value
                                .trim()
                                .toLocaleLowerCase('ar');


                        document
                            .querySelectorAll(
                                '[data-favorite-item]'
                            )
                            .forEach(card => {

                                const text =
                                    card.textContent
                                        .toLocaleLowerCase('ar');


                                card.style.display =
                                    text.includes(query)
                                        ? ''
                                        : 'none';

                            });

                    }
                );

            }


            /* =========================================
               QUICK PREVIEW MODAL
            ========================================== */

            const overlay =
                document.getElementById(
                    'favUniModalOverlay'
                );


            const quickButtons =
                document.querySelectorAll(
                    '.fav-quick-btn'
                );


            quickButtons.forEach(button => {

                button.addEventListener(
                    'click',
                    () => {

                        const name =
                            document.getElementById(
                                'favUniModalName'
                            );

                        const location =
                            document.getElementById(
                                'favUniModalLocation'
                            );

                        const description =
                            document.getElementById(
                                'favUniModalDesc'
                            );

                        const moreButton =
                            document.getElementById(
                                'favUniModalMoreBtn'
                            );


                        if (name) {
                            name.textContent =
                                button.dataset.title || '—';
                        }


                        if (location) {
                            location.textContent =
                                button.dataset.location || '—';
                        }


                        if (description) {
                            description.textContent =
                                button.dataset.description || '';
                        }


                        if (moreButton) {
                            moreButton.href =
                                button.dataset.url || '#';
                        }


                        if (overlay) {

                            overlay.classList.add('open');

                            overlay.setAttribute(
                                'aria-hidden',
                                'false'
                            );

                            document.body.style.overflow =
                                'hidden';

                        }

                    }
                );

            });


            /* =========================================
               CLOSE MODAL
            ========================================== */

            function closeModal() {

                if (!overlay) {
                    return;
                }


                overlay.classList.remove('open');

                overlay.setAttribute(
                    'aria-hidden',
                    'true'
                );

                document.body.style.overflow = '';

            }


            const closeButton =
                document.getElementById(
                    'favUniModalClose'
                );


            if (closeButton) {

                closeButton.addEventListener(
                    'click',
                    closeModal
                );

            }


            if (overlay) {

                overlay.addEventListener(
                    'click',
                    event => {

                        if (
                            event.target === overlay
                        ) {
                            closeModal();
                        }

                    }
                );

            }


            /* Escape */

            document.addEventListener(
                'keydown',
                event => {

                    if (event.key === 'Escape') {

                        closeModal();

                        closeDrawer();

                    }

                }
            );


            /* التشغيل الأول */

            updateSections();

        })();
    </script>

@endpush
