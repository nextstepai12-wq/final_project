/**
 * NextStep AI — بوابة المنح الدراسية ومستقبلك الجامعي
 * منطق الجافاسكريبت النقي وفق نظام الهوية البصرية الرسمية
 */

const STORAGE_KEY = 'nextstep-scholarship-saved';

// قاعدة بيانات المنح الدراسية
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
    description: 'فرصة ممولة بالكامل للدراسة في أرقى الجامعات التركية، مع دعم أكاديمي ولغوي متكامل للطلبة الفلسطينيين.',
    benefits: ['إعفاء كامل من الرسوم الدراسية', 'راتب شهري وسكن جامعي مجاني', 'تذكرة سفر ذهاباً وإياباً وتأمين صحي', 'سنة تحضيرية لدراسة اللغة التركية'],
    eligibility: ['أن يكون المتقدم فلسطيني الجنسية', 'معدل لا يقل عن 70% للبكالوريوس و75% للدراسات العليا', 'العمر أقل من 21 عاماً للبكالوريوس و30 عاماً للماجستير'],
    documents: ['جواز سفر ساري المفعول', 'كشف علامات وشهادة مصدقة', 'خطاب النوايا والدافع الأكاديمي', 'خطابا توصية من أساتذة معتمدين'],
    steps: ['إنشاء الحساب وتجهيز الملف', 'رفع المستندات والبيانات', 'المقابلة الشخصية', 'إعلان النتائج النهائية'],
    applyUrl: 'https://www.turkiyeburslari.gov.tr/'
  },
  {
    id: 'birzeit-excellence',
    title: 'منحة التميز الأكاديمي — جامعة بيرزيت',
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
    description: 'منحة مخصصة للطلبة المتفوقين في الثانوية العامة لمساعدتهم على بدء رحلتهم في بيئة أكاديمية رائدة.',
    benefits: ['إعفاء دراسي بنسبة تصل إلى 75% من الأقساط', 'متابعة وإرشاد أكاديمي مخصص', 'أولوية في برامج العمل والتدريب الطلابي'],
    eligibility: ['معدل ثانوية عامة 90% فأعلى', 'الحصول على قبول رسمي في الجامعة', 'الالتزام بالمعدل التراكمي الجامعي المطلوب'],
    documents: ['مصدقة الثانوية العامة وكشف العلامات', 'صورة عن الهوية الشخصية', 'إثبات الحالة الاقتصادية والاجتماعية', 'رسالة دافع شخصية'],
    steps: ['تقديم طلب القبول الجامعي', 'تعبئة نموذج منحة التميز', 'مراجعة وتدقيق الوثائق', 'إعلان المستفيدين من المنحة'],
    applyUrl: 'https://www.birzeit.edu/'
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
    description: 'برنامج قيادي مرموق لعام دراسي واحد، يهدف لبناء شبكة عالمية من القادة وصناع التغيير الفلسطينيين.',
    benefits: ['تغطية الرسوم الدراسية للماجستير كاملة', 'راتب معيشة شهري طوال فترة الدراسة', 'تذاكر السفر وتكاليف التأشيرة البريطانية', 'فرص حضور فعاليات شبكة القيادات العالمية'],
    eligibility: ['خبرة مهنية أو تطوعية لا تقل عن عامين', 'الالتزام بالعودة لفلسطين لمدة عامين بعد التخرج', 'الحصول على قبول غير مشروط في أحد برامج الماجستير'],
    documents: ['السيرة الذاتية المفصلة', 'خطابا توصية مهنيان أو أكاديميان', 'أربع مقالات قيادية وأكاديمية محددة', 'الشهادات الجامعية وكشوف العلامات'],
    steps: ['التقديم الإلكتروني المبدئي', 'مراجعة الطلبات والترشيح للمقابلة', 'إجراء المقابلة بالسفارة البريطانية', 'صدور القبول النهائي والسفر'],
    applyUrl: 'https://www.chevening.org/'
  },
  {
    id: 'najah-excellence',
    title: 'منحة التميز للطلبة المتفوقين — جامعة النجاح',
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
    description: 'دعم أكاديمي للطلبة المتفوقين في الضفة الغربية، يعزز الاستقرار الدراسي ويحفز التفوق المستمر.',
    benefits: ['خصم مباشر على الأقساط الجامعية', 'منحة دعم الكتب والمراجع العلمية', 'أولوية التسكين في السكنات الجامعية'],
    eligibility: ['معدل ثانوية 85% فأعلى للتخصصات العلمية و90% للإنسانية', 'الانتظام بالدوام الفصلي الكامل', 'الحفاظ على معدل تراكمي ممتاز'],
    documents: ['شهادة الثانوية العامة الفلسطينية', 'صورة الهوية الشخصية', 'إشعار القبول في الجامعة', 'طلب المنحة الإلكتروني'],
    steps: ['استكمال التسجيل الفصلي', 'تقديم نموذج منحة التفوق', 'فرز الطلبات من عمادة شؤون الطلبة', 'اعتماد الخصم المالي'],
    applyUrl: 'https://www.najah.edu/'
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
    description: 'دعم نوعي للباحثين والطلبة الفلسطينيين الراغبين في متابعة مسيرتهم الأكاديمية والبحثية في ألمانيا.',
    benefits: ['راتب شهري للدراسة والبحث', 'بدل سفر سنوي وتأمين صحي شامل', 'مخصصات تمويل أبحاث التخرج', 'دورات مكثفة لتعلم اللغة الألمانية'],
    eligibility: ['درجة بكالوريوس أو ماجستير معترف بها', 'مقترح بحثي أو خطة دراسية واضحة', 'إتقان اللغة الإنجليزية أو الألمانية حسب البرنامج'],
    documents: ['الشهادات الجامعية وكشوف العلامات المعتمدة', 'مقترح البحث الأكاديمي', 'السيرة الذاتية الأكاديمية Europass', 'شهادات الكفاءة اللغوية'],
    steps: ['اختيار البرنامج والجامعة', 'التواصل مع المشرف (للدكتوراه)', 'إرسال الطلب عبر بوابة DAAD', 'قرار لجنة المنح المستقلة'],
    applyUrl: 'https://www.daad.de/'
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
    description: 'مساعدة مالية ميسرة للطلبة الجامعيين لمساعدتهم في تغطية الرسوم ومواصلة تعليمهم دون عوائق اقتصادية.',
    benefits: ['مساهمة مباشرة في تغطية الأقساط الدراسية', 'إمكانية تجديد الدعم كل فصل دراسي', 'مرونة في شروط السداد والتقسيط'],
    eligibility: ['طالب مسجل ومنتظم في جامعة فلسطينية', 'معدل تراكمي 70% فأعلى', 'حاجة مالية حقيقية ومثبتة رسمياً'],
    documents: ['إفادة تسجيل طالب صادرة حديثاً', 'كشف علامات فصلي تراكمي', 'إثبات دخل الأسرة أو إفادة بطالة', 'صورة هوية الطالب والوالد'],
    steps: ['فتح الطلب في موقع الصندوق', 'تقديم الإثباتات في الجامعة', 'تدقيق البيانات وتقييم الحالة', 'تحويل الدعم لحساب الجامعة'],
    applyUrl: 'https://www.mohe.pna.ps/'
  },
  {
    id: 'fulbright',
    title: 'منحة فولبرايت للطلبة الفلسطينيين (Fulbright Foreign Student Program)',
    provider: 'مؤسسة فولبرايت للتبادل التعليمي',
    country: 'الولايات المتحدة',
    location: 'جامعات أمريكية',
    category: 'دولية',
    degree: 'ماجستير',
    field: 'جميع التخصصات عدا الطب',
    deadline: '1 مايو 2025',
    coverage: 'تمويل كامل',
    match: 78,
    status: 'مفتوحة',
    description: 'برنامج تبادل تعليمي دولي يتيح للطلبة الفلسطينيين المتميزين متابعة الدراسات العليا والتبادل الثقافي في أمريكا.',
    benefits: ['تغطية الرسوم الجامعية بالكامل', 'راتب شهري وتغطية معيشية', 'تأمين صحي ورعاية طبية طوال فترة الدراسة', 'دعم استخراج التأشيرة وتذاكر السفر'],
    eligibility: ['حملة درجة البكالوريوس بتقدير جيد جداً فأعلى', 'إتقان اللغة الإنجليزية (TOEFL/IELTS)', 'إظهار التميز المجتمعي والرغبة في خدمة المجتمع الفلسطيني'],
    documents: ['كشوف العلامات الجامعية باللغة الإنجليزية', 'نتيجة اختبار التوفل أو الآيلتس', 'مقال الأهداف الشخصية والمهنية', 'ثلاثة خطابات توصية أكاديمية'],
    steps: ['الطلب الإلكتروني الأولي', 'اختبارات الكفاءة والمقابلة', 'مطابقة الجامعات الأمريكية الشريكة', 'القبول النهائي والسفر'],
    applyUrl: 'https://foreign.fulbrightonline.org/'
  }
];

const defaultSaved = [
  { scholarshipId: 'turkiye-2025', saved: true, currentStep: 1, progress: 28 },
  { scholarshipId: 'birzeit-excellence', saved: true, currentStep: 2, progress: 54 },
  { scholarshipId: 'chevening', saved: true, currentStep: 0, progress: 10 }
];

// حالة التطبيق (State)
const state = {
  saved: loadSaved(),
  currentView: 'home',
  listCategory: 'محلية',
  filter: {
    query: '',
    field: 'الكل',
    coverage: 'الكل'
  },
  mobileMenu: false,
  aiDrawerOpen: false
};

// قراءة المحفوظات من LocalStorage
function loadSaved() {
  try {
    const data = JSON.parse(localStorage.getItem(STORAGE_KEY));
    return Array.isArray(data) ? data : JSON.parse(JSON.stringify(defaultSaved));
  } catch {
    return JSON.parse(JSON.stringify(defaultSaved));
  }
}

// تخزين المحفوظات في LocalStorage
function saveState() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(state.saved));
}

// دالة جلب بيانات الطلب للمنحة
function getApplication(id) {
  return state.saved.find(item => item.scholarshipId === id) || {
    scholarshipId: id,
    saved: false,
    currentStep: 0,
    progress: 0
  };
}

// تبديل حالة الحفظ (Bookmark / Save)
function toggleSave(id) {
  let found = state.saved.find(item => item.scholarshipId === id);
  if (found) {
    found.saved = !found.saved;
  } else {
    state.saved.push({
      scholarshipId: id,
      saved: true,
      currentStep: 0,
      progress: 0
    });
  }
  saveState();
  updateUI();
}

// تقدم خطوة في مسار التقديم
function advanceStep(id) {
  let found = state.saved.find(item => item.scholarshipId === id);
  if (!found) {
    found = { scholarshipId: id, saved: true, currentStep: 0, progress: 25 };
    state.saved.push(found);
  } else {
    found.saved = true;
    found.currentStep = Math.min(found.currentStep + 1, 3);
    found.progress = Math.min(100, Math.round(((found.currentStep + 1) / 4) * 100));
  }
  saveState();
  updateUI();
  if (state.currentView === 'detail') {
    populateDetailView(id);
  }
}

// تحديد مستوى التوافق ولونه وفق دليل الهوية البصرية
// 90% Mint #48E6B0 (عالي) | 75% Blue #2F6BFF (جيد) | 50% Cyan #35D0FF (متوسط) | 20% Gray #6B7280 (منخفض)
function getMatchLevel(match) {
  if (match >= 90) return { className: 'match-high', badgeClass: 'match-high-badge', label: 'توافق عالي' };
  if (match >= 75) return { className: 'match-good', badgeClass: 'match-good-badge', label: 'توافق جيد' };
  if (match >= 50) return { className: 'match-medium', badgeClass: 'match-medium-badge', label: 'توافق متوسط' };
  return { className: 'match-low', badgeClass: 'match-low-badge', label: 'توافق منخفض' };
}

// رسم دائرة نسبة التوافق SVG الدائرية الرسمية
function renderMatchRing(match) {
  const { className, badgeClass, label } = getMatchLevel(match);
  const radius = 10;
  const circumference = 2 * Math.PI * radius; // ≈ 62.83
  const offset = circumference - (circumference * match / 100);

  return `
    <div class="match-ring-wrap ${className} ${badgeClass}" title="${label} (${match}%)">
      <svg class="match-ring-svg" viewBox="0 0 26 26" aria-hidden="true">
        <circle class="match-ring-bg" cx="13" cy="13" r="${radius}" fill="none"></circle>
        <circle class="match-ring-progress" cx="13" cy="13" r="${radius}" fill="none"
          stroke-dasharray="${circumference.toFixed(2)}"
          stroke-dashoffset="${offset.toFixed(2)}"></circle>
      </svg>
      <span class="match-percent-text">${match}% توافق</span>
    </div>
  `;
}

// دالة توليد بطاقة المنحة وفق الهوية البصرية
function renderScholarshipCard(item) {
  const app = getApplication(item.id);
  const isSaved = app.saved;
  const isLocal = item.category === 'محلية';

  return `
    <article class="scholarship-card ${isLocal ? 'local' : ''}" data-id="${item.id}" data-category="${item.category}" data-field="${item.field}" data-coverage="${item.coverage}" data-search="${(item.title + ' ' + item.provider + ' ' + item.country + ' ' + item.location).toLowerCase()}">
      <div class="card-top">
        <div class="provider-wrap">
          <span class="award-icon">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.5 13.2-1 8.3 4.5-2.5 4.5 2.5-1-8.3"/></svg>
          </span>
          <div>
            <span class="provider">${item.provider}</span>
            <span class="location"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3z"/><path d="M9 3v15M15 6v15"/></svg> ${item.location}</span>
          </div>
        </div>
        <button class="save-button ${isSaved ? 'saved' : ''}" type="button" data-save="${item.id}" aria-label="حفظ المنحة" title="${isSaved ? 'محفوظة في طلباتك' : 'حفظ المنحة'}">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
            ${isSaved ? '<path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/><path d="m9 10 2 2 4-4"/>' : '<path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/>'}
          </svg>
        </button>
      </div>

      <div class="badges">
        <span class="badge">${item.category}</span>
        <span class="badge ${item.status === 'مفتوحة' ? 'status-open' : 'status-soon'}">${item.status}</span>
        ${renderMatchRing(item.match)}
      </div>

      <a href="#scholarships/${item.id}">
        <h3>${item.title}</h3>
        <p class="description">${item.description}</p>
      </a>

      <div class="card-meta">
        <span><small>الدرجة العلمية</small><b>${item.degree.split('،')[0]}</b></span>
        <span><small>نوع التغطية</small><b>${item.coverage}</b></span>
      </div>

      <div class="card-footer">
        <div class="deadline">
          <span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M16 2v4M8 2v4M3 9h18"/></svg> آخر موعد</span>
          <b>${item.deadline}</b>
        </div>
        <a class="full-button" href="#scholarships/${item.id}">
          عرض التفاصيل والتقديم
          <svg class="icon icon-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </a>
      </div>
    </article>
  `;
}

// تحديث الواجهة والعدادات وأزرار الحفظ
function updateUI() {
  const savedCount = state.saved.filter(item => item.saved).length;

  // تحديث عدادات الهيدر
  const headerCountEl = document.getElementById('header-saved-count');
  const mobileCountEl = document.getElementById('mobile-saved-count');
  if (headerCountEl) headerCountEl.textContent = savedCount;
  if (mobileCountEl) mobileCountEl.textContent = savedCount;

  // تحديث جميع أزرار الحفظ (Bookmark buttons) في كل البطاقات
  document.querySelectorAll('[data-save]').forEach(btn => {
    const id = btn.dataset.save;
    if (!id) return;
    const app = getApplication(id);
    if (app.saved) {
      btn.classList.add('saved');
      btn.innerHTML = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/><path d="m9 10 2 2 4-4"/></svg>`;
      if (btn.classList.contains('save-detail')) {
        btn.innerHTML += '<span>محفوظة في طلباتك</span>';
      }
    } else {
      btn.classList.remove('saved');
      btn.innerHTML = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/></svg>`;
      if (btn.classList.contains('save-detail')) {
        btn.innerHTML += '<span>حفظ المنحة</span>';
      }
    }
  });

  // تحديث البطاقات المقترحة في الصفحة الرئيسية
  renderHomeRecommended();

  // تحديث بطاقات القائمة الكاملة
  renderScholarshipsList();

  // تحديث معاينة المحفوظات في الصفحة الرئيسية
  updateHomeSavedPreview();

  // تحديث صفحة المحفوظات
  updateSavedPageView();
}

// رندر البطاقات المقترحة في الرئيسية
function renderHomeRecommended() {
  const grid = document.getElementById('home-recommended-grid');
  if (!grid) return;

  // اختيار 4 منح رئيسية متنوعة (بيرزيت، تركيا، تشيفنينغ، النجاح)
  const recommendedIds = ['birzeit-excellence', 'turkiye-2025', 'chevening', 'najah-excellence'];
  const items = recommendedIds
    .map(id => scholarships.find(s => s.id === id))
    .filter(Boolean);

  grid.innerHTML = items.map(item => renderScholarshipCard(item)).join('');
}

// رندر كل المنح في صفحة القائمة
function renderScholarshipsList() {
  const grid = document.getElementById('scholarships-list-grid');
  if (!grid) return;

  grid.innerHTML = scholarships.map(item => renderScholarshipCard(item)).join('');
  filterScholarshipsList();
}

// تحديث قسم الطلبات المحفوظة في الصفحة الرئيسية
function updateHomeSavedPreview() {
  const previewGrid = document.getElementById('home-saved-preview-grid');
  const emptyEl = document.getElementById('home-saved-empty');
  if (!previewGrid || !emptyEl) return;

  const savedList = state.saved
    .filter(app => app.saved)
    .map(app => ({ app, scholarship: scholarships.find(s => s.id === app.scholarshipId) }))
    .filter(item => item.scholarship);

  if (savedList.length === 0) {
    previewGrid.innerHTML = '';
    emptyEl.classList.remove('is-hidden');
    return;
  }

  emptyEl.classList.add('is-hidden');
  const previewItems = savedList.slice(0, 3);
  previewGrid.innerHTML = previewItems.map(({ app, scholarship }) => `
    <div class="saved-card surface">
      <div class="saved-top">
        <div>
          <span class="provider">${scholarship.provider}</span>
          <h2>${scholarship.title}</h2>
        </div>
        <span class="saved-percent mono">${app.progress}%</span>
      </div>
      <div class="progress-bar ${app.progress >= 75 ? 'mint' : ''}">
        <span style="width: ${app.progress}%;"></span>
      </div>
      <a class="link-text" style="display:inline-flex;margin-top:14px" href="#scholarships/${scholarship.id}">
        متابعة الطلب
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
    </div>
  `).join('');
}

// تحديث صفحة المحفوظات الكاملة
function updateSavedPageView() {
  const savedGrid = document.getElementById('saved-cards-grid');
  const emptyEl = document.getElementById('saved-empty-state');
  const savedPillCount = document.getElementById('saved-pill-count');
  const statsSaved = document.getElementById('stats-saved-count');
  const statsActive = document.getElementById('stats-active-count');
  const statsCompleted = document.getElementById('stats-completed-count');

  const savedList = state.saved
    .filter(app => app.saved)
    .map(app => ({ app, scholarship: scholarships.find(s => s.id === app.scholarshipId) }))
    .filter(item => item.scholarship);

  const completed = savedList.filter(({ app }) => app.progress >= 100).length;
  const active = savedList.filter(({ app }) => app.progress > 0 && app.progress < 100).length;

  if (savedPillCount) savedPillCount.textContent = `${savedList.length} محفوظة`;
  if (statsSaved) statsSaved.textContent = savedList.length;
  if (statsActive) statsActive.textContent = active;
  if (statsCompleted) statsCompleted.textContent = completed;

  if (!savedGrid || !emptyEl) return;

  if (savedList.length === 0) {
    savedGrid.innerHTML = '';
    emptyEl.classList.remove('is-hidden');
    return;
  }

  emptyEl.classList.add('is-hidden');
  savedGrid.innerHTML = savedList.map(({ app, scholarship }) => `
    <section class="surface saved-card">
      <div class="saved-top">
        <div class="saved-title">
          <span class="saved-award">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.5 13.2-1 8.3 4.5-2.5 4.5 2.5-1-8.3"/></svg>
          </span>
          <div>
            <span class="provider">${scholarship.provider}</span>
            <h2>${scholarship.title}</h2>
          </div>
        </div>
        <span class="saved-percent mono">${app.progress}%</span>
      </div>
      <div class="progress-bar ${app.progress >= 75 ? 'mint' : ''}">
        <span style="width: ${app.progress}%;"></span>
      </div>
      <div class="saved-meta">
        <span>الخطوة ${app.currentStep + 1} من 4</span>
        <span>
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M16 2v4M8 2v4M3 9h18"/></svg>
          ${scholarship.deadline}
        </span>
      </div>
      <div class="saved-actions">
        <a class="button button-primary" href="#scholarships/${scholarship.id}">
          متابعة مسار الطلب
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <button class="square-button" type="button" data-save="${scholarship.id}" aria-label="إزالة" title="إزالة من المحفوظات">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
    </section>
  `).join('');
}

// ملء صفحة تفاصيل المنحة
function populateDetailView(id) {
  const item = scholarships.find(s => s.id === id);
  if (!item) return;

  const app = getApplication(item.id);

  // تحديث العناوين والبيانات
  const titleEl = document.getElementById('detail-title');
  const providerLocationEl = document.getElementById('detail-provider-location');
  const descEl = document.getElementById('detail-description');
  const deadlineEl = document.getElementById('detail-deadline');
  const matchEl = document.getElementById('detail-match-percent');
  const degreeEl = document.getElementById('detail-degree');
  const reminderDeadlineEl = document.getElementById('detail-reminder-deadline');
  const backLinkEl = document.getElementById('detail-back-link');
  const applyLinkEl = document.getElementById('detail-apply-link');

  if (titleEl) titleEl.textContent = item.title;
  if (providerLocationEl) providerLocationEl.textContent = `${item.provider} · ${item.location}`;
  if (descEl) descEl.textContent = item.description;
  if (deadlineEl) deadlineEl.textContent = item.deadline;
  if (matchEl) matchEl.textContent = `${item.match}%`;
  if (degreeEl) degreeEl.textContent = item.degree.split('،')[0];
  if (reminderDeadlineEl) reminderDeadlineEl.textContent = item.deadline;
  if (applyLinkEl) applyLinkEl.href = item.applyUrl || '#';

  // شارات التفاصيل والتوافق الدائري
  const badgeCat = document.getElementById('detail-badge-cat');
  const badgeStatus = document.getElementById('detail-badge-status');
  const matchContainer = document.getElementById('detail-match-container');

  if (badgeCat) badgeCat.textContent = item.category;
  if (badgeStatus) {
    badgeStatus.textContent = item.status;
    badgeStatus.className = `badge ${item.status === 'مفتوحة' ? 'status-open' : 'status-soon'}`;
  }
  if (matchContainer) {
    matchContainer.innerHTML = renderMatchRing(item.match);
  }

  // رابط العودة
  if (backLinkEl) {
    backLinkEl.href = item.category === 'دولية' ? '#international' : '#domestic';
  }

  // الوسوم (Tags)
  const tagsContainer = document.getElementById('detail-tags');
  if (tagsContainer) {
    tagsContainer.innerHTML = [item.country, item.field, item.coverage]
      .map(tag => `<span class="tag">${tag}</span>`)
      .join('');
  }

  // مسار التقديم (Tracker)
  const trackerPercent = document.getElementById('detail-tracker-percent');
  const stepsProgress = document.getElementById('detail-steps-progress');
  const advanceBtn = document.getElementById('detail-advance-btn');
  const saveBtn = document.getElementById('detail-save-btn');
  const reminderBtn = document.getElementById('detail-reminder-btn');

  if (trackerPercent) trackerPercent.textContent = `${app.progress}%`;
  if (stepsProgress) {
    const progressWidth = `${Math.max(0, Math.min(100, (app.currentStep / 3) * 100))}%`;
    stepsProgress.style.width = progressWidth;
  }

  if (advanceBtn) {
    advanceBtn.dataset.advance = item.id;
    advanceBtn.disabled = app.currentStep >= 3;
    advanceBtn.innerHTML = (app.currentStep >= 3 ? 'اكتملت جميع خطوات التقديم بنجاح' : 'تحديد الخطوة الحالية كمكتملة') +
      ` <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>`;
  }

  if (saveBtn) saveBtn.dataset.save = item.id;
  if (reminderBtn) {
    reminderBtn.dataset.save = item.id;
    reminderBtn.textContent = app.saved ? 'تم الحفظ في طلباتك' : 'حفظ وتفعيل التذكير';
  }

  // تحديث خطوات التقديم الأربعة
  item.steps.forEach((stepText, index) => {
    const stepEl = document.getElementById(`step-${index}`);
    const circleEl = document.getElementById(`step-circle-${index}`);
    const labelEl = document.getElementById(`step-label-${index}`);
    if (!stepEl || !circleEl || !labelEl) return;

    labelEl.textContent = stepText;
    stepEl.classList.remove('done', 'current');

    if (index < app.currentStep) {
      stepEl.classList.add('done');
      circleEl.innerHTML = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>`;
    } else if (index === app.currentStep) {
      stepEl.classList.add('current');
      circleEl.textContent = index + 1;
    } else {
      circleEl.textContent = index + 1;
    }
  });

  // التغطية (Benefits)
  const benefitsList = document.getElementById('detail-benefits-list');
  if (benefitsList) {
    benefitsList.innerHTML = item.benefits
      .map(b => `<li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>${b}</li>`)
      .join('');
  }

  // شروط الأهلية (Eligibility)
  const eligibilityList = document.getElementById('detail-eligibility-list');
  if (eligibilityList) {
    eligibilityList.innerHTML = item.eligibility
      .map(e => `<li><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>${e}</li>`)
      .join('');
  }

  // الوثائق المطلوبة (Documents)
  const docsList = document.getElementById('detail-docs-list');
  if (docsList) {
    docsList.innerHTML = item.documents
      .map((doc, idx) => `
        <div class="doc">
          <span class="doc-number">${String(idx + 1).padStart(2, '0')}</span>
          ${doc}
          <span class="upload" title="تجهيز المستند"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M8 8l4-4 4 4M5 20h14"/></svg></span>
        </div>
      `).join('');
  }

  document.title = `${item.title} — NextStep AI`;
}

// تصفية بطاقات المنح في صفحة القائمة
function filterScholarshipsList() {
  const query = (state.filter.query || '').trim().toLowerCase();
  const selectedField = state.filter.field;
  const selectedCoverage = state.filter.coverage;
  const currentCat = state.listCategory;

  const cards = document.querySelectorAll('#scholarships-list-grid .scholarship-card');
  let visibleCount = 0;

  cards.forEach(card => {
    const cardCat = card.dataset.category;
    const cardField = card.dataset.field;
    const cardCoverage = card.dataset.coverage;
    const cardSearch = (card.dataset.search || card.textContent || '').toLowerCase();

    const matchesCategory = cardCat === currentCat;
    const matchesQuery = !query || cardSearch.includes(query);
    const matchesField = selectedField === 'الكل' || cardField === selectedField;
    const matchesCoverage = selectedCoverage === 'الكل' || cardCoverage === selectedCoverage;

    if (matchesCategory && matchesQuery && matchesField && matchesCoverage) {
      card.classList.remove('is-hidden');
      visibleCount++;
    } else {
      card.classList.add('is-hidden');
    }
  });

  // تحديث عدادات العرض
  const countEl = document.getElementById('filtered-count');
  const bannerCountEl = document.getElementById('list-count');
  const emptyEl = document.getElementById('list-empty-state');

  if (countEl) countEl.textContent = visibleCount;
  if (bannerCountEl) bannerCountEl.textContent = visibleCount;
  if (emptyEl) {
    if (visibleCount === 0) {
      emptyEl.classList.remove('is-hidden');
    } else {
      emptyEl.classList.add('is-hidden');
    }
  }
}

// إعداد بانر قائمة المنح (محلية / دولية)
function setupListBanner(category) {
  state.listCategory = category;
  const isInternational = category === 'دولية';

  const banner = document.getElementById('list-banner');
  const badge = document.getElementById('list-badge');
  const title = document.getElementById('list-title');
  const desc = document.getElementById('list-desc');

  if (banner) {
    if (isInternational) banner.classList.add('international');
    else banner.classList.remove('international');
  }
  if (badge) {
    badge.textContent = isInternational ? 'تمويل دولي' : 'فرص داخل فلسطين';
    badge.className = `badge ${isInternational ? '' : 'status-open'}`;
  }
  if (title) {
    title.textContent = isInternational ? 'المنح الدولية للطلبة الفلسطينيين' : 'المنح وإعفاءات الجامعات في فلسطين';
  }
  if (desc) {
    desc.textContent = isInternational
      ? 'فرص موثوقة للدراسة في الخارج، مرتبة لتجد البرنامج الأنسب لتخصصك وخطتك المستقبلية.'
      : 'اكتشف فرص الدعم الأكاديمي والمالي الأقرب إليك، مع معلومات واضحة ومواعيد محدثة.';
  }

  filterScholarshipsList();
}

// التبديل بين الواجهات (Views)
function switchView(viewName) {
  state.currentView = viewName;

  // إخفاء كل الواجهات
  document.querySelectorAll('.page-view').forEach(el => el.classList.remove('active'));

  // تحديث الروابط النشطة في القائمة
  document.querySelectorAll('[data-nav]').forEach(link => {
    link.classList.remove('active');
    if (link.dataset.nav === viewName ||
       (viewName === 'domestic' && link.dataset.nav === 'domestic') ||
       (viewName === 'international' && link.dataset.nav === 'international')) {
      link.classList.add('active');
    }
  });

  // إظهار الواجهة المطلوبة
  if (viewName === 'home') {
    document.getElementById('view-home')?.classList.add('active');
    document.title = 'NextStep AI — بوابة المنح الدراسية ومستقبلك الجامعي';
  } else if (viewName === 'domestic') {
    document.getElementById('view-list')?.classList.add('active');
    setupListBanner('محلية');
    document.title = 'المنح المحلية — NextStep AI';
  } else if (viewName === 'international') {
    document.getElementById('view-list')?.classList.add('active');
    setupListBanner('دولية');
    document.title = 'المنح الدولية — NextStep AI';
  } else if (viewName === 'detail') {
    document.getElementById('view-detail')?.classList.add('active');
  } else if (viewName === 'saved') {
    document.getElementById('view-saved')?.classList.add('active');
    document.title = 'المنح المحفوظة وطلباتك — NextStep AI';
  }

  // إغلاق قائمة الموبايل عند التنقل
  state.mobileMenu = false;
  document.getElementById('mobile-nav')?.classList.remove('open');

  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// معالج تغيير المسار (Hash Routing)
function handleRoute() {
  const hash = window.location.hash || '#home';

  if (hash === '#home' || hash === '' || hash === '#') {
    switchView('home');
  } else if (hash === '#domestic') {
    switchView('domestic');
  } else if (hash === '#international') {
    switchView('international');
  } else if (hash === '#saved') {
    switchView('saved');
  } else if (hash.startsWith('#scholarships/')) {
    const id = hash.replace('#scholarships/', '');
    populateDetailView(id);
    switchView('detail');
  } else {
    switchView('home');
  }

  updateUI();
}

// تهيئة الأحداث والصفحة
function init() {
  // أزرار الحفظ والتقدم وقائمة الموبايل
  document.addEventListener('click', e => {
    const saveBtn = e.target.closest('[data-save]');
    if (saveBtn) {
      e.preventDefault();
      e.stopPropagation();
      const id = saveBtn.dataset.save;
      if (id) toggleSave(id);
      return;
    }

    const advanceBtn = e.target.closest('[data-advance]');
    if (advanceBtn) {
      e.preventDefault();
      const id = advanceBtn.dataset.advance;
      if (id) advanceStep(id);
      return;
    }

    const mobileMenuBtn = e.target.closest('[data-mobile-menu]');
    if (mobileMenuBtn) {
      state.mobileMenu = !state.mobileMenu;
      document.getElementById('mobile-nav')?.classList.toggle('open', state.mobileMenu);
      return;
    }

    // فتح/إغلاق المرشد الذكي
    const openAdvisorBtn = e.target.closest('#fab-ai-advisor') || e.target.closest('#btn-open-ai-advisor');
    if (openAdvisorBtn) {
      e.preventDefault();
      const drawer = document.getElementById('ai-advisor-drawer');
      if (drawer) {
        state.aiDrawerOpen = !state.aiDrawerOpen;
        drawer.classList.toggle('open', state.aiDrawerOpen);
      }
      return;
    }

    const closeAdvisorBtn = e.target.closest('#btn-close-ai-drawer');
    if (closeAdvisorBtn) {
      e.preventDefault();
      const drawer = document.getElementById('ai-advisor-drawer');
      if (drawer) {
        state.aiDrawerOpen = false;
        drawer.classList.remove('open');
      }
      return;
    }

    // النقر على أسئلة المرشد الذكي السريعة
    const promptBtn = e.target.closest('.prompt-chip');
    if (promptBtn) {
      const promptText = promptBtn.dataset.prompt;
      const chatBubble = document.querySelector('.chat-bubble-ai');
      if (chatBubble) {
        if (promptText.includes('تركية')) {
          chatBubble.innerHTML = `<b>المنحة التركية 2025:</b> ممولة بالكامل وتشمل الرسوم، السكن، الراتب الشهري، وتذاكر السفر. تتطلب معدل 70%+ للبكالوريوس وتغلق في 20 فبراير. هل ترغب في الاطلاع على الوثائق المطلوبة؟`;
        } else if (promptText.includes('هندسة')) {
          chatBubble.innerHTML = `<b>تخصصات الهندسة:</b> تناسبك منحة الحكومة التركية (توافق 96%)، ومنحة جامعة بيرزيت (توافق 94%)، ومنحة DAAD الألمانية للدراسات العليا.`;
        } else if (promptText.includes('فلسطين')) {
          chatBubble.innerHTML = `<b>المنح المحلية:</b> منح التميز في جامعة بيرزيت والنجاح مفتوحة الآن لطلبة الثانوية والمتفوقين، بالإضافة لدعم صندوق الطالب في مختلف الجامعات الفلسطينية.`;
        }
      }
      return;
    }
  });

  // فلاتر البحث والقوائم المنسدلة
  const searchInput = document.getElementById('filter-query');
  const fieldSelect = document.getElementById('filter-field');
  const coverageSelect = document.getElementById('filter-coverage');
  const resetBtn = document.getElementById('btn-reset-filters');

  if (searchInput) {
    searchInput.addEventListener('input', e => {
      state.filter.query = e.target.value;
      filterScholarshipsList();
    });
  }

  if (fieldSelect) {
    fieldSelect.addEventListener('change', e => {
      state.filter.field = e.target.value;
      filterScholarshipsList();
    });
  }

  if (coverageSelect) {
    coverageSelect.addEventListener('change', e => {
      state.filter.coverage = e.target.value;
      filterScholarshipsList();
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      state.filter = { query: '', field: 'الكل', coverage: 'الكل' };
      if (searchInput) searchInput.value = '';
      if (fieldSelect) fieldSelect.value = 'الكل';
      if (coverageSelect) coverageSelect.value = 'الكل';
      filterScholarshipsList();
    });
  }

  // تفعيل فتح وإغلاق الفلتر الجانبي على الموبايل
  const btnOpenFilterDrawer = document.getElementById('btnOpenFilterDrawer');
  const btnCloseFilterDrawer = document.getElementById('btnCloseFilterDrawer');
  const scholarshipSidebar = document.getElementById('scholarshipSidebar');
  const sidebarDrawerOverlay = document.getElementById('sidebarDrawerOverlay');
  const btnSidebarAiAdvisor = document.getElementById('btn-sidebar-ai-advisor');

  function openSidebarDrawer() {
    if (scholarshipSidebar) scholarshipSidebar.classList.add('open');
    if (sidebarDrawerOverlay) sidebarDrawerOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebarDrawer() {
    if (scholarshipSidebar) scholarshipSidebar.classList.remove('open');
    if (sidebarDrawerOverlay) sidebarDrawerOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (btnOpenFilterDrawer) btnOpenFilterDrawer.addEventListener('click', openSidebarDrawer);
  if (btnCloseFilterDrawer) btnCloseFilterDrawer.addEventListener('click', closeSidebarDrawer);
  if (sidebarDrawerOverlay) sidebarDrawerOverlay.addEventListener('click', closeSidebarDrawer);

  // إغلاق الدرج عند النقر على أي رابط تنقل في الموبايل
  document.querySelectorAll('.portal-side-nav .portal-nav-link').forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth <= 992) {
        closeSidebarDrawer();
      }
    });
  });

  // فتح المرشد الذكي من السايدبار
  if (btnSidebarAiAdvisor) {
    btnSidebarAiAdvisor.addEventListener('click', () => {
      const drawer = document.getElementById('ai-advisor-drawer');
      if (drawer) drawer.classList.add('open');
      closeSidebarDrawer();
    });
  }

  // الاستماع لتغيير الرابط في المتصفح
  window.addEventListener('hashchange', handleRoute);

  // تشغيل المسار الحالي عند التحميل
  handleRoute();
}

// بدء التشغيل
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}