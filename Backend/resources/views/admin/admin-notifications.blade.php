@extends('layouts.admin')

@section('title', 'مركز الإشعارات والتنبيهات الرقابية')
@section('active', 'notifications')

@push('styles')
<style>
  .notif-card-item { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px 22px; margin-bottom: 12px; display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; transition: all 0.2s ease; }
  .notif-card-item.is-unread { background: #F8FAFC; border-right: 4px solid #2563EB; box-shadow: 0 4px 15px rgba(37,99,235,0.05); }
  .notif-dot { width: 8px; height: 8px; border-radius: 50%; background: #2563EB; display: inline-block; }
</style>
@endpush

@section('content')
<div class="space-y-6">

  <!-- 1. البانر الرئيسي الموحد -->
  <section class="dash-hero page-title-banner" style="background: linear-gradient(135deg, #0F244A 0%, #17376B 100%); color: #fff; padding: 28px; border-radius: 18px; margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
      <div>
        <div style="display: inline-block; background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38BDF8; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 8px;">
          مركز التنبيهات والإشعارات الرقابية
        </div>
        <h1 style="font-size: 24px; font-weight: 900; margin: 0 0 6px 0;">إشعارات المنصة والإدارة المركزية</h1>
        <p style="color: #94A3B8; margin: 0; font-size: 13.5px;">تتبع فوري لكافة الأحداث: تسجيل المراكز، طلبات اعتماد الدورات والورشات، والتنبيهات العامة.</p>
      </div>

      <div>
        <form action="{{ route('admin.notifications.read-all') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: #fff; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">
            ✓ تحديد الكل كمقروء
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- 2. كروت المؤشرات -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #fff; border: 1px solid #E2E8F0; padding: 18px; border-radius: 14px;">
      <div style="font-size: 13px; color: #64748B; font-weight: 700;">إجمالي التنبيهات</div>
      <div style="font-size: 26px; font-weight: 900; color: #0F244A; margin-top: 4px;">{{ $notifications->total() ?? 0 }}</div>
    </div>
    <div style="background: #fff; border: 1px solid #E2E8F0; padding: 18px; border-radius: 14px;">
      <div style="font-size: 13px; color: #2563EB; font-weight: 700;">إشعارات غير مقروءة</div>
      <div style="font-size: 26px; font-weight: 900; color: #2563EB; margin-top: 4px;">{{ $unreadCount ?? 0 }}</div>
    </div>
  </div>

  <!-- 3. قائمة الإشعارات الحقيقية من جدول user_notifications -->
  <div>
    @forelse($notifications ?? [] as $notif)
      @php
        $isUnread = is_null($notif->read_at);
        $data = is_array($notif->data) ? $notif->data : (json_decode($notif->data, true) ?? []);
        $title = $data['title'] ?? 'إشعار إداري جديد';
        $message = $data['message'] ?? ($data['body'] ?? 'يوجد تحديث جديد يتطلب المتابعة.');
      @endphp
      <div class="notif-card-item {{ $isUnread ? 'is-unread' : '' }}">
        <div style="display: flex; align-items: flex-start; gap: 14px;">
          <div style="width: 40px; height: 40px; border-radius: 10px; background: {{ $isUnread ? '#EFF6FF' : '#F1F5F9' }}; color: {{ $isUnread ? '#2563EB' : '#64748B' }}; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; flex-shrink: 0;">
            🔔
          </div>
          <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
              @if($isUnread)
                <span class="notif-dot" title="غير مقروء"></span>
              @endif
              <h3 style="font-size: 14.5px; font-weight: 800; color: #0F244A; margin: 0;">{{ $title }}</h3>
              <span style="font-size: 11px; color: #94A3B8;">{{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}</span>
            </div>
            <p style="font-size: 13px; color: #475569; margin: 0; line-height: 1.5;">{{ $message }}</p>
          </div>
        </div>

        @if(!empty($data['link']))
          <div>
            <a href="{{ $data['link'] }}" style="font-size: 12px; color: #2563EB; font-weight: 700; text-decoration: underline;">عرض التفاصيل ↗</a>
          </div>
        @endif
      </div>
    @empty
      <div style="background: #fff; border: 1px dashed #CBD5E1; border-radius: 16px; padding: 40px; text-align: center; color: #94A3B8;">
        لا توجد إشعارات مسجلة في النظام حالياً.
      </div>
    @endforelse

    @if(isset($notifications) && method_exists($notifications, 'links'))
      <div style="margin-top: 20px;">
        {{ $notifications->links() }}
      </div>
    @endif
  </div>

</div>
@endsection