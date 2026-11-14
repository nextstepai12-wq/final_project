{{-- حقول تفاصيل الدورة: بتنستخدم في صفحة الإضافة والتعديل
     المتغير: $course (null عند الإضافة) --}}
@php
    $c   = $course ?? null;
    $v   = fn ($k, $d = null) => old($k, data_get($c, $k, $d));
    $toList = function ($x) {
        if (is_array($x)) return $x;
        if (is_string($x) && $x !== '') { $d = json_decode($x, true); if (is_array($d)) return $d; }
        return [];
    };
    $outcomes = old('learning_outcomes_json') ? $toList(old('learning_outcomes_json')) : $toList(data_get($c, 'learning_outcomes'));
    $prereqs  = old('prerequisites_json')     ? $toList(old('prerequisites_json'))     : $toList(data_get($c, 'prerequisites'));
    $syllabus = old('syllabus_json')          ? $toList(old('syllabus_json'))          : $toList(data_get($c, 'syllabus'));
    $inp = 'w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none bg-white';
    $lbl = 'text-xs font-bold text-slate-700 block mb-1';
@endphp

{{-- 1) المعلومات الأساسية --}}
<section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
  <h2 class="text-sm font-extrabold text-blue-700 border-b border-slate-100 pb-3">المعلومات الأساسية</h2>

  <div>
    <label class="{{ $lbl }}">عنوان الدورة *</label>
    <input name="title" value="{{ $v('title') }}" required type="text" class="{{ $inp }}" placeholder="مثال: هندسة الأوامر وتطبيقات الذكاء الاصطناعي">
  </div>

  <div>
    <label class="{{ $lbl }}">عن الدورة (الوصف)</label>
    <textarea name="description" rows="4" class="{{ $inp }} resize-none" placeholder="اكتب وصفاً موجزاً للدورة وأبرز المهارات المكتسبة...">{{ $v('description') }}</textarea>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
      <label class="{{ $lbl }}">المجال / التصنيف</label>
      <input name="category" value="{{ $v('category') }}" type="text" class="{{ $inp }}" placeholder="الذكاء الاصطناعي">
    </div>
    <div>
      <label class="{{ $lbl }}">اسم المدرب</label>
      <input name="instructor_name" value="{{ $v('instructor_name') }}" type="text" class="{{ $inp }}">
    </div>
    <div>
      <label class="{{ $lbl }}">المستوى</label>
      <select name="level" class="{{ $inp }}">
        <option value="">اختر المستوى</option>
        @foreach (['beginner' => 'مبتدئ', 'intermediate' => 'متوسط', 'advanced' => 'متقدم', 'all' => 'كافة المستويات'] as $k => $t)
          <option value="{{ $k }}" @selected($v('level') === $k)>{{ $t }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="{{ $lbl }}">نمط الحضور</label>
      <select name="delivery_mode" class="{{ $inp }}">
        <option value="">اختر النمط</option>
        @foreach (['online' => 'أونلاين', 'onsite' => 'حضوري', 'hybrid' => 'هجين'] as $k => $t)
          <option value="{{ $k }}" @selected($v('delivery_mode') === $k)>{{ $t }}</option>
        @endforeach
      </select>
    </div>
  </div>
</section>

{{-- 2) المدة والسعر والمواعيد --}}
<section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
  <h2 class="text-sm font-extrabold text-blue-700 border-b border-slate-100 pb-3">المدة والسعر والمواعيد</h2>

  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div>
      <label class="{{ $lbl }}">المدة</label>
      <input name="duration" value="{{ $v('duration') }}" type="number" min="1" placeholder="36" class="{{ $inp }} font-poppins">
    </div>
    <div>
      <label class="{{ $lbl }}">وحدة المدة</label>
      <select name="duration_unit" class="{{ $inp }}">
        @foreach (['hours' => 'ساعة', 'days' => 'يوم', 'weeks' => 'أسبوع', 'months' => 'شهر'] as $k => $t)
          <option value="{{ $k }}" @selected($v('duration_unit', 'hours') === $k)>{{ $t }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="{{ $lbl }}">الرسوم (0 = مجانية)</label>
      <input name="price" value="{{ $v('price') }}" type="number" min="0" step="0.01" placeholder="0" class="{{ $inp }} font-poppins">
    </div>
    <div>
      <label class="{{ $lbl }}">العملة</label>
      <select name="currency" class="{{ $inp }}">
        @foreach (['SAR', 'USD', 'EUR', 'ILS', 'JOD'] as $cur)
          <option value="{{ $cur }}" @selected($v('currency', 'SAR') === $cur)>{{ $cur }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
      <label class="{{ $lbl }}">تاريخ البداية</label>
      <input name="starts_at" value="{{ substr((string) $v('starts_at'), 0, 10) }}" type="date" class="{{ $inp }} font-poppins">
    </div>
    <div>
      <label class="{{ $lbl }}">تاريخ النهاية</label>
      <input name="ends_at" value="{{ substr((string) $v('ends_at'), 0, 10) }}" type="date" class="{{ $inp }} font-poppins">
    </div>
    <div>
      <label class="{{ $lbl }}">عدد المقاعد</label>
      <input name="capacity" value="{{ $v('capacity') }}" type="number" min="1" placeholder="30" class="{{ $inp }} font-poppins">
    </div>
  </div>
</section>

{{-- 3) المخرجات والمتطلبات --}}
<section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-4">
  <h2 class="text-sm font-extrabold text-blue-700 border-b border-slate-100 pb-3">مخرجات التعلم والمتطلبات</h2>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="{{ $lbl }}">ماذا سيتعلم الطالب؟ <span class="text-slate-400 font-normal">(كل نقطة بسطر، حد أقصى 20)</span></label>
      <textarea id="outcomesText" rows="6" class="{{ $inp }} resize-none"
        placeholder="كتابة أوامر فعّالة للنماذج اللغوية&#10;بناء تطبيق ذكاء اصطناعي كامل">{{ implode("\n", $outcomes) }}</textarea>
    </div>
    <div>
      <label class="{{ $lbl }}">المتطلبات المسبقة <span class="text-slate-400 font-normal">(كل نقطة بسطر)</span></label>
      <textarea id="prereqsText" rows="6" class="{{ $inp }} resize-none"
        placeholder="معرفة أساسية بالحاسوب&#10;جهاز لابتوب">{{ implode("\n", $prereqs) }}</textarea>
    </div>
  </div>
</section>

{{-- 4) المنهج (وحدات بدون فيديوهات) --}}
<section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-3">
  <div class="flex items-center justify-between border-b border-slate-100 pb-3">
    <h2 class="text-sm font-extrabold text-blue-700">محتوى ومنهج الدورة</h2>
    <button type="button" onclick="addSyllabusModule()"
            class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-[11px] font-bold text-blue-700 hover:bg-blue-100 transition-colors">
      <span class="material-symbols-outlined text-[16px]">add</span> إضافة وحدة
    </button>
  </div>
  <div id="syllabusList" class="space-y-3"></div>
</section>

<input type="hidden" name="learning_outcomes_json" id="outcomesJson">
<input type="hidden" name="prerequisites_json" id="prereqsJson">
<input type="hidden" name="syllabus_json" id="syllabusJson">

@push('scripts')
<script>
  (function () {
    const initialSyllabus = @json($syllabus);
    const list = document.getElementById('syllabusList');
    const toLines = v => v.split(/\r?\n/).map(s => s.trim()).filter(Boolean);

    window.renumberModules = function () {
      list.querySelectorAll('.module-label').forEach((el, n) => { el.textContent = 'الوحدة ' + (n + 1); });
    };

    window.addSyllabusModule = function (data) {
      data = data || {};
      const wrap = document.createElement('div');
      wrap.className = 'syllabus-module rounded-xl border border-slate-200 p-4 bg-slate-50/60 space-y-3';
      wrap.innerHTML =
        '<div class="flex items-center justify-between">' +
          '<span class="text-xs font-extrabold text-slate-700 module-label"></span>' +
          '<button type="button" class="text-red-500 text-[11px] font-bold hover:underline" data-remove>حذف الوحدة</button>' +
        '</div>' +
        '<div class="grid grid-cols-1 sm:grid-cols-4 gap-3">' +
          '<input data-f="title" placeholder="عنوان الوحدة" class="sm:col-span-3 w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white focus:ring-2 focus:ring-blue-600 outline-none">' +
          '<input data-f="hours" type="number" min="0" placeholder="الساعات" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white focus:ring-2 focus:ring-blue-600 outline-none font-poppins">' +
        '</div>' +
        '<textarea data-f="lessons" rows="3" placeholder="الدروس (كل درس بسطر)" class="w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white focus:ring-2 focus:ring-blue-600 outline-none resize-none"></textarea>';

      // القيم بتنحط عبر الـ DOM (مش innerHTML) عشان ما يصير حقن HTML
      wrap.querySelector('[data-f="title"]').value   = data.title || '';
      wrap.querySelector('[data-f="hours"]').value   = data.hours ?? '';
      wrap.querySelector('[data-f="lessons"]').value = (data.lessons || []).join('\n');
      wrap.querySelector('[data-remove]').onclick = () => { wrap.remove(); window.renumberModules(); };

      list.appendChild(wrap);
      window.renumberModules();
    };

    (initialSyllabus.length ? initialSyllabus : [{}]).forEach(m => window.addSyllabusModule(m));

    // قبل الإرسال: نحوّل كل شي لـ JSON بالشكل اللي بيتوقعه CourseExtras
    document.getElementById('syllabusJson').closest('form').addEventListener('submit', () => {
      document.getElementById('outcomesJson').value = JSON.stringify(toLines(document.getElementById('outcomesText').value));
      document.getElementById('prereqsJson').value  = JSON.stringify(toLines(document.getElementById('prereqsText').value));
      document.getElementById('syllabusJson').value = JSON.stringify(
        [...list.querySelectorAll('.syllabus-module')].map(m => ({
          title:   m.querySelector('[data-f="title"]').value.trim(),
          hours:   m.querySelector('[data-f="hours"]').value,
          lessons: toLines(m.querySelector('[data-f="lessons"]').value),
        })).filter(m => m.title)
      );
    });
  })();
</script>
@endpush
