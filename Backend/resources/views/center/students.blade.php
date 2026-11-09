<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>إدارة المتدربين | مركز التدريب — NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.png') }}">

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            'brand-navy': '#16233D',
            'brand-blue': '#2F6BFF',
            'brand-cyan': '#35D0FF',
            'brand-mint': '#16C088',
            'surface-light': '#F8FAFC',
            'card-border': '#E2E8F0',
          },
          fontFamily: {
            sans: ['Cairo', 'Poppins', 'sans-serif'],
            cairo: ['Cairo', 'sans-serif'],
            poppins: ['Poppins', 'sans-serif']
          }
        }
      }
    };
  </script>

  <link rel="stylesheet" href="{{ asset('css/center-portal.css') }}">
  <link rel="stylesheet" href="{{ asset('css/center-sidebar.css') }}">
</head>
<body>
  <header class="site-header" dir="ltr">
    <div class="nav-inner">
      <a href="{{ route('center.dashboard') }}" class="brand-mark">
        <span class="brand-logo-box">
          <img src="{{ asset('assets/logo.png') }}" alt="NextStep AI" class="brand-logo">
        </span>
        <div class="brand-text">NextStep<span>AI</span></div>
      </a>

      <div class="nav-actions">
        <button class="icon-btn" id="topbarRefreshBtn" title="تحديث البيانات" type="button" onclick="location.reload();">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M23 4v6h-6"></path>
            <path d="M1 20v-6h6"></path>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </button>

        <a href="{{ route('center.support') }}" class="icon-btn" id="topbarNotifBtn" title="الإشعارات والتنبيهات">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
          </svg>
          <span class="notif-badge"></span>
        </a>

        <div class="account-wrap">
          <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"></path></svg>
            <span class="account-meta">
              <span class="name">{{ $center->name }}</span>
              <span class="role">مركز تدريب معتمد</span>
            </span>
            <span class="user-avatar">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </span>
          </button>
        </div>
      </div>
    </div>
  </header>

  <div class="center-layout-wrap" id="mainCenterLayout">
    <aside
      class="sidebar center-sidebar"
      id="centerSidebar"
      data-active="students"
      data-center-name="{{ $center->name }}"
      data-center-status="{{ $center->status ?? 'active' }}"
      data-course-count="{{ $sidebarCourseCount }}"
      data-student-count="{{ $studentCount }}"
      data-certificate-count="{{ $sidebarCertificateCount }}"
    ></aside>

    <main class="center-content-panel flex flex-col gap-6">
      <section class="dash-hero page-title-banner">
        <div class="dash-hero-top">
          <div class="dash-hero-info">
            <div class="dash-badge">
              <span class="dash-badge-dot"></span>
              <span>Student Management • إدارة المتدربين</span>
            </div>
            <div class="hero-title-flex">
              <h1 class="dash-hero-title">إدارة المتدربين والمسجلين</h1>
              <span class="hero-total-pill">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span class="badge-count">{{ number_format($studentCount) }} متدرب مسجل</span>
              </span>
            </div>
            <p class="dash-hero-desc">متابعة الطلاب المسجلين في البرامج التدريبية، حالة التسجيل، التقدم الأكاديمي، والنتائج من قاعدة البيانات الخاصة بالمركز.</p>
          </div>
          <div class="dash-hero-actions">
            @centerCan('students.enroll')
            <button onclick="toggleAddStudentModal()" type="button" class="btn-primary-action">
              <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              <span>إضافة متدرب جديد</span>
            </button>
            @endcenterCan
          </div>
        </div>
      </section>

      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">إجمالي المتدربين</span>
            <div class="kpi-icon-box kpi-icon-blue"><span class="material-symbols-outlined">group</span></div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($studentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-up">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">إجمالي المتدربين المرتبطين بالمركز</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">نشط حالياً</span>
            <div class="kpi-icon-box kpi-icon-cyan"><span class="material-symbols-outlined">directions_walk</span></div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($activeStudentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">حالة نشطة</span>
          </div>
          <div class="kpi-footer-note">طلاب بحالة active أو enrolled</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">خريجون</span>
            <div class="kpi-icon-box kpi-icon-mint"><span class="material-symbols-outlined">school</span></div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($graduatedStudentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">مكتمل</span>
          </div>
          <div class="kpi-footer-note">طلاب بحالة graduated أو completed</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">قيد المتابعة</span>
            <div class="kpi-icon-box kpi-icon-amber"><span class="material-symbols-outlined">assignment_late</span></div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($pendingStudentCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">بانتظار القرار</span>
          </div>
          <div class="kpi-footer-note">طلاب بحالة pending أو pending_assessment</div>
        </div>
      </section>

      <section class="filter-search-container">
        <div class="filter-search-group">
          <div class="search-input-wrapper">
            <span class="material-symbols-outlined search-icon">search</span>
            <input placeholder="البحث بالاسم أو البريد أو الحالة..." type="text" />
          </div>
        </div>
      </section>

      <div class="center-table-card">
        <div class="center-table-header">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600 text-[20px]">badge</span>
            <h3>قائمة المتدربين</h3>
          </div>
          <span class="text-xs text-slate-500 font-poppins">إجمالي المعروض: {{ number_format($studentCount) }}</span>
        </div>

        <div class="table-responsive-wrapper">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>اسم المتدرب</th>
                <th>البريد</th>
                <th>الحالة</th>
                <th>البرنامج</th>
                <th>التقدم</th>
                <th>التقييم</th>
                <th>تاريخ التسجيل</th>
                <th>الإجراءات</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($students as $student)
                <tr>
                  <td>
                    <div class="flex items-center gap-2.5">
                      <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">{{ strtoupper(mb_substr(data_get($student, 'name', 'U'), 0, 1)) }}</div>
                      <div>
                        <div class="font-bold text-slate-900 text-xs">{{ data_get($student, 'name', 'غير محدد') }}</div>
                      </div>
                    </div>
                  </td>
                  <td><span class="text-xs text-slate-600">{{ data_get($student, 'email', 'غير محدد') }}</span></td>
                  <td><span class="status-badge {{ data_get($student, 'status') === 'active' || data_get($student, 'status') === 'enrolled' ? 'status-badge-active' : 'status-badge-pending' }}">{{ data_get($student, 'status', 'غير محدد') }}</span></td>
                  <td><span class="text-xs text-slate-600">{{ data_get($student, 'program_name', data_get($student, 'program', 'غير محدد')) }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">{{ data_get($student, 'progress', '—') }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">{{ data_get($student, 'score', '—') }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">{{ data_get($student, 'created_at', '—') }}</span></td>
                  <td>
                    <div class="flex items-center gap-1.5">
                      <button type="button" class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="تعديل المتدرب" onclick="openEditStudentModal({{ json_encode($student) }})">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                      </button>
                      <form method="POST" action="{{ route('center.students.destroy', data_get($student, 'id')) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المتدرب؟')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition-colors" title="حذف المتدرب">
                          <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="p-6 text-center text-slate-500">لا توجد سجلات متدربين مرتبطة بهذا المركز في قاعدة البيانات.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- شريط الترقيم والتنقل السفلي -->
        <div class="table-pagination-footer rounded-b-2xl border-t border-slate-200 bg-white p-4 flex flex-wrap items-center justify-between gap-3">
          <span class="text-xs text-slate-500 font-poppins">عرض قائمة المتدربين المسجلين</span>
          <div class="pagination-btn-group">
            {{ $students->links() }}
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Add Student Modal -->
  <div class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm transition-opacity opacity-0" id="addStudentModal">
    <div class="bg-white w-full max-w-lg mx-4 rounded-2xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300" id="addStudentModalContent">
      <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-600">person_add</span>
          <h3 class="text-lg font-bold text-slate-900">إضافة متدرب جديد</h3>
        </div>
        <button class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200 transition-colors" onclick="toggleAddStudentModal()">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form method="POST" action="{{ route('center.students.store') }}" class="p-6 space-y-4">
        @csrf
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">اسم المتدرب الكامل *</label>
          <input name="name" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" placeholder="مثال: أحمد عبد الله المحمد" type="text" required>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">البريد الإلكتروني</label>
            <input name="email" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" placeholder="student@example.com" type="email">
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">رقم الهاتف</label>
            <input name="phone" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" placeholder="05XXXXXXXX" type="tel">
          </div>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">البرنامج / الدورة التدريبية</label>
          <input name="program_name" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" placeholder="مثال: الذكاء الاصطناعي وهندسة البرمجيات" type="text">
        </div>

        <div class="p-6 -mx-6 -mb-6 mt-4 border-t border-slate-200 flex justify-end gap-3 bg-slate-50">
          <button class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200 transition-colors border border-slate-200" onclick="toggleAddStudentModal()" type="button">إلغاء</button>
          <button class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors" type="submit">حفظ المتدرب</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Student Modal -->
  <div class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm transition-opacity opacity-0" id="editStudentModal">
    <div class="bg-white w-full max-w-lg mx-4 rounded-2xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300" id="editStudentModalContent">
      <div class="p-6 border-b border-slate-200 flex justify-between items-center bg-slate-50">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-600">edit_note</span>
          <h3 class="text-lg font-bold text-slate-900">تعديل بيانات المتدرب</h3>
        </div>
        <button class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-200 transition-colors" onclick="toggleEditStudentModal()">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form id="editStudentForm" method="POST" action="" class="p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">اسم المتدرب الكامل *</label>
          <input id="editStudentName" name="name" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" type="text" required>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">البريد الإلكتروني</label>
            <input id="editStudentEmail" name="email" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" type="email">
          </div>
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">رقم الهاتف</label>
            <input id="editStudentPhone" name="phone" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" type="tel">
          </div>
        </div>

        <div>
          <label class="text-xs font-bold text-slate-700 block mb-1">البرنامج / الدورة التدريبية</label>
          <input id="editStudentProgram" name="program_name" class="w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" type="text">
        </div>

        <div class="p-6 -mx-6 -mb-6 mt-4 border-t border-slate-200 flex justify-end gap-3 bg-slate-50">
          <button class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200 transition-colors border border-slate-200" onclick="toggleEditStudentModal()" type="button">إلغاء</button>
          <button class="px-5 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors" type="submit">تحديث البيانات</button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/center-sidebar.js') }}"></script>
  <script>
    function toggleAddStudentModal() {
      const modal = document.getElementById('addStudentModal');
      const content = document.getElementById('addStudentModalContent');
      if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
          modal.classList.remove('opacity-0');
          content.classList.remove('scale-95');
        }, 10);
      } else {
        modal.classList.add('opacity-0');
        content.classList.add('scale-95');
        setTimeout(() => {
          modal.classList.remove('flex');
          modal.classList.add('hidden');
        }, 300);
      }
    }

    function toggleEditStudentModal() {
      const modal = document.getElementById('editStudentModal');
      const content = document.getElementById('editStudentModalContent');
      if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
          modal.classList.remove('opacity-0');
          content.classList.remove('scale-95');
        }, 10);
      } else {
        modal.classList.add('opacity-0');
        content.classList.add('scale-95');
        setTimeout(() => {
          modal.classList.remove('flex');
          modal.classList.add('hidden');
        }, 300);
      }
    }

    function openEditStudentModal(student) {
      const form = document.getElementById('editStudentForm');
      form.action = `/center/students/${student.id}`;
      document.getElementById('editStudentName').value = student.name || '';
      document.getElementById('editStudentEmail').value = student.email || '';
      document.getElementById('editStudentPhone').value = student.phone || '';
      document.getElementById('editStudentProgram').value = student.program_name || student.program || '';
      toggleEditStudentModal();
    }
  </script>
</body>
</html>
