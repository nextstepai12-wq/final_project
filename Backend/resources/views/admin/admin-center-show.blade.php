<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $center->name }} — تفاصيل المركز | NextStep AI</title>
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
    .pill{display:inline-flex;align-items:center;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700}
    .pill-published{background:#ECFDF5;color:#047857;border:1px solid #A7F3D0}
    .pill-pending{background:#FFFBEB;color:#B45309;border:1px solid #FDE68A}
    .pill-draft{background:#F1F5F9;color:#475569;border:1px solid #E2E8F0}
    .pill-archived{background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA}
    .btn-approve{background:#ECFDF5;color:#047857;border:1px solid #A7F3D0;border-radius:8px;padding:6px 12px;font-weight:700;font-size:12px;cursor:pointer;font-family:inherit}
    .btn-reject{background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA;border-radius:8px;padding:6px 12px;font-weight:700;font-size:12px;cursor:pointer;font-family:inherit}
    .info-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;padding:20px}
    .info-item{font-size:13px;color:#334155}
    .info-item b{display:block;font-size:11px;color:#64748B;margin-bottom:2px}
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

      {{-- البانر --}}
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge"><span class="dash-badge-dot"></span><span>تفاصيل المركز</span></div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">{{ $center->name }}</h1>
              @if ($center->status === 'active')
                <span class="pill pill-published">نشط</span>
              @elseif ($center->status === 'pending')
                <span class="pill pill-pending">بانتظار الاعتماد</span>
              @else
                <span class="pill pill-archived">موقوف</span>
              @endif
            </div>
            <p class="dash-hero-desc">{{ $center->description ?: 'لا يوجد وصف للمركز.' }}</p>
          </div>
          <div class="dash-hero-actions">
            <a href="{{ route('admin.admin-centers') }}" class="btn-outline-action"><span>العودة للمراكز</span></a>
            @if ($center->status === 'pending')
              <form method="POST" action="{{ route('admin.admin-centers.approve', $center->id) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn-primary-action"><span>اعتماد المركز</span></button>
              </form>
            @elseif ($center->status === 'active')
              <form method="POST" action="{{ route('admin.admin-centers.suspend', $center->id) }}" onsubmit="return confirm('إيقاف هذا المركز؟')">
                @csrf @method('PATCH')
                <button type="submit" class="btn-outline-action"><span>إيقاف المركز</span></button>
              </form>
            @else
              <form method="POST" action="{{ route('admin.admin-centers.activate', $center->id) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn-primary-action"><span>إعادة التفعيل</span></button>
              </form>
            @endif
          </div>
        </div>
      </section>

      {{-- المؤشرات --}}
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">إجمالي الدورات</span><div class="kpi-icon-box kpi-icon-blue"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $courseStats->total }}</span></div>
          <div class="kpi-footer-note"><span>{{ $courseStats->published }} منشورة • {{ $courseStats->draft }} مسودة</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">بانتظار المراجعة</span><div class="kpi-icon-box kpi-icon-cyan"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $courseStats->pending }}</span></div>
          <div class="kpi-footer-note"><span>تحتاج موافقتك</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">عدد الطلاب</span><div class="kpi-icon-box kpi-icon-mint"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $studentStats->students }}</span></div>
          <div class="kpi-footer-note"><span>طلاب مسجلون بدورات المركز</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head"><span class="kpi-card-label">إجمالي التسجيلات</span><div class="kpi-icon-box kpi-icon-purple"></div></div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $studentStats->enrollments }}</span></div>
          <div class="kpi-footer-note"><span>تسجيلات في كل الدورات</span></div>
        </div>
      </section>

      {{-- بيانات المركز --}}
      <section class="table-card-container">
        <div class="table-card-header"><h3 class="table-main-title">بيانات المركز</h3></div>
        <div class="info-grid">
          <div class="info-item"><b>البريد الإلكتروني</b>{{ $center->email ?: '—' }}</div>
          <div class="info-item"><b>الهاتف</b>{{ $center->phone ?: '—' }}</div>
          <div class="info-item"><b>المدينة</b>{{ $center->city ?: '—' }}{{ $center->country ? ' - ' . $center->country : '' }}</div>
          <div class="info-item"><b>الموقع الإلكتروني</b>{{ $center->website ?: '—' }}</div>
          <div class="info-item"><b>رقم الترخيص</b>{{ $center->license_number ?: ($center->tvtc_license_number ?: '—') }}</div>
          <div class="info-item"><b>السجل التجاري</b>{{ $center->commercial_registration ?: '—' }}</div>
        </div>
      </section>

      {{-- دورات المركز --}}
      <section class="table-card-container">
        <div class="table-card-header">
          <div class="table-header-title-box">
            <h3 class="table-main-title">دورات المركز</h3>
            <span class="table-count-tag">{{ $courseStats->total }} دورة</span>
          </div>
        </div>

        @if (session('status'))<div class="flash-ok">{{ session('status') }}</div>@endif
        @error('reason')<div class="flash-err">{{ $message }}</div>@enderror

        <div class="table-responsive-wrap">
          <table class="students-data-table admin-data-table">
            <thead>
              <tr>
                <th>الدورة</th>
                <th style="text-align:center;">السعر</th>
                <th style="text-align:center;">المسجلون</th>
                <th style="text-align:center;">الحالة</th>
                <th style="text-align:center;">الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              @php
                $statusMap = [
                  'published'      => ['منشورة', 'pill-published'],
                  'pending_review' => ['بانتظار الموافقة', 'pill-pending'],
                  'draft'          => ['مسودة', 'pill-draft'],
                  'archived'       => ['مؤرشفة', 'pill-archived'],
                ];
              @endphp
              @forelse ($courses as $course)
                @php [$label, $cls] = $statusMap[$course->status] ?? [$course->status, 'pill-draft']; @endphp
                <tr>
                  <td>
                    <div style="font-weight:700;color:#0F172A;">{{ $course->title }}</div>
                    <div style="font-size:12px;color:#64748B;">#{{ $course->id }} • {{ $course->category ?: 'غير مصنف' }}</div>
                  </td>
                  <td style="text-align:center;">{{ (float) $course->price > 0 ? number_format((float) $course->price, 2) . ' ' . $course->currency : 'مجانية' }}</td>
                  <td style="text-align:center;font-weight:700;">{{ $course->enrollment_count }}</td>
                  <td style="text-align:center;"><span class="pill {{ $cls }}">{{ $label }}</span></td>
                  <td style="text-align:center;">
                    @if ($course->status === 'pending_review')
                      <form class="row-form" method="POST" action="{{ route('admin.courses.approve', $course->id) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-approve">موافقة</button>
                      </form>
                      <button type="button" class="btn-reject" onclick="openReject({{ $course->id }})">رفض</button>
                    @elseif ($course->status === 'published')
                      <span style="font-size:11px;color:#64748B;">منشورة {{ $course->published_at ? \Carbon\Carbon::parse($course->published_at)->diffForHumans() : '' }}</span>
                    @else
                      <span style="font-size:11px;color:#94A3B8;">—</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" style="text-align:center;padding:32px;color:#64748B;">لا توجد دورات لهذا المركز بعد.</td></tr>
              @endforelse
            </tbody>
          </table>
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
