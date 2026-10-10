@extends('layouts.student')

@php
  $enrolledCourses = $enrolledCourses ?? collect();

  // إحصاءات من البيانات الحقيقية
  $totalCourses = $enrolledCourses->flatten(1)->count();
  $totalHours   = $enrolledCourses->flatten(1)->sum(fn ($sc) => (int) ($sc->studyPlanCourse->effective_credit_hours ?? 0));

  // عدد مواد الخطة كاملة (إن مرّرها الكونترولر) لحساب شريط التقدم
  $planTotal = isset($studyPlan) && $studyPlan ? $studyPlan->studyPlanCourses->count() : null;
  $percent   = ($planTotal && $planTotal > 0) ? min(100, round(($totalCourses / $planTotal) * 100)) : null;

  // السنوات المتوفرة للتبويبات
  $yearNames = [1 => 'السنة الأولى', 2 => 'السنة الثانية', 3 => 'السنة الثالثة', 4 => 'السنة الرابعة', 5 => 'السنة الخامسة', 6 => 'السنة السادسة'];
  $years = $enrolledCourses->map(fn ($courses) => $courses->first()->studyPlanCourse->year_number ?? null)
            ->filter()->unique()->sort()->values();
@endphp

@section('title', 'المواد المنزلة بالفصول — NextStep AI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/study-plan2.css') }}">
@endpush

@section('content')

  <!-- شريط فتح القائمة للشاشات الصغيرة -->
  <div class="mobile-sidebar-toggle-bar">
    <button type="button" class="btn-mobile-sidebar-trigger" id="btnOpenMobileDrawer">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
      </svg>
      <span>تصفح القائمة والخدمات الرئيسية</span>
    </button>
  </div>

  <!-- البانر -->
  <section class="plan-hero-banner">
    <div class="hero-text-content">
      <div class="hero-ai-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
        </svg>
        <span>منظومة المقررات الذكية • NextStep AI</span>
      </div>
      <h1 class="hero-title">المواد الدراسية المنزلة <span class="highlight-cyan">بالفصول</span></h1>
      <p class="hero-desc">
        قائمة المواد التي أضفتها من خطتك الدراسية
        @if(!empty($major)) ({{ $major->title }}) @endif
        مصنفة حسب الفصل والسنوات الدراسية
      </p>
    </div>

    <div class="hero-stats-card">
      <div class="hero-stat-row">
        <div class="stat-icon-circle blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
          </svg>
        </div>
        <div class="stat-info">
          <div class="stat-val" id="heroStatCoursesCount">{{ $totalCourses }} مادة</div>
          <div class="stat-lbl">مسجلة بالفصول</div>
        </div>
      </div>
    </div>
  </section>

  <!-- البحث -->
  <div class="course-search-row">
    <label for="courseSearchInput">البحث في المواد المنزلة:</label>
    <div class="search-input-wrapper">
      <input type="text" id="courseSearchInput" placeholder="ابحث برمز المساق أو اسمه (مثل: CS101 أو هياكل البيانات)...">
      <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
      </svg>
    </div>
  </div>

  <!-- تبويبات السنوات (من البيانات الفعلية) -->
  <div class="plan-tabs" role="tablist">
    <button type="button" class="plan-tab-btn active" data-tab="all">جميع الفصول</button>
    @foreach($years as $y)
      <button type="button" class="plan-tab-btn" data-tab="{{ $y }}">{{ $yearNames[$y] ?? "السنة {$y}" }}</button>
    @endforeach
  </div>

  <div class="plan-layout">

    <!-- الفصول والمواد -->
    <div class="plan-table-wrap">
      <div id="enrolledContainer" class="semesters-grid">

        @forelse($enrolledCourses as $semester => $courses)
          @php
            $semYear = $courses->first()->studyPlanCourse->year_number ?? '';
            $semHours = $courses->sum(fn ($sc) => (int) ($sc->studyPlanCourse->effective_credit_hours ?? 0));
          @endphp

          <div class="semester-block" data-year="{{ $semYear }}">
            <div class="semester-block-header">
              <div class="semester-title-wrap">
                <h3 class="semester-block-title">{{ $semester }}</h3>
              </div>
              <div class="semester-tags-wrap">
                <span class="badge-pill badge-cyan"><span class="sem-hours">{{ $semHours }}</span> ساعات معتمدة</span>
                <span class="badge-pill badge-blue">مسجلة</span>
              </div>
            </div>

            <div class="courses-container">
              @foreach($courses as $studentCourse)
                @php
                  $spc    = $studentCourse->studyPlanCourse;
                  $course = $spc->course ?? null;
                  $code   = $course->code ?? '—';
                  $name   = $course->name_ar ?? $course->name ?? $course->title ?? 'مادة غير معروفة';
                  $hours  = (int) ($spc->effective_credit_hours ?? 0);
                  $type   = ($spc->is_elective ?? false) ? 'اختياري تخصص' : 'إجباري تخصص';
                @endphp

                <div class="course-row" data-code="{{ $code }}" data-name="{{ $name }}" data-hours="{{ $hours }}">
                  <div class="course-info-right">
                    <span class="course-code-badge">{{ $code }}</span>
                    <span class="course-name-text">{{ $name }}</span>
                  </div>
<button type="button" class="btn-complete-course" data-id="{{ $studentCourse->id }}">تم إنجازه ✓</button>                  <div class="course-meta-left">
                    <span class="course-type-tag">{{ $type }}</span>
                    <span class="course-hours-tag">{{ $hours }} س</span>
                    <button type="button" class="btn-remove-course" title="إلغاء تنزيل المادة" data-code="{{ $code }}">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                      </svg>
                    </button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @empty
        @endforelse

        <div class="empty-state-card" id="emptyState" style="{{ $totalCourses > 0 ? 'display:none;' : '' }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <h3 id="emptyTitle">{{ $totalCourses > 0 ? 'لا توجد مواد مطابقة' : 'لم تضف أي مادة بعد' }}</h3>
          <p id="emptyText">{{ $totalCourses > 0 ? 'لم يتم العثور على مواد في هذا الفصل أو حسب معايير البحث.' : 'اذهب إلى الخطة الدراسية وأضف المواد التي تريد دراستها.' }}</p>
          <a href="{{ route('student.study-plan-view') }}" class="btn-compare" style="font-size:13.5px; padding:8px 18px;">الذهاب للخطة الدراسية لإضافة مواد</a>
        </div>

      </div>
    </div>

    <!-- الإحصاءات -->
    <div class="plan-stats">
      <div class="stat-card">
        <div class="stat-value">
          <span id="statCoursesCount">{{ $totalCourses }}</span>
          @if($planTotal)<span class="stat-unit">/ {{ $planTotal }} مادة</span>@else<span class="stat-unit">مادة</span>@endif
        </div>
        <div class="stat-label">المواد المسجلة بالفصول</div>
        @if($percent !== null)
          <div class="stat-progress-bar">
            <div class="stat-progress-fill" id="statProgressBar" style="width: {{ $percent }}%;"></div>
          </div>
        @endif
      </div>

      <div class="stat-card">
        <div class="stat-value">
          <span id="statHoursCount">{{ $totalHours }}</span>
          <span class="stat-unit">ساعة</span>
        </div>
        <div class="stat-label">إجمالي الساعات المنزلة</div>
      </div>

      <button class="btn-download-pdf" id="btnDownloadPdf" type="button">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>
        </svg>
        <span>تحميل الخطة PDF</span>
      </button>
    </div>

  </div>

  <div class="bottom-actions-row">
    <a href="{{ route('student.study-plan-view') }}" class="btn-compare">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
      <span>العودة للخطة الدراسية</span>
    </a>
  </div>

@endsection

@push('modals')
  <!-- الدرج المتنقل (يُملأ من السايدبار الأساسي) -->
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay">
    <div class="mobile-drawer-container">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">القائمة والخدمات</span>
        <button type="button" class="btn-close-drawer" id="btnCloseMobileDrawer" aria-label="إغلاق القائمة">✕</button>
      </div>
      <div class="mobile-drawer-body sidebar" id="mobileDrawerBody"></div>
    </div>
  </div>

<div id="course-toast" class="course-toast"></div>

<style>
.course-toast {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 99999;
    padding: 13px 22px;
    border-radius: 12px;
    background: #16a34a;
    color: #fff;
    font-family: Cairo, sans-serif;
    font-size: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,.15);
    opacity: 0;
    transform: translateX(120%);
    transition: opacity .3s ease, transform .3s ease;
    pointer-events: none;
}

.course-toast.show {
    opacity: 1;
    transform: translateX(0);
}

[dir="rtl"] .course-toast {
    right: auto;
    left: 24px;
    transform: translateX(-120%);
}

[dir="rtl"] .course-toast.show {
    transform: translateX(0);
}
</style>

<script>
function showCourseToast(message, type = 'success') {
    const toast = document.getElementById('course-toast');
    if (!toast) return;

    toast.textContent = message;
    toast.style.background =
        type === 'success' ? '#16a34a' : '#dc2626';

    toast.classList.add('show');

    clearTimeout(window.courseToastTimer);

    window.courseToastTimer = setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}
</script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
  const unenrollUrl = "{{ route('student.courses.unenroll') }}";
  const planTotal = {{ $planTotal ? (int) $planTotal : 'null' }};

  const container = document.getElementById('enrolledContainer');
  const emptyState = document.getElementById('emptyState');
  const emptyTitle = document.getElementById('emptyTitle');
  const emptyText = document.getElementById('emptyText');

  let currentTab = 'all';
  let query = '';

  // ---------- الفلترة والبحث ----------
  function applyFilters() {
    let visibleRows = 0;

    container.querySelectorAll('.semester-block').forEach(block => {
      const matchTab = currentTab === 'all' || block.dataset.year === currentTab;
      let blockVisible = 0;

      block.querySelectorAll('.course-row').forEach(row => {
        const hay = ((row.dataset.name || '') + ' ' + (row.dataset.code || '') + ' ' + block.querySelector('.semester-block-title').textContent).toLowerCase();
        const show = matchTab && (!query || hay.includes(query));
        row.style.display = show ? '' : 'none';
        if (show) blockVisible++;
      });

      block.style.display = blockVisible ? '' : 'none';
      visibleRows += blockVisible;
    });

    const total = container.querySelectorAll('.course-row').length;
    if (emptyState) {
      emptyState.style.display = visibleRows ? 'none' : '';
      if (!visibleRows && total === 0) {
        emptyTitle.textContent = 'لم تضف أي مادة بعد';
        emptyText.textContent = 'اذهب إلى الخطة الدراسية وأضف المواد التي تريد دراستها.';
      } else if (!visibleRows) {
        emptyTitle.textContent = 'لا توجد مواد مطابقة';
        emptyText.textContent = 'لم يتم العثور على مواد في هذا الفصل أو حسب معايير البحث.';
      }
    }
  }

  document.getElementById('courseSearchInput')?.addEventListener('input', e => {
    query = e.target.value.trim().toLowerCase();
    applyFilters();
  });

  const tabBtns = document.querySelectorAll('.plan-tab-btn');
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      tabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentTab = btn.dataset.tab;
      applyFilters();
    });
  });

  // ---------- تحديث الإحصاءات ----------
  function updateStats() {
    const rows = container.querySelectorAll('.course-row');
    let hours = 0;
    rows.forEach(r => hours += parseInt(r.dataset.hours || 0, 10));

    const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
    set('statCoursesCount', rows.length);
    set('statHoursCount', hours);
    set('heroStatCoursesCount', rows.length + ' مادة');

    const bar = document.getElementById('statProgressBar');
    if (bar && planTotal) bar.style.width = Math.min(100, Math.round(rows.length / planTotal * 100)) + '%';

    container.querySelectorAll('.semester-block').forEach(block => {
      let h = 0;
      block.querySelectorAll('.course-row').forEach(r => h += parseInt(r.dataset.hours || 0, 10));
      const el = block.querySelector('.sem-hours');
      if (el) el.textContent = h;
    });
  }

  // ---------- إلغاء تنزيل مادة (متصل بالسيرفر) ----------
  container.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-remove-course');
    if (!btn) return;

    const row = btn.closest('.course-row');
    const code = btn.dataset.code;
    if (!confirm('هل تريد إلغاء تنزيل هذه المادة؟')) return;

    btn.disabled = true;
    try {
      const res = await fetch(unenrollUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ course_code: code })
      });
      const data = await res.json();

      if (data.success) {
        const block = row.closest('.semester-block');
        row.remove();
        if (block && !block.querySelector('.course-row')) block.remove();
        updateStats();
        applyFilters();
      } else {
        alert(data.message || 'تعذر إلغاء تنزيل المادة');
        btn.disabled = false;
      }
    } catch (err) {
      alert('حدث خطأ في الاتصال بالخادم، حاول مرة أخرى.');
      btn.disabled = false;
    }
  });



document.querySelectorAll('.btn-complete-course').forEach(btn => {
  btn.addEventListener('click', async function () {
    if (!confirm('تأكيد إنجاز هذا المساق؟')) return;

    const row = this.closest('.course-row');
    this.disabled = true;

    try {
      const res = await fetch("{{ route('student.courses.complete') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ student_course_id: this.dataset.id })
      });
      const data = await res.json().catch(() => ({}));

      if (res.ok && data.success) {
        const block = row.closest('.semester-block');
        row.remove();
        if (block && !block.querySelector('.course-row')) block.remove();
        updateStats();
        applyFilters();
      } else {
        alert(data.message || 'تعذر الحفظ');
        this.disabled = false;
      }
    } catch (e) {
      alert('حدث خطأ في الاتصال بالخادم');
      this.disabled = false;
    }
  });
});
  // ---------- طباعة ----------
  document.getElementById('btnDownloadPdf')?.addEventListener('click', () => window.print());

  // ---------- الدرج المتنقل ----------
  const overlay = document.getElementById('mobileDrawerOverlay');
  const drawerBody = document.getElementById('mobileDrawerBody');
  const mainSidebar = document.querySelector('.layout > aside.sidebar');
  if (mainSidebar && drawerBody) drawerBody.innerHTML = mainSidebar.innerHTML;

  const openDrawer = () => { overlay?.classList.add('active'); document.body.style.overflow = 'hidden'; };
  const closeDrawer = () => { overlay?.classList.remove('active'); document.body.style.overflow = ''; };

  document.getElementById('btnOpenMobileDrawer')?.addEventListener('click', openDrawer);
  document.getElementById('btnCloseMobileDrawer')?.addEventListener('click', closeDrawer);
  overlay?.addEventListener('click', e => { if (e.target === overlay) closeDrawer(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });

  applyFilters();
});
</script>
@endpush
