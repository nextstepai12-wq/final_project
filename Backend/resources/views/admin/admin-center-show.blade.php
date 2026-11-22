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

    .tabs-bar{display:flex;gap:8px;flex-wrap:wrap;margin:4px 0 16px;padding:6px;background:#fff;border:1px solid #E5E9F2;border-radius:14px}
    .tab-btn{flex:1;min-width:120px;display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 14px;border:none;background:transparent;border-radius:10px;font-family:inherit;font-size:13px;font-weight:700;color:#64748B;cursor:pointer;transition:all .2s}
    .tab-btn:hover{background:#F1F5F9;color:#0F172A}
    .tab-btn.active{background:#2166FF;color:#fff;box-shadow:0 4px 12px rgba(33,102,255,.25)}
    .tab-count{min-width:22px;height:20px;padding:0 6px;border-radius:999px;background:rgba(100,116,139,.15);font-size:11px;display:inline-flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif}
    .tab-btn.active .tab-count{background:rgba(255,255,255,.25)}
    .tab-panel{display:none}
    .tab-panel.active{display:block}
    .soon-box{padding:48px 20px;text-align:center;color:#64748B}
    .soon-box .ico{width:56px;height:56px;border-radius:16px;background:#EEF4FF;color:#2166FF;display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px}
    .soon-box h4{margin:0 0 6px;color:#0F244A;font-size:16px;font-weight:800}
    .soon-tag{display:inline-block;margin-top:10px;padding:4px 12px;border-radius:999px;background:#FFFBEB;color:#B45309;border:1px solid #FDE68A;font-size:11px;font-weight:700}

  .table-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 20px 24px;
  border-bottom: 1px solid #E2E8F0;
}
.table-header-title-box {
  display: flex;
  align-items: center;
  gap: 10px;
}

.ws-table {
  width: 100%;
  border-collapse: collapse;
  text-align: right;
}
.ws-table th {
  padding: 14px 20px;
  font-size: 12.5px;
  font-weight: 800;
  color: #64748B;
  background: #F8FAFC;
  white-space: nowrap;
}
.ws-table td {
  padding: 16px 20px;
  font-size: 13.5px;
  color: #0F172A;
  border-top: 1px solid #F1F5F9;
  vertical-align: middle;
}
.ws-table tbody tr:hover { background: #F8FAFC; }

.ws-table .ws-sub {
  font-size: 12px;
  color: #64748B;
  margin-top: 3px;
  display: flex;
  align-items: center;
  gap: 6px;
}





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
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي الدورات</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            </div>
          </div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $courseStats->total }}</span></div>
          <div class="kpi-footer-note"><span>{{ $courseStats->published }} منشورة • {{ $courseStats->draft }} مسودة</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">بانتظار المراجعة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
          </div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $courseStats->pending }}</span></div>
          <div class="kpi-footer-note"><span>تحتاج موافقتك</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">عدد الطلاب</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
          </div>
          <div class="kpi-value-row"><span class="kpi-number-big">{{ $studentStats->students }}</span></div>
          <div class="kpi-footer-note"><span>طلاب مسجلون بدورات المركز</span></div>
        </div>
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي التسجيلات</span>
            <div class="kpi-icon-box kpi-icon-purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
          </div>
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

      {{-- التبويبات --}}
      <div class="tabs-bar" role="tablist">
        <button type="button" class="tab-btn active" data-tab="courses">الدورات <span class="tab-count">{{ $courseStats->total }}</span></button>
        <button type="button" class="tab-btn" data-tab="students">الطلاب <span class="tab-count">{{ $studentStats->students }}</span></button>
        <button type="button" class="tab-btn" data-tab="workshops">الورشات <span class="tab-count">{{ $workshops->count() }}</span></button>
     <button type="button" class="tab-btn" data-tab="admins">فريق الإدارة <span class="tab-count">{{ $centerAdmins->count() }}</span></button>
    </div>

      @if (session('status'))<div class="flash-ok">{{ session('status') }}</div>@endif
      @error('reason')<div class="flash-err">{{ $message }}</div>@enderror
      @error('member')<div class="flash-err">{{ $message }}</div>@enderror
@if (session('error'))<div class="flash-err">{{ session('error') }}</div>@endif
@error('youtube')<div class="flash-err">{{ $message }}</div>@enderror

      {{-- تبويب الدورات --}}
      <div class="tab-panel active" id="tab-courses">
        <section class="table-card-container">
          <div class="table-card-header">
            <div class="table-header-title-box">
              <h3 class="table-main-title">دورات المركز</h3>
              <span class="table-count-tag">{{ $courseStats->total }} دورة</span>
            </div>
          </div>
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
      </div>

      {{-- تبويب الطلاب --}}
      <div class="tab-panel" id="tab-students">
        <section class="table-card-container">
          <div class="table-card-header">
            <div class="table-header-title-box">
              <h3 class="table-main-title">الطلاب المسجلون</h3>
              <span class="table-count-tag">{{ $studentStats->students }} طالب • {{ $studentStats->enrollments }} تسجيل</span>
            </div>
          </div>
          <div class="table-responsive-wrap">
            <table class="students-data-table admin-data-table">
              <thead>
                <tr>
                  <th>الطالب</th>
                  <th>الدورة</th>
                  <th style="text-align:center;">حالة التسجيل</th>
                  <th style="text-align:center;">تاريخ التسجيل</th>
                  <th style="text-align:center;">التقدم</th>
                  <th style="text-align:center;">الدرجة النهائية</th>
                </tr>
              </thead>
              <tbody>
                @php
                  $enrollMap = [
                    'enrolled'  => ['قيد الدراسة', 'pill-pending'],
                    'completed' => ['أتمّ الدورة', 'pill-published'],
                  ];
                @endphp
                @forelse ($enrolledStudents as $row)
                  @php [$eLabel, $eCls] = $enrollMap[$row->enrollment_status] ?? [$row->enrollment_status ?: 'غير محدد', 'pill-draft']; @endphp
                  <tr>
                    <td>
                      <div style="font-weight:700;color:#0F172A;">{{ $row->student_name }}</div>
                      <div style="font-size:12px;color:#64748B;">{{ $row->student_number ? '#' . $row->student_number . ' • ' : '' }}{{ $row->student_email ?: '—' }}{{ $row->student_phone ? ' • ' . $row->student_phone : '' }}</div>
                    </td>
                    <td><span style="font-weight:600;">{{ $row->course_title }}</span></td>
                    <td style="text-align:center;"><span class="pill {{ $eCls }}">{{ $eLabel }}</span></td>
                    <td style="text-align:center;">{{ $row->enrolled_at ? \Carbon\Carbon::parse($row->enrolled_at)->format('Y-m-d') : '—' }}</td>
                    <td style="text-align:center;font-family:'Poppins',sans-serif;font-weight:700;">{{ $row->progress_percentage !== null ? round($row->progress_percentage) . '%' : '—' }}</td>
                    <td style="text-align:center;">{{ $row->final_grade ?? '—' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="6" style="text-align:center;padding:32px;color:#64748B;">لا يوجد طلاب مسجلون بعد.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
      </div>

      {{-- تبويب الورشات (فرونت فقط) --}}
@php
  $wsStatus = [
    'draft'          => ['مسودة',        '#F1F5F9', '#475569'],
    'pending_review' => ['قيد المراجعة', '#FFFBEB', '#B45309'],
    'published'      => ['منشورة',       '#ECFDF5', '#047857'],
    'cancelled'      => ['ملغاة',        '#FEF2F2', '#B91C1C'],
  ];
  $wsModes = ['onsite' => 'حضوري', 'online' => 'أونلاين', 'hybrid' => 'هجين'];
@endphp

{{-- تبويب الورشات --}}

{{-- تبويب الورشات --}}
<div class="tab-panel" id="tab-workshops">
  <section class="table-card-container">
    <div class="table-card-header">
      <div class="table-header-title-box">
        <h3 class="table-main-title">ورشات المركز</h3>
        <span class="table-count-tag">{{ $workshops->count() }} ورشة</span>
      </div>
    </div>

    @if ($workshops->isEmpty())
      <div class="soon-box">
        <h4>لا توجد ورشات</h4>
        <p style="margin:0;font-size:13px;">لم يقم هذا المركز بإضافة أي ورشة بعد.</p>
      </div>
    @else
      <div style="overflow-x:auto;">
        <table class="ws-table">
          <thead>
            <tr>
              <th>الورشة</th>
              <th>الموعد</th>
              <th>النمط</th>
              <th>المسجلون</th>
              <th>الحالة</th>
              <th>إجراءات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($workshops as $w)
              @php
                [$label, $bg, $fg] = $wsStatus[$w->status] ?? [$w->status, '#F1F5F9', '#475569'];
                $start = $w->starts_at ? \Carbon\Carbon::parse($w->starts_at)->locale('ar') : null;
              @endphp
              <tr>
                <td>
                  <strong>{{ $w->title }}</strong>
                  @if ($w->category)<div class="ws-sub">{{ $w->category }}</div>@endif
                  @if ($w->instructor_name)<div class="ws-sub">👨‍🏫 {{ $w->instructor_name }}</div>@endif
                </td>
                <td>{{ $start ? $start->translatedFormat('j F Y • h:i A') : '—' }}</td>
                <td>{{ $wsModes[$w->delivery_mode] ?? '—' }}</td>
                <td>
                  <bdi dir="ltr" style="font-weight:700;">{{ $w->registered_count }}@if ($w->capacity)<span style="color:#94A3B8;font-weight:500;"> / {{ $w->capacity }}</span>@endif</bdi>
                </td>
                <td>
                  <span class="ws-status-pill" style="background:{{ $bg }};color:{{ $fg }};">{{ $label }}</span>
                </td>
                <td>
@php $phase = \App\Services\WorkshopPhase::of($w); @endphp
<div class="ws-actions">
@switch($w->status)

  @case('pending_review')
    <form method="POST" action="{{ route('admin.workshops.approve', $w->id) }}">
      @csrf @method('PATCH')
      <button type="submit" class="ws-btn primary">قبول ونشر</button>
    </form>
    <button type="button" class="ws-btn"
            onclick="openReason('{{ route('admin.workshops.reject', $w->id) }}','سبب رفض الورشة')">رفض</button>
    <button type="button" class="ws-btn danger"
            onclick="openReason('{{ route('admin.workshops.cancel', $w->id) }}','سبب إلغاء الورشة')">إلغاء</button>
    @break

  @case('published')
    @if ($phase === 'ended')
      <form method="POST" action="{{ route('admin.workshops.recording', $w->id) }}" style="display:flex;gap:6px;">
        @csrf
        <input name="youtube" value="{{ $w->youtube_id ? 'https://youtu.be/'.$w->youtube_id : '' }}"
               placeholder="رابط يوتيوب" dir="ltr" required
               style="border:1px solid #CBD5E1;border-radius:8px;padding:4px 8px;font-size:12px;">
        <button type="submit" class="ws-btn primary">{{ $w->youtube_id ? 'تحديث التسجيل' : 'إضافة التسجيل' }}</button>
      </form>
      @if ($w->youtube_id)
        <form method="POST" action="{{ route('admin.workshops.recording.remove', $w->id) }}" onsubmit="return confirm('حذف رابط التسجيل؟')">
          @csrf @method('DELETE')
          <button type="submit" class="ws-btn danger">حذف التسجيل</button>
        </form>
      @endif
    @else
      <button type="button" class="ws-btn danger"
              onclick="openReason('{{ route('admin.workshops.cancel', $w->id) }}','سبب إلغاء الورشة')">إلغاء الورشة</button>
    @endif
    @break

  @case('cancelled')
    <form method="POST" action="{{ route('workshops.reactivate', $w->id) }}" onsubmit="return confirm('إعادة تفعيلها؟ ترجع للمراجعة.')">
      @csrf
      <button type="submit" class="ws-btn primary">إعادة تفعيل</button>
    </form>
    <div class="ws-sub">ألغاها {{ $w->cancelled_by_type === 'admin' ? 'الأدمن' : 'المركز' }}{{ $w->cancellation_reason ? ': '.$w->cancellation_reason : '' }}</div>
    @break

  @case('draft')
    <span style="color:#94A3B8;font-size:12px;">عند المركز</span>
    @if ($w->rejection_reason)<div class="ws-sub">سبب الرفض: {{ $w->rejection_reason }}</div>@endif
    @break
@endswitch
</div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
</div>

      {{-- تبويب فريق الإدارة --}}
<div class="tab-panel" id="tab-admins">
  <section class="table-card-container">
    <div class="table-card-header">
      <div class="table-header-title-box">
        <h3 class="table-main-title">فريق إدارة المركز</h3>
        <span class="table-count-tag">{{ $centerAdmins->count() }} حساب</span>
      </div>
    </div>
    <div class="table-responsive-wrap">
      <table class="students-data-table admin-data-table">
        <thead>
          <tr>
            <th>الاسم</th>
            <th style="text-align:center;">الدور</th>
            <th style="text-align:center;">حالة العضوية</th>
            <th style="text-align:center;">تاريخ الإنشاء</th>
            <th style="text-align:center;">الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          @php
            $roleMap = [
              'owner' => 'مالك', 'admin' => 'مدير', 'manager' => 'مدير',
              'editor' => 'محرر', 'viewer' => 'مشاهد',
              'center' => 'مالك', 'center_admin' => 'مدير', 'center_manager' => 'مدير', 'center_viewer' => 'مشاهد',
            ];
          @endphp
          @forelse ($centerAdmins as $adm)
            @php $roleKey = $adm->center_role ?: $adm->account_role; @endphp
            <tr>
              <td>
                <div style="font-weight:700;color:#0F172A;">{{ $adm->name }}</div>
                <div style="font-size:12px;color:#64748B;">{{ $adm->email }}</div>
              </td>
              <td style="text-align:center;"><span class="pill pill-draft">{{ $roleMap[$roleKey] ?? $roleKey }}</span></td>
              <td style="text-align:center;">
                @if ($adm->member_status === 'active')
                  <span class="pill pill-published">نشط</span>
                @elseif ($adm->member_status)
                  <span class="pill pill-pending">{{ $adm->member_status }}</span>
                @else
                  <span class="pill pill-draft">حساب أساسي</span>
                @endif
              </td>
              <td style="text-align:center;">{{ \Carbon\Carbon::parse($adm->created_at)->format('Y-m-d') }}</td>


           <td style="text-align:center;">
  @if ($adm->center_role)
    <form class="row-form" method="POST" action="{{ route('admin.admin-centers.members.role', [$center->id, $adm->id]) }}">
      @csrf @method('PATCH')
      <select name="center_role" onchange="this.form.submit()" style="border:1px solid #CBD5E1;border-radius:8px;padding:4px 8px;font-family:inherit;font-size:12px;">
        @foreach (['owner' => 'مالك', 'admin' => 'مدير', 'manager' => 'مدير فرعي', 'editor' => 'محرر', 'viewer' => 'مشاهد'] as $val => $lbl)
          <option value="{{ $val }}" @selected($adm->center_role === $val)>{{ $lbl }}</option>
        @endforeach
      </select>
    </form>
    <form class="row-form" method="POST" action="{{ route('admin.admin-centers.members.toggle', [$center->id, $adm->id]) }}" onsubmit="return confirm('تأكيد تغيير حالة العضو؟')">
      @csrf @method('PATCH')
      <button type="submit" class="{{ $adm->member_status === 'active' ? 'btn-reject' : 'btn-approve' }}">
        {{ $adm->member_status === 'active' ? 'إيقاف' : 'تفعيل' }}
      </button>
    </form>
  @else
    <span style="font-size:11px;color:#94A3B8;">حساب أساسي</span>
  @endif
</td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;padding:32px;color:#64748B;">لا توجد حسابات مرتبطة بهذا المركز.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

    </main>
  </div>

  <div class="reject-box" id="rejectBox">
    <form class="reject-card" id="rejectForm" method="POST">
      @csrf @method('PATCH')
      <h3   id="rejectTitle" style="margin:0;font-weight:800;color:#0F244A;">سبب رفض الدورة</h3>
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

    (function () {
      var buttons = document.querySelectorAll('.tab-btn');
      var panels  = document.querySelectorAll('.tab-panel');
      function showTab(name) {
        buttons.forEach(function (b) { b.classList.toggle('active', b.dataset.tab === name); });
        panels.forEach(function (p) { p.classList.toggle('active', p.id === 'tab-' + name); });
        try { history.replaceState(null, '', '#' + name); } catch (e) {}
      }
      buttons.forEach(function (b) { b.addEventListener('click', function () { showTab(b.dataset.tab); }); });
var initial = (location.hash || '').replace('#','') || sessionStorage.getItem('centerTab') || '';
      if (['courses', 'students', 'workshops', 'admins' ].indexOf(initial) !== -1) showTab(initial);
    })();

function openReason(url, title){
  document.getElementById('rejectForm').action = url;
  document.getElementById('rejectTitle').textContent = title;
  document.getElementById('rejectBox').classList.add('active');
}
function openReject(id){ openReason(base + '/' + id + '/reject', 'سبب رفض الدورة'); }
try { sessionStorage.setItem('centerTab', name); } catch (e) {}
  </script>
  <script src="{{ asset('js/admin-sidebar.js') }}"></script>
</body>
</html>
