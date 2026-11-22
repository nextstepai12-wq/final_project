@extends('layouts.admin')
@section('title', 'إدارة كافة الدورات التدريبية')
@section('active', 'courses')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/admin/admin-dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin-workshops.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin-courses.css') }}">
@endpush

@section('content')
<div class="ws-page">

  {{-- البانر العلوي --}}
  <section class="dash-hero">
    <div class="dash-hero-top">
      <div class="dash-hero-info">
        <div class="dash-badge">
          <span class="dash-badge-dot"></span>
          <span>إدارة المحتوى • الدورات التدريبية</span>
        </div>
        <h1 class="dash-hero-title">إدارة الدورات التدريبية</h1>
        <p class="dash-hero-desc">متابعة كافة الدورات التدريبية لجميع المراكز المعتمدة على المنصة واعتمادها.</p>
      </div>
    </div>
  </section>

  @if(session('status'))
    <div class="ws-alert ws-alert-success" role="status">{{ session('status') }}</div>
  @endif
  @if(session('error'))
    <div class="ws-alert ws-alert-danger" role="alert">{{ session('error') }}</div>
  @endif

  <section class="panel-card table-panel-card">
    <div class="panel-card-head">
      <div class="panel-card-titles">
        <h2 class="panel-main-title">
          <span class="title-bar"></span>
          <span>قائمة الدورات</span>
        </h2>
        <span class="panel-subtitle">تصفية حسب حالة الدورة.</span>
      </div>

      <div class="tab-pills-row ws-filters">
        <a href="{{ route('admin.admin-all-courses', ['status' => 'all']) }}"
           class="tab-pill-btn {{ $status === 'all' ? 'active' : '' }}">الكل ({{ $counts['all'] }})</a>
        <a href="{{ route('admin.admin-all-courses', ['status' => 'published']) }}"
           class="tab-pill-btn {{ $status === 'published' ? 'active' : '' }}">معتمدة ومنشورة ({{ $counts['published'] }})</a>
        <a href="{{ route('admin.admin-all-courses', ['status' => 'pending_review']) }}"
           class="tab-pill-btn {{ $status === 'pending_review' ? 'active' : '' }}">بانتظار الموافقة ({{ $counts['pending'] }})</a>
        <a href="{{ route('admin.admin-all-courses', ['status' => 'draft']) }}"
           class="tab-pill-btn {{ $status === 'draft' ? 'active' : '' }}">مسودات ({{ $counts['draft'] }})</a>
      </div>
    </div>

    <div class="table-responsive-wrapper">
      <table class="recent-students-table workshops-table">
        <thead>
          <tr>
            <th>عنوان الدورة</th>
            <th>المركز التدريبي</th>
            <th>المدة</th>
            <th>الرسوم</th>
            <th>الحالة</th>
            <th class="ws-col-actions">الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse($courses as $c)
            <tr>
              <td><span class="student-name">{{ $c->title }}</span></td>
              <td>{{ $c->center_name }}</td>
              <td class="ws-nowrap">{{ $c->duration }} {{ $c->duration_unit ?: 'ساعة' }}</td>
              <td>
                @if($c->price > 0)
                  <span class="course-price paid">{{ number_format((float) $c->price) }} {{ $c->currency }}</span>
                @else
                  <span class="course-price free">مجانية</span>
                @endif
              </td>
              <td>
                @if($c->status === 'published')
                  <span class="status-badge-live active">معتمدة ومنشورة</span>
                @elseif($c->status === 'pending_review')
                  <span class="status-badge-live pending">بانتظار الموافقة</span>
                @elseif($c->status === 'draft')
                  <span class="status-badge-live cancelled">مسودة</span>
                @else
                  <span class="status-badge-live cancelled">{{ $c->status }}</span>
                @endif
              </td>
              <td>
                <div class="ws-actions">
                  @if($c->status === 'pending_review')
                    <form method="POST" action="{{ route('admin.courses.approve', $c->id) }}">
                      @csrf @method('PATCH')
                      <button type="submit" class="ws-btn ws-btn-success">قبول واعتماد</button>
                    </form>
                    <form method="POST" action="{{ route('admin.courses.reject', $c->id) }}"
                          onsubmit="return confirm('هل أنت متأكد من رفض هذه الدورة؟');">
                      @csrf @method('PATCH')
                      <button type="submit" class="ws-btn ws-btn-danger">رفض</button>
                    </form>
                  @endif
                  <a href="{{ url('/general-centers/' . $c->center_id . '/courses/' . $c->id) }}"
                     target="_blank" rel="noopener" class="ws-btn ws-btn-outline">معاينة</a>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="ws-empty">لا توجد دورات تدريبية مطابقة.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="ws-pagination">{{ $courses->withQueryString()->links() }}</div>
  </section>
</div>
@endsection