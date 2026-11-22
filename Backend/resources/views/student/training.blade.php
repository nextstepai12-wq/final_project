

@extends('layouts.student')

@section('title', 'نشاطي التدريبي وشهاداتي | NextStep AI')

@push('styles')
  <link rel="stylesheet" href="../../css/student-training.css">

@endpush

@section('content')
      <!-- شريط فتح القائمة الجانبية للشاشات الصغيرة -->
      <div class="mobile-sidebar-toggle-bar">
        <button type="button" class="btn-mobile-sidebar-trigger" id="btnOpenMobileDrawer">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
          </svg>
          <span>تصفح خدمات لوحة الطالب</span>
        </button>
      </div>

      <!-- ================= A. Hero Banner ================= -->
      <section class="training-hero-banner">
        <div class="hero-pill-badge">
          <span class="dot"></span>
          <span>منظومة التتبع الأكاديمي والتدريبي الموحدة • NextStep AI</span>
        </div>
        <h1 class="hero-main-title">
          نشاطي التدريبي وشهاداتي المعتمدة <span style="font-size: 24px;">🎓</span>
        </h1>
        <p class="hero-desc-text">
          مرحباً، <strong style="color:#FFFFFF;">أحمد محمد</strong>. استعرض إحصائيات نشاطك التدريبي، دوراتك المسجلة والمكتملة، ورشات العمل التفاعلية، ومستودع شهاداتك الموثقة رقمياً برقم تحقق رسمي، والمتاحة للاستعراض والسحب في أي وقت.
        </p>

        <div class="hero-actions-group">
          <a href="#certificatesSection" class="btn-hero-primary" onclick="switchTrainingTab('certs')">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            <span>استعراض شهاداتي المعتمدة</span>
          </a>
          <a href="workshops.html" class="btn-hero-secondary">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            <span>استكشاف الورشات القادمة</span>
          </a>
          <button type="button" class="btn-hero-secondary" onclick="syncCertificatesData()" title="مزامنة الشهادات مع المنصة">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 4v6h-6M1 20v-6h6M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
            <span>تحديث السجل التدريبي</span>
          </button>
        </div>
      </section>

      <!-- ================= B. بطاقات الإحصائيات الأربعة المطلوبة بدقة ================= -->
      <section class="training-stats-grid" id="statsOverview">

        <!-- 1. عدد الدورات التدريبية التي أكملها -->
        <article class="t-stat-card" onclick="switchTrainingTab('courses')">
          <div class="t-stat-top">
            <div class="t-stat-icon-box mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <span class="t-stat-tag">إنجاز معتمد</span>
          </div>
          <div class="t-stat-val-row">
<span class="t-stat-number" id="statCompletedCourses">{{ $doneCourses->count() }}</span>
            <span class="t-stat-unit">دورات</span>
          </div>
          <h3 class="t-stat-title">دورات تدريبية أكملتها</h3>
          <p class="t-stat-desc">برامج مكتملة بنجاح مع تقييم ممتاز وشهادة معتمدة</p>
        </article>

        <!-- 2. عدد الدورات المسجل فيها حالياً -->
        <article class="t-stat-card" onclick="switchTrainingTab('courses')">
          <div class="t-stat-top">
            <div class="t-stat-icon-box blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <span class="t-stat-tag">قيد التعلم</span>
          </div>
          <div class="t-stat-val-row">
<span class="t-stat-number" id="statActiveCourses">{{ $activeCourses->count() }}</span>
            <span class="t-stat-unit">دورات</span>
          </div>
          <h3 class="t-stat-title">دورات مسجل فيها حالياً</h3>
          <p class="t-stat-desc">برامج تدريبية نشطة تتابع محاضراتها ومشاريعها</p>
        </article>

        <!-- 3. عدد الورشات التي حضرها في NextStep -->
        <article class="t-stat-card" onclick="switchTrainingTab('certs')">
          <div class="t-stat-top">
            <div class="t-stat-icon-box cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </div>
            <span class="t-stat-tag">حضور موثق</span>
          </div>
          <div class="t-stat-val-row">
           <span class="t-stat-number" id="statAttendedWorkshops">{{ $pastWorkshops->count() }}</span>

            <span class="t-stat-unit">ورشات</span>
          </div>
          <h3 class="t-stat-title">ورشات حضرها في NextStep</h3>
          <p class="t-stat-desc">ورشات تقنية وتطبيقية مسجلة وموثقة بشهادات حضور</p>
        </article>

        <!-- 4. عدد الورشات المسجل فيها -->
        <article class="t-stat-card" onclick="switchTrainingTab('workshops')">
          <div class="t-stat-top">
            <div class="t-stat-icon-box amber">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <span class="t-stat-tag">مقاعد محجوزة</span>
          </div>
          <div class="t-stat-val-row">
          <span class="t-stat-number" id="statRegisteredWorkshops">{{ $upcomingWorkshops->count() }}</span>
            <span class="t-stat-unit">ورشات</span>
          </div>
          <h3 class="t-stat-title">ورشات مسجل فيها</h3>
          <p class="t-stat-desc">ورشات تفاعلية قادمة مؤكدة المقعد وتنتظر انعقادها</p>
        </article>

      </section>

      <!-- ================= C. شريط التبويبات الرئيسي ================= -->
      <div class="training-tabs-bar">
        <div class="training-tabs-list">
          <button type="button" class="t-tab-btn active" id="tabBtnAll" onclick="switchTrainingTab('all')">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            <span>نظرة شاملة</span>
          </button>
          <button type="button" class="t-tab-btn" id="tabBtnCerts" onclick="switchTrainingTab('certs')">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            <span>شهاداتي المعتمدة</span>
            <span class="t-tab-badge" id="badgeCertsCount">5</span>
          </button>
          <button type="button" class="t-tab-btn" id="tabBtnCourses" onclick="switchTrainingTab('courses')">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/></svg>
            <span>الدورات التدريبية</span>
 <span class="t-tab-badge">{{ $activeCourses->count() + $doneCourses->count() }}</span>   {{-- الدورات --}}

          </button>
          <button type="button" class="t-tab-btn" id="tabBtnWorkshops" onclick="switchTrainingTab('workshops')">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/></svg>
            <span>ورشات العمل</span>
           <span class="t-tab-badge">{{ $upcomingWorkshops->count() + $pastWorkshops->count() }}</span> {{-- الورشات --}}
          </button>
        </div>

        <div class="training-sync-status">
          <span class="sync-dot"></span>
          <span>الحساب متصل ومحدث تلقائياً</span>
        </div>
      </div>

      <!-- ================= D. أقسام المحتوى ================= -->
      <div class="training-section-container">

        <!-- ----------------------------------------------------
             قسم شهادات الطالب (Certificates Section)
             ---------------------------------------------------- -->
        <!-- قسم شهادات الطالب المعتمدة من المراكز -->
        <section id="certificatesSection">
            <div class="section-sub-header">
              <h2 class="section-sub-title">
                <span class="accent-bar"></span>
                <span>مستودع الشهادات المعتمدة من المراكز التدريبية</span>
              </h2>
              <span style="font-size: 13px; color: var(--gray); font-weight: 600;">
                موثقة برقم تسلسلي معتمد رسمياً
              </span>
            </div>

            <div class="certificates-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:20px; margin-top:16px;">
              @forelse($certificates as $cert)
                <div class="cert-card" style="background:#FFF; border:1px solid #E2E8F0; border-radius:16px; padding:20px; position:relative; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                  <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
                    <span style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; font-size:11px; font-weight:800; padding:4px 10px; border-radius:8px;">
                      معتمدة رسمياً ✓
                    </span>
                    <span style="font-size:11px; color:#94A3B8; font-family:monospace; font-weight:700;">
                      {{ $cert->certificate_number }}
                    </span>
                  </div>

                  <h3 style="font-size:15px; font-weight:800; color:#1E293B; margin-bottom:6px;">
                    {{ $cert->course_title }}
                  </h3>

                  <p style="font-size:12px; color:#64748B; margin-bottom:16px; display:flex; align-items:center; gap:6px;">
                    <span>🏛️ الجهة المانحة:</span>
                    <strong style="color:#334155;">{{ $cert->center_name }}</strong>
                  </p>

                  <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #F1F5F9; padding-top:14px;">
                    <span style="font-size:11px; color:#94A3B8;">
                      تاريخ الإصدار: {{ \Carbon\Carbon::parse($cert->issued_at)->format('Y-m-d') }}
                    </span>
                    <button type="button" onclick="openCertModal('{{ $cert->certificate_number }}', '{{ $cert->course_title }}', '{{ $cert->center_name }}', '{{ \Carbon\Carbon::parse($cert->issued_at)->format('Y-m-d') }}')" 
                            style="background:#2563EB; color:#FFF; font-size:12px; font-weight:700; border:none; border-radius:8px; padding:6px 14px; cursor:pointer;">
                      عرض الشهادة
                    </button>
                  </div>
                </div>
              @empty
                <div style="grid-column:1/-1; text-align:center; padding:40px; background:#F8FAFC; border:1px dashed #CBD5E1; border-radius:16px;">
                  <span style="font-size:36px;">📜</span>
                  <p style="font-size:13px; color:#64748B; font-weight:700; margin-top:8px;">لا توجد شهادات صادرة لك حتى الآن.</p>
                  <p style="font-size:11px; color:#94A3B8;">ستظهر شهاداتك هنا تلقائياً بمجرد إتمام متطلبات أي دورة واعتمادها من المركز.</p>
                </div>
              @endforelse
            </div>
        </section>

        <!-- ----------------------------------------------------
             قسم الدورات التدريبية (Courses Section)
             ---------------------------------------------------- -->
    <section id="coursesSection">
  <div class="section-sub-header">
    <h2 class="section-sub-title">
      <span class="accent-bar" style="background: var(--mint);"></span>
      <span>الدورات التدريبية (المسجلة والمكتملة)</span>
    </h2>
    <span style="font-size:13px;color:var(--gray);font-weight:600;">
      {{ $activeCourses->count() }} قيد التعلم • {{ $doneCourses->count() }} مكتملة
    </span>
  </div>

  <div class="cards-grid-2">
    @forelse ($activeCourses->concat($doneCourses) as $c)
      <article class="course-activity-card">
        <div>
          <div class="course-card-top">
            <span class="course-center-badge">{{ $c->center_name }}</span>
            @if ($c->is_completed)
              <span class="course-status-pill completed"><i class="fa-solid fa-circle-check"></i> مكتملة</span>
            @else
              <span class="course-status-pill active"><i class="fa-solid fa-spinner fa-spin" style="font-size:10px;"></i> قيد التدريب</span>
            @endif
          </div>

          <h3 class="course-card-title">{{ $c->title }}</h3>

          <div class="course-card-meta">
            @if ($c->duration)<span><i class="fa-regular fa-clock"></i> {{ $c->duration }} {{ $c->unit_label }}</span>@endif
            @if ($c->instructor_name)<span><i class="fa-solid fa-user-tie"></i> {{ $c->instructor_name }}</span>@endif
            @if ($c->is_completed && $c->final_grade)
              <span><i class="fa-solid fa-award"></i> الدرجة: {{ $c->final_grade }}</span>
            @endif
            @if ($c->is_completed && $c->done_label)
              <span><i class="fa-regular fa-calendar-check"></i> اكتملت: {{ $c->done_label }}</span>
            @elseif ($c->ends_label)
              <span><i class="fa-solid fa-calendar-day"></i> تنتهي: {{ $c->ends_label }}</span>
            @endif
          </div>

          <div class="progress-container">
            <div class="progress-label-row">
              <span>نسبة الإنجاز والتقدم:</span>
              <span style="font-family:'Poppins',sans-serif;color:var(--{{ $c->is_completed ? 'mint' : 'blue' }});">{{ $c->progress }}%</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill {{ $c->is_completed ? 'completed' : '' }}" style="width: {{ $c->progress }}%;"></div>
            </div>
          </div>
        </div>

        <div class="course-card-actions">
          <span></span>
          <a href="{{ route('centers.general.course', [$c->center_id, $c->course_id]) }}" class="btn-card-action">
            <span>{{ $c->is_completed ? 'عرض الدورة' : 'متابعة الدورة' }}</span>
            <i class="fa-solid fa-arrow-left"></i>
          </a>
        </div>
      </article>
    @empty
      <div class="centers-empty" style="grid-column:1/-1;text-align:center;padding:40px;">
        لم تسجّل في أي دورة بعد. <a href="{{ route('centers.general.index') }}">استعرض المراكز والدورات</a>
      </div>
    @endforelse
  </div>
</section>

        <!-- ----------------------------------------------------
             قسم ورشات العمل (Workshops Section)
             ---------------------------------------------------- -->
   <section id="workshopsSection">
  <div class="section-sub-header">
    <h2 class="section-sub-title">
      <span class="accent-bar" style="background: var(--amber);"></span>
      <span>ورشات العمل في NextStep (المسجلة والمحضورة)</span>
    </h2>
    <span style="font-size:13px;color:var(--gray);font-weight:600;">
      {{ $upcomingWorkshops->count() }} قادمة محجوزة • {{ $pastWorkshops->count() }} تم حضورها
    </span>
  </div>

  <div class="cards-grid-2">
    @forelse ($upcomingWorkshops->concat($pastWorkshops) as $w)
      <article class="workshop-activity-card">
        <div>
          <div class="course-card-top">
            @if ($w->is_upcoming)
              <span class="ws-type-pill registered"><i class="fa-regular fa-calendar-check"></i> مقعد محجوز</span>
              <span style="font-size:11.5px;font-weight:700;color:#D97706;background:#FEF3C7;padding:3px 8px;border-radius:6px;">ورشة قادمة</span>
            @else
              <span class="ws-type-pill attended"><i class="fa-solid fa-circle-check"></i> تم الحضور</span>
            @endif
          </div>

          <h3 class="course-card-title">{{ $w->title }}</h3>

          <div class="course-card-meta">
            <span><i class="fa-solid fa-calendar-day"></i> {{ $w->date_label }}</span>
            @if ($w->instructor_name)<span><i class="fa-solid fa-chalkboard-user"></i> {{ $w->instructor_name }}</span>@endif
            <span><i class="fa-solid fa-building"></i> {{ $w->organizer_name }}</span>
            @if ($w->mode_label)<span><i class="fa-solid fa-video"></i> {{ $w->mode_label }}</span>@endif
            @if ($w->location)<span><i class="fa-solid fa-location-dot"></i> {{ $w->location }}</span>@endif
          </div>

          @if ($w->description)
            <p style="font-size:12.5px;color:var(--gray);line-height:1.6;margin-bottom:14px;">
              {{ \Illuminate\Support\Str::limit($w->description, 140) }}
            </p>
          @endif
        </div>

        <div class="course-card-actions">
          @if ($w->is_upcoming)
            <span style="font-size:12px;color:var(--navy);font-weight:700;">رمز الحجز: #{{ $w->booking_code }}</span>
            @if ($w->meeting_url && $w->delivery_mode !== 'onsite')
              <a href="{{ $w->meeting_url }}" target="_blank" rel="noopener" class="btn-card-action">
                <span>رابط الورشة</span><i class="fa-solid fa-arrow-left"></i>
              </a>
            @else
              <a href="{{ route('workshops.index') }}" class="btn-card-action">
                <span>تفاصيل الورشة</span><i class="fa-solid fa-arrow-left"></i>
              </a>
            @endif
          @else
            @if ($w->youtube_id)
              <a href="https://www.youtube.com/watch?v={{ $w->youtube_id }}" target="_blank" rel="noopener" class="btn-card-action" style="color:var(--gray);">
                <i class="fa-brands fa-youtube" style="color:#EF4444;"></i> تسجيل الورشة
              </a>
            @else
              <span></span>
            @endif
          @endif
        </div>
      </article>
    @empty
      <div class="centers-empty" style="grid-column:1/-1;text-align:center;padding:40px;">
        لم تسجّل في أي ورشة بعد. <a href="{{ route('workshops.index') }}">استعرض الورشات</a>
      </div>
    @endforelse
  </div>
</section>

      </div>


      <!-- الفوتر النظامي المعتمد لصفحات الطالب (Student Legal Footer) -->
      <footer class="prof-legal-footer">
        <div class="legal-content">
          <div class="legal-right">
            <svg class="legal-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
            <span>منصة استشارات جامعية وتوجيه مهني معتمدة © 2026 NextStep AI • جميع الحقوق محفوظة</span>
          </div>
          <div class="legal-links">
            <a href="../help.html">مركز المساعدة</a>
            <span class="sep">•</span>
            <a href="../privacy-policy.html">سياسة الخصوصية</a>
            <span class="sep">•</span>
            <a href="../Terms and Conditions.html">شروط الاستخدام</a>
          </div>
        </div>
      </footer>

    </main>
  </div>

  <!-- =========================================================
       MODAL: HIGH-RESOLUTION CERTIFICATE VIEWER & EXPORTER
       مودال استعراض وسحب الشهادة المعتمدة
       ========================================================= -->
  <div class="cert-modal-backdrop" id="certViewerModal" role="dialog" aria-modal="true" aria-labelledby="certModalHeading">
    <div class="cert-modal-window">

      <!-- Top Bar -->
      <div class="cert-modal-topbar">
        <div class="cert-modal-title">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          <span id="certModalHeading">استعراض الشهادة الرسمية المعتمدة</span>
        </div>
        <button type="button" class="cert-modal-close-btn" onclick="closeCertModal()" aria-label="إغلاق">&times;</button>
      </div>

      <!-- Certificate Content Preview -->
      <div class="cert-modal-content">
        <div class="printable-cert-frame" id="printableCertBox">
          <div class="printable-cert-inner">

            <!-- Background Watermark -->
            <img src="../../assets/logo.png" alt="NextStep AI Watermark" class="cert-wm-bg">

            <!-- Header -->
            <div class="printable-cert-header">
              <div class="printable-cert-logo">
                <img src="../../assets/logo.png" alt="NextStep AI">
                <div class="logo-title">NextStep<span>AI</span></div>
              </div>
              <div class="printable-cert-badge-box">
                <span class="cert-official-seal">
                  <i class="fa-solid fa-circle-check"></i> شهادة معتمدة وموثقة رقمياً
                </span>
                <div style="font-size: 11px; color: #64748B; margin-top: 4px; font-family: 'Poppins', monospace;" id="modalCertSerialHeader">
                  ID: NS-AI-WS-2026-9812
                </div>
              </div>
            </div>

            <!-- Body -->
            <div class="printable-cert-body">
              <div class="printable-cert-super">CERTIFICATE OF PARTICIPATION & ACHIEVEMENT</div>
              <h2 class="printable-cert-title">شهادة حضور واجتياز ورشة عمل</h2>

              <div class="printable-cert-award">تشهد إدارة منصة NextStep AI لتوجيه وتمكين الكفاءات الرقمية بأن الطالب:</div>
              <div class="printable-cert-student" id="modalCertStudentName">أحمد محمد</div>

              <div class="printable-cert-text">
                قد حضر واجتاز بنجاح الورشة التدريبية التطبيقية المكثفة بعنوان: <br>
                <span class="printable-cert-course-highlight" id="modalCertCourseTitle">بناء وكلاء الذكاء الاصطناعي الأذكياء (AI Agents) باستخدام LangChain و OpenAI</span> <br>
                <span style="font-size: 13px; color: #64748B;" id="modalCertHoursText">بواقع 16 ساعة تدريبية تطبيقية مع إنجاز مشاريع ومحاور العمل المعتمدة</span>
              </div>
            </div>

            <!-- Footer Details -->
            <div class="printable-cert-footer">
              <div class="cert-footer-col" style="text-align: right;">
                <div style="font-size: 13px; font-weight: 800; color: #16233D;" id="modalCertDate">12 أكتوبر 2026</div>
                <div class="col-label">تاريخ الإصدار والاعتماد</div>
              </div>

              <div class="cert-footer-col">
                <div style="width: 52px; height: 52px; border-radius: 50%; background: #F8FAFC; border: 2px dashed #2F6BFF; margin: 0 auto 4px; display: flex; align-items: center; justify-content: center; color: #2F6BFF; font-size: 18px;">
                  <i class="fa-solid fa-stamp"></i>
                </div>
                <div class="col-label">الختم الرسمي للمنصة</div>
              </div>

              <div class="cert-footer-col" style="text-align: left;">
                <div class="signature-line" id="modalCertInstructor">د. عمر الفاروق</div>
                <div class="col-label">المدرب المشرف والاعتماد</div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Modal Bottom Actions (سحب وتحميل الشهادة) -->
      <div class="cert-modal-actions">
        <div class="cert-info-strip">
          <span><i class="fa-solid fa-lock" style="color: var(--mint);"></i> التحقق الرقمي: نشط</span>
          <span>•</span>
          <span id="modalCertFooterCode" style="font-family: monospace; font-weight: bold;">NS-AI-WS-2026-9812</span>
        </div>

        <div class="cert-actions-btns-group">
          <button type="button" class="btn-modal-print" onclick="window.print()">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            <span>طباعة الشهادة الرسمية</span>
          </button>

          <button type="button" class="btn-modal-download" onclick="downloadCertificatePDF()">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span>سحب وتحميل (PDF)</span>
          </button>
        </div>
      </div>

    </div>
  </div>


  @endsection

  @push('scripts')
  <!-- =========================================================
       APPLICATION JAVASCRIPT & STATE MANAGEMENT
       إدارة البيانات، المزامنة الفورية مع الأدمن، والسحب بأي وقت
       ========================================================= -->
  <script>
    // مفتاح التخزين المشترك للشهادات
    const CERTS_STORAGE_KEY = 'nextstep_student_certificates';

    // الشهادات الأولية المعتمدة لورشات العمل التي حضرها الطالب
    const DEFAULT_WORKSHOP_CERTIFICATES = [
      {
        id: 'cert-1',
        serial: 'NS-AI-WS-2026-9812',
        workshopTitle: 'بناء وكلاء الذكاء الاصطناعي الأذكياء (AI Agents) باستخدام LangChain و OpenAI',
        instructor: 'د. عمر الفاروق',
        studentName: 'أحمد محمد',
        date: '12 أكتوبر 2026',
        hours: '16 ساعة تدريبية تطبيقية',
        badge: 'شهادة ورشة عمل معتمدة',
        seal: 'NextStep AI Verified'
      },
      {
        id: 'cert-2',
        serial: 'NS-AI-WS-2026-9430',
        workshopTitle: 'بناء تطبيقات الويب الحديثة والـ SaaS المتكاملة بـ Next.js 15 و TypeScript و Supabase',
        instructor: 'م. حسام التميمي',
        studentName: 'أحمد محمد',
        date: '28 سبتمبر 2026',
        hours: '18 ساعة تدريبية تطبيقية',
        badge: 'شهادة ورشة عمل معتمدة',
        seal: 'NextStep AI Verified'
      },
      {
        id: 'cert-3',
        serial: 'NS-AI-WS-2026-9124',
        workshopTitle: 'أساسيات اختبار الاختراق الأخلاقي وحماية تطبيقات الويب وفق معايير OWASP Top 10',
        instructor: 'م. سامي النجار',
        studentName: 'أحمد محمد',
        date: '15 سبتمبر 2026',
        hours: '14 ساعة تدريبية تطبيقية',
        badge: 'شهادة ورشة عمل معتمدة',
        seal: 'NextStep AI Verified'
      },
      {
        id: 'cert-4',
        serial: 'NS-AI-WS-2026-8745',
        workshopTitle: 'بناء أنظمة التصميم الاحترافية (Design Systems) والنماذج التفاعلية المتقدمة في Figma',
        instructor: 'أ. رزان الكيلاني',
        studentName: 'أحمد محمد',
        date: '20 أغسطس 2026',
        hours: '12 ساعة تدريبية تطبيقية',
        badge: 'شهادة ورشة عمل معتمدة',
        seal: 'NextStep AI Verified'
      },
      {
        id: 'cert-5',
        serial: 'NS-AI-WS-2026-8321',
        workshopTitle: 'تحليل البيانات واستخراج الرؤى الاستراتيجية ولوحات التحكم بـ Power BI و SQL',
        instructor: 'أ. دينا منصور',
        studentName: 'أحمد محمد',
        date: '10 أغسطس 2026',
        hours: '15 ساعة تدريبية تطبيقية',
        badge: 'شهادة ورشة عمل معتمدة',
        seal: 'NextStep AI Verified'
      }
    ];

    // جلب الشهادات من التخزين المحلي أو تعيين الشهادات الافتراضية
    function getStoredCertificates() {
      try {
        const raw = localStorage.getItem(CERTS_STORAGE_KEY);
        if (!raw) {
          localStorage.setItem(CERTS_STORAGE_KEY, JSON.stringify(DEFAULT_WORKSHOP_CERTIFICATES));
          return DEFAULT_WORKSHOP_CERTIFICATES;
        }
        return JSON.parse(raw);
      } catch (e) {
        return DEFAULT_WORKSHOP_CERTIFICATES;
      }
    }

    // عرض الشهادات في الصفحة وتحديث الإحصائيات الأربعة
    function renderCertificates() {
      const certs = getStoredCertificates();
      const grid = document.getElementById('certificatesGrid');
      if (!grid) return;

      grid.innerHTML = '';

      certs.forEach(cert => {
        const card = document.createElement('article');
        card.className = 'student-cert-card';
        card.innerHTML = `
          <div class="cert-card-preview">
            <img src="../../assets/logo.png" alt="Watermark" class="cert-preview-watermark">
            <div class="cert-preview-top">
              <div class="cert-platform-logo">
                <img src="../../assets/logo.png" alt="NextStep AI">
                <span>NextStep AI</span>
              </div>
              <span class="cert-verified-badge">
                <i class="fa-solid fa-circle-check"></i> معتمدة
              </span>
            </div>

            <div class="cert-preview-center">
              <div class="cert-preview-tag">${cert.badge || 'شهادة معتمدة'}</div>
              <h4 class="cert-preview-course-name">${cert.workshopTitle}</h4>
            </div>

            <div class="cert-preview-bottom">
              <span>${cert.date}</span>
              <span style="direction:ltr;">${cert.serial}</span>
            </div>
          </div>

          <div class="cert-card-body">
            <div>
              <h3 class="cert-title-full">${cert.workshopTitle}</h3>
              <div class="cert-meta-list">
                <div class="cert-meta-item">
                  <span class="meta-lbl">المحاضر / المدرب:</span>
                  <span class="meta-val">${cert.instructor}</span>
                </div>
                <div class="cert-meta-item">
                  <span class="meta-lbl">تاريخ الحضور والإصدار:</span>
                  <span class="meta-val">${cert.date}</span>
                </div>
                <div class="cert-meta-item">
                  <span class="meta-lbl">الرقم التسلسلي للتحقق:</span>
                  <span class="cert-serial-tag">${cert.serial}</span>
                </div>
              </div>
            </div>

            <div class="cert-card-btns">
              <button type="button" class="btn-cert-view" onclick="openCertModal('${cert.serial}')">
                <i class="fa-regular fa-eye"></i>
                <span>استعراض</span>
              </button>
              <button type="button" class="btn-cert-download" onclick="pullCertificate('${cert.serial}')">
                <i class="fa-solid fa-download"></i>
                <span>سحب الشهادة</span>
              </button>
            </div>
          </div>
        `;
        grid.appendChild(card);
      });

      // تحديث العدادات المرتبطة بالشهادات والورشات المحضورة
      const badgeCount = document.getElementById('badgeCertsCount');
      if (badgeCount) badgeCount.textContent = certs.length;

    }

    // فتح مودال استعراض الشهادة
    let currentActiveCert = null;
    function openCertModal(serial) {
      const certs = getStoredCertificates();
      const cert = certs.find(c => c.serial === serial) || certs[0];
      if (!cert) return;

      currentActiveCert = cert;
      document.getElementById('modalCertStudentName').textContent = cert.studentName || 'أحمد محمد';
      document.getElementById('modalCertCourseTitle').textContent = cert.workshopTitle;
      document.getElementById('modalCertInstructor').textContent = cert.instructor;
      document.getElementById('modalCertDate').textContent = cert.date;
      document.getElementById('modalCertSerialHeader').textContent = 'ID: ' + cert.serial;
      document.getElementById('modalCertFooterCode').textContent = cert.serial;
      if (document.getElementById('modalCertHoursText')) {
        document.getElementById('modalCertHoursText').textContent = 'بواقع ' + (cert.hours || '16 ساعة تدريبية تطبيقية') + ' مع إنجاز مشاريع ومحاور العمل المعتمدة';
      }

      const modal = document.getElementById('certViewerModal');
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeCertModal() {
      const modal = document.getElementById('certViewerModal');
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }

    // سحب الشهادة المعتمدة فوراً بأي وقت
    function pullCertificate(serial) {
      openCertModal(serial);
      setTimeout(() => {
        downloadCertificatePDF();
      }, 300);
    }

    // محاكاة تنزيل الشهادة كـ PDF جاهز
    function downloadCertificatePDF() {
      if (!currentActiveCert) return;
      const title = currentActiveCert.workshopTitle.substring(0, 30);
      const filename = `شهادة_${currentActiveCert.serial}_${title}.pdf`;

      // فتح واجهة الطباعة لحفظ PDF عالي الدقة
      window.print();
    }

    // التبديل بين التبويبات
    function switchTrainingTab(tab) {
      const allTabs = ['all', 'certs', 'courses', 'workshops'];
      allTabs.forEach(t => {
        const btn = document.getElementById('tabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
        if (btn) btn.classList.remove('active');
      });

      const certsSec = document.getElementById('certificatesSection');
      const coursesSec = document.getElementById('coursesSection');
      const workshopsSec = document.getElementById('workshopsSection');

      if (tab === 'all') {
        document.getElementById('tabBtnAll').classList.add('active');
        certsSec.style.display = 'block';
        coursesSec.style.display = 'block';
        workshopsSec.style.display = 'block';
      } else if (tab === 'certs') {
        document.getElementById('tabBtnCerts').classList.add('active');
        certsSec.style.display = 'block';
        coursesSec.style.display = 'none';
        workshopsSec.style.display = 'none';
        certsSec.scrollIntoView({ behavior: 'smooth' });
      } else if (tab === 'courses') {
        document.getElementById('tabBtnCourses').classList.add('active');
        certsSec.style.display = 'none';
        coursesSec.style.display = 'block';
        workshopsSec.style.display = 'none';
        coursesSec.scrollIntoView({ behavior: 'smooth' });
      } else if (tab === 'workshops') {
        document.getElementById('tabBtnWorkshops').classList.add('active');
        certsSec.style.display = 'none';
        coursesSec.style.display = 'none';
        workshopsSec.style.display = 'block';
        workshopsSec.scrollIntoView({ behavior: 'smooth' });
      }
    }

    // زر تحديث ومزامنة الشهادات
    function syncCertificatesData() {
      renderCertificates();
      alert('✓ تم مزامنة السجل التدريبي وشهادات الورشات بنجاح. حسابك محدث بالكامل.');
    }

    // الاستماع لأي تغيير في التخزين من لوحة الأدمن لتحديث حساب الطالب فوراً وبشكل دائم
    window.addEventListener('storage', function(e) {
      if (e.key === CERTS_STORAGE_KEY) {
        renderCertificates();
      }
    });

    // إغلاق المودال عند النقر خارج النافذة أو زر Esc
    window.addEventListener('click', function(e) {
      const modal = document.getElementById('certViewerModal');
      if (e.target === modal) closeCertModal();
    });

    window.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closeCertModal();
    });

    // التهيئة عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
      renderCertificates();
    });
  </script>

@endpush

