<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
    <title>NextStep AI — بوابة المنح الدراسية ومستقبلك الجامعي</title>
    <meta name="description" content="NextStep AI — بوابة ذكية تساعد الطلاب على اكتشاف المنح الدراسية المحلية والدولية الأنسب لهم ومتابعة طلبات التقديم خطوة بخطوة." />
    <meta name="robots" content="index, follow" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}" />
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="{{ asset('css/scholarships.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/header.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/header-dashboard-account.css') }}" />
  </head>
  <body style="padding-top: 80px;">
    <script src="{{ asset('js/header-dashboard.js') }}"></script>

    <div class="shell">
      <div class="portal-subnav-wrap">
        <div class="portal-subnav-title">
          <h2>بوابة المنح الدراسية</h2>
          <span class="badge status-open">NextStep Scholarships</span>
        </div>

        <nav class="portal-subnav">
          <a class="portal-nav-link active" href="#home" data-nav="home">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            <span>الرئيسية</span>
          </a>
          <a class="portal-nav-link" href="#domestic" data-nav="domestic">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3z"/><path d="M9 3v15M15 6v15"/></svg>
            <span>المنح المحلية</span>
          </a>
          <a class="portal-nav-link" href="#international" data-nav="international">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m2 10 10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5M22 10v6"/></svg>
            <span>المنح الدولية</span>
          </a>
          <a class="portal-nav-link" href="#saved" data-nav="saved">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/></svg>
            <span>طلباتي المحفوظة</span>
            <span class="portal-nav-count" id="header-saved-count">0</span>
          </a>
        </nav>
      </div>

      <main>
        <div id="view-home" class="page page-view active">
          <section class="hero dot-pattern-bg">
            <div class="hero-copy">
              <span class="eyebrow">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3-1.2 4.8L6 9l4.8 1.2L12 15l1.2-4.8L18 9l-4.8-1.2z"/><path d="m19 15-.6 2.4L16 18l2.4.6L19 21l.6-2.4L22 18l-2.4-.6z"/></svg>
                فرص مناسبة لك، في مكان واحد
              </span>
              <h1>خطوتك القادمة تبدأ<br><span class="text-gradient">بفرصة تستحقها</span></h1>
              <p>اكتشف المنح التي تناسب رحلتك الأكاديمية، واحفظ تفاصيلها، وتابع طلبك خطوة بخطوة — بدون أن تضيع منك الصورة الكبيرة.</p>
              
              <div class="button-row">
                <a class="button button-primary" href="#domestic" data-route="domestic">
                  استكشف المنح
                  <svg class="icon icon-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </a>
                <a class="button button-secondary" href="#international" data-route="international">
                  الفرص الدولية
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m2 10 10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5M22 10v6"/></svg>
                </a>
              </div>
            </div>
          </section>

          <section class="brand-pillars">
            <div class="pillar-card">
              <div class="pillar-icon smart">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 1v2M12 21v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M1 12h2M21 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/></svg>
              </div>
              <div class="pillar-text">
                <h3>ذكي</h3>
                <p>خوارزميات توفيق دقيقة للمنح بناءً على مسارك</p>
              </div>
            </div>

            <div class="pillar-card">
              <div class="pillar-icon trusted">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
              </div>
              <div class="pillar-text">
                <h3>موثوق</h3>
                <p>فرص رسمية ومعتمدة للجامعات المحلية والعالمية</p>
              </div>
            </div>

            <div class="pillar-card">
              <div class="pillar-icon inspiring">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6M10 22h4"/></svg>
              </div>
              <div class="pillar-text">
                <h3>ملهم</h3>
                <p>دعم مسارك الأكاديمي والمهني نحو طموحك</p>
              </div>
            </div>

            <div class="pillar-card">
              <div class="pillar-icon futuristic">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 4.24 4.24M14.83 9.17l4.24-4.24M14.83 14.83l4.24 4.24M9.17 14.83l-4.24 4.24"/><circle cx="12" cy="12" r="2"/></svg>
              </div>
              <div class="pillar-text">
                <h3>مستقبلي</h3>
                <p>ربط التخصصات والمنح بمتطلبات سوق العمل القادم</p>
              </div>
            </div>
          </section>

          <section class="gateway-grid">
            <a class="gateway" href="#domestic" data-route="domestic">
              <div class="gateway-content">
                <div>
                  <span class="badge status-open">محدّثة باستمرار</span>
                  <h2>منح داخل فلسطين</h2>
                  <p>إعفاءات ومساعدات للطلبة في الجامعات الفلسطينية، مصممة لتقريب خطوتك التالية.</p>
                </div>
                <span class="gateway-icon">
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3z"/><path d="M9 3v15M15 6v15"/></svg>
                </span>
              </div>
              <span class="gateway-link">
                استكشف المنح المحلية
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
              </span>
            </a>

            <a class="gateway international" href="#international" data-route="international">
              <div class="gateway-content">
                <div>
                  <span class="badge">تمويل دولي</span>
                  <h2>منح خارج فلسطين</h2>
                  <p>فرص عالمية موثوقة للدراسة في أرقى الجامعات، مع إرشادات واضحة لكل خطوة.</p>
                </div>
                <span class="gateway-icon">
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m2 10 10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5M22 10v6"/></svg>
                </span>
              </div>
              <span class="gateway-link">
                استكشف المنح الدولية
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
              </span>
            </a>
          </section>

          <section class="ai-guide-banner surface">
            <div class="ai-guide-content">
              <div class="ai-guide-icon-box">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" style="width:32px;height:32px">
                  <rect x="3" y="11" width="18" height="10" rx="3"/>
                  <circle cx="12" cy="5" r="2"/>
                  <path d="M12 7v4"/>
                  <circle cx="8" cy="15" r="1" fill="currentColor"/>
                  <circle cx="16" cy="15" r="1" fill="currentColor"/>
                  <path d="M9 18h6"/>
                </svg>
              </div>
              <div class="ai-guide-text">
                <span class="ai-badge">
                  <svg class="icon" viewBox="0 0 24 24" style="width:13px;height:13px"><path d="M13 2L3 14h7v8l10-12h-7z"/></svg>
                  بواسطة الذكاء الاصطناعي
                </span>
                <h2>إرشاد ذكي وتوجيه مخصص</h2>
                <p>احصل على إجابات دقيقة وتوصيات لمنحتك الأنسب من البوت الذكي المبني على تقنيات الذكاء الاصطناعي لمساعدتك في كل خطوة.</p>
              </div>
            </div>
            <button class="button button-primary" type="button" id="btn-open-ai-advisor">
              ابدأ الإرشاد الذكي
              <svg class="icon icon-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </button>
          </section>

          <section>
            <div class="section-heading">
              <div>
                <div class="heading-accent">
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3-1.2 4.8L6 9l4.8 1.2L12 15l1.2-4.8L18 9l-4.8-1.2z"/><path d="m19 15-.6 2.4L16 18l2.4.6L19 21l.6-2.4L22 18l-2.4-.6z"/></svg>
                  اختيارات تناسبك
                </div>
                <h2>فرص مقترحة لك</h2>
              </div>
              <a class="link-text" href="#domestic" data-route="domestic">
                عرض الكل
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
              </a>
            </div>
            <div class="cards-grid" id="home-recommended-grid">
            </div>
          </section>

          <section class="surface" style="margin-top:40px;padding:30px">
            <div class="section-heading" style="margin:0 0 20px">
              <div>
                <div class="heading-accent">
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 17 6-6 4 4 8-9"/><path d="M15 6h6v6"/></svg>
                  في طريقك إلى الهدف
                </div>
                <h2>طلباتك المحفوظة</h2>
              </div>
              <a class="link-text" href="#saved" data-route="saved">
                إدارة كل الطلبات
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
              </a>
            </div>
            <div class="cards-grid three" id="home-saved-preview-grid">
            </div>
            <div class="empty-state is-hidden" id="home-saved-empty">
              <p>لم تحفظ أي منحة بعد. ابدأ باستكشاف الفرص المقترحة.</p>
            </div>
          </section>
        </div>

        <div id="view-list" class="page page-view">
          <section class="list-banner" id="list-banner">
            <div class="list-banner-content">
              <div>
                <span class="badge status-open" id="list-badge">فرص داخل فلسطين</span>
                <h1 id="list-title">المنح وإعفاءات الجامعات في فلسطين</h1>
                <p id="list-desc">اكتشف فرص الدعم الأكاديمي والمالي الأقرب إليك، مع معلومات واضحة ومواعيد محدثة.</p>
              </div>
              <div class="count-box">
                <span class="count-icon">
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.5 13.2-1 8.3 4.5-2.5 4.5 2.5-1-8.3"/></svg>
                </span>
                <span>
                  <strong class="mono" id="list-count">0</strong>
                  <small>فرصة متاحة الآن</small>
                </span>
              </div>
            </div>
          </section>

          <section class="filter-box">
            <div class="filter-row">
              <label class="search-wrap">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                <input class="text-input" type="search" id="filter-query" placeholder="ابحث باسم المنحة، الجهة أو الدولة..." autocomplete="off">
              </label>
              <label class="select-wrap">
                <select class="select" id="filter-field">
                  <option value="الكل">كل التخصصات</option>
                  <option value="جميع التخصصات">جميع التخصصات</option>
                  <option value="تخصصات متنوعة">تخصصات متنوعة</option>
                  <option value="الهندسة والعلوم والآداب">الهندسة والعلوم والآداب</option>
                  <option value="جميع التخصصات عدا الطب">جميع التخصصات عدا الطب</option>
                  <option value="التخصصات العلمية والإنسانية">التخصصات العلمية والإنسانية</option>
                </select>
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              </label>
              <label class="select-wrap">
                <select class="select" id="filter-coverage">
                  <option value="الكل">كل أنواع التغطية</option>
                  <option value="تمويل كامل">تمويل كامل</option>
                  <option value="إعفاء من الرسوم">إعفاء من الرسوم</option>
                  <option value="إعفاء جزئي">إعفاء جزئي</option>
                  <option value="دعم جزئي">دعم جزئي</option>
                  <option value="دعم مالي">دعم مالي</option>
                </select>
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              </label>
            </div>
            <div class="filter-meta">
              <span>عرض <b id="filtered-count">0</b> منحة مطابقة</span>
              <span>
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.4 2.4 0 1 1 4.1 1.7c-1.2 1.1-1.8 1.3-1.8 3M12 17h.01"/></svg>
                يتم تحديث الفرص دورياً بالتوافق مع متطلبات القبول
              </span>
            </div>
          </section>

          <div class="section-heading">
            <div>
              <h2>الفرص المتاحة للتقديم</h2>
              <p>معلومات مرتبة لتتخذ قرارك بثقة ووضوح</p>
            </div>
          </div>

          <div class="cards-grid three" id="scholarships-list-grid"></div>

          <div class="empty-state is-hidden" id="list-empty-state">
            <span class="empty-icon">
              <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
            </span>
            <h3>لم نعثر على منحة مطابقة للبحث</h3>
            <p>جرّب استخدام كلمات بحث عامة أو تغيير خيارات التصفية.</p>
            <button class="button button-primary" type="button" id="btn-reset-filters">إعادة ضبط الفلاتر</button>
          </div>
        </div>

        <div id="view-detail" class="page page-view">
          <a class="breadcrumb" href="#domestic" id="detail-back-link">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            العودة إلى قائمة المنح
          </a>

          <div class="detail-layout">
            <div>
              <section class="surface detail-card">
                <div class="detail-head">
                  <div class="detail-title-wrap">
                    <span class="detail-icon">
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m2 10 10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5M22 10v6"/></svg>
                    </span>
                    <div>
                      <div class="badges" id="detail-badges">
                        <span class="badge" id="detail-badge-cat">دولية</span>
                        <span class="badge status-open" id="detail-badge-status">مفتوحة</span>
                        <span id="detail-match-container"></span>
                      </div>
                      <h1 id="detail-title">عنوان المنحة</h1>
                      <p id="detail-provider-location">الجهة المانحة · الموقع</p>
                    </div>
                  </div>
                  <button class="save-detail" type="button" id="detail-save-btn" data-save="">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/></svg>
                    <span id="detail-save-text">حفظ المنحة</span>
                  </button>
                </div>

                <p class="detail-description" id="detail-description">تفاصيل المنحة وصف كامل...</p>

                <div class="stats-grid">
                  <div class="stat">
                    <span class="stat-icon blue">
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M16 2v4M8 2v4M3 9h18"/></svg>
                    </span>
                    <span>
                      <small>آخر موعد للتقديم</small>
                      <strong id="detail-deadline">20 فبراير 2025</strong>
                    </span>
                  </div>
                  <div class="stat">
                    <span class="stat-icon teal">
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.5 13.2-1 8.3 4.5-2.5 4.5 2.5-1-8.3"/></svg>
                    </span>
                    <span>
                      <small>نسبة التوافق الذكي</small>
                      <strong id="detail-match-percent">96%</strong>
                    </span>
                  </div>
                  <div class="stat">
                    <span class="stat-icon navy">
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16"/><path d="M8 7h8"/></svg>
                    </span>
                    <span>
                      <small>الدرجة العلمية</small>
                      <strong id="detail-degree">بكالوريوس</strong>
                    </span>
                  </div>
                </div>

                <div class="tag-row" id="detail-tags">
                </div>
              </section>

              <section class="surface detail-section">
                <div class="tracker-head">
                  <div>
                    <h2>مسار التقديم</h2>
                    <p>تابع كل خطوة، وارجع متى احتجت</p>
                  </div>
                  <span class="progress-percent mono" id="detail-tracker-percent">0%</span>
                </div>
                <div class="steps">
                  <span class="steps-progress" id="detail-steps-progress" style="width: 0%;"></span>
                  <div class="step" id="step-0">
                    <span class="step-circle" id="step-circle-0">1</span>
                    <span id="step-label-0">إنشاء الحساب وتجهيز الملف</span>
                  </div>
                  <div class="step" id="step-1">
                    <span class="step-circle" id="step-circle-1">2</span>
                    <span id="step-label-1">رفع المستندات والبيانات</span>
                  </div>
                  <div class="step" id="step-2">
                    <span class="step-circle" id="step-circle-2">3</span>
                    <span id="step-label-2">المقابلة الشخصية</span>
                  </div>
                  <div class="step" id="step-3">
                    <span class="step-circle" id="step-circle-3">4</span>
                    <span id="step-label-3">إعلان النتائج</span>
                  </div>
                </div>
                <button class="tracker-button" type="button" id="detail-advance-btn" data-advance="">
                  تحديد الخطوة الحالية كمكتملة
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                </button>
              </section>

              <div class="info-grid">
                <section class="surface info-box">
                  <div class="info-heading">
                    <span class="info-icon">
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.6c0 5.4-8.8 10.1-8.8 10.1S3.2 14 3.2 8.6A4.6 4.6 0 0 1 12 6.4a4.6 4.6 0 0 1 8.8 2.2Z"/></svg>
                    </span>
                    <h2>ماذا تغطي المنحة؟</h2>
                  </div>
                  <ul id="detail-benefits-list"></ul>
                </section>

                <section class="surface info-box blue">
                  <div class="info-heading blue">
                    <span class="info-icon">
                      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>
                    </span>
                    <h2>شروط الأهلية</h2>
                  </div>
                  <ul id="detail-eligibility-list"></ul>
                </section>
              </div>

              <section class="surface detail-section docs">
                <div class="docs-head">
                  <div>
                    <h2>الوثائق المطلوبة</h2>
                    <p>حضّر هذه الملفات قبل بدء الطلب</p>
                  </div>
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>
                </div>
                <div class="docs-list" id="detail-docs-list"></div>
              </section>
            </div>

            <aside class="sidebar">
              <section class="apply-card">
                <div class="apply-top">
                  <span>ابدأ الآن</span>
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l3 2M9 2h6"/></svg>
                </div>
                <h2>جاهز لاتخاذ خطوتك التالية؟</h2>
                <p>انتقل إلى صفحة الجهة الرسمية وابدأ طلبك بكل ثقة ووضوح.</p>
                <a class="button button-primary" id="detail-apply-link" href="#" target="_blank" rel="noopener noreferrer">
                  الانتقال إلى التقديم
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6"/><path d="M20 4 11 13"/><path d="M18 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5"/></svg>
                </a>
                <div class="external-note">
                  <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.4 2.4 0 1 1 4.1 1.7c-1.2 1.1-1.8 1.3-1.8 3M12 17h.01"/></svg>
                  ستفتح صفحة خارجية آمنة
                </div>
              </section>

              <section class="surface reminder">
                <div class="reminder-head">
                  <span class="reminder-icon">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M16 2v4M8 2v4M3 9h18"/></svg>
                  </span>
                  تذكير بالموعد
                </div>
                <p>الموعد النهائي للتقديم هو <b id="detail-reminder-deadline">20 فبراير 2025</b>. احفظ المنحة ليبقى الموعد أمامك.</p>
                <button type="button" id="detail-reminder-btn" data-save="">حفظ وتفعيل التذكير</button>
              </section>
            </aside>
          </div>
        </div>

        <div id="view-saved" class="page page-view">
          <div class="page-intro">
            <div>
              <span class="eyebrow">مساحتك الشخصية</span>
              <h1>المنح المحفوظة وطلباتك</h1>
              <p>كل فرصة لفتت انتباهك، مع آخر خطوة وصلت إليها لتواصل بسهولة.</p>
            </div>
            <span class="saved-pill">
              <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/></svg>
              <span id="saved-pill-count">0 محفوظة</span>
            </span>
          </div>

          <div class="stats-row">
            <div class="stat">
              <span class="stat-icon blue">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/></svg>
              </span>
              <span>
                <small>المنح المحفوظة</small>
                <strong id="stats-saved-count">0</strong>
              </span>
            </div>
            <div class="stat">
              <span class="stat-icon teal">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 17 6-6 4 4 8-9"/><path d="M15 6h6v6"/></svg>
              </span>
              <span>
                <small>طلبات قيد المتابعة</small>
                <strong id="stats-active-count">0</strong>
              </span>
            </div>
            <div class="stat">
              <span class="stat-icon navy">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
              </span>
              <span>
                <small>طلبات مكتملة</small>
                <strong id="stats-completed-count">0</strong>
              </span>
            </div>
          </div>

          <div class="saved-grid" id="saved-cards-grid"></div>

          <div class="empty-state is-hidden" id="saved-empty-state">
            <span class="empty-icon">
              <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/></svg>
            </span>
            <h3>لم تحفظ أي منحة بعد</h3>
            <p>احفظ الفرص التي تهمك لتظهر هنا وتتابعها بسهولة.</p>
            <a class="button button-primary" href="#domestic" data-route="domestic">استكشف الفرص الآن</a>
          </div>
        </div>
      </main>

      <div class="ai-advisor-drawer" id="ai-advisor-drawer">
        <div class="drawer-head">
          <div class="drawer-title-wrap">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" style="width:20px;height:20px;color:var(--cyan)">
              <rect x="3" y="11" width="18" height="10" rx="3"/>
              <circle cx="12" cy="5" r="2"/>
              <path d="M12 7v4"/>
              <circle cx="8" cy="15" r="1" fill="currentColor"/>
              <circle cx="16" cy="15" r="1" fill="currentColor"/>
              <path d="M9 18h6"/>
            </svg>
            <div>
              <h4>المرشد الذكي</h4>
              <p>NextStep AI Assistant</p>
            </div>
          </div>
          <button class="drawer-close" type="button" id="btn-close-ai-drawer" aria-label="إغلاق">
            <svg class="icon" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>

        <div class="drawer-body">
          <div class="chat-bubble-ai">
            مرحباً بك! أنا <b>المرشد الأكاديمي الذكي</b> في NextStep AI. أستطيع مساعدتك في اختيار المنحة الأنسب لمعدلك وتخصصك ومتابعة متطلبات القبول بدقة.
          </div>

          <div class="quick-prompts">
            <p style="font-size:11px;color:var(--gray);font-weight:700">أسئلة شائعة وسريعة:</p>
            <button class="prompt-chip" type="button" data-prompt="ما هي شروط القبول في المنحة التركية 2025؟">
              ما هي شروط القبول في المنحة التركية 2025؟
            </button>
            <button class="prompt-chip" type="button" data-prompt="أبحث عن منحة ممولة بالكامل لتخصص الهندسة">
              أبحث عن منحة ممولة بالكامل لتخصص الهندسة
            </button>
            <button class="prompt-chip" type="button" data-prompt="ما هي مواعيد إعفاءات الجامعات في فلسطين؟">
              ما هي مواعيد إعفاءات الجامعات في فلسطين؟
            </button>
          </div>
        </div>

        <div class="drawer-footer">
          <a class="button button-primary" href="{{ route('pages.quiz') ?? '#' }}">
            محادثة كاملة مع المرشد الذكي
            <svg class="icon" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
          </a>
        </div>
      </div>
    </div>

    <script src="{{ asset('js/scholarships.js') }}"></script>
  </body>
</html>


