@extends('layouts.center')

@section('title', $workshop ? 'تعديل ورشة' : 'إضافة ورشة')
@section('active', 'workshops')

@section('content')
  @php
    $v  = fn ($k, $d = '') => old($k, $workshop->$k ?? $d);
    $dt = fn ($k) => old($k, isset($workshop->$k) && $workshop->$k ? \Carbon\Carbon::parse($workshop->$k)->format('Y-m-d\TH:i') : '');

    // جديد: المحاور (مخزنة JSON) مع 5 خانات على الأقل
    $topics = old('topics', ($workshop->topics ?? null) ? (json_decode($workshop->topics, true) ?: []) : []);
    $topics = array_pad($topics, max(5, count($topics)), '');
  @endphp

  <div class="text-xs text-slate-500"><a href="{{ route('center.workshops') }}" class="hover:text-blue-600">الورشات</a> / <b>{{ $workshop ? 'تعديل' : 'إضافة' }}</b></div>

  {{-- جديد: عرض أخطاء الـ validation --}}
  @if ($errors->any())
    <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700 font-bold space-y-1">
      @foreach ($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
    </div>
  @endif

  {{-- جديد: سبب رفض الإدارة --}}
  @if ($workshop && $workshop->status === 'draft' && $workshop->rejection_reason)
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800 font-bold">
      سبب رفض الإدارة: {{ $workshop->rejection_reason }}
    </div>
  @endif

  <form method="POST" action="{{ $workshop ? route('center.workshops.update', $workshop->id) : route('center.workshops.store') }}"
        class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4" data-native>
    @csrf
    @if ($workshop) @method('PATCH') @endif

    <div class="md:col-span-2">
      <label class="text-xs font-bold text-slate-700 block mb-1">عنوان الورشة *</label>
      <input name="title" value="{{ $v('title') }}" required class="form-input w-full text-sm">
    </div>
    <div class="md:col-span-2">
      <label class="text-xs font-bold text-slate-700 block mb-1">الوصف</label>
      <textarea name="description" rows="4" class="form-input w-full text-sm">{{ $v('description') }}</textarea>
    </div>
    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">التصنيف</label>
      <input name="category" value="{{ $v('category') }}" class="form-input w-full text-sm">
    </div>

    {{-- جديد: المستوى --}}
    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">المستوى</label>
      <select name="level" class="form-input w-full text-sm">
        <option value="">—</option>
        @foreach (['مبتدئ', 'متوسط', 'متقدم', 'كافة المستويات'] as $l)
          <option value="{{ $l }}" @selected($v('level') === $l)>{{ $l }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">المحاضر</label>
      <input name="instructor_name" value="{{ $v('instructor_name') }}" class="form-input w-full text-sm">
    </div>

    {{-- جديد: صفة المحاضر --}}
    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">صفة المحاضر</label>
      <input name="instructor_role" value="{{ $v('instructor_role') }}" class="form-input w-full text-sm" placeholder="مثال: مهندس برمجيات">
    </div>

    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">نمط الحضور *</label>
      <select name="delivery_mode" class="form-input w-full text-sm">
        @foreach (['onsite' => 'حضوري', 'online' => 'أونلاين', 'hybrid' => 'هجين'] as $k => $l)
          <option value="{{ $k }}" @selected($v('delivery_mode', 'onsite') === $k)>{{ $l }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">السعة (عدد المقاعد)</label>
      <input type="number" name="capacity" min="1" value="{{ $v('capacity') }}" class="form-input w-full text-sm">
    </div>
    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">الموقع (للحضوري/الهجين)</label>
      <input name="location" value="{{ $v('location') }}" class="form-input w-full text-sm">
    </div>

    {{-- معدّل: تغيير التسمية --}}
    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">رابط البث (إجباري للأونلاين والهجين)</label>
      <input type="url" name="meeting_url" value="{{ $v('meeting_url') }}" class="form-input w-full text-sm" dir="ltr">
    </div>

    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">بداية الورشة *</label>
      <input type="datetime-local" name="starts_at" value="{{ $dt('starts_at') }}" required class="form-input w-full text-sm">
    </div>
    <div>
      <label class="text-xs font-bold text-slate-700 block mb-1">نهاية الورشة</label>
      <input type="datetime-local" name="ends_at" value="{{ $dt('ends_at') }}" class="form-input w-full text-sm">
    </div>

    {{-- جديد: رابط الصورة --}}
    <div class="md:col-span-2">
      <label class="text-xs font-bold text-slate-700 block mb-1">رابط صورة الورشة (اختياري)</label>
      <input name="thumbnail" value="{{ $v('thumbnail') }}" class="form-input w-full text-sm" dir="ltr" placeholder="https://...">
    </div>

    {{-- جديد: المحاور --}}
    <div class="md:col-span-2">
      <label class="text-xs font-bold text-slate-700 block mb-1">محاور الورشة (محور بكل خانة)</label>
      <div class="space-y-2">
        @foreach ($topics as $t)
          <input name="topics[]" value="{{ $t }}" class="form-input w-full text-sm">
        @endforeach
      </div>
    </div>

    <div class="md:col-span-2 flex flex-wrap justify-end gap-3 pt-2">
      <a href="{{ route('center.workshops') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 border border-slate-200 hover:bg-slate-100">إلغاء</a>

      {{-- معدّل: نص الزر حسب الحالة --}}
      <button type="submit" name="submit_action" value="draft"
              class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white">
        {{ $workshop && $workshop->status === 'published' ? 'حفظ التعديلات (ترجع للمراجعة)' : 'حفظ كمسودة' }}
      </button>

      @if (! $workshop || $workshop->status === 'draft')
        @centerCan('workshops.submit')
        <button type="submit" name="submit_action" value="review"
                onclick="return confirm('سيتم إرسال الورشة للإدارة للمراجعة. هل تريد المتابعة؟')"
                class="px-5 py-2.5 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white">
          إرسال للنشر
        </button>
        @endcenterCan
      @elseif ($workshop->status === 'pending_review')
        <span class="px-5 py-2.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">بانتظار موافقة الإدارة</span>
      @endif
    </div>
  </form>
@endsection
