@extends('layouts.admin')
@section('title', 'إدارة ورشات العمل بالمنصة')
@section('active', 'workshops')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/admin/admin-dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin-workshops.css') }}">
@endpush

@section('content')
<div class="ws-page">

  {{-- البانر العلوي بنفس هوية لوحة المشرف --}}
  <section class="dash-hero">
    <div class="dash-hero-top">
      <div class="dash-hero-info">
        <div class="dash-badge">
          <span class="dash-badge-dot"></span>
          <span>إدارة المحتوى • ورشات العمل</span>
        </div>
        <h1 class="dash-hero-title">إدارة ورشات العمل</h1>
        <p class="dash-hero-desc">متابعة كافة الورشات، قبولها أو رفضها، وإضافة روابط التسجيل المسجّلة للطلاب.</p>
      </div>
    </div>
  </section>

  {{-- رسائل النجاح والخطأ --}}
  @if(session('status'))
    <div class="ws-alert ws-alert-success" role="status">{{ session('status') }}</div>
  @endif
  @if(session('error'))
    <div class="ws-alert ws-alert-danger" role="alert">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="ws-alert ws-alert-danger" role="alert">{{ $errors->first() }}</div>
  @endif

  <section class="panel-card table-panel-card">
    <div class="panel-card-head">
      <div class="panel-card-titles">
        <h2 class="panel-main-title">
          <span class="title-bar"></span>
          <span>قائمة الورشات</span>
        </h2>
        <span class="panel-subtitle">تصفية حسب حالة الورشة.</span>
      </div>

      {{-- فلاتر الحالات --}}
      <div class="tab-pills-row ws-filters">
        <a href="{{ route('admin.admin-workshops', ['status' => 'all']) }}"
           class="tab-pill-btn {{ $status === 'all' ? 'active' : '' }}">الكل ({{ $counts['all'] }})</a>
        <a href="{{ route('admin.admin-workshops', ['status' => 'published']) }}"
           class="tab-pill-btn {{ $status === 'published' ? 'active' : '' }}">منشورة ({{ $counts['published'] }})</a>
        <a href="{{ route('admin.admin-workshops', ['status' => 'pending_review']) }}"
           class="tab-pill-btn {{ $status === 'pending_review' ? 'active' : '' }}">قيد المراجعة ({{ $counts['pending'] }})</a>
        <a href="{{ route('admin.admin-workshops', ['status' => 'cancelled']) }}"
           class="tab-pill-btn {{ $status === 'cancelled' ? 'active' : '' }}">ملغاة ({{ $counts['cancelled'] }})</a>
      </div>
    </div>

    <div class="table-responsive-wrapper">
      <table class="recent-students-table workshops-table">
        <thead>
          <tr>
            <th>الورشة</th>
            <th>المركز المنظم</th>
            <th>الموعد</th>
            <th>الحالة</th>
            <th>تسجيل الفيديو (يوتيوب)</th>
            <th class="ws-col-actions">الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          @forelse($workshops as $w)
            <tr>
              <td><span class="student-name">{{ $w->title }}</span></td>
              <td>{{ $w->center_name ?: 'منصة NextStep' }}</td>
              <td class="ws-nowrap">
                {{ $w->starts_at ? \Carbon\Carbon::parse($w->starts_at)->format('Y-m-d h:i A') : 'غير محدد' }}
              </td>
              <td>
                @if($w->status === 'published')
                  <span class="status-badge-live active">منشورة</span>
                @elseif($w->status === 'pending_review')
                  <span class="status-badge-live pending">بانتظار الموافقة</span>
                @elseif($w->status === 'cancelled')
                  <span class="status-badge-live cancelled">ملغاة</span>
                @else
                  <span class="status-badge-live cancelled">{{ $w->status }}</span>
                @endif
              </td>
              <td>
                @if(!empty($w->youtube_id))
                  <span class="ws-yt-chip has-video" dir="ltr">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
                    {{ $w->youtube_id }}
                  </span>
                @else
                  <span class="ws-yt-chip">لا يوجد تسجيل</span>
                @endif
              </td>
              <td>
                <div class="ws-actions">
                  @if($w->status === 'pending_review')
                    <form method="POST" action="{{ route('admin.workshops.approve', $w->id) }}">
                      @csrf @method('PATCH')
                      <button type="submit" class="ws-btn ws-btn-success">قبول</button>
                    </form>
                    <form method="POST" action="{{ route('admin.workshops.reject', $w->id) }}">
                      @csrf @method('PATCH')
                      <button type="submit" class="ws-btn ws-btn-danger">رفض</button>
                    </form>
                  @endif

                  {{-- زر إضافة/تعديل رابط يوتيوب (كان مفقوداً في النسخة السابقة) --}}
                  @if($w->status === 'published')
                    <button type="button"
                            class="ws-btn ws-btn-outline js-open-yt"
                            data-id="{{ $w->id }}"
                            data-title="{{ $w->title }}"
                            data-youtube="{{ $w->youtube_id ?? '' }}">
                      {{ !empty($w->youtube_id) ? 'تعديل التسجيل' : 'إضافة تسجيل' }}
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="ws-empty">لا توجد ورشات عمل ضمن هذه الحالة.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="ws-pagination">{{ $workshops->withQueryString()->links() }}</div>
  </section>
</div>

{{-- نافذة إضافة رابط يوتيوب: نافذة واحدة فقط خارج الجدول --}}
<div class="modal-backdrop-wrap" id="ytModal" role="dialog" aria-modal="true" aria-labelledby="ytModalTitle">
  <div class="modal-content-card">
    <div class="modal-card-head">
      <div class="modal-title-with-icon">
        <div class="modal-icon-badge">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
        </div>
        <h3 class="modal-head-title" id="ytModalTitle">إضافة تسجيل يوتيوب للورشة</h3>
      </div>
      <button type="button" class="modal-close-button js-close-yt" aria-label="إغلاق">&times;</button>
    </div>

    <form id="ytForm" method="POST" action="" data-action-template="{{ route('admin.workshops.recording', ':id') }}">
      @csrf
      <div class="modal-card-body">
        <p class="modal-instruction-text" id="ytWorkshopTitle"></p>
        <div class="form-field-group">
          <label class="form-field-label" for="ytInput">رابط فيديو يوتيوب أو المعرّف (ID)</label>
          <input type="text" id="ytInput" name="youtube" dir="ltr" required
                 placeholder="https://www.youtube.com/watch?v=..." class="ws-input">
        </div>
      </div>
      <div class="modal-card-foot">
        <button type="button" class="btn-cancel js-close-yt">إلغاء</button>
        <button type="submit" class="btn-confirm-action"><span>حفظ التسجيل</span></button>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  const modal = document.getElementById('ytModal');
  const form  = document.getElementById('ytForm');
  const input = document.getElementById('ytInput');

  function openYt(btn) {
    document.getElementById('ytWorkshopTitle').textContent = btn.dataset.title;
    form.action = form.dataset.actionTemplate.replace(':id', btn.dataset.id);
    input.value = btn.dataset.youtube ? 'https://www.youtube.com/watch?v=' + btn.dataset.youtube : '';
    modal.classList.add('open');
    input.focus();
  }
  function closeYt() { modal.classList.remove('open'); }

  document.querySelectorAll('.js-open-yt').forEach(b => b.addEventListener('click', () => openYt(b)));
  document.querySelectorAll('.js-close-yt').forEach(b => b.addEventListener('click', closeYt));
  modal.addEventListener('click', e => { if (e.target === modal) closeYt(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeYt(); });
})();
</script>
@endsection