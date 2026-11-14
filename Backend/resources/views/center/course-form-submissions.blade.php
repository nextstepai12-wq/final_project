@extends('layouts.center')

@section('title', 'طلبات التسجيل — ' . $course->title)
@section('active', 'courses')

@section('content')
  <div class="flex items-center gap-2 text-xs text-slate-500">
    <a href="{{ route('center.courses') }}" class="hover:text-blue-600">الدورات</a>
    <span>/</span>
    <span class="font-bold text-slate-800">{{ $course->title }}</span>
  </div>

  <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6 pb-4 border-b border-slate-100">
      <div>
        <h1 class="text-base font-bold text-slate-900">طلبات التسجيل ({{ $submissions->total() }})</h1>
        <p class="text-xs text-slate-500 mt-0.5">إجابات الطلاب على فورم التسجيل في «{{ $course->title }}».</p>
      </div>
<a href="{{ route('center.courses.form', $course->id) }}" class="btn-ghost text-xs h-9 px-4 border border-slate-200 flex items-center gap-1.5">        <span class="material-symbols-outlined text-[16px]">edit</span>
        تعديل الفورم
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-xs text-right">
        <thead>
          <tr class="bg-slate-50 text-slate-700">
            <th class="p-3 font-bold">#</th>
            <th class="p-3 font-bold">الحساب</th>
            @foreach (($form->fields ?? []) as $f)
              <th class="p-3 font-bold whitespace-nowrap">{{ $f['label'] }}</th>
            @endforeach
            <th class="p-3 font-bold">التاريخ</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($submissions as $s)
            <tr class="border-b border-slate-100 align-top">
              <td class="p-3">{{ $s->id }}</td>
              <td class="p-3">
                <div class="font-bold text-slate-900">{{ $s->user->name ?? '—' }}</div>
                <div class="text-[11px] text-slate-400">{{ $s->user->email ?? '' }}</div>
              </td>
              @foreach (($form->fields ?? []) as $f)
                <td class="p-3">{{ $s->answers[$f['key']]['value'] ?? '—' }}</td>
              @endforeach
              <td class="p-3 whitespace-nowrap">{{ $s->created_at->format('Y-m-d H:i') }}</td>
            </tr>
          @empty
            <tr><td colspan="{{ 3 + count($form->fields ?? []) }}" class="p-8 text-center text-slate-500">ما في طلبات تسجيل بعد.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-5">{{ $submissions->links() }}</div>
  </section>
@endsection
