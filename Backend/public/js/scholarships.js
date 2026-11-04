/**
 * NextStep AI — بوابة المنح الدراسية
 * الحفظ يتم بالقاعدة (جدول favorites) عبر fetch
 */

// البيانات جاية من الـ Controller، بدون بيانات وهمية
const scholarships = (window.scholarshipsData || []).map(s => ({ ...s, id: String(s.id) }));

const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;

const state = {
  currentView: 'home',
  listCategory: 'محلية',
  filter: { query: '', field: 'الكل', coverage: 'الكل' },
  aiDrawerOpen: false
};

// ============ أدوات مساعدة ============
function esc(v) {
  return String(v ?? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[c]));
}

const ICON_CHECK = '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>';
const BOOKMARK = '<path d="M6 4.5A2.5 2.5 0 0 1 8.5 2h7A2.5 2.5 0 0 1 18 4.5V21l-6-3-6 3z"/>';

function findScholarship(id) {
  return scholarships.find(s => s.id === String(id));
}
function savedList() {
  return scholarships.filter(s => s.saved);
}

// ============ الحفظ بالقاعدة ============
async function toggleSave(id) {
  const item = findScholarship(id);
  if (!item) return;

  const wasSaved = !!item.saved;
  item.saved = !wasSaved;       // تحديث فوري
  updateUI();

  try {
const res = await fetch(`${window.favoriteToggleUrl}/${encodeURIComponent(id)}/toggle`, {      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': CSRF || '',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    });

    if (res.status === 401 || res.status === 419) {
      item.saved = wasSaved;
      updateUI();
      window.location.href = '/login';
      return;
    }
    if (!res.ok) throw new Error('request failed');

    const data = await res.json();
    item.saved = !!data.favorited;   // القيمة الحقيقية من القاعدة
  } catch (e) {
    item.saved = wasSaved;           // رجّع لو فشل
    alert('تعذّر حفظ المنحة، حاول مرة ثانية.');
  }
  updateUI();
}

// ============ نسبة التوافق ============
function getMatchLevel(match) {
  if (match >= 90) return { className: 'match-high', badgeClass: 'match-high-badge', label: 'توافق عالي' };
  if (match >= 75) return { className: 'match-good', badgeClass: 'match-good-badge', label: 'توافق جيد' };
  if (match >= 50) return { className: 'match-medium', badgeClass: 'match-medium-badge', label: 'توافق متوسط' };
  return { className: 'match-low', badgeClass: 'match-low-badge', label: 'توافق منخفض' };
}

function renderMatchRing(match) {
  const { className, badgeClass, label } = getMatchLevel(match);
  const radius = 10;
  const circumference = 2 * Math.PI * radius;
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
    </div>`;
}

// ============ بطاقة المنحة ============
function renderScholarshipCard(item) {
  const isSaved = !!item.saved;
  const isLocal = item.category === 'محلية';
  const searchText = (item.title + ' ' + item.provider + ' ' + item.country + ' ' + item.location).toLowerCase();

  return `
    <article class="scholarship-card ${isLocal ? 'local' : ''}" data-id="${esc(item.id)}" data-category="${esc(item.category)}" data-field="${esc(item.field)}" data-coverage="${esc(item.coverage)}" data-search="${esc(searchText)}">
      <div class="card-top">
        <div class="provider-wrap">
          <span class="award-icon">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.5 13.2-1 8.3 4.5-2.5 4.5 2.5-1-8.3"/></svg>
          </span>
          <div>
            <span class="provider">${esc(item.provider)}</span>
            <span class="location"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18-6 3V6l6-3 6 3 6-3v15l-6 3z"/><path d="M9 3v15M15 6v15"/></svg> ${esc(item.location)}</span>
          </div>
        </div>
        <button class="save-button ${isSaved ? 'saved' : ''}" type="button" data-save="${esc(item.id)}" aria-label="حفظ المنحة" title="${isSaved ? 'محفوظة' : 'حفظ المنحة'}">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">${BOOKMARK}${isSaved ? '<path d="m9 10 2 2 4-4"/>' : ''}</svg>
        </button>
      </div>

      <div class="badges">
        <span class="badge">${esc(item.category)}</span>
        <span class="badge ${item.status === 'مفتوحة' ? 'status-open' : 'status-soon'}">${esc(item.status)}</span>
        ${renderMatchRing(Number(item.match) || 0)}
      </div>

      <a href="#scholarships/${esc(item.id)}">
        <h3>${esc(item.title)}</h3>
        <p class="description">${esc(item.description)}</p>
      </a>

      <div class="card-meta">
        <span><small>الدرجة العلمية</small><b>${esc(String(item.degree).split('،')[0])}</b></span>
        <span><small>نوع التغطية</small><b>${esc(item.coverage)}</b></span>
      </div>

      <div class="card-footer">
        <div class="deadline">
          <span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M16 2v4M8 2v4M3 9h18"/></svg> آخر موعد</span>
          <b>${esc(item.deadline)}</b>
        </div>
        <a class="full-button" href="#scholarships/${esc(item.id)}">
          عرض التفاصيل والتقديم
          <svg class="icon icon-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </a>
      </div>
    </article>`;
}

// ============ تحديث الواجهة ============
function updateUI() {
  const count = savedList().length;
  const headerCountEl = document.getElementById('header-saved-count');
  if (headerCountEl) headerCountEl.textContent = count;

  // أزرار الحفظ
  document.querySelectorAll('[data-save]').forEach(btn => {
    const item = findScholarship(btn.dataset.save);
    if (!item) return;
    const isSaved = !!item.saved;
    btn.classList.toggle('saved', isSaved);

    if (btn.classList.contains('save-detail')) {
      btn.innerHTML = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">${BOOKMARK}${isSaved ? '<path d="m9 10 2 2 4-4"/>' : ''}</svg><span>${isSaved ? 'محفوظة في طلباتك' : 'حفظ المنحة'}</span>`;
    } else if (btn.id === 'detail-reminder-btn') {
      btn.textContent = isSaved ? 'تم الحفظ في طلباتك' : 'حفظ وتفعيل التذكير';
    } else if (btn.classList.contains('save-button')) {
      btn.innerHTML = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">${BOOKMARK}${isSaved ? '<path d="m9 10 2 2 4-4"/>' : ''}</svg>`;
    }
  });

  renderHomeRecommended();
  renderScholarshipsList();
  updateHomeSavedPreview();
  updateSavedPageView();
}

function renderHomeRecommended() {
  const grid = document.getElementById('home-recommended-grid');
  if (!grid) return;
  const items = [...scholarships].sort((a, b) => b.match - a.match).slice(0, 4);
  grid.innerHTML = items.map(renderScholarshipCard).join('');
}

function renderScholarshipsList() {
  const grid = document.getElementById('scholarships-list-grid');
  if (!grid) return;
  grid.innerHTML = scholarships.map(renderScholarshipCard).join('');
  filterScholarshipsList();
}

function savedCardMini(s) {
  return `
    <div class="saved-card surface">
      <div class="saved-top">
        <div>
          <span class="provider">${esc(s.provider)}</span>
          <h2>${esc(s.title)}</h2>
        </div>
      </div>
      <a class="link-text" style="display:inline-flex;margin-top:14px" href="#scholarships/${esc(s.id)}">
        عرض التفاصيل
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
      </a>
    </div>`;
}

function updateHomeSavedPreview() {
  const grid = document.getElementById('home-saved-preview-grid');
  const emptyEl = document.getElementById('home-saved-empty');
  if (!grid || !emptyEl) return;

  const list = savedList();
  if (list.length === 0) {
    grid.innerHTML = '';
    emptyEl.classList.remove('is-hidden');
    return;
  }
  emptyEl.classList.add('is-hidden');
  grid.innerHTML = list.slice(0, 3).map(savedCardMini).join('');
}

function updateSavedPageView() {
  const grid = document.getElementById('saved-cards-grid');
  const emptyEl = document.getElementById('saved-empty-state');
  const list = savedList();

  const setText = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
  setText('saved-pill-count', `${list.length} محفوظة`);
  setText('stats-saved-count', list.length);
  setText('stats-active-count', 0);
  setText('stats-completed-count', 0);

  if (!grid || !emptyEl) return;

  if (list.length === 0) {
    grid.innerHTML = '';
    emptyEl.classList.remove('is-hidden');
    return;
  }
  emptyEl.classList.add('is-hidden');
  grid.innerHTML = list.map(s => `
    <section class="surface saved-card">
      <div class="saved-top">
        <div class="saved-title">
          <span class="saved-award">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="m8.5 13.2-1 8.3 4.5-2.5 4.5 2.5-1-8.3"/></svg>
          </span>
          <div>
            <span class="provider">${esc(s.provider)}</span>
            <h2>${esc(s.title)}</h2>
          </div>
        </div>
      </div>
      <div class="saved-meta">
        <span>${esc(s.coverage)}</span>
        <span>
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M16 2v4M8 2v4M3 9h18"/></svg>
          ${esc(s.deadline)}
        </span>
      </div>
      <div class="saved-actions">
        <a class="button button-primary" href="#scholarships/${esc(s.id)}">
          عرض التفاصيل والتقديم
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <button class="square-button" type="button" data-save="${esc(s.id)}" aria-label="إزالة" title="إزالة من المحفوظات">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
    </section>`).join('');
}

// ============ صفحة التفاصيل ============
function populateDetailView(id) {
  const item = findScholarship(id);
  if (!item) return;

  const setText = (elId, v) => { const el = document.getElementById(elId); if (el) el.textContent = v; };

  setText('detail-title', item.title);
  setText('detail-provider-location', `${item.provider} · ${item.location}`);
  setText('detail-description', item.description);
  setText('detail-deadline', item.deadline);
  setText('detail-match-percent', `${item.match}%`);
  setText('detail-degree', String(item.degree).split('،')[0]);
  setText('detail-reminder-deadline', item.deadline);
  setText('detail-badge-cat', item.category);

  const applyLink = document.getElementById('detail-apply-link');
  if (applyLink) applyLink.href = item.applyUrl || '#';

  const badgeStatus = document.getElementById('detail-badge-status');
  if (badgeStatus) {
    badgeStatus.textContent = item.status;
    badgeStatus.className = `badge ${item.status === 'مفتوحة' ? 'status-open' : 'status-soon'}`;
  }

  const matchContainer = document.getElementById('detail-match-container');
  if (matchContainer) matchContainer.innerHTML = renderMatchRing(Number(item.match) || 0);

  const backLink = document.getElementById('detail-back-link');
  if (backLink) backLink.href = item.category === 'دولية' ? '#international' : '#domestic';

  const tags = document.getElementById('detail-tags');
  if (tags) {
    tags.innerHTML = [item.country, item.field, item.coverage]
      .map(t => `<span class="tag">${esc(t)}</span>`).join('');
  }

  const saveBtn = document.getElementById('detail-save-btn');
  const reminderBtn = document.getElementById('detail-reminder-btn');
  if (saveBtn) saveBtn.dataset.save = item.id;
  if (reminderBtn) reminderBtn.dataset.save = item.id;

  const fillList = (elId, arr) => {
    const el = document.getElementById(elId);
    if (el) el.innerHTML = (arr || []).map(b => `<li>${ICON_CHECK}${esc(b)}</li>`).join('');
  };
  fillList('detail-benefits-list', item.benefits);
  fillList('detail-eligibility-list', item.eligibility);

  const docs = document.getElementById('detail-docs-list');
  if (docs) {
    docs.innerHTML = (item.documents || []).map((d, i) => `
      <div class="doc">
        <span class="doc-number">${String(i + 1).padStart(2, '0')}</span>
        ${esc(d)}
        <span class="upload" title="تجهيز المستند"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M8 8l4-4 4 4M5 20h14"/></svg></span>
      </div>`).join('');
  }

  document.title = `${item.title} — NextStep AI`;
  updateUI();
}

// ============ الفلترة ============
function filterScholarshipsList() {
  const query = (state.filter.query || '').trim().toLowerCase();
  const { field, coverage } = state.filter;
  const cards = document.querySelectorAll('#scholarships-list-grid .scholarship-card');
  let visible = 0;

  cards.forEach(card => {
    const ok =
      card.dataset.category === state.listCategory &&
      (!query || (card.dataset.search || '').includes(query)) &&
      (field === 'الكل' || card.dataset.field === field) &&
      (coverage === 'الكل' || card.dataset.coverage === coverage);

    card.classList.toggle('is-hidden', !ok);
    if (ok) visible++;
  });

  const setText = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
  setText('filtered-count', visible);
  setText('list-count', visible);
  document.getElementById('list-empty-state')?.classList.toggle('is-hidden', visible !== 0);
}

function resetFilters() {
  state.filter = { query: '', field: 'الكل', coverage: 'الكل' };
  const q = document.getElementById('filter-query');
  const f = document.getElementById('filter-field');
  const c = document.getElementById('filter-coverage');
  if (q) q.value = '';
  if (f) f.value = 'الكل';
  if (c) c.value = 'الكل';
  filterScholarshipsList();
}

function setupListBanner(category) {
  state.listCategory = category;
  const intl = category === 'دولية';

  document.getElementById('list-banner')?.classList.toggle('international', intl);

  const badge = document.getElementById('list-badge');
  if (badge) {
    badge.textContent = intl ? 'تمويل دولي' : 'فرص داخل فلسطين';
    badge.className = `badge ${intl ? '' : 'status-open'}`;
  }
  const title = document.getElementById('list-title');
  if (title) title.textContent = intl ? 'المنح الدولية للطلبة الفلسطينيين' : 'المنح وإعفاءات الجامعات في فلسطين';
  const desc = document.getElementById('list-desc');
  if (desc) {
    desc.textContent = intl
      ? 'فرص موثوقة للدراسة في الخارج، مرتبة لتجد البرنامج الأنسب لتخصصك وخطتك المستقبلية.'
      : 'اكتشف فرص الدعم الأكاديمي والمالي الأقرب إليك، مع معلومات واضحة ومواعيد محدثة.';
  }
  filterScholarshipsList();
}

// ============ التنقل ============
function switchView(viewName) {
  state.currentView = viewName;
  document.querySelectorAll('.page-view').forEach(el => el.classList.remove('active'));

  document.querySelectorAll('[data-nav]').forEach(link => {
    link.classList.toggle('active', link.dataset.nav === viewName);
  });

  if (viewName === 'home') {
    document.getElementById('view-home')?.classList.add('active');
    document.title = 'NextStep AI — بوابة المنح الدراسية';
  } else if (viewName === 'domestic' || viewName === 'international') {
    document.getElementById('view-list')?.classList.add('active');
    setupListBanner(viewName === 'domestic' ? 'محلية' : 'دولية');
    document.title = (viewName === 'domestic' ? 'المنح المحلية' : 'المنح الدولية') + ' — NextStep AI';
  } else if (viewName === 'detail') {
    document.getElementById('view-detail')?.classList.add('active');
  } else if (viewName === 'saved') {
    document.getElementById('view-saved')?.classList.add('active');
    document.title = 'المنح المحفوظة — NextStep AI';
  }

  document.getElementById('scholarshipSidebar')?.classList.remove('open');
  document.getElementById('sidebarDrawerOverlay')?.classList.remove('open');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function handleRoute() {
  const hash = window.location.hash || '#home';

  if (hash.startsWith('#scholarships/')) {
    const id = hash.replace('#scholarships/', '');
    populateDetailView(id);
    switchView('detail');
  } else if (hash === '#domestic') switchView('domestic');
  else if (hash === '#international') switchView('international');
  else if (hash === '#saved') switchView('saved');
  else switchView('home');

  updateUI();
}

// ============ التهيئة ============
function init() {
  document.addEventListener('click', e => {
    // حفظ / إزالة
    const saveBtn = e.target.closest('[data-save]');
    if (saveBtn) {
      e.preventDefault();
      e.stopPropagation();
      if (saveBtn.dataset.save) toggleSave(saveBtn.dataset.save);
      return;
    }

    // المرشد الذكي
    if (e.target.closest('#btn-open-ai-advisor') || e.target.closest('#btn-sidebar-ai-advisor') || e.target.closest('#fab-ai-advisor')) {
      e.preventDefault();
      state.aiDrawerOpen = !state.aiDrawerOpen;
      document.getElementById('ai-advisor-drawer')?.classList.toggle('open', state.aiDrawerOpen);
      return;
    }
    if (e.target.closest('#btn-close-ai-drawer')) {
      e.preventDefault();
      state.aiDrawerOpen = false;
      document.getElementById('ai-advisor-drawer')?.classList.remove('open');
      return;
    }

    // أسئلة سريعة
    const chip = e.target.closest('.prompt-chip');
    if (chip) {
      const bubble = document.querySelector('.chat-bubble-ai');
      if (bubble) {
        bubble.textContent = 'للحصول على إجابة مفصلة، ابدأ محادثة كاملة مع المرشد الذكي من الزر بالأسفل.';
      }
      return;
    }

    // درج الفلتر على الموبايل
    if (e.target.closest('#btnOpenFilterDrawer')) {
      document.getElementById('scholarshipSidebar')?.classList.add('open');
      document.getElementById('sidebarDrawerOverlay')?.classList.add('open');
      return;
    }
    if (e.target.closest('#btnCloseFilterDrawer') || e.target.closest('#sidebarDrawerOverlay')) {
      document.getElementById('scholarshipSidebar')?.classList.remove('open');
      document.getElementById('sidebarDrawerOverlay')?.classList.remove('open');
      return;
    }

    // إعادة ضبط الفلاتر (السايدبار + حالة عدم وجود نتائج)
    if (e.target.closest('#btn-reset-filters') || e.target.closest('#btn-reset-filters-empty')) {
      resetFilters();
    }
  });

  document.getElementById('filter-query')?.addEventListener('input', e => {
    state.filter.query = e.target.value;
    filterScholarshipsList();
  });
  document.getElementById('filter-field')?.addEventListener('change', e => {
    state.filter.field = e.target.value;
    filterScholarshipsList();
  });
  document.getElementById('filter-coverage')?.addEventListener('change', e => {
    state.filter.coverage = e.target.value;
    filterScholarshipsList();
  });

  window.addEventListener('hashchange', handleRoute);
  handleRoute();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
