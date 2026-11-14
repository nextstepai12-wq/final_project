{{-- مودال بناء فورم التسجيل (يتحط خارج الفورم الرئيسي)
     المتغيرات: $mode ('create'|'edit'), $course (edit), $form (edit) --}}
@php
    $toList = function ($x) {
        if (is_array($x)) return $x;
        if (is_string($x) && $x !== '') { $d = json_decode($x, true); if (is_array($d)) return $d; }
        return [];
    };
    $mFields = $mode === 'create' ? $toList(old('reg_form_json')) : ($form?->fields ?? []);
    $mTitle  = $mode === 'create' ? old('reg_form_title') : ($form?->title);
    $mIntro  = $mode === 'create' ? old('reg_form_intro') : ($form?->intro);
    $mActive = $mode === 'create' ? true : ($form ? $form->is_active : true);
@endphp

<div class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4" id="regModal">
  <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

    <div class="p-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-blue-600">dynamic_form</span>
        <h3 class="text-base font-bold text-slate-900">فورم تسجيل الدورة</h3>
      </div>
      <button type="button" onclick="toggleRegModal()" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>

    {{-- data-native: عشان center-sidebar.js ما يعترض الإرسال --}}
    <form id="regModalForm" data-native class="flex flex-col min-h-0"
          @if ($mode === 'edit') method="POST" action="{{ route('center.courses.form.update', $course->id) }}" @endif>
      @if ($mode === 'edit') @csrf @method('PUT') <input type="hidden" name="fields_json" id="regFieldsJson"> @endif

      <div class="p-5 overflow-y-auto space-y-4">
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">عنوان الفورم (اختياري)</label>
          <input type="text" name="title" id="regTitleInput" maxlength="150" value="{{ $mTitle }}"
                 class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none">
        </div>
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">رسالة ترحيبية للطالب (اختياري)</label>
          <textarea name="intro" id="regIntroInput" rows="2" maxlength="1000"
                    class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none resize-none">{{ $mIntro }}</textarea>
        </div>

        @if ($mode === 'edit')
          <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" class="rounded" @checked($mActive)>
            <span>تفعيل الفورم (إذا موقوف، الطالب بيتسجل مباشرة بدون فورم)</span>
          </label>
        @endif

        <h4 class="text-sm font-bold text-slate-900 pt-1">حقول الفورم</h4>
        <div id="regFieldsList"></div>

        <button type="button" id="regAddField"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
          <span class="material-symbols-outlined text-[16px]">add</span> إضافة حقل
        </button>
        <p id="regModalError" class="text-xs font-bold text-red-600 hidden"></p>
      </div>

      <div class="p-4 border-t border-slate-200 flex justify-end gap-3 bg-slate-50">
        <button type="button" onclick="toggleRegModal()" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 border border-slate-200 hover:bg-slate-200">إلغاء</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm">
          {{ $mode === 'create' ? 'اعتماد الفورم' : 'حفظ الفورم' }}
        </button>
      </div>
    </form>
  </div>
</div>

@push('styles')
<style>
  .b-input { width: 100%; border: 1.5px solid #E2E8F0; border-radius: 12px; padding: 9px 14px; font-family: inherit; font-size: 13.5px; background: #fff; }
  .b-input:focus { outline: none; border-color: #2F6BFF; box-shadow: 0 0 0 3px rgba(47,107,255,.12); }
  .b-row { background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 14px; margin-bottom: 10px; }
  .b-row-top { display: grid; grid-template-columns: 1fr 190px; gap: 10px; }
  .b-row-bottom { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }
  .b-actions { display: flex; gap: 6px; }
  .b-icon { width: 32px; height: 32px; border-radius: 10px; border: 1.5px solid #E2E8F0; background: #fff; cursor: pointer; font-weight: 800; }
  .b-icon:hover { background: #EEF4FF; border-color: #BFDBFE; }
  .b-icon.danger:hover { background: #FEE2E2; color: #DC2626; border-color: #FECACA; }
  @media (max-width: 600px) { .b-row-top { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
  (function () {
    const MODE  = @json($mode);
    const TYPES = { text: 'نص قصير', textarea: 'نص طويل', email: 'بريد إلكتروني', tel: 'رقم هاتف', number: 'رقم', select: 'قائمة اختيارات' };
    const DEFAULTS = [
      { label: 'الاسم الكامل', type: 'text', required: true, options: [] },
      { label: 'رقم الهاتف / واتساب', type: 'tel', required: true, options: [] },
      { label: 'البريد الإلكتروني', type: 'email', required: true, options: [] },
    ];

    const saved  = @json($mFields);
    let fields   = saved.length ? saved : DEFAULTS.map(f => ({ ...f }));
    const modal  = document.getElementById('regModal');
    const list   = document.getElementById('regFieldsList');
    const form   = document.getElementById('regModalForm');
    const errBox = document.getElementById('regModalError');

    window.toggleRegModal = function () {
      const open = modal.classList.contains('hidden');
      modal.classList.toggle('hidden', !open);
      modal.classList.toggle('flex', open);
      document.body.style.overflow = open ? 'hidden' : '';
      errBox.classList.add('hidden');
    };
    modal.addEventListener('click', e => { if (e.target === modal) window.toggleRegModal(); });

    function el(tag, attrs = {}, children = []) {
      const e = document.createElement(tag);
      Object.entries(attrs).forEach(([k, v]) => { if (k === 'class') e.className = v; else if (k.startsWith('on')) e[k] = v; else e.setAttribute(k, v); });
      [].concat(children).forEach(c => e.append(c));
      return e;
    }

    function render() {
      list.innerHTML = '';
      fields.forEach((f, i) => {
        const label = el('input', { type: 'text', class: 'b-input', placeholder: 'عنوان الحقل (مثال: ما هو مستواك؟)' });
        label.value = f.label || '';
        label.oninput = () => f.label = label.value;

        const type = el('select', { class: 'b-input' }, Object.entries(TYPES).map(([v, t]) => { const o = el('option', { value: v }, t); if (f.type === v) o.selected = true; return o; }));
        const opts = el('input', { type: 'text', class: 'b-input', placeholder: 'الخيارات مفصولة بفاصلة: مبتدئ, متوسط, متقدم' });
        opts.value = (f.options || []).join(', ');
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

    document.getElementById('regAddField').onclick = () => { fields.push({ label: '', type: 'text', required: false, options: [] }); render(); };

    // الحقول الصالحة فقط (عنوان + قائمة لها خيارات)
    const valid = () => fields.filter(f => (f.label || '').trim() && (f.type !== 'select' || (f.options || []).length));

    form.addEventListener('submit', function (e) {
      const ok = valid();
      if (!ok.length) {
        e.preventDefault();
        errBox.textContent = 'أضف حقل واحد على الأقل (وحقل القائمة لازم يكون له خيارات).';
        errBox.classList.remove('hidden');
        return;
      }

      if (MODE === 'edit') {
        // الإرسال الفعلي لـ route form.update
        document.getElementById('regFieldsJson').value = JSON.stringify(ok);
        return;
      }

      // وضع الإضافة: ننقل الحقول للفورم الرئيسي بدون إرسال
      e.preventDefault();
      document.getElementById('regJson').value   = JSON.stringify(ok);
      document.getElementById('regTitle').value  = document.getElementById('regTitleInput').value;
      document.getElementById('regIntro').value  = document.getElementById('regIntroInput').value;
      document.getElementById('regActive').value = '1';

      const s = document.getElementById('regSummary');
      s.textContent = '✓ ' + ok.length + ' حقول جاهزة';
      s.className = 'text-xs font-bold mt-2 text-emerald-700';
      document.getElementById('regBtnLabel').textContent = 'تعديل فورم التسجيل';

      window.dispatchEvent(new CustomEvent('regform:changed', { detail: { count: ok.length } }));
      window.toggleRegModal();
    });

    render();
  })();
</script>
@endpush
