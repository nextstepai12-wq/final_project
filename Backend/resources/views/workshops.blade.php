@extends('layouts.app')

@section('title', 'ورشات العمل | NextStep AI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/workshops.css') }}">
@endpush

@section('content')
@php
  $modes = ['onsite' => 'حضوري', 'online' => 'أونلاين', 'hybrid' => 'هجين'];
  $upCount   = $workshops->where('is_upcoming', true)->count();
  $pastCount = $workshops->where('is_upcoming', false)->count();
@endphp

<main class="public-page-wrapper">

  @if (session('status'))<div style="margin:12px auto;max-width:1100px;padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#047857;font-weight:700;">{{ session('status') }}</div>@endif
  @if (session('error'))<div style="margin:12px auto;max-width:1100px;padding:12px 16px;border-radius:12px;background:#FEF2F2;border:1px solid #FECACA;color:#B91C1C;font-weight:700;">{{ session('error') }}</div>@endif

  {{-- 1) البانر --}}
  <section class="workshops-hero">
    <div class="hero-badge-pill"><span class="hero-badge-dot"></span><span>
أكاديمية NextStep AI التطبيقية • ورشات العمل 2026</span></div>
    <h1>ورشات عمل تطبيقية <span class="highlight-cyan">من المنصة ومراكز التدريب</span></h1>
    <p>ورشات مباشرة وتسجيلات كاملة ينظمها فريق المنصة ومراكز التدريب المعتمدة. سجّلي مقعدك أو شاهدي التسجيلات في أي وقت.</p>

    <div class="hero-search-box">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
      <input type="text" class="hero-search-input" id="workshopSearchInput" placeholder="ابحث باسم الورشة، المحاضر، الجهة المنظمة أو الموضوع..." oninput="filterWorkshops()">
      <button type="button" class="hero-search-btn" onclick="filterWorkshops()">بحث</button>
    </div>
  </section>

  {{-- 2) إحصائيات سريعة (من الداتابيس) --}}
  <section class="workshops-stats-grid">
    <div class="ws-stat-card">
      <div class="ws-stat-icon-wrap blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg></div>
      <div class="ws-stat-info"><h4>{{ $workshops->count() }}</h4><p>إجمالي الورشات</p></div>
    </div>
    <div class="ws-stat-card">
      <div class="ws-stat-icon-wrap amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div>
      <div class="ws-stat-info"><h4>{{ $upCount }}</h4><p>ورشات قادمة</p></div>
    </div>
    <div class="ws-stat-card">
      <div class="ws-stat-icon-wrap emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polygon points="10 8 16 12 10 16 10 8"></polygon></svg></div>
      <div class="ws-stat-info"><h4>{{ $pastCount }}</h4><p>تسجيلات متاحة</p></div>
    </div>
    <div class="ws-stat-card">
      <div class="ws-stat-icon-wrap purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg></div>
      <div class="ws-stat-info"><h4>{{ $workshops->sum('registered_count') }}</h4><p>مقعد محجوز</p></div>
    </div>
  </section>

  {{-- 3) الفلاتر --}}
  <section class="workshops-filter-section">
    <div class="filter-header-bar">
      <div class="filter-tabs-row" id="workshopStatusTabs">
        <button type="button" class="filter-tab-pill active" onclick="setStatus('all', this)">جميع الورشات ({{ $workshops->count() }})</button>
        <button type="button" class="filter-tab-pill" onclick="setStatus('upcoming', this)">ورشات قادمة ({{ $upCount }})</button>
        <button type="button" class="filter-tab-pill" onclick="setStatus('ended', this)">تسجيلات الورشات ({{ $pastCount }})</button>
      </div>
      <div class="results-count-pill" id="workshopsCountBadge">عرض {{ $workshops->count() }} ورشة</div>
    </div>

    <div class="filter-dropdowns-row">
      <div class="select-input-wrapper">
        <select class="filter-select" id="sourceSelect" onchange="filterWorkshops()">
          <option value="all">كل الجهات المنظمة</option>
          <option value="platform">ورشات المنصة</option>
          <option value="center">ورشات المراكز</option>
        </select>
      </div>
      <div class="select-input-wrapper">
        <select class="filter-select" id="categorySelect" onchange="filterWorkshops()">
          <option value="all">كل المجالات</option>
          @foreach ($categories as $cat)<option value="{{ $cat }}">{{ $cat }}</option>@endforeach
        </select>
      </div>
      <div class="select-input-wrapper">
        <select class="filter-select" id="levelSelect" onchange="filterWorkshops()">
          <option value="all">جميع المستويات</option>
          <option value="مبتدئ">مبتدئ</option>
          <option value="متوسط">متوسط</option>
          <option value="متقدم">متقدم</option>
        </select>
      </div>
      <div class="select-input-wrapper">
        <select class="filter-select" id="modeSelect" onchange="filterWorkshops()">
          <option value="all">كل أنماط الحضور</option>
          <option value="onsite">حضوري</option>
          <option value="online">أونلاين</option>
          <option value="hybrid">هجين</option>
        </select>
      </div>
      <button type="button" class="btn-reset-filters" onclick="resetWorkshopsFilters()"><span>إعادة الضبط</span></button>
    </div>
  </section>

  {{-- 4) البطاقات --}}
  <div class="workshops-cards-grid" id="workshopsCardsContainer">
    @foreach ($workshops as $w)
      @php $isReg = in_array($w->id, $registeredIds); $full = $w->capacity && $w->registered_count >= $w->capacity; @endphp
      <article class="workshop-card"
               data-status="{{ $w->is_upcoming ? 'upcoming' : 'ended' }}"
               data-source="{{ $w->center_id ? 'center' : 'platform' }}"
               data-mode="{{ $w->delivery_mode }}"
               data-category="{{ $w->category }}"
               data-level="{{ $w->level }}"
               data-search="{{ mb_strtolower($w->title . ' ' . $w->description . ' ' . $w->instructor_name . ' ' . $w->organizer_name . ' ' . $w->category . ' ' . implode(' ', $w->topics_list)) }}">
@if ($w->thumb_url)
<div class="ws-thumb-wrapper">
  <img src="{{ $w->thumb_url }}" alt="{{ $w->title }}" class="ws-thumb-img" loading="lazy"
       onerror="this.onerror=null;this.src=this.src.replace('maxresdefault','hqdefault')">
  <div class="ws-thumb-overlay"></div>

  <div class="ws-floating-badges">
    <span class="ws-domain-badge">{{ $w->category ?: 'ورشة' }}</span>
    @if ($w->is_upcoming)
      <span class="ws-status-badge upcoming"><span class="status-dot-pulse"></span>مباشرة قادمة</span>
    @else
      <span class="ws-status-badge ended">
        <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
        مسجلة 4K
      </span>
    @endif
  </div>

  <div class="ws-timing-float">
    <div class="ws-timing-item">
      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
      <span>{{ $w->is_upcoming ? \Carbon\Carbon::parse($w->starts_at)->translatedFormat('j F Y • h:i A') : ($w->duration ?: '') }}</span>
    </div>
    @if ($w->level)
      <span style="background:rgba(255,255,255,0.2);padding:2px 8px;border-radius:6px;font-size:11px;">{{ $w->level }}</span>
    @endif
  </div>
</div>
@endif

        <div class="workshop-card-body">
          @unless ($w->thumb_url)
          <div class="ws-floating-badges" style="position:static;margin-bottom:10px;">
            <span class="ws-domain-badge">{{ $w->category ?: 'ورشة' }}</span>
            @if ($w->is_upcoming)
              <span class="ws-status-badge upcoming"><span class="status-dot-pulse"></span>{{ $modes[$w->delivery_mode] ?? 'قادمة' }}</span>
            @else
              <span class="ws-status-badge ended">مسجلة</span>
            @endif
          </div>
          @endunless

          @if ($w->instructor_name)
          <div class="ws-instructor-row">
            <div class="ws-instructor-avatar">{{ mb_substr($w->instructor_name, 0, 1) }}</div>
            <div class="ws-instructor-info"><h5>{{ $w->instructor_name }}</h5><p>{{ $w->instructor_role }}</p></div>
          </div>
          @endif

          <h3>{{ $w->title }}</h3>
          <p style="font-size:12.5px;color:#2166FF;font-weight:700;margin:0 0 6px;">تنظيم: {{ $w->organizer_name }}</p>
          <p class="workshop-card-desc">{{ $w->description }}</p>

          @if (count($w->topics_list))
          <div class="ws-topics-row">
            @foreach (array_slice($w->topics_list, 0, 3) as $t)
              <span class="ws-topic-chip">{{ trim(explode('(', $t)[0]) }}</span>
            @endforeach
          </div>
          @endif

          <div style="font-size:12.5px;color:#64748B;display:flex;flex-direction:column;gap:4px;margin:10px 0;">
            <span>📅 {{ $w->date_label }}</span>
            @if ($w->location)<span>📍 {{ $w->location }}</span>@endif
            @if ($w->is_upcoming && $w->capacity)<span>🎟 {{ $w->registered_count }} / {{ $w->capacity }} مقعد</span>@endif
          </div>

      <div class="workshop-card-footer">
  <span class="ws-certificate-indicator"><span>مجانية</span></span>
<button type="button" class="btn-ws-details" onclick="openDetails({{ $w->id }})">تفاصيل الورشة</button>

@if ($w->phase === 'ended')
  @if ($w->video_id)
    <button type="button" class="btn-ws-primary" onclick="openVideo({{ $w->id }})"><span>مشاهدة التسجيل</span></button>
  @endif
@else
  @guest
    @if ($w->phase === 'upcoming')
      <a href="{{ route('login') }}" class="btn-ws-primary"><span>سجّل دخولك للتسجيل</span></a>
    @else
      <span class="btn-ws-details" style="opacity:.6">جارية الآن</span>
    @endif
  @else
    @if ($w->is_registered)
      @if ($w->join_url)
        <a href="{{ $w->join_url }}" target="_blank" rel="noopener noreferrer" class="btn-ws-primary">
          <span>{{ $w->phase === 'ongoing' ? 'انضم الآن' : 'رابط الورشة' }}</span>
        </a>
      @endif
      <form method="POST" action="{{ route('workshops.cancel', $w->id) }}" style="display:inline">
        @csrf @method('DELETE')
        <button type="submit" class="btn-ws-details">إلغاء التسجيل</button>
      </form>
    @elseif ($w->is_full)
      <span class="btn-ws-details" style="opacity:.6">اكتمل العدد</span>
    @elseif ($w->can_register)
      <form method="POST" action="{{ route('workshops.register', $w->id) }}" style="display:inline">
        @csrf
        <button type="submit" class="btn-ws-primary"><span>حجز مقعد مجاني</span></button>
      </form>
    @else
      <span class="btn-ws-details" style="opacity:.6">التسجيل مغلق</span>
    @endif
  @endguest
@endif
</div>
</article>
@endforeach

  </div>

  <div id="workshopsEmptyState" style="{{ $workshops->isEmpty() ? '' : 'display:none;' }} text-align:center;padding:60px 24px;background:#fff;border-radius:24px;border:1.5px solid var(--border);margin-bottom:40px;">
    <h3 style="color:#0F172A;font-size:18px;font-weight:800;">لا توجد ورشات مطابقة حالياً</h3>
    <p style="color:#64748B;font-size:14px;">جرّبي تغيير الفلاتر أو عودي لاحقاً.</p>
    <button type="button" class="btn-reset-filters" onclick="resetWorkshopsFilters()" style="margin:0 auto;">استعراض كل الورشات</button>
  </div>
</main>

{{-- ========== مودال التفاصيل ========== --}}
<div class="ws-modal-overlay" id="workshopDetailsModal">
  <div class="ws-modal-card">
    <div class="modal-card-header">
      <div>
        <h3 id="dtModalTitle"></h3>
        <p style="font-size:12.5px;color:var(--text-muted);margin:2px 0 0;" id="dtModalSubtitle"></p>
      </div>
      <button type="button" class="modal-close-btn" onclick="closeDetails()">✕</button>
    </div>
    <div class="modal-card-body" id="dtModalBody"></div>
    <div class="modal-card-footer">
      <button type="button" class="btn-reset-filters" onclick="closeDetails()">إغلاق</button>
      <span id="dtModalAction"></span>
    </div>
  </div>
</div>

{{-- ========== مودال الفيديو ========== --}}
<div class="ws-modal-overlay" id="workshopVideoModal">
  <div class="ws-modal-card">
    <div class="modal-card-header">
      <div>
        <h3 id="ytModalHeadingText"></h3>
        <p style="font-size:12.5px;color:var(--text-muted);margin:2px 0 0;">تسجيل كامل للورشة</p>
      </div>
      <button type="button" class="modal-close-btn" onclick="closeVideo()">✕</button>
    </div>
    <div class="modal-card-body">
      <div class="video-player-wrap">
        <iframe id="ytVideoIframe" src="" title="NextStep AI Workshop Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
      <div class="official-channel-pill">
        <div class="channel-info-left">
          <div class="channel-avatar-box">NS</div>
          <div>
            <div style="font-size:14px;font-weight:800;color:#0F172A;">قناة منصة NextStep AI الرسمية</div>
            <div style="font-size:12px;color:#64748B;">مكتبة متجددة لكافة الورشات واللقاءات</div>
          </div>
        </div>
        <a id="btnDirectWatch" href="#" target="_blank" rel="noopener noreferrer" class="btn-ws-primary" style="padding:8px 18px;font-size:12.5px;"><span>فتح في YouTube</span></a>
      </div>
      <div>
        <h4 style="font-size:14.5px;font-weight:800;color:#0F172A;margin-bottom:10px;">أبرز المحاور المشروحة:</h4>
        <ul id="ytModalTopicsList" style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px;"></ul>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const WS = @json($wsData);
  const CSRF = '{{ csrf_token() }}';
  const LOGGED_IN = {{ auth()->check() ? 'true' : 'false' }};
  const LOGIN_URL = '{{ route('login') }}';
  const MODES = {onsite: 'حضوري', online: 'أونلاين', hybrid: 'هجين'};

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
    });
  }

  /* ---------- الفلترة ---------- */
  var currentStatus = 'all';

  function setStatus(s, el) {
    currentStatus = s;
    document.querySelectorAll('#workshopStatusTabs .filter-tab-pill').forEach(function (b) { b.classList.remove('active'); });
    if (el) el.classList.add('active');
    filterWorkshops();
  }

  function filterWorkshops() {
    var q   = (document.getElementById('workshopSearchInput').value || '').trim().toLowerCase();
    var src = document.getElementById('sourceSelect').value;
    var cat = document.getElementById('categorySelect').value;
    var lvl = document.getElementById('levelSelect').value;
    var mod = document.getElementById('modeSelect').value;
    var shown = 0;

    document.querySelectorAll('#workshopsCardsContainer .workshop-card').forEach(function (c) {
      var d = c.dataset;
      var ok = (currentStatus === 'all' || d.status === currentStatus)
            && (src === 'all' || d.source === src)
            && (cat === 'all' || d.category === cat)
            && (lvl === 'all' || (d.level || '').indexOf(lvl) !== -1)
            && (mod === 'all' || d.mode === mod)
            && (!q || d.search.indexOf(q) !== -1);
      c.style.display = ok ? '' : 'none';
      if (ok) shown++;
    });

    document.getElementById('workshopsCountBadge').textContent = 'عرض ' + shown + ' ورشة';
    document.getElementById('workshopsEmptyState').style.display = shown ? 'none' : 'block';
  }

  function resetWorkshopsFilters() {
    document.getElementById('workshopSearchInput').value = '';
    ['sourceSelect', 'categorySelect', 'levelSelect', 'modeSelect'].forEach(function (id) {
      document.getElementById(id).value = 'all';
    });
    setStatus('all', document.querySelector('#workshopStatusTabs .filter-tab-pill'));
  }

  /* ---------- مودال التفاصيل ---------- */
  function topicsHtml(list) {
    return (list || []).map(function (t) {
      return '<li style="font-size:13.5px;color:#334155;display:flex;align-items:flex-start;gap:8px;"><span style="color:var(--primary);font-weight:bold;">•</span><span>' + esc(t) + '</span></li>';
    }).join('');
  }

 function actionHtml(w) {
  if (w.phase === 'ended') {
    return w.video_id
      ? '<button type="button" class="btn-ws-primary" style="padding:10px 24px;" onclick="closeDetails();openVideo(' + w.id + ')">مشاهدة التسجيل الكامل</button>'
      : '';
  }
  if (w.is_registered) {
    var join = w.join_url
      ? '<a href="' + esc(w.join_url) + '" target="_blank" rel="noopener noreferrer" class="btn-ws-primary" style="padding:10px 24px;">' + (w.phase === 'ongoing' ? 'انضمي الآن' : 'رابط الورشة') + '</a> '
      : '';
    return join + '<form method="POST" action="' + w.cancel_url + '" style="display:inline">' +
      '<input type="hidden" name="_token" value="' + CSRF + '"><input type="hidden" name="_method" value="DELETE">' +
      '<button type="submit" class="btn-ws-details">إلغاء التسجيل</button></form>';
  }
  if (!LOGGED_IN) return w.phase === 'upcoming' ? '<a href="' + LOGIN_URL + '" class="btn-ws-primary" style="padding:10px 24px;">سجّل دخولك للتسجيل</a>' : '';
  if (w.full) return '<span class="btn-ws-details" style="opacity:.6">اكتمل العدد</span>';
  if (w.can_register) {
    return '<form method="POST" action="' + w.register_url + '" style="display:inline">' +
      '<input type="hidden" name="_token" value="' + CSRF + '">' +
      '<button type="submit" class="btn-ws-primary" style="padding:10px 24px;">حجز مقعد مجاني</button></form>';
  }
  return '<span class="btn-ws-details" style="opacity:.6">التسجيل مغلق</span>';
}
  function openDetails(id) {
    var w = WS[id]; if (!w) return;
    document.getElementById('dtModalTitle').textContent = w.title;
    document.getElementById('dtModalSubtitle').textContent =
      [w.category, w.instructor ? 'تقديم: ' + w.instructor : '', w.level].filter(Boolean).join(' • ');

    var info = '<div style="font-size:13.5px;color:#475569;display:flex;flex-direction:column;gap:6px;margin-bottom:18px;">' +
      '<span>🏢 تنظيم: ' + esc(w.organizer) + '</span>' +
      '<span>📅 ' + esc(w.date) + '</span>' +
      (w.mode ? '<span>🧭 ' + esc(MODES[w.mode] || '') + '</span>' : '') +
      (w.location ? '<span>📍 ' + esc(w.location) + '</span>' : '') +
      (w.duration && !w.upcoming ? '<span>⏱ ' + esc(w.duration) + '</span>' : '') +
      (w.upcoming && w.capacity ? '<span>🎟 ' + w.registered + ' / ' + w.capacity + ' مقعد</span>' : '') +
      '</div>';

    var instructor = w.instructor
      ? '<div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:16px;padding:18px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">' +
        '<div class="ws-instructor-avatar" style="width:48px;height:48px;font-size:16px;">' + esc(w.instructor.charAt(0)) + '</div>' +
        '<div><h4 style="font-size:15px;font-weight:800;color:#0F172A;margin:0 0 2px;">' + esc(w.instructor) + '</h4>' +
        '<span style="font-size:12.5px;color:#64748B;">' + esc(w.role) + '</span></div></div>'
      : '';

    var topics = (w.topics && w.topics.length)
      ? '<h4 style="font-size:15px;font-weight:800;color:#0F172A;margin-bottom:10px;">المحاور والموضوعات:</h4>' +
        '<ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px;">' + topicsHtml(w.topics) + '</ul>'
      : '';

    document.getElementById('dtModalBody').innerHTML =
      '<h4 style="font-size:15px;font-weight:800;color:#0F172A;margin-bottom:8px;">نبذة عن الورشة:</h4>' +
      '<p style="font-size:14px;color:#475569;line-height:1.75;margin:0 0 18px;">' + esc(w.desc) + '</p>' +
      info + instructor + topics;

    document.getElementById('dtModalAction').innerHTML = actionHtml(w);
    document.getElementById('workshopDetailsModal').classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeDetails() {
    document.getElementById('workshopDetailsModal').classList.remove('active');
    document.body.style.overflow = '';
  }

  /* ---------- مودال الفيديو ---------- */
  function openVideo(id) {
    var w = WS[id]; if (!w || !w.video_id) return;
    document.getElementById('ytModalHeadingText').textContent = w.title;
    document.getElementById('ytVideoIframe').src = 'https://www.youtube.com/embed/' + w.video_id + '?autoplay=1&rel=0';
    document.getElementById('btnDirectWatch').href = 'https://www.youtube.com/watch?v=' + w.video_id;
    document.getElementById('ytModalTopicsList').innerHTML = topicsHtml(w.topics);
    document.getElementById('workshopVideoModal').classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeVideo() {
    document.getElementById('workshopVideoModal').classList.remove('active');
    document.getElementById('ytVideoIframe').src = '';
    document.body.style.overflow = '';
  }

  window.addEventListener('click', function (e) {
    if (e.target.classList && e.target.classList.contains('ws-modal-overlay')) { closeDetails(); closeVideo(); }
  });
  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeDetails(); closeVideo(); }
  });
</script>
@endpush
