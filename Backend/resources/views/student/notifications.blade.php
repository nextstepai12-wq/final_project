@extends('layouts.student')

@section('title', 'التنبيهات الأكاديمية | NextStep AI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('content')

<section class="notif-hero">
  <div class="notif-hero-content">
    <div class="notif-system-pill">
      <span class="notif-live-dot"></span>
      <span>تحديثات النظام الفورية</span>
    </div>
    <h1 class="notif-hero-title">
      مرحباً {{ auth()->user()->name }}،
      @if($unreadCount > 0)
        لديك <span class="notif-highlight-count" id="heroUnread">{{ $unreadCount }} تنبيهات</span><br>جديدة
      @else
        لا توجد تنبيهات جديدة<br>اليوم
      @endif
    </h1>
    <p class="notif-hero-subtitle">يقوم نظام NextStep AI بتحليل مستجدات القبول وتوافقك الدراسي تلقائياً لمساعدتك على اتخاذ القرار الأفضل</p>
  </div>

  <div class="notif-hero-stats">
    <div class="notif-stat-box">
      <span class="stat-lbl">أعلى توافق</span>
      <span class="stat-val stat-blue">{{ $topMatch ? $topMatch.'%' : '—' }}</span>
    </div>
    <div class="notif-stat-box">
      <span class="stat-lbl">مواعيد حرجة</span>
      <span class="stat-val stat-red">{{ $criticalCount }}</span>
    </div>
  </div>
</section>

<div class="notif-toolbar">
  <div class="notif-tabs" id="notifFilterTabs">
    <button class="notif-tab active" data-category="all" type="button">
      الكل <span class="tab-badge">({{ $items->total() }})</span>
    </button>
    <button class="notif-tab" data-category="ai" type="button">توصيات AI</button>
    <button class="notif-tab" data-category="deadline" type="button">مواعيد القبول</button>
    <button class="notif-tab" data-category="docs" type="button">المستندات</button>
    <button class="notif-tab" data-category="guide" type="button">إرشاد</button>
  </div>

  <button class="notif-mark-read-btn" id="markAllReadBtn" type="button">
    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
    <span>تحديد الكل كمقروء</span>
  </button>
</div>

<div class="notif-list" id="notifList">
  @forelse($items as $n)
@include('partials.notification-card', ['n' => $n])
  @empty
    <div class="notif-card" style="text-align:center;padding:40px;">
      <h3 class="notif-title">لا توجد تنبيهات حالياً</h3>
      <p class="notif-desc">رح تظهر هون التنبيهات الأكاديمية والتوصيات فور توفرها.</p>
    </div>
  @endforelse
</div>

<div style="margin-top:20px;">{{ $items->links() }}</div>

<div class="notif-toast" id="notifToast">
  <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
  <span id="toastMsgText">تمت العملية بنجاح</span>
</div>

@endsection

@push('scripts')
<script>
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const tabs = document.querySelectorAll('.notif-tab');
  const cards = document.querySelectorAll('.notif-card[data-category]');

  tabs.forEach(tab => tab.addEventListener('click', () => {
    tabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    const cat = tab.dataset.category;
    cards.forEach(c => c.style.display = (cat === 'all' || c.dataset.category === cat) ? '' : 'none');
  }));

  let toastTimeout;
  function showToast(msg) {
    const toast = document.getElementById('notifToast');
    document.getElementById('toastMsgText').textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => toast.classList.remove('show'), 3500);
  }

  // تحديد الكل كمقروء
  document.getElementById('markAllReadBtn').addEventListener('click', async () => {
    const res = await fetch("{{ route('notifications.readAll') }}", {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
    });
    if (res.ok) {
      document.querySelectorAll('.notif-card.is-unread').forEach(c => c.classList.remove('is-unread'));
      const hero = document.getElementById('heroUnread');
      if (hero) hero.textContent = '0 تنبيهات';
      showToast('تم تحديد جميع التنبيهات كمقروءة');
    }
  });
</script>
@endpush