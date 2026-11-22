@extends('layouts.center')

@section('title', 'ورشات المركز')
@section('active', 'workshops')

@section('content')
  @php
    $statusLabels = ['draft' => 'مسودة', 'pending_review' => 'بانتظار الموافقة', 'published' => 'منشورة', 'cancelled' => 'ملغاة', 'completed' => 'منتهية'];
    $modeLabels   = ['onsite' => 'حضوري', 'online' => 'أونلاين', 'hybrid' => 'هجين'];
  @endphp

  <section class="dash-hero page-title-banner">
    <div class="dash-hero-top">
      <div class="dash-hero-info">
        <h1 class="dash-hero-title">ورشات المركز</h1>
        <p class="dash-hero-desc">أنشئي ورشاتك وأرسليها للإدارة للمراجعة والنشر.</p>
      </div>
      <div class="dash-hero-actions">
        @centerCan('workshops.create')
        <a href="{{ route('center.workshops.create') }}" class="btn-primary-action"><span>إضافة ورشة</span></a>
        @endcenterCan
      </div>
    </div>
  </section>

  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse ($workshops as $w)
      <article class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex flex-col">
        <div class="flex items-center justify-between mb-3">
      @php
$phase = \App\Services\WorkshopPhase::of($w);
  $ended   = $phase === 'ended';
  $canEdit = in_array($w->status, ['draft', 'published'], true) && ! $ended;
  $pill = match (true) {
      $w->status === 'published' && $ended => ['منتهية', 'bg-slate-100 text-slate-600 border-slate-200'],
      $w->status === 'published'           => ['منشورة', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
      $w->status === 'cancelled'           => ['ملغاة',  'bg-red-50 text-red-700 border-red-200'],
      default => [$statusLabels[$w->status] ?? $w->status, 'bg-amber-50 text-amber-700 border-amber-200'],
  };
@endphp
<span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold border {{ $pill[1] }}">{{ $pill[0] }}</span>
          <span class="text-xs text-slate-400 font-poppins">#{{ $w->id }}</span>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">{{ $w->title }}</h3>
        <p class="text-xs text-slate-500 mb-3 line-clamp-2">{{ $w->description ?: 'لا يوجد وصف.' }}</p>
              {{-- شارة ورشة مسجلة (يوتيوب) --}}
        @if(!empty($w->youtube_id))
          <div class="mb-3">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
              🎥 مسجلة (تم إضافة رابط يوتيوب)
            </span>
          </div>
        @endif

        <div class="mt-auto flex flex-wrap gap-2 pt-2">
          @centerCan('workshops.edit')
<a href="{{ route('center.workshops.registrations', $w->id) }}" class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-[11px] font-bold text-blue-700 hover:bg-blue-100">المسجلون</a>
          <a href="{{ route('center.workshops.edit', $w->id) }}" class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-700 hover:bg-slate-50">تعديل</a>
          @endcenterCan
{{-- إعادة كمسودة: فقط لو المركز هو اللي ألغاها --}}
@if ($w->status === 'cancelled' && $w->cancelled_by_type === 'center')
  @centerCan('workshops.edit')
  <form method="POST" action="{{ route('center.workshops.reopen', $w->id) }}">
    @csrf
    <button class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-[11px] font-bold text-blue-700">إعادة كمسودة</button>
  </form>
  @endcenterCan
@endif


          @if ($w->status === 'draft')
            @centerCan('workshops.submit')
            <form method="POST" action="{{ route('center.workshops.submit', $w->id) }}" onsubmit="return confirm('إرسال الورشة للإدارة للمراجعة؟')">
              @csrf @method('PATCH')
              <button class="inline-flex items-center rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11px] font-bold text-emerald-700 hover:bg-emerald-100">إرسال للنشر</button>
            </form>
            @endcenterCan
          @elseif ($w->status === 'pending_review')
            <span class="inline-flex items-center rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] font-bold text-amber-700">بانتظار موافقة الإدارة</span>
          @endif

          @if (! in_array($w->status, ['cancelled', 'completed']))
            @centerCan('workshops.delete')
            <form method="POST" action="{{ route('center.workshops.destroy', $w->id) }}" onsubmit="return confirm('إلغاء هذه الورشة؟')">
              @csrf @method('DELETE')
              <button class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[11px] font-bold text-red-700 hover:bg-red-100">إلغاء</button>
            </form>
            @endcenterCan
          @endif
        </div>
      </article>
    @empty
      <div class="xl:col-span-3 md:col-span-2 p-8 text-center text-slate-500 rounded-2xl border border-dashed border-slate-200 bg-white">لا توجد ورشات بعد.</div>
    @endforelse
  </div>

  <div class="mt-4">{{ $workshops->links() }}</div>
@endsection
