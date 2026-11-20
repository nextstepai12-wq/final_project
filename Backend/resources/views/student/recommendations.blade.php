

@extends('layouts.student')

@section('title', 'التوصيات الذكية الشاملة | NextStep AI')

@push('styles')

    <link rel="stylesheet" href="{{ asset('css/course-modal.css') }}?v=2.0">

@endpush

@section('content')


@if (session('status') || session('success'))
    <div style="background:#ECFDF5; border:1px solid #10B981; color:#065F46; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:700; display:flex; align-items:center; gap:10px;">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        <span>{{ session('status') ?? session('success') }}</span>
    </div>
@endif
@if (session('error'))
    <div style="background:#FEF2F2; border:1px solid #EF4444; color:#991B1B; padding:14px 18px; border-radius:12px; margin-bottom:20px; font-weight:700; display:flex; align-items:center; gap:10px;">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
        <span>{{ session('error') }}</span>
    </div>
@endif

    <!-- Main Page Layout (Responsive Grid with Sidebar) -->


            <!-- شريط فتح القائمة الجانبية للشاشات الصغيرة (Mobile Drawer Trigger) -->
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

            <!-- Hero Banner (NextStep AI Recommendations Engine) -->
            <section class="courses-hero-banner">
                <div class="hero-text-content">
                    <div class="hero-ai-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
                        </svg>
                        <span>محرك NextStep AI للتوصية الشاملة والمخصصة</span>
                    </div>
                    <h1>توصيات ذكية مخصصة <span class="highlight-cyan">حسب احتياجاتك وطموحك</span></h1>
                    <p>حلل الذكاء الاصطناعي مسارك الأكاديمي، مهاراتك واحتياجاتك ليرشح لك باقة متكاملة من الدورات التدريبية المتقدمة، المنح الدراسية المتاحة، والفرص والوظائف التدريبية التي تلبي تطلعاتك بدقة.</p>
                </div>

                <!-- Glass Stats Card -->
                <div class="hero-visual-badge">
                    <div class="hero-badge-icon-wrap" style="color: #00DCDC; background: linear-gradient(135deg, rgba(47, 107, 255, 0.35), rgba(0, 220, 220, 0.25)); box-shadow: 0 8px 25px rgba(0, 220, 220, 0.28);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            <path d="M12 2v2m8 4l1.5-1.5M4 8L2.5 6.5"/>
                        </svg>
                    </div>
                    <div style="display:flex; flex-direction:column; align-items:center;">
                        <span class="hero-badge-label">محرك التوصيات</span>
                        <span class="hero-badge-sublabel">NextStep AI Smart Match</span>
                    </div>
                </div>
            </section>

            <!-- ================= بطاقة سياق واحتياجات الطالب الأكاديمية والمهنية ================= -->
            <section class="student-needs-card">
                <div class="student-needs-top">
                    <div class="student-profile-summary">
                        <div class="student-avatar-box">
                            <span>أ.م</span>
                        </div>
                        <div class="student-meta">
                            <h2>{{ auth()->user()->name ?? 'الطالب' }} • احتياجاتك المستهدفة المعتمدة في التوصيات</h2>
                            <p>
                               <span class="student-track-badge">{{ $studentProfile?->currentMajor?->title ?? 'مسارك الأكاديمي' }}</span>
                                <span>{{ $studentProfile?->academic_level ?? 'بياناتك الأكاديمية' }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="student-match-metric">
                        <div class="metric-circle-box">
                            <svg viewBox="0 0 36 36">
                                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#DCFCE7" stroke-width="3.5" />
                                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#10B981" stroke-dasharray="{{ $overallMatch ?? 0 }}, 100" stroke-width="3.5" />
                            </svg>
                            <span class="metric-val">{{ $overallMatch ?? 0 }}%</span>
                        </div>
                        <div class="metric-info">
                            <div class="m-title">معدل التوافق الإجمالي</div>
                            <div class="m-sub">بناءً على احتياجاتك ومهاراتك</div>
                        </div>
                    </div>
                </div>

                <!-- شبكة بنود الاحتياجات -->
                <div class="student-needs-grid">
                    <div class="need-item-card">
                        <div class="need-icon-wrap blue">💻</div>
                        <div class="need-content">
                            <div class="need-title">تطوير المهارات البرمجية</div>
                            <div class="need-desc">التركيز على تعلم الآلة، هندسة الواجهات، وهياكل البيانات.</div>
                        </div>
                    </div>

                    <div class="need-item-card">
                        <div class="need-icon-wrap green">🎓</div>
                        <div class="need-content">
                            <div class="need-title">تمويل دراسي وإعفاءات</div>
                            <div class="need-desc">منح تغطية كاملة وجزئية للتخفيف من التكاليف الجامعية.</div>
                        </div>
                    </div>

                    <div class="need-item-card">
                        <div class="need-icon-wrap purple">💼</div>
                        <div class="need-content">
                            <div class="need-title">تدريب عملي وتوظيف</div>
                            <div class="need-desc">فرص تدريب صيفي ووظائف مرنة وعن بعد للمبتدئين.</div>
                        </div>
                    </div>

                    <div class="need-item-card">
                        <div class="need-icon-wrap amber">📜</div>
                        <div class="need-content">
                            <div class="need-title">شهادات معتمدة دولياً</div>
                            <div class="need-desc">شهادات مهنية من Google وMIT وStanford لتعزيز الـ CV.</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= شريط التبويبات الرئيسي وفلاتر الاحتياجات المتقدمة ================= -->
            <section class="rec-toolbar-box">

                <!-- تبويبات الأقسام الرئيسية -->
                <div class="rec-category-tabs" id="recCategoryTabs" role="tablist">
                    <button class="rec-tab-btn active" data-type="all" type="button" role="tab" aria-selected="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                        <span>الكل (جميع التوصيات)</span>
                   <span class="rec-tab-count" id="countTabAll">{{ count($recommendations ?? []) ?: count($trainingCourses ?? []) + count($scholarships ?? []) + count($jobRecommendations ?? $jobs ?? []) + count($workshops ?? []) }}</span>
                    </button>

                    <button class="rec-tab-btn" data-type="course" type="button" role="tab" aria-selected="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        <span>الكورسات التدريبية</span>
                        <span class="rec-tab-count" id="countTabCourses">{{ count($trainingCourses ?? []) }}</span>
                    </button>

                    <button class="rec-tab-btn" data-type="scholarship" type="button" role="tab" aria-selected="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                        <span>المنح الدراسية</span>
                        <span class="rec-tab-count" id="countTabScholarships">{{ count($scholarships ?? []) }}</span>
                    </button>


                    <button class="rec-tab-btn" data-type="workshop" type="button" role="tab" aria-selected="false">
    <span>ورشات العمل</span>
    <span class="rec-tab-count" id="countTabWorkshops">{{ count($workshops ?? []) }}</span>
</button>

             <button class="rec-tab-btn" data-type="job" type="button" role="tab" aria-selected="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        <span>الوظائف والتدريب</span>
                        <span class="rec-tab-count" id="countTabJobs">{{ count($jobRecommendations ?? $jobs ?? []) }}</span>
                    </button>



                </div>

                <!-- تصفية حسب احتياجات الطالب المحددة -->
                <div class="rec-needs-filter-strip" id="recNeedsFilterPills">
                    <span class="needs-filter-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        تصفية حسب احتياج الطالب:
                    </span>
                    <button class="need-pill-btn active" data-need="all" type="button">
                        <span class="p-icon">✨</span>
                        <span>جميع الاحتياجات</span>
                    </button>
                    <button class="need-pill-btn" data-need="skills" type="button">
                        <span class="p-icon">💻</span>
                        <span>تطوير المهارات البرمجية والتقنية</span>
                    </button>
                    <button class="need-pill-btn" data-need="funding" type="button">
                        <span class="p-icon">🎓</span>
                        <span>التمويل والدعم الدراسي</span>
                    </button>
                    <button class="need-pill-btn" data-need="jobs" type="button">
                        <span class="p-icon">💼</span>
                        <span>التدريب العملي والتوظيف المبكر</span>
                    </button>
                    <button class="need-pill-btn" data-need="certs" type="button">
                        <span class="p-icon">📜</span>
                        <span>الشهادات المهنية المعتمدة</span>
                    </button>
                </div>

                <!-- شريط البحث المباشر والفلاتر المنسدلة الديناميكية المتغيرة بحسب القسم النشط -->
                <div class="rec-controls-row">
                    <div class="rec-search-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="recSearchInput" class="rec-search-input" placeholder="ابحث في الكورسات، المنح، الوظائف، المهارات أو الجهات...">
                        <button type="button" class="rec-search-clear" id="btnRecSearchClear" title="مسح البحث">✕</button>
                    </div>

                    <!-- حاوية الفلاتر الديناميكية التي تتغير فوراً حسب اختيار (الكورسات / المنح / الوظائف) -->
                    <div id="dynamicFiltersContainer" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex: 2;"></div>
                </div>

                <!-- شريط الحالة والإجراءات -->
                <div class="rec-status-strip">
                    <div class="rec-count-text" id="recResultsCount">
                        عرض <b>16</b> من أصل <b>16</b> توصية مخصصة لاحتياجاتك
                    </div>

                    <div class="rec-status-actions">
                        <button type="button" class="btn-toggle-saved" id="btnToggleSavedOnly">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            <span>المحفوظات بالمفضلة (<b id="savedBookmarksCount">0</b>)</span>
                        </button>

                        <button type="button" class="btn-reset-filters" id="btnResetAllFilters">
                            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 12a9 9 0 0 1 15-6.7L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15 6.7L3 16"/><path d="M3 21v-5h5"/></svg>
                            <span>إعادة ضبط الفلاتر</span>
                        </button>
                    </div>
                </div>

            </section>

            <!-- ================= شبكة بطاقات التوصيات (Courses, Scholarships, Jobs) ================= -->
            <div class="rec-cards-grid" id="recCardsGrid"></div>
            <nav class="rec-pagination" id="recPagination" aria-label="ترقيم صفحات التوصيات"></nav>

            <!-- الفوتر النظامي المعتمد لصفحات الطالب (Student Legal Footer) -->
            <footer class="prof-legal-footer">
                <div class="legal-content">
                    <div class="legal-right">
                        <svg class="legal-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        <span>منصة استشارات جامعية وتوجيه مهني معتمدة © 2026 NextStep AI • جميع الحقوق محفوظة</span>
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

   

    </div>

    <!-- درج القائمة الجانبية للشاشات الصغيرة (Mobile Drawer) -->
    <div class="mobile-drawer-overlay" id="mobileDrawerOverlay">
        <div class="mobile-drawer-container">
            <div class="mobile-drawer-header">
                <span class="mobile-drawer-title">القائمة والخدمات</span>
                <button type="button" class="btn-close-drawer" id="btnCloseMobileDrawer" aria-label="إغلاق القائمة">✕</button>
            </div>
            <div class="mobile-drawer-body sidebar" id="mobileDrawerBody"></div>
        </div>
    </div>

    <!-- Universal Details Modal (يعرض التفاصيل الشاملة للكورسات أو المنح أو الوظائف) -->
    <div class="course-modal-overlay" id="recDetailModalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="course-modal" id="recDetailModal">
            <div class="course-modal-head">
                <div class="course-modal-head-left">
                    <span class="course-type-icon" id="modalIcon"></span>
                    <div>
                        <div id="modalTypeBadgeContainer" style="margin-bottom: 4px;"></div>
                        <h3 id="modalTitle">—</h3>
                        <div class="course-provider-name" id="modalProvider"></div>
                    </div>
                </div>
                <button class="course-modal-close" id="recDetailModalClose" type="button" aria-label="إغلاق النافذة">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="course-modal-body" id="modalDynamicBody">
                <!-- يُملأ ديناميكياً بواسطة JavaScript بحسب نوع العنصر -->
            </div>

            <div class="course-modal-foot">
                <button class="btn-modal-cancel" id="recDetailModalCancel" type="button">إغلاق</button>
                <a class="btn-modal-enroll" id="modalActionBtn" href="#" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14L21 3"/></svg>
                    <span id="modalActionBtnText">التقديم / التسجيل الآن</span>
                </a>
            </div>
        </div>
    </div>


     <div class="rec-toast-container" id="recToastContainer"></div>
@endsection


@push('scripts')



    <!-- Toast Notification Container -->


    <!-- ======================= Page Logic & Data Engine ======================= -->
  <script>
// ============================================================================
// 1. البيانات القادمة من Laravel
// ============================================================================
const rawRecommendations = @json($recommendations ?? []);
const rawCourses = @json($trainingCourses ?? []);
const rawScholarships = @json($scholarships ?? []);
const rawJobs = @json($jobRecommendations ?? $jobs ?? []);
const rawWorkshops = @json($workshops ?? []);
// المفضلات من السيرفر: مصفوفة عناصر {type, id} أو نصوص بصيغة "course:5"
const rawFavorites = @json($favorites ?? $favoriteIds ?? []);

const toArray = v => Array.isArray(v) ? v : (v && typeof v === 'object' ? Object.values(v) : []);
const textValue = (v, fallback = '') => (v === null || v === undefined || v === '') ? fallback : String(v);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const safeLink = u => /^https?:\/\//i.test(u) || (u && u.startsWith('/')) ? u : '#';
const favKey = (type, id) => `${type}:${id}`;

const normalizeRecommendation = (item, type, index) => {
    const provider = textValue(item.provider ?? item.organization ?? item.company ?? item.platform, 'جهة مقدمة');
    const priceLabel = textValue(item.priceLabel ?? item.price_label ?? item.cost_label ?? item.price, type === 'course' ? 'غير محدد' : '—');
    const priceType = textValue(item.priceType ?? item.price_type ?? item.cost_type, /مجاني|free|ممولة بالكامل/i.test(priceLabel) ? 'free' : 'paid');
    return {
        id: textValue(item.id, `${type}-${index}`), type,
        typeLabel: textValue(item.typeLabel ?? item.type_label, type === 'course' ? 'دورة تدريبية' : type === 'scholarship' ? 'منحة دراسية' : type === 'workshop' ? 'ورشة عمل' : 'فرصة وظيفية / تدريبية'),        title: textValue(item.title ?? item.name, 'بدون عنوان'), provider,
        logoText: textValue(item.logoText ?? item.logo_text, provider.slice(0, 3).toUpperCase()),
        logoBg: textValue(item.logoBg ?? item.logo_bg, type === 'course' ? '#2563EB' : type === 'scholarship' ? '#059669' : type === 'workshop' ? '#D97706' : '#7C3AED'),        duration: textValue(item.duration ?? item.duration_label, 'غير محددة'),
        level: textValue(item.level ?? item.academic_level, 'مبتدئ'),
        mode: textValue(item.mode, 'remote'),
        modeLabel: textValue(item.modeLabel ?? item.mode_label, 'عن بُعد'),
        priceType, priceLabel,
        match: Number(item.match ?? item.match_percentage ?? item.matchPercentage ?? 0),
        needKey: textValue(item.needKey ?? item.need_key, type === 'scholarship' ? 'funding' : type === 'job' ? 'jobs' : 'skills'),
        needLabel: textValue(item.needLabel ?? item.need_label, type === 'scholarship' ? 'التمويل والدعم الدراسي' : type === 'job' ? 'التدريب العملي والتوظيف المبكر' : 'تطوير المهارات البرمجية والتقنية'),
        desc: textValue(item.desc ?? item.description), why: textValue(item.why ?? item.recommendation_reason),
        skills: toArray(item.skills), syllabus: toArray(item.syllabus ?? item.topics),
        link: textValue(item.link ?? item.url ?? item.application_url, '#'),
        country: textValue(item.country ?? item.destination), degree: textValue(item.degree ?? item.academic_degree),
        coverage: textValue(item.coverage ?? item.funding_coverage), deadline: textValue(item.deadline ?? item.deadline_label),
        jobType: textValue(item.jobType ?? item.job_type ?? item.contract_type),
        location: textValue(item.location ?? item.location_label), salary: textValue(item.salary ?? item.compensation, 'غير محدد'),
        field: textValue(item.field ?? item.category),

            benefits: toArray(item.benefits), eligibility: toArray(item.eligibility ?? item.requirements),
        documents: toArray(item.documents), responsibilities: toArray(item.responsibilities),
        // ↓↓↓ أضيفي هذين السطرين هنا ↓↓↓
        is_registered: Boolean(item.is_registered),
        register_url: `/student/workshops/${item.id}/register`
    };
};

const recommendationsData = toArray(rawRecommendations).length
    ? toArray(rawRecommendations).map((item, i) => normalizeRecommendation(item, item.type || 'course', i))
    : [
        ...toArray(rawCourses).map((item, i) => normalizeRecommendation(item, 'course', i)),
        ...toArray(rawScholarships).map((item, i) => normalizeRecommendation(item, 'scholarship', i)),
        ...toArray(rawJobs).map((item, i) => normalizeRecommendation(item, 'job', i)),
        ...toArray(rawWorkshops).map((item, i) => normalizeRecommendation(item, 'workshop', i))
    ];

const findItem = id => recommendationsData.find(r => String(r.id) === String(id));

// ============================================================================
// 2. الحالة (بدون localStorage — المفضلة من السيرفر فقط)
// ============================================================================
const initialSaved = new Set(
    toArray(rawFavorites).map(f => typeof f === 'string' ? f : favKey(f.type ?? f.favoritable_type ?? '', f.id ?? f.favoritable_id ?? ''))
);

const state = {
    page: 1,
    category: 'all',
    need: 'all',
    searchQuery: '',
    showSavedOnly: false,
    savedKeys: initialSaved,
    all: { level: 'all', mode: 'all', cost: 'all', sort: 'match-desc' },
    course: { level: 'all', price: 'all', provider: 'all', duration: 'all', sort: 'match-desc' },
    scholarship: { degree: 'all', coverage: 'all', country: 'all', deadline: 'all', sort: 'match-desc' },
    job: { contract: 'all', mode: 'all', field: 'all', sort: 'match-desc' },
    workshop: { mode: 'all', cost: 'all', sort: 'match-desc' }
};

const isSaved = item => state.savedKeys.has(favKey(item.type, item.id));

// عناصر الواجهة
document.getElementById('countTabAll').textContent = recommendationsData.length;
document.getElementById('countTabCourses').textContent = recommendationsData.filter(i => i.type === 'course').length;
document.getElementById('countTabScholarships').textContent = recommendationsData.filter(i => i.type === 'scholarship').length;
document.getElementById('countTabJobs').textContent = recommendationsData.filter(i => i.type === 'job').length;

const recCardsGrid = document.getElementById('recCardsGrid');
const recCategoryTabs = document.getElementById('recCategoryTabs');
const recNeedsFilterPills = document.getElementById('recNeedsFilterPills');
const recSearchInput = document.getElementById('recSearchInput');
const btnRecSearchClear = document.getElementById('btnRecSearchClear');
const dynamicFiltersContainer = document.getElementById('dynamicFiltersContainer');
const recResultsCount = document.getElementById('recResultsCount');
const btnToggleSavedOnly = document.getElementById('btnToggleSavedOnly');
const savedBookmarksCount = document.getElementById('savedBookmarksCount');
const btnResetAllFilters = document.getElementById('btnResetAllFilters');

// ============================================================================
// 3. الفلاتر الديناميكية (مولّدة من تعريف بيانات بدل التكرار)
// ============================================================================
const filterDefs = {
    all: [
        { key: 'level', id: 'df_all_level', label: 'المستوى الأكاديمي', opts: [['all','جميع المستويات الأكاديمية'],['مبتدئ','مبتدئ / سنوات أولى'],['متوسط','متوسط'],['متقدم','متقدم / خريجون']] },
        { key: 'mode', id: 'df_all_mode', label: 'طبيعة الحضور', opts: [['all','طبيعة الحضور: الكل'],['remote','عن بُعد (Remote)'],['hybrid','هجين (Hybrid)'],['onsite','حضوري (Campus / On-site)']] },
        { key: 'cost', id: 'df_all_cost', label: 'التكلفة والتمويل', opts: [['all','التكلفة والتمويل: الكل'],['free','مجاني / ممول بالكامل'],['paid','مدفوع / تمويل جزئي']] },
        { key: 'sort', id: 'df_all_sort', label: 'الترتيب', opts: [['match-desc','الأعلى توافقاً مع احتياجاتك'],['title-asc','الاسم (أ - ي)'],['match-asc','الأقل توافقاً']] }
    ],
    course: [
        { key: 'level', id: 'df_course_level', label: 'مستوى الدورة', opts: [['all','مستوى الدورة: جميع المستويات'],['مبتدئ','مبتدئ (Beginner)'],['متوسط','متوسط (Intermediate)'],['متقدم','متقدم (Advanced)']] },
        { key: 'price', id: 'df_course_price', label: 'رسوم الدورة', opts: [['all','رسوم الدورة: الكل'],['free','مجانية بالكامل (Free 100%)'],['paid','دورات مدفوعة (Paid Courses)']] },
        { key: 'provider', id: 'df_course_provider', label: 'المنصة', opts: [['all','جميع المنصات والجامعات'],['Stanford','Stanford & Coursera'],['MIT','MIT & edX'],['Google','Google Career Certificates'],['freeCodeCamp','freeCodeCamp & Harvard'],['Udemy','Udemy Pro'],['LinkedIn','LinkedIn Learning']] },
        { key: 'duration', id: 'df_course_duration', label: 'مدة الدورة', opts: [['all','مدة المساق: جميع المدد'],['short','قصيرة (حتى 4 أسابيع)'],['mid','متوسطة (5 - 8 أسابيع)'],['long','مكثفة (أكثر من 8 أسابيع)']] },
        { key: 'sort', id: 'df_course_sort', label: 'الترتيب', opts: [['match-desc','الأعلى توافقاً مع مسارك'],['title-asc','الاسم (أ - ي)']] }
    ],
    scholarship: [
        { key: 'degree', id: 'df_scholar_degree', label: 'الدرجة الأكاديمية', opts: [['all','الدرجة الأكاديمية: الكل'],['بكالوريوس','بكالوريوس (Undergraduate)'],['ماجستير','ماجستير ودراسات عليا']] },
        { key: 'coverage', id: 'df_scholar_coverage', label: 'نوع التمويل', opts: [['all','نوع التمويل: جميع التغطيات'],['full','تمويل كامل وشامل (100%)'],['partial','تمويل جزئي ودعم شهري']] },
        { key: 'country', id: 'df_scholar_country', label: 'الدولة', opts: [['all','الجهة والدولة: جميع الدول'],['تركيا','تركيا (منحة YTB)'],['فلسطين','فلسطين (منح تفوق محلية)'],['المملكة المتحدة','بريطانيا (تشيفنينغ / سعيد)'],['ألمانيا','ألمانيا (DAAD)']] },
        { key: 'deadline', id: 'df_scholar_deadline', label: 'موعد التقديم', opts: [['all','الموعد: جميع المنح'],['open','مفتوحة للتقديم حالياً']] },
        { key: 'sort', id: 'df_scholar_sort', label: 'الترتيب', opts: [['match-desc','الأعلى توافقاً مع احتياجاتك'],['title-asc','اسم المنحة (أ - ي)']] }
    ],
    job: [
        { key: 'contract', id: 'df_job_contract', label: 'نوع الفرصة', opts: [['all','نوع الفرصة: جميع العقود'],['internship','تدريب صيفي مدفوع (Internship)'],['part-time','دوام جزئي مرن للطلبة (Part-time)'],['full-time','وظائف خريجين مبتدئين (Junior)']] },
        { key: 'mode', id: 'df_job_mode', label: 'نمط العمل', opts: [['all','نمط العمل: الكل'],['remote','عن بُعد بالكامل (Remote)'],['hybrid','هجين مرن (Hybrid)'],['onsite','حضوري في المقر (On-site)']] },
        { key: 'field', id: 'df_job_field', label: 'المجال', opts: [['all','المجال: جميع المجالات التقنية'],['ai','الذكاء الاصطناعي وتعلّم الآلة'],['web','تطوير الويب والواجهات'],['data','علم وتحليل البيانات'],['security','الأمن السيبراني'],['cloud','السحابة والبايثون']] },
        { key: 'sort', id: 'df_job_sort', label: 'الترتيب', opts: [['match-desc','الأعلى تطابقاً مع مهاراتك'],['title-asc','المسمى الوظيفي (أ - ي)']] }
    ],

        workshop: [
        { key: 'mode', id: 'df_ws_mode', label: 'طبيعة الحضور', opts: [['all','طبيعة الحضور: الكل'],['online','عن بُعد (Online)'],['hybrid','هجين (Hybrid)'],['onsite','حضوري (On-site)']] },
        { key: 'cost', id: 'df_ws_cost', label: 'التكلفة', opts: [['all','التكلفة: الكل'],['free','ورشات مجانية'],['paid','مدفوعة']] },
        { key: 'sort', id: 'df_ws_sort', label: 'الترتيب', opts: [['match-desc','الأعلى توافقاً'],['title-asc','الاسم (أ - ي)']] }
    ]
};

function renderDynamicFiltersUI() {
    const cat = state.category;
    const defs = filterDefs[cat] || [];
    dynamicFiltersContainer.innerHTML = defs.map(d => `
        <select class="rec-select-filter" id="${d.id}" aria-label="${d.label}">
            ${d.opts.map(([v, t]) => `<option value="${v}" ${state[cat][d.key] === v ? 'selected' : ''}>${t}</option>`).join('')}
        </select>
    `).join('');

    defs.forEach(d => {
        const el = document.getElementById(d.id);
        if (el) el.addEventListener('change', e => {
            state[cat][d.key] = e.target.value;
            renderRecommendations();
        });
    });
}

// ============================================================================
// 4. الفلترة والترتيب
// ============================================================================
function durationInWeeks(text) {
    const n = parseFloat(String(text).replace(/[^\d.]/g, ''));
    if (isNaN(n)) return null;
    if (/شهر|month/i.test(text)) return n * 4;
    if (/ساعة|hour|hr/i.test(text)) return Math.ceil(n / 5);
    return n; // أسابيع افتراضياً
}

function matchesJobField(item, f) {
    const title = item.title.toLowerCase();
    const skills = item.skills.join(' ').toLowerCase();
    const fld = item.field.toLowerCase();
    if (fld) return fld.includes(f);
    const rules = {
        ai: () => title.includes('ذكاء') || title.includes('ai') || skills.includes('pytorch'),
        web: () => title.includes('واجهات') || title.includes('ويب') || skills.includes('react'),
        data: () => title.includes('بيانات') || skills.includes('pandas'),
        security: () => title.includes('أمن') || skills.includes('owasp'),
        cloud: () => title.includes('سحابي') || skills.includes('docker')
    };
    return rules[f] ? rules[f]() : true;
}

function getFilteredRecommendations() {
    const list = recommendationsData.filter(item => {
        if (state.category !== 'all' && item.type !== state.category) return false;
        if (state.need !== 'all' && item.needKey !== state.need) return false;

        if (state.category === 'all') {
            const f = state.all;
            if (f.level !== 'all' && item.level !== f.level) return false;
            if (f.mode !== 'all' && item.mode !== f.mode) return false;
            if (f.cost !== 'all' && item.priceType !== f.cost) return false;
        } else if (state.category === 'course') {
            const f = state.course;
            if (f.level !== 'all' && item.level !== f.level) return false;
            if (f.price !== 'all' && item.priceType !== f.price) return false;
            if (f.provider !== 'all' && !item.provider.toLowerCase().includes(f.provider.toLowerCase())) return false;
            if (f.duration !== 'all') {
                const w = durationInWeeks(item.duration);
                if (w === null) return false;
                if (f.duration === 'short' && w > 4) return false;
                if (f.duration === 'mid' && (w <= 4 || w > 8)) return false;
                if (f.duration === 'long' && w <= 8) return false;
            }
        } else if (state.category === 'scholarship') {
            const f = state.scholarship;
            if (f.degree !== 'all' && !item.degree.includes(f.degree)) return false;
            if (f.coverage === 'full' && !item.coverage.includes('كامل')) return false;
            if (f.coverage === 'partial' && item.coverage.includes('كامل')) return false;
            if (f.country !== 'all' && !item.country.includes(f.country)) return false;
            if (f.deadline === 'open') {
                const d = Date.parse(item.deadline);
                const openByText = /مفتوح|مستمر|open/i.test(item.deadline);
                const openByDate = !isNaN(d) && d >= Date.now();
                if (!openByText && !openByDate) return false;
            }
        } else if (state.category === 'job') {
            const f = state.job;
            const jt = item.jobType;
            if (f.contract === 'internship' && !jt.includes('تدريب')) return false;
            if (f.contract === 'part-time' && !jt.includes('جزئي')) return false;
            if (f.contract === 'full-time' && (jt.includes('تدريب') || jt.includes('جزئي'))) return false;
            if (f.mode !== 'all' && item.mode !== f.mode) return false;
            if (f.field !== 'all' && !matchesJobField(item, f.field)) return false;
        }

        if (state.showSavedOnly && !isSaved(item)) return false;

        const q = state.searchQuery.trim().toLowerCase();
        if (q) {
            const hit = item.title.toLowerCase().includes(q)
                || item.provider.toLowerCase().includes(q)
                || item.desc.toLowerCase().includes(q)
                || item.skills.some(s => String(s).toLowerCase().includes(q))
                || item.needLabel.toLowerCase().includes(q);
            if (!hit) return false;
        }
        return true;
    });

    const sort = state[state.category]?.sort || 'match-desc';
    if (sort === 'match-desc') list.sort((a, b) => b.match - a.match);
    else if (sort === 'match-asc') list.sort((a, b) => a.match - b.match);
    else if (sort === 'title-asc') list.sort((a, b) => a.title.localeCompare(b.title, 'ar'));
    return list;
}

// ============================================================================
// 5. رسم البطاقات
// ============================================================================
const ICONS = {
    course: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
    scholarship: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>',
    job: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>'
};
ICONS.workshop = ICONS.course;
const PIN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';

function buildTags(item) {
    if (item.type === 'course') {
        return `
            <span class="rec-meta-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>${esc(item.duration)}</span>
            <span class="rec-meta-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>مستوى ${esc(item.level)}</span>
            <span class="rec-meta-chip">${PIN}${esc(item.modeLabel)}</span>`;
    }

    if (item.type === 'workshop') {
    return `
        <span class="rec-meta-chip">${PIN}${esc(item.modeLabel)}</span>
        <span class="rec-meta-chip">${esc(item.duration)}</span>`;
}
    if (item.type === 'scholarship') {
        return `
            <span class="rec-meta-chip">${PIN}${esc(item.country)}</span>
            <span class="rec-meta-chip">${ICONS.course}درجة ${esc(item.degree)}</span>
            <span class="rec-meta-chip" style="color:#DC2626;border-color:#FCA5A5;background:#FEF2F2;"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>الموعد: ${esc(item.deadline)}</span>`;
    }
    return `
        <span class="rec-meta-chip">${ICONS.job}${esc(item.jobType)}</span>
        <span class="rec-meta-chip">${PIN}${esc(item.location)}</span>
        <span class="rec-meta-chip" style="color:#059669;border-color:#A7F3D0;background:#ECFDF5;"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>${esc(item.salary)}</span>`;
}









const PER_PAGE = 6;
let lastFilterSig = '';
const recPagination = document.getElementById('recPagination');

function renderPagination(totalPages) {
    if (totalPages <= 1) { recPagination.innerHTML = ''; return; }
    const p = state.page;
    const items = [];
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || Math.abs(i - p) <= 1) items.push(i);
        else if (items[items.length - 1] !== '…') items.push('…');
    }
    recPagination.innerHTML = `
        <button type="button" class="rec-page-btn" data-page="${p - 1}" ${p === 1 ? 'disabled' : ''}>السابق</button>
        ${items.map(i => i === '…'
            ? '<span class="rec-page-dots">…</span>'
            : `<button type="button" class="rec-page-btn ${i === p ? 'active' : ''}" data-page="${i}" ${i === p ? 'aria-current="page"' : ''}>${i}</button>`
        ).join('')}
        <button type="button" class="rec-page-btn" data-page="${p + 1}" ${p === totalPages ? 'disabled' : ''}>التالي</button>
    `;
}

recPagination.addEventListener('click', (e) => {
    const btn = e.target.closest('.rec-page-btn');
    if (!btn || btn.disabled) return;
    state.page = Number(btn.dataset.page);
    renderRecommendations();
    recCardsGrid.scrollIntoView({ behavior: 'smooth', block: 'start' });
});

function renderRecommendations() {
    const filtered = getFilteredRecommendations();

    // أي تغيير بالفلاتر/البحث/القسم يرجّع للصفحة الأولى تلقائياً
    const sig = JSON.stringify([state.category, state.need, state.searchQuery, state.showSavedOnly, state[state.category]]);
    if (sig !== lastFilterSig) { state.page = 1; lastFilterSig = sig; }

    const totalPages = Math.max(1, Math.ceil(filtered.length / PER_PAGE));
    state.page = Math.min(state.page, totalPages);
    const start = (state.page - 1) * PER_PAGE;
    const pageItems = filtered.slice(start, start + PER_PAGE);

    recResultsCount.innerHTML = filtered.length
        ? `عرض <b>${start + 1}–${start + pageItems.length}</b> من <b>${filtered.length}</b> توصية (إجمالي ${recommendationsData.length})`
        : `عرض <b>0</b> من أصل <b>${recommendationsData.length}</b> توصية`;
    savedBookmarksCount.textContent = state.savedKeys.size;

if (filtered.length === 0) {
    renderPagination(0);
    recCardsGrid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:40px;color:#64748B;">لا توجد توصيات مطابقة للفلاتر الحالية.</div>';
    return;
}



    recCardsGrid.innerHTML = pageItems.map(item => {
        const saved = isSaved(item);
        const sub = item.country || item.location || 'برنامج معتمد عالمياً';
        const match = Math.max(0, Math.min(100, item.match));
        return `
        <article class="rec-item-card type-${item.type}" data-id="${esc(item.id)}">
            <div class="rec-card-header">
                <span class="rec-type-badge ${item.type}">${ICONS[item.type]}<span>${esc(item.typeLabel)}</span></span>
                <div class="rec-card-header-actions">
                    <span class="rec-cost-badge ${item.priceType === 'free' ? 'free' : 'highlight'}">${esc(item.priceLabel)}</span>
                    <button type="button" class="btn-card-fav ${saved ? 'saved active' : ''}" data-id="${esc(item.id)}" data-type="${item.type}" title="${saved ? 'إزالة من المفضلة' : 'حفظ في المفضلة'}" aria-label="حفظ في المفضلة">
                        <svg viewBox="0 0 24 24" fill="${saved ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                </div>
            </div>

            <div class="rec-provider-strip">
                <div class="rec-provider-logo" style="background:${esc(item.logoBg)};">${esc(item.logoText)}</div>
                <div class="rec-provider-info">
                    <div class="p-name">${esc(item.provider)}</div>
                    <div class="p-sub">${esc(sub)}</div>
                </div>
            </div>

            <h3 class="rec-item-title" style="cursor:pointer;" title="اضغط للانتقال إلى صفحة التفاصيل">${esc(item.title)}</h3>

            <div class="rec-tags-strip">${buildTags(item)}</div>

            <div class="rec-need-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span><b>يلبي احتياجك:</b> ${esc(item.needLabel)}</span>
            </div>

            <p class="rec-item-desc">${esc(item.desc)}</p>

            <div class="rec-ai-rationale">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <div><b>لماذا نوصي بها؟</b> ${esc(item.why)}</div>
            </div>

            <div class="rec-match-bar">
                <div class="rec-match-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>توافق مع احتياجاتك وطموحك</span>
                </div>
                <div class="rec-match-progress-wrap"><div class="rec-match-progress-fill" style="width:${match}%;"></div></div>
                <span class="rec-match-score">${match}%</span>
            </div>
            <div class="rec-card-actions">
                ${item.type === 'workshop' ? (
                    item.is_registered ? `
                        <span style="background:#ECFDF5;color:#047857;border:1px solid #A7F3D0;padding:8px 14px;border-radius:10px;font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:6px;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            مسجّل بالورشة
                        </span>
                    ` : `
                                           <form method="POST" action="/student/workshops/${item.id}/register" style="display:inline;margin:0;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn-rec-primary" style="background:#059669;border-color:#059669;" title="حجز مقعد فوري">
                            <span>حجز مقعد فوري</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        </button>
                    </form>
                    `
                ) : ''}

                <button type="button" class="btn-rec-primary btn-open-modal" data-id="${esc(item.id)}">
                    <span>عرض التفاصيل الكاملة</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
                <button type="button" class="btn-rec-outline btn-share-rec" data-id="${esc(item.id)}" title="نسخ رابط التوصية">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                </button>
            </div>
        </article>`;
    }).join('');
        renderPagination(totalPages);
}

// ============================================================================
// 6. الأحداث (Event Delegation — ربط مرة واحدة بدل إعادة الربط بعد كل رسم)
// ============================================================================
recCardsGrid.addEventListener('click', async (e) => {
    const favBtn = e.target.closest('.btn-card-fav');
    if (favBtn) {
        e.stopPropagation();
        await toggleFavorite(favBtn.dataset.type, favBtn.dataset.id, favBtn);
        return;
    }
    const shareBtn = e.target.closest('.btn-share-rec');
    if (shareBtn) {
        e.stopPropagation();
        shareRecommendation(shareBtn.dataset.id);
        return;
    }
    const openBtn = e.target.closest('.btn-open-modal');
    if (openBtn) {
        openDetailModal(openBtn.dataset.id);
        return;
    }
    const title = e.target.closest('.rec-item-title');
    if (title) {
        const card = title.closest('.rec-item-card');
        if (card) openDetailModal(card.dataset.id);
    }
});

// المفضلة عبر Laravel فقط
async function toggleFavorite(type, id, button) {
    if (button) button.disabled = true;
    try {
        const response = await fetch(`/favorites/${encodeURIComponent(type)}/${encodeURIComponent(id)}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (!response.ok) throw new Error('Favorite request failed');
        const result = await response.json();

        if (result.status === 'success') {
            const key = favKey(type, id);
            if (result.favorited) state.savedKeys.add(key);
            else state.savedKeys.delete(key);
            renderRecommendations();
            showToast(result.favorited ? 'تمت الإضافة إلى المفضلة' : 'تمت الإزالة من المفضلة', 'success');
        } else {
            throw new Error('Unexpected response');
        }
    } catch (error) {
        console.error('Favorite error:', error);
        showToast('تعذر تحديث المفضلة، حاول مرة أخرى', 'info');
        if (button) button.disabled = false;
    }
}

function shareRecommendation(id) {
    const item = findItem(id);
    if (!item) return;
    const shareUrl = `${window.location.origin}${window.location.pathname}?rec=${encodeURIComponent(id)}`;
    if (!navigator.clipboard) {
        showToast('النسخ غير مدعوم في هذا المتصفح.', 'info');
        return;
    }
    navigator.clipboard.writeText(shareUrl)
        .then(() => showToast(`تم نسخ رابط التوصية (${item.title}) إلى الحافظة!`, 'success'))
        .catch(() => showToast('تعذر نسخ الرابط تلقائياً.', 'info'));
}

// التبويبات
recCategoryTabs.querySelectorAll('.rec-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        recCategoryTabs.querySelectorAll('.rec-tab-btn').forEach(b => {
            b.classList.remove('active');
            b.setAttribute('aria-selected', 'false');
        });
        btn.classList.add('active');
        btn.setAttribute('aria-selected', 'true');
        state.category = btn.dataset.type;
        renderDynamicFiltersUI();
        renderRecommendations();
    });
});

// فلاتر الاحتياجات
recNeedsFilterPills.querySelectorAll('.need-pill-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        recNeedsFilterPills.querySelectorAll('.need-pill-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        state.need = btn.dataset.need;
        renderRecommendations();
    });
});

// البحث
recSearchInput.addEventListener('input', (e) => {
    state.searchQuery = e.target.value;
    btnRecSearchClear.classList.toggle('visible', state.searchQuery.trim() !== '');
    renderRecommendations();
});

btnRecSearchClear.addEventListener('click', () => {
    recSearchInput.value = '';
    state.searchQuery = '';
    btnRecSearchClear.classList.remove('visible');
    recSearchInput.focus();
    renderRecommendations();
});

btnToggleSavedOnly.addEventListener('click', () => {
    state.showSavedOnly = !state.showSavedOnly;
    btnToggleSavedOnly.classList.toggle('active', state.showSavedOnly);
    renderRecommendations();
});

function resetAllFilters() {
    state.category = 'all';
    state.need = 'all';
    state.searchQuery = '';
    state.showSavedOnly = false;
    state.all = { level: 'all', mode: 'all', cost: 'all', sort: 'match-desc' };
    state.course = { level: 'all', price: 'all', provider: 'all', duration: 'all', sort: 'match-desc' };
    state.scholarship = { degree: 'all', coverage: 'all', country: 'all', deadline: 'all', sort: 'match-desc' };
    state.job = { contract: 'all', mode: 'all', field: 'all', sort: 'match-desc' };
state.page = 1;
    recCategoryTabs.querySelectorAll('.rec-tab-btn').forEach(b => {
        const on = b.dataset.type === 'all';
        b.classList.toggle('active', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    recNeedsFilterPills.querySelectorAll('.need-pill-btn').forEach(b => b.classList.toggle('active', b.dataset.need === 'all'));
    recSearchInput.value = '';
    btnRecSearchClear.classList.remove('visible');
    btnToggleSavedOnly.classList.remove('active');

    renderDynamicFiltersUI();
    renderRecommendations();
    showToast('تمت إعادة ضبط جميع الفلاتر بنجاح.', 'info');
}
btnResetAllFilters.addEventListener('click', resetAllFilters);

// ============================================================================
// 7. نافذة التفاصيل
// ============================================================================
const recDetailModalOverlay = document.getElementById('recDetailModalOverlay');
const modalIcon = document.getElementById('modalIcon');
const modalTypeBadgeContainer = document.getElementById('modalTypeBadgeContainer');
const modalTitle = document.getElementById('modalTitle');
const modalProvider = document.getElementById('modalProvider');
const modalDynamicBody = document.getElementById('modalDynamicBody');
const modalActionBtn = document.getElementById('modalActionBtn');
const modalActionBtnText = document.getElementById('modalActionBtnText');

const CHECK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>';
const INFO = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>';
const SHIELD = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>';

const bullets = arr => arr.map(x => `<li>${CHECK} ${esc(x)}</li>`).join('');
const tags = (arr, prefix = '') => arr.map(x => `<span class="rec-skill-tag">${prefix}${esc(x)}</span>`).join('');
const metaBox = (k, v, green = false) => `<div class="rec-modal-meta-box"><span class="k">${k}</span><span class="v" ${green ? 'style="color:#059669;"' : ''}>${esc(v)}</span></div>`;
const needBox = item => `<div class="rec-need-badge" style="margin-top:4px;">${SHIELD}<span><b>الاحتياج المستهدف:</b> ${esc(item.needLabel)}</span></div>`;
const descBox = (title, item) => `<div><h4 class="rec-modal-section-title">${INFO} ${title}</h4><p style="font-size:13.5px;line-height:1.7;color:#475569;margin:0;">${esc(item.desc)}</p></div>`;
const whyBox = (title, item) => `<div class="course-modal-why">${INFO}<p><b>${title}</b> ${esc(item.why)}</p></div>`;

function openDetailModal(id) {
    const item = findItem(id);
    if (!item) return;

    modalIcon.style.background = item.logoBg;
    modalIcon.innerHTML = `<span style="font-weight:800;font-size:14px;color:#FFF;">${esc(item.logoText)}</span>`;
    modalTitle.textContent = item.title;
    modalProvider.innerHTML = `${INFO.replace('<svg', '<svg width="13" height="13"')} ${esc(item.provider)} ${item.country ? '• ' + esc(item.country) : (item.location ? '• ' + esc(item.location) : '')}`;

    const badgeStyle = item.type === 'course'
        ? 'background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;'
        : item.type === 'scholarship'
            ? 'background:#ECFDF5;color:#047857;border:1px solid #A7F3D0;'
            : 'background:#F5F3FF;color:#6D28D9;border:1px solid #DDD6FE;';
    modalTypeBadgeContainer.innerHTML = `<span class="rec-type-badge" style="${badgeStyle}">${esc(item.typeLabel)} • توافق مع احتياجاتك ${item.match}%</span>`;

    modalActionBtn.href = safeLink(item.link);
    if (item.type === 'course') {
modalActionBtnText.textContent = 'شاهد التفاصيل وسجّل';
        modalDynamicBody.innerHTML = `
            <div class="rec-modal-meta-grid">
                ${metaBox('المدة الزمنية', item.duration)}
                ${metaBox('المستوى الأكاديمي', item.level)}
                ${metaBox('تكلفة التسجيل', item.priceLabel, true)}
            </div>
            ${needBox(item)}
            ${descBox('عن هذا البرنامج التدريبي', item)}
            ${whyBox('لماذا نوصي به لاحتياجاتك؟', item)}
            <div><h4 class="rec-modal-section-title">أبرز المحاور التدريبية في المساق</h4><ul class="rec-modal-bullets">${bullets(item.syllabus)}</ul></div>
            <div><h4 class="rec-modal-section-title">المهارات المكتسبة</h4><div class="rec-skills-wrap">${tags(item.skills)}</div></div>`;
    } else if (item.type === 'scholarship') {
        modalActionBtnText.textContent = 'التقديم على المنحة الدراسية';
        modalDynamicBody.innerHTML = `
            <div class="rec-modal-meta-grid">
                ${metaBox('الدولة والجامعة', item.country)}
                ${metaBox('الدرجة الأكاديمية', item.degree)}
                ${metaBox('نسبة التغطية', item.coverage, true)}
            </div>
            ${needBox(item)}
            ${descBox('نظرة عامة على المنحة', item)}
            ${whyBox('كيف تلبي هذه المنحة احتياجاتك المالية؟', item)}
            <div><h4 class="rec-modal-section-title">المزايا والتمويل المشمول</h4><ul class="rec-modal-bullets">${bullets(item.benefits)}</ul></div>
            <div><h4 class="rec-modal-section-title">شروط الأهلية والقبول</h4><ul class="rec-modal-bullets">${bullets(item.eligibility)}</ul></div>
            <div><h4 class="rec-modal-section-title">المستندات المطلوبة للتقديم</h4><div class="rec-skills-wrap">${tags(item.documents, '📄 ')}</div></div>`;
    }      else if (item.type === 'workshop') {
          if (item.is_registered) {
              modalActionBtn.style.background = '#059669';
              modalActionBtn.style.pointerEvents = 'none';
              modalActionBtnText.textContent = 'أنت مسجّل بالفعل في الورشة ✓';
          } else {
              modalActionBtn.style.background = '';
              modalActionBtn.style.pointerEvents = '';
              modalActionBtn.removeAttribute('target');
              modalActionBtn.href = 'javascript:void(0);';
              modalActionBtnText.textContent = 'سجّل في الورشة الآن (حجز فوري)';
                         modalActionBtn.onclick = function(e) {
                  e.preventDefault();
                  submitWorkshopRegister('/student/workshops/' + item.id + '/register');
              };
          }
          modalDynamicBody.innerHTML = `
              <div class="rec-modal-meta-grid">
                  ${metaBox('طبيعة الحضور', item.modeLabel)}
                  ${metaBox('الموعد', item.duration)}
                  ${metaBox('الرسوم', item.priceLabel, true)}
              </div>
              ${needBox(item)}
              ${descBox('عن الورشة', item)}
              ${whyBox('لماذا نوصي بها؟', item)}`;
      }else {
        modalActionBtnText.textContent = 'التقديم على الوظيفة / التدريب';
        modalDynamicBody.innerHTML = `
            <div class="rec-modal-meta-grid">
                ${metaBox('طبيعة العمل', item.modeLabel)}
                ${metaBox('نوع التعاقد', item.jobType)}
                ${metaBox('المكافأة / الراتب', item.salary, true)}
            </div>
            ${needBox(item)}
            ${descBox('وصف الفرصة الوظيفية / التدريبية', item)}
            ${whyBox('لماذا تلائم هذه الفرصة جدولك الدراسي وطموحك؟', item)}
            <div><h4 class="rec-modal-section-title">المسؤوليات والمهام المتوقعة</h4><ul class="rec-modal-bullets">${bullets(item.responsibilities)}</ul></div>
            <div><h4 class="rec-modal-section-title">شروط ومتطلبات التقدم</h4><ul class="rec-modal-bullets">${bullets(item.eligibility)}</ul></div>
            <div><h4 class="rec-modal-section-title">المهارات والتقنيات المطلوبة</h4><div class="rec-skills-wrap">${tags(item.skills, '⚡ ')}</div></div>`;
    }

    recDetailModalOverlay.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDetailModal() {
    recDetailModalOverlay.classList.remove('open');
    document.body.style.overflow = '';
}

document.getElementById('recDetailModalClose').addEventListener('click', closeDetailModal);
document.getElementById('recDetailModalCancel').addEventListener('click', closeDetailModal);
recDetailModalOverlay.addEventListener('click', e => { if (e.target === recDetailModalOverlay) closeDetailModal(); });
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && recDetailModalOverlay.classList.contains('open')) closeDetailModal();
});

// ============================================================================
// 8. التنبيهات
// ============================================================================
const recToastContainer = document.getElementById('recToastContainer');

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `rec-toast-msg ${type}`;
    const iconSvg = type === 'success'
        ? '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>'
        : '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>';
    toast.innerHTML = `${iconSvg}<span>${esc(message)}</span>`;
    recToastContainer.appendChild(toast);
    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 250);
    }, 3200);
}

// ============================================================================
// 9. القائمة الجانبية للجوال
// ============================================================================
const btnOpenMobileDrawer = document.getElementById('btnOpenMobileDrawer');
const btnCloseMobileDrawer = document.getElementById('btnCloseMobileDrawer');
const mobileDrawerOverlay = document.getElementById('mobileDrawerOverlay');
const mobileDrawerBody = document.getElementById('mobileDrawerBody');
const desktopSidebar = document.querySelector('.sidebar');

if (desktopSidebar && mobileDrawerBody) mobileDrawerBody.innerHTML = desktopSidebar.innerHTML;

function openMobileDrawer() {
    if (!mobileDrawerOverlay) return;
    mobileDrawerOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeMobileDrawer() {
    if (!mobileDrawerOverlay) return;
    mobileDrawerOverlay.classList.remove('active');
    document.body.style.overflow = '';
}
if (btnOpenMobileDrawer) btnOpenMobileDrawer.addEventListener('click', openMobileDrawer);
if (btnCloseMobileDrawer) btnCloseMobileDrawer.addEventListener('click', closeMobileDrawer);
if (mobileDrawerOverlay) mobileDrawerOverlay.addEventListener('click', e => { if (e.target === mobileDrawerOverlay) closeMobileDrawer(); });
if (document.getElementById('countTabWorkshops')) {
    document.getElementById('countTabWorkshops').textContent = recommendationsData.filter(i => i.type === 'workshop').length;
}

// ============================================================================
// 10. التشغيل
// ============================================================================
const directRecId = new URLSearchParams(window.location.search).get('rec');

renderDynamicFiltersUI();
renderRecommendations();

if (directRecId) setTimeout(() => openDetailModal(directRecId), 300);



function submitWorkshopRegister(url) {
    if (!url) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = '_token';
    input.value = '{{ csrf_token() }}';
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}
</script>

@endpush
