<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $center->name }} | NextStep AI</title>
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

    @if(session('success'))
        <div class="center-flash success">✓ {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="center-flash error">{{ $errors->first() }}</div>
    @endif

    {{-- HERO --}}
    <section class="centers-hero center-detail-hero"
        @if($center->cover_image_path) style="background-image:linear-gradient(rgba(7,18,51,.82),rgba(7,18,51,.9)),url('{{ asset('storage/'.$center->cover_image_path) }}');background-size:cover;background-position:center;" @endif>
        <a href="{{ route('centers.general.index') }}" class="back-link">→ كل المراكز</a>
        <div class="center-detail-head">
            @if($center->logo_path)
                <img src="{{ asset('storage/'.$center->logo_path) }}" class="center-avatar-box detail-logo" alt="">
            @else
                <div class="center-avatar-box detail-logo">{{ mb_strtoupper(mb_substr($center->name_en ?: $center->name, 0, 2)) }}</div>
            @endif
            <div>
                <h1>{{ $center->name }}</h1>
                <p style="margin-bottom:0;">📍 {{ collect([$center->address, $center->city, $center->country])->filter()->implode('، ') }}</p>
            </div>
        </div>
        <div class="detail-hero-stats">
            <span>{{ $courses->count() }} دورة</span>
            <span>{{ $workshops->count() }} ورشة</span>
            <span>{{ number_format($center->students_count) }} طالب</span>
            @if($center->rating)<span>★ {{ number_format($center->rating, 1) }}</span>@endif
        </div>
    </section>

    <div class="center-detail-layout">

        {{-- MAIN COLUMN --}}
        <div class="center-detail-main">
            <section class="detail-box">
                <h2>نبذة عن المركز</h2>
                <p>{{ $center->description ?: 'لا توجد نبذة متاحة حالياً.' }}</p>
            </section>

            <section class="detail-box">
                <div class="detail-tabs">
                    <button type="button" class="filter-tab-pill active" data-tab="courses">الدورات التدريبية ({{ $courses->count() }})</button>
                    <button type="button" class="filter-tab-pill" data-tab="workshops">الورشات ({{ $workshops->count() }})</button>
                    <button type="button" class="filter-tab-pill" data-tab="reviews">التقييمات ({{ $reviews->count() }})</button>
                </div>

                @guest
                    <div class="detail-tab-panel active locked-box" id="tab-courses">
                        <div class="locked-inner">
                            <div class="locked-icon">🔒</div>
                            <h3>سجّل دخولك لعرض الدورات والورشات</h3>
                            <p>الدورات والورشات متاحة للطلاب المسجلين فقط.</p>
                            <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn-center-programs" style="padding:12px 28px;">تسجيل الدخول</a>
                        </div>
                    </div>
                    <div class="detail-tab-panel" id="tab-workshops"></div>
                @else
                @foreach(['courses' => $courses, 'workshops' => $workshops] as $key => $items)
                    <div class="detail-tab-panel {{ $key === 'courses' ? 'active' : '' }}" id="tab-{{ $key }}">
                        <div class="programs-grid">
                            @forelse($items as $item)
                                <article class="program-card">
                                    <div class="program-top">
                                        <h3>{{ $item->title }}</h3>
                                        @if($item->category)<span class="accreditation-pill">{{ $item->category }}</span>@endif
                                    </div>
                                    @if(!empty($instructors[$item->created_by]))
                                        <div class="program-instructor">👨‍🏫 المدرب: <strong>{{ $instructors[$item->created_by] }}</strong></div>
                                    @endif
                                    <p class="center-about-text" style="margin-bottom:14px;">{{ \Illuminate\Support\Str::limit($item->description, 120) }}</p>
                                    <div class="center-badges-row" style="margin-bottom:14px;">
                                        @if($item->duration)
                                            <span class="accreditation-pill">⏱ {{ $item->duration }} {{ ['hours'=>'ساعة','days'=>'يوم','weeks'=>'أسبوع','months'=>'شهر'][$item->duration_unit] ?? $item->duration_unit }}</span>
                                        @endif
                                        @if($item->level)<span class="accreditation-pill">{{ $item->level }}</span>@endif
                                        @if($item->delivery_mode)
                                            <span class="accreditation-pill">{{ ['online'=>'أونلاين','onsite'=>'حضوري','hybrid'=>'هجين'][$item->delivery_mode] ?? $item->delivery_mode }}</span>
                                        @endif
                                        @if($item->starts_at)<span class="accreditation-pill">📅 {{ \Illuminate\Support\Carbon::parse($item->starts_at)->format('Y-m-d') }}</span>@endif
                                    </div>
                                    <div class="center-card-footer">
                                        <strong class="program-price">{{ $item->price > 0 ? number_format($item->price, 2) . ' ' . ($item->currency ?: 'USD') : 'مجاني' }}</strong>
                                        <a href="{{ route('centers.general.course', [$center, $item]) }}" class="btn-center-programs" style="text-decoration:none;">عرض الدورة</a>
                                    </div>
                                </article>
                            @empty
                                <div class="centers-empty">لا توجد {{ $key === 'courses' ? 'دورات' : 'ورشات' }} متاحة حالياً.</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
                @endguest

                <div class="detail-tab-panel" id="tab-reviews">
                    @forelse($reviews as $r)
                        <div class="review-item">
                            <div class="review-head">
                                <strong>{{ $r->name ?? $r->user->name ?? 'متدرب' }}</strong>
                                <span class="rating-badge">★ {{ $r->rating }}</span>
                            </div>
                            <p>{{ $r->comment }}</p>
                        </div>
                    @empty
                        <div class="centers-empty">لا توجد تقييمات بعد.</div>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- SIDEBAR --}}
        <aside class="center-detail-side">
            <section class="detail-box">
                <h2>معلومات التواصل</h2>
                <ul class="contact-list">
                    @if($center->phone)<li>📞 <a href="tel:{{ $center->phone }}">{{ $center->phone }}</a></li>@endif
                    @if($center->email)<li>✉️ <a href="mailto:{{ $center->email }}">{{ $center->email }}</a></li>@endif
                    @if($center->whatsapp)<li>💬 <a target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/', '', $center->whatsapp) }}">واتساب</a></li>@endif
                    @if($center->website)<li>🌐 <a target="_blank" rel="noopener" href="{{ $center->website }}">الموقع الإلكتروني</a></li>@endif
                </ul>
                <div class="center-badges-row" style="margin-top:14px;">
                    @foreach(['twitter','linkedin','youtube','instagram'] as $s)
                        @if($center->{'social_'.$s})
                            <a class="accreditation-pill" target="_blank" rel="noopener" href="{{ $center->{'social_'.$s} }}">{{ ucfirst($s) }}</a>
                        @endif
                    @endforeach
                </div>
                <button type="button" class="btn-center-programs" style="width:100%;margin-top:18px;padding:12px;" onclick="openEnroll(null, @js($center->name))">تواصل مع المركز</button>
            </section>

            @if($center->license_number || $center->tvtc_license_number)
            <section class="detail-box">
                <h2>الاعتماد والترخيص</h2>
                <ul class="contact-list">
                    @if($center->license_number)<li>رقم الترخيص: <strong>{{ $center->license_number }}</strong></li>@endif
                    @if($center->tvtc_license_number)<li>ترخيص المؤسسة العامة للتدريب: <strong>{{ $center->tvtc_license_number }}</strong></li>@endif
                </ul>
            </section>
            @endif
        </aside>
    </div>
</main>

{{-- ENROLL MODAL --}}
<div class="centers-modal-overlay" id="enrollModal">
    <div class="centers-modal-card">
        <div class="modal-card-header">
            <div>
                <h3 id="enrollTitle">التسجيل والاستفسار</h3>
                <p style="font-size:12.5px;color:var(--text-muted);margin:2px 0 0;">{{ $center->name }}</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeEnroll()">✕</button>
        </div>
        <form method="POST" action="{{ route('centers.general.enroll', $center) }}">
            @csrf
            <input type="hidden" name="center_course_id" id="enrollCourseId">
            <div class="modal-card-body">
                <div class="modal-form-grid">
                    <div class="form-full"><label class="form-label">الاسم الكامل *</label>
                        <input type="text" name="name" required class="form-input" value="{{ old('name', auth()->user()->name ?? '') }}"></div>
                    <div><label class="form-label">البريد الإلكتروني *</label>
                        <input type="email" name="email" required class="form-input" value="{{ old('email', auth()->user()->email ?? '') }}"></div>
                    <div><label class="form-label">رقم الهاتف / واتساب *</label>
                        <input type="tel" name="phone" required class="form-input" value="{{ old('phone') }}"></div>
                    <div class="form-full"><label class="form-label">رسالتك *</label>
                        <input type="text" name="message" required class="form-input" id="enrollMessage" value="{{ old('message') }}"></div>
                </div>
            </div>
            <div class="modal-card-footer">
                <button type="button" class="btn-reset-filters" onclick="closeEnroll()">إلغاء</button>
                <button type="submit" class="btn-center-programs" style="padding:10px 24px;">إرسال</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/footer-index.js') }}"></script>
<script>
    // Tabs
    document.querySelectorAll('.detail-tabs [data-tab]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.detail-tabs [data-tab]').forEach(b => b.classList.toggle('active', b === btn));
            document.querySelectorAll('.detail-tab-panel').forEach(p => p.classList.toggle('active', p.id === 'tab-' + btn.dataset.tab));
        });
    });

    // Modal
    const modal = document.getElementById('enrollModal');
    function openEnroll(courseId, title) {
        document.getElementById('enrollCourseId').value = courseId || '';
        document.getElementById('enrollTitle').textContent = courseId ? 'التسجيل في: ' + title : 'التواصل مع: ' + title;
        document.getElementById('enrollMessage').value = courseId ? 'أرغب بالتسجيل في ' + title : '';
        modal.classList.add('active');
    }
    function closeEnroll() { modal.classList.remove('active'); }
    modal.addEventListener('click', e => { if (e.target === modal) closeEnroll(); });
    @if($errors->any()) modal.classList.add('active'); @endif
</script>
<script src="{{ asset('js/floating-widgets.js') }}"></script>
</body>
</html>
