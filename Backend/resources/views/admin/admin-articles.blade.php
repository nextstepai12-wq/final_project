<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>إدارة المقالات والمحتوى — بوابة الإدارة الذكية | NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins (وفق وثيقة الهوية البصرية الرسمية) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">

  <!-- Master External Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/header.css') }}">
  <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">

  <!-- Master Admin Layout & Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/admin/admin-StudentManagement.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}">

<style>
    /* تحسينات بطاقات ونوافذ إدارة المقالات */
    .article-source-tag {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 3px 10px; border-radius: 6px;
      font-size: 11.5px; font-weight: 700;
    }
    .source-platform { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
    .source-student  { background: #FDF4FF; color: #A21CAF; border: 1px solid #F0ABFC; }

    /* Modal Overlay & Card */
    .admin-modal-overlay {
      position: fixed; inset: 0;
      background: rgba(15, 36, 74, 0.55);
      backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);
      z-index: 2200;
      display: flex; align-items: center; justify-content: center;
      padding: 16px;
      opacity: 0; visibility: hidden;
      transition: all 0.25s ease;
    }
    .admin-modal-overlay.active { opacity: 1; visibility: visible; }
    .admin-modal-card {
      background: #FFFFFF; width: 100%; max-width: 680px;
      border-radius: 18px;
      box-shadow: 0 25px 60px rgba(15, 36, 74, 0.25);
      border: 1px solid #E5E9F2;
      overflow: hidden;
      transform: scale(0.95);
      transition: transform 0.25s ease;
    }
    .admin-modal-overlay.active .admin-modal-card { transform: scale(1); }
    .admin-modal-header {
      padding: 18px 24px; background: #FAFCFF;
      border-bottom: 1px solid #E5E9F2;
      display: flex; align-items: center; justify-content: space-between;
    }
    .admin-modal-title { font-size: 16.5px; font-weight: 800; color: #0F244A; margin: 0; }
    .admin-modal-close {
      border: none; background: #F1F5F9;
      width: 32px; height: 32px; border-radius: 8px;
      cursor: pointer; color: #64748B;
      display: flex; align-items: center; justify-content: center;
      font-weight: 800; transition: all 0.2s;
    }
    .admin-modal-close:hover { background: #E2E8F0; color: #0F244A; }
    .admin-modal-body { padding: 24px; max-height: calc(90vh - 140px); overflow-y: auto; }
    .modal-form-control {
      width: 100%; height: 42px; padding: 0 14px;
      border-radius: 10px; border: 1.5px solid #CBD5E1;
      background: #FFFFFF; color: #0F172A;
      font-size: 13.5px; font-family: 'Cairo', sans-serif;
      box-sizing: border-box; transition: all 0.2s ease;
    }
    .modal-form-control:focus {
      outline: none; border-color: #2F68FF;
      box-shadow: 0 0 0 3px rgba(47, 104, 255, 0.12);
    }
    textarea.modal-form-control { height: auto; padding: 12px 14px; resize: vertical; }

    /* Toast Notification */
    .admin-toast {
      position: fixed; bottom: 24px; left: 24px;
      background: #0F244A; color: #FFFFFF;
      padding: 12px 22px; border-radius: 12px;
      font-size: 13.5px; font-weight: 700;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      border-right: 4px solid #10B981;
      z-index: 3000;
      opacity: 0; transform: translateY(20px);
      transition: all 0.25s ease;
      pointer-events: none;
      display: flex; align-items: center; gap: 10px;
    }
    .admin-toast.active { opacity: 1; transform: translateY(0); pointer-events: auto; }
    .admin-toast.error { border-right-color: #EF4444; }

    /* إضافات لازمة للربط بقاعدة البيانات */
    .status-rejected-pill { background: #FEE2E2; color: #B91C1C; }
    .row-actions { display: flex; align-items: center; justify-content: center; gap: 6px; }
    .row-actions form { margin: 0; }
    .tab-pill-btn { text-decoration: none; }

    /* ترقيع: تنسيقات الجدول والأزرار داخل البطاقات البيضاء */
    .table-card-header {
      display: flex; align-items: center; justify-content: space-between;
      gap: 12px; flex-wrap: wrap; padding: 18px 24px;
    }
    .table-header-title-box { display: flex; align-items: center; gap: 10px; }
    .table-main-title { margin: 0; font-size: 16px; font-weight: 800; color: #0F244A; }
    .table-count-tag {
      background: #EEF4FF; color: #2F68FF; padding: 3px 12px;
      border-radius: 999px; font-size: 12px; font-weight: 700;
    }

    .status-pill {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 12px; border-radius: 999px;
      font-size: 12px; font-weight: 700;
    }
    .status-bullet { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .status-active   { background: #DCFCE7; color: #15803D; }
    .status-pending  { background: #FEF3C7; color: #B45309; }

    .table-card-container .btn-outline-action,
    .admin-modal-card .btn-outline-action {
      display: inline-flex; align-items: center; gap: 6px;
      background: #FFFFFF; color: #2F68FF; border: 1.5px solid #CBD5E1;
      padding: 6px 14px; border-radius: 10px;
      font-family: 'Cairo', sans-serif; font-size: 12.5px; font-weight: 700; cursor: pointer;
    }
    .table-card-container .btn-primary-action,
    .admin-modal-card .btn-primary-action {
      display: inline-flex; align-items: center; gap: 6px;
      background: #2F68FF; color: #FFFFFF; border: none;
      padding: 6px 14px; border-radius: 10px;
      font-family: 'Cairo', sans-serif; font-size: 12.5px; font-weight: 700; cursor: pointer;
    }
    .table-card-container .action-btn {
      background: none; border: none; cursor: pointer; padding: 6px; border-radius: 8px;
    }
    .table-card-container .action-btn:hover { background: #FEF2F2; }
</style>
</head>
<body data-page="articles">

  <!-- ======================================================================
       1. الهيدر الموحد (Site Header)
       ====================================================================== -->
  <header class="site-header ready" dir="ltr">
    <span class="header-orb orb-one"></span>
    <span class="header-orb orb-two"></span>
    <span class="header-orb orb-three"></span>

    <div class="nav-inner">
      <a href="{{ route('admin.admin-dashboard') }}" class="brand-mark">
        <span class="brand-logo-box">
          <img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
        </span>
        <span class="brand-text">NextStep<span>AI</span></span>
      </a>

      <div class="nav-actions">
        <button class="icon-btn notif-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="location.reload();">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <a href="{{ route('student.notifications') }}" class="icon-btn notif-btn" id="topbarNotifBtn" title="الإشعارات" aria-label="الإشعارات">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <div class="account-wrap">
          <button type="button" class="account-trigger" id="accountTrigger">
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="m6 9 6 6 6-6"></path>
            </svg>
            <span class="account-meta">
              <span class="name">{{ auth()->user()->name }}</span>
              <span class="role">مدير النظام (Admin)</span>
            </span>
            <span class="user-avatar">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </span>
          </button>
        </div>

        <button class="topbar-hamburger-btn" id="mobileNavToggle" aria-label="فتح القائمة">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <div class="sidebar-overlay-backdrop" id="sidebarOverlay"></div>

  <!-- Layout Container -->
  <div class="layout admin-app-layout" id="mainAdminLayout">
    <aside class="sidebar admin-sidebar dashboard-sidebar-panel" id="adminSidebar" data-active="articles"></aside>

    <main class="main admin-content-body" id="adminMainContent">

      <!-- ======================================================================
           البانر الترحيبي (Royal Navy Hero)
           ====================================================================== -->
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Articles & Knowledge Base Hub • إدارة مقالات المنصة ومشاركات الطلبة</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">إدارة المقالات والمحتوى</h1>
              <span class="hero-academic-year">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>{{ now()->year }}/{{ now()->year + 1 }}</span>
              </span>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count" id="heroTotalBadge">{{ $stats->total }} مقالات مسجلة</span>
              </span>
            </div>
            <p class="dash-hero-desc">مراجعة وتدقيق واعتماد مقالات الطلبة المرسلة للنشر، وإدارة المقالات الرسمية للمنصة لضمان إثراء بنك المعرفة الأكاديمي والمهني.</p>
          </div>

          <div class="dash-hero-actions page-banner-actions-group">
            <div class="page-quick-actions">
              <button type="button" class="btn-primary-action" onclick="openAddArticleModal()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>كتابة مقال رسمي للمنصة</span>
              </button>

              <a href="{{ route('admin.admin-articles.export') }}" class="btn-outline-action" style="text-decoration:none;">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>تصدير البيانات</span>
              </a>
            </div>


          </div>
        </div>
      </section>

      <!-- ========================================================
           2. المؤشرات الإحصائية الأربعة (4 KPI Cards)
           ======================================================== -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي المقالات المتاحة</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiTotalArticles">{{ $stats->total }}</span>
          </div>
          <div class="kpi-footer-note">
            <span>مقالات المنصة + مساهمات الطلبة</span>
          </div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مقالات بانتظار الاعتماد</span>
            <div class="kpi-icon-box kpi-icon-danger">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiPendingArticles" style="color: #D97706;">{{ $stats->pending }}</span>
            <span class="kpi-trend-badge kpi-trend-down" style="background: #FEF3C7; color: #B45309; border-color: #FDE68A;">
              <span>تتطلب مراجعة</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>مقالات كتبها طلاب وتحتاج لموافقة النشر</span>
          </div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مقالات المنصة الرسمية</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiPlatformArticles">{{ $stats->platform }}</span>
            <span class="kpi-trend-badge kpi-trend-cyan">
              <span>إرشاد رسمي</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>محررة بواسطة خبراء NextStep AI</span>
          </div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">مقالات الطلبة المنشورة</span>
            <div class="kpi-icon-box kpi-icon-purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big" id="kpiApprovedStudentArticles">{{ $stats->student_approved }}</span>
            <span class="kpi-trend-badge kpi-trend-purple">
              <span>مساهمات معتمدة</span>
            </span>
          </div>
          <div class="kpi-footer-note">
            <span>تجارب وقصص نجاح حقيقية</span>
          </div>
        </div>
      </section>

      <!-- ========================================================
           3. تبويبات تصفية المقالات (Tab Pills Row)
           ======================================================== -->
      @php
        $tabs = [
          'all'      => ['جميع المقالات', $stats->total],
          'pending'  => ['بانتظار المراجعة', $stats->pending],
          'platform' => ['مقالات المنصة الرسمية', $stats->platform],
          'student'  => ['مقالات الطلبة المنشورة', $stats->student_approved],
        ];
      @endphp
      <div class="tab-pills-row">
        @foreach ($tabs as $key => [$label, $count])
          <a href="{{ route('admin.admin-articles', array_filter([
                'tab'      => $key !== 'all' ? $key : null,
                'category' => $category !== 'all' ? $category : null,
                'source'   => $source !== 'all' ? $source : null,
                'status'   => $status !== 'all' ? $status : null,
                'q'        => $q ?: null,
             ])) }}"
             class="tab-pill-btn {{ $tab === $key ? 'active' : '' }}">
            <span>{{ $label }}</span>
            <span class="tab-pill-badge" @if($key === 'pending' && $count) style="background:#EF4444; color:#fff;" @endif>{{ $count }}</span>
          </a>
        @endforeach
      </div>

      <!-- ========================================================
           4. شريط البحث والفلترة المتقدمة (Filter & Search)
           ======================================================== -->
      <form method="GET" action="{{ route('admin.admin-articles') }}">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <section class="filter-search-container">
          <div class="search-input-wrapper">
            <span class="search-icon-inside">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </span>
            <input type="text" name="q" value="{{ $q }}" class="main-search-input" id="articleSearchInput" placeholder="البحث بعنوان المقال، اسم الكاتب، أو الكلمات المفتاحية...">
          </div>

          <div class="filters-dropdown-row">
            <div class="filter-select-group">
              <label class="filter-select-label">التصنيف الأكاديمي</label>
              <select name="category" class="filter-select-control" id="filterCategory" onchange="this.form.submit()">
                <option value="all">جميع التصنيفات</option>
                @foreach ($categories as $key => $label)
                  <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div class="filter-select-group">
              <label class="filter-select-label">المصدر / الكاتب</label>
              <select name="source" class="filter-select-control" id="filterSource" onchange="this.form.submit()">
                <option value="all">كافة المصادر</option>
                <option value="platform" @selected($source === 'platform')>مقالات المنصة الرسمية</option>
                <option value="student" @selected($source === 'student')>مقالات الطلبة</option>
              </select>
            </div>

            <div class="filter-select-group">
              <label class="filter-select-label">حالة المقال</label>
              <select name="status" class="filter-select-control" id="filterStatus" onchange="this.form.submit()">
                <option value="all">كافة الحالات</option>
                <option value="approved" @selected($status === 'approved')>منشور للعامة</option>
                <option value="pending" @selected($status === 'pending')>معلق بانتظار المراجعة</option>
                <option value="rejected" @selected($status === 'rejected')>مرفوض</option>
              </select>
            </div>

            <button type="submit" class="btn-primary-action"><span>بحث</span></button>

            <a href="{{ route('admin.admin-articles') }}" class="btn-reset-filters" style="text-decoration:none;">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
              <span>إعادة ضبط</span>
            </a>
          </div>
        </section>
      </form>

      <!-- ========================================================
           5. جدول بيانات المقالات (Articles Data Table)
           ======================================================== -->
      <section class="table-card-container">
        <div class="table-card-header">
          <div class="table-header-title-box">
            <h3 class="table-main-title">قائمة المقالات والمحتوى المنشور</h3>
            <span class="table-count-tag" id="tableArticlesCountTag">{{ $articles->total() }} مقال</span>
          </div>

          <div style="font-size: 13px; color: #64748B;">
            تحديث مباشر وتزامن فوري مع واجهة الطالب
          </div>
        </div>

        <div class="table-responsive-wrap">
          <table class="students-data-table admin-data-table" id="articlesTable">
            <thead>
              <tr>
                <th>عنوان المقال</th>
                <th>الكاتب والصفة</th>
                <th>التصنيف</th>
                <th>المصدر</th>
                <th>تاريخ النشر / الإرسال</th>
                <th style="text-align: center;">الحالة</th>
                <th style="text-align: center;">الإجراءات</th>
              </tr>
            </thead>
            <tbody id="articlesTableBody">
              @forelse ($articles as $art)
                @php
                  $isPending  = $art->status === 'pending';
                  $isPlatform = $art->source === 'platform';
                  $authorName = $art->author_name ?: ($art->author?->name ?? 'غير معروف');
                  $authorRole = $art->author_role ?: ($isPlatform ? 'مقال رسمي للمنصة' : ($art->author?->email ?? 'طالب مسجل'));
                @endphp
                <tr style="{{ $isPending ? 'background: #FFFDF5;' : '' }}">
                  <td>
                    <div style="font-weight: 700; color: #0F172A; max-width: 320px; line-height: 1.4;">{{ $art->title }}</div>
                    @if ($art->status === 'rejected' && $art->rejection_reason)
                      <div style="font-size: 11.5px; color: #B91C1C; margin-top: 4px;">سبب الرفض: {{ $art->rejection_reason }}</div>
                    @endif
                  </td>
                  <td>
                    <div style="font-weight: 600; color: #334155;">{{ $authorName }}</div>
                    <div style="font-size: 11.5px; color: #64748B;">{{ $authorRole }}</div>
                  </td>
                  <td>
                    <span class="status-pill" style="background: #EEF4FF; color: #2F68FF; font-size: 11.5px;">{{ $categories[$art->category] ?? 'عام' }}</span>
                  </td>
                  <td>
                    <span class="article-source-tag {{ $isPlatform ? 'source-platform' : 'source-student' }}">
                      {{ $isPlatform ? '🏛️ المنصة' : '🎓 طالب' }}
                    </span>
                  </td>
                  <td style="color: #64748B; font-size: 12px; white-space: nowrap;">
                    {{ $art->created_at?->format('Y-m-d H:i') }}
                  </td>
                  <td style="text-align: center;">
                    @if ($art->status === 'approved')
                      <span class="status-pill status-active"><span class="status-bullet"></span>منشور</span>
                    @elseif ($art->status === 'rejected')
                      <span class="status-pill status-rejected-pill"><span class="status-bullet"></span>مرفوض</span>
                    @else
                      <span class="status-pill status-pending"><span class="status-bullet"></span>معلق</span>
                    @endif
                  </td>
                  <td style="text-align: center;">
                    <div class="row-actions">
                      <button type="button" class="btn-outline-action" title="معاينة كاملة" onclick="previewArticle({{ $art->id }})">معاينة</button>

                      @if ($art->status !== 'approved')
                        <form method="POST" action="{{ route('admin.admin-articles.approve', $art) }}">
                          @csrf
                          <button type="submit" class="btn-primary-action">اعتماد ونشر</button>
                        </form>
                      @endif

                      <form method="POST" action="{{ route('admin.admin-articles.destroy', $art) }}"
                            onsubmit="return confirm('هل تريد بالتأكيد حذف هذا المقال نهائياً؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn" title="حذف المقال" style="color: #DC2626;">
                          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" style="text-align: center; padding: 48px 20px;">
                    <div style="font-size: 32px; margin-bottom: 8px;">📑</div>
                    <h4 style="font-size: 15px; font-weight: 800; color: #0F244A; margin-bottom: 4px;">لا توجد مقالات مطابقة</h4>
                    <p style="font-size: 13px; color: #64748B; margin: 0;">جرب تغيير خيارات الفلترة أو مصطلح البحث.</p>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Table Footer / Pagination -->
        <div class="table-pagination-footer pagination-container">
          <div class="pagination-entries-info pagination-info" id="paginationInfoText">
            عرض {{ $articles->firstItem() ?? 0 }}–{{ $articles->lastItem() ?? 0 }} من أصل {{ $articles->total() }} مقال
          </div>
          <div class="pagination-controls-nav pagination-controls">
            @if ($articles->onFirstPage())
              <button type="button" class="page-nav-btn pagination-btn disabled" disabled>السابق</button>
            @else
              <a href="{{ $articles->previousPageUrl() }}" class="page-nav-btn pagination-btn" style="text-decoration:none;">السابق</a>
            @endif

            <button type="button" class="page-nav-btn pagination-btn active">{{ $articles->currentPage() }}</button>

            @if ($articles->hasMorePages())
              <a href="{{ $articles->nextPageUrl() }}" class="page-nav-btn pagination-btn" style="text-decoration:none;">التالي</a>
            @else
              <button type="button" class="page-nav-btn pagination-btn disabled" disabled>التالي</button>
            @endif
          </div>
        </div>
      </section>

      <!-- ====================================================================
           تذييل صفحات الإدارة القياسي الموحد
           ==================================================================== -->
      <footer class="admin-dashboard-footer" id="adminSiteFooter">
        <div class="admin-footer-inner">
          <div class="admin-footer-brand-side">
            <div class="admin-footer-brand-row">
              <span class="admin-footer-logo-dot"></span>
              <span class="admin-footer-brand-name">NextStep<strong>AI</strong></span>
              <span class="admin-footer-version-tag">v2.4 Enterprise</span>
            </div>
            <p class="admin-footer-copy">
              منظومة التوجيه الأكاديمي والمهني الذكية المدعومة بنماذج الذكاء الاصطناعي — جميع الحقوق محفوظة © {{ now()->year }}
            </p>
          </div>

          <div class="admin-footer-status-pill">
            <span class="admin-footer-pulse-dot"></span>
            <span class="admin-footer-status-text">خوادم المنظومة تعمل بكفاءة <strong>99.9%</strong></span>
            <span class="admin-footer-sep">|</span>
            <span class="admin-footer-latency">استجابة النموذج: <strong>118ms</strong></span>
          </div>

          <div class="admin-footer-actions-side">
            <div class="admin-footer-links-row">
              <a href="#" class="admin-footer-link" title="مركز الدعم الفني">الدعم الفني</a>
              <span class="admin-footer-sep">•</span>
              <a href="#" class="admin-footer-link" title="سياسة الخصوصية">الخصوصية والأمان</a>
              <span class="admin-footer-sep">•</span>
              <a href="#" class="admin-footer-link" title="الأسئلة الشائعة">مركز المساعدة</a>
            </div>
            <button type="button" class="admin-footer-back-to-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="الرجوع لأعلى الصفحة" aria-label="الرجوع للأعلى">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="18 15 12 9 6 15"></polyline>
              </svg>
            </button>
          </div>
        </div>
      </footer>

    </main>
  </div>

  <!-- ========================================================
       MODAL 1: كتابة ونشر مقال رسمي للمنصة
       ======================================================== -->
  <div class="admin-modal-overlay" id="addArticleModal">
    <div class="admin-modal-card">
      <div class="admin-modal-header">
        <h3 class="admin-modal-title">كتابة ونشر مقال رسمي للمنصة</h3>
        <button type="button" class="admin-modal-close" onclick="closeAddArticleModal()">✕</button>
      </div>

      <form method="POST" action="{{ route('admin.admin-articles.store') }}" id="newArticleForm">
        @csrf
        <input type="hidden" name="_form" value="create">
        <div class="admin-modal-body">
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div>
              <label class="admin-form-label" for="articleTitleInput">عنوان المقال الأكاديمي *</label>
              <input type="text" id="articleTitleInput" name="title" value="{{ old('title') }}" maxlength="255" class="modal-form-control" required placeholder="مثال: دليلك الشامل لاختيار التخصص الجامعي في عصر الذكاء الاصطناعي">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <div>
                <label class="admin-form-label" for="articleCategoryInput">التصنيف *</label>
                <select id="articleCategoryInput" name="category" class="modal-form-control" required>
                  @foreach ($categories as $key => $label)
                    <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                  @endforeach
                </select>
              </div>

              <div>
                <label class="admin-form-label" for="articleAuthorInput">اسم الكاتب أو الهيئة *</label>
                <input type="text" id="articleAuthorInput" name="author_name" class="modal-form-control" required maxlength="255" value="{{ old('author_name', 'فريق الإرشاد الأكاديمي - NextStep AI') }}">
              </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <div>
                <label class="admin-form-label" for="articleReadTimeInput">وقت القراءة التقديري *</label>
                <input type="text" id="articleReadTimeInput" name="read_time" class="modal-form-control" required maxlength="50" value="{{ old('read_time', '5 دقائق') }}">
              </div>

              <div>
                <label class="admin-form-label" for="articleCoverInput">رابط صورة الغلاف (اختياري)</label>
                <input type="url" id="articleCoverInput" name="cover_url" value="{{ old('cover_url') }}" class="modal-form-control" placeholder="https://images.unsplash.com/...">
              </div>
            </div>

            <div>
              <label class="admin-form-label" for="articleExcerptInput">موجز قصير (يظهر في البطاقة) *</label>
              <textarea id="articleExcerptInput" name="summary" class="modal-form-control" rows="2" maxlength="500" required placeholder="ملخص سريع للمقال يجذب القارئ...">{{ old('summary') }}</textarea>
            </div>

            <div>
              <label class="admin-form-label" for="articleContentInput">المحتوى الكامل للمقال *</label>
              <textarea id="articleContentInput" name="content" class="modal-form-control" rows="6" required placeholder="اكتب نص المقال كاملاً هنا... اترك سطراً فارغاً بين الفقرات.">{{ old('content') }}</textarea>
            </div>
          </div>
        </div>

        <div style="padding: 16px 24px; background: #FAFCFF; border-top: 1px solid #E5E9F2; display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn-outline-action" onclick="closeAddArticleModal()">إلغاء</button>
          <button type="submit" class="btn-primary-action">نشر المقال فوراً للطلاب</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ========================================================
       MODAL 2: معاينة المقال والاعتماد / الرفض
       ======================================================== -->
  <div class="admin-modal-overlay" id="previewArticleModal">
    <div class="admin-modal-card">
      <div class="admin-modal-header">
        <h3 class="admin-modal-title" id="previewModalTitle">معاينة المقال</h3>
        <button type="button" class="admin-modal-close" onclick="closePreviewArticleModal()">✕</button>
      </div>

      <div class="admin-modal-body" id="previewModalBody"></div>

      <div style="padding: 16px 24px; background: #FAFCFF; border-top: 1px solid #E5E9F2; display: flex; justify-content: space-between; align-items: center;" id="previewModalFooter">
        <span style="font-size: 12px; color: #64748B;">بوابة التدقيق والمطابقة — NextStep AI</span>
        <div style="display: flex; gap: 8px;" id="previewModalActionButtons"></div>
      </div>
    </div>
  </div>

  <!-- MODAL 3: سبب الرفض -->
  <div class="admin-modal-overlay" id="rejectArticleModal">
    <div class="admin-modal-card" style="max-width: 480px;">
      <div class="admin-modal-header">
        <h3 class="admin-modal-title">رفض المقال</h3>
        <button type="button" class="admin-modal-close" onclick="closeRejectModal()">✕</button>
      </div>
      <form method="POST" id="rejectForm">
        @csrf
        <div class="admin-modal-body">
          <label class="admin-form-label" for="rejectReason">سبب الرفض (سيظهر للطالب) *</label>
          <textarea id="rejectReason" name="rejection_reason" class="modal-form-control" rows="4" maxlength="500" required placeholder="مثال: المقال يحتاج إلى مصادر أوضح وتدقيق لغوي."></textarea>
        </div>
        <div style="padding: 16px 24px; background: #FAFCFF; border-top: 1px solid #E5E9F2; display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn-outline-action" onclick="closeRejectModal()">إلغاء</button>
          <button type="submit" class="btn-primary-action" style="background:#DC2626;">تأكيد الرفض</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Toast Element -->
  <div class="admin-toast" id="adminToast">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
    <span id="toastMsg">تم تنفيذ الإجراء بنجاح</span>
  </div>

  @php
    $previewData = $articles->getCollection()->mapWithKeys(fn ($a) => [
      $a->id => [
        'id'       => $a->id,
        'title'    => $a->title,
        'author'   => $a->author_name ?: ($a->author?->name ?? 'غير معروف'),
        'role'     => $a->author_role ?: ($a->source === 'platform' ? 'مقال رسمي للمنصة' : ($a->author?->email ?? 'طالب مسجل')),
        'category' => $categories[$a->category] ?? 'عام',
        'date'     => $a->created_at?->format('Y-m-d H:i'),
        'status'   => $a->status,
        'source'   => $a->source,
        'readTime' => $a->read_time,
        'excerpt'  => $a->summary,
        'content'  => strip_tags($a->content ?? '', $allowedTags),
      ],
    ]);
  @endphp

  <script>
    const ARTICLES = @json($previewData);
    const APPROVE_URL = @json(route('admin.admin-articles.approve', ['article' => 0]));
    const REJECT_URL  = @json(route('admin.admin-articles.reject',  ['article' => 0]));
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    const esc = s => String(s ?? '').replace(/[&<>"']/g,
      c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function showToast(msg, isError = false) {
      const toast = document.getElementById('adminToast');
      const text = document.getElementById('toastMsg');
      if (toast && text) {
        text.textContent = msg;
        toast.classList.toggle('error', isError);
        toast.classList.add('active');
        setTimeout(() => toast.classList.remove('active'), 3200);
      }
    }

    /* ---- نافذة كتابة مقال رسمي ---- */
    function openAddArticleModal()  { document.getElementById('addArticleModal').classList.add('active'); }
    function closeAddArticleModal() { document.getElementById('addArticleModal').classList.remove('active'); }

    /* ---- نافذة المعاينة ---- */
    function previewArticle(id) {
      const art = ARTICLES[id];
      if (!art) return;
      const isPlatform = art.source === 'platform';

      document.getElementById('previewModalTitle').textContent = art.title;
      document.getElementById('previewModalBody').innerHTML = `
        <div style="padding: 14px 18px; background: #F8FAFC; border-radius: 12px; border: 1px solid #E2E8F0; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
          <div>
            <div style="font-weight: 800; color: #0F244A; font-size: 14.5px;">${esc(art.author)}</div>
            <div style="font-size: 12px; color: #64748B;">${esc(art.role)} • ${esc(art.date)}${art.readTime ? ' • ' + esc(art.readTime) : ''}</div>
          </div>
          <span class="status-pill" style="background:#EEF4FF; color:#2F68FF;">${esc(art.category)}</span>
        </div>

        <div style="padding: 14px 18px; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; margin-bottom: 18px; font-size: 13.5px; color: #1E3A8A; line-height: 1.6;">
          <strong>موجز المقال:</strong> ${esc(art.excerpt) || '—'}
        </div>

        <div style="font-size: 14.5px; line-height: 1.8; color: #334155;">
          ${art.content}
        </div>
      `;

      let html = '';
      // الرفض متاح لمقالات الطلبة فقط
      if (!isPlatform && art.status !== 'rejected') {
        html += `<button type="button" class="btn-outline-action" onclick="openRejectModal(${art.id})" style="color:#DC2626; border-color:#FECACA;">رفض المقال</button>`;
      }
      if (art.status !== 'approved') {
        html += `<form method="POST" action="${APPROVE_URL.replace(/\/0\//, '/' + art.id + '/')}" style="margin:0;">
                   <input type="hidden" name="_token" value="${CSRF}">
                   <button type="submit" class="btn-primary-action">اعتماد ونشر للعامة</button>
                 </form>`;
      }
      html += `<button type="button" class="btn-outline-action" onclick="closePreviewArticleModal()">إغلاق</button>`;
      document.getElementById('previewModalActionButtons').innerHTML = html;

      document.getElementById('previewArticleModal').classList.add('active');
    }

    function closePreviewArticleModal() {
      document.getElementById('previewArticleModal').classList.remove('active');
    }

    /* ---- نافذة الرفض ---- */
    function openRejectModal(id) {
      closePreviewArticleModal();
      document.getElementById('rejectForm').action = REJECT_URL.replace(/\/0\//, '/' + id + '/');
      document.getElementById('rejectReason').value = '';
      document.getElementById('rejectArticleModal').classList.add('active');
    }

    function closeRejectModal() {
      document.getElementById('rejectArticleModal').classList.remove('active');
    }

    document.querySelectorAll('.admin-modal-overlay').forEach(o =>
      o.addEventListener('click', e => { if (e.target === o) o.classList.remove('active'); }));

    @if (session('success'))
      showToast(@json(session('success')));
    @endif
    @if ($errors->any())
      showToast(@json($errors->first()), true);
      @if (old('_form') === 'create')
        openAddArticleModal();
      @endif
    @endif
  </script>

  <!-- Unified Admin Sidebar Controller -->
  <script src="{{ asset('js/admin-sidebar.js') }}"></script>
</body>
</html>
