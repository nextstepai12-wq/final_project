@extends('layouts.center')

@section('title', 'قائمة الدورات التدريبية')
@section('active', 'courses')

@php
    $statusLabels = ['draft' => 'مسودة', 'published' => 'منشورة', 'pending_review' => 'بانتظار النشر', 'archived' => 'مؤرشفة'];
    $levelLabels  = ['beginner' => 'مبتدئ', 'intermediate' => 'متوسط', 'advanced' => 'متقدم', 'all' => 'كافة المستويات'];
    $modeLabels   = ['online' => 'أونلاين', 'onsite' => 'حضوري', 'hybrid' => 'هجين'];
    $unitLabels   = ['hours' => 'ساعة', 'days' => 'يوم', 'weeks' => 'أسبوع', 'months' => 'شهر'];
@endphp

@section('content')

  {{-- 1) البانر --}}
  <section class="dash-hero page-title-banner">
    <div class="dash-hero-top">
      <div class="dash-hero-info">
        <div class="dash-badge">
          <span class="dash-badge-dot"></span>
          <span>Course Portfolio & Programs • إدارة وتطوير البرامج التدريبية</span>
        </div>
        <div class="hero-title-flex">
          <h1 class="dash-hero-title">قائمة الدورات والبرامج الأكاديمية</h1>
          <span class="hero-total-pill">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <span class="badge-count">{{ $courseCount }} برنامج مرتبط بالمركز</span>
          </span>
        </div>
        <p class="dash-hero-desc">إدارة شاملة لكتالوج البرامج التدريبية لمركزك، ومراقبة إقبال المتدربين والتقييمات الأكاديمية.</p>
      </div>

      <div class="dash-hero-actions">
        @centerCan('courses.create')
        <a href="{{ route('center.courses.create') }}" class="btn-primary-action">
          <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
          <span>إضافة دورة جديدة</span>
        </a>
        @endcenterCan
        <button type="button" class="btn-outline-action" onclick="exportCenterData('pdf', 'دليل_البرامج_التدريبية_المعتمدة')">
          <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
          <span>تصدير دليل البرامج PDF</span>
        </button>
      </div>
    </div>
  </section>

  {{-- 2) المؤشرات --}}
  <section class="kpi-stats-grid">
    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">إجمالي البرامج المطروحة</span>
        <div class="kpi-icon-box kpi-icon-blue"><span class="material-symbols-outlined">menu_book</span></div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big">{{ $courseCount }}</span>
        <span class="kpi-trend-badge kpi-trend-blue">من قاعدة البيانات</span>
      </div>
      <div class="kpi-footer-note">الدورات المرتبطة بالمركز</div>
    </div>

    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">دورات منشورة</span>
        <div class="kpi-icon-box kpi-icon-mint"><span class="material-symbols-outlined">verified</span></div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big">{{ $publishedCourseCount }}</span>
        <span class="kpi-trend-badge kpi-trend-mint">منشورة</span>
      </div>
      <div class="kpi-footer-note">ظاهرة للطلاب</div>
    </div>

    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">مسودات</span>
        <div class="kpi-icon-box kpi-icon-amber"><span class="material-symbols-outlined">pending_actions</span></div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big">{{ $draftCourseCount }}</span>
        <span class="kpi-trend-badge kpi-trend-blue">مسودة</span>
      </div>
      <div class="kpi-footer-note">غير ظاهرة للطلاب</div>
    </div>

    <div class="kpi-card-item">
      <div class="kpi-card-head">
        <span class="kpi-card-label">إجمالي المتدربين المسجلين</span>
        <div class="kpi-icon-box kpi-icon-cyan"><span class="material-symbols-outlined">group</span></div>
      </div>
      <div class="kpi-value-row">
        <span class="kpi-number-big font-poppins">{{ $enrollmentCount }}</span>
        <span class="kpi-trend-badge kpi-trend-blue">تسجيل فعلي</span>
      </div>
      <div class="kpi-footer-note">إجمالي التسجيلات في دورات المركز</div>
    </div>
  </section>

  {{-- 3) بحث (فلترة فورية بالمتصفح عبر center-sidebar.js) --}}
  <section class="filter-search-container">
    <div class="filter-search-group">
      <div class="search-input-wrapper">
        <span class="material-symbols-outlined search-icon">search</span>
        <input placeholder="البحث عن اسم الدورة، المدرب، أو المجال..." type="text"/>
      </div>
    </div>
  </section>

  {{-- 4) كروت الدورات --}}
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse ($courses as $course)
      @php $st = data_get($course, 'status'); @endphp
      <article class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-all flex flex-col relative overflow-hidden group">
        <div class="flex justify-between items-start mb-3">
          <div class="flex items-center gap-2 flex-wrap">
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold {{ $st === 'published' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
              <span class="material-symbols-outlined text-[13px]">{{ $st === 'published' ? 'check_circle' : 'pending' }}</span>
              {{ $statusLabels[$st] ?? $st }}
            </span>
            @if (data_get($course, 'level'))
              <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ $levelLabels[$course->level] ?? $course->level }}</span>
            @endif
          </div>
          <span class="text-xs text-slate-400 font-poppins">#{{ $course->id }}</span>
        </div>

        <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 transition-colors mb-1">{{ data_get($course, 'title', 'دورة بدون عنوان') }}</h3>
        <p class="text-xs text-slate-500 mb-3 line-clamp-2">{{ data_get($course, 'description') ?: 'لا يوجد وصف للدورة.' }}</p>

        <div class="flex items-center gap-2 mb-3 pb-3 border-b border-slate-100 text-xs text-slate-600">
          <span class="px-2 py-1 rounded-lg bg-blue-50 text-blue-700">{{ data_get($course, 'category') ?: 'غير مصنف' }}</span>
          <span class="text-slate-300">•</span>
          <span>{{ $modeLabels[data_get($course, 'delivery_mode')] ?? 'غير محدد' }}</span>
        </div>

        <div class="mt-auto flex items-center justify-between pt-2">
          <div class="flex items-center gap-3 text-xs text-slate-500 font-poppins">
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-[16px]">schedule</span>
              {{ data_get($course, 'duration') ?: '—' }} {{ $unitLabels[data_get($course, 'duration_unit')] ?? '' }}
            </span>
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-[16px]">group</span>
              {{ number_format(data_get($course, 'enrollment_count', 0)) }} مسجل
            </span>
          </div>
          <span class="font-bold text-sm text-blue-600 font-poppins">
            {{ (float) data_get($course, 'price', 0) > 0 ? number_format((float) $course->price, 2) . ' ' . data_get($course, 'currency', 'SAR') : 'مجانية' }}
          </span>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
          @centerCan('courses.edit')
          <a href="{{ route('center.courses.edit', $course->id) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-700 hover:bg-slate-50 transition-colors">تعديل</a>
          @endcenterCan

          @centerCan('courses.view')
          <a href="{{ route('center.courses.submissions', $course->id) }}" class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-[11px] font-bold text-blue-700 hover:bg-blue-100 transition-colors">إجابات الطلاب</a>
          @endcenterCan
@if ($st === 'draft')
  @centerCan('courses.edit')
  <form method="POST" action="{{ route('center.courses.submit', $course->id) }}"
        onsubmit="return confirm('سيتم إرسال الدورة للإدارة للمراجعة. هل تريد المتابعة؟')">
    @csrf
    @method('PATCH')
    <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] font-bold text-emerald-700 hover:bg-emerald-100 transition-colors">
      إرسال للنشر
    </button>
  </form>
  @endcenterCan
@elseif ($st === 'pending_review')
  <span class="inline-flex items-center justify-center rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] font-bold text-amber-700">
    بانتظار موافقة الإدارة
  </span>
@endif

          @centerCan('courses.delete')
          <form method="POST" action="{{ route('center.courses.destroy', $course->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذه الدورة؟')">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[11px] font-bold text-red-700 hover:bg-red-100 transition-colors">حذف</button>
          </form>
          @endcenterCan
        </div>
      </article>
    @empty
      <div class="xl:col-span-3 md:col-span-2 p-8 text-center text-slate-500 rounded-2xl border border-dashed border-slate-200 bg-white">
        لا توجد دورات مرتبطة بهذا المركز بعد.
        @centerCan('courses.create')
          <a href="{{ route('center.courses.create') }}" class="block mt-3 text-blue-600 font-bold">+ أضف أول دورة</a>
        @endcenterCan
      </div>
    @endforelse
  </div>

  {{-- 5) الترقيم --}}
  <div class="table-pagination-footer rounded-2xl border border-slate-200 bg-white">
    <span>عرض {{ $courses->firstItem() ?? 0 }} إلى {{ $courses->lastItem() ?? 0 }} من أصل {{ $courseCount }} دورة</span>
    <div class="pagination-btn-group">{{ $courses->links() }}</div>
  </div>
@endsection
