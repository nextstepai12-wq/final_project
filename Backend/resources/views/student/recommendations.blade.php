@extends('layouts.app')
@section('title', 'الدورات التدريبية المقترحة — NextStep AI')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course-modal.css') }}">
    <style>
        body {
            background: radial-gradient(circle at top left, rgba(53,208,255,0.18), transparent 28%), radial-gradient(circle at bottom right, rgba(47,107,255,0.16), transparent 30%), linear-gradient(135deg, #f4f8ff 0%, #eef4ff 45%, #f8fbff 100%);
        }
        .sidebar {
            height: 100%;
            min-height: 791px;
            border: 1px solid var(--border-gray);
        }
    </style>
@endsection

@section('content')
<!-- Main Page Layout (Responsive Grid with Sidebar) -->
<div class="layout" style="margin-top: 80px;">
    
    <!-- ===== MAIN CONTENT ===== -->
    <main class="main">
        
        <!-- Hero Banner (Figma Design) -->
        <section class="courses-hero-banner">
            <div class="hero-text-content">
                <div class="hero-ai-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
                    </svg>
                    <span>محرك NextStep AI للتوصية الذكية</span>
                </div>
                <h1>دورات تدريبية مخصصة <span class="highlight-cyan">لبناء مستقبلك</span> الأكاديمي</h1>
                <p>اخترنا لك هذه البرامج التطويرية بالاعتماد على خوارزميات تحليل تخصصك، متطلبات سوق العمل، وشراكاتنا مع منصات التعليم العالمية.</p>
            </div>
            
            <!-- Glass Stats Card -->
            <div class="hero-stats-card">
               
                <div class="hero-stat-row">
                    <div class="stat-icon-circle blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <div class="stat-val">6 دورات</div>
                        <div class="stat-lbl">مقترحة لهذا الفصل</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Level Filter Toolbar & Counter -->
        <div class="courses-toolbar">
            <div class="toolbar-filters" id="courseFilterPills">
                <span class="toolbar-label">تصفية حسب المستوى:</span>
                <button class="filter-chip active" data-level="all" type="button">جميع المستويات</button>
                <button class="filter-chip" data-level="مبتدئ" type="button">
                    <span>مبتدئ</span>
                    <span class="filter-dot green"></span>
                </button>
                <button class="filter-chip" data-level="متوسط" type="button">
                    <span>متوسط</span>
                    <span class="filter-dot amber"></span>
                </button>
                <button class="filter-chip" data-level="متقدم" type="button">
                    <span>متقدم</span>
                    <span class="filter-dot blue"></span>
                </button>
            </div>
            <div class="courses-count-pill" id="coursesCountBadge">
                عرض 6 من أصل 6 دورات
            </div>
        </div>

        <!-- 2-Column Courses Grid -->
        <div class="courses-grid" id="coursesGrid"></div>

    </main>

    <!-- Sidebar Navigation -->
    @include('partials.student-sidebar')

</div>

<!-- Course Details Modal -->
<div class="course-modal-overlay" id="courseModalOverlay">
    <div class="course-modal" id="courseModal" role="dialog" aria-modal="true" aria-labelledby="courseModalTitle">
        <div class="course-modal-head">
            <div class="course-modal-head-left">
                <span class="course-type-icon" id="modalIcon"></span>
                <div>
                    <h3 id="courseModalTitle">—</h3>
                    <div class="course-provider-name" id="modalProvider"></div>
                </div>
            </div>
            <button class="course-modal-close" id="courseModalClose" type="button" aria-label="إغلاق النافذة">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="course-modal-body">
            <div class="course-modal-meta-grid">
                <div class="course-modal-meta-box">
                    <span class="k">المدة الزمنية</span>
                    <span class="v" id="modalDuration">—</span>
                </div>
                <div class="course-modal-meta-box">
                    <span class="k">المستوى الأكاديمي</span>
                    <span class="v" id="modalLevel">—</span>
                </div>
                <div class="course-modal-meta-box">
                    <span class="k">تكلفة التسجيل</span>
                    <span class="v" id="modalPrice">—</span>
                </div>
            </div>
            <div class="course-modal-section">
                <h5>عن البرنامج التدريبي</h5>
                <p id="modalDesc">—</p>
            </div>
            <div class="course-modal-why">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <p id="modalWhy">—</p>
            </div>
        </div>
        <div class="course-modal-foot">
            <button class="btn-modal-cancel" id="courseModalCancel" type="button">إغلاق</button>
            <a class="btn-modal-enroll" id="modalEnrollBtn" href="#" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14L21 3"/></svg>
                سجّل بالدورة الآن
            </a>
        </div>
    </div>
</div>

<!-- Floating Action Widgets -->
<div class="floating-widgets">
    <a href="{{ url('/chatbot') }}" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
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
    // Courses data fetched from database
    const trainingCourses = @json($trainingCourses);

    // SVGs for course type icons
    const iconSvgMap = {
        blue: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10-5z"/><path d="M6 12v5c0 1.5 2.5 3 6 3s6-1.5 6-3v-5"/></svg>',
        navy: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 12h8M12 8v8"/></svg>',
        mint: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h4l3 8 4-16 3 8h4"/></svg>',
        amber: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>'
    };

    const coursesGrid = document.getElementById('coursesGrid');
    const courseFilterPills = document.getElementById('courseFilterPills');
    const coursesCountBadge = document.getElementById('coursesCountBadge');
    let currentFilter = 'all';

    // Render courses to grid
    function renderCourses() {
        const filtered = trainingCourses.filter(c => currentFilter === 'all' || c.level === currentFilter);
        
        // Update counter badge
        coursesCountBadge.textContent = `عرض ${filtered.length} من أصل ${trainingCourses.length} دورات`;

        coursesGrid.innerHTML = filtered.map(c => `
            <div class="course-card">
                <div class="course-card-top">
                    <span class="course-price-badge ${c.price}">${c.price_label}</span>
                    <div class="course-provider-group">
                        <span class="course-provider-name">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 3"/>
                            </svg>
                            ${c.provider}
                        </span>
                        <span class="course-type-icon ${c.icon}">
                            ${iconSvgMap[c.icon] || iconSvgMap.blue}
                        </span>
                    </div>
                </div>

                <h3 class="course-card-title">${c.title}</h3>

                <div class="course-meta-tags">
                    <span class="course-tag">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        ${c.duration}
                    </span>
                    <span class="course-tag">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        مستوى ${c.level}
                    </span>
                </div>

                <p class="course-card-desc">${c.description}</p>

                <div class="academic-match-bar">
                    <div class="academic-match-label">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                        <span>توافق مع مسارك الأكاديمي</span>
                    </div>
                    <span class="academic-match-pct">• ${c.match_percentage}%</span>
                </div>

                <button class="btn-course-action" data-course-id="${c.id}" type="button">
                    <span>عرض التفاصيل والتسجيل</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
            </div>
        `).join('');

        // Bind click events to action buttons
        coursesGrid.querySelectorAll('.btn-course-action').forEach(btn => {
            btn.addEventListener('click', () => openCourseModal(btn.dataset.courseId));
        });
    }

    // Filter chips interaction
    courseFilterPills.querySelectorAll('.filter-chip').forEach(chip => {
        chip.addEventListener('click', () => {
            courseFilterPills.querySelectorAll('.filter-chip').forEach(btn => btn.classList.remove('active'));
            chip.classList.add('active');
            currentFilter = chip.dataset.level;
            renderCourses();
        });
    });

    // Initialize display
    renderCourses();

    // Modal Logic
    const courseModalOverlay = document.getElementById('courseModalOverlay');

    function openCourseModal(courseId) {
        const course = trainingCourses.find(c => c.id == courseId);
        if (!course) return;

        document.getElementById('modalIcon').className = 'course-type-icon ' + course.icon;
        document.getElementById('modalIcon').innerHTML = iconSvgMap[course.icon] || iconSvgMap.blue;
        document.getElementById('courseModalTitle').textContent = course.title;
        document.getElementById('modalProvider').innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 3"/>
            </svg>
            ${course.provider}
        `;
        document.getElementById('modalDuration').textContent = course.duration;
        document.getElementById('modalLevel').textContent = course.level;
        document.getElementById('modalPrice').textContent = course.price_label;
        document.getElementById('modalDesc').textContent = course.description;
        document.getElementById('modalWhy').textContent = course.why;
        document.getElementById('modalEnrollBtn').href = course.link;

        courseModalOverlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeCourseModal() {
        courseModalOverlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    document.getElementById('courseModalClose').addEventListener('click', closeCourseModal);
    document.getElementById('courseModalCancel').addEventListener('click', closeCourseModal);
    courseModalOverlay.addEventListener('click', (e) => {
        if (e.target === courseModalOverlay) closeCourseModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && courseModalOverlay.classList.contains('open')) closeCourseModal();
    });
</script>
@endsection
