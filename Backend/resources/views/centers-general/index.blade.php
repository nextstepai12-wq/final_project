<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>دليل المراكز التدريبية والأكاديميات الشريكة | NextStep AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/centers.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
</head>
<body>
<script src="{{ asset('js/header-index.js') }}"></script>

<main class="public-page-wrapper">

    {{-- HERO + SEARCH (GET form) --}}
    <section class="centers-hero">
        <div class="hero-badge-pill">
            <span class="hero-badge-dot"></span>
            <span>شبكة المراكز التدريبية والأكاديميات الشريكة المعتمدة {{ now()->year }}</span>
        </div>
        <h1>مراكز تدريبية رائدة لتطوير مهاراتك المستقبلية</h1>
        <p>استكشف شبكة شركاء NextStep AI من المراكز التدريبية والمعاهد المعتمدة، وسجل في أحدث الدورات والورشات التطبيقية.</p>

        <form method="GET" action="{{ route('centers.general.index') }}" class="hero-search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" name="q" value="{{ request('q') }}" class="hero-search-input"
                   placeholder="ابحث باسم المركز، المدينة، أو اسم دورة...">
            @foreach(['country','city','category','mode','type'] as $keep)
                @if(request($keep)) <input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}"> @endif
            @endforeach
            <button type="submit" class="hero-search-btn">بحث المراكز</button>
        </form>
    </section>

    {{-- STATS --}}
    <section class="centers-stats-grid">
        <div class="center-stat-card">
            <div class="center-stat-icon-wrap blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M3 7v14M21 7v14M6 11h2M6 15h2M16 11h2M16 15h2M10 21v-4h4v4M12 3l9 4H3l9-4z"></path></svg>
            </div>
            <div class="center-stat-info"><h4>{{ number_format($stats['centers']) }}</h4><p>مركز وأكاديمية معتمدة</p></div>
        </div>
        <div class="center-stat-card">
            <div class="center-stat-icon-wrap emerald">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            </div>
            <div class="center-stat-info"><h4>{{ number_format($stats['courses']) }}</h4><p>دورة وورشة احترافية</p></div>
        </div>
        <div class="center-stat-card">
            <div class="center-stat-icon-wrap amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            </div>
            <div class="center-stat-info"><h4>{{ number_format($stats['students']) }}</h4><p>طالب مسجل ومتدرب</p></div>
        </div>
        <div class="center-stat-card">
            <div class="center-stat-icon-wrap purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            </div>
            <div class="center-stat-info"><h4>{{ $stats['rating'] }}</h4><p>متوسط تقييم المتدربين</p></div>
        </div>
    </section>

    {{-- FILTERS --}}
    <section class="centers-filter-section">
        <div class="filter-header-bar">
            <div class="filter-tabs-row">
                <a href="{{ route('centers.general.index', request()->except('category', 'page')) }}"
                   class="filter-tab-pill {{ !request('category') ? 'active' : '' }}">كافة الأقسام</a>
                @foreach($categories as $cat)
                    <a href="{{ route('centers.general.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                       class="filter-tab-pill {{ request('category') === $cat ? 'active' : '' }}">{{ $cat }}</a>
                @endforeach
            </div>
            <span class="results-count-pill">عرض {{ $centers->total() }} مركز</span>
        </div>

        <form method="GET" action="{{ route('centers.general.index') }}" class="filter-dropdowns-row">
            <input type="hidden" name="q" value="{{ request('q') }}">
            <input type="hidden" name="category" value="{{ request('category') }}">

            <select name="country" class="filter-select" onchange="this.form.submit()">
                <option value="">كافة الدول</option>
                @foreach($countries as $c)
                    <option value="{{ $c }}" @selected(request('country') === $c)>{{ $c }}</option>
                @endforeach
            </select>

            <select name="city" class="filter-select" onchange="this.form.submit()">
                <option value="">كافة المدن</option>
                @foreach($cities as $c)
                    <option value="{{ $c }}" @selected(request('city') === $c)>{{ $c }}</option>
                @endforeach
            </select>

            <select name="mode" class="filter-select" onchange="this.form.submit()">
                <option value="">كافة أنماط الحضور</option>
                <option value="online" @selected(request('mode') === 'online')>عن بُعد (أونلاين)</option>
                <option value="onsite" @selected(request('mode') === 'onsite')>حضوري في المقر</option>
                <option value="hybrid" @selected(request('mode') === 'hybrid')>هجين (مدمج)</option>
            </select>

            <select name="type" class="filter-select" onchange="this.form.submit()">
                <option value="">دورات وورشات</option>
                <option value="course" @selected(request('type') === 'course')>دورات تدريبية</option>
                <option value="workshop" @selected(request('type') === 'workshop')>ورشات عمل</option>
            </select>

            <a href="{{ route('centers.general.index') }}" class="btn-reset-filters">إعادة ضبط</a>
        </form>
    </section>

    {{-- GRID --}}
    <div class="centers-cards-grid">
        @php $palette = [['#EEF4FF','#2166FF'],['#F0FDF4','#16A34A'],['#F5F3FF','#7C3AED'],['#FEF2F2','#DC2626'],['#ECFDF5','#059669'],['#EFF6FF','#0284C7']]; @endphp

        @forelse($centers as $center)
            @php [$bg, $fg] = $palette[$center->id % count($palette)]; @endphp
            <article class="center-card">
                <div class="center-card-header">
                    <div class="center-logo-wrap">
                        @if($center->logo_path)
                            <img src="{{ asset('storage/' . $center->logo_path) }}" alt="{{ $center->name }}" class="center-avatar-box" style="object-fit:cover;">
                        @else
                            <div class="center-avatar-box" style="background:{{ $bg }}; color:{{ $fg }};">
                                {{ mb_strtoupper(mb_substr($center->name_en ?: $center->name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="center-titles-box">
                            <h3>{{ $center->name }}</h3>
                            <span class="center-location-sub">📍 {{ collect([$center->city, $center->country])->filter()->implode('، ') ?: 'غير محدد' }}</span>
                        </div>
                    </div>
                    @if($center->rating)
                        <span class="rating-badge">★ {{ number_format($center->rating, 1) }}</span>
                    @endif
                </div>

                <p class="center-about-text">{{ \Illuminate\Support\Str::limit($center->description, 160) }}</p>

                <div class="center-metrics-row">
                    <div class="center-metric-item"><span>البرامج المتاحة</span><strong>{{ $center->courses_count }}</strong></div>
                    <div class="center-metric-item"><span>الطلاب</span><strong>{{ number_format($center->students_count) }}</strong></div>
                    <div class="center-metric-item"><span>التقييم</span><strong>{{ $center->rating ? number_format($center->rating, 1) : '—' }}</strong></div>
                </div>

                <div class="center-badges-row">
                    @if($center->license_number || $center->tvtc_license_number)
                        <span class="accreditation-pill">مرخّص رسمياً</span>
                    @endif
                    @if($center->website)<span class="accreditation-pill">موقع إلكتروني</span>@endif
                </div>

                <div class="center-card-footer">
                    <span class="center-status-indicator"><span class="pulse-dot-green"></span>مركز شريك نشط ومعتمد</span>
                    <div class="center-actions-row">
                        <a href="{{ route('centers.general.details', $center) }}" class="btn-center-programs" style="text-decoration:none;">عرض المركز والدورات</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="centers-empty">لا توجد مراكز مطابقة للبحث الحالي.</div>
        @endforelse
    </div>

    <div class="centers-pagination">{{ $centers->links() }}</div>
</main>

<script src="{{ asset('js/footer-index.js') }}"></script>
<script src="{{ asset('js/floating-widgets.js') }}"></script>
</body>
</html>
