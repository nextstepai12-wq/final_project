@extends('layouts.center')

@section('title', 'فورم التسجيل — ' . $course->title)
@section('active', 'courses')

@push('styles')
<style>
  .b-input { width: 100%; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 9px 14px; font-family: inherit; font-size: 13.5px; background: #fff; }
  .b-input:focus { outline: none; border-color: #2F6BFF; box-shadow: 0 0 0 3px rgba(47,107,255,.12); }
  .b-row { background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 16px; margin-bottom: 12px; }
  .b-row-top { display: grid; grid-template-columns: 1fr 200px; gap: 10px; }
  .b-row-bottom { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; }
  .b-actions { display: flex; gap: 6px; }
  .b-icon { width: 34px; height: 34px; border-radius: 10px; border: 1.5px solid #E2E8F0; background: #fff; cursor: pointer; font-weight: 800; }
  .b-icon:hover { background: #EEF4FF; border-color: #BFDBFE; }
  .b-icon.danger:hover { background: #FEE2E2; color: #DC2626; border-color: #FECACA; }
  @media (max-width: 600px) { .b-row-top { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
  <div class="flex items-center gap-2 text-xs text-slate-500">
    <a href="{{ route('center.courses') }}" class="hover:text-blue-600">الدورات</a>
    <span>/</span>
    <span class="font-bold text-slate-800">{{ $course->title }}</span>
  </div>

  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6 pb-4 border-b border-slate-100">
      <div>
        <h1 class="text-base font-bold text-slate-900">فورم التسجيل: {{ $course->title }}</h1>
        <p class="text-xs text-slate-500 mt-0.5">الطالب بيعبّي هاد الفورم لما يضغط "سجّل في الدورة".</p>
      </div>
      <a href="{{ route('center.courses.submissions', $course->id) }}" class="btn-ghost text-xs h-9 px-4 border border-slate-200 flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[16px]">inbox</span>
        عرض الإجابات
      </a>
    </div>

    {{-- data-native: عشان center-sidebar.js ما يمنع الإرسال الفعلي --}}
    <form method="POST" action="{{ route('center.courses.form.update', $course->id) }}" id="builderForm" data-native>
      @csrf @method('PUT')
      <input type="hidden" name="fields_json" id="fieldsJson">

      <div class="grid gap-4 mb-5">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">عنوان الفورم (اختياري)</label>
          <input type="text" name="title" class="b-input" maxlength="150" value="{{ old('title', $form->title) }}">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">رسالة ترحيبية للطالب (اختياري)</label>
          <textarea name="intro" rows="2" class="b-input" maxlength="1000">{{ old('intro', $form->intro) }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
          <input type="checkbox" name="is_active" value="1" class="rounded" @checked(old('is_active', $form->exists ? $form->is_active : true))>
          <span>تفعيل الفورم (إذا موقوف، الطالب بيتسجل مباشرة بدون فورم)</span>
        </label>
      </div>

      <h3 class="text-sm font-bold text-slate-900 mb-3">حقول الفورم</h3>
      <div id="fieldsList"></div>

      <div class="flex flex-wrap items-center gap-3 mt-4">
        <button type="button" id="addField" class="btn-ghost text-xs h-10 px-4 border border-slate-200 flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[16px]">add</span> إضافة حقل
        </button>
        <button type="submit" class="btn-primary text-xs h-10 px-6 flex items-center gap-1.5">
          <span class="material-symbols-outlined text-[16px]">save</span> حفظ الفورم
        </button>
      </div>
    </form>
  </section>
@endsection

@push('scripts')
<script>
  const TYPES = { text: 'نص قصير', textarea: 'نص طويل', email: 'بريد إلكتروني', tel: 'رقم هاتف', number: 'رقم', select: 'قائمة اختيارات' };
  const saved = @json($form->fields ?? []);
  let fields = saved.length ? saved : [
    { label: 'الاسم الكامل', type: 'text', required: true, options: [] },
    { label: 'رقم الهاتف / واتساب', type: 'tel', required: true, options: [] },
    { label: 'البريد الإلكتروني', type: 'email', required: true, options: [] },
  ];

  const list = document.getElementById('fieldsList');

  function el(tag, attrs = {}, children = []) {
    const e = document.createElement(tag);
    Object.entries(attrs).forEach(([k, v]) => { if (k === 'class') e.className = v; else if (k.startsWith('on')) e[k] = v; else e.setAttribute(k, v); });
    [].concat(children).forEach(c => e.append(c));
    return e;
  }

  function render() {
    list.innerHTML = '';
    fields.forEach((f, i) => {
      const label = el('input', { type: 'text', class: 'b-input', placeholder: 'عنوان الحقل (مثال: ما هو مستواك؟)', value: f.label || '' });
      label.oninput = () => f.label = label.value;

      const type = el('select', { class: 'b-input' }, Object.entries(TYPES).map(([v, t]) => { const o = el('option', { value: v }, t); if (f.type === v) o.selected = true; return o; }));
      const opts = el('input', { type: 'text', class: 'b-input', placeholder: 'الخيارات مفصولة بفاصلة: مبتدئ, متوسط, متقدم', value: (f.options || []).join(', ') });
      opts.oninput = () => f.options = opts.value.split(/[,،]/).map(x => x.trim()).filter(Boolean);
      const optsWrap = el('div', { style: 'margin-top:8px;' + (f.type === 'select' ? '' : 'display:none;') }, opts);
      type.onchange = () => { f.type = type.value; optsWrap.style.display = f.type === 'select' ? '' : 'none'; };

      const req = el('input', { type: 'checkbox', class: 'rounded' }); req.checked = !!f.required; req.onchange = () => f.required = req.checked;

      const up   = el('button', { type: 'button', class: 'b-icon', title: 'أعلى',  onclick: () => { if (i > 0) { [fields[i-1], fields[i]] = [fields[i], fields[i-1]]; render(); } } }, '↑');
      const down = el('button', { type: 'button', class: 'b-icon', title: 'أسفل',  onclick: () => { if (i < fields.length - 1) { [fields[i+1], fields[i]] = [fields[i], fields[i+1]]; render(); } } }, '↓');
      const del  = el('button', { type: 'button', class: 'b-icon danger', title: 'حذف', onclick: () => { fields.splice(i, 1); render(); } }, '✕');

      list.append(el('div', { class: 'b-row' }, [
        el('div', { class: 'b-row-top' }, [label, type]),
        optsWrap,
        el('div', { class: 'b-row-bottom' }, [
          el('label', { class: 'inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer' }, [req, el('span', {}, 'حقل إلزامي')]),
          el('div', { class: 'b-actions' }, [up, down, del]),
        ]),
      ]));
    });
  }

  document.getElementById('addField').onclick = () => { fields.push({ label: '', type: 'text', required: false, options: [] }); render(); };
  document.getElementById('builderForm').addEventListener('submit', () => { document.getElementById('fieldsJson').value = JSON.stringify(fields); });
  render();
</script>
@endpush
