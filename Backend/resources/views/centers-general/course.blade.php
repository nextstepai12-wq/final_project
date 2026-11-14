<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $course->title }} | {{ $center->name }} — NextStep AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/centers.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
</head>
<body>
<script src="{{ asset('js/header-index.js') }}"></script>

@php
    $unit  = ['hours'=>'ساعة','days'=>'يوم','weeks'=>'أسبوع','months'=>'شهر'][$course->duration_unit] ?? $course->duration_unit;
    $mode  = ['online'=>'أونلاين','onsite'=>'حضوري','hybrid'=>'هجين'][$course->delivery_mode] ?? $course->delivery_mode;
    $price = $course->price > 0 ? number_format($course->price, 2) . ' ' . ($course->currency ?: 'USD') : 'مجاني';
@endphp

<main class="public-page-wrapper">

    {{-- HERO --}}
    <section class="cd-hero">
        <div class="cd-hero-inner">
            <div>
                <a href="{{ route('centers.general.details', $center) }}" class="back-link">→ {{ $center->name }}</a>

                <div class="cd-badges">
                    @if($course->category)<span class="cd-badge cd-badge-primary">✨ {{ $course->category }}</span>@endif
                    @if($course->level)<span class="cd-badge">{{ $course->level }}</span>@endif
                    @if($mode)<span class="cd-badge">{{ $mode }}</span>@endif
                </div>

                <h1>{{ $course->title }}</h1>

                @if($course->description)
                    <p class="cd-lead">{{ \Illuminate\Support\Str::limit($course->description, 260) }}</p>
                @endif

                @if($instructor)
                    <div class="cd-instructor">
                        <div class="cd-instructor-avatar">{{ mb_substr($instructor->name, 0, 2) }}</div>
                        <div>
                            <h4>{{ $instructor->name }}</h4>
                            <span>مدرب الدورة • {{ $center->name }}</span>
                        </div>
                    </div>
                @endif
            </div>

            {{-- ENROLL CARD --}}
            <div class="cd-card">
                <div class="cd-card-body">
                    <div class="cd-price">{{ $price }}</div>

                    @if($enrolled)
                        <div class="cd-enrolled">✓ أنت مسجّل في هذه الدورة</div>
                    @elseif($hasForm)
                        <a href="{{ route('centers.general.course.register', [$center, $course]) }}" class="btn-center-programs cd-enroll-btn" style="text-decoration:none; display:block; text-align:center;">سجّل في الدورة</a>
                    @else
                        <form method="POST" action="{{ route('centers.general.course.enroll', [$center, $course]) }}">
                            @csrf
                            <button type="submit" class="btn-center-programs cd-enroll-btn">سجّل في الدورة</button>
                        </form>
                    @endif

                    <ul class="cd-highlights">
                        @if($course->duration)<li>⏱ المدة: <strong>{{ $course->duration }} {{ $unit }}</strong></li>@endif
                        @if($course->starts_at)<li>📅 تبدأ: <strong>{{ \Illuminate\Support\Carbon::parse($course->starts_at)->format('Y-m-d') }}</strong></li>@endif
                        @if($course->ends_at)<li>🏁 تنتهي: <strong>{{ \Illuminate\Support\Carbon::parse($course->ends_at)->format('Y-m-d') }}</strong></li>@endif
                        @if($course->capacity)<li>👥 المقاعد: <strong>{{ $course->capacity }}</strong></li>@endif
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- BODY --}}
    <div class="center-detail-layout">
        <div class="center-detail-main">
            <section class="detail-box">
                <h2>عن الدورة</h2>
                <p style="white-space:pre-line;">{{ $course->description ?: 'لا يوجد وصف متاح حالياً.' }}</p>
            </section>

            {{-- ماذا ستتعلم --}}
            @if(count($outcomes))
            <section class="detail-box">
                <h2>ماذا ستتعلم في هذه الدورة؟</h2>
                <div class="outcomes-grid">
                    @foreach($outcomes as $o)
                        <div class="outcome-item"><span class="outcome-check">✓</span><span>{{ $o }}</span></div>
                    @endforeach
                </div>
            </section>
            @endif

            {{-- المتطلبات --}}
            @if(count($prereqs))
            <section class="detail-box">
                <h2>المتطلبات المسبقة للدورة</h2>
                <ul class="prereq-list">
                    @foreach($prereqs as $p)<li>{{ $p }}</li>@endforeach
                </ul>
            </section>
            @endif

            {{-- محتوى الدورة (وحدات بدون فيديوهات) --}}
            @if(count($syllabus))
            <section class="detail-box">
                <h2>محتوى ومنهج الدورة</h2>
                @foreach($syllabus as $i => $m)
                    @php $lessons = array_values(array_filter($m['lessons'] ?? [])); @endphp
                    <div class="module-item {{ $i === 0 ? 'open' : '' }}">
                        <div class="module-header" onclick="this.parentElement.classList.toggle('open')">
                            <div class="module-title-group">
                                <span class="module-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <h4>{{ $m['title'] }}</h4>
                            </div>
                            <div class="module-meta">
                                @if(count($lessons))<span>{{ count($lessons) }} دروس</span>@endif
                                @if(!empty($m['hours']))<span>{{ $m['hours'] }} ساعات</span>@endif
                                <span>▼</span>
                            </div>
                        </div>
                        @if(count($lessons))
                            <div class="module-body">
                                <ul class="module-lessons-list">
                                    @foreach($lessons as $l)<li class="lesson-item">{{ $l }}</li>@endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endforeach
            </section>
            @endif

            {{-- التقييمات --}}
            <section class="detail-box" id="reviewsSection">
                <h2>تقييمات وآراء الطلاب عن الدورة</h2>

                @if(session('review_ok'))<div class="center-flash success">✓ {{ session('review_ok') }}</div>@endif

                @if($reviewCount)
                <div class="reviews-summary-card">
                    <div class="overall-score-box">
                        <div class="overall-number">{{ number_format($avgRating, 1) }}</div>
                        <div class="overall-stars">{{ str_repeat('★', (int) round($avgRating)) }}{{ str_repeat('☆', 5 - (int) round($avgRating)) }}</div>
                        <div class="overall-count">بناءً على {{ $reviewCount }} تقييم</div>
                    </div>
                    <div class="rating-bars">
                        @foreach([5,4,3,2,1] as $star)
                            @php $pct = $reviewCount ? round(($dist[$star] ?? 0) / $reviewCount * 100) : 0; @endphp
                            <div class="rating-bar-row">
                                <span>{{ $star }} {{ $star === 2 ? 'نجمتان' : 'نجوم' }}</span>
                                <div class="bar-track"><div class="bar-fill" style="width: {{ $pct }}%;"></div></div>
                                <span>{{ $pct }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($canReview)
                    <div class="add-review-box">
                        <h3>أضف تقييمك وتعليقك عن الدورة</h3>
                        <form method="POST" action="{{ route('centers.general.course.review', [$center, $course]) }}">
                            @csrf
                            <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', 5) }}">
                            <label class="form-label">اختر تقييمك بالنجوم:</label>
                            <div class="star-rating-selector" id="starSelector">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button" class="star-btn" data-val="{{ $i }}">★</button>
                                @endfor
                                <span class="star-text-feedback" id="starFeedback"></span>
                            </div>
                            <label class="form-label">تعليقك وتجربتك عن الدورة:</label>
                            <textarea name="comment" rows="3" class="reg-input" required minlength="5" maxlength="1500"
                                placeholder="شاركنا رأيك في وضوح الشرح والمحتوى...">{{ old('comment') }}</textarea>
                            @error('comment')<div class="reg-error">{{ $message }}</div>@enderror
                            <button type="submit" class="btn-center-programs" style="margin-top:14px; padding:11px 26px;">نشر التقييم</button>
                        </form>
                    </div>
                @elseif($enrolled)
                    <p class="review-note">شكراً، لقد قمت بتقييم هذه الدورة.</p>
                @else
                    <p class="review-note">يمكن للمسجلين في الدورة فقط إضافة تقييم.</p>
                @endif

                <div class="reviews-list">
                    @forelse($reviews as $r)
                        @php $rn = $r->reviewer_name ?: ($names[$r->user_id] ?? 'طالب'); @endphp
                        <div class="review-item">
                            <div class="review-header">
                                <div class="reviewer-meta">
                                    <div class="reviewer-avatar">{{ mb_substr($rn, 0, 2) }}</div>
                                    <div class="reviewer-details"><h5>{{ $rn }}</h5></div>
                                </div>
                                <div class="review-stars-date">
                                    <div class="review-stars">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</div>
                                    <span class="review-date">{{ $r->created_at->locale('ar')->diffForHumans() }}</span>
                                </div>
                            </div>
                            <p class="review-text">{{ $r->comment }}</p>
                            @if($r->response)
                                <div class="review-reply"><strong>رد المركز:</strong> {{ $r->response }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="centers-empty">لا توجد تقييمات بعد، كن أول من يقيّم الدورة.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="center-detail-side">
            <section class="detail-box">
                <h2>معلومات الدورة</h2>
                <div class="cd-info">
                    @if($course->duration)<div><span>المدة الزمنية</span><strong>{{ $course->duration }} {{ $unit }}</strong></div>@endif
                    @if($course->level)<div><span>المستوى</span><strong>{{ $course->level }}</strong></div>@endif
                    @if($mode)<div><span>نمط الحضور</span><strong>{{ $mode }}</strong></div>@endif
                    @if($course->capacity)<div><span>عدد المقاعد</span><strong>{{ $course->capacity }}</strong></div>@endif
                    @if($instructor)<div><span>المدرب</span><strong>{{ $instructor->name }}</strong></div>@endif
                    <div><span>المركز</span><strong>{{ $center->name }}</strong></div>
                </div>
            </section>
        </aside>
    </div>
</main>

{{-- WELCOME POPUP (يظهر بعد الضغط على تسجيل) --}}
<div class="centers-modal-overlay {{ session('welcome') ? 'active' : '' }}" id="welcomeModal">
    <div class="centers-modal-card" style="max-width:480px; text-align:center;">
        <div class="modal-card-body" style="padding:40px 32px;">
            <div class="welcome-emoji">🎉</div>
            <h3 style="font-size:24px; font-weight:900; margin-bottom:10px;">أهلاً وسهلاً {{ auth()->user()->name ?? '' }}!</h3>
            <p style="color:var(--text-muted); line-height:1.8; margin-bottom:24px;">
                تم تسجيلك بنجاح في «{{ session('welcome') ?? $course->title }}». سيتواصل معك فريق {{ $center->name }} قريباً بتفاصيل البدء.
            </p>
            <button type="button" class="btn-center-programs" style="padding:12px 36px;" onclick="document.getElementById('welcomeModal').classList.remove('active')">تمام</button>
        </div>
    </div>
</div>

<script src="{{ asset('js/footer-index.js') }}"></script>
<script>
    ['welcomeModal', 'formModal'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('click', e => { if (e.target === el) el.classList.remove('active'); });
    });
</script>
<script>
    (function () {
        const btns = document.querySelectorAll('#starSelector .star-btn');
        const input = document.getElementById('ratingInput');
        const fb = document.getElementById('starFeedback');
        if (!btns.length || !input) return;
        const labels = {1:'ضعيف جداً (1/5)',2:'مقبول (2/5)',3:'جيد (3/5)',4:'جيد جداً (4/5)',5:'ممتاز جداً (5/5)'};
        function paint(v) { btns.forEach(b => b.classList.toggle('active', +b.dataset.val <= v)); fb.textContent = labels[v] || ''; }
        btns.forEach(b => b.addEventListener('click', () => { input.value = b.dataset.val; paint(+b.dataset.val); }));
        paint(+input.value || 5);
    })();
</script>
<script src="{{ asset('js/floating-widgets.js') }}"></script>
</body>
</html>