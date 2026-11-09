@extends('layouts.app')

@section('title', 'مقالات المنصة | NextStep AI')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/articles.css') }}">
@endpush

@section('content')

  <main class="public-page-wrapper">

    <section class="articles-hero">
      <div class="hero-inner-content">
        <div class="hero-badge">
          <span>✨ مقالات وتوجيهات NextStep AI الأكاديمية</span>
        </div>
        <h1 class="hero-title">مجتمع المعرفة الأكاديمي والمهني</h1>
        <p class="hero-subtitle">
          مقالات وتجارب طلابية، نصائح القبول والمنح الجامعية، واستراتيجيات بناء المسار المهني، تُراجع وتُعتمد من إدارة المنصة قبل النشر.
        </p>

        <div class="hero-stats-row">
          <div class="hero-stat-box">
            <span class="hero-stat-num">{{ $studentArticles->count() }}</span>
            <span class="hero-stat-tag">مقال معتمد</span>
          </div>
        </div>
      </div>
    </section>

    <div class="toolbar-container">
      <div class="search-box-wrap">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" class="search-box-input" id="searchArticlesInput" placeholder="ابحث في عناوين المقالات أو أسماء الكُتاب..." oninput="handleSearch()">
      </div>

      <div class="category-pills-bar">
        <button class="cat-pill active" data-cat="all" onclick="selectCat('all', this)">الكل (جميع المقالات)</button>
        <button class="cat-pill" data-cat="ai-tech" onclick="selectCat('ai-tech', this)">💻 الذكاء الاصطناعي والتقنية</button>
        <button class="cat-pill" data-cat="scholarships" onclick="selectCat('scholarships', this)">🎓 المنح والقبول الجامعي</button>
        <button class="cat-pill" data-cat="career" onclick="selectCat('career', this)">🚀 سوق العمل والمهارات</button>
        <button class="cat-pill" data-cat="student-tips" onclick="selectCat('student-tips', this)">💡 نصائح وتجارب طلابية</button>
        <button class="cat-pill" data-cat="tools" onclick="selectCat('tools', this)">🛠️ أدوات ودراسات حالة</button>
      </div>
    </div>

    <div class="section-title-wrap">
      <h2 class="section-main-heading">أحدث المقالات المعتمدة</h2>
      <span id="articlesDeckCount" style="font-size: 14px; color: var(--text-muted); font-weight: 700;"></span>
    </div>

    <div class="articles-deck-grid" id="articlesDeckGrid"></div>

  </main>

  <div class="reader-modal-overlay" id="articleReaderModal">
    <div class="reader-modal-container">
      <button class="reader-close-btn" onclick="closeReaderModal()">✕</button>
      <img src="" id="readerCoverImg" class="reader-cover-photo" alt="Cover">
      <div class="reader-content-padding">
        <span class="reader-cat-tag" id="readerCatBadge"></span>
        <h1 class="reader-title-heading" id="readerMainTitle"></h1>
        <div class="reader-author-meta-row">
          <div class="author-block">
            <div class="author-circle" id="readerAuthorAvatar"></div>
            <div class="author-text">
              <h5 id="readerAuthorName"></h5>
              <span id="readerAuthorRole"></span>
            </div>
          </div>
          <div style="font-size: 13.5px; color: var(--text-muted); display:flex; gap:12px;">
            <span id="readerDate"></span>
            <span>•</span>
            <span id="readerReadTime"></span>
          </div>
        </div>
        <div class="reader-article-body" id="readerBodyText"></div>

        <div style="border-top:1px solid var(--border); padding-top:20px; margin-top:32px; display:flex; justify-content:flex-end;">
          <button class="btn-read-article" onclick="closeReaderModal()">إغلاق النافذة</button>
        </div>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
<script>
  const DEFAULT_COVER = 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80';

  const esc = s => String(s ?? '').replace(/[&<>"']/g,
    c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  let fullArticlesList = @json($studentArticles);
  let selectedCategory = 'all';

  function renderArticlesDeck(items) {
    const grid = document.getElementById('articlesDeckGrid');
    document.getElementById('articlesDeckCount').textContent = `عرض ${items.length} مقالات`;

    if (items.length === 0) {
      grid.innerHTML = `
        <div style="grid-column: 1 / -1; text-align: center; padding: 50px 20px; background: #fff; border-radius: 20px; border: 1px solid var(--border);">
          <div style="font-size: 42px; margin-bottom: 12px;">📭</div>
          <h3 style="font-size: 19px; font-weight: 800; margin: 0 0 8px;">لا توجد مقالات للعرض حالياً</h3>
          <p style="color: var(--text-muted); font-size: 14.5px; margin: 0;">جرب تغيير كلمة البحث أو التصنيف.</p>
        </div>`;
      return;
    }

    grid.innerHTML = items.map(art => `
      <article class="article-deck-card" onclick="openReaderModal('${esc(art.id)}')">
        <div class="card-thumb-wrap">
          <img src="${esc(art.cover || DEFAULT_COVER)}" alt="${esc(art.title)}" class="card-thumb-img" loading="lazy">
          <span class="card-cat-chip">${esc(art.categoryName)}</span>
          <span class="card-read-chip">⏱️ ${esc(art.readTime)}</span>
        </div>
        <div class="card-content-body">
          <h3 class="card-title-text">${esc(art.title)}</h3>
          <p class="card-excerpt-text">${esc(art.excerpt)}</p>
          <div class="card-meta-bottom">
            <div class="card-author-mini">
              <span class="author-dot-avatar">${esc((art.author || 'ن')[0])}</span>
              <span>${esc(art.author)}</span>
            </div>
            <span>${esc(art.date)}</span>
          </div>
        </div>
      </article>`).join('');
  }

  function selectCat(cat, btn) {
    selectedCategory = cat;
    document.querySelectorAll('.cat-pill').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    handleSearch();
  }

  function handleSearch() {
    const q = (document.getElementById('searchArticlesInput').value || '').trim().toLowerCase();
    const filtered = fullArticlesList.filter(art => {
      const matchCat = selectedCategory === 'all' || art.category === selectedCategory;
      const matchQ = !q ||
        (art.title || '').toLowerCase().includes(q) ||
        (art.excerpt || '').toLowerCase().includes(q) ||
        (art.author || '').toLowerCase().includes(q);
      return matchCat && matchQ;
    });
    renderArticlesDeck(filtered);
  }

  function openReaderModal(id) {
    const art = fullArticlesList.find(a => String(a.id) === String(id));
    if (!art) return;

    document.getElementById('readerCoverImg').src = art.cover || DEFAULT_COVER;
    document.getElementById('readerCatBadge').textContent = art.categoryName;
    document.getElementById('readerMainTitle').textContent = art.title;
    document.getElementById('readerAuthorName').textContent = art.author;
    document.getElementById('readerAuthorAvatar').textContent = (art.author || 'ن')[0];
    document.getElementById('readerAuthorRole').textContent = art.authorRole;
    document.getElementById('readerDate').textContent = art.date;
    document.getElementById('readerReadTime').textContent = art.readTime;
    document.getElementById('readerBodyText').innerHTML = art.content;

    document.getElementById('articleReaderModal').classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeReaderModal() {
    document.getElementById('articleReaderModal').classList.remove('active');
    document.body.style.overflow = '';
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderArticlesDeck(fullArticlesList);
    const modal = document.getElementById('articleReaderModal');
    modal.addEventListener('click', e => { if (e.target === modal) closeReaderModal(); });
  });
</script>
@endpush
