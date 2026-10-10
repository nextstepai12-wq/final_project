<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الإحصائيات — لوحة تحكم الإدارة | NextStep AI</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- ====== CSS ====== -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/statistics.css') }}">
  <style>
    /* لإخفاء خطوة الكلية بالمؤسسات بدون كليات */
    .cascade-step[hidden] { display: none; }
  </style>
</head>
<body data-page="statistics">

<!-- ======================= TOP BAR ======================= -->
<header class="admin-topbar" id="adminTopbar"></header>

<!-- ======================= LAYOUT ======================= -->
<div class="admin-layout">

  <!-- ====== SIDEBAR ====== -->
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <!-- ====== MAIN CONTENT ====== -->
  <main class="admin-main admin-main-content">

    <!-- ====== PAGE HEADER ====== -->
    <div class="admin-page-head">
      <div>
        <h1>الإحصائيات</h1>
        <p id="pageSubtitle">
          @if($scopeLabel)
            عرض إحصائيات {{ $scopeLabel }}
          @else
            تحليلات شاملة عن الطلاب، البرامج، ونسب القبول عبر الجامعة.
          @endif
        </p>
      </div>
      <span class="ai-badge">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M13 2L3 14h7v8l10-12h-7z"/>
        </svg>
        بواسطة AI
      </span>
    </div>

    <!-- ====== FILTER BAR ====== -->
    <div class="stats-filter-bar">
      <button type="button" class="pill-btn" id="changeFilterBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M6 12h12M10 18h4"/></svg>
        تغيير الفلتر
      </button>

      <select id="filterRange">
        <option value="30"  {{ $range == 30  ? 'selected' : '' }}>آخر 30 يوم</option>
        <option value="90"  {{ $range == 90  ? 'selected' : '' }}>آخر فصل دراسي</option>
        <option value="365" {{ $range == 365 ? 'selected' : '' }}>آخر سنة</option>
      </select>

      <div class="stats-filter-spacer"></div>

      <button type="button" class="stats-export-btn" id="statsExportBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
          <path d="M7 10l5 5 5-5"/>
          <path d="M12 15V3"/>
        </svg>
        تصدير التقرير PDF
      </button>
    </div>

    <!-- ====== KPI CARDS ====== -->
    <div class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-label">إجمالي الطلاب المسجّلين</div>
        <div class="kpi-value-row">
          <span class="kpi-value" id="kpiTotalStudents">{{ number_format($totalStudents) }}</span>
        </div>
        <div class="kpi-sub">عدد الطلاب المرتبطين بجامعتكم حاليًا</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-label">نسبة الطلاب بتوافق مرتفع</div>
        <div class="kpi-value-row">
          <span class="kpi-value">{{ $highMatchPercent }}%</span>
        </div>
        <div class="kpi-sub">نسبة توافق ≥ 80% مع التخصص الموصى به</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-label">متوسط نسبة التوافق</div>
        <div class="kpi-value-row">
          <span class="kpi-value">{{ $avgMatchPercentage }}%</span>
        </div>
        <div class="kpi-sub">لكل التوصيات الصادرة لتخصصات جامعتكم</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-label">التخصص الأكثر إقبالاً</div>
        <div class="kpi-value-row">
          <span class="kpi-value" id="kpiTopMajor" style="font-size:1.1rem; font-weight:700;">{{ $topMajorName }}</span>
        </div>
        <div class="kpi-sub" id="kpiTopMajorSub">{{ number_format($topMajorStudentCount) }} طالب مسجّل</div>
      </div>
    </div>

    <!-- ====== CHARTS ROW 1 ====== -->
    <div class="stats-chart-grid">
      <div class="admin-panel">
        <div class="chart-card-head">
          <h3>نمو أعداد الطلاب عبر الوقت</h3>
        </div>
        <div class="chart-holder">
          <canvas id="growthLineChart"></canvas>
        </div>
      </div>

      <div class="admin-panel">
        <div class="chart-card-head">
          <h3>توزيع الطلاب حسب النوع</h3>
        </div>
        <div class="donut-wrap">
          <canvas id="degreeDonut"></canvas>
          <div class="donut-center">
            <strong id="degreeCenterValue">{{ $newStudentPercent }}%</strong>
            <span id="degreeCenterLabel">طالب جديد</span>
          </div>
        </div>
        <div class="legend-list" id="degreeLegend"></div>
      </div>
    </div>

    <!-- ====== CHARTS ROW 2 ====== -->
    <div class="stats-chart-grid-2">
      <div class="admin-panel">
        <div class="chart-card-head">
          <h3 id="deanshipChartTitle">
            {{ $scopeLabel ? 'عدد الطلاب — ' . $scopeLabel : ($isUniversity ? 'عدد الطلاب حسب الكلية' : 'عدد الطلاب حسب العمادة') }}
          </h3>
        </div>
        <div class="chart-holder sm">
          <canvas id="deanshipBarChart"></canvas>
        </div>
      </div>

      <div class="admin-panel">
        <div class="chart-card-head">
          <h3>توزيع الطلاب حسب نسبة التوافق</h3>
        </div>
        <div class="chart-holder sm">
          <canvas id="statusBarChart"></canvas>
        </div>
      </div>
    </div>

    <!-- ====== TOP PROGRAMS TABLE ====== -->
    <div class="admin-panel">
      <div class="chart-card-head">
        <h3 id="topProgramsTitle">أفضل التخصصات إقبالاً</h3>
        <div class="chart-tabs" id="programsSortTabs">
          <button type="button" class="chart-tab-btn active" data-sort="top">الأكثر إقبالاً</button>
          <button type="button" class="chart-tab-btn" data-sort="bottom">الأقل إقبالاً</button>
        </div>
      </div>
      <table class="top-programs-table">
        <thead>
          <tr>
            <th>#</th>
            <th>التخصص</th>
            <th>عدد الطلاب</th>
            <th>نسبة التوافق</th>
          </tr>
        </thead>
        <tbody id="topProgramsBody"></tbody>
      </table>
    </div>

  </main>
</div>

<!-- =========================================================
     FILTER SELECTION MODAL
========================================================= -->
<div class="app-modal-overlay" id="filterModalOverlay" style="z-index:9999;">
  <div class="app-modal filter-modal" role="dialog" aria-modal="true" style="max-width:520px;">
    <div class="filter-modal-header">
      <h3>
        <span class="header-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        </span>
        <span id="filterModalTitle">اختيار الكلية والعمادة والتخصص</span>
      </h3>
      <p style="font-size:0.85rem;color:var(--gray);font-weight:400;margin:8px 0 0;">لازم تختار من كل قائمة قبل ما تقدر تعرض الإحصائيات — ولو كان اختيارك "الكل".</p>
    </div>

    <div class="filter-modal-body">
      <div class="cascade-fields" id="cascadeFields">

        <!-- خطوة 1: الكلية -->
        <div class="cascade-step" id="stepCollege">
          <span class="cascade-step-num">1</span>
          <div class="cascade-step-body">
            <label for="filterCollege">الكلية</label>
            <select id="filterCollege">
              <option value="" disabled selected>-- اختر --</option>
              <option value="ALL">🔎 الكل (كل الكليات)</option>
            </select>
          </div>
        </div>

        <!-- خطوة 2: العمادة -->
        <div class="cascade-step is-disabled" id="stepDeanship">
          <span class="cascade-step-num">2</span>
          <div class="cascade-step-body">
            <label for="filterDeanship">العمادة</label>
            <select id="filterDeanship" disabled>
              <option value="" disabled selected>-- اختر --</option>
            </select>
          </div>
        </div>

        <!-- خطوة 3: التخصص -->
        <div class="cascade-step is-disabled" id="stepMajor">
          <span class="cascade-step-num">3</span>
          <div class="cascade-step-body">
            <label for="filterMajor">التخصص</label>
            <select id="filterMajor" disabled>
              <option value="" disabled selected>-- اختر --</option>
            </select>
          </div>
        </div>

      </div>
      <p class="cascade-hint" id="cascadeHint">اختر من قائمة الكلية للبدء (فيها خيار "الكل" لو ما بدك تحديد).</p>
    </div>

    <div class="filter-modal-footer">
      <button type="button" class="btn-cancel-outline" id="resetFilterBtn">إعادة تعيين</button>
      <button type="button" class="btn-save-primary" id="applyFilterBtn" disabled>عرض الإحصائيات</button>
    </div>
  </div>
</div>

<!-- ====== SCRIPTS ====== -->
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

<script>
  // ==========================================================================
  // بيانات جاية من StatisticsController
  // ==========================================================================
  const REAL_DATA = {
    totalStudents: @json($totalStudents),
    newStudentCount: @json($newStudentCount),
    universityStudentCount: @json($universityStudentCount),
    newStudentPercent: @json($newStudentPercent),
    universityStudentPercent: @json($universityStudentPercent),
    highMatchPercent: @json($highMatchPercent),
    avgMatchPercentage: @json($avgMatchPercentage),
    topMajorName: @json($topMajorName),
    topMajorStudentCount: @json($topMajorStudentCount),
    scopeLabel: @json($scopeLabel ?: 'All University'),

    studentsByFaculty: @json($studentsByFaculty),
    matchPercentageDistribution: @json($matchPercentageDistribution),
    topPrograms: @json($topPrograms),
    bottomPrograms: @json($bottomPrograms),
    growthRaw: @json($growthRaw),

    // الهرم: كلية → عمادة → تخصص
    faculties: @json($allFaculties),
    deanships: @json($allDeanships),   // [{id, college_id, name}]
    majors: @json($allMajors),         // [{id, title, deanship_id}]

    isUniversity: @json($isUniversity),

    selected: {
      collegeId: @json($collegeId),
      deanshipId: @json($deanshipId),
      majorId: @json($majorId)
    },
    range: @json($range)
  };

  (function() {
    const cairoFont = { family: "'Cairo', sans-serif", weight: '600' };

    function escapeHtml(value) {
      return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
      }[ch]));
    }

    // ========================================================================
    // 1. نمو الطلاب عبر الوقت
    // ========================================================================
    const growthLabels = Object.keys(REAL_DATA.growthRaw || {});
    const growthValues = Object.values(REAL_DATA.growthRaw || {});

    const lineCtx = document.getElementById('growthLineChart');
    if (lineCtx) {
      new Chart(lineCtx, {
        type: 'line',
        data: {
          labels: growthLabels.length ? growthLabels : ['لا توجد بيانات'],
          datasets: [{
            data: growthValues.length ? growthValues : [0],
            borderColor: '#2F6BFF',
            backgroundColor: 'rgba(47,107,255,0.10)',
            fill: true,
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: '#2F6BFF',
            borderWidth: 2.5,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: { rtl: true, bodyFont: cairoFont, titleFont: cairoFont }
          },
          scales: {
            x: { grid: { display: false }, ticks: { font: cairoFont, color: '#5B6B79' } },
            y: { grid: { color: '#F0F2F5' }, ticks: { font: cairoFont, color: '#5B6B79' } }
          },
          animation: { duration: 800 }
        }
      });
    }

    // ========================================================================
    // 2. توزيع الطلاب حسب النوع (Donut)
    // ========================================================================
    const degreeData = [
      { label: 'طالب جديد (ثانوية)', value: REAL_DATA.newStudentPercent, color: '#16233D' },
      { label: 'طالب جامعي', value: REAL_DATA.universityStudentPercent, color: '#2F6BFF' },
    ];

    const donutCtx = document.getElementById('degreeDonut');
    if (donutCtx) {
      new Chart(donutCtx, {
        type: 'doughnut',
        data: {
          labels: degreeData.map(d => d.label),
          datasets: [{
            data: degreeData.map(d => d.value),
            backgroundColor: degreeData.map(d => d.color),
            borderWidth: 0,
            cutout: '72%'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: { legend: { display: false }, tooltip: { rtl: true, bodyFont: cairoFont, titleFont: cairoFont } },
          animation: { animateRotate: true, duration: 900 }
        }
      });
    }

    const legendHost = document.getElementById('degreeLegend');
    if (legendHost) {
      degreeData.forEach(d => {
        const row = document.createElement('div');
        row.className = 'legend-row';
        row.innerHTML = `
          <span class="legend-label">
            <span class="legend-dot" style="background:${d.color}"></span>
            ${d.label}
          </span>
          <span class="legend-value">${d.value}%</span>
        `;
        legendHost.appendChild(row);
      });
    }

    // ========================================================================
    // 3. عدد الطلاب حسب الكلية / العمادة
    // ========================================================================
    const facultyColors = ['#16233D', '#2F6BFF', '#16C088', '#B4790C', '#5B6B79', '#C62828'];
    const deanshipCtx = document.getElementById('deanshipBarChart');
    if (deanshipCtx) {
      new Chart(deanshipCtx, {
        type: 'bar',
        data: {
          labels: REAL_DATA.studentsByFaculty.map(f => f.name),
          datasets: [{
            data: REAL_DATA.studentsByFaculty.map(f => f.count),
            backgroundColor: REAL_DATA.studentsByFaculty.map((f, i) => facultyColors[i % facultyColors.length]),
            borderRadius: 8,
            maxBarThickness: 46
          }]
        },
        options: {
          indexAxis: 'y',
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false }, tooltip: { rtl: true, bodyFont: cairoFont, titleFont: cairoFont } },
          scales: {
            x: { grid: { color: '#F0F2F5' }, ticks: { font: cairoFont, color: '#5B6B79' } },
            y: { grid: { display: false }, ticks: { font: cairoFont, color: '#5B6B79' } }
          },
          animation: { duration: 800 }
        }
      });
    }

    // ========================================================================
    // 4. توزيع الطلاب حسب نسبة التوافق
    // ========================================================================
    const statusCtx = document.getElementById('statusBarChart');
    if (statusCtx) {
      new Chart(statusCtx, {
        type: 'bar',
        data: {
          labels: REAL_DATA.matchPercentageDistribution.map(item => item.name),
          datasets: [{
            label: 'عدد الطلاب',
            data: REAL_DATA.matchPercentageDistribution.map(item => item.count),
            backgroundColor: ['#16233D', '#2F6BFF', '#16C088', '#B4790C', '#5B6B79'],
            borderRadius: 8,
            maxBarThickness: 46
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              rtl: true, bodyFont: cairoFont, titleFont: cairoFont,
              callbacks: { label: (ctx) => 'عدد الطلاب: ' + ctx.raw }
            }
          },
          scales: {
            x: { grid: { display: false }, ticks: { font: cairoFont, color: '#5B6B79' } },
            y: { beginAtZero: true, grid: { color: '#F0F2F5' }, ticks: { font: cairoFont, color: '#5B6B79', precision: 0 } }
          },
          animation: { duration: 800 }
        }
      });
    }

    // ========================================================================
    // 5. جدول أفضل / أقل التخصصات إقبالاً
    // ========================================================================
    const tableState = { sort: 'top' };
    const topBody = document.getElementById('topProgramsBody');
    const topProgramsTitle = document.getElementById('topProgramsTitle');

    function renderPrograms() {
      const list = tableState.sort === 'bottom' ? REAL_DATA.bottomPrograms : REAL_DATA.topPrograms;
      topProgramsTitle.textContent = tableState.sort === 'bottom' ? 'أقل التخصصات إقبالاً' : 'أفضل التخصصات إقبالاً';

      if (!topBody) return;
      topBody.innerHTML = '';

      if (!list.length) {
        topBody.innerHTML = `<tr><td colspan="4" style="text-align:center;color:#888;padding:20px;">لا توجد بيانات كافية ضمن هذا النطاق</td></tr>`;
        return;
      }

      list.forEach((p, i) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><span class="rank-badge ${i === 0 ? 'top' : ''}">${i + 1}</span></td>
          <td><strong>${escapeHtml(p.name)}</strong></td>
          <td>${Number(p.students).toLocaleString('en-US')}</td>
          <td>${Number(p.acceptance)}%</td>
        `;
        topBody.appendChild(tr);
      });
    }

    document.getElementById('programsSortTabs')?.querySelectorAll('.chart-tab-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        document.getElementById('programsSortTabs').querySelectorAll('.chart-tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        tableState.sort = this.dataset.sort;
        renderPrograms();
      });
    });

    renderPrograms();

    // ========================================================================
    // 6. تصدير PDF
    // ========================================================================
    function chartCanvasImage(canvasId) {
      const canvas = document.getElementById(canvasId);
      if (!canvas) return null;
      try {
        return { dataUrl: canvas.toDataURL('image/png', 1.0), width: canvas.width, height: canvas.height };
      } catch (e) {
        return null;
      }
    }

    document.getElementById('statsExportBtn')?.addEventListener('click', function() {
      const jsPDFCtor = window.jspdf && window.jspdf.jsPDF;
      if (!jsPDFCtor) {
        alert('تعذر تحميل مكتبة PDF. تأكد من الاتصال بالإنترنت وحاول مرة أخرى.');
        return;
      }

      const btn = this;
      btn.disabled = true;
      const originalHtml = btn.innerHTML;
      btn.textContent = 'جارٍ التجهيز...';

      try {
        const doc = new jsPDFCtor({ orientation: 'portrait', unit: 'pt', format: 'a4' });
        const marginX = 40;
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        let y = 44;

        doc.setFontSize(16);
        doc.text('Statistics Report - NextStep AI', marginX, y);
        y += 18;
        doc.setFontSize(9);
        doc.text('Generated: ' + new Date().toISOString().slice(0, 10) + '   |   Scope: ' + REAL_DATA.scopeLabel, marginX, y);
        y += 22;

        const kpiRows = [
          ['Total Students', REAL_DATA.totalStudents],
          ['High-Match Students', REAL_DATA.highMatchPercent + '%'],
          ['Avg. Match Percentage', REAL_DATA.avgMatchPercentage + '%'],
          ['Top Program', REAL_DATA.topMajorName + ' (' + REAL_DATA.topMajorStudentCount + ')']
        ];
        doc.autoTable({
          startY: y,
          head: [['Metric', 'Value']],
          body: kpiRows,
          styles: { font: 'helvetica', fontSize: 9, cellPadding: 5 },
          headStyles: { fillColor: [47, 107, 255], textColor: 255, fontStyle: 'bold' },
          margin: { left: marginX, right: marginX },
          columnStyles: { 0: { cellWidth: 180 } }
        });
        y = doc.lastAutoTable.finalY + 24;

        function addChart(canvasId, title) {
          const img = chartCanvasImage(canvasId);
          if (!img) return;
          const ratio = img.height / img.width;
          const contentWidth = pageWidth - marginX * 2;
          let w = contentWidth;
          let h = w * ratio;
          const maxH = 220;
          if (h > maxH) { h = maxH; w = h / ratio; }

          if (y + 20 + h > pageHeight - 40) {
            doc.addPage();
            y = 44;
          }
          doc.setFontSize(11);
          doc.text(title, marginX, y);
          y += 10;
          doc.addImage(img.dataUrl, 'PNG', marginX, y, w, h);
          y += h + 24;
        }

        addChart('growthLineChart', 'Student Growth Over Time');
        addChart('degreeDonut', 'Students by Type');
        addChart('deanshipBarChart', REAL_DATA.isUniversity ? 'Students by Faculty' : 'Students by Deanship');
        addChart('statusBarChart', 'Match Percentage Distribution');

        const list = tableState.sort === 'bottom' ? REAL_DATA.bottomPrograms : REAL_DATA.topPrograms;
        doc.autoTable({
          startY: y,
          head: [['#', 'Program', 'Students', 'Match %']],
          body: list.length
            ? list.map((p, i) => [i + 1, p.name, p.students, p.acceptance + '%'])
            : [['-', 'No data', '-', '-']],
          styles: { font: 'helvetica', fontSize: 9, cellPadding: 5 },
          headStyles: { fillColor: [47, 107, 255], textColor: 255, fontStyle: 'bold' },
          alternateRowStyles: { fillColor: [247, 249, 251] },
          margin: { left: marginX, right: marginX }
        });

        doc.save('statistics_report_' + new Date().toISOString().slice(0, 10) + '.pdf');
      } catch (err) {
        console.error(err);
        alert('صار خطأ أثناء توليد ملف PDF.');
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
      }
    });

    // ========================================================================
    // 7. مودال الفلتر (كلية → عمادة → تخصص)
    //    بالمؤسسات بدون كليات: تختفي خطوة الكلية وتظهر العمادات مباشرة
    // ========================================================================
    const IS_UNI = !!REAL_DATA.isUniversity;

    const filterModal = document.getElementById('filterModalOverlay');
    const filterCollege = document.getElementById('filterCollege');
    const filterDeanship = document.getElementById('filterDeanship');
    const filterMajor = document.getElementById('filterMajor');
    const stepCollege = document.getElementById('stepCollege');
    const stepDeanship = document.getElementById('stepDeanship');
    const stepMajor = document.getElementById('stepMajor');
    const cascadeHint = document.getElementById('cascadeHint');
    const applyBtn = document.getElementById('applyFilterBtn');
    const resetBtn = document.getElementById('resetFilterBtn');
    const changeFilterBtn = document.getElementById('changeFilterBtn');

    function openModal() {
      filterModal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }
    function closeModal() {
      filterModal.classList.remove('is-open');
      document.body.style.overflow = '';
    }
    changeFilterBtn.addEventListener('click', openModal);
    filterModal.addEventListener('click', (e) => { if (e.target === filterModal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && filterModal.classList.contains('is-open')) closeModal(); });

    function getDeanshipsByCollege(collegeId) {
      if (!IS_UNI) return REAL_DATA.deanships;
      return REAL_DATA.deanships.filter(d => d.college_id == collegeId);
    }
    function getMajorsByDeanship(deanshipId) {
      return REAL_DATA.majors.filter(m => m.deanship_id == deanshipId);
    }

    // تعبئة قائمة الكليات
    REAL_DATA.faculties.forEach(c => {
      const opt = document.createElement('option');
      opt.value = c.id;
      opt.textContent = c.name;
      filterCollege.appendChild(opt);
    });

    function resetDeanshipSelect() { filterDeanship.innerHTML = '<option value="" disabled selected>-- اختر --</option>'; }
    function resetMajorSelect() { filterMajor.innerHTML = '<option value="" disabled selected>-- اختر --</option>'; }

    function updateApplyButtonState() {
      const collegeOk = filterCollege.value !== '';
      const deanshipOk = filterDeanship.disabled || filterDeanship.value !== '';
      const majorOk = filterMajor.disabled || filterMajor.value !== '';
      applyBtn.disabled = !(collegeOk && deanshipOk && majorOk);
    }

    function populateDeanshipsFor(collegeVal, preselectDeanship) {
      resetDeanshipSelect();
      const deanships = getDeanshipsByCollege(collegeVal);
      const allOpt = document.createElement('option');
      allOpt.value = 'ALL';
      allOpt.textContent = IS_UNI ? '🔎 الكل (كل عمادات الكلية)' : '🔎 الكل (كل العمادات)';
      filterDeanship.appendChild(allOpt);
      deanships.forEach(d => {
        const opt = document.createElement('option');
        opt.value = d.id;
        opt.textContent = d.name;
        filterDeanship.appendChild(opt);
      });
      filterDeanship.disabled = false;
      stepDeanship.classList.remove('is-disabled');

      if (preselectDeanship) {
        filterDeanship.value = preselectDeanship;
      }
    }

    function populateMajorsFor(deanshipVal, preselectMajor) {
      resetMajorSelect();
      const allOpt = document.createElement('option');
      allOpt.value = 'ALL';
      allOpt.textContent = '🔎 الكل (كل تخصصات العمادة)';
      filterMajor.appendChild(allOpt);
      getMajorsByDeanship(deanshipVal).forEach(m => {
        const opt = document.createElement('option');
        opt.value = m.id;
        opt.textContent = m.title;
        filterMajor.appendChild(opt);
      });
      filterMajor.disabled = false;
      stepMajor.classList.remove('is-disabled');

      if (preselectMajor) {
        filterMajor.value = preselectMajor;
      }
    }

    filterCollege.addEventListener('change', function() {
      const collegeVal = this.value;
      resetDeanshipSelect();
      resetMajorSelect();
      filterMajor.disabled = true;
      stepMajor.classList.add('is-disabled');
      stepMajor.classList.remove('is-complete');
      stepDeanship.classList.remove('is-complete');

      if (collegeVal === 'ALL') {
        stepCollege.classList.add('is-complete');
        filterDeanship.disabled = true;
        stepDeanship.classList.add('is-disabled');
        cascadeHint.textContent = 'اخترت "الكل" بالكلية، فرح تنعرض إحصائيات كل الجامعة مباشرة.';
      } else if (collegeVal) {
        stepCollege.classList.add('is-complete');
        populateDeanshipsFor(collegeVal);
        cascadeHint.textContent = 'اختر من قائمة العمادة (فيها خيار "الكل" لو ما بدك تحديد).';
      } else {
        stepCollege.classList.remove('is-complete');
        filterDeanship.disabled = true;
        stepDeanship.classList.add('is-disabled');
        cascadeHint.textContent = 'اختر من قائمة الكلية للبدء (فيها خيار "الكل" لو ما بدك تحديد).';
      }
      updateApplyButtonState();
    });

    filterDeanship.addEventListener('change', function() {
      const deanshipVal = this.value;
      resetMajorSelect();
      stepMajor.classList.remove('is-complete');

      if (deanshipVal === 'ALL') {
        stepDeanship.classList.add('is-complete');
        filterMajor.disabled = true;
        stepMajor.classList.add('is-disabled');
        cascadeHint.textContent = IS_UNI
          ? 'اخترت "الكل" بالعمادة، فرح تنعرض إحصائيات كل طلاب الكلية.'
          : 'اخترت "الكل" بالعمادة، فرح تنعرض إحصائيات كل الطلاب.';
      } else if (deanshipVal) {
        stepDeanship.classList.add('is-complete');
        populateMajorsFor(deanshipVal);
        cascadeHint.textContent = 'اختر من قائمة التخصص (فيها خيار "الكل" لو ما بدك تحديد).';
      } else {
        stepDeanship.classList.remove('is-complete');
        filterMajor.disabled = true;
        stepMajor.classList.add('is-disabled');
        cascadeHint.textContent = 'اختر من قائمة العمادة (فيها خيار "الكل" لو ما بدك تحديد).';
      }
      updateApplyButtonState();
    });

    filterMajor.addEventListener('change', function() {
      if (this.value === 'ALL') {
        stepMajor.classList.add('is-complete');
        cascadeHint.textContent = 'اخترت "الكل" بالتخصص، فرح تنعرض إحصائيات كل طلاب العمادة.';
      } else if (this.value) {
        stepMajor.classList.add('is-complete');
        cascadeHint.textContent = 'رح تنعرض إحصائيات هاد التخصص بس.';
      } else {
        stepMajor.classList.remove('is-complete');
      }
      updateApplyButtonState();
    });

    // إعادة بناء الرابط وتحميل الصفحة من جديد بالفلتر المختار
    function buildStatsUrl({ range, collegeId, deanshipId, majorId }) {
      const base = @json(route('university.statistics'));
      const params = new URLSearchParams();
      params.set('range', range);
      if (collegeId)  params.set('college_id', collegeId);
      if (deanshipId) params.set('deanship_id', deanshipId);
      if (majorId)    params.set('major_id', majorId);
      return base + '?' + params.toString();
    }

    applyBtn.addEventListener('click', function() {
      if (applyBtn.disabled) return;

      const collegeVal  = filterCollege.value === 'ALL' ? '' : filterCollege.value;
      const deanshipVal = (filterDeanship.disabled || filterDeanship.value === 'ALL') ? '' : filterDeanship.value;
      const majorVal    = (filterMajor.disabled    || filterMajor.value === 'ALL')    ? '' : filterMajor.value;

      window.location.href = buildStatsUrl({
        range: document.getElementById('filterRange').value,
        collegeId: collegeVal,
        deanshipId: deanshipVal,
        majorId: majorVal
      });
    });

    resetBtn.addEventListener('click', function() {
      window.location.href = buildStatsUrl({
        range: document.getElementById('filterRange').value,
        collegeId: '', deanshipId: '', majorId: ''
      });
    });

    // فلتر المدى الزمني — يحافظ على الفلتر الهرمي الحالي
    document.getElementById('filterRange').addEventListener('change', function() {
      window.location.href = buildStatsUrl({
        range: this.value,
        collegeId: REAL_DATA.selected.collegeId || '',
        deanshipId: REAL_DATA.selected.deanshipId || '',
        majorId: REAL_DATA.selected.majorId || ''
      });
    });

    // تهيئة المودال ليعرض الاختيار الحالي عند فتحه
    function prefillModalFromSelection() {
      const sel = REAL_DATA.selected;

      // ---------- مؤسسة بدون كليات: الكلية = "الكل" دايمًا ----------
      if (!IS_UNI) {
        filterCollege.value = 'ALL';
        stepCollege.classList.add('is-complete');

        if (sel.majorId) {
          const major = REAL_DATA.majors.find(m => m.id == sel.majorId);
          const deanshipId = major ? major.deanship_id : null;
          populateDeanshipsFor('ALL', deanshipId);
          stepDeanship.classList.add('is-complete');
          if (deanshipId) {
            populateMajorsFor(deanshipId, sel.majorId);
            stepMajor.classList.add('is-complete');
          }
        } else if (sel.deanshipId) {
          populateDeanshipsFor('ALL', sel.deanshipId);
          stepDeanship.classList.add('is-complete');
          filterMajor.disabled = true;
          stepMajor.classList.add('is-disabled');
        } else {
          populateDeanshipsFor('ALL', 'ALL');
          stepDeanship.classList.add('is-complete');
          filterMajor.disabled = true;
          stepMajor.classList.add('is-disabled');
        }
        updateApplyButtonState();
        return;
      }

      // ---------- جامعة بكليات ----------
      if (sel.majorId) {
        const major = REAL_DATA.majors.find(m => m.id == sel.majorId);
        const deanshipId = major ? major.deanship_id : null;
        const deanship = REAL_DATA.deanships.find(d => d.id == deanshipId);
        const collegeId = deanship ? deanship.college_id : null;

        if (collegeId) {
          filterCollege.value = collegeId;
          stepCollege.classList.add('is-complete');
          populateDeanshipsFor(collegeId, deanshipId);
          stepDeanship.classList.add('is-complete');
          populateMajorsFor(deanshipId, sel.majorId);
          stepMajor.classList.add('is-complete');
        }
      } else if (sel.deanshipId) {
        const deanship = REAL_DATA.deanships.find(d => d.id == sel.deanshipId);
        const collegeId = deanship ? deanship.college_id : null;

        if (collegeId) {
          filterCollege.value = collegeId;
          stepCollege.classList.add('is-complete');
          populateDeanshipsFor(collegeId, sel.deanshipId);
          stepDeanship.classList.add('is-complete');
          filterMajor.value = 'ALL';
          filterMajor.disabled = true;
          stepMajor.classList.add('is-disabled');
        }
      } else if (sel.collegeId) {
        filterCollege.value = sel.collegeId;
        stepCollege.classList.add('is-complete');
        populateDeanshipsFor(sel.collegeId);
        filterDeanship.value = 'ALL';
        filterDeanship.disabled = true;
        stepDeanship.classList.add('is-disabled');
        filterMajor.disabled = true;
        stepMajor.classList.add('is-disabled');
      } else {
        filterCollege.value = 'ALL';
        stepCollege.classList.add('is-complete');
        filterDeanship.disabled = true;
        stepDeanship.classList.add('is-disabled');
        filterMajor.disabled = true;
        stepMajor.classList.add('is-disabled');
      }
      updateApplyButtonState();
    }

    // تجهيز واجهة المودال للمؤسسات بدون كليات (قبل الـ prefill)
    if (!IS_UNI) {
      stepCollege.hidden = true;
      stepDeanship.querySelector('.cascade-step-num').textContent = '1';
      stepMajor.querySelector('.cascade-step-num').textContent = '2';
      document.getElementById('filterModalTitle').textContent = 'اختيار العمادة والتخصص';
      cascadeHint.textContent = 'اختر من قائمة العمادة (فيها خيار "الكل" لو ما بدك تحديد).';
    }

    prefillModalFromSelection();

  })();
</script>

<!-- ====== HEADER DATA (admin-shell.js) ====== -->
<script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ route('university.statistics') }}",
    support:       "{{ route('university.support') }}",
    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications') }}",
    addProgram:    "{{ route('university.majors.create') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl: @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png')),

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>

</body>
</html>
