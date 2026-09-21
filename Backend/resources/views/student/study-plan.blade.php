<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>الخطة الدراسية — NextStep AI</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}">
<link rel="stylesheet" href="{{ asset('css/student-profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
<link rel="stylesheet" href="{{ asset('css/studentdashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-student.css') }}">
<link rel="stylesheet" href="{{ asset('css/study-plan.css') }}?v={{ time() }}">
<style>
  .btn-action {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    padding: 2px 6px;
    border-radius: 4px;
    transition: background 0.2s;
  }
  .btn-action:hover {
    background: rgba(0,0,0,0.05);
  }
  /* بادج اسم التخصص */
  .major-name-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, rgba(46,143,230,0.10), rgba(53,208,255,0.10));
    border: 1.5px solid rgba(46,143,230,0.25);
    color: var(--navy, #0E2A4A);
    padding: 8px 18px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
  }
  .major-name-badge svg {
    color: var(--sky, #2E8FE6);
    flex-shrink: 0;
  }
  .major-name-badge strong {
    color: var(--sky, #2E8FE6);
    font-weight: 800;
  }
  /* تنسيقات السنوات والفصول */
  .year-item {
    margin-bottom: 12px;
    cursor: pointer;
  }
  .year-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border-radius: 8px;
    transition: background 0.2s;
  }
  .year-header:hover {
    background: var(--light, #F7FAFD);
  }
  .semesters-dropdown {
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding-right: 36px;
    margin-top: 6px;
  }
  .semester-btn {
    background: var(--light, #F7FAFD);
    border: 1px solid var(--border, #E4ECF4);
    color: var(--navy, #0E2A4A);
    padding: 6px 10px;
    border-radius: 6px;
    font-family: 'Cairo', sans-serif;
    font-size: 11.5px;
    font-weight: 600;
    text-align: right;
    cursor: pointer;
    transition: all 0.2s;
  }
  .semester-btn:hover, .semester-btn.active {
    background: var(--sky, #2E8FE6);
    color: #fff;
    border-color: var(--sky, #2E8FE6);
  }
  /* إصلاح تخطيط plan-layout ليبقى السايدبار جانب الجدول */
  .plan-layout {
    display: flex !important;
    flex-wrap: nowrap !important;
    gap: 20px;
    align-items: flex-start;
  }
  .plan-table-wrap {
    flex: 1 1 0;
    min-width: 0;
  }
  .semesters-grid {
    grid-template-columns: 1fr !important;
  }
  .progress-track {
    flex: 0 0 200px !important;
    order: 0 !important;
  }
</style>
</head>
<body>

@include('partials.navbar')

<!-- ======================= LAYOUT (Sidebar + Content) ======================= -->
<div class="layout">
  <main class="main">
    <div class="plan-wrap">
    <div class="plan-inner">

      <div class="plan-head">
        <h1>الخطة الدراسية</h1>
        <div class="major-name-badge">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 3 3 6 3s6-1 6-3v-5"/></svg>
          <span>التخصص: <strong>{{ $major ? $major->title : 'غير محدد' }}</strong></span>
        </div>
        <p>خطة مبنية على التخصص اللي اخترته، موزّعة على السنوات والفصول الدراسية عشان تخلّصي المتطلبات براحتك</p>
      </div>

      <!-- Major selector -->
      <div class="major-select-row">
        <label for="majorSelect">التخصص:</label>
        <select class="major-select" id="majorSelect" disabled>
          <option>{{ $major ? $major->title : 'غير محدد' }}</option>
        </select>
      </div>

      <!-- Tabs -->
      <div class="plan-tabs" role="tablist">
        <button class="plan-tab active" data-tab="required" type="button">الخطة الدراسية</button>
        <button class="plan-tab" data-tab="elective" type="button">المواد الاختيارية</button>
        <button class="plan-tab" data-tab="major" type="button">المواد التخصصية</button>
      </div>

      <!-- Main layout -->
      <div class="plan-layout">

        <!-- Left: stats & actions -->
        <div class="plan-stats">
          <div class="stat-card">
            <div class="stat-value">{{ $studyPlan ? $studyPlan->total_credit_hours : 0 }}</div>
            <div class="stat-label">ساعات التخصص الكلية</div>
            <div class="stat-bar"><div class="stat-bar-fill" style="width:100%;"></div></div>
          </div>
          <div class="stat-card">
            <div class="stat-value">3.2</div>
            <div class="stat-label">المعدل التراكمي المتوقع</div>
          </div>
          <button class="btn-download-pdf" id="btnDownloadPdf" type="button" data-pdf-url="{{ $studyPlan && $studyPlan->source_pdf_path ? route('student.study-plan.download-pdf', $studyPlan->id) : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v12m0 0l-4-4m4 4l4-4"/><path d="M4 17v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/></svg>
            تحميل الخطة PDF
          </button>
        </div>

        <!-- Center: table -->
        <div class="plan-table-wrap">

          <!-- الخطة الدراسية -->
          <div class="tab-panel" data-panel="required">
            <div class="semesters-grid">
              
              @if($studyPlan)
                @php
                  $yearNames = [1 => 'السنة الأولى', 2 => 'السنة الثانية', 3 => 'السنة الثالثة', 4 => 'السنة الرابعة', 5 => 'السنة الخامسة', 6 => 'السنة السادسة'];
                  $semNames = [1 => 'الفصل الأول', 2 => 'الفصل الثاني', 3 => 'الفصل الصيفي'];
                  $requiredCourses = $studyPlan->studyPlanCourses->where('is_elective', false);
                  $groupedByYear = $requiredCourses->groupBy('year_number');
                @endphp
                
                @foreach($groupedByYear as $yearNum => $coursesInYear)
                  @php
                    $yearName = $yearNames[$yearNum] ?? "السنة {$yearNum}";
                    $groupedBySem = $coursesInYear->groupBy('semester_number');
                  @endphp
                  
                  @foreach($groupedBySem as $semNum => $courses)
                    @php
                      $semName = $semNames[$semNum] ?? "الفصل {$semNum}";
                      $blockName = $yearName . ' - ' . $semName;
                      $isFirst = $loop->parent->first && $loop->first;
                    @endphp
                    <div class="semester-block" data-semester-block="{{ $blockName }}" style="{{ $isFirst ? '' : 'display:none;' }}">
                      <h3>{{ $blockName }}</h3>
                      @foreach($courses as $courseItem)
                        <div class="course-row" data-code="{{ $courseItem->course->code }}" data-name="{{ $courseItem->course->name_ar }}" data-semester="{{ $blockName }}" data-hours="{{ $courseItem->effective_credit_hours }} س">
                          <span class="course-name">{{ $courseItem->course->name_ar }}</span>
                          <span class="course-meta">
                            <span class="course-code">{{ $courseItem->course->code }}</span>
                            <span class="course-hours">{{ $courseItem->effective_credit_hours }} س</span>
                            <button class="btn-action btn-add-course" type="button" title="إضافة">➕</button>
                            <button class="btn-action btn-remove-course" type="button" title="حذف" style="display:none;">❌</button>
                          </span>
                        </div>
                      @endforeach
                    </div>
                  @endforeach
                @endforeach
              @else
                <p style="padding: 20px;">لا توجد خطة دراسية مسجلة لهذا التخصص حالياً.</p>
              @endif

            </div>
          </div>

          <!-- المواد الاختيارية -->
          <div class="tab-panel" data-panel="elective" style="display:none;">
            <div class="semesters-grid">
              @if($studyPlan)
                @php
                  $electiveCourses = $studyPlan->studyPlanCourses->where('is_elective', true);
                @endphp
                <div class="semester-block">
                  <h3>اختياري عام / تخصص</h3>
                  @foreach($electiveCourses as $courseItem)
                    <div class="course-row" data-code="{{ $courseItem->course->code }}" data-name="{{ $courseItem->course->name_ar }}" data-semester="اختياري عام" data-hours="{{ $courseItem->effective_credit_hours }} س">
                      <span class="course-name">{{ $courseItem->course->name_ar }}</span>
                      <span class="course-meta">
                        <span class="course-code">{{ $courseItem->course->code }}</span>
                        <span class="course-hours">{{ $courseItem->effective_credit_hours }} س</span>
                        <button class="btn-action btn-add-course" type="button" title="إضافة">➕</button>
                        <button class="btn-action btn-remove-course" type="button" title="حذف" style="display:none;">❌</button>
                      </span>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- المواد التخصصية -->
          <div class="tab-panel" data-panel="major" style="display:none;">
            <div class="semesters-grid">
              <div class="semester-block">
                <h3>المواد التخصصية المتقدمة</h3>
                <div class="course-row" data-code="CS501" data-name="الذكاء الاصطناعي" data-semester="تخصصي" data-hours="3 س">
                  <span class="course-name">الذكاء الاصطناعي</span>
                  <span class="course-meta">
                    <span class="course-code">CS501</span>
                    <span class="course-hours">3 س</span>
                    <button class="btn-action btn-add-course" type="button" title="إضافة">➕</button>
                    <button class="btn-action btn-remove-course" type="button" title="حذف" style="display:none;">❌</button>
                  </span>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Right: Academic Years & Semesters Track -->
        <div class="progress-track" id="progressTrack">
          <h4>السنوات الدراسية</h4>
          
          @if($studyPlan)
            @php
              $yearsData = $studyPlan->studyPlanCourses->groupBy('year_number');
            @endphp
            @foreach($yearsData as $yearNum => $coursesInYear)
              @php
                 $yearName = $yearNames[$yearNum] ?? "السنة {$yearNum}";
                 $semestersInYear = $coursesInYear->groupBy('semester_number')->keys();
              @endphp
              <div class="year-item" data-year="{{ $yearNum }}">
                <div class="year-header" onclick="toggleSemesters({{ $yearNum }})">
                  <div class="level-dot">{{ $yearNum }}</div>
                  <div class="level-info">
                    <div class="level-name">{{ $yearName }}</div>
                    <div class="level-sub">اختر الفصل</div>
                  </div>
                </div>
                <div class="semesters-dropdown" id="semesters-{{ $yearNum }}" style="display: none;">
                  @foreach($semestersInYear as $semNum)
                     @php
                       $semName = $semNames[$semNum] ?? "الفصل {$semNum}";
                       $blockName = $yearName . ' - ' . $semName;
                     @endphp
                     <button class="semester-btn" onclick="selectSemester('{{ $blockName }}', this)">{{ $semName }}</button>
                  @endforeach
                </div>
              </div>
            @endforeach
          @endif

        </div>

      </div>

      <!-- Compare button / Enrolled courses link -->
      <div class="plan-compare-wrap">
        <a href="{{ route('student.enrolled-courses') }}" class="btn-compare" id="btnViewEnrolled">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
          عرض المواد المسجلة بالفصول
        </a>
      </div>

    </div>
  </main>
  @include('partials.student-sidebar')
</div>

<div id="footer-placeholder"></div>

<script>
/* Tabs switching */
const tabs = document.querySelectorAll('.plan-tab');
const panels = document.querySelectorAll('.tab-panel');
tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    tabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    const target = tab.dataset.tab;
    panels.forEach(p => {
      p.style.display = (p.dataset.panel === target) ? 'block' : 'none';
    });
  });
});

/* Download PDF */
document.getElementById('btnDownloadPdf').addEventListener('click', (e) => {
    const url = e.currentTarget.dataset.pdfUrl;
    if (url) {
        window.open(url, '_blank');
    } else {
        alert('ملف الـ PDF غير متوفر لهذه الخطة.');
    }
});

/* Toggle Year Semesters Dropdown */
function toggleSemesters(yearNum) {
  const dropdown = document.getElementById(`semesters-${yearNum}`);
  document.querySelectorAll('.semesters-dropdown').forEach(el => {
    if (el.id !== `semesters-${yearNum}`) el.style.display = 'none';
  });
  dropdown.style.display = (dropdown.style.display === 'none') ? 'flex' : 'none';
}

/* Select Semester and Filter Courses */
function selectSemester(semesterName, btnElement) {
  document.querySelectorAll('.semester-btn').forEach(b => b.classList.remove('active'));
  btnElement.classList.add('active');

  const semesterBlocks = document.querySelectorAll('.semester-block[data-semester-block]');
  semesterBlocks.forEach(block => {
    if (block.dataset.semesterBlock === semesterName) {
      block.style.display = 'block';
    } else {
      block.style.display = 'none';
    }
  });
}

/* Add & Remove Courses Logic via API */
let enrolled = @json($enrolledCourseCodes ?? []);

document.addEventListener('DOMContentLoaded', () => {
  updateButtonsState();

  document.querySelectorAll('.btn-add-course').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      const row = e.target.closest('.course-row');
      const code = row.dataset.code;
      
      try {
        const response = await fetch("{{ route('student.courses.enroll') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({ course_code: code })
        });
        
        const data = await response.json();
        if (data.success) {
          if (!enrolled.includes(code)) {
            enrolled.push(code);
          }
          updateButtonsState();
        } else {
          alert(data.message || 'حدث خطأ أثناء إضافة المادة');
        }
      } catch (err) {
        alert('حدث خطأ في الاتصال بالخادم');
      }
    });
  });

  document.querySelectorAll('.btn-remove-course').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      const row = e.target.closest('.course-row');
      const code = row.dataset.code;
      
      try {
        const response = await fetch("{{ route('student.courses.unenroll') }}", {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({ course_code: code })
        });
        
        const data = await response.json();
        if (data.success) {
          enrolled = enrolled.filter(c => c !== code);
          updateButtonsState();
        } else {
          alert(data.message || 'حدث خطأ أثناء حذف المادة');
        }
      } catch (err) {
        alert('حدث خطأ في الاتصال بالخادم');
      }
    });
  });
});

function updateButtonsState() {
  document.querySelectorAll('.course-row').forEach(row => {
    const code = row.dataset.code;
    const addBtn = row.querySelector('.btn-add-course');
    const removeBtn = row.querySelector('.btn-remove-course');
    const isEnrolled = enrolled.includes(code);

    if (isEnrolled) {
      if(addBtn) addBtn.style.display = 'none';
      if(removeBtn) removeBtn.style.display = 'inline-block';
    } else {
      if(addBtn) addBtn.style.display = 'inline-block';
      if(removeBtn) removeBtn.style.display = 'none';
    }
  });
}
</script>
</body>
</html>