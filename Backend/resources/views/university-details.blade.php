

@extends('layouts.app')

<title>{{ $university->name }} — NextStep AI</title>
@section('hide_footer', true)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/university-details.css') }}">
<link rel="stylesheet" href="{{ asset('css/footer.css') }}">
@endpush

@section('content')
    {{-- محتوى الصفحة فقط --}}
@endsection


<body>

{{-- ======================= HEADER ======================= --}}


{{-- ======================= HERO / COVER & HERO CARD ======================= --}}
<div class="uni-hero-wrapper">

  {{-- BACK LINK BUTTON --}}
  <div class="back-link-overlay">
    <a href="{{ route('universities.index') }}" class="back-link-btn">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
      الرجوع لكل الجامعات
    </a>
  </div>

  <div class="hero-card-container">

    {{-- COVER IMAGE --}}
    <div class="uni-cover">
      <div class="cover-img">
        @if($university->cover_image)
          <img id="uniCoverImg" src="{{ asset('storage/' . $university->cover_image) }}" alt="غلاف {{ $university->name }}" class="cover-img-real">
        @endif
      </div>
    </div>

    {{-- HERO INFO CARD --}}
    <div class="hero-card">

      <div class="hero-card-top">
        {{-- LOGO --}}
        <div class="uni-logo-box">
          @if($university->logo)
            <img id="uniLogo" src="{{ asset('storage/' . $university->logo) }}" alt="شعار {{ $university->name }}" class="uni-logo-img">
          @else
            <svg id="uniLogoFallback" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
          @endif
        </div>

        {{-- TEXT / META --}}
        <div class="hero-card-text">
          <h1 id="uniName">{{ $university->name }}</h1>
          <div class="uni-meta">
            <span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <span id="uniLocation">{{ $university->location ?? 'غير محدد' }}</span>
            </span>
            @if($university->website_url)
            <span id="uniWebsiteRow">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>
              <a id="uniWebsiteLink" href="{{ $university->website_url }}" target="_blank" rel="noopener">الموقع الرسمي</a>
            </span>
            @endif
          </div>
        </div>
      </div>

      {{-- STATS BOXES --}}
      <div class="hero-stats-group">
        <div class="stat-item">
          <div class="stat-icon-bg purple-bg">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          </div>
          <div><b id="statDeanships">{{ $university->isCollege() ? $deanshipsCount : $facultiesCount }}</b><span>{{ $university->isCollege() ? 'عمادة' : 'كلية' }}</span></div>
        </div>
        <div class="stat-item">
          <div class="stat-icon-bg blue-bg">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/><path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/></svg>
          </div>
          <div><b id="statMajors">{{ $totalMajorsCount }}</b><span>تخصص</span></div>
        </div>
        <div class="stat-item">
          <div class="stat-icon-bg green-bg">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div><b id="statStudents">{{ $university->students_count ?? '—' }}</b><span>طالب</span></div>
        </div>
      </div>

      {{-- CONTACT & SOCIAL MEDIA ROW --}}
      <div class="hero-contact-row">
        <div class="contact-inline">
          <span id="contactPhoneInline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.62 2.6a2 2 0 0 1-.45 2.11L8.09 9.62a16 16 0 0 0 6 6l1.19-1.19a2 2 0 0 1 2.11-.45c.83.29 1.7.5 2.6.62A2 2 0 0 1 22 16.92z"/></svg>
            <span>{{ $university->contact_info ?? 'غير متوفر' }}</span>
          </span>
          @if($university->email ?? false)
          <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 6l-10 7L2 6"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
            <span>{{ $university->email }}</span>
          </span>
          @endif
        </div>

        <div class="hero-social">
          <a href="{{ $university->facebook_url ?? '#' }}" target="_blank" rel="noopener" aria-label="فيسبوك"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
          <a href="{{ $university->instagram_url ?? '#' }}" target="_blank" rel="noopener" aria-label="انستغرام"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg></a>
          <a href="{{ $university->youtube_url ?? '#' }}" target="_blank" rel="noopener" aria-label="يوتيوب"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9l5 3-5 3z" fill="currentColor" stroke="none"/></svg></a>
        </div>
      </div>

    </div>
  </div>
</div>

{{-- ======================= TABS BAR ======================= --}}
<div class="tabs-container" id="tabsContainer">
  <div class="uni-tabs" role="tablist">
    <button class="uni-tab active" data-tab="about" type="button">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      الجامعة
    </button>
            @unless($university->isCollege())
            <button class="uni-tab" data-tab="colleges" type="button">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      الكليات ({{ $facultiesCount }})
            </button>
            @endunless
    <button class="uni-tab" data-tab="deanships" type="button">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"/></svg>
      العمادات ({{ $deanshipsCount }})
    </button>
            <button class="uni-tab" data-tab="majors" type="button" style="display:none;" aria-hidden="true" tabindex="-1">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"/></svg>
      التخصصات ({{ $totalMajorsCount }})
    </button>
    <button class="uni-tab" data-tab="news" type="button">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2"/></svg>
      الأخبار
    </button>
    <button class="uni-tab" data-tab="contact" type="button">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      التواصل
    </button>
  </div>
</div>

{{-- ======================= CONTENT PANELS ======================= --}}
<div class="uni-content" id="uniContent">

  {{-- ---- نبذة عن الجامعة ---- --}}
  <div class="uni-panel" data-panel="about">
    <div class="about-layout">

      {{-- العمود الأيمن (الرئيسي) --}}
      <div class="about-main-card">
        <h3 class="section-title">نبذة عن الجامعة</h3>
        <p id="uniDescription" class="about-desc-text">{{ $university->description ?? 'لا يوجد وصف حالياً.' }}</p>

        <div class="uni-feature-row">
          <div class="uni-feature-chip f-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M9 14L6 22l6-3 6 3-3-8"/></svg>
            برامج أكاديمية معتمدة
          </div>
          <div class="uni-feature-chip f-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
            مرافق حديثة وتجهيزات
          </div>
          <div class="uni-feature-chip f-purple">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>
            فرص تبادل طلابي عالمية
          </div>
          <div class="uni-feature-chip f-orange">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-3V5a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v2H8a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg>
            دعم وتوجيه مهني
          </div>
        </div>

        {{-- الرؤية والرسالة --}}
        @if($university->vision_mission)
        <div class="vision-card-styled" id="uniVisionSection">
          <div class="vision-header">
            <div class="vision-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V17h6v-1.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>
            </div>
            <span class="vision-title">الرؤية والرسالة</span>
          </div>
          <p id="uniVisionMission" class="vision-text">{{ $university->vision_mission }}</p>
        </div>
        @endif

        {{-- CTA Buttons --}}
        <div class="uni-cta-row">
          <button class="uni-tab-jump btn-outline-contact" data-jump="contact" type="button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.62 2.6a2 2 0 0 1-.45 2.11L8.09 9.62a16 16 0 0 0 6 6l1.19-1.19a2 2 0 0 1 2.11-.45c.83.29 1.7.5 2.6.62A2 2 0 0 1 22 16.92z"/></svg>
            تواصل معنا
          </button>
          <button type="button" class="btn-primary-match" id="matchTriggerBtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
            اعرف نسبة توافقك مع الجامعة
          </button>
        </div>
      </div>

      {{-- العمود الأيسر (معلومات سريعة) --}}
      <div class="quick-facts-card">
        <h3>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
          معلومات سريعة
        </h3>
        <div class="fact-list">
          <div class="fact-item">
            <div class="fact-label-group">
              <span class="fact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8l6 6M4 14l6-6 2 2M2 5h12M7 2v3M22 22l-5-10-5 10M14 18h6"/></svg></span>
              <span>لغة الدراسة</span>
            </div>
            <span class="fact-value">{{ $university->study_language ?? 'عربي / إنجليزي' }}</span>
          </div>

          <div class="fact-item">
            <div class="fact-label-group">
              <span class="fact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16"/></svg></span>
              <span>نوع القطاع</span>
            </div>
            <span class="fact-value" id="factSectorValue">{{ method_exists($university, 'isCollege') && $university->isCollege() ? 'كلية مستقلة' : 'جامعة أكاديمية' }}</span>
          </div>

          <div class="fact-item">
            <div class="fact-label-group">
              <span class="fact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>
              <span>{{ $university->isCollege() ? 'عدد العمادات' : 'عدد الكليات' }}</span>
            </div>
            <span class="fact-value" id="uniDeanshipsCount">{{ $university->isCollege() ? $deanshipsCount : $facultiesCount }}</span>
          </div>

          <div class="fact-item">
            <div class="fact-label-group">
              <span class="fact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
              <span>الموقع</span>
            </div>
            <span class="fact-value" id="factLocationValue">{{ $university->location ?? 'غير محدد' }}</span>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- ---- الكليات ---- --}}
  <div class="uni-panel" data-panel="colleges" style="display:none;">
    <div class="deanships-grid" id="collegesGrid">
      @forelse($university->faculties as $faculty)
        <div class="fact-item faculty-option" data-faculty-id="{{ $faculty->id }}" role="button" tabindex="0" style="border:1px solid #ddd; padding:15px; margin-bottom:10px; border-radius:8px;">
          <h4>{{ $faculty->name }}</h4>
          <small>عدد التخصصات: {{ $faculty->majors->count() }}</small>
        </div>
      @empty
        <div class="no-results">لا توجد كليات معروضة حالياً.</div>
      @endforelse
    </div>
  </div>

  {{-- ---- العمادات ---- --}}
  <div class="uni-panel" data-panel="deanships" style="display:none;">
    <p class="deanships-intro">{{ $university->isCollege() ? 'اختر العمادة لعرض التخصصات التابعة لها.' : 'اختر كلية للوصول إلى عماداتها، ثم اختر العمادة لعرض تخصصاتها.' }}</p>

    <div class="deanships-filter-bar" id="deanshipsFilterBar" style="{{ $deanshipsCount > 0 ? '' : 'display:none;' }}">
      <input type="text" id="deanshipSearch" placeholder="ابحث عن عمادة أو كلية...">
      <select id="deanshipsFilterSelect" class="deanships-filter-select" {{ $university->isCollege() ? 'style=display:none;' : '' }}>
        <option value="all">كل الكليات</option>
        @foreach($university->faculties as $faculty)
          <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
        @endforeach
      </select>
      <span class="deanships-count" id="deanshipsCount">{{ $deanshipsCount }} عمادة</span>
    </div>

    <div class="deanships-grid" id="deanshipsGrid">
      @forelse($university->deanships as $deanship)
        <div class="fact-item deanship-option" data-deanship-id="{{ $deanship->id }}" data-faculty-id="{{ $deanship->faculty_id ?? '' }}" role="button" tabindex="0" style="border:1px solid #ddd; padding:15px; margin-bottom:10px; border-radius:8px;">
          <h4>{{ $deanship->name }}</h4>
          <small>عدد التخصصات: {{ $deanship->majors->count() }}</small>
        </div>
      @empty
        <div class="no-results">لا توجد عمادات معروضة حالياً.</div>
      @endforelse
    </div>
  </div>

  {{-- ---- التخصصات ---- --}}
  <div class="uni-panel" data-panel="majors" style="display:none;">
    <div class="majors-toolbar">
      <input type="text" id="majorSearch" placeholder="ابحث عن تخصص...">
      <select id="majorCollegeFilter" class="majors-college-filter">
        <option value="all">كل الكليات</option>
        @foreach($university->faculties as $faculty)
          <option value="{{ $faculty->name }}">{{ $faculty->name }}</option>
        @endforeach
      </select>
      <span class="majors-count" id="majorsCount">{{ $totalMajorsCount }} تخصص</span>
    </div>

 <div class="majors-grid" id="majorsGrid">
  @php
    $hasMajors = false;
    $favoriteMajorIds = auth()->check()
        ? auth()->user()->favorites()->where('favorite_type', 'major')->pluck('favorite_id')->all()
        : [];
  @endphp

  {{-- تخصصات مرتبطة بالكلية مباشرة --}}
  @foreach($university->faculties as $faculty)
    @foreach($faculty->majors->whereNull('deanship_id') as $major)
      @php $hasMajors = true; @endphp
      @include('partials.major-card', ['major' => $major, 'groupName' => $faculty->name, 'attr' => 'data-faculty-id='.$faculty->id])
    @endforeach
  @endforeach

  {{-- تخصصات العمادات --}}
  @foreach($university->deanships as $deanship)
    @foreach($deanship->majors as $major)
      @php $hasMajors = true; @endphp
      @include('partials.major-card', ['major' => $major, 'groupName' => $deanship->name, 'attr' => 'data-deanship-id='.$deanship->id])
    @endforeach
  @endforeach

  @if(!$hasMajors)
    <div class="no-results">لا توجد تخصصات مسجلة لهذه الجامعة.</div>
  @endif
</div>
  </div>

  {{-- ---- الأخبار ---- --}}
  <div class="uni-panel" data-panel="news" style="display:none;">
    <div class="news-grid">
      @forelse(($universityNews ?? []) as $news)
        <div class="news-card">
          <div class="news-thumb">
            <img src="{{ $news->image ? asset('storage/'.$news->image) : 'https://picsum.photos/id/24/600/400' }}" alt="{{ $news->title }}">
          </div>
          <div class="news-body">
            <div class="news-date">{{ $news->created_at->format('d F Y') }}</div>
            <h4>{{ $news->title }}</h4>
          </div>
        </div>
      @empty
        <div class="news-card">
          <div class="news-thumb"><img src="https://picsum.photos/id/24/600/400" alt="تسجيل"></div>
          <div class="news-body">
            <div class="news-date">10 يوليو 2026</div>
            <h4>فتح باب التسجيل للفصل الدراسي القادم</h4>
          </div>
        </div>
        <div class="news-card">
          <div class="news-thumb"><img src="https://picsum.photos/id/20/600/400" alt="منح"></div>
          <div class="news-body">
            <div class="news-date">2 يوليو 2026</div>
            <h4>إطلاق منح دراسية جديدة للطلبة المتفوقين</h4>
          </div>
        </div>
        <div class="news-card">
          <div class="news-thumb"><img src="https://picsum.photos/id/0/600/400" alt="مختبر"></div>
          <div class="news-body">
            <div class="news-date">28 يونيو 2026</div>
            <h4>افتتاح مختبر جديد لكلية الهندسة</h4>
          </div>
        </div>
      @endforelse
    </div>
  </div>

  {{-- ---- التواصل ---- --}}
  <div class="uni-panel" data-panel="contact" style="display:none;">
    <div class="contact-grid">
      <div class="contact-box">
        <div class="c-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 6l-10 7L2 6"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg></div>
        <div>
          <div class="c-label">الموقع الإلكتروني</div>
          <div class="c-value" id="contactWebsite">
            @if($university->website_url)
              <a href="{{ $university->website_url }}" target="_blank" rel="noopener">{{ $university->website_url }}</a>
            @else
              غير متوفر
            @endif
          </div>
        </div>
      </div>
      <div class="contact-box">
        <div class="c-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><div class="c-label">العنوان</div><div class="c-value" id="contactLocation">{{ $university->location ?? '—' }}</div></div>
      </div>
      @if($university->contact_info)
      <div class="contact-box">
        <div class="c-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.62 2.6a2 2 0 0 1-.45 2.11L8.09 9.62a16 16 0 0 0 6 6l1.19-1.19a2 2 0 0 1 2.11-.45c.83.29 1.7.5 2.6.62A2 2 0 0 1 22 16.92z"/></svg></div>
        <div><div class="c-label">الهاتف</div><div class="c-value">{{ $university->contact_info }}</div></div>
      </div>
      @endif
    </div>
  </div>

</div>

{{-- ======================= شريط إجراءات سفلي ثابت ======================= --}}
<div class="bottom-action-bar">
  @auth
    @php($universitySaved = auth()->user()->favorites()->where('favorite_type', 'university')->where('favorite_id', $university->id)->exists())
    <form method="POST" action="{{ route($universitySaved ? 'favorites.destroy' : 'favorites.store', ['type' => 'university', 'id' => $university->id]) }}">
      @csrf
      @if($universitySaved) @method('DELETE') @endif
      <button class="bb-btn" id="saveBtn" type="submit" data-university-id="{{ $university->id }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
        <span>{{ $universitySaved ? 'إزالة من المفضلة' : 'حفظ الجامعة' }}</span>
      </button>
    </form>
  @else
    <a class="bb-btn" href="{{ route('login') }}"><span>سجل الدخول لحفظ الجامعة</span></a>
  @endauth




  <button class="bb-btn bb-primary" id="exploreBtn" type="button" data-jump="majors">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
    <span>استكشف التخصصات المتاحة</span>
  </button>
</div>

{{-- ======================= GENERIC MODAL ======================= --}}
<div class="modal-overlay" id="genericModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3 id="modalTitle">العنوان</h3>
      <button class="modal-close" id="modalCloseBtn" type="button" aria-label="إغلاق">&times;</button>
    </div>
    <div class="modal-body">
      <div class="modal-grid" id="modalGrid"></div>
    </div>
  </div>
</div>

{{-- ======================= MATCH PERCENTAGE MODAL ======================= --}}
<div class="match-modal-overlay" id="matchModalOverlay" data-university-id="{{ $university->id }}">
  <div class="match-modal-box">

    <button class="match-modal-close" id="matchModalClose" type="button" aria-label="إغلاق">&times;</button>

    <div class="match-modal-state" id="matchStateFound" style="display:none;">
      <div class="match-modal-circle">
        <div class="match-modal-pct" id="matchPct">—<span>%</span></div>
      </div>
      <span class="match-modal-tier" id="matchTierLabel">—</span>
      <h3 id="matchMajorName">—</h3>
      <p id="matchMajorDesc">—</p>
      <div class="match-modal-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 16v-4M12 8h.01"/><circle cx="12" cy="12" r="10"/></svg>
        <span>هذه النسبة محسوبة بناءً على نتيجة آخر استبيان ذكي</span>
      </div>
      <a href="{{ Route::has('pages.results') ? route('pages.results') : '#' }}" class="match-modal-retake">شاهدي التفاصيل الكاملة ←</a>
    </div>

    <div class="match-modal-state" id="matchStateGeneric" style="display:none;">
      <div class="match-modal-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
      </div>
      <h3>لا توجد نسبة توافق محسوبة مع هذه الجامعة تحديداً</h3>
      <p>
        بناءً على نتيجة استبيانك، أقرب تخصص لك هو
        <b id="matchGenericMajor">—</b>
        بنسبة توافق
        <b id="matchGenericPercent">—%</b>.
        أعيدي الاختبار لنتمكن من حساب نسبة توافق دقيقة مع هذه الجامعة بالذات.
      </p>
      <a href="{{ Route::has('pages.results') ? route('pages.results') : '#' }}" class="match-modal-retake">شاهدي نتيجتك الكاملة ←</a>
    </div>

    <div class="match-modal-state" id="matchStateEmpty" style="display:none;">
      <div class="match-modal-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V17h6v-1.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>
      </div>
      <h3>لم يتم إجراء الاستبيان الذكي بعد</h3>
      <p>أجري الاستبيان الذكي لنتمكن من حساب نسبة توافقك مع هذه الجامعة والتخصص المناسب لك.</p>
      <a href="{{ Route::has('pages.quiz') ? route('pages.quiz') : '#' }}" class="match-modal-retake">ابدئي الاستبيان الآن</a>
    </div>

  </div>
</div>

{{-- ======================= FOOTER ======================= --}}

{{-- ======================= PAGE SCRIPT ======================= --}}
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const majorsTab = document.querySelector('.uni-tab[data-tab="majors"]');
    const deanshipFilter = document.getElementById('deanshipsFilterSelect');
    const exploreButton = document.getElementById('exploreBtn');
    let selectedDeanshipId = null;
    let selectedFacultyId = null;

    function switchTab(target) {
      if (target === 'majors' && !selectedDeanshipId && !selectedFacultyId) target = 'deanships';

      document.querySelectorAll('.uni-tab').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.uni-panel').forEach(panel => panel.style.display = 'none');

      const tabBtn = document.querySelector(`.uni-tab[data-tab="${target}"]`);
      if (tabBtn) tabBtn.classList.add('active');

      const panel = document.querySelector(`[data-panel="${target}"]`);
      if (panel) panel.style.display = 'block';
    }

    function resetDeanshipSelection() {
      selectedDeanshipId = null;
      selectedFacultyId = null;
      majorsTab.style.display = 'none';
      majorsTab.setAttribute('aria-hidden', 'true');
      majorsTab.tabIndex = -1;
      exploreButton.dataset.jump = 'deanships';
      exploreButton.querySelector('span').textContent = 'استكشف العمادات';
    }

    function selectDeanship(item) {
      selectedDeanshipId = item.dataset.deanshipId;
      selectedFacultyId = null;
      const majorCards = [...document.querySelectorAll('#majorsGrid .major-card')];
      let visibleCount = 0;

      majorCards.forEach(card => {
        const matchesDeanship = card.dataset.deanshipId === selectedDeanshipId;
        card.style.display = matchesDeanship ? '' : 'none';
        if (matchesDeanship) visibleCount++;
      });

      const grid = document.getElementById('majorsGrid');
      let emptyMessage = grid.querySelector('.deanship-empty');
      if (!visibleCount && !emptyMessage) {
        emptyMessage = document.createElement('div');
        emptyMessage.className = 'no-results deanship-empty';
        emptyMessage.textContent = 'لا توجد تخصصات مسجلة لهذه العمادة.';
        grid.appendChild(emptyMessage);
      } else if (visibleCount && emptyMessage) {
        emptyMessage.remove();
      }

      const count = document.getElementById('majorsCount');
      if (count) count.textContent = `${visibleCount} تخصص`;
      majorsTab.style.display = '';
      majorsTab.removeAttribute('aria-hidden');
      majorsTab.removeAttribute('tabindex');
      exploreButton.dataset.jump = 'majors';
      exploreButton.querySelector('span').textContent = 'استكشف التخصصات المتاحة';
      switchTab('majors');
    }

    function selectFaculty(item) {
      resetDeanshipSelection();
      selectedFacultyId = item.dataset.facultyId;
      deanshipFilter.value = selectedFacultyId;
      filterDeanships();

      const majorCards = [...document.querySelectorAll('#majorsGrid .major-card')];
      let visibleCount = 0;
      majorCards.forEach(card => {
        const matchesFaculty = card.dataset.facultyId === selectedFacultyId;
        card.style.display = matchesFaculty ? '' : 'none';
        if (matchesFaculty) visibleCount++;
      });

      const count = document.getElementById('majorsCount');
      if (count) count.textContent = `${visibleCount} تخصص`;
      if (visibleCount) {
        majorsTab.style.display = '';
        majorsTab.removeAttribute('aria-hidden');
        majorsTab.removeAttribute('tabindex');
        exploreButton.dataset.jump = 'majors';
        exploreButton.querySelector('span').textContent = 'استكشف تخصصات الكلية';
        switchTab('majors');
      } else {
        switchTab('deanships');
      }
    }

    resetDeanshipSelection();

    // Tab switching logic
    document.querySelectorAll('.uni-tab, .uni-tab-jump, [data-jump]').forEach(el => {
      el.addEventListener('click', () => {
        const target = el.getAttribute('data-tab') || el.getAttribute('data-jump');
        if (!target) return;
        switchTab(target);
      });
    });

    document.querySelectorAll('.faculty-option').forEach(item => {
      const openFaculty = () => selectFaculty(item);
      item.addEventListener('click', openFaculty);
      item.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          openFaculty();
        }
      });
    });

    document.querySelectorAll('.deanship-option').forEach(item => {
      const openDeanship = () => selectDeanship(item);
      item.addEventListener('click', openDeanship);
      item.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          openDeanship();
        }
      });
    });

    // Deanships filtering logic
    const deanshipSearch = document.getElementById('deanshipSearch');
    const deanshipsFilterSelect = document.getElementById('deanshipsFilterSelect');
    function filterDeanships() {
      const term = (deanshipSearch?.value || '').trim().toLowerCase();
      const facultyId = deanshipsFilterSelect?.value || 'all';
      document.querySelectorAll('#deanshipsGrid .fact-item').forEach(item => {
        const matchesText = item.textContent.toLowerCase().includes(term);
        const matchesFaculty = facultyId === 'all' || item.dataset.facultyId === facultyId;
        item.style.display = (matchesText && matchesFaculty) ? '' : 'none';
      });
    }
    deanshipSearch?.addEventListener('input', filterDeanships);
    deanshipFilter?.addEventListener('change', () => {
      resetDeanshipSelection();
      filterDeanships();
    });

    // Majors filtering logic
    const majorSearch = document.getElementById('majorSearch');
    const majorCollegeFilter = document.getElementById('majorCollegeFilter');
    function filterMajors() {
      const term = (majorSearch?.value || '').trim().toLowerCase();
      const college = majorCollegeFilter?.value || 'all';
      document.querySelectorAll('#majorsGrid .major-card').forEach(card => {
        const matchesText = card.dataset.name.toLowerCase().includes(term);
        const cardCollege = card.querySelector('.major-college')?.textContent.trim();
        const matchesCollege = college === 'all' || cardCollege === college;
        card.style.display = (matchesText && matchesCollege) ? '' : 'none';
      });
    }
    majorSearch?.addEventListener('input', filterMajors);
    majorCollegeFilter?.addEventListener('change', filterMajors);

    // Match Modal functionality
    const matchTriggerBtn = document.getElementById('matchTriggerBtn');
    const matchModalOverlay = document.getElementById('matchModalOverlay');
    const matchModalClose = document.getElementById('matchModalClose');
    matchTriggerBtn?.addEventListener('click', () => matchModalOverlay?.classList.add('active'));
    matchModalClose?.addEventListener('click', () => matchModalOverlay?.classList.remove('active'));
  });
</script>

</body>
</html>
