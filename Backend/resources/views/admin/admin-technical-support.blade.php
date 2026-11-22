@extends('layouts.admin')

@section('title', 'مركز الدعم الفني وتذاكر المراكز')
@section('active', 'support')

@push('styles')
<style>
  .kpi-stat-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
  .ticket-row-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px; margin-bottom: 14px; transition: all 0.2s ease; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
  .ticket-row-card:hover { border-color: #CBD5E1; box-shadow: 0 6px 20px rgba(0,0,0,0.04); }
  .badge-open { background: #FEF3C7; color: #92400E; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
  .badge-resolved { background: #DCFCE7; color: #166534; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
  .btn-filter-pill { padding: 8px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; background: #fff; color: #64748B; text-decoration: none; }
  .btn-filter-pill.active { background: #1E293B; color: #fff; border-color: #1E293B; }
</style>
@endpush

@section('content')
<div class="space-y-6">

  <!-- 1. البانر الرئيسي الموحد -->
  <section class="dash-hero page-title-banner" style="background: linear-gradient(135deg, #0F244A 0%, #17376B 100%); color: #fff; padding: 28px; border-radius: 18px; margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
      <div>
        <div style="display: inline-block; background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38BDF8; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 8px;">
          مركز العمليات والدعم الفني المباشر
        </div>
        <h1 style="font-size: 24px; font-weight: 900; margin: 0 0 6px 0;">تذاكر واستفسارات المراكز التدريبية</h1>
        <p style="color: #94A3B8; margin: 0; font-size: 13.5px;">متابعة طلبات المساعدة الفنية والربط وحل مشكلات المراكز والطلاب في الوقت الفعلي.</p>
      </div>
      <div>
        <a href="{{ route('admin.admin-technical-support') }}" class="btn-primary-action" style="background: #2563EB; color: #fff; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 13px;">تحديث التذاكر</a>
      </div>
    </div>
  </section>

  <!-- 2. بطاقات الإحصائيات الحقيقية -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 24px;">
    <div class="kpi-stat-card">
      <div style="font-size: 13px; font-weight: 700; color: #64748B;">إجمالي تذاكر الدعم</div>
      <div style="font-size: 28px; font-weight: 900; color: #0F244A; margin-top: 6px;">{{ number_format($counts['all'] ?? 0) }}</div>
    </div>
    <div class="kpi-stat-card">
      <div style="font-size: 13px; font-weight: 700; color: #D97706;">تذاكر قيد المتابعة (مفتوحة)</div>
      <div style="font-size: 28px; font-weight: 900; color: #D97706; margin-top: 6px;">{{ number_format($counts['open'] ?? 0) }}</div>
    </div>
    <div class="kpi-stat-card">
      <div style="font-size: 13px; font-weight: 700; color: #166534;">تذاكر مكتملة ومحلولة</div>
      <div style="font-size: 28px; font-weight: 900; color: #166534; margin-top: 6px;">{{ number_format($counts['resolved'] ?? 0) }}</div>
    </div>
  </div>

  <!-- 3. فلاتر التصفية -->
  <div style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid #E2E8F0; padding-bottom: 14px;">
    <a href="{{ route('admin.admin-technical-support', ['status' => 'all']) }}" class="btn-filter-pill {{ ($status ?? 'all') === 'all' ? 'active' : '' }}">كافة التذاكر ({{ $counts['all'] ?? 0 }})</a>
    <a href="{{ route('admin.admin-technical-support', ['status' => 'open']) }}" class="btn-filter-pill {{ ($status ?? '') === 'open' ? 'active' : '' }}">المفتوحة ({{ $counts['open'] ?? 0 }})</a>
    <a href="{{ route('admin.admin-technical-support', ['status' => 'resolved']) }}" class="btn-filter-pill {{ ($status ?? '') === 'resolved' ? 'active' : '' }}">المحلولة ({{ $counts['resolved'] ?? 0 }})</a>
  </div>

  <!-- 4. قائمة التذاكر الحقيقية من قاعدة البيانات -->
  <div>
    @forelse($tickets ?? [] as $ticket)
      <div class="ticket-row-card">
        <div style="display: flex; align-items: flex-start; gap: 16px;">
          <div style="width: 44px; height: 44px; border-radius: 12px; background: #EFF6FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; flex-shrink: 0;">
            #{{ $ticket->id }}
          </div>
          <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
              <h3 style="font-size: 15px; font-weight: 800; color: #0F244A; margin: 0;">{{ $ticket->subject ?? 'استفسار دعم فني' }}</h3>
              @if(in_array($ticket->status, ['resolved', 'closed']))
                <span class="badge-resolved">● محلولة</span>
              @else
                <span class="badge-open">● قيد المتابعة</span>
              @endif
              <span style="font-size: 11px; background: #F1F5F9; color: #475569; padding: 2px 8px; border-radius: 6px;">{{ $ticket->category ?? 'عام' }}</span>
            </div>
            <div style="font-size: 12.5px; color: #64748B;">
              المركز: <strong style="color: #1E293B;">{{ $ticket->center_name ?? 'مركز تدريبي معتمد' }}</strong> • 
              تاريخ الإنشاء: {{ \Carbon\Carbon::parse($ticket->created_at)->diffForHumans() }}
            </div>
          </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
          <!-- زر تغيير حالة التذكرة -->
          <form action="{{ route('admin.support.toggle', $ticket->id) }}" method="POST" style="margin: 0;">
            @csrf
            @method('PATCH')
            @if(in_array($ticket->status, ['resolved', 'closed']))
              <button type="submit" style="background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; padding: 6px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                إعادة فتح التذكرة
              </button>
            @else
              <button type="submit" style="background: #10B981; color: #fff; border: none; padding: 6px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                ✓ تأكيد الحل والإغلاق
              </button>
            @endif
          </form>
        </div>
      </div>
    @empty
      <div style="background: #fff; border: 1px dashed #CBD5E1; border-radius: 16px; padding: 40px; text-align: center; color: #94A3B8;">
        لا توجد تذاكر دعم فني في هذا القسم حالياً.
      </div>
    @endforelse

    @if(isset($tickets) && method_exists($tickets, 'links'))
      <div style="margin-top: 20px;">
        {{ $tickets->links() }}
      </div>
    @endif
  </div>

</div>
@endsection