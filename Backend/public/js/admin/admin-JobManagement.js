/**
 * ==============================================================================
 * admin-JobManagement.js
 * المحرك التفاعلي المتكامل لصفحة إدارة الوظائف والفرص وإضافة وظيفة جديدة
 * NextStep AI — منصة التوجيه الأكاديمي والمهني الذكية
 * ==============================================================================
 */

(function () {
  'use strict';

  // 1. قاعدة بيانات الوظائف والفرص المسجلة (Jobs Dataset)
  let jobsData = [
    {
      id: 1,
      title: 'مهندس ذكاء اصطناعي وتعلّم آلي (AI Engineer)',
      company: 'NextStep Technologies',
      logo: 'NS',
      logoBg: '#2563EB',
      location: 'الرياض، السعودية',
      workMode: 'remote',
      workModeLabel: 'عن بعد بالكامل (Remote)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '12,000',
      maxSalary: '18,000',
      currency: 'SAR',
      status: 'active', // 'active', 'review', 'expired'
      isFeatured: true,
      applicantsCount: 48,
      matchScore: 95,
      publishDate: '2026-05-10',
      deadline: '2026-06-15',
      category: 'الذكاء الاصطناعي وتعلّم الآلة',
      skills: ['Python', 'Machine Learning / PyTorch', 'SQL & Vectors', 'FastAPI'],
      description: 'تطوير وتدريب النماذج اللغوية وخوارزميات التوصيات الذكية لربط مسارات الطلاب الأكاديمية باحتياجات سوق العمل الحديثة.',
      requirements: 'بكالوريوس في علوم الحاسب أو الذكاء الاصطناعي، خبرة 1-3 سنوات، إتقان مكتبات التعلم العميق والـ NLP.'
    },
    {
      id: 2,
      title: 'مطور واجهات أمامية أول (Senior React Frontend)',
      company: 'شركة عِلم (Elm)',
      logo: 'ELM',
      logoBg: '#0284C7',
      location: 'الرياض - حي النخيل',
      workMode: 'hybrid',
      workModeLabel: 'هجين مرن (Hybrid)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '14,000',
      maxSalary: '20,000',
      currency: 'SAR',
      status: 'active',
      isFeatured: false,
      applicantsCount: 64,
      matchScore: 91,
      publishDate: '2026-05-08',
      deadline: '2026-06-08',
      category: 'تطوير البرمجيات والويب',
      skills: ['React.js', 'TypeScript', 'TailwindCSS', 'REST APIs'],
      description: 'بناء وتطوير منصات الخدمات الرقمية الحكومية والخاصة مع التركيز على تجربة المستخدم وسرعة الاستجابة وسهولة الوصول.',
      requirements: 'خبرة عملية 3+ سنوات مع React و Next.js، معرفة ممتازة بالتصميم التجاوبي وهيكلية CSS المتقدمة.'
    },
    {
      id: 3,
      title: 'مهندس بيانات وحوسبة سحابية (Cloud Data Engineer)',
      company: 'أرامكو الرقمية (Aramco Digital)',
      logo: 'AD',
      logoBg: '#059669',
      location: 'الظهران، السعودية',
      workMode: 'onsite',
      workModeLabel: 'من مقر الشركة (On-site)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '16,000',
      maxSalary: '24,000',
      currency: 'SAR',
      status: 'active',
      isFeatured: true,
      applicantsCount: 35,
      matchScore: 93,
      publishDate: '2026-05-06',
      deadline: '2026-06-20',
      category: 'هندسة البيانات والسحابة',
      skills: ['Apache Spark', 'AWS/Azure', 'Databricks', 'Python/Scala'],
      description: 'تصميم وتنفيذ خطوط نقل البيانات الضخمة (ETL Pipelines) وأرشفة البيانات التحليلية لخدمة الحلول الصناعية الذكية.',
      requirements: 'بكالوريوس هندسة برمجيات أو علوم بيانات، شهادة معتمدة في السحابة (AWS Data Analytics).'
    },
    {
      id: 4,
      title: 'باحث نماذج توليدية وتخصيص LLM (GenAI Researcher)',
      company: 'سدايا (SDAIA)',
      logo: 'SD',
      logoBg: '#7C3AED',
      location: 'الرياض - المقر الرئيسي',
      workMode: 'onsite',
      workModeLabel: 'من مقر الشركة (On-site)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '18,000',
      maxSalary: '26,000',
      currency: 'SAR',
      status: 'review',
      isFeatured: false,
      applicantsCount: 12,
      matchScore: 97,
      publishDate: '2026-05-12',
      deadline: '2026-06-30',
      category: 'الذكاء الاصطناعي وتعلّم الآلة',
      skills: ['LLMs & LoRA', 'Deep Learning', 'PyTorch', 'Arabic NLP'],
      description: 'إجراء بحوث متقدمة وتدريب النماذج التوليدية الضخمة باللغة العربية وتحسين دقة التوافق المعرفي وفق أعلى المعايير البحثية.',
      requirements: 'ماجستير أو بكالوريوس متميز في الذكاء الاصطناعي أو الرياضيات التطبيقية، أبحاث أو مشاريع منشورة.'
    },
    {
      id: 5,
      title: 'مطور تطبيقات جوال فلاتر (Flutter Mobile Dev)',
      company: 'حلول إس تي سي (stc solutions)',
      logo: 'STC',
      logoBg: '#4F46E5',
      location: 'الرياض، السعودية',
      workMode: 'hybrid',
      workModeLabel: 'هجين مرن (Hybrid)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '11,000',
      maxSalary: '16,000',
      currency: 'SAR',
      status: 'active',
      isFeatured: false,
      applicantsCount: 29,
      matchScore: 88,
      publishDate: '2026-05-02',
      deadline: '2026-06-01',
      category: 'تطوير تطبيقات الجوال',
      skills: ['Flutter', 'Dart', 'State Management (Bloc)', 'Firebase'],
      description: 'تطوير تطبيقات ذكية للهواتف الذكية بنظامي iOS و Android تدعم ملايين المستخدمين في الشرق الأوسط.',
      requirements: 'خبرة سنتين في Flutter، تطبيقات منشورة على App Store / Google Play.'
    },
    {
      id: 6,
      title: 'أخصائي أمن سيبراني واختبار اختراق (Cybersecurity)',
      company: 'الهيئة الوطنية للأمن السيبراني (NCA)',
      logo: 'NCA',
      logoBg: '#0D9488',
      location: 'الرياض، السعودية',
      workMode: 'onsite',
      workModeLabel: 'من مقر الشركة (On-site)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '15,000',
      maxSalary: '22,000',
      currency: 'SAR',
      status: 'active',
      isFeatured: true,
      applicantsCount: 41,
      matchScore: 94,
      publishDate: '2026-05-01',
      deadline: '2026-05-28',
      category: 'الأمن السيبراني والشبكات',
      skills: ['Penetration Testing', 'SIEM / SOC', 'Network Security', 'OSCP'],
      description: 'تقييم الثغرات الأمنية للأنظمة والشبكات وحماية البنى التحتية الحساسة من الهجمات المتقدمة.',
      requirements: 'بكالوريوس أمن سيبراني، شهادات معتمدة (OSCP, CEH, CompTIA Security+).'
    },
    {
      id: 7,
      title: 'محلل ذكاء أعمال وبيانات ضخمة (BI Analyst)',
      company: 'لوسيد موتورز (Lucid Motors)',
      logo: 'LC',
      logoBg: '#B45309',
      location: 'مدينة الملك عبدالله الاقتصادية - جدة',
      workMode: 'onsite',
      workModeLabel: 'من مقر الشركة (On-site)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '10,000',
      maxSalary: '15,000',
      currency: 'SAR',
      status: 'review',
      isFeatured: false,
      applicantsCount: 18,
      matchScore: 86,
      publishDate: '2026-05-11',
      deadline: '2026-06-15',
      category: 'تحليل البيانات وذكاء الأعمال',
      skills: ['Power BI', 'SQL Server', 'Data Modeling', 'Excel Advanced'],
      description: 'بناء لوحات المؤشرات التفاعلية وتقديم رؤى تحليلية دقيقة لدعم سلاسل الإمداد والتصنيع الذكي.',
      requirements: 'بكالوريوس نظم معلومات إدارية أو علوم حاسب، إجادة تحليل وتصور البيانات.'
    },
    {
      id: 8,
      title: 'مهندس بنية تحتية سحابية (Cloud DevOps Engineer)',
      company: 'لين لتقنية المعلومات (Lean Tech)',
      logo: 'LN',
      logoBg: '#64748B',
      location: 'الرياض، السعودية',
      workMode: 'remote',
      workModeLabel: 'عن بعد بالكامل (Remote)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '13,000',
      maxSalary: '19,000',
      currency: 'SAR',
      status: 'expired',
      isFeatured: false,
      applicantsCount: 53,
      matchScore: 89,
      publishDate: '2026-03-10',
      deadline: '2026-04-20',
      category: 'البنية التحتية والسحابة',
      skills: ['Kubernetes', 'Docker', 'Terraform', 'CI/CD Pipelines'],
      description: 'أتمتة عمليات النشر المستمر وإدارة العناقيد السحابية لضمان استقرار وموثوقية واجهات الفنتك.',
      requirements: 'خبرة عملية في Kubernetes و Docker وأتمتة مسارات النشر.'
    },
    {
      id: 9,
      title: 'مصمم تجربة المستخدم الرقمية (Senior UI/UX Designer)',
      company: 'شركة ثقة (THIQAH)',
      logo: 'TQ',
      logoBg: '#EC4899',
      location: 'الرياض - حي الرائد',
      workMode: 'hybrid',
      workModeLabel: 'هجين مرن (Hybrid)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '9,500',
      maxSalary: '14,000',
      currency: 'SAR',
      status: 'active',
      isFeatured: false,
      applicantsCount: 77,
      matchScore: 90,
      publishDate: '2026-05-04',
      deadline: '2026-06-10',
      category: 'التصميم وتجربة المستخدم',
      skills: ['Figma', 'Design Systems', 'User Research', 'Prototyping'],
      description: 'تصميم تجارب رقمية ذكية وسهلة الاستخدام للمنصات الحكومية والتجارية مع بناء نظم التصميم الموحدة.',
      requirements: 'بورتفوليو قوي يعكس دراسات حالة حقيقية وخبرة في أدوات Figma و Design Tokens.'
    },
    {
      id: 10,
      title: 'أخصائي تدريب وتوجيه تقني (Summer Tech Intern)',
      company: 'مؤسسة مسك (Misk Foundation)',
      logo: 'MS',
      logoBg: '#94A3B8',
      location: 'الرياض - عن بعد',
      workMode: 'remote',
      workModeLabel: 'عن بعد بالكامل (Remote)',
      jobType: 'internship',
      jobTypeLabel: 'تدريب صيفي',
      minSalary: '6,000',
      maxSalary: '9,000',
      currency: 'SAR',
      status: 'expired',
      isFeatured: false,
      applicantsCount: 110,
      matchScore: 82,
      publishDate: '2026-02-15',
      deadline: '2026-03-30',
      category: 'التدريب والتوجيه المهني',
      skills: ['Agile / Scrum', 'Technical Writing', 'Public Speaking'],
      description: 'برنامج تدريب تعاوني موجه لطلاب الجامعات وحديثي التخرج لتطوير مهارات العمل الاحترافي.',
      requirements: 'طالب في السنة الأخيرة أو خريج جديد في تخصص تقني أو إداري.'
    },
    {
      id: 11,
      title: 'مهندس نظم مدمجة وإنترنت الأشياء (IoT Engineer)',
      company: 'مشروع نيوم (NEOM Oxagon)',
      logo: 'NM',
      logoBg: '#D97706',
      location: 'أوكساجون - تبوك، السعودية',
      workMode: 'onsite',
      workModeLabel: 'من مقر الشركة (On-site)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '17,000',
      maxSalary: '25,000',
      currency: 'SAR',
      status: 'review',
      isFeatured: false,
      applicantsCount: 22,
      matchScore: 92,
      publishDate: '2026-05-13',
      deadline: '2026-06-25',
      category: 'الهندسة والإنترنت الصناعي',
      skills: ['Embedded C/C++', 'MQTT / LoRaWAN', 'RTOS', 'Hardware Prototyping'],
      description: 'تطوير النظم المدمجة الذكية وأجهزة الاستشعار للمدينة الإدراكية وشبكات الطاقة المستدامة.',
      requirements: 'بكالوريوس هندسة حاسب أو هندسة كهربائية، خبرة بالمعالجات الدقيقة والبروتوكولات الصناعية.'
    },
    {
      id: 12,
      title: 'مطور بايثون وهندسة برمجيات خلفية (Backend Python)',
      company: 'جاهز الدولية (Jahez)',
      logo: 'JH',
      logoBg: '#DC2626',
      location: 'الرياض، السعودية',
      workMode: 'hybrid',
      workModeLabel: 'هجين مرن (Hybrid)',
      jobType: 'fulltime',
      jobTypeLabel: 'دوام كامل',
      minSalary: '12,500',
      maxSalary: '17,500',
      currency: 'SAR',
      status: 'active',
      isFeatured: false,
      applicantsCount: 38,
      matchScore: 87,
      publishDate: '2026-05-09',
      deadline: '2026-06-12',
      category: 'تطوير البرمجيات والأنظمة',
      skills: ['Python / Django', 'PostgreSQL', 'Redis & Celery', 'Microservices'],
      description: 'بناء وتوسيع واجهات برمجية تدعم ملايين الطلبات اللحظية وسرعة معالجة المدفوعات والطلبات الذكية.',
      requirements: 'خبرة 2+ سنوات في Python وDjango/FastAPI وأنظمة الطوابير الموزعة.'
    }
  ];

  // 2. حالات الفلترة والعرض
  let currentFilter = 'all'; // 'all', 'active', 'review', 'expired', 'featured'
  let currentWorkMode = 'all'; // 'all', 'remote', 'onsite', 'hybrid'
  let currentSearchQuery = '';
  let currentView = 'list'; // 'list' أو 'create'
  let currentLayout = 'grid'; // 'grid' أو 'table'
  let selectedJobForModal = null;

  // مصفوفة المهارات لنموذج الإضافة
  let skillsData = [
    {
      id: 1,
      name: 'Python Programming',
      importance: 'must',
      importanceLabel: 'أساسية (Must)',
      category: 'تقنية (Technical)',
      weight: 35
    },
    {
      id: 2,
      name: 'Machine Learning / PyTorch',
      importance: 'must',
      importanceLabel: 'أساسية (Must)',
      category: 'تقنية (Technical)',
      weight: 25
    },
    {
      id: 3,
      name: 'SQL & Vector Databases',
      importance: 'important',
      importanceLabel: 'مهمة (Important)',
      category: 'تقنية (Technical)',
      weight: 15
    },
    {
      id: 4,
      name: 'Communication & Problem Solving',
      importance: 'nice',
      importanceLabel: 'إضافية (Nice-to-have)',
      category: 'شخصية وناعمة (Soft Skills)',
      weight: 10
    }
  ];

  // 3. تهيئة تفاعلات الصفحة عند التحميل
  document.addEventListener('DOMContentLoaded', function () {
    initKpiCardClicks();
    initPillSelectors();
    initWorkModeCards();
    initPerksCheckboxes();
    initRichToolbar();
    renderSkillsTable();
    initModals();
    initFormValidationObserver();

    // تشغيل وضع الاستعراض افتراضياً
    switchView('list');
    renderJobsList();
  });

  // 4. ربط النقر التفاعلي على كروت المؤشرات الإحصائية (5 KPI Cards)
  function initKpiCardClicks() {
    const kpiCards = document.querySelectorAll('.kpi-filter-card');
    kpiCards.forEach(card => {
      card.addEventListener('click', function () {
        const filterKey = this.dataset.filter || 'all';
        applyJobFilter(filterKey);
      });

      card.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          this.click();
        }
      });
    });
  }

  // 5. تطبيق التصفية حسب بطاقة الـ KPI المحددة
  window.applyJobFilter = function (filterKey) {
    currentFilter = filterKey;

    // تحديث الشارة النشطة على كروت الـ KPI
    const kpiCards = document.querySelectorAll('.kpi-filter-card');
    kpiCards.forEach(c => {
      if (c.dataset.filter === filterKey) {
        c.classList.add('active-kpi');
      } else {
        c.classList.remove('active-kpi');
      }
    });

    // التأكد من التواجد في وضع الاستعراض
    if (currentView !== 'list') {
      switchView('list');
    }

    renderJobsList();

    // إشعار المستخدم بالتصفية
    const filterInfo = getFilterMeta(filterKey);
    showToast(`تمت التصفية: عرض ${filterInfo.label} (${filterInfo.count} وظيفة)`);

    // التمرير السلس نحو قسم الوظائف
    const listSection = document.getElementById('jobsListView');
    if (listSection) {
      listSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  };

  function getFilterMeta(filterKey) {
    switch (filterKey) {
      case 'active':
        return { label: 'الوظائف النشطة', icon: '✅', count: kpiCount('active') };
      case 'review':
        return { label: 'الوظائف قيد المراجعة والاعتماد', icon: '⏳', count: kpiCount('review') };
      case 'expired':
        return { label: 'الوظائف المنتهية والمؤرشفة', icon: '📁', count: kpiCount('expired') };
      case 'featured':
        return { label: 'الوظائف النموذجية (توصية فائقة AI)', icon: '⭐', count: kpiCount('featured') };
      case 'all':
      default:
        return { label: 'جميع الوظائف والفرص المسجلة', icon: '💼', count: kpiCount('all') };
    }
  }

  window.resetJobFilter = function () {
    currentFilter = 'all';
    currentWorkMode = 'all';
    currentSearchQuery = '';

    const searchInput = document.getElementById('jobSearchInput');
    if (searchInput) searchInput.value = '';
    const clearBtn = document.getElementById('jobSearchClear');
    if (clearBtn) clearBtn.style.display = 'none';

    // إعادة أزرار الأنماط
    const modePills = document.querySelectorAll('.workmode-filter-pills .filter-pill-btn');
    modePills.forEach(p => {
      p.classList.toggle('active', p.dataset.mode === 'all');
    });

    // تحديث كروت الـ KPI
    const kpiCards = document.querySelectorAll('.kpi-filter-card');
    kpiCards.forEach(c => {
      c.classList.toggle('active-kpi', c.dataset.filter === 'all');
    });

    renderJobsList();
    showToast('تمت إعادة ضبط التصفية وعرض كافة الوظائف (' + kpiCount('all') + ')');
  };

  // 6. فلترة نمط العمل (عن بعد / حضوري / هجين)
  window.filterByWorkMode = function (mode) {
    currentWorkMode = mode;
    const modePills = document.querySelectorAll('.workmode-filter-pills .filter-pill-btn');
    modePills.forEach(p => {
      p.classList.toggle('active', p.dataset.mode === mode);
    });
    renderJobsList();
  };

  // 7. البحث الفوري في الوظائف
  window.handleJobSearch = function (query) {
    currentSearchQuery = (query || '').trim().toLowerCase();
    const clearBtn = document.getElementById('jobSearchClear');
    if (clearBtn) {
      clearBtn.style.display = currentSearchQuery ? 'flex' : 'none';
    }
    renderJobsList();
  };

  window.clearJobSearch = function () {
    const searchInput = document.getElementById('jobSearchInput');
    if (searchInput) searchInput.value = '';
    handleJobSearch('');
  };

  // 8. تبديل طريقة العرض (كروت شبكية vs جدول)
  window.toggleJobsLayout = function (layout) {
    currentLayout = layout;
    const gridContainer = document.getElementById('jobsGridContainer');
    const tableContainer = document.getElementById('jobsTableContainer');
    const btnGrid = document.getElementById('btnViewGrid');
    const btnTable = document.getElementById('btnViewTable');

    if (layout === 'grid') {
      if (gridContainer) gridContainer.style.display = 'grid';
      if (tableContainer) tableContainer.style.display = 'none';
      if (btnGrid) btnGrid.classList.add('active');
      if (btnTable) btnTable.classList.remove('active');
    } else {
      if (gridContainer) gridContainer.style.display = 'none';
      if (tableContainer) tableContainer.style.display = 'block';
      if (btnGrid) btnGrid.classList.remove('active');
      if (btnTable) btnTable.classList.add('active');
    }
  };

  // 9. التبديل بين صفحة استعراض الوظائف ومحرر إضافة وظيفة جديدة
  window.switchView = function (viewName) {
    currentView = viewName;
    const listView = document.getElementById('jobsListView');
    const editorView = document.getElementById('jobEditorView');
    const tabList = document.getElementById('tabBtnJobsList');
    const tabCreate = document.getElementById('tabBtnCreateJob');

    if (viewName === 'list') {
      if (listView) listView.style.display = 'flex';
      if (editorView) editorView.style.display = 'none';

      if (tabList) {
        tabList.classList.add('active');
        tabList.setAttribute('aria-selected', 'true');
      }
      if (tabCreate) {
        tabCreate.classList.remove('active');
        tabCreate.setAttribute('aria-selected', 'false');
      }

      document.body.classList.add('mode-list');
      document.body.classList.remove('mode-create');
    } else {
      if (listView) listView.style.display = 'none';
      if (editorView) editorView.style.display = 'grid';

      if (tabCreate) {
        tabCreate.classList.add('active');
        tabCreate.setAttribute('aria-selected', 'true');
      }
      if (tabList) {
        tabList.classList.remove('active');
        tabList.setAttribute('aria-selected', 'false');
      }

      document.body.classList.add('mode-create');
      document.body.classList.remove('mode-list');

      // تمرير نحو المحرر
      if (editorView) {
        editorView.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  };

  // 10. تصفية وبناء قائمة الوظائف التفاعلية

  // ==========================================================================
  // وضع المصدر: 'server' = بطاقات Blade الحقيقية (data-source="server")
  //             'mock'   = jobsData التجريبية أعلاه (عند غياب الباك إند)
  // ==========================================================================
  const KPI_IDS = { all: 'kpiCountAll', active: 'kpiCountActive', review: 'kpiCountReview', expired: 'kpiCountExpired', featured: 'kpiCountFeatured' };

  function kpiCount(key) {
    const el = document.getElementById(KPI_IDS[key]);
    const n = el ? parseInt(String(el.textContent).replace(/[^\d]/g, ''), 10) : 0;
    return isNaN(n) ? 0 : n;
  }

  function isServerMode() {
    const g = document.getElementById('jobsGridContainer');
    return !!g && g.dataset.source === 'server';
  }

  // في الوضع التجريبي فقط: احسب الأعداد من jobsData
  function updateKpiCountsFromMock() {
    const counts = {
      all: jobsData.length,
      active: jobsData.filter(j => j.status === 'active').length,
      review: jobsData.filter(j => j.status === 'review').length,
      expired: jobsData.filter(j => j.status === 'expired').length,
      featured: jobsData.filter(j => j.isFeatured).length
    };
    Object.keys(KPI_IDS).forEach(k => {
      const el = document.getElementById(KPI_IDS[k]);
      if (el) el.textContent = counts[k];
    });
    const tab = document.getElementById('tabTotalJobsCount');
    if (tab) tab.textContent = counts.all;
    const hero = document.querySelector('.hero-total-pill .badge-count');
    if (hero) hero.textContent = counts.all + ' وظيفة مسجلة';
  }

  function serverCardMatches(card, filterKey) {
    if (filterKey === 'all') return true;
    if (filterKey === 'featured') return card.dataset.featured === '1';
    return card.dataset.status === filterKey;
  }

  // تصفية بطاقات الخادم بالإخفاء/الإظهار بدل إعادة بنائها (تبقى أزرار الإخفاء والـ CSRF شغّالة)
  function renderServerJobs() {
    const grid = document.getElementById('jobsGridContainer');
    const emptyState = document.getElementById('jobsEmptyState');
    const alertLabel = document.getElementById('filterAlertLabel');
    const alertCount = document.getElementById('filterAlertCount');
    const alertIcon = document.getElementById('filterAlertBadgeIcon');
    const cards = Array.from(grid.querySelectorAll('.job-card'));

    let visible = 0;
    cards.forEach(card => {
      let ok = serverCardMatches(card, currentFilter);
      if (ok && currentWorkMode !== 'all' && card.dataset.mode !== currentWorkMode) ok = false;
      if (ok && currentSearchQuery && !(card.dataset.search || '').includes(currentSearchQuery)) ok = false;
      card.style.display = ok ? '' : 'none';
      if (ok) visible++;
    });

    const meta = getFilterMeta(currentFilter);
    const unfiltered = currentFilter === 'all' && !currentSearchQuery && currentWorkMode === 'all';
    if (alertLabel) alertLabel.textContent = meta.label;
    if (alertIcon) alertIcon.textContent = meta.icon;
    if (alertCount) alertCount.textContent = unfiltered ? kpiCount('all') : visible;

    grid.style.display = visible ? 'grid' : 'none';
    if (emptyState) emptyState.style.display = visible ? 'none' : 'flex';
  }

  function renderJobsList() {
    const gridContainer = document.getElementById('jobsGridContainer');
    const tableBody = document.getElementById('jobsTableBody');
    const emptyState = document.getElementById('jobsEmptyState');
    const tableContainer = document.getElementById('jobsTableContainer');
    const alertLabel = document.getElementById('filterAlertLabel');
    const alertCount = document.getElementById('filterAlertCount');
    const alertIcon = document.getElementById('filterAlertBadgeIcon');

    if (isServerMode()) { renderServerJobs(); return; }
    updateKpiCountsFromMock();

    // تصفية الوظائف وفق الشروط
    let filtered = jobsData.filter(job => {
      // فلتر الـ KPI
      if (currentFilter === 'active' && job.status !== 'active') return false;
      if (currentFilter === 'review' && job.status !== 'review') return false;
      if (currentFilter === 'expired' && job.status !== 'expired') return false;
      if (currentFilter === 'featured' && !job.isFeatured) return false;

      // فلتر نمط العمل
      if (currentWorkMode !== 'all' && job.workMode !== currentWorkMode) return false;

      // فلتر البحث النصي
      if (currentSearchQuery) {
        const query = currentSearchQuery;
        const inTitle = job.title.toLowerCase().includes(query);
        const inCompany = job.company.toLowerCase().includes(query);
        const inLoc = job.location.toLowerCase().includes(query);
        const inCat = job.category.toLowerCase().includes(query);
        const inSkills = job.skills.some(s => s.toLowerCase().includes(query));
        if (!inTitle && !inCompany && !inLoc && !inCat && !inSkills) return false;
      }

      return true;
    });

    // تحديث شريط التنبيه بالتصفية
    const meta = getFilterMeta(currentFilter);
    if (alertLabel) alertLabel.textContent = meta.label;
    if (alertCount) alertCount.textContent = currentFilter === 'all' && !currentSearchQuery && currentWorkMode === 'all' ? kpiCount('all') : filtered.length;
    if (alertIcon) alertIcon.textContent = meta.icon;

    // حالة عدم وجود نتائج
    if (filtered.length === 0) {
      if (gridContainer) gridContainer.style.display = 'none';
      if (tableContainer) tableContainer.style.display = 'none';
      if (emptyState) emptyState.style.display = 'flex';
      return;
    } else {
      if (emptyState) emptyState.style.display = 'none';
      toggleJobsLayout(currentLayout);
    }

    // بناء شبكة الكروت (Cards Grid)
    if (gridContainer) {
      gridContainer.innerHTML = '';
      filtered.forEach(job => {
        const card = document.createElement('div');
        card.className = 'job-listing-card';

        let statusClass = 'status-pill-active';
        let statusLabel = 'نشطة حالياً';
        if (job.status === 'review') {
          statusClass = 'status-pill-review';
          statusLabel = 'قيد المراجعة';
        } else if (job.status === 'expired') {
          statusClass = 'status-pill-expired';
          statusLabel = 'انتهى نشرها';
        }
        if (job.isFeatured) {
          statusClass += ' status-pill-featured';
        }

        const skillsHtml = job.skills.slice(0, 3).map(s => `<span class="skill-micro-badge">${escapeHTML(s)}</span>`).join('');

        card.innerHTML = `
          <div class="job-card-top">
            <div class="job-company-badge">
              <div class="company-logo-avatar" style="background: ${job.logoBg};">${job.logo}</div>
              <div class="company-meta-title">
                <h3>${escapeHTML(job.title)}</h3>
                <p>
                  <span>🏢 ${escapeHTML(job.company)}</span>
                  <span>•</span>
                  <span>📍 ${escapeHTML(job.location)}</span>
                </p>
              </div>
            </div>
            <span class="status-pill-badge ${statusClass}">
              ${job.isFeatured ? '⭐ ' : ''}${statusLabel}
            </span>
          </div>

          <p class="job-card-desc">${escapeHTML(job.description)}</p>

          <div class="job-card-meta-row">
            <span class="meta-salary">💰 ${job.minSalary} - ${job.maxSalary} ${job.currency}</span>
            <span class="meta-mode-type">💼 ${job.jobTypeLabel} | ${job.workModeLabel}</span>
            <span style="color: #64748B; font-weight: 600;">👥 ${job.applicantsCount} متقدم</span>
          </div>

          <div class="job-ai-match-bar">
            <span class="match-score-text">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              <span>${job.matchScore}% تطابق ذكي</span>
            </span>
            <div class="match-progress-track">
              <div class="match-progress-fill" style="width: ${job.matchScore}%;"></div>
            </div>
          </div>

          <div class="job-card-skills-row">
            ${skillsHtml}
            ${job.skills.length > 3 ? `<span class="skill-micro-badge" style="background:#F1F5F9; color:#475569;">+${job.skills.length - 3}</span>` : ''}
          </div>

          <div class="job-card-actions-row">
            <button type="button" class="btn-job-action btn-job-view" onclick="viewJobDetails(${job.id})" title="معاينة تفاصيل الوظيفة">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              <span>معاينة</span>
            </button>
            <button type="button" class="btn-job-action btn-job-edit" onclick="editJob(${job.id})" title="تعديل بيانات الوظيفة في المحرر">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
              <span>تعديل</span>
            </button>
            <button type="button" class="btn-job-action btn-job-status" onclick="toggleJobStatus(${job.id})" title="تغيير حالة الوظيفة">
              <span>⚡ الحالة</span>
            </button>
            <button type="button" class="btn-job-action btn-job-delete" onclick="deleteJob(${job.id})" title="حذف الوظيفة">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            </button>
          </div>
        `;
        gridContainer.appendChild(card);
      });
    }

    // بناء الجدول المنظم (Table View)
    if (tableBody) {
      tableBody.innerHTML = '';
      filtered.forEach(job => {
        const tr = document.createElement('tr');

        let statusClass = 'status-pill-active';
        let statusLabel = 'نشطة';
        if (job.status === 'review') {
          statusClass = 'status-pill-review';
          statusLabel = 'قيد المراجعة';
        } else if (job.status === 'expired') {
          statusClass = 'status-pill-expired';
          statusLabel = 'منتهية';
        }

        tr.innerHTML = `
          <td>
            <div style="display:flex; align-items:center; gap:10px;">
              <div class="company-logo-avatar" style="width:34px; height:34px; font-size:12px; background:${job.logoBg};">${job.logo}</div>
              <div>
                <strong style="color:#0F172A; display:block;">${escapeHTML(job.title)}</strong>
                <span style="color:#64748B; font-size:11.5px;">${escapeHTML(job.company)}</span>
              </div>
            </div>
          </td>
          <td>
            <span style="display:block; font-weight:600;">${escapeHTML(job.location)}</span>
            <span style="color:#64748B; font-size:11px;">${job.workModeLabel}</span>
          </td>
          <td>
            <span class="tag-badge" style="padding:2px 8px; font-size:11px;">${job.jobTypeLabel}</span>
          </td>
          <td>
            <span style="font-weight:700; color:#059669; font-family:'Poppins',sans-serif;">${job.minSalary} - ${job.maxSalary} ${job.currency}</span>
          </td>
          <td>
            <span style="font-weight:700; color:#2563EB;">${job.applicantsCount} متقدم</span>
          </td>
          <td>
            <span style="font-weight:800; color:#1D4ED8;">${job.matchScore}%</span>
          </td>
          <td>
            <span class="status-pill-badge ${statusClass}">${job.isFeatured ? '⭐ ' : ''}${statusLabel}</span>
          </td>
          <td>
            <div style="display:flex; align-items:center; justify-content:center; gap:6px;">
              <button type="button" class="btn-job-action btn-job-view" onclick="viewJobDetails(${job.id})" style="padding:4px 8px;">معاينة</button>
              <button type="button" class="btn-job-action btn-job-edit" onclick="editJob(${job.id})" style="padding:4px 8px;">تعديل</button>
              <button type="button" class="btn-job-action btn-job-delete" onclick="deleteJob(${job.id})" style="padding:4px 8px;">✕</button>
            </div>
          </td>
        `;
        tableBody.appendChild(tr);
      });
    }
  }

  // 11. تفاصيل الوظيفة في الـ Modal
  window.viewJobDetails = function (jobId) {
    const job = jobsData.find(j => j.id === jobId);
    if (!job) return;

    selectedJobForModal = job;
    const modal = document.getElementById('modalJobDetails');
    const headerTitle = document.getElementById('jdModalHeaderTitle');
    const content = document.getElementById('jdModalContent');

    if (headerTitle) headerTitle.textContent = job.title;

    if (content) {
      const skillsHtml = job.skills.map(s => `<span class="tag-badge">✓ ${escapeHTML(s)}</span>`).join('');

      content.innerHTML = `
        <div class="job-detail-grid">
          <div class="jd-header-box">
            <div class="company-logo-avatar" style="width:52px; height:52px; font-size:18px; background:${job.logoBg};">${job.logo}</div>
            <div>
              <h3 style="margin:0 0 4px; font-size:18px; color:#0F172A; font-weight:800;">${escapeHTML(job.title)}</h3>
              <p style="margin:0; color:#64748B; font-size:13px; font-weight:600;">
                🏢 ${escapeHTML(job.company)} • 📍 ${escapeHTML(job.location)}
              </p>
            </div>
          </div>

          <div class="jd-meta-tags-row">
            <span class="jd-meta-pill">💼 نوع الدوام: <b>${job.jobTypeLabel}</b></span>
            <span class="jd-meta-pill">📍 نمط العمل: <b>${job.workModeLabel}</b></span>
            <span class="jd-meta-pill" style="color:#059669;">💰 الراتب: <b>${job.minSalary} - ${job.maxSalary} ${job.currency}</b></span>
            <span class="jd-meta-pill" style="color:#2563EB;">🤖 التوافق الذكي: <b>${job.matchScore}%</b></span>
            <span class="jd-meta-pill">👥 المتقدمين: <b>${job.applicantsCount} طالب</b></span>
          </div>

          <div>
            <h4 class="jd-section-title">الوصف الوظيفي والمسؤوليات:</h4>
            <p class="jd-section-body">${escapeHTML(job.description)}</p>
          </div>

          <div>
            <h4 class="jd-section-title">المؤهلات والشروط المطلوبة:</h4>
            <p class="jd-section-body">${escapeHTML(job.requirements)}</p>
          </div>

          <div>
            <h4 class="jd-section-title">المهارات التقنية والمهنية المرتبطة:</h4>
            <div class="tags-cloud-wrapper">${skillsHtml}</div>
          </div>

          <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:12px 16px; display:flex; justify-content:space-between; align-items:center; font-size:12px; color:#64748B;">
            <span>📅 تاريخ النشر: <b style="color:#0F172A;">${job.publishDate}</b></span>
            <span>⏰ آخر موعد للتقديم: <b style="color:#DC2626;">${job.deadline}</b></span>
          </div>
        </div>
      `;
    }

    if (modal) modal.classList.add('active');
  };

  window.closeJobDetailsModal = function () {
    const modal = document.getElementById('modalJobDetails');
    if (modal) modal.classList.remove('active');
    selectedJobForModal = null;
  };

  window.editJobFromModal = function () {
    if (!selectedJobForModal) return;
    const id = selectedJobForModal.id;
    closeJobDetailsModal();
    editJob(id);
  };

  window.toggleJobStatusFromModal = function () {
    if (!selectedJobForModal) return;
    const id = selectedJobForModal.id;
    toggleJobStatus(id);
    viewJobDetails(id);
  };

  // 12. تعديل الوظيفة (نقل البيانات للمحرر)
  window.editJob = function (jobId) {
    const job = jobsData.find(j => j.id === jobId);
    if (!job) return;

    // ملء بيانات الوظيفة في حقول النموذج
    const titleInput = document.getElementById('jobTitle');
    const companyInput = document.getElementById('companyName');
    const shortDesc = document.getElementById('jobShortDescription');
    const detailedDesc = document.getElementById('jobDetailedDescription');
    const minSalary = document.getElementById('minSalary');
    const maxSalary = document.getElementById('maxSalary');

    if (titleInput) titleInput.value = job.title;
    if (companyInput) companyInput.value = job.company;
    if (shortDesc) shortDesc.value = job.description;
    if (detailedDesc) detailedDesc.value = job.description + '\n\nالمتطلبات والشروط:\n' + job.requirements;
    if (minSalary) minSalary.value = job.minSalary;
    if (maxSalary) maxSalary.value = job.maxSalary;

    // التبديل إلى محرر الوظيفة
    switchView('create');
    updateReadinessScore();
    showToast(`تم فتح محرر الوظيفة لتعديل: ${job.title}`);
  };

  // 13. تبديل حالة الوظيفة (تنشيط / إيقاف / أرشفة)
  window.toggleJobStatus = function (jobId) {
    const job = jobsData.find(j => j.id === jobId);
    if (!job) return;

    if (job.status === 'review') {
      job.status = 'active';
      showToast(`⚡ تم اعتماد وتفعيل وظيفة: ${job.title}`);
    } else if (job.status === 'active') {
      job.status = 'expired';
      showToast(`📁 تم أرشفة وظيفة: ${job.title}`);
    } else {
      job.status = 'active';
      showToast(`✅ تم إعادة تفعيل وظيفة: ${job.title}`);
    }

    renderJobsList();
  };

  // 14. حذف الوظيفة
  window.deleteJob = function (jobId) {
    const job = jobsData.find(j => j.id === jobId);
    if (!job) return;

    if (confirm(`هل أنت متأكد من رغبتك في حذف فرصة عمل "${job.title}"؟`)) {
      jobsData = jobsData.filter(j => j.id !== jobId);
      renderJobsList();
      showToast(`تم حذف الوظيفة "${job.title}" بنجاح`);
    }
  };

  // 15. أزرار الاختيار الكبسولية (Pill Buttons)
  function initPillSelectors() {
    const pillGroups = document.querySelectorAll('.pills-group');
    pillGroups.forEach(group => {
      const pills = group.querySelectorAll('.pill-option-btn');
      pills.forEach(pill => {
        pill.addEventListener('click', function () {
          if (!group.dataset.multi) {
            pills.forEach(p => p.classList.remove('selected'));
            this.classList.add('selected');
          } else {
            this.classList.toggle('selected');
          }
          updateReadinessScore();
        });
      });
    });
  }

  // 16. بطاقات نمط العمل (Work Mode Cards)
  function initWorkModeCards() {
    const cards = document.querySelectorAll('.work-mode-card');
    cards.forEach(card => {
      card.addEventListener('click', function () {
        cards.forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        updateReadinessScore();
      });
    });
  }

  // 17. مربعات اختيار المزايا (Perks & Benefits)
  function initPerksCheckboxes() {
    const labels = document.querySelectorAll('.perk-checkbox-label');
    labels.forEach(label => {
      label.addEventListener('click', function (e) {
        const checkbox = this.querySelector('input[type="checkbox"]');
        if (e.target !== checkbox) {
          checkbox.checked = !checkbox.checked;
        }
        if (checkbox.checked) {
          this.classList.add('checked');
        } else {
          this.classList.remove('checked');
        }
      });
    });
  }

  // 18. شريط التنسيق البسيط للنصوص (Rich Text Toolbar)
  function initRichToolbar() {
    const textarea = document.getElementById('jobDetailedDescription');
    if (!textarea) return;

    const toolbarBtns = document.querySelectorAll('.toolbar-btn');
    toolbarBtns.forEach(btn => {
      btn.addEventListener('click', function () {
        const action = this.dataset.action;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);

        let replacement = '';
        switch (action) {
          case 'bold':
            replacement = `**${selectedText || 'نص عريض'}**`;
            break;
          case 'italic':
            replacement = `*${selectedText || 'نص مائل'}*`;
            break;
          case 'underline':
            replacement = `<u>${selectedText || 'نص تحته خط'}</u>`;
            break;
          case 'bullet':
            replacement = `\n• ${selectedText || 'نقطة رئيسية'}`;
            break;
          case 'number':
            replacement = `\n1. ${selectedText || 'عنصر مرقم'}`;
            break;
          case 'link':
            replacement = `[${selectedText || 'عنوان الرابط'}](https://)`;
            break;
          default:
            return;
        }

        textarea.setRangeText(replacement, start, end, 'end');
        textarea.focus();
        updateReadinessScore();
      });
    });
  }

  // 19. إدارة جدول المهارات (Skills Management Engine)
  window.renderSkillsTable = function () {
    const tbody = document.getElementById('skillsTableBody');
    const totalWeightEl = document.getElementById('totalSkillsWeight');
    if (!tbody) return;

    tbody.innerHTML = '';
    let totalWeight = 0;

    skillsData.forEach(skill => {
      totalWeight += skill.weight;
      const tr = document.createElement('tr');

      let importanceClass = 'badge-must';
      if (skill.importance === 'important') importanceClass = 'badge-important';
      if (skill.importance === 'nice') importanceClass = 'badge-nice';

      tr.innerHTML = `
        <td>
          <div class="skill-name-cell">
            <span class="skill-bullet"></span>
            <span>${escapeHTML(skill.name)}</span>
          </div>
        </td>
        <td>
          <span class="badge-importance ${importanceClass}">${skill.importanceLabel}</span>
        </td>
        <td>
          <span class="badge-category">${skill.category}</span>
        </td>
        <td>
          <div class="weight-cell">
            <span class="weight-pct-pill">${skill.weight}%</span>
            <div class="weight-progress-track">
              <div class="weight-progress-bar" style="width: ${skill.weight}%;"></div>
            </div>
          </div>
        </td>
        <td>
          <button type="button" class="skill-action-btn" onclick="removeSkill(${skill.id})" title="حذف المهارة">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
          </button>
        </td>
      `;
      tbody.appendChild(tr);
    });

    if (totalWeightEl) {
      totalWeightEl.textContent = `${totalWeight}%`;
    }

    updateReadinessScore();
  };

  window.removeSkill = function (id) {
    skillsData = skillsData.filter(s => s.id !== id);
    renderSkillsTable();
    showToast('تم حذف المهارة من قائمة التوافق');
  };

  window.openAddSkillModal = function () {
    const modal = document.getElementById('modalAddSkill');
    if (modal) modal.classList.add('active');
  };

  window.closeAddSkillModal = function () {
    const modal = document.getElementById('modalAddSkill');
    if (modal) modal.classList.remove('active');
  };

  window.submitNewSkill = function (e) {
    if (e) e.preventDefault();
    const nameInput = document.getElementById('modalSkillName');
    const impSelect = document.getElementById('modalSkillImportance');
    const catSelect = document.getElementById('modalSkillCategory');
    const weightInput = document.getElementById('modalSkillWeight');

    const name = nameInput.value.trim();
    if (!name) {
      alert('يرجى إدخال اسم المهارة');
      return;
    }

    let impLabel = 'أساسية (Must)';
    if (impSelect.value === 'important') impLabel = 'مهمة (Important)';
    if (impSelect.value === 'nice') impLabel = 'إضافية (Nice-to-have)';

    const newSkill = {
      id: Date.now(),
      name: name,
      importance: impSelect.value,
      importanceLabel: impLabel,
      category: catSelect.value,
      weight: parseInt(weightInput.value) || 10
    };

    skillsData.push(newSkill);
    renderSkillsTable();
    closeAddSkillModal();

    nameInput.value = '';
    weightInput.value = '15';
    showToast('تمت إضافة المهارة الجديدة بنجاح');
  };

  // 20. إضافة وحذف الوسوم (Tags Add/Remove)
  window.removeTagBadge = function (btn) {
    const badge = btn.closest('.tag-badge');
    if (badge) {
      badge.remove();
      updateReadinessScore();
    }
  };

  window.promptAddTag = function (containerId, defaultPlaceholder) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const val = prompt(defaultPlaceholder || 'أدخل القيمة الجديدة:');
    if (val && val.trim()) {
      const badge = document.createElement('span');
      badge.className = 'tag-badge';
      badge.innerHTML = `
        <span>${escapeHTML(val.trim())}</span>
        <button type="button" class="tag-remove-btn" onclick="removeTagBadge(this)" title="إزالة">×</button>
      `;
      const addBtn = container.querySelector('.tag-add-btn');
      if (addBtn) {
        container.insertBefore(badge, addBtn);
      } else {
        container.appendChild(badge);
      }
      updateReadinessScore();
    }
  };

  // 21. مراقبة الحقول وحساب الجاهزية الذكية
  function initFormValidationObserver() {
    const inputs = document.querySelectorAll('.form-input, .form-textarea, .form-select');
    inputs.forEach(input => {
      input.addEventListener('input', updateReadinessScore);
    });
  }

  function updateReadinessScore() {
    let score = 50;
    const title = document.getElementById('jobTitle')?.value.trim();
    const company = document.getElementById('companyName')?.value.trim();
    if (title && company) score += 10;

    const desc = document.getElementById('jobShortDescription')?.value.trim();
    const detailedDesc = document.getElementById('jobDetailedDescription')?.value.trim();
    if (desc && detailedDesc) score += 10;

    if (skillsData.length >= 3) score += 10;

    const minSalary = document.getElementById('minSalary')?.value;
    if (minSalary && parseInt(minSalary) > 0) score += 5;

    if (score > 100) score = 100;

    const pctEl = document.getElementById('aiReadinessPct');
    const ringEl = document.getElementById('aiReadinessRing');
    if (pctEl) pctEl.textContent = `${score}%`;

    if (ringEl) {
      const offset = 283 - (283 * score) / 100;
      ringEl.style.strokeDashoffset = offset;
    }
  }

  // 22. النوافذ المنبثقة التفاعلية (Modals)
  function initModals() {
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => {
      backdrop.addEventListener('click', function (e) {
        if (e.target === this) {
          this.classList.remove('active');
        }
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        backdrops.forEach(b => b.classList.remove('active'));
      }
    });
  }

  window.openStudentPreviewModal = function () {
    const modal = document.getElementById('modalStudentPreview');
    if (!modal) return;

    const title = document.getElementById('jobTitle')?.value.trim() || 'مهندس ذكاء اصطناعي وتعلّم آلي (AI Engineer)';
    const company = document.getElementById('companyName')?.value.trim() || 'NextStep Technologies';
    const shortDesc = document.getElementById('jobShortDescription')?.value.trim() || 'فرصة واعدة لتطوير نماذج الذكاء الاصطناعي والتوصيات الأكاديمية.';
    const minSal = document.getElementById('minSalary')?.value || '12,000';
    const maxSal = document.getElementById('maxSalary')?.value || '18,000';
    const selectedMode = document.querySelector('.work-mode-card.selected .mode-title')?.textContent.trim() || 'عن بعد بالكامل (Remote)';
    const selectedType = document.querySelector('#experiencePills .pill-option-btn.selected')?.textContent.trim() || 'مبتدئ / واعد (1-3 سنوات)';

    const spTitle = document.getElementById('spJobTitle');
    const spCompany = document.getElementById('spCompanyName');
    const spDesc = document.getElementById('spShortDesc');
    const spSal = document.getElementById('spSalary');
    const spMode = document.getElementById('spWorkMode');
    const spType = document.getElementById('spJobType');

    if (spTitle) spTitle.textContent = title;
    if (spCompany) spCompany.textContent = company;
    if (spDesc) spDesc.textContent = shortDesc;
    if (spSal) spSal.textContent = `${minSal} - ${maxSal} ريال سعودي`;
    if (spMode) spMode.textContent = selectedMode;
    if (spType) spType.textContent = selectedType;

    const skillsContainer = document.getElementById('spSkillsContainer');
    if (skillsContainer) {
      skillsContainer.innerHTML = '';
      skillsData.forEach(s => {
        const span = document.createElement('span');
        span.className = 'tag-badge';
        span.textContent = `${s.name} (${s.weight}%)`;
        skillsContainer.appendChild(span);
      });
    }

    modal.classList.add('active');
  };

  window.closeStudentPreviewModal = function () {
    const modal = document.getElementById('modalStudentPreview');
    if (modal) modal.classList.remove('active');
  };

  window.saveDraftJob = function () {
    showToast('⚠️ حفظ المسودة غير مربوط بالخادم بعد.'); // TODO: POST إلى مسار حفظ المسودة
  };

  window.publishJobNow = function () {
    const title = document.getElementById('jobTitle')?.value.trim();
    const company = document.getElementById('companyName')?.value.trim();

    if (!title || !company) {
      alert('يرجى ملء الحقول الإلزامية: المسمى الوظيفي واسم الشركة.');
      return;
    }

    showToast('⚠️ النشر غير مربوط بالخادم بعد؛ لم يُحفظ شيء.'); // TODO: POST إلى مسار النشر
    setTimeout(() => {
      switchView('list');
      resetJobFilter();
    }, 1500);
  };

  // 23. إشعارات التوست العائمة الموحدة (Toast Engine)
  window.showToast = function (msg) {
    let toast = document.getElementById('nsGlobalToast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'nsGlobalToast';
      toast.style.cssText = `
        position: fixed;
        bottom: 80px;
        right: 30px;
        background: #0B1B34;
        color: #FFFFFF;
        padding: 12px 22px;
        border-radius: 12px;
        font-family: 'Cairo', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        box-shadow: 0 10px 25px rgba(11, 27, 52, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.15);
        z-index: 100000;
        opacity: 0;
        transform: translateY(15px);
        transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        align-items: center;
        gap: 10px;
        direction: rtl;
      `;
      document.body.appendChild(toast);
    }

    toast.innerHTML = `
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
      <span>${msg}</span>
    `;
    toast.style.opacity = '1';
    toast.style.transform = 'translateY(0)';

    clearTimeout(toast._timeout);
    toast._timeout = setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(15px)';
    }, 3500);
  };

  function escapeHTML(str) {
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

})();