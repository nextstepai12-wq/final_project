<<<<<<< HEAD
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/Frequently%20AQuetions.css') }}">
<link rel="stylesheet" href="{{ asset('css/privacy-policy.css') }}">
<link rel="stylesheet" href="{{ asset('css/Terms%20and%20Conditions.css') }}">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/header.css') }}" rel="stylesheet">
<link href="{{ asset('css/header-dashboard-account.css') }}" rel="stylesheet">
<link href="{{ asset('css/home.css') }}" rel="stylesheet">
<link href="{{ asset('css/footer.css') }}" rel="stylesheet">
</head>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".stat-number");

    counters.forEach(counter => {
      const target = +counter.getAttribute("data-target");
      const isK = counter.textContent.includes("K");
      let current = 0;
      const increment = target / 80; // سرعة العدّ (كل ما زاد الرقم كل ما بطيء)

      const updateCounter = () => {
        if (current < target) {
          current += increment;
          if (current > target) current = target;

          if (isK) {
            counter.textContent = Math.ceil(current) + "K+";
          } else {
            counter.textContent = Math.ceil(current) + "+";
          }
          requestAnimationFrame(updateCounter);
        } else {
          // تثبيت الرقم النهائي
          if (isK) {
            counter.textContent = target + "K+";
          } else {
            counter.textContent = target + "+";
          }
        }
      };

      updateCounter();
    });
  });
</script>
<body>

 <div class="hero-media" aria-hidden="true">
    <video autoplay muted loop playsinline poster="{{ asset('assets/5.jpg') }}">
      <source src="{{ asset('assets/vedio-hero.mp4') }}" type="video/mp4">
    </video>
  </div>
<!-- ======================= HEADER ======================= -->
@include('partials.navbar')

<!-- ======================= HERO ======================= -->
<section class="hero">
  
=======
@extends('layouts.app')

@section('title', 'الرئيسية | NextStep AI')

@push('styles')
<link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endpush

@section('content')

<div class="hero-media" aria-hidden="true">
  <video autoplay muted loop playsinline poster="{{ asset('assets/5.jpg') }}">
    <source src="{{ asset('Front_end/assets/vedio-hero.mp4') }}" type="video/mp4">
  </video>
</div>

<!-- ======================= HERO ======================= -->
<section class="hero">
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
  <div class="hero-overlay" aria-hidden="true"></div>

  <div class="hero-inner">
    <div class="hero-copy">
      <h1>NextStep <span>AI</span></h1>
      <h2>خطوتك الذكية نحو مستقبلك</h2>
      <p class="lead">
        منصة ذكية تساعدك على اكتشاف التخصص المناسب واختيار
        <br>
        الجامعة الأفضل لك من خلال الذكاء الاصطناعي
      </p>

      <div class="hero-actions">
        <a href="{{ route('pages.quiz') }}" class="btn-primary">
          ابدأ الاختبار الذكي
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path fill="rgb(252, 250, 255)" d="M41.4 297.4C28.9 309.9 28.9 330.2 41.4 342.7L169.4 470.7C181.9 483.2 202.2 483.2 214.7 470.7C227.2 458.2 227.2 437.9 214.7 425.4L141.3 352L576 352C593.7 352 608 337.7 608 320C608 302.3 593.7 288 576 288L141.3 288L214.7 214.6C227.2 202.1 227.2 181.8 214.7 169.3C202.2 156.8 181.9 156.8 169.4 169.3L41.4 297.3z"/></svg>
        </a>
        <a href="{{ route('universities.index') }}" class="btn-outline">استكشف الجامعات</a>
      </div>

      <div class="stats-container">
<<<<<<< HEAD
<div class="stats-container">
  <div class="stat-item">
    <div class="stat-number" data-target="50">50 <span>+</span></div>
    <div class="stat-label">جامعة</div>
  </div>
  
  <div class="divider"></div>
  
  <div class="stat-item">
    <div class="stat-number" data-target="2000">100<span>+</span></div>
    <div class="stat-label">تخصص</div>
  </div>
  
  <div class="divider"></div>
  
  <div class="stat-item">
    <div class="stat-number" data-target="1000">1000K<span>+</span></div>
    <div class="stat-label">طالب</div>
  </div>
</div>
=======
        <div class="stat-item">
          <div class="stat-number" data-target="{{ $universitiesCount }}">{{ $universitiesCount }}<span>+</span></div>
          <div class="stat-label">جامعة</div>
        </div>

        <div class="divider"></div>

        <div class="stat-item">
          <div class="stat-number" data-target="{{ str_replace('K', '', $majorsCount) }}">{{ $majorsCount }}<span>+</span></div>
          <div class="stat-label">تخصص</div>
        </div>

        <div class="divider"></div>

        <div class="stat-item">
          <div class="stat-number" data-target="{{ str_replace('K', '', $studentsCount) }}">{{ $studentsCount }}<span>+</span></div>
          <div class="stat-label">طالب</div>
        </div>
      </div>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
    </div>
  </div>
</section>

<!-- ======================= FEATURES ROW ======================= -->
<section class="features-section">
  <div class="features-row">
    <div class="feature-item">
      <div class="icon-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V17h6v-1.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>
      </div>
      <div>
        <h3>استبيان ذكي</h3>
        <p>اكتشف مهاراتك واهتماماتك</p>
      </div>
    </div>

    <div class="feature-item">
      <div class="icon-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 3a9 9 0 0 1 9 9"/></svg>
      </div>
      <div>
        <h3>نسبة توافق دقيقة</h3>
        <p>نقارن بياناتك وبين كل جامعة وتخصص</p>
      </div>
    </div>

    <div class="feature-item">
      <div class="icon-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg>
      </div>
      <div>
        <h3>خطة دراسية شخصية</h3>
        <p>خطة مقترحة تناسب أهدافك</p>
      </div>
    </div>

    <div class="feature-item">
      <div class="icon-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1M9 17h1M14 17h1"/></svg>
      </div>
      <div>
        <h3>جولات VR و 3D</h3>
        <p>استكشف الكليات والحرم الجامعي</p>
      </div>
    </div>
  </div>
</section>

<!-- ======================= STEPS ======================= -->
<section class="steps-section">
  <div class="section-badge">
    <span class="icon">⚡</span> كيف تعمل المنصة
  </div>

<<<<<<< HEAD
        <!-- العنوان الرئيسي -->
        <h2 class="section-title">ثلاث خطوات تفصلك عن قرارك</h2>
        <p class="section-subtitle">.رحلة بسيطة وواضحة من التسجيل إلى الخطة الدراسية المخصصة</p>
        <!-- حاوية البطاقات -->
        <div class="cards-container">
            
            <!-- البطاقة الأولى (3) -->
               <div class="step-card">
    <div class="step-badge">٣</div>
    <div class="card-icon">
      <!-- يمكنك الاحتفاظ بالأيقونة الحالية أو تغييرها بما يناسب المرشد الذكي -->
      <svg xmlns="http://www.w3.org/2000/svg" height="64" width="64" viewBox="0 0 640 640">
          <path fill="rgb(53, 208, 255)" d="M544 160C544 124.7 515.3 96 480 96L160 96C124.7 96 96 124.7 96 160L96 480C96 515.3 124.7 544 160 544L480 544C515.3 544 544 515.3 544 480L544 160zM352 216C352 229.3 341.3 240 328 240L216 240C202.7 240 192 229.3 192 216C192 202.7 202.7 192 216 192L328 192C341.3 192 352 202.7 352 216zM424 296C437.3 296 448 306.7 448 320C448 333.3 437.3 344 424 344L216 344C202.7 344 192 333.3 192 320C192 306.7 202.7 296 216 296L424 296zM288 424C288 437.3 277.3 448 264 448L216 448C202.7 448 192 437.3 192 424C192 410.7 202.7 400 216 400L264 400C277.3 400 288 410.7 288 424z"/>
      </svg>
    </div>
    <h3>تواصل مع المرشد الذكي</h3>
    <p>استشر مرشدك الذكي فوراً للحصول على إجابات دقيقة وتوصيات مخصصة لمسارك الأكاديمي.</p>
</div>

            <!-- البطاقة الثانية (2) -->
            <div class="step-card">
                <div class="step-badge">٢</div>
                <div class="card-icon">
<svg xmlns="http://www.w3.org/2000/svg"height="32" width="32" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path fill="rgb(53, 208, 255)" d="M216 64C229.3 64 240 74.7 240 88L240 128L400 128L400 88C400 74.7 410.7 64 424 64C437.3 64 448 74.7 448 88L448 128L480 128C515.3 128 544 156.7 544 192L544 480C544 515.3 515.3 544 480 544L160 544C124.7 544 96 515.3 96 480L96 192C96 156.7 124.7 128 160 128L192 128L192 88C192 74.7 202.7 64 216 64zM216 176L160 176C151.2 176 144 183.2 144 192L144 240L496 240L496 192C496 183.2 488.8 176 480 176L216 176zM144 288L144 480C144 488.8 151.2 496 160 496L480 496C488.8 496 496 488.8 496 480L496 288L144 288z"/></svg>

                </div>
                <h3>أكمل الاختبار الذكي</h3>
                <p>أجب عن أسئلة تفاعلية تقيس ميولك وقدراتك، ويحللها الذكاء الاصطناعي فوراً.</p>
            </div>

            <!-- البطاقة الثالثة (1) -->
            <div class="step-card">
                <div class="step-badge">١</div>
                <div class="card-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" height="32" width="32" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path fill="#35d0ff" d="M285.7 368C384.2 368 464 447.8 464 546.3C464 562.7 450.7 576 434.3 576L77.7 576C61.3 576 48 562.7 48 546.3C48 447.8 127.8 368 226.3 368L285.7 368zM528 144C541.3 144 552 154.7 552 168L552 216L600 216C613.3 216 624 226.7 624 240C624 253.3 613.3 264 600 264L552 264L552 312C552 325.3 541.3 336 528 336C514.7 336 504 325.3 504 312L504 264L456 264C442.7 264 432 253.3 432 240C432 226.7 442.7 216 456 216L504 216L504 168C504 154.7 514.7 144 528 144zM256 312C189.7 312 136 258.3 136 192C136 125.7 189.7 72 256 72C322.3 72 376 125.7 376 192C376 258.3 322.3 312 256 312z"/></svg>

                </div>
                <h3>أنشئ حسابك</h3>
                <p>سجل بياناتك واختر مسارك: طالب جديد يبحث عن تخصص، أو طالب جامعي يطور مساره.</p>
            </div>

        </div>
    </section>

<!-- ======================= FOOTER ======================= -->

<section class="cta-section">
    <div class="cta-banner">
        <h2>جاهز لاتخاذ خطوتك الذكية؟</h2>
        <p>انضم إلى آلاف الطلاب الذين اكتشفوا مسارهم الجامعي المناسب مع NextStep AI.</p>
        <div class="cta-buttons">
            <a href="{{ route('register') }}" class="btn-primary">أنشئ حسابك مجاناً ←</a>
            <a href="{{ route('login') }}" class="btn-outline">لدي حساب بالفعل</a>
        </div>
=======
  <h2 class="section-title">ثلاث خطوات تفصلك عن قرارك</h2>
  <p class="section-subtitle">رحلة بسيطة وواضحة من التسجيل إلى الخطة الدراسية المخصصة.</p>

  <div class="cards-container">

    <div class="step-card">
      <div class="step-badge">٣</div>
      <div class="card-icon">
        <svg xmlns="http://www.w3.org/2000/svg" height="44" width="44" viewBox="0 0 640 640">
          <path fill="rgb(53, 208, 255)" d="M544 160C544 124.7 515.3 96 480 96L160 96C124.7 96 96 124.7 96 160L96 480C96 515.3 124.7 544 160 544L480 544C515.3 544 544 515.3 544 480L544 160zM352 216C352 229.3 341.3 240 328 240L216 240C202.7 240 192 229.3 192 216C192 202.7 202.7 192 216 192L328 192C341.3 192 352 202.7 352 216zM424 296C437.3 296 448 306.7 448 320C448 333.3 437.3 344 424 344L216 344C202.7 344 192 333.3 192 320C192 306.7 202.7 296 216 296L424 296zM288 424C288 437.3 277.3 448 264 448L216 448C202.7 448 192 437.3 192 424C192 410.7 202.7 400 216 400L264 400C277.3 400 288 410.7 288 424z"/>
        </svg>
      </div>
      <h3>احصل على خطتك</h3>
      <p>استلم توصيات التخصصات والجامعات المناسبة مع خطة دراسية واضحة الخطوات.</p>
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
    </div>

    <div class="step-card">
      <div class="step-badge">٢</div>
      <div class="card-icon">
        <svg xmlns="http://www.w3.org/2000/svg" height="44" width="44" viewBox="0 0 640 640">
          <path fill="rgb(53, 208, 255)" d="M216 64C229.3 64 240 74.7 240 88L240 128L400 128L400 88C400 74.7 410.7 64 424 64C437.3 64 448 74.7 448 88L448 128L480 128C515.3 128 544 156.7 544 192L544 480C544 515.3 515.3 544 480 544L160 544C124.7 544 96 515.3 96 480L96 192C96 156.7 124.7 128 160 128L192 128L192 88C192 74.7 202.7 64 216 64zM216 176L160 176C151.2 176 144 183.2 144 192L144 240L496 240L496 192C496 183.2 488.8 176 480 176L216 176zM144 288L144 480C144 488.8 151.2 496 160 496L480 496C488.8 496 496 488.8 496 480L496 288L144 288z"/>
        </svg>
      </div>
      <h3>أكمل الاختبار الذكي</h3>
      <p>أجب عن أسئلة تفاعلية تقيس ميولك وقدراتك، ويحللها الذكاء الاصطناعي فوراً.</p>
    </div>

    <div class="step-card">
      <div class="step-badge">١</div>
      <div class="card-icon">
        <svg xmlns="http://www.w3.org/2000/svg" height="44" width="44" viewBox="0 0 640 640">
          <path fill="#35d0ff" d="M285.7 368C384.2 368 464 447.8 464 546.3C464 562.7 450.7 576 434.3 576L77.7 576C61.3 576 48 562.7 48 546.3C48 447.8 127.8 368 226.3 368L285.7 368zM528 144C541.3 144 552 154.7 552 168L552 216L600 216C613.3 216 624 226.7 624 240C624 253.3 613.3 264 600 264L552 264L552 312C552 325.3 541.3 336 528 336C514.7 336 504 325.3 504 312L504 264L456 264C442.7 264 432 253.3 432 240C432 226.7 442.7 216 456 216L504 216L504 168C504 154.7 514.7 144 528 144zM256 312C189.7 312 136 258.3 136 192C136 125.7 189.7 72 256 72C322.3 72 376 125.7 376 192C376 258.3 322.3 312 256 312z"/>
        </svg>
      </div>
      <h3>أنشئ حسابك</h3>
      <p>سجل بياناتك واختر مسارك: طالب جديد يبحث عن تخصص، أو طالب جامعي يطور مساره.</p>
    </div>

  </div>
</section>

<<<<<<< HEAD
<div class="floating-widgets">
  <!-- أيقونة المرشد الذكي -->
  <a href="{{ url('chatbot') }}" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
    <img src="{{ asset('assets/chatbot.jpeg') }}" alt="المرشد الذكي" class="ai-guide-avatar">
    <span class="tooltip">المرشد الذكي</span>
  </a>

  <!-- أيقونة واتساب -->
  <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب">
    <svg viewBox="0 0 24 24" fill="currentColor">
      <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
    </svg>
    <span class="tooltip">تواصل عبر واتساب</span>
  </a>
</div>


@include('partials.footer')
</body>
=======
<!-- ======================= CTA ======================= -->
<section class="cta-section">
  <div class="cta-banner">
    <h2>جاهز لاتخاذ خطوتك الذكية؟</h2>
    <p>انضم إلى آلاف الطلاب الذين اكتشفوا مسارهم الجامعي المناسب مع NextStep AI.</p>
    <div class="cta-buttons">
      <a href="{{ route('signup') }}" class="btn-primary">أنشئ حسابك مجاناً ←</a>
      <a href="{{ route('login') }}" class="btn-outline">لدي حساب بالفعل</a>
    </div>
  </div>
</section>

@endsection
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const counters = document.querySelectorAll('.stat-number');

  counters.forEach(counter => {
    const target = +counter.getAttribute('data-target');
    const isK = counter.textContent.includes('K');
    let current = 0;
    const increment = target / 80;

    const updateCounter = () => {
      if (current < target) {
        current += increment;
        if (current > target) current = target;
        counter.textContent = isK ? Math.ceil(current) + 'K+' : Math.ceil(current) + '+';
        requestAnimationFrame(updateCounter);
      } else {
        counter.textContent = isK ? target + 'K+' : target + '+';
      }
    };

    updateCounter();
  });

  const header = document.querySelector('.site-header');
  const navLinks = document.querySelectorAll('.main-nav a');

  const toggleHeaderState = () => {
    if (!header) return;
    const scrolled = window.scrollY > 20;
    header.classList.toggle('scrolled', scrolled);

    navLinks.forEach((link) => {
      const href = link.getAttribute('href');
      if (href && href !== '#' && window.location.pathname.endsWith(href)) {
        link.classList.add('active');
      } else {
        link.classList.remove('active');
      }
    });
  };

  if (header) {
    requestAnimationFrame(() => header.classList.add('ready'));
  }

  window.addEventListener('scroll', toggleHeaderState, { passive: true });
  toggleHeaderState();
});
</script>
@endpush
