const BASE_PATH = new URL('.', import.meta.url).pathname.replace(/\/$/, '');
const STORAGE_KEY = 'nextstep-scholarship-saved';

const scholarships = [
  {
    id: 'turkiye-2025',
    title: 'منحة الحكومة التركية للطلبة الفلسطينيين (Türkiye Scholarships 2025)',
    provider: 'رئاسة شؤون الأتراك في الخارج والجاليات',
    country: 'تركيا',
    location: 'أنقرة وإسطنبول',
    category: 'دولية',
    degree: 'بكالوريوس، ماجستير، دكتوراه',
    field: 'جميع التخصصات',
    deadline: '20 فبراير 2025',
    coverage: 'تمويل كامل',
    match: 96,
    status: 'مفتوحة',
    description: 'فرصة ممولة بالكامل للدراسة في الجامعات التركية، مع دعم أكاديمي ولغوي متكامل للطلبة الفلسطينيين.',
    benefits: ['إعفاء كامل من الرسوم الدراسية', 'راتب شهري وسكن جامعي', 'تذكرة سفر وتأمين صحي', 'سنة لغة تركية مجانية'],
    eligibility: ['الطالب فلسطيني الجنسية', 'معدل لا يقل عن 70% للبكالوريوس و75% للدراسات العليا', 'العمر أقل من 30 عاماً للماجستير'],
    documents: ['جواز سفر ساري', 'كشف علامات مصدّق', 'شهادة آخر مؤهل', 'خطاب الدافع', 'خطابا توصية'],
    steps: ['إنشاء الحساب وتجهيز الملف', 'رفع المستندات والبيانات', 'المقابلة الشخصية', 'إعلان النتائج']
  },
  {
    id: 'chevening',
    title: 'منحة تشيفنينغ للدراسات العليا في بريطانيا (Chevening)',
    provider: 'حكومة المملكة المتحدة',
    country: 'بريطانيا',
    location: 'جامعات المملكة المتحدة',
    category: 'دولية',
    degree: 'ماجستير',
    field: 'تخصصات متنوعة',
    deadline: '5 نوفمبر 2025',
    coverage: 'تمويل كامل',
    match: 91,
    status: 'قريباً',
    description: 'منحة قيادية مرموقة لعام أكاديمي واحد، تبني شبكة عالمية من صانعي التغيير والقادة الفلسطينيين.',
    benefits: ['الرسوم الدراسية كاملة', 'راتب شهري للمعيشة', 'تكاليف السفر والتأشيرة', 'فعاليات شبكة تشيفنينغ'],
    eligibility: ['خبرة عملية لا تقل عن سنتين', 'العودة إلى فلسطين لسنتين بعد المنحة', 'القبول في ثلاثة برامج ماجستير بريطانية'],
    documents: ['السيرة الذاتية', 'خطابا توصية', 'مقالات القيادة والتأثير', 'خطاب القبول الجامعي'],
    steps: ['التقديم الإلكتروني', 'التقييم والمقابلة', 'الحصول على القبول', 'بدء الدراسة']
  },
  {
    id: 'daad',
    title: 'منحة التبادل الأكاديمي الألماني (DAAD Scholarships)',
    provider: 'الهيئة الألمانية للتبادل الأكاديمي',
    country: 'ألمانيا',
    location: 'جامعات ألمانية',
    category: 'دولية',
    degree: 'ماجستير، دكتوراه',
    field: 'الهندسة والعلوم والآداب',
    deadline: '30 سبتمبر 2025',
    coverage: 'دعم جزئي',
    match: 84,
    status: 'مفتوحة',
    description: 'دعم أكاديمي للطلبة والباحثين الفلسطينيين الراغبين في متابعة دراساتهم العليا في ألمانيا.',
    benefits: ['راتب شهري', 'بدل سفر وتأمين', 'دعم بحثي', 'دورات لغة ألمانية'],
    eligibility: ['شهادة جامعية معترف بها', 'خطة بحث واضحة للدكتوراه', 'إجادة اللغة المطلوبة للبرنامج'],
    documents: ['الشهادة وكشف العلامات', 'خطة البحث', 'السيرة الذاتية', 'إثبات اللغة'],
    steps: ['اختيار البرنامج المناسب', 'تجهيز مقترح البحث', 'إرسال الطلب', 'قرار المنحة']
  },
  {
    id: 'fulbright',
    title: 'منحة فولبرايت للطلبة الفلسطينيين (Fulbright Foreign Student Program)',
    provider: 'مؤسسة فولبرايت',
    country: 'الولايات المتحدة',
    location: 'جامعات أمريكية',
    category: 'دولية',
    degree: 'ماجستير',
    field: 'جميع التخصصات عدا الطب',
    deadline: '1 مايو 2025',
    coverage: 'تمويل كامل',
    match: 78,
    status: 'مفتوحة',
    description: 'برنامج تبادل تعليمي دولي يتيح للطلبة الفلسطينيين الدراسة والتعاون الأكاديمي في الولايات المتحدة.',
    benefits: ['تغطية الرسوم والمعيشة', 'تأمين صحي', 'بدل كتب وسفر', 'إرشاد للقبول الجامعي'],
    eligibility: ['درجة بكالوريوس', 'إجادة الإنجليزية', 'خبرة مجتمعية أو مهنية', 'خطة عودة وخدمة المجتمع'],
    documents: ['كشف علامات', 'نتيجة TOEFL أو IELTS', 'مقال شخصي', 'ثلاثة خطابات توصية'],
    steps: ['طلب أولي', 'اختبارات اللغة', 'المقابلة', 'مطابقة الجامعات']
  },
  {
    id: 'birzeit-excellence',
    title: 'منحة التميز الأكاديمي - جامعة بيرزيت',
    provider: 'جامعة بيرزيت',
    country: 'فلسطين',
    location: 'رام الله',
    category: 'محلية',
    degree: 'بكالوريوس',
    field: 'جميع التخصصات',
    deadline: '15 أغسطس 2025',
    coverage: 'إعفاء من الرسوم',
    match: 94,
    status: 'مفتوحة',
    description: 'منحة للطلبة المتفوقين أكاديمياً لمساعدتهم على بدء رحلتهم الجامعية في بيئة تعليمية رائدة.',
    benefits: ['إعفاء يصل إلى 75% من الرسوم', 'إرشاد أكاديمي', 'فرص عمل طلابية'],
    eligibility: ['معدل ثانوية 90% فأعلى', 'القبول في الجامعة', 'الحاجة المالية'],
    documents: ['شهادة الثانوية', 'كشف علامات', 'إثبات دخل الأسرة', 'رسالة شخصية'],
    steps: ['تقديم طلب القبول', 'طلب المنحة', 'رفع الإثباتات', 'قرار لجنة المنح']
  },
  {
    id: 'najah-excellence',
    title: 'منحة التميز للطلبة المتفوقين - جامعة النجاح',
    provider: 'جامعة النجاح الوطنية',
    country: 'فلسطين',
    location: 'نابلس',
    category: 'محلية',
    degree: 'بكالوريوس',
    field: 'التخصصات العلمية والإنسانية',
    deadline: '10 سبتمبر 2025',
    coverage: 'إعفاء جزئي',
    match: 88,
    status: 'مفتوحة',
    description: 'دعم مستمر للطلبة المتفوقين في الضفة الغربية، يربط التفوق الأكاديمي بفرص الاستقرار الجامعي.',
    benefits: ['خصم على الرسوم الدراسية', 'منحة كتب', 'أولوية في السكن الجامعي'],
    eligibility: ['معدل ثانوية 85% فأعلى', 'الالتزام بالحضور', 'إثبات الحاجة المالية'],
    documents: ['شهادة الثانوية', 'صورة الهوية', 'طلب الالتحاق', 'إثبات دخل'],
    steps: ['التسجيل في الجامعة', 'تعبئة نموذج المنحة', 'مراجعة الوثائق', 'القبول النهائي']
  },
  {
    id: 'palestinian-support',
    title: 'منحة دعم الطلبة الفلسطينيين في الجامعات',
    provider: 'صندوق دعم الطالب الفلسطيني',
    country: 'فلسطين',
    location: 'الجامعات الفلسطينية',
    category: 'محلية',
    degree: 'بكالوريوس',
    field: 'جميع التخصصات',
    deadline: '30 أكتوبر 2025',
    coverage: 'دعم مالي',
    match: 82,
    status: 'مفتوحة',
    description: 'مساعدة مالية مرنة للطلبة الذين يواجهون تحديات في تغطية الرسوم أثناء الدراسة الجامعية.',
    benefits: ['مساهمة مباشرة في الرسوم', 'إمكانية التجديد', 'مرونة في مواعيد السداد'],
    eligibility: ['طالب منتظم في جامعة فلسطينية', 'معدل تراكمي 70% فأعلى', 'حاجة مالية مثبتة'],
    documents: ['إفادة طالب', 'كشف العلامات', 'إثبات دخل الأسرة', 'صورة الهوية'],
    steps: ['فتح الطلب', 'إثبات الحالة', 'تقييم الطلب', 'صرف الدعم']
  }
];

const defaultSaved = [
  { scholarshipId: 'turkiye-2025', saved: true, currentStep: 1, progress: 28 },
  { scholarshipId: 'birzeit-excellence', saved: true, currentStep: 2, progress: 54 },
  { scholarshipId: 'chevening', saved: true, currentStep: 0, progress: 10 }
];

let state = {
  saved: loadSaved(),
  mobileMenu: false,
  list: { query: '', field: 'الكل', coverage: 'الكل' }
};

function loadSaved() {
  try {
    const saved = JSON.parse(localStorage.getItem(STORAGE_KEY));
    return Array.isArray(saved) ? saved : structuredClone(defaultSaved);
  } catch {
    return structuredClone(defaultSaved);
  }
}

function saveState() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(state.saved));
}

function icon(name, className = 'icon') {
  const paths = {
    arrow: '<path d="m9 18 6-6-6-6"/><path d="M3 12h12"/>',
    arrowUp: '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
    award: '<circle cx="12" cy="8" r="6"/><path d="m8.5 13.2-1 8.3 4.5-2.5 4.5 2.5-1-8.3"/>',
    bell: '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>',
    book: '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M4 5.5v16"/><path d="M8 7h8"/>',
    bookmark: '<path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/>',
    bookmarkCheck: '<path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/><path d="m9 10 2 2 4-4"/>',
    calendar: '<rect x="3" y="4" width="18" height="17" rx="3"/><path d="M16 2v4M8 2v4M3 9h18"/>',
    check: '<path d="m5 12 4 4L19 6"/>',
    external: '<path d="M14 4h6v6"/><path d="M20 4 11 13"/><path d="M18 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5"/>',
    file: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/>',
    filter: '<path d="M4 5h16M7 12h10M10 19h4"/>',
    graduation: '<path d="m2 10 10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5M22 10v6"/>',
    heart: '<path d="M20.8 8.6c0 5.4-8.8 10.1-8.8 10.1S3.2 14 3.2 8.6A4.6 4.6 0 0 1 12 6.4a4.6 4.6 0 0 1 8.8 2.2Z"/>',
    help: '<circle cx="12" cy="12" r="9"/><path d="M9.7 9a2.4 2.4 0 1 1 4.1 1.7c-1.2 1.1-1.8 1.3-1.8 3M12 17h.01"/>',
    layout: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    map: '<path d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3z"/><path d="M9 3v15M15 6v15"/>',
    menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
    search: '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/>',
    sparkles: '<path d="m12 3-1.2 4.8L6 9l4.8 1.2L12 15l1.2-4.8L18 9l-4.8-1.2z"/><path d="m19 15-.6 2.4L16 18l2.4.6L19 21l.6-2.4L22 18l-2.4-.6z"/>',
    target: '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2"/>',
    timer: '<circle cx="12" cy="13" r="8"/><path d="M12 9v4l3 2M9 2h6"/>',
    trend: '<path d="m3 17 6-6 4 4 8-9"/><path d="M15 6h6v6"/>',
    upload: '<path d="M12 16V4M8 8l4-4 4 4M5 20h14"/>',
    x: '<path d="m6 6 12 12M18 6 6 18"/>',
    chevronLeft: '<path d="m15 18-6-6 6-6"/>',
    chevronRight: '<path d="m9 18 6-6-6-6"/>'
  };
  return `<svg class="${className}" viewBox="0 0 24 24" aria-hidden="true">${paths[name] || paths.award}</svg>`;
}

function esc(value) {
  return String(value).replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
}

function href(path) {
  return `${BASE_PATH}${path === '/' ? '/' : path}`;
}

function currentPath() {
  const path = window.location.pathname;
  return path.startsWith(BASE_PATH) ? path.slice(BASE_PATH.length) || '/' : path || '/';
}

function navigate(path) {
  window.history.pushState({}, '', href(path));
  state.mobileMenu = false;
  render();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function getApplication(id) {
  return state.saved.find(item => item.scholarshipId === id) || { scholarshipId: id, saved: false, currentStep: 0, progress: 0 };
}

function toggleSave(id) {
  const found = state.saved.find(item => item.scholarshipId === id);
  if (found) found.saved = !found.saved;
  else state.saved.push({ scholarshipId: id, saved: true, currentStep: 0, progress: 0 });
  saveState();
  render();
}

function advanceStep(id) {
  const found = state.saved.find(item => item.scholarshipId === id);
  if (!found) {
    state.saved.push({ scholarshipId: id, saved: true, currentStep: 0, progress: 25 });
  } else {
    found.saved = true;
    found.currentStep = Math.min(found.currentStep + 1, 3);
    found.progress = Math.min(100, Math.round(((found.currentStep + 1) / 4) * 100));
  }
  saveState();
  render();
}

function shell(content) {
  const savedCount = state.saved.filter(item => item.saved).length;
  const path = currentPath();
  const nav = [
    ['/','الرئيسية','layout'],
    ['/scholarships/domestic','المنح المحلية','map'],
    ['/scholarships/international','المنح الدولية','graduation'],
    ['/saved','طلباتي المحفوظة','bookmark', savedCount]
  ];
  return `<div class="shell">
    <header class="site-header">
      <div class="header-inner">
        <a class="brand" href="${href('/')}" data-route>
          <span class="brand-mark"><span class="s1"></span><span class="s2"></span><span class="s3"></span><span class="s4"></span><span class="s5"></span></span>
          <span class="brand-text"><span class="brand-name">NextStep <b>AI</b></span><span class="brand-subtitle">خطوتك لمستقبلك الجامعي</span></span>
        </a>
        <nav class="nav">${nav.map(([url, label, iconName, count]) => {
          const active = url === '/' ? path === '/' : path.startsWith(url);
          return `<a class="nav-link ${active ? 'active' : ''}" href="${href(url)}" data-route>${icon(iconName)}${label}${count ? `<span class="nav-count">${count}</span>` : ''}</a>`;
        }).join('')}</nav>
        <div class="header-actions">
          <a class="icon-button" href="${href('/saved')}" data-route aria-label="الإشعارات">${icon('bell')}</a>
          <div class="profile"><span class="avatar">م</span><span><span class="profile-name">محمد أحمد</span><span class="profile-role">طالب جامعي</span></span></div>
          <button class="menu-button" type="button" data-mobile-menu aria-label="القائمة">${icon(state.mobileMenu ? 'x' : 'menu')}</button>
        </div>
      </div>
      <div class="mobile-nav ${state.mobileMenu ? 'open' : ''}">${nav.map(([url, label, iconName, count]) => {
        const active = url === '/' ? path === '/' : path.startsWith(url);
        return `<a class="nav-link ${active ? 'active' : ''}" href="${href(url)}" data-route>${icon(iconName)}${label}${count ? `<span class="nav-count">${count}</span>` : ''}</a>`;
      }).join('')}</div>
    </header>
    <main>${content}</main>
    <footer class="footer"><div class="footer-inner">
      <span class="brand"><span class="brand-mark"><span class="s1"></span><span class="s2"></span><span class="s3"></span><span class="s4"></span><span class="s5"></span></span></span>
      <span>© 2025 NextStep AI · خطوتك لمستقبلك الجامعي</span>
      <span class="footer-links"><span>عن المنصة</span><span>مركز المساعدة</span><span>الخصوصية</span></span>
    </div></footer>
  </div>`;
}

function page(content) {
  return `<div class="page">${content}</div>`;
}

function badge(item) {
  return `<span class="badge">${esc(item.category)}</span><span class="badge ${item.status === 'مفتوحة' ? 'status-open' : 'status-soon'}">${esc(item.status)}</span><span class="match">${item.match}% توافق</span>`;
}

function scholarshipCard(item) {
  const application = getApplication(item.id);
  return `<article class="scholarship-card ${item.category === 'محلية' ? 'local' : ''}">
    <div class="card-top"><div class="provider-wrap"><span class="award-icon">${icon('award')}</span><span><span class="provider">${esc(item.provider)}</span><span class="location">${icon('map')}${esc(item.location)}</span></span></div>
      <button class="save-button ${application.saved ? 'saved' : ''}" type="button" data-save="${item.id}" aria-label="${application.saved ? 'إزالة من المحفوظات' : 'حفظ المنحة'}">${icon(application.saved ? 'bookmarkCheck' : 'bookmark')}</button>
    </div>
    <div class="badges">${badge(item)}</div>
    <a href="${href(`/scholarships/${item.id}`)}" data-route><h3>${esc(item.title)}</h3><p class="description">${esc(item.description)}</p></a>
    <div class="card-meta"><span><small>الدرجة</small><b>${esc(item.degree.split('،')[0])}</b></span><span><small>التغطية</small><b>${esc(item.coverage)}</b></span></div>
    <div class="card-footer"><div class="deadline"><span>${icon('calendar')} آخر موعد</span><b>${esc(item.deadline)}</b></div><a class="full-button" href="${href(`/scholarships/${item.id}`)}" data-route>عرض التفاصيل والتقديم ${icon('arrow')}</a></div>
  </article>`;
}

function homePage() {
  const savedItems = state.saved.filter(item => item.saved).map(app => scholarships.find(item => item.id === app.scholarshipId)).filter(Boolean);
  const recommended = ['birzeit-excellence', 'turkiye-2025', 'chevening', 'najah-excellence'].map(id => scholarships.find(item => item.id === id)).filter(Boolean);
  return page(`
    <section class="hero">
      <div class="hero-copy"><span class="eyebrow">${icon('sparkles')} فرص مناسبة لك، في مكان واحد</span>
        <h1>خطوتك القادمة تبدأ<br><span class="text-gradient">بفرصة تستحقها</span></h1>
        <p>اكتشف المنح التي تناسب رحلتك الأكاديمية، واحفظ تفاصيلها، وتابع طلبك خطوة بخطوة — بدون أن تضيع منك الصورة الكبيرة.</p>
        <div class="button-row"><a class="button button-primary" href="${href('/scholarships/domestic')}" data-route>استكشف المنح ${icon('arrow')}</a><a class="button button-secondary" href="${href('/scholarships/international')}" data-route>الفرص الدولية ${icon('arrowUp')}</a></div>
      </div>
      <div class="hero-orbit"><div class="score">${icon('target')}<small>نسبة توافقك</small><strong class="mono">94.2%</strong></div><span class="orbit-chip top">${icon('graduation')}</span><span class="orbit-chip bottom">${icon('trend')}</span></div>
    </section>
    <section class="gateway-grid">
      <a class="gateway" href="${href('/scholarships/domestic')}" data-route><div class="gateway-content"><div><span class="badge status-open">محدّثة باستمرار</span><h2>منح داخل فلسطين</h2><p>إعفاءات ومساعدات للطلبة في الجامعات الفلسطينية، مصممة لتقريب خطوتك التالية.</p></div><span class="gateway-icon">${icon('map')}</span></div><span class="gateway-link">استكشف المنح المحلية ${icon('arrow')}</span></a>
      <a class="gateway international" href="${href('/scholarships/international')}" data-route><div class="gateway-content"><div><span class="badge">تمويل دولي</span><h2>منح خارج فلسطين</h2><p>فرص عالمية موثوقة للدراسة في أرقى الجامعات، مع إرشادات واضحة لكل خطوة.</p></div><span class="gateway-icon">${icon('graduation')}</span></div><span class="gateway-link">استكشف المنح الدولية ${icon('arrow')}</span></a>
    </section>
    <section><div class="section-heading"><div><div class="heading-accent">${icon('sparkles')} اختيارات تناسبك</div><h2>فرص مقترحة لك</h2></div><a class="link-text" href="${href('/scholarships/domestic')}" data-route>عرض الكل ${icon('arrow')}</a></div><div class="cards-grid">${recommended.map(scholarshipCard).join('')}</div></section>
    <section class="surface" style="margin-top:36px;padding:26px"><div class="section-heading" style="margin:0 0 18px"><div><div class="heading-accent">${icon('trend')} في طريقك إلى الهدف</div><h2>طلباتك المحفوظة</h2></div><a class="link-text" href="${href('/saved')}" data-route>إدارة كل الطلبات ${icon('arrow')}</a></div>
      ${savedItems.length ? `<div class="cards-grid three">${savedItems.slice(0,3).map(item => { const app = getApplication(item.id); return `<div class="saved-card surface"><div class="saved-top"><div><span class="provider">${esc(item.provider)}</span><h2>${esc(item.title)}</h2></div><span class="saved-percent mono">${app.progress}%</span></div><div class="progress-bar"><span style="width:${app.progress}%"></span></div><a class="link-text" style="display:inline-flex;margin-top:13px" href="${href(`/scholarships/${item.id}`)}" data-route>متابعة الطلب ${icon('arrow')}</a></div>`; }).join('')}</div>` : `<div class="empty-state"><p>لم تحفظ أي منحة بعد. ابدأ باستكشاف الفرص المقترحة.</p></div>`}
    </section>`);
}

function listPage(category) {
  const isInternational = category === 'دولية';
  const categoryItems = scholarships.filter(item => item.category === category);
  const fields = [...new Set(categoryItems.map(item => item.field))];
  const query = state.list.query.trim().toLowerCase();
  const items = categoryItems.filter(item => [item.title, item.provider, item.field, item.country].join(' ').toLowerCase().includes(query)).filter(item => state.list.field === 'الكل' || item.field === state.list.field).filter(item => state.list.coverage === 'الكل' || item.coverage === state.list.coverage);
  return page(`
    <section class="list-banner ${isInternational ? 'international' : ''}"><div class="list-banner-content"><div><span class="badge ${isInternational ? '' : 'status-open'}">${isInternational ? 'تمويل دولي' : 'فرص داخل فلسطين'}</span><h1>${isInternational ? 'المنح الدولية للطلبة الفلسطينيين' : 'المنح وإعفاءات الجامعات في فلسطين'}</h1><p>${isInternational ? 'فرص موثوقة للدراسة في الخارج، مرتبة لتجد البرنامج الأنسب لتخصصك وخطتك.' : 'اكتشف فرص الدعم الأكاديمي والمالي الأقرب إليك، مع معلومات واضحة ومواعيد محدثة.'}</p></div><div class="count-box"><span class="count-icon">${icon('award')}</span><span><strong class="mono">${items.length}</strong><small>فرصة متاحة الآن</small></span></div></div></section>
    <section class="filter-box"><div class="filter-row"><label class="search-wrap">${icon('search')}<input class="text-input" type="search" value="${esc(state.list.query)}" placeholder="ابحث باسم المنحة، الجهة أو الدولة..." data-filter-query></label><label class="select-wrap"><select class="select" data-filter-field><option value="الكل">كل التخصصات</option>${fields.map(field => `<option ${state.list.field === field ? 'selected' : ''} value="${esc(field)}">${esc(field)}</option>`).join('')}</select>${icon('filter')}</label><label class="select-wrap"><select class="select" data-filter-coverage><option value="الكل">كل أنواع التغطية</option>${['تمويل كامل','إعفاء من الرسوم','إعفاء جزئي','دعم جزئي','دعم مالي'].map(value => `<option ${state.list.coverage === value ? 'selected' : ''} value="${value}">${value}</option>`).join('')}</select>${icon('filter')}</label></div><div class="filter-meta"><span>عرض <b>${items.length}</b> منحة</span><span>${icon('help')} يتم تحديث الفرص دورياً</span></div></section>
    <div class="section-heading"><div><h2>الفرص المتاحة للتقديم</h2><p>معلومات مرتبة لتتخذ قرارك بثقة</p></div></div>
    ${items.length ? `<div class="cards-grid three">${items.map(scholarshipCard).join('')}</div>` : `<div class="empty-state"><span class="empty-icon">${icon('search')}</span><h3>لم نعثر على منحة بهذا الوصف</h3><p>جرّب كلمة بحث مختلفة أو أزل بعض الفلاتر.</p><button class="button button-primary" type="button" data-reset>إزالة الفلاتر</button></div>`}`);
}

function tracker(item, application) {
  const progressWidth = `${Math.max(0, Math.min(100, (application.currentStep / 3) * 100))}%`;
  return `<section class="surface detail-section"><div class="tracker-head"><div><h2>مسار التقديم</h2><p>تابع كل خطوة، وارجع متى احتجت</p></div><span class="progress-percent mono">${application.progress}%</span></div><div class="steps"><span class="steps-progress" style="width:${progressWidth}"></span>${item.steps.map((step, index) => `<div class="step ${index < application.currentStep ? 'done' : ''} ${index === application.currentStep ? 'current' : ''}"><span class="step-circle">${index < application.currentStep ? icon('check') : index + 1}</span><span>${esc(step)}</span></div>`).join('')}</div><button class="tracker-button" type="button" data-advance="${item.id}" ${application.currentStep >= 3 ? 'disabled' : ''}>${application.currentStep >= 3 ? 'اكتملت جميع الخطوات' : 'تحديد الخطوة الحالية كمكتملة'} ${icon('check')}</button></section>`;
}

function infoBox(title, items, tone, iconName) {
  return `<section class="surface info-box ${tone === 'blue' ? 'blue' : ''}"><div class="info-heading ${tone === 'blue' ? 'blue' : ''}"><span class="info-icon">${icon(iconName)}</span><h2>${title}</h2></div><ul>${items.map(item => `<li>${icon('check')}${esc(item)}</li>`).join('')}</ul></section>`;
}

function detailPage(id) {
  const item = scholarships.find(entry => entry.id === id);
  if (!item) return page(`<div class="empty-state"><span class="empty-icon">${icon('search')}</span><h3>لم نعثر على هذه المنحة</h3><a class="button button-primary" href="${href('/scholarships/domestic')}" data-route>العودة إلى المنح</a></div>`);
  const application = getApplication(item.id);
  const back = item.category === 'دولية' ? '/scholarships/international' : '/scholarships/domestic';
  return page(`<a class="breadcrumb" href="${href(back)}" data-route>${icon('chevronRight')} العودة إلى قائمة المنح</a><div class="detail-layout"><div>
    <section class="surface detail-card"><div class="detail-head"><div class="detail-title-wrap"><span class="detail-icon">${icon('graduation')}</span><div><div class="badges">${badge(item)}</div><h1>${esc(item.title)}</h1><p>${esc(item.provider)} · ${esc(item.location)}</p></div></div><button class="save-detail ${application.saved ? 'saved' : ''}" type="button" data-save="${item.id}">${icon(application.saved ? 'bookmarkCheck' : 'bookmark')}${application.saved ? 'محفوظة' : 'حفظ المنحة'}</button></div><p class="detail-description">${esc(item.description)}</p><div class="stats-grid"><div class="stat"><span class="stat-icon blue">${icon('calendar')}</span><span><small>آخر موعد للتقديم</small><strong>${esc(item.deadline)}</strong></span></div><div class="stat"><span class="stat-icon teal">${icon('award')}</span><span><small>نسبة توافقك</small><strong>${item.match}%</strong></span></div><div class="stat"><span class="stat-icon navy">${icon('book')}</span><span><small>الدرجة العلمية</small><strong>${esc(item.degree.split('،')[0])}</strong></span></div></div><div class="tag-row">${[item.country, item.field, item.coverage].map(tag => `<span class="tag">${esc(tag)}</span>`).join('')}</div></section>
    ${tracker(item, application)}<div class="info-grid">${infoBox('ماذا تغطي المنحة؟', item.benefits, 'teal', 'heart')}${infoBox('شروط الأهلية', item.eligibility, 'blue', 'file')}</div>
    <section class="surface detail-section docs"><div class="docs-head"><div><h2>الوثائق المطلوبة</h2><p>حضّر هذه الملفات قبل بدء الطلب</p></div>${icon('file')}</div><div class="docs-list">${item.documents.map((doc, index) => `<div class="doc"><span class="doc-number">${String(index + 1).padStart(2, '0')}</span>${esc(doc)}<span class="upload">${icon('upload')}</span></div>`).join('')}</div></section>
  </div><aside class="sidebar"><section class="apply-card"><div class="apply-top"><span>ابدأ الآن</span>${icon('timer')}</div><h2>جاهز لاتخاذ خطوتك التالية؟</h2><p>انتقل إلى صفحة الجهة الرسمية وابدأ طلبك بثقة.</p><a class="button button-primary" href="https://www.studyin.gov.tr/" target="_blank" rel="noopener noreferrer">الانتقال إلى التقديم ${icon('external')}</a><div class="external-note">${icon('help')} ستفتح صفحة خارجية آمنة</div></section><section class="surface reminder"><div class="reminder-head"><span class="reminder-icon">${icon('calendar')}</span>تذكير بالموعد</div><p>الموعد النهائي للتقديم هو <b>${esc(item.deadline)}</b>. احفظ المنحة ليبقى الموعد أمامك.</p><button type="button" data-save="${item.id}">${application.saved ? 'تم الحفظ في طلباتك' : 'حفظ وتفعيل التذكير'}</button></section></aside></div>`);
}

function savedPage() {
  const savedItems = state.saved.filter(entry => entry.saved).map(app => ({ app, item: scholarships.find(item => item.id === app.scholarshipId) })).filter(entry => entry.item);
  const completed = savedItems.filter(({ app }) => app.progress >= 100).length;
  const active = savedItems.filter(({ app }) => app.progress > 0 && app.progress < 100).length;
  return page(`<div class="page-intro"><div><span class="eyebrow">مساحتك الشخصية</span><h1>المنح المحفوظة وطلباتك</h1><p>كل فرصة لفتت انتباهك، مع آخر خطوة وصلت إليها.</p></div><span class="saved-pill">${icon('bookmark')} ${savedItems.length} محفوظة</span></div><div class="stats-row"><div class="stat"><span class="stat-icon blue">${icon('bookmark')}</span><span><small>المنح المحفوظة</small><strong>${savedItems.length}</strong></span></div><div class="stat"><span class="stat-icon teal">${icon('trend')}</span><span><small>طلبات قيد المتابعة</small><strong>${active}</strong></span></div><div class="stat"><span class="stat-icon navy">${icon('check')}</span><span><small>طلبات مكتملة</small><strong>${completed}</strong></span></div></div>${savedItems.length ? `<div class="saved-grid">${savedItems.map(({ app, item }) => `<section class="surface saved-card"><div class="saved-top"><div class="saved-title"><span class="saved-award">${icon('award')}</span><div><span class="provider">${esc(item.provider)}</span><h2>${esc(item.title)}</h2></div></div><span class="saved-percent mono">${app.progress}%</span></div><div class="progress-bar"><span style="width:${app.progress}%"></span></div><div class="saved-meta"><span>الخطوة ${app.currentStep + 1} من 4</span><span>${icon('calendar')} ${esc(item.deadline)}</span></div><div class="saved-actions"><a class="button button-primary" href="${href(`/scholarships/${item.id}`)}" data-route>متابعة الطلب ${icon('arrow')}</a><a class="square-button" href="${href(`/scholarships/${item.id}`)}" data-route aria-label="التفاصيل">${icon('chevronLeft')}</a></div></section>`).join('')}</div>` : `<div class="empty-state"><span class="empty-icon">${icon('bookmark')}</span><h3>لم تحفظ أي منحة بعد</h3><p>احفظ الفرص التي تهمك لتظهر هنا وتتابعها بسهولة.</p><a class="button button-primary" href="${href('/')}" data-route>استكشف الفرص</a></div>`}`);
}

function render() {
  const path = currentPath();
  let content;
  if (path === '/') content = homePage();
  else if (path === '/saved') content = savedPage();
  else if (path === '/scholarships/domestic') content = listPage('محلية');
  else if (path === '/scholarships/international') content = listPage('دولية');
  else if (path.startsWith('/scholarships/')) content = detailPage(path.split('/').filter(Boolean)[1]);
  else content = page(`<div class="empty-state"><h3>الصفحة غير موجودة</h3><a class="button button-primary" href="${href('/')}" data-route>العودة للرئيسية</a></div>`);
  document.querySelector('#app').innerHTML = shell(content);
  document.title = path.startsWith('/scholarships/') && path.split('/').length > 2 ? `${scholarships.find(item => item.id === path.split('/')[2])?.title || 'تفاصيل المنحة'} — NextStep` : 'NextStep Scholarship Portal';
  wire();
}

function wire() {
  document.querySelectorAll('[data-route]').forEach(link => link.addEventListener('click', event => {
    const url = new URL(link.href);
    if (url.origin === window.location.origin) {
      event.preventDefault();
      navigate(url.pathname.slice(BASE_PATH.length) || '/');
    }
  }));
  document.querySelector('[data-mobile-menu]')?.addEventListener('click', () => { state.mobileMenu = !state.mobileMenu; render(); });
  document.querySelectorAll('[data-save]').forEach(button => button.addEventListener('click', () => toggleSave(button.dataset.save)));
  document.querySelectorAll('[data-advance]').forEach(button => button.addEventListener('click', () => advanceStep(button.dataset.advance)));
  document.querySelector('[data-reset]')?.addEventListener('click', () => { state.list = { query: '', field: 'الكل', coverage: 'الكل' }; render(); });
  document.querySelector('[data-filter-query]')?.addEventListener('input', event => { state.list.query = event.target.value; render(); const input = document.querySelector('[data-filter-query]'); input?.focus(); input?.setSelectionRange(input.value.length, input.value.length); });
  document.querySelector('[data-filter-field]')?.addEventListener('change', event => { state.list.field = event.target.value; render(); });
  document.querySelector('[data-filter-coverage]')?.addEventListener('change', event => { state.list.coverage = event.target.value; render(); });
}

window.addEventListener('popstate', render);
render();