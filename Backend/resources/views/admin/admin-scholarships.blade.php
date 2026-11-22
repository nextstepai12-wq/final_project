@extends('layouts.admin')

@section('title', 'إدارة ومراجعة المنح الدراسية | NextStep AI')
@section('active', 'scholarships')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/admin-StudentManagement.css') }}">
  <style>

/* KPI Cards */
.kpi-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 24px;
}

.kpi-box {
    background: #FFFFFF;
    border: 1px solid #E4ECF4;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(23, 56, 115, 0.05);
    transition: all 0.25s ease;
}

.kpi-box:hover {
    border-color: #35C4E8;
    box-shadow: 0 6px 20px rgba(23, 56, 115, 0.09);
    transform: translateY(-2px);
}

.kpi-label {
    color: #64748B;
    font-size: 13px;
    font-weight: 700;
}

.kpi-num {
    font-size: 28px;
    font-weight: 900;
    font-family: 'Poppins', sans-serif;
    color: #173873;
    margin-top: 6px;
}


/* Table Card */
.table-card {
    background: #FFFFFF;
    border: 1px solid #E4ECF4;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(23, 56, 115, 0.04);
}

.table-title {
    font-size: 16px;
    font-weight: 800;
    color: #173873;
    margin-bottom: 12px;
}

.table-wrap {
    overflow-x: auto;
}

.styled-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 16px;
}

.styled-table th {
    background: #F0F5FA;
    color: #173873;
    font-weight: 800;
    font-size: 13px;
    padding: 14px 16px;
    text-align: right;
    border-bottom: 2px solid #DCE7F2;
    white-space: nowrap;
}

.styled-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #EDF2F7;
    font-size: 13.5px;
    color: #334155;
    vertical-align: middle;
}

.styled-table tbody tr {
    transition: background 0.2s ease;
}

.styled-table tbody tr:hover {
    background: #F5FAFD;
}


/* Status Badges */
.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.badge-active {
    background: #DDF8F0;
    color: #087F68;
}

.badge-pending {
    background: #E5F5FC;
    color: #176A96;
}


/* Action Buttons */
.actions {
    display: inline-flex;
    gap: 8px;
    align-items: center;
}

.actions form {
    margin: 0;
}

.btn-toggle {
    border: none;
    padding: 7px 14px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: inherit;
}

/* Publish */
.btn-publish {
    background: #173873;
    color: #FFFFFF;
}

.btn-publish:hover {
    background: #2563EB;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
}

/* Hide */
.btn-hide {
    background: #DDF8F0;
    color: #087F68;
}

.btn-hide:hover {
    background: #42D5B0;
    color: #173873;
}

/* Delete */
.btn-delete {
    background: #FFF1F2;
    color: #DC3545;
    border: 1px solid #FFE0E3;
    padding: 7px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.2s ease;
}

.btn-delete:hover {
    background: #DC3545;
    color: #FFFFFF;
}

    /* ===== تابلت ===== */
    @media (max-width: 991px) {
      .kpi-row { grid-template-columns: 1fr; gap: 12px; }
    }

    /* ===== جوال: الجدول يتحول لبطاقات ===== */
    @media (max-width: 768px) {
      .table-card { padding: 14px; }
      .kpi-box { padding: 16px; }

      .styled-table, .styled-table tbody, .styled-table tr, .styled-table td { display: block; width: 100%; box-sizing: border-box; }
      .styled-table thead { display: none; }
      .styled-table tr { border: 1px solid #E2E8F0; border-radius: 14px; padding: 8px 14px; margin-bottom: 12px; background: #fff; }
      .styled-table td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 9px 0; border-bottom: 1px dashed #F1F5F9; text-align: left; }
      .styled-table td:last-child { border-bottom: none; }
      .styled-table td::before { content: attr(data-label); font-weight: 800; color: #64748B; font-size: 12px; flex-shrink: 0; text-align: right; }
      .styled-table td:not([data-label])::before { display: none; }
      .styled-table td[data-label="عنوان المنحة"] { flex-direction: column; align-items: flex-start; text-align: right; }

      .styled-table td.actions-cell { display: block; padding-top: 12px; }
      .styled-table td.actions-cell::before { display: none; }
      .actions { display: flex; width: 100%; }
      .actions form { flex: 1; }
      .actions button { width: 100%; padding: 10px; }
    }
  </style>
@endpush

@section('content')

  <section class="dash-hero page-title-banner" style="margin-bottom: 24px;">
    <div class="dash-hero-info">
      <div class="dash-badge">
        <span class="dash-badge-dot"></span>
        <span>Scholarships Approval • مراجعة واعتماد المنح الدراسية</span>
      </div>
      <h1 class="dash-hero-title">إدارة المنح واعتماد النشر</h1>
      <p class="dash-hero-desc">مراجعة المنح المدخلة من قِبل مسؤول المنح والتحكم بنشرها للطلاب أو إخفائها بلمسة زر واحدة.</p>
    </div>
  </section>

  {{-- رسائل النجاح تظهر تلقائياً من الـ layout --}}

  <div class="kpi-row">
    <div class="kpi-box">
      <span class="kpi-label">إجمالي المنح المسجلة</span>
      <div class="kpi-num" style="color: #2563EB;">{{ number_format($totalCount ?? 0) }}</div>
    </div>
    <div class="kpi-box">
      <span class="kpi-label">منح منشورة للطلاب (نشطة)</span>
      <div class="kpi-num" style="color: #10B981;">{{ number_format($activeCount ?? 0) }}</div>
    </div>
    <div class="kpi-box">
      <span class="kpi-label">منح قيد المراجعة (مخفية)</span>
      <div class="kpi-num" style="color: #F59E0B;">{{ number_format($pendingCount ?? 0) }}</div>
    </div>
  </div>

  <div class="table-card">
    <div class="table-title">قائمة المنح الدراسية</div>

    <div class="table-wrap">
      <table class="styled-table">
        <thead>
          <tr>
            <th>عنوان المنحة</th>
            <th>الجهة المانحة</th>
            <th>الدولة / الموقع</th>
            <th>التغطية</th>
            <th>آخر موعد</th>
            <th>حالة الظهور</th>
            <th style="text-align: center;">إجراءات الأدمن</th>
          </tr>
        </thead>
        <tbody>
          @forelse($scholarships ?? [] as $item)
            @php
              $deadlineText = 'مفتوح دائماً';
              if (!empty($item->deadline)) {
                  try {
                      $deadlineText = \Carbon\Carbon::parse($item->deadline)->format('Y/m/d');
                  } catch (\Throwable $e) {
                      $deadlineText = $item->deadline;
                  }
              }
            @endphp
            <tr>
              <td data-label="عنوان المنحة">
                <div style="font-weight: 800; color: #0F244A;">{{ $item->title }}</div>
                @if($item->apply_url)
                  <a href="{{ $item->apply_url }}" target="_blank" rel="noopener" style="font-size: 12px; color: #2563EB; text-decoration: underline;">رابط التقديم ↗</a>
                @endif
              </td>
              <td data-label="الجهة المانحة">{{ $item->provider ?? '—' }}</td>
              <td data-label="الدولة / الموقع">{{ $item->country }} {{ $item->location ? '(' . $item->location . ')' : '' }}</td>
              <td data-label="التغطية">
                <div>
                  <span style="font-weight: 700; color: #10B981;">{{ $item->discount_percentage ?? 100 }}%</span>
                  <span style="font-size: 11px; color: #64748B;">{{ $item->type }}</span>
                </div>
              </td>
              <td data-label="آخر موعد">{{ $deadlineText }}</td>
              <td data-label="حالة الظهور">
                @if($item->is_active)
                  <span class="badge-status badge-active">● منشورة للطلاب</span>
                @else
                  <span class="badge-status badge-pending">● مخفية (قيد المراجعة)</span>
                @endif
              </td>
              <td class="actions-cell" style="text-align: center;">
                <div class="actions">
                  <form action="{{ route('admin.scholarships.toggle', $item->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    @if($item->is_active)
                      <button type="submit" class="btn-toggle btn-hide" title="إخفاء المنحة عن الطلاب">إخفاء المنحة</button>
                    @else
                      <button type="submit" class="btn-toggle btn-publish" title="الموافقة والنشر للطلاب">سماح بالنشر</button>
                    @endif
                  </form>

                  <form action="{{ route('admin.scholarships.destroy', $item->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه المنحة؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" title="حذف">حذف</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align: center; color: #94A3B8; padding: 40px;">
                لا توجد منح دراسية مضافة حتى الآن.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(isset($scholarships) && method_exists($scholarships, 'links'))
      <div style="margin-top: 20px;">
        {{ $scholarships->links() }}
      </div>
    @endif
  </div>

@endsection