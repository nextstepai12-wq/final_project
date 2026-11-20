<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>مراكز التدريب والشركاء — بوابة الإدارة الذكية | NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/admin-StudentManagement.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">

  <style>
    .partner-brand-logo{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:17px;font-family:'Poppins',sans-serif;flex-shrink:0;background:#EEF4FF;color:#2166FF;border:1px solid #DBEAFE;overflow:hidden}
    .partner-brand-logo img{width:100%;height:100%;object-fit:cover}
    .programs-badge{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:26px;padding:0 8px;border-radius:6px;font-size:12px;font-weight:700;font-family:'Poppins',sans-serif}
    .programs-free{background:#ECFDF5;color:#059669;border:1px solid #D1FAE5}
    .programs-paid{background:#EEF4FF;color:#2166FF;border:1px solid #DBEAFE}
    .programs-total{background:#F1F5F9;color:#0F172A;border:1px solid #E2E8F0}
    .programs-pending{background:#FFFBEB;color:#B45309;border:1px solid #FDE68A}
    .flash-ok{margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#047857;font-size:13px;font-weight:700}
    .row-form{display:inline}
  </style>
</head>
<body data-page="centers">

  <header class="site-header ready" dir="ltr">
    <span class="header-orb orb-one"></span>
    <span class="header-orb orb-two"></span>
    <span class="header-orb orb-three"></span>
    <div class="nav-inner">
      <a href="{{ route('admin.admin-dashboard') }}" class="brand-mark">
        <span class="brand-logo-box"><img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo"></span>
        <div class="brand-text">NextStep<span>AI</span></div>
      </a>

      <div class="nav-actions">
        <button class="icon-btn notif-btn" title="تحديث البيانات" type="button" onclick="location.reload();">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
        </button>

        <div class="account-wrap">
          <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
            <span class="account-meta">
              <span class="name">{{ auth()->user()->name }}</span>
              <span class="role">مدير النظام (Admin)</span>
            </span>
            <span class="user-avatar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span>
          </button>

          <div class="dropdown" id="accountDropdown">
            <div class="dd-head">
              <span class="user-avatar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span>
              <div>
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">مدير النظام (Admin)</div>
              </div>
            </div>
            <div class="dd-list">
              <a href="{{ route('admin.admin-dashboard') }}" class="dd-item"><span>لوحة التحكم الرئيسية</span></a>
              <div class="dd-divider"></div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dd-item logout" style="width:100%;background:none;border:none;cursor:pointer;text-align:inherit"><span>تسجيل الخروج</span></button>
              </form>
            </div>
          </div>
        </div>

        <button class="topbar-hamburger-btn" id="mobileNavToggle" aria-label="فتح القائمة">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>
    </div>
  </header>

  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>

  <div class="layout admin-app-layout" id="mainAdminLayout">
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="centers"></aside>

    <main class="main admin-content-body" id="adminMainContent">

      {{-- البانر --}}
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Partners & Training Centers • إدارة مراكز التدريب</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">مراكز التدريب والشركاء</h1>
              <span class="hero-total-pill">
                <span class="badge-count">{{ $stats->total }} مركز</span>
              </span>
            </div>
            <p class="dash-hero-desc">اعتماد المراكز التدريبية ومراجعة الدورات المرسلة للنشر ومتابعة نشاط الشركاء.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <a href="{{ route('admin.courses.review') }}" class="btn-primary-action">
                <span>مراجعة الدورات ({{ $coursesStats->pending_courses }})</span>
              </a>
            </div>
          </div>
        </div>
      </section>

      {{-- المؤشرات --}}
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">إجمالي المراكز</span><div class="kpi-icon-box kpi-icon-blue"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $stats->total }}</span></div>
          <div class="kpi-footer-note"><span>جميع المراكز المسجلة بالمنصة</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">مراكز نشطة</span><div class="kpi-icon-box kpi-icon-mint"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $stats->active }}</span></div>
          <div class="kpi-footer-note"><span>معتمدة وتقدم دورات حاليًا</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">بانتظار الاعتماد</span><div class="kpi-icon-box kpi-icon-cyan"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $stats->pending }}</span></div>
          <div class="kpi-footer-note"><span>مراكز جديدة تحتاج موافقتك</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">دورات بانتظار المراجعة</span><div class="kpi-icon-box kpi-icon-purple"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $coursesStats->pending_courses }}</span></div>
          <div class="kpi-footer-note"><span>مرسلة من المراكز للنشر</span></div>
        </div>
      </section>

      {{-- البحث والفلترة (server-side عبر GET) --}}
      <form method="GET" action="{{ route('admin.admin-centers') }}" class="filter-search-container">
        <div class="search-input-wrapper">
          <span class="search-icon-inside">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </span>
          <input type="text" name="q" value="{{ request('q') }}" class="main-search-input" placeholder="البحث باسم المركز أو المدينة...">
        </div>

        <div class="filters-dropdown-row">
          <div class="filter-select-group">
            <label class="filter-select-label">حالة الحساب</label>
            <select name="status" class="filter-select-control" onchange="this.form.submit()">
              <option value="all">جميع الحالات</option>
              <option value="active" @selected(request('status') === 'active')>نشط</option>
              <option value="pending" @selected(request('status') === 'pending')>بانتظار الاعتماد</option>
              <option value="suspended" @selected(request('status') === 'suspended')>موقوف</option>
            </select>
          </div>
          <button type="submit" class="btn-primary-action"><span>بحث</span></button>
          <a href="{{ route('admin.admin-centers') }}" class="btn-reset-filters"><span>إعادة ضبط</span></a>
        </div>
      </form>

      {{-- الجدول --}}
      <section class="table-card-container">
        <div class="table-card-header">
          <div class="table-header-title-box">
            <h3 class="table-main-title">قائمة المراكز</h3>
            <span class="table-count-tag">{{ $stats->total }} مركز</span>
          </div>
        </div>

        @if (session('status'))
          <div class="flash-ok">{{ session('status') }}</div>
        @endif

        <div class="table-responsive-wrap">
          <table class="students-data-table admin-data-table">
            <thead>
              <tr>
                <th>المركز</th>
                <th>المدينة</th>
                <th style="text-align:center;">مجانية</th>
                <th style="text-align:center;">مدفوعة</th>
                <th style="text-align:center;">بانتظار المراجعة</th>
                <th style="text-align:center;">الإجمالي</th>
                <th style="text-align:center;">الحالة</th>
                <th style="text-align:center;">الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($centers as $center)
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                      <div class="partner-brand-logo">
                        @if ($center->logo_path)
                          <img src="{{ asset('storage/' . $center->logo_path) }}" alt="">
                        @else
                          {{ mb_substr($center->name_en ?: $center->name, 0, 1) }}
                        @endif
                      </div>
                      <div>
                     <a href="{{ route('admin.admin-centers.show', $center->id) }}" style="font-weight:700;color:#2166FF;font-size:14px;text-decoration:none;">{{ $center->name }}</a>
                        <div style="font-size:12px;color:#64748B;">{{ $center->email ?: '—' }}</div>
                      </div>
                    </div>
                  </td>
                  <td style="font-weight:600;color:#334155;">{{ $center->city ?: '—' }}</td>
                  <td style="text-align:center;"><span class="programs-badge programs-free">{{ $center->free_count }}</span></td>
                  <td style="text-align:center;"><span class="programs-badge programs-paid">{{ $center->paid_count }}</span></td>
                  <td style="text-align:center;"><span class="programs-badge programs-pending">{{ $center->pending_count }}</span></td>
                  <td style="text-align:center;"><span class="programs-badge programs-total">{{ $center->courses_count }}</span></td>
                  <td style="text-align:center;">
                    @if ($center->status === 'active')
                      <span class="status-pill status-active"><span class="status-bullet"></span><span>نشط</span></span>
                    @elseif ($center->status === 'pending')
                      <span class="status-pill status-pending"><span class="status-bullet"></span><span>بانتظار الاعتماد</span></span>
                    @else
                      <span class="status-pill status-inactive"><span class="status-bullet"></span><span>موقوف</span></span>
                    @endif
                  </td>
                  <td style="text-align:center;">
                    <a href="{{ route('admin.admin-centers.show', $center->id) }}" class="action-btn" title="عرض التفاصيل">عرض</a>
                    @if ($center->status === 'pending')
                      <form class="row-form" method="POST" action="{{ route('admin.admin-centers.approve', $center->id) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="action-btn" title="اعتماد المركز">اعتماد</button>
                      </form>
                    @elseif ($center->status === 'active')
                      <form class="row-form" method="POST" action="{{ route('admin.admin-centers.suspend', $center->id) }}" onsubmit="return confirm('إيقاف هذا المركز؟')">
                        @csrf @method('PATCH')
                        <button type="submit" class="action-btn" title="إيقاف">إيقاف</button>
                      </form>
                    @else
                      <form class="row-form" method="POST" action="{{ route('admin.admin-centers.activate', $center->id) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="action-btn" title="تفعيل">تفعيل</button>
                      </form>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="8" style="text-align:center;padding:32px;color:#64748B;">لا توجد مراكز مطابقة.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="table-pagination-footer pagination-container">
          <div class="pagination-entries-info pagination-info">
            <span>عرض {{ $centers->count() }} مركز في هذه الصفحة</span>
          </div>
          <div class="pagination-controls-nav pagination-controls">{{ $centers->links() }}</div>
        </div>
      </section>
    </main>
  </div>

  <script src="{{ asset('js/admin-sidebar.js') }}"></script>
</body>
</html>
