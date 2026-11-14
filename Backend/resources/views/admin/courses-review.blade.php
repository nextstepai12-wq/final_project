<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>مراجعة الدورات — بوابة الإدارة | NextStep AI</title>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Poppins:wght@500;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin-StudentManagement.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">
  <style>
    .flash-ok{margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#047857;font-size:13px;font-weight:700}
    .flash-err{margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#FEF2F2;border:1px solid #FECACA;color:#B91C1C;font-size:13px;font-weight:700}
    .row-form{display:inline}
    .btn-approve{background:#ECFDF5;color:#047857;border:1px solid #A7F3D0;border-radius:8px;padding:6px 12px;font-weight:700;font-size:12px;cursor:pointer;font-family:inherit}
    .btn-reject{background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA;border-radius:8px;padding:6px 12px;font-weight:700;font-size:12px;cursor:pointer;font-family:inherit}
    .reject-box{position:fixed;inset:0;background:rgba(15,36,74,.5);display:none;align-items:center;justify-content:center;z-index:2000;padding:16px}
    .reject-box.active{display:flex}
    .reject-card{background:#fff;border-radius:16px;padding:24px;width:100%;max-width:460px}
    .reject-card textarea{width:100%;min-height:100px;border:1.5px solid #CBD5E1;border-radius:10px;padding:10px;font-family:inherit;font-size:13px;margin:12px 0}
  </style>
</head>
<body data-page="centers">
  <header class="site-header ready" dir="ltr">
    <div class="nav-inner">
      <a href="{{ route('admin.admin-dashboard') }}" class="brand-mark">
        <span class="brand-logo-box"><img src="{{ asset('assets/logo.png') }}" class="brand-logo" alt=""></span>
        <div class="brand-text">NextStep<span>AI</span></div>
      </a>
      <div class="nav-actions">
        <button class="topbar-hamburger-btn" id="mobileNavToggle" aria-label="القائمة">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>
    </div>
  </header>

  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>
  <div class="layout admin-app-layout">
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="centers"></aside>

    <main class="main admin-content-body">
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <h1 class="dash-hero-title">مراجعة الدورات</h1>
            <p class="dash-hero-desc">الدورات التي أرسلتها المراكز للنشر. الموافقة تجعلها ظاهرة للطلاب.</p>
          </div>
          <div class="dash-hero-actions">
            <a href="{{ route('admin.admin-centers') }}" class="btn-outline-action"><span>العودة للمراكز</span></a>
          </div>
        </div>
      </section>

      <section class="table-card-container">
        @if (session('status'))
          <div class="flash-ok">{{ session('status') }}</div>
        @endif
        @error('reason')
          <div class="flash-err">{{ $message }}</div>
        @enderror

        <div class="table-responsive-wrap">
          <table class="students-data-table admin-data-table">
            <thead>
              <tr>
                <th>الدورة</th>
                <th>المركز</th>
                <th style="text-align:center;">السعر</th>
                <th style="text-align:center;">المستوى</th>
                <th style="text-align:center;">آخر تحديث</th>
                <th style="text-align:center;">الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($courses as $course)
                <tr>
                  <td>
                    <div style="font-weight:700;color:#0F172A;">{{ $course->title }}</div>
                    <div style="font-size:12px;color:#64748B;">#{{ $course->id }} • {{ $course->category ?: 'غير مصنف' }}</div>
                  </td>
                  <td>
                    {{ $course->center_name }}
                    @if ($course->center_status !== 'active')
                      <div style="font-size:11px;color:#B45309;font-weight:700;">المركز غير معتمد</div>
                    @endif
                  </td>
                  <td style="text-align:center;">
                    {{ (float) $course->price > 0 ? number_format((float) $course->price, 2) . ' ' . $course->currency : 'مجانية' }}
                  </td>
                  <td style="text-align:center;">{{ $course->level }}</td>
                  <td style="text-align:center;">{{ \Carbon\Carbon::parse($course->updated_at)->diffForHumans() }}</td>
                  <td style="text-align:center;">
                    <form class="row-form" method="POST" action="{{ route('admin.courses.approve', $course->id) }}">
                      @csrf @method('PATCH')
                      <button type="submit" class="btn-approve">موافقة</button>
                    </form>
                    <button type="button" class="btn-reject" onclick="openReject({{ $course->id }})">رفض</button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" style="text-align:center;padding:32px;color:#64748B;">لا توجد دورات بانتظار المراجعة.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="table-pagination-footer pagination-container">
          <div class="pagination-controls-nav pagination-controls">{{ $courses->links() }}</div>
        </div>
      </section>
    </main>
  </div>

  <div class="reject-box" id="rejectBox">
    <form class="reject-card" id="rejectForm" method="POST">
      @csrf @method('PATCH')
      <h3 style="margin:0;font-weight:800;color:#0F244A;">سبب رفض الدورة</h3>
      <textarea name="reason" required maxlength="500" placeholder="اكتبي سبب الرفض ليظهر للمركز..."></textarea>
      <div style="display:flex;gap:8px;justify-content:flex-end;">
        <button type="button" class="btn-outline-action" onclick="closeReject()">إلغاء</button>
        <button type="submit" class="btn-reject">تأكيد الرفض</button>
      </div>
    </form>
  </div>

  <script>
    var base = @json(url('admin/courses'));
    function openReject(id){
      document.getElementById('rejectForm').action = base + '/' + id + '/reject';
      document.getElementById('rejectBox').classList.add('active');
    }
    function closeReject(){ document.getElementById('rejectBox').classList.remove('active'); }
  </script>
  <script src="{{ asset('js/admin-sidebar.js') }}"></script>
</body>
</html>
