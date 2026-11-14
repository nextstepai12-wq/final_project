{{-- بطاقة فورم التسجيل داخل صفحة الدورة
     المتغيرات: $mode ('create'|'edit'), $form (CenterCourseForm|null) --}}
@php
    $toList = function ($x) {
        if (is_array($x)) return $x;
        if (is_string($x) && $x !== '') { $d = json_decode($x, true); if (is_array($d)) return $d; }
        return [];
    };
    $cardFields = $mode === 'create'
        ? $toList(old('reg_form_json'))
        : ($form?->fields ?? []);
@endphp

<section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h2 class="text-sm font-extrabold text-blue-700">فورم تسجيل الطلاب</h2>
      <p class="text-xs text-slate-500 mt-1">الحقول اللي بتطلب من الطالب يعبّيها لما يضغط "سجّل في الدورة".</p>
      <p id="regSummary" class="text-xs font-bold mt-2 {{ count($cardFields) ? 'text-emerald-700' : 'text-amber-700' }}">
        {{ count($cardFields) ? '✓ ' . count($cardFields) . ' حقول جاهزة' : 'لم يتم إضافة فورم بعد' }}
      </p>
      @error('reg_form_json')<p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <button type="button" onclick="toggleRegModal()"
            class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-xs font-bold text-blue-700 hover:bg-blue-100 transition-colors">
      <span class="material-symbols-outlined text-[18px]">{{ $mode === 'create' ? 'add_circle' : 'edit_note' }}</span>
      <span id="regBtnLabel">{{ count($cardFields) ? 'تعديل فورم التسجيل' : 'إضافة فورم تسجيل' }}</span>
    </button>
  </div>

  @if ($mode === 'create')
    <input type="hidden" name="reg_form_json"   id="regJson"   value="{{ old('reg_form_json') }}">
    <input type="hidden" name="reg_form_title"  id="regTitle"  value="{{ old('reg_form_title') }}">
    <input type="hidden" name="reg_form_intro"  id="regIntro"  value="{{ old('reg_form_intro') }}">
    <input type="hidden" name="reg_form_active" id="regActive" value="{{ old('reg_form_active', count($cardFields) ? 1 : 0) }}">
  @endif
</section>
