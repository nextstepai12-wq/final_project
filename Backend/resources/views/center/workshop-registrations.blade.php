@extends('layouts.center')

@section('title', 'المسجلون في الورشة')
@section('active', 'workshops')

@section('content')
  <div class="text-xs text-slate-500">
    <a href="{{ route('center.workshops') }}" class="hover:text-blue-600">الورشات</a> / <b>{{ $workshop->title }}</b>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-base font-bold text-slate-900">المسجلون ({{ $registrations->count() }}{{ $workshop->capacity ? ' / ' . $workshop->capacity : '' }})</h1>
    </div>
@if ($workshop->status === 'cancelled')
  <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700 font-bold">
    هذه الورشة ملغاة{{ $workshop->cancellation_reason ? ': ' . $workshop->cancellation_reason : '' }}. التسجيلات محفوظة للمرجعية.
  </div>
@endif
    <div class="overflow-x-auto">
      <table class="w-full text-xs text-right">
        <thead>
          <tr class="bg-slate-50 text-slate-700">
            <th class="p-3 font-bold">#</th>
            <th class="p-3 font-bold">الاسم</th>
            <th class="p-3 font-bold">البريد الإلكتروني</th>
            <th class="p-3 font-bold">التخصص</th>
            <th class="p-3 font-bold">تاريخ التسجيل</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($registrations as $i => $r)
            <tr class="border-t border-slate-100">
              <td class="p-3">{{ $i + 1 }}</td>
              <td class="p-3 font-bold text-slate-900">{{ $r->student_name ?: '—' }}</td>
              <td class="p-3" dir="ltr" style="text-align:right">{{ $r->student_email ?: '—' }}</td>
              <td class="p-3">{{ $r->student_major ?: '—' }}</td>
              <td class="p-3">{{ \Carbon\Carbon::parse($r->created_at)->format('Y-m-d H:i') }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="p-8 text-center text-slate-500">لا يوجد مسجلون بعد.</td></tr>
          @endforelse

        </tbody>

      </table>
    </div>
  </div>
@endsection
