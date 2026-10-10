 <!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>المحتوى الأكاديمي — لوحة تحكم الإدارة | NextStep AI</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboardcss/settings-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboardcss/academic-content.css') }}">
</head>
<body data-page="academic-content">

<header class="admin-topbar" id="adminTopbar"></header>

<div class="admin-layout">
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <main class="admin-main admin-main-content">

    {{-- Page Header --}}
    <div class="admin-page-head">
        <div>
            <h1>المحتوى الأكاديمي</h1>
            <p>إدارة الكليات والعمادات الخاصة بالجامعة.</p>
        </div>


            <button
                type="button"
                class="btn-cancel-outline"
                onclick="window.location.href='{{ url('/university/settings') }}'"
            >
                ← رجوع للإعدادات
            </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="academic-settings-wrapper">

        {{-- ===================== STEPPER ===================== --}}
        <aside class="academic-stepper">
            <h3 class="academic-stepper-title">أقسام المحتوى الأكاديمي</h3>

            <ul class="academic-stepper-list">
                @if($showFaculties)
                <li>
                    <button type="button" class="academic-step active" data-target="panelColleges">
                        <span class="academic-step-number">1</span>
                        <span class="academic-step-text">
                            <strong>الكليات</strong>
                            <span>إدارة الكليات في الجامعة</span>
                        </span>
                    </button>
                </li>
                @endif

                <li>
                    <button type="button" class="academic-step {{ $showFaculties ? '' : 'active' }}" data-target="panelDeanships">
                        <span class="academic-step-number">2</span>
                        <span class="academic-step-text">
                            <strong>العمادات</strong>
                            <span>إدارة العمادات في الجامعة</span>
                        </span>
                    </button>
                </li>
            </ul>
        </aside>

        {{-- ===================== PANELS ===================== --}}
        <div>

            {{-- ===================== 1 — COLLEGES ===================== --}}
            @if($showFaculties)
            <section class="academic-panel active" id="panelColleges">

                <div class="academic-panel-head">
                    <div>
                        <h2 class="academic-panel-title">الكليات</h2>
                        <p class="academic-panel-desc">إدارة الكليات المرتبطة بالجامعة.</p>
                    </div>

                    <a href="{{ route('university.faculties.create') }}" class="academic-add-btn">
                        + إضافة كلية
                    </a>
                </div>

                {{-- إحصائيات --}}
                <div class="academic-stats">
                    <div class="academic-stat">
                        <strong>{{ $faculties->count() }}</strong>
                        <span>كلية مسجلة</span>
                    </div>

                    <div class="academic-stat">
                        <strong>{{ $faculties->sum('deanships_count') }}</strong>
                        <span>عمادة تابعة</span>
                    </div>
                </div>

                <div class="academic-subsection-head">
                    <h3>قائمة الكليات</h3>
                </div>

                <div class="academic-list">
                    @forelse ($faculties as $faculty)
                        <div class="academic-list-row">
                            <div class="academic-list-row-info">
                                <strong>{{ $faculty->name }}</strong>
                                <div class="academic-list-row-meta">
                                    <span class="academic-badge blue">{{ $faculty->deanships_count }} عمادة</span>
                                </div>
                            </div>

                            <div class="academic-actions">
                              <a href="{{ route('university.faculties.edit', $faculty) }}" class="academic-action">
    تعديل
</a>
                            </div>
                        </div>
                    @empty
                        <div class="academic-list-empty">لا يوجد كليات مضافة .</div>
                    @endforelse
                </div>

            </section>
            @endif

            {{-- ===================== 2 — DEANSHIPS ===================== --}}
            <section class="academic-panel {{ $showFaculties ? '' : 'active' }}" id="panelDeanships">

                <div class="academic-panel-head">
                    <div>
                        <h2 class="academic-panel-title">العمادات</h2>
                        <p class="academic-panel-desc">إدارة العمادات المرتبطة بالجامعة.</p>
                    </div>

                 <a href="{{ route('university.deanships.create') }}" class="academic-add-btn">
    + إضافة عمادة
</a>
                </div>

                {{-- إحصائيات --}}
                <div class="academic-stats">
                    <div class="academic-stat">
                        <strong>{{ $deanships->count() }}</strong>
                        <span>عمادة مسجلة</span>
                    </div>

                    <div class="academic-stat">
                        <strong>{{ $deanships->sum('majors_count') }}</strong>
                        <span>تخصصاً</span>
                    </div>
                </div>

                <div class="academic-subsection-head">
                    <h3>قائمة العمادات</h3>
                </div>

                <div class="academic-list">
                    @forelse ($deanships as $deanship)
                        @php
                            // حالة تقريبية بناءً على اكتمال البيانات الأساسية
                            // (ما في عمود "status" فعلي بقاعدة البيانات حاليًا)
                            $isComplete = filled($deanship->dean_name)
                                && filled($deanship->email)
                                && filled($deanship->description);
                        @endphp

                        <div class="academic-list-row">
                            <div class="academic-list-row-info">
                                <strong>{{ $deanship->name }}</strong>
                                <div class="academic-list-row-meta">
                                    <span>{{ $deanship->faculty->name ?? 'عمادة عامة (بدون كلية)' }}</span>
                                    <span>{{ $deanship->majors_count }} تخصص</span>
                                    <span class="academic-badge {{ $isComplete ? 'success' : 'warning' }}">
                                        {{ $isComplete ? 'مكتمل' : 'يحتاج مراجعة' }}
                                    </span>
                                </div>
                            </div>

                            <div class="academic-actions">
                                <button type="button"
                                        class="academic-action js-view-majors"
                                        data-name="{{ $deanship->name }}"
                                        data-url="{{ Route::has('university.browse.majors') ? route('university.browse.majors', $deanship) : '' }}">
                                    عرض
                                </button>

                                {{-- راوت التعديل مش موجود لسه بالمشروع (university.deanships.edit) --}}
                                <a href="{{ Route::has('university.deanships.edit') ? route('university.deanships.edit', $deanship) : '#' }}" class="academic-action">
                                    تعديل
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="academic-list-empty"> لا يوجد كليات مضافة.</div>
                    @endforelse
                </div>

            </section>

        </div>

    </div>

    {{-- ===================== MODAL: تخصصات العمادة ===================== --}}
    <div class="majors-modal-overlay" id="majorsModal">
        <div class="majors-modal-box">
            <div class="majors-modal-head">
                <h3 id="majorsModalTitle">تخصصات العمادة</h3>
                <button type="button" class="majors-modal-close" onclick="closeMajorsModal()" aria-label="إغلاق">&times;</button>
            </div>
            <div class="majors-modal-list" id="majorsModalList"></div>
        </div>
    </div>

  </main>
</div>

<style>

</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const steps = document.querySelectorAll('.academic-step');
    const panels = document.querySelectorAll('.academic-panel');

    function showPanel(targetId) {
        panels.forEach(panel => {
            panel.classList.toggle('active', panel.id === targetId);
        });

        steps.forEach(step => {
            step.classList.toggle('active', step.dataset.target === targetId);
        });
    }

    steps.forEach(step => {
        step.addEventListener('click', () => showPanel(step.dataset.target));
    });

    // ===================== نافذة تخصصات العمادة =====================
    const majorsModal = document.getElementById('majorsModal');
    const majorsModalTitle = document.getElementById('majorsModalTitle');
    const majorsModalList = document.getElementById('majorsModalList');

    document.querySelectorAll('.js-view-majors').forEach(btn => {
        btn.addEventListener('click', () => {
            const name = btn.dataset.name;
            const url = btn.dataset.url;

            majorsModalTitle.textContent = 'تخصصات ' + name;
            majorsModalList.innerHTML = '<div class="academic-list-empty">جارٍ التحميل...</div>';
            majorsModal.classList.add('open');

            if (!url) {
                majorsModalList.innerHTML = '<div class="academic-list-empty">تعذر تحميل التخصصات لهذه العمادة.</div>';
                return;
            }

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(res => res.json())
                .then(data => {
                    majorsModalList.innerHTML = '';
                    const majors = data.majors || [];

                    if (majors.length === 0) {
                        majorsModalList.innerHTML = '<div class="academic-list-empty">لا يوجد تخصصات مضافة لهذه العمادة بعد.</div>';
                        return;
                    }

          majors.forEach(major => {
    const item = document.createElement('div');
    item.className = 'majors-modal-item';
    item.innerHTML = `
        <div class="majors-modal-item-name">${major.title}</div>
        <div class="majors-modal-item-hours">${major.total_credit_hours ?? '-'} ساعة معتمدة</div>
    `;
    majorsModalList.appendChild(item);
});
                })
                .catch(() => {
                    majorsModalList.innerHTML = '<div class="academic-list-empty">حدث خطأ أثناء تحميل التخصصات، حاول مرة أخرى.</div>';
                });
        });
    });

    majorsModal.addEventListener('click', (e) => {
        if (e.target === majorsModal) closeMajorsModal();
    });
});

function closeMajorsModal() {
    document.getElementById('majorsModal').classList.remove('open');
}
</script>

 <script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ route('university.statistics') }}",
    support:       "{{route('university.support')}}",
    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications')}}",
    addProgram:    "{{ route('university.majors') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl: @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png')),

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>
</body>
</html>
