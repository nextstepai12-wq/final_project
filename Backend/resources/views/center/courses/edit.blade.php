@extends('layouts.center')

@section('title', 'تعديل الدورة — ' . $course->title)
@section('active', 'courses')

@section('content')
  <div class="flex items-center gap-2 text-xs text-slate-500">
    <a href="{{ route('center.courses') }}" class="hover:text-blue-600">الدورات</a>
    <span>/</span>
    <span class="font-bold text-slate-800">{{ $course->title }}</span>
  </div>

  <div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-lg font-extrabold text-slate-900">تعديل الدورة</h1>
    <a href="{{ route('center.courses.submissions', $course->id) }}"
       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
      <span class="material-symbols-outlined text-[16px]">inbox</span> إجابات الطلاب
    </a>
  </div>

  <form method="POST" action="{{ route('center.courses.update', $course->id) }}" id="courseForm" data-native class="flex flex-col gap-6">
    @csrf
    @method('PATCH')

    @include('center.courses._details-fields', ['course' => $course])
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-wrap justify-end gap-3">
  <a href="{{ route('center.courses') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 border border-slate-200 hover:bg-slate-100">إلغاء</a>

  <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm">
    حفظ التعديلات
  </button>

  @if ($course->status === 'draft')
    @centerCan('courses.update')
    <button type="submit" form="submitReviewForm"
            onclick="return confirm('سيتم إرسال الدورة للإدارة للمراجعة. هل تريد المتابعة؟')"
            class="px-5 py-2.5 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm">
      إرسال للنشر
    </button>
    @endcenterCan
  @elseif ($course->status === 'pending_review')
    <span class="px-5 py-2.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
      بانتظار موافقة الإدارة
    </span>
  @endif
</div>
  </form>

  {{-- فورم التسجيل: بيتحفظ لحاله من المودال (route form.update)، مش مع الفورم الرئيسي --}}
  @include('center.courses._reg-form-card', ['mode' => 'edit', 'form' => $form])
  <p class="text-[11px] text-slate-400 -mt-3">تعديل الفورم بيتحفظ مباشرة من نافذته. احفظ تعديلات الدورة أولاً قبل ما تفتحها.</p>
@endsection

@push('modals')
  @include('center.courses._reg-form-modal', ['mode' => 'edit', 'course' => $course, 'form' => $form])
@endpush
