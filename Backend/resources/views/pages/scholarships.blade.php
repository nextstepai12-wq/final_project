@extends('layouts.app')

@section('title', 'المنح الدراسية - NextStep AI')

@section('css')
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
<link rel="stylesheet" href="{{ asset('css/scholarships.css') }}">
<style>
  .app-page { background-color: var(--surface); }
  .modal-open { overflow: hidden; }
</style>
@endsection

@section('content')
<!-- TOP APP BAR (Shared Component) - Navbar is already included via layout -->

<div class="nav-container pt-16">
    <a href="{{ auth()->check() ? route('student.dashboard') : route('home') }}" class="back-btn" aria-label="الرجوع">
         <span class="arrow">&#10095;</span>
    </a>
    <span class="back-text">الرجوع</span>
</div>

<div class="dashboard-layout">
    <!-- MAIN CONTENT AREA -->
    <main class="w-full max-w-7xl mx-auto px-4 md:px-8 mb-24">
        <!-- Page Header & Tabs -->
        <div class="scholarships">
            <div class="flex items-center mb-6">
                <h1 class="font-headline-md text-headline-md text-primary-container">المنح الدراسية</h1>
            </div>
            <!-- TABS -->
            <div class="flex bg-surface-container-low p-1 rounded-lg mb-6 max-w-md mx-auto md:mx-0 scholarship-tabs" role="tablist" aria-label="نوع المنح">
                <button aria-controls="content-internal" aria-selected="true" class="flex-1 py-2 px-4 rounded-md text-center font-label-md text-label-md transition-all duration-200 bg-surface-container-lowest text-primary-container shadow-sm border border-outline-variant is-active" id="tab-internal" onclick="switchTab('internal')" role="tab" type="button">
                    منح الجامعات
                </button>
                <button aria-controls="content-external" aria-selected="false" class="flex-1 py-2 px-4 rounded-md text-center font-label-md text-label-md transition-all duration-200 text-on-surface-variant hover:text-primary-container" id="tab-external" onclick="switchTab('external')" role="tab" type="button">
                    منح خارجية
                </button>
            </div>
        </div>

        <!-- FILTERS -->
        <div class="flex overflow-x-auto no-scrollbar gap-3 mb-8 pb-2 scholarship-filters" aria-label="تصفية المنح">
            <button class="filter-chip is-active whitespace-nowrap px-4 py-2 rounded-full font-label-md text-label-md bg-primary-container text-surface-container-lowest border border-primary-container" data-filter="all" type="button">الكل</button>
            <button class="filter-chip whitespace-nowrap px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:border-secondary-container hover:text-primary-container transition-colors" data-filter="بكالوريوس" type="button">بكالوريوس</button>
            <button class="filter-chip whitespace-nowrap px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:border-secondary-container hover:text-primary-container transition-colors" data-filter="ماجستير" type="button">ماجستير</button>
            <!-- <button class="filter-chip whitespace-nowrap px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:border-secondary-container hover:text-primary-container transition-colors flex items-center gap-1" data-filter="saudi" type="button">
                <span class="material-symbols-outlined text-[18px]">location_on</span>
                المملكة العربية السعودية
            </button> -->
            <button class="filter-chip whitespace-nowrap px-4 py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant border border-outline-variant hover:border-secondary-container hover:text-primary-container transition-colors flex items-center gap-1" data-filter="all" type="button">
                <span class="material-symbols-outlined text-[18px]">tune</span>
                المزيد
            </button>
        </div>

        <!-- CONTENT: Internal Scholarships (Active) -->
        <div aria-labelledby="tab-internal" class="tab-content active" id="content-internal" role="tabpanel">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($internalScholarships as $scholarship)
                <div class="scholarship-card bg-surface-container-lowest border border-outline-variant rounded-xl p-5 card-hover-shadow transition-all duration-300 flex flex-col relative overflow-hidden group" data-scholarship-id="{{ $scholarship->id }}" data-level="{{ $scholarship->type }}" data-country="{{ $scholarship->country ?? 'saudi' }}">
                    <div class="absolute top-0 left-0 w-full h-1 bg-secondary-container opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-16 h-16 rounded-lg border border-outline-variant p-1 bg-surface-container-lowest shrink-0 flex items-center justify-center bg-surface-container">
                            @if($scholarship->university && $scholarship->university->logo)
                                <img alt="University Logo" class="w-full h-full object-contain rounded-md" src="{{ asset($scholarship->university->logo) }}"/>
                            @elseif($scholarship->cover_image)
                                <img alt="Scholarship Cover" class="w-full h-full object-contain rounded-md" src="{{ asset($scholarship->cover_image) }}"/>
                            @else
                                <span class="material-symbols-outlined text-primary-container text-[32px]">account_balance</span>
                            @endif
                        </div>
                        @if($scholarship->discount_percentage >= 100)
                        <span class="bg-[rgba(53,208,255,0.14)] text-secondary-container px-3 py-1 rounded-full font-label-sm text-label-sm flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">bolt</span>
                            فرصة مميزة
                        </span>
                        @else
                        <span class="bg-surface-container-low text-on-surface-variant px-3 py-1 rounded-full font-label-sm text-label-sm">
                            {{ $scholarship->type }}
                        </span>
                        @endif
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-primary-container mb-1">{{ $scholarship->title }}</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-4">{{ $scholarship->university?->name ?? 'جامعة معتمدة' }}</p>
                    <div class="mt-auto space-y-3">
                        <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">menu_book</span>
                            <span>التخصص: {{ $scholarship->major?->title ?? $scholarship->type }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                            <span class="material-symbols-outlined text-[18px] text-primary-container">payments</span>
                            <span class="font-bold text-primary-container">
                                @if($scholarship->discount_percentage >= 100)
                                    100% تغطية للرسوم
                                @elseif($scholarship->discount_percentage > 0)
                                    {{ (int)$scholarship->discount_percentage }}% تغطية للرسوم
                                @else
                                    تمويل جزئي
                                @endif
                            </span>
                        </div>
                    </div>
                    <button class="mt-5 w-full py-2.5 rounded-lg border border-primary-container text-primary-container font-label-md text-label-md hover:bg-primary-container hover:text-surface-container-lowest transition-colors" data-action="details" type="button">
                        عرض التفاصيل
                    </button>
                </div>
                @empty
                <div class="col-span-full text-center py-12 text-on-surface-variant">
                    <span class="material-symbols-outlined text-5xl mb-2 text-outline">school</span>
                    <p>لا توجد منح جامعية معروضة حالياً.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- CONTENT: External Scholarships (Hidden initially) -->
        <div aria-labelledby="tab-external" class="tab-content" id="content-external" role="tabpanel">
            <div class="flex flex-col gap-4">
                @forelse($externalScholarships as $scholarship)
                <div class="scholarship-card bg-surface-container-lowest border border-outline-variant rounded-xl p-4 card-hover-shadow transition-all duration-300 flex flex-col md:flex-row gap-4 items-start md:items-center" data-scholarship-id="{{ $scholarship->id }}" data-level="{{ $scholarship->type }}" data-country="{{ $scholarship->country }}" data-primary-action="apply">
                    <div class="w-12 h-12 rounded-full overflow-hidden border border-outline-variant shrink-0 relative flex items-center justify-center bg-surface-container">
                        @if($scholarship->cover_image)
                            <img alt="{{ $scholarship->title }}" class="w-full h-full object-cover" src="{{ asset($scholarship->cover_image) }}"/>
                        @elseif($scholarship->country === 'uk')
                            <span class="material-symbols-outlined text-primary-container text-[24px]">public</span>
                        @elseif($scholarship->country === 'usa')
                            <span class="material-symbols-outlined text-primary-container text-[24px]">public</span>
                        @else
                            <span class="material-symbols-outlined text-primary-container text-[24px]">public</span>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h3 class="font-headline-sm text-headline-sm text-primary-container">{{ $scholarship->title }}</h3>
                            <span class="bg-[rgba(72,230,176,0.16)] text-[#0f9169] px-2 py-0.5 rounded text-[10px] font-bold tracking-wide border border-[rgba(72,230,176,0.5)]">
                                @if($scholarship->discount_percentage >= 100)
                                    ممولة بالكامل
                                @else
                                    تمويل جزئي
                                @endif
                            </span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mb-2">
                            {{ $scholarship->country === 'uk' ? 'المملكة المتحدة' : ($scholarship->country === 'usa' ? 'الولايات المتحدة الأمريكية' : ($scholarship->country === 'europe' ? 'أوروبا' : 'دولية')) }} • {{ $scholarship->type }}
                        </p>
                        <div class="flex items-center gap-4 text-on-surface-variant font-body-sm text-[13px]">
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                ينتهي التقديم: {{ $scholarship->deadline ?? 'طوال العام' }}
                            </div>
                        </div>
                    </div>
                    <button class="w-full md:w-auto mt-2 md:mt-0 px-6 py-2 rounded-lg bg-primary-container text-surface-container-lowest font-label-md text-label-md hover:opacity-90 transition-opacity whitespace-nowrap" data-action="details" data-primary-action="apply" type="button">
                        التقديم الآن
                    </button>
                </div>
                @empty
                <div class="text-center py-12 text-on-surface-variant">
                    <span class="material-symbols-outlined text-5xl mb-2 text-outline">public</span>
                    <p>لا توجد منح خارجية معروضة حالياً.</p>
                </div>
                @endforelse
            </div>
        </div>
    </main>
</div>

<!-- Scholarship details dialog -->
<div class="scholarship-modal" id="scholarship-modal" aria-hidden="true">
    <div class="scholarship-modal__backdrop" data-modal-close></div>
    <section class="scholarship-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <button class="scholarship-modal__close" type="button" aria-label="إغلاق التفاصيل" data-modal-close>
            <span class="material-symbols-outlined">close</span>
        </button>
        <div class="scholarship-modal__eyebrow">
            <span class="material-symbols-outlined">auto_awesome</span>
            تفاصيل المنحة
        </div>
        <h2 id="modal-title"></h2>
        <p class="scholarship-modal__institution" id="modal-institution"></p>
        <div class="scholarship-modal__meta" id="modal-meta"></div>
        <div class="scholarship-modal__info">
            <div>
                <span class="material-symbols-outlined">school</span>
                <span id="modal-level"></span>
            </div>
            <div>
                <span class="material-symbols-outlined">payments</span>
                <span id="modal-funding"></span>
            </div>
        </div>
        <p class="scholarship-modal__note" id="modal-note"></p>
        <div class="scholarship-modal__footer">
            <button class="modal-nav-button" id="modal-prev" type="button">
                <span class="material-symbols-outlined">arrow_forward</span>
                السابق
            </button>
            <button class="brand-primary-button" id="modal-primary-action" type="button">عرض خطوات التقديم</button>
            <button class="modal-nav-button" id="modal-next" type="button">
                التالي
                <span class="material-symbols-outlined">arrow_back</span>
            </button>
        </div>
    </section>
</div>

<!-- Floating widgets -->
<div class="floating-widgets">
  <a href="{{ route('pages.quiz') ?? '#' }}" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
    <img src="{{ asset('assets/chatbot.jpeg') }}" alt="المرشد الذكي" class="ai-guide-avatar">
    <span class="tooltip">المرشد الذكي</span>
  </a>

  <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب">
    <svg viewBox="0 0 24 24" fill="currentColor">
      <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
    </svg>
    <span class="tooltip">تواصل عبر واتساب</span>
  </a>
</div>
@endsection

@section('scripts')
<script>
const scholarshipDetails = {
    @foreach($internalScholarships->concat($externalScholarships) as $s)
    "{{ $s->id }}": {
        title: @json($s->title),
        institution: @json($s->university?->name ?? 'منحة دراسية معتمدة'),
        level: @json($s->type),
        funding: @json($s->discount_percentage >= 100 ? '100% تغطية للرسوم' : ($s->discount_percentage > 0 ? "خصم " . (int)$s->discount_percentage . "%" : 'تمويل جزئي')),
        meta: @json(($s->university?->name ? $s->university->name . ' • ' : '') . ($s->major?->title ?? $s->type)),
        note: @json($s->description ?: 'منحة تعليمية مميزة مقدمة للطلاب المؤهلين لاستكمال دراستهم الجامعية.'),
        applyUrl: @json($s->apply_url ?: route('register'))
    },
    @endforeach
};

const modal = document.getElementById('scholarship-modal');
const modalTitle = document.getElementById('modal-title');
const modalInstitution = document.getElementById('modal-institution');
const modalMeta = document.getElementById('modal-meta');
const modalLevel = document.getElementById('modal-level');
const modalFunding = document.getElementById('modal-funding');
const modalNote = document.getElementById('modal-note');
const visibleCards = () => [...document.querySelectorAll('.tab-content.active .scholarship-card:not(.is-filtered)')];
let currentCardIndex = 0;
let lastFocusedElement = null;

function switchTab(tabId) {
    document.querySelectorAll('[role="tab"]').forEach((tab) => {
        const isActive = tab.id === 'tab-' + tabId;
        tab.classList.toggle('is-active', isActive);
        tab.classList.toggle('bg-surface-container-lowest', isActive);
        tab.classList.toggle('text-primary-container', isActive);
        tab.classList.toggle('shadow-sm', isActive);
        tab.classList.toggle('border', isActive);
        tab.classList.toggle('border-outline-variant', isActive);
        
        tab.classList.toggle('text-on-surface-variant', !isActive);
        
        tab.setAttribute('aria-selected', String(isActive));
    });
    document.querySelectorAll('.tab-content').forEach((content) => {
        content.classList.toggle('active', content.id === 'content-' + tabId);
    });
    applyFilter(document.querySelector('.filter-chip.is-active')?.dataset.filter || 'all');
}

function openScholarship(card, index = 0) {
    const id = card.dataset.scholarshipId;
    const detail = scholarshipDetails[id];
    if (!detail) return;
    currentCardIndex = index;
    lastFocusedElement = document.activeElement;
    modalTitle.textContent = detail.title || 'تفاصيل المنحة';
    modalInstitution.textContent = detail.institution || '';
    modalMeta.textContent = detail.meta || '';
    modalLevel.textContent = detail.level || '';
    modalFunding.textContent = detail.funding || '';
    modalNote.textContent = detail.note || '';
    
    document.getElementById('modal-primary-action').textContent =
        card.dataset.primaryAction === 'apply' ? 'متابعة التقديم' : 'عرض خطوات التقديم';
        
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    updateModalNavigation();
    document.body.classList.add('modal-open');
    document.querySelector('.scholarship-modal__close')?.focus();
}

function updateModalNavigation() {
    const cards = visibleCards();
    document.getElementById('modal-prev').disabled = cards.length < 2;
    document.getElementById('modal-next').disabled = cards.length < 2;
    document.getElementById('modal-prev').setAttribute('aria-label', cards.length > 1 ? 'الانتقال إلى المنحة السابقة' : 'لا توجد منح سابقة');
    document.getElementById('modal-next').setAttribute('aria-label', cards.length > 1 ? 'الانتقال إلى المنحة التالية' : 'لا توجد منح تالية');
}

function moveScholarship(direction) {
    const cards = visibleCards();
    if (cards.length < 2) return;
    currentCardIndex = (currentCardIndex + direction + cards.length) % cards.length;
    openScholarship(cards[currentCardIndex], currentCardIndex);
}

function closeScholarshipModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
    lastFocusedElement?.focus();
}

function applyFilter(filter) {
    document.querySelectorAll('.filter-chip').forEach((chip) => {
        const isActive = chip.dataset.filter === filter;
        chip.classList.toggle('is-active', isActive);
        chip.classList.toggle('bg-primary-container', isActive);
        chip.classList.toggle('text-surface-container-lowest', isActive);
        chip.classList.toggle('border-primary-container', isActive);
        
        chip.classList.toggle('bg-surface-container-lowest', !isActive);
        chip.classList.toggle('text-on-surface-variant', !isActive);
        chip.classList.toggle('border-outline-variant', !isActive);
        
        chip.setAttribute('aria-pressed', String(isActive));
    });
    document.querySelectorAll('.scholarship-card').forEach((card) => {
        const level = card.dataset.level || '';
        const country = card.dataset.country || '';
        const matches = filter === 'all' || level.includes(filter) || country === filter;
        card.classList.toggle('is-filtered', !matches);
    });
}

document.querySelectorAll('[role="tab"]').forEach((tab) => {
    tab.setAttribute('aria-selected', tab.classList.contains('is-active') ? 'true' : 'false');
});

document.querySelectorAll('[data-action="details"]').forEach((button) => {
    button.addEventListener('click', () => {
        const card = button.closest('.scholarship-card');
        openScholarship(card, visibleCards().indexOf(card));
    });
});

document.querySelectorAll('.filter-chip').forEach((chip) => {
    chip.addEventListener('click', () => applyFilter(chip.dataset.filter));
});

document.getElementById('modal-prev').addEventListener('click', () => moveScholarship(-1));
document.getElementById('modal-next').addEventListener('click', () => moveScholarship(1));
document.querySelectorAll('[data-modal-close]').forEach((element) => {
    element.addEventListener('click', closeScholarshipModal);
});
document.addEventListener('keydown', (event) => {
    if (!modal.classList.contains('is-open')) return;
    if (event.key === 'Escape') closeScholarshipModal();
    if (event.key === 'ArrowLeft') moveScholarship(1);
    if (event.key === 'ArrowRight') moveScholarship(-1);
});

// Click on primary button in modal
const modalPrimaryBtn = document.getElementById('modal-primary-action');
if (modalPrimaryBtn) {
    modalPrimaryBtn.addEventListener('click', () => {
        const cards = visibleCards();
        const currentCard = cards[currentCardIndex];
        const id = currentCard?.dataset?.scholarshipId;
        const detail = id ? scholarshipDetails[id] : null;
        const targetUrl = detail?.applyUrl || "{{ route('register') }}";
        if (targetUrl.startsWith('http')) {
            window.open(targetUrl, '_blank');
        } else {
            window.location.href = targetUrl;
        }
    });
}

applyFilter('all');
</script>
@endsection
