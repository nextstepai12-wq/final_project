@extends('layouts.app')
@section('title', 'NextStep AI — خطوتك الذكية نحو مستقبلك')
    <link href="{{ asset('css/header.css') }}" rel="stylesheet">
<link href="{{ asset('css/header-dashboard-account.css') }}" rel="stylesheet">
@push('styles')
    <link href="{{ asset('css/home.css?v=2.5') }}" rel="stylesheet">


@endpush

@section('body_class', 'home-index-page')

@section('content')
  <!-- ======================= HERO ======================= -->
  <section class="hero">
    <div class="hero-media" aria-hidden="true">
      <video autoplay muted loop playsinline poster="assets/hero-bg-1400x700.jpg">
        <source src="assets/hero4.mp4" type="video/mp4">
      </video>
    </div>

    <div class="hero-overlay" aria-hidden="true"></div>

    <div class="hero-inner">
      <div class="hero-copy">
        <h1>NextStep <span>AI</span></h1>
        <h2>خطوتك الذكية نحو مستقبلك</h2>
        <p class="lead">منصة ذكية تساعدك على اكتشاف التخصص المناسب واختيار<br>الجامعة الأفضل لك من خلال الذكاء الاصطناعي</p>

        <div class="hero-actions">
          <a href="fronted/quiz.html" class="btn-primary">
            ابدأ الاختبار الذكي
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </a>
          <a href="fronted/universities.html" class="btn-outline">استكشف الجامعات</a>
        </div>

        <div class="stats-container">
          <div class="stat-item">
            <div class="stat-number" data-target="50">50 <span>+</span></div>
            <div class="stat-label">جامعة</div>
          </div>

          <div class="divider"></div>

          <div class="stat-item">
            <div class="stat-number" data-target="100">100 <span>+</span></div>
            <div class="stat-label">تخصص</div>
          </div>

          <div class="divider"></div>

          <div class="stat-item">
            <div class="stat-number" data-target="1000">1000K <span>+</span></div>
            <div class="stat-label">طالب</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================= FEATURES ROW ======================= -->
  <section class="features-section">
    <div class="features-row">
      <!-- ميزة 1: استبيان ذكي -->
      <div class="feature-item feature-quiz">
        <div class="icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V17h6v-1.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>
          </svg>
        </div>
        <div class="feature-text">
          <h3>استبيان ذكي</h3>
          <p>اكتشف مهاراتك واهتماماتك بدقة عبر خوارزميات الذكاء الاصطناعي</p>
        </div>
      </div>

      <!-- ميزة 2: نسبة توافق دقيقة -->
      <div class="feature-item feature-match">
        <div class="icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 3a9 9 0 0 1 9 9"/>
          </svg>
        </div>
        <div class="feature-text">
          <h3>نسبة توافق دقيقة</h3>
          <p>مقارنة تحليلية شاملة بين مؤهلاتك وكل تخصص وجامعة</p>
        </div>
      </div>

      <!-- ميزة 3: خطة دراسية شخصية -->
      <div class="feature-item feature-plan">
        <div class="icon-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <path d="M14 2v6h6M9 13h6M9 17h6"/>
          </svg>
        </div>
        <div class="feature-text">
          <h3>خطة دراسية شخصية</h3>
          <p>خطة مقترحة تناسب أهدافك وتطور مسارك الأكاديمي خطوة بخطوة</p>
        </div>
      </div>

      <!-- ميزة 4: جولات VR و 3D -->

    </div>
  </section>

  <!-- ======================= STEPS ======================= -->
  <section class="steps-section">
    <div class="section-badge">
      <span class="badge-icon">⚡</span>
      <span>كيف تعمل المنصة</span>
    </div>
    <h2 class="section-title">ثلاث خطوات تفصلك عن <span class="brand-accent">قرارك الأكاديمي</span></h2>
    <p class="section-subtitle">رحلة ذكية وواضحة تبدأ من تحديد اهتماماتك وتصل بك إلى الخطة الدراسية والجامعة الأنسب لك.</p>

    <div class="cards-container">
      <!-- الخطوة الأولى (1) -->
      <div class="step-card">
        <div class="step-card-header">
          <div class="card-icon step-icon-1">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
          </div>
          <div class="step-badge">
            <span class="label">خطوة</span>
            <span class="num">01</span>
          </div>
        </div>
        <h3>أنشئ حسابك</h3>
        <p>سجل بياناتك ومعدلك الدراسي وحدد مسارك: طالب جديد يبحث عن تخصص، أو طالب جامعي يطور مساره.</p>
        <div class="step-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          <span>تسجيل مجاني وسريع</span>
        </div>
      </div>

      <!-- الخطوة الثانية (2) -->
      <div class="step-card">
        <div class="step-card-header">
          <div class="card-icon step-icon-2">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 11l3 3L22 4"/>
              <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
          </div>
          <div class="step-badge">
            <span class="label">خطوة</span>
            <span class="num">02</span>
          </div>
        </div>
        <h3>أكمل الاختبار الذكي</h3>
        <p>أجب عن أسئلة تفاعلية ذكية تقيس ميولك وشغفك وقدراتك، ويحللها محرك الذكاء الاصطناعي بدقة متناهية.</p>
        <div class="step-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          <span>تحليل خوارزمي مخصص</span>
        </div>
      </div>

      <!-- الخطوة الثالثة (3) -->
      <div class="step-card">
        <div class="step-card-header">
          <div class="card-icon step-icon-3">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2a3 3 0 0 0-3 3v1a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/>
              <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
              <line x1="12" y1="19" x2="12" y2="23"/>
              <line x1="8" y1="23" x2="16" y2="23"/>
            </svg>
          </div>
          <div class="step-badge">
            <span class="label">خطوة</span>
            <span class="num">03</span>
          </div>
        </div>
        <h3>تواصل مع المرشد الذكي</h3>
        <p>استشر مرشدك الذكي فوراً للحصول على إجابات دقيقة ونسب توافق الجامعات وتوصيات مخصصة لمستقبلك.</p>
        <div class="step-tag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          <span>توجيه ومحادثة فورية</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================= CTA ======================= -->
  <section class="cta-section">
    <div class="cta-banner">
      <div class="cta-pill">
        <span class="pulse-dot"></span>
        <span>ابدأ رحلتك مجاناً اليوم</span>
      </div>
      <h2>جاهز لاتخاذ خطوتك الذكية نحو مستقبلك؟</h2>
      <p>انضم إلى آلاف الطلاب الذين اكتشفوا مسارهم الجامعي المناسب وحددوا تخصص أحلامهم بدقة عبر NextStep AI.</p>

      <div class="cta-buttons">
        <a href="fronted/quiz.html" class="btn-primary cta-btn-glow">
          <span>ابدأ الاختبار الذكي الآن</span>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
        <a href="fronted/auth/signup.html" class="btn-mint">
          <span>أنشئ حسابك مجاناً</span>
        </a>
      </div>

      <div class="cta-trust-items">
        <div class="trust-item">
          <span class="check-icon">✓</span>
          <span>اختبار استكشافي مجاني 100%</span>
        </div>
        <div class="trust-item">
          <span class="check-icon">✓</span>
          <span>تحليل لأكثر من 50 جامعة معتمدة</span>
        </div>
        <div class="trust-item">
          <span class="check-icon">✓</span>
          <span>توصيات دقيقة مدعومة بالذكاء الاصطناعي</span>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')

  <!-- ======================= FLOATING WIDGETS ======================= -->
  <script src="js/floating-widgets.js"></script>


  <!-- Scripts -->
  <script>
    // زر القائمة المتجاوب (3 خطوط فوق بعض ☰)
    function initNavToggle() {
      const header = document.querySelector('.site-header');
      if (header) {
        const toggle = header.querySelector('.nav-toggle');
        const nav = header.querySelector('nav.main-nav');
        if (toggle && nav) {
          toggle.onclick = function(e) {
            e.stopPropagation();
            const isOpen = nav.classList.toggle('is-open');
            toggle.classList.toggle('is-active', isOpen);
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
          };
          document.addEventListener('click', function(e) {
            if (!nav.contains(e.target) && !toggle.contains(e.target)) {
              nav.classList.remove('is-open');
              toggle.classList.remove('is-active');
              toggle.setAttribute('aria-expanded', 'false');
            }
          });
          nav.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
              nav.classList.remove('is-open');
              toggle.classList.remove('is-active');
              toggle.setAttribute('aria-expanded', 'false');
            });
          });
        }
      }
    }
    if (document.readyState === 'loading') {
      document.addEventListener("DOMContentLoaded", initNavToggle);
    } else {
      initNavToggle();
    }

    // هيدر ثابت عند التمرير
    window.addEventListener('scroll', function() {
      const header = document.querySelector('.site-header');
      if (header) {
        if (window.scrollY > 20) {
          header.classList.add('scrolled');
        } else {
          header.classList.remove('scrolled');
        }
      }
    });

    // عداد الأرقام الإحصائية
    document.addEventListener("DOMContentLoaded", function () {
      const counters = document.querySelectorAll(".stat-number");

      counters.forEach(counter => {
        const target = +counter.getAttribute("data-target");
        const isK = counter.textContent.includes("K");
        let current = 0;
        const increment = target / 70;

        const updateCounter = () => {
          if (current < target) {
            current += increment;
            if (current > target) current = target;

            if (isK) {
              counter.innerHTML = Math.ceil(current) + "K <span>+</span>";
            } else {
              counter.innerHTML = Math.ceil(current) + " <span>+</span>";
            }
            requestAnimationFrame(updateCounter);
          } else {
            if (isK) {
              counter.innerHTML = target + "K <span>+</span>";
            } else {
              counter.innerHTML = target + " <span>+</span>";
            }
          }
        };

        updateCounter();
      });

      // YouTube Soon Popover
      const trigger = document.querySelector(".soon-trigger");
      const wrapper = document.querySelector(".popover-wrapper");

      if (trigger && wrapper) {
        trigger.addEventListener("click", function (e) {
          e.preventDefault();
          wrapper.classList.toggle("active");
        });

        document.addEventListener("click", function (e) {
          if (!wrapper.contains(e.target)) {
            wrapper.classList.remove("active");
          }
        });
      }
    });
  </script>  @endpush
  <!-- ======================= FOOTER ======================= -->


</html>
