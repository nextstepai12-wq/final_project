@extends('layouts.center')

@section('title', 'إضافة دورة جديدة')
@section('active', 'courses')
@section('active', 'course-create')
@section('content')
  <div class="flex items-center gap-2 text-xs text-slate-500">
    <a href="{{ route('center.courses') }}" class="hover:text-blue-600">الدورات</a>
    <span>/</span>
    <span class="font-bold text-slate-800">إضافة دورة جديدة</span>
  </div>

  {{-- data-native: عشان center-sidebar.js ما يمنع الإرسال --}}
  <form method="POST" action="{{ route('center.courses.store') }}" id="courseForm" data-native class="flex flex-col gap-6">
    @csrf

    @include('center.courses._details-fields', ['course' => null])
    @include('center.courses._reg-form-card', ['mode' => 'create', 'form' => null])

    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
      <p id="reviewHint" class="text-xs text-slate-500">لازم تضيف فورم تسجيل قبل "إرسال للنشر".</p>
      <div class="flex gap-3">
        <a href="{{ route('center.courses') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 border border-slate-200 hover:bg-slate-100">إلغاء</a>
        <button type="submit" name="submit_action" value="draft"
                class="px-5 py-2.5 rounded-xl text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200 hover:bg-blue-100">
          حفظ كمسودة
        </button>
        <button type="submit" name="submit_action" value="review" id="btnReview" disabled
                class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
          إرسال للنشر
        </button>
      </div>
    </div>
  </form>
@endsection

@push('modals')
  @include('center.courses._reg-form-modal', ['mode' => 'create', 'course' => null, 'form' => null])
@endpush

@push('scripts')
<script>
  (function () {
    const btn = document.getElementById('btnReview');
    const hint = document.getElementById('reviewHint');
    function sync(count) {
      btn.disabled = !(count > 0);
      hint.classList.toggle('hidden', count > 0);
    }
    // الحالة الأولية (مثلاً بعد خطأ تحقق ورجوع old())
    let initial = 0;
    try { initial = JSON.parse(document.getElementById('regJson').value || '[]').length; } catch (e) {}
    sync(initial);
    window.addEventListener('regform:changed', e => sync(e.detail.count));
  })();
</script>
@endpush
