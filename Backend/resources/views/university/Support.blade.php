<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الدعم الفني — لوحة تحكم الإدارة | NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- ====== CSS ====== -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/support.css') }}">
</head>
<body data-page="support">

<!-- ======================= TOP BAR ======================= -->
<header class="admin-topbar" id="adminTopbar"></header>

<!-- ======================= LAYOUT ======================= -->
<div class="admin-layout">

  <!-- ====== SIDEBAR ====== -->
  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <!-- ====== MAIN CONTENT ====== -->
  <main class="admin-main admin-main-content">

    <!-- ====== PAGE HEADER ====== -->
    <div class="admin-page-head">
      <div>
        <h1>الدعم الفني</h1>
        <p>تابع تذاكر الدعم اللي فتحتها، أو افتح تذكرة جديدة.</p>
      </div>
      <span class="ai-badge">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h7v8l10-12h-7z"/></svg>
        بواسطة AI
      </span>
    </div>

    <!-- ====== STATS (تذاكري أنا بس) ====== -->
    <div class="support-stats-grid">
      <div class="support-stat-card">
        <div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 2-3 4"/><path d="M12 17h.01"/></svg></div>
        <div><span class="stat-number" id="totalTickets">0</span><span class="stat-label">إجمالي تذاكري</span></div>
      </div>
      <div class="support-stat-card">
        <div class="stat-icon amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01"/></svg></div>
        <div><span class="stat-number" id="openTickets">0</span><span class="stat-label">مفتوحة</span></div>
      </div>
      <div class="support-stat-card">
        <div class="stat-icon purple"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="10"/></svg></div>
        <div><span class="stat-number" id="inProgressTickets">0</span><span class="stat-label">قيد المعالجة</span></div>
      </div>
      <div class="support-stat-card">
        <div class="stat-icon mint"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></div>
        <div><span class="stat-number" id="closedTickets">0</span><span class="stat-label">مغلقة</span></div>
      </div>
    </div>

    <!-- ====== FILTER ====== -->
    <div class="support-filter-bar">
      <select id="supportFilterStatus">
        <option value="all">جميع التذاكر</option>
        <option value="open">مفتوحة</option>
        <option value="in-progress">قيد المعالجة</option>
        <option value="closed">مغلقة</option>
      </select>
      <input type="text" id="supportSearch" placeholder="بحث عن تذكرة...">
      <button type="button" class="btn-cancel-outline" id="viewSavedTicketsBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
        التذاكر المحفوظة <span id="savedTicketsCount">(0)</span>
      </button>
      <button type="button" class="btn-save-primary" id="newTicketBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 5v14M5 12h14"/></svg>
        إنشاء تذكرة دعم
      </button>
    </div>

    <!-- ====== TICKETS TABLE (تذاكري أنا بس) ====== -->
    <div class="admin-panel">
      <div class="tickets-table-wrap">
        <table class="tickets-table">
          <thead>
            <tr>
              <th>#</th>
              <th>الطلب</th>
              <th>الأولوية</th>
              <th>الحالة</th>
              <th>وقت الإرسال</th>
              <th>إجراءات</th>
            </tr>
          </thead>
          <tbody id="ticketsTableBody">
            {{-- سيتم تعبئته بواسطة JavaScript --}}
          </tbody>
        </table>
      </div>
      <div id="ticketsEmptyState"></div>
    </div>

    <!-- ====== NEW TICKET MODAL ====== -->
    <div class="app-modal-overlay" id="newTicketModal">
      <div class="app-modal" style="max-width:520px;">
        <div class="filter-modal-header">
          <h3>تذكرة دعم جديدة</h3>
          <button type="button" class="close-modal-btn" id="closeTicketModalBtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="filter-modal-body">
          <div class="field-group">
            <label for="ticketTitle">عنوان التذكرة</label>
            <input type="text" id="ticketTitle" placeholder="مثال: مشكلة في تسجيل الدخول">
          </div>
          <div class="field-group">
            <label for="ticketPriority">الأولوية</label>
            <select id="ticketPriority">
              <option value="medium" selected>متوسطة</option>
              <option value="urgent">عاجلة</option>
            </select>
          </div>
          <div class="field-group">
            <label for="ticketDescription">الوصف</label>
            <textarea id="ticketDescription" rows="4" placeholder="شرح المشكلة بالتفصيل..."></textarea>
          </div>
        </div>
        <div class="filter-modal-footer">
          <button type="button" class="btn-cancel-outline" id="cancelTicketBtn">إلغاء</button>
          <button type="button" class="btn-cancel-outline" id="saveDraftBtn">حفظ تذكرة</button>
          <button type="button" class="btn-save-primary" id="submitTicketBtn">إرسال التذكرة</button>
        </div>
      </div>
    </div>

    <!-- ====== SAVED TICKETS MODAL ====== -->
    <div class="app-modal-overlay" id="savedTicketsModal">
      <div class="app-modal" style="max-width:520px;">
        <div class="filter-modal-header">
          <h3>التذاكر المحفوظة</h3>
          <button type="button" class="close-modal-btn" id="closeSavedTicketsModalBtn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="filter-modal-body" id="savedTicketsList">
          {{-- سيتم تعبئته بواسطة JavaScript --}}
        </div>
      </div>
    </div>

  </main>
</div>

<!-- ====== SCRIPTS ====== -->
<script>
  (function() {
    'use strict';

    // ================================================================
    // بيانات حقيقية جاية من SupportDashboardController
    // ================================================================
    var ticketsData = @json($tickets ?? []);

    var ticketIdCounter = ticketsData.length ? Math.max.apply(null, ticketsData.map(function(t){ return t.id; })) + 1 : 1;

    // ================================================================
    // SAVED TICKETS (DRAFTS) — الآن من قاعدة البيانات (بدون localStorage)
    // ================================================================
    var currentDraftId = null;
    var savedTicketsData = [];

    function loadSavedTickets() {
      fetch(window.NextStepRoutes.supportDrafts, {
        method: 'GET',
        headers: { 'Accept': 'application/json' }
      })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (!data.success) return;

          savedTicketsData = data.drafts || [];

          var countElement = document.getElementById('savedTicketsCount');
          if (countElement) {
            countElement.textContent = '(' + savedTicketsData.length + ')';
          }

          renderSavedTickets();
        })
        .catch(function(err) {
          console.error('فشل تحميل التذاكر المحفوظة:', err);
        });
    }

    function renderSavedTickets() {
      var container = document.getElementById('savedTicketsList');
      if (!container) return;

      container.innerHTML = '';

      if (!savedTicketsData.length) {
        container.innerHTML = `
          <div class="empty-state">
            <div class="empty-state-icon">📂</div>
            <h3>لا توجد تذاكر محفوظة</h3>
            <p>التذاكر التي تحفظينها ستظهر هنا.</p>
          </div>
        `;
        return;
      }

      savedTicketsData.forEach(function(ticket) {
        var item = document.createElement('div');
        item.className = 'saved-ticket-item';

        item.innerHTML = `
          <div class="saved-ticket-content">
            <div class="saved-ticket-title">${escapeHtml(ticket.title)}</div>
            <div class="saved-ticket-description">${escapeHtml(ticket.description)}</div>
            <div class="saved-ticket-meta">
              <span>الأولوية: ${ticket.priority === 'urgent' ? 'عاجلة' : 'متوسطة'}</span>
              <span>${ticket.created || ''}</span>
            </div>
          </div>
          <button type="button" class="saved-ticket-open" data-id="${ticket.id}">متابعة</button>
        `;

        container.appendChild(item);
      });

      container.querySelectorAll('.saved-ticket-open').forEach(function(button) {
        button.addEventListener('click', function() {
          var id = Number(button.getAttribute('data-id'));
          openDraft(id);
        });
      });
    }

    function openDraft(id) {
      var draft = savedTicketsData.find(function(ticket) {
        return Number(ticket.id) === Number(id);
      });
      if (!draft) return;

      currentDraftId = draft.id;

      document.getElementById('ticketTitle').value = draft.title || '';
      document.getElementById('ticketDescription').value = draft.description || '';
      document.getElementById('ticketPriority').value = draft.priority || 'medium';

      // إغلاق نافذة التذاكر المحفوظة وفتح نافذة إنشاء التذكرة
      closeSavedModalFn();
      openModal();
    }

    function escapeHtml(value) {
      return String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    var savedModal = document.getElementById('savedTicketsModal');
    document.getElementById('viewSavedTicketsBtn').addEventListener('click', function() {
      loadSavedTickets();
      savedModal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    });
    function closeSavedModalFn() {
      savedModal.classList.remove('is-open');
      document.body.style.overflow = '';
    }
    document.getElementById('closeSavedTicketsModalBtn').addEventListener('click', closeSavedModalFn);
    savedModal.addEventListener('click', function(e) {
      if (e.target === savedModal) closeSavedModalFn();
    });

    // ================================================================
    // RENDER TICKETS TABLE
    // ================================================================
    function renderTickets(filter, search) {
      var filtered = ticketsData;

      if (filter && filter !== 'all') {
        filtered = filtered.filter(function(t) { return t.status === filter; });
      }

      if (search) {
        var q = search.toLowerCase();
        filtered = filtered.filter(function(t) {
          return t.title.toLowerCase().includes(q) ||
                 t.description.toLowerCase().includes(q);
        });
      }

      document.getElementById('totalTickets').textContent = ticketsData.length;
      document.getElementById('openTickets').textContent = ticketsData.filter(function(t) { return t.status === 'open'; }).length;
      document.getElementById('inProgressTickets').textContent = ticketsData.filter(function(t) { return t.status === 'in-progress'; }).length;
      document.getElementById('closedTickets').textContent = ticketsData.filter(function(t) { return t.status === 'closed'; }).length;

      var body = document.getElementById('ticketsTableBody');
      var emptyState = document.getElementById('ticketsEmptyState');

      if (!filtered.length) {
        body.innerHTML = '';
        emptyState.innerHTML = `
          <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 2-3 4"/><path d="M12 17h.01"/></svg>
            <h4>لا توجد تذاكر</h4>
            <p>لا توجد تذاكر دعم تطابق معايير البحث.</p>
          </div>
        `;
        return;
      }
      emptyState.innerHTML = '';

      var priorityMap = {
        medium: { label: 'متوسطة', class: 'medium' },
        urgent: { label: 'عاجلة', class: 'urgent' }
      };
      var statusMap = {
        open: { label: 'مفتوحة', class: 'rejected' },
        'in-progress': { label: 'قيد المعالجة', class: 'review' },
        closed: { label: 'مغلقة', class: 'done' }
      };

      var html = '';
      filtered.forEach(function(t, i) {
        var p = priorityMap[t.priority] || priorityMap.medium;
        var s = statusMap[t.status] || statusMap.open;
        var sentDisplay = (t.created || '').replace('T', ' — ');
        html += `
          <tr>
            <td>${i + 1}</td>
            <td class="ticket-title-cell"><strong title="${t.description.replace(/"/g, '&quot;')}">${t.title}</strong></td>
            <td><span class="priority-badge ${p.class}">${p.label}</span></td>
            <td><span class="status-pill ${s.class}"><span class="dot"></span> ${s.label}</span></td>
            <td>${sentDisplay}</td>
            <td>
              <div class="ticket-actions-cell">
                ${t.status !== 'closed' ? `<button type="button" class="ticket-close-btn" data-id="${t.id}">إلغاء الطلب</button>` : ''}
              </div>
            </td>
          </tr>
        `;
      });

      body.innerHTML = html;

      document.querySelectorAll('.ticket-close-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
          var id = parseInt(this.dataset.id);
          if (!confirm('هل أنت متأكد من إلغاء هذا الطلب؟')) return;

          fetch(window.NextStepRoutes.supportCloseBase + '/' + id + '/close', {
            method: 'PATCH',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken,
              'Accept': 'application/json'
            }
          })
            .then(function(res) { return res.json(); })
            .then(function(data) {
              if (!data.success) {
                alert('حدث خطأ أثناء إلغاء التذكرة.');
                return;
              }
              var ticket = ticketsData.find(function(t) { return t.id === id; });
              if (ticket) {
                ticket.status = 'closed';
                ticket.updated = data.ticket.updated;
                applyFilters();
              }
            })
            .catch(function(err) {
              console.error('فشل إلغاء التذكرة:', err);
              alert('تعذر الاتصال بالخادم.');
            });
        });
      });
    }

    function applyFilters() {
      var filter = document.getElementById('supportFilterStatus').value;
      var search = document.getElementById('supportSearch').value;
      renderTickets(filter, search);
    }

    document.getElementById('supportFilterStatus').addEventListener('change', applyFilters);
    document.getElementById('supportSearch').addEventListener('input', applyFilters);

    // ================================================================
    // NEW TICKET MODAL
    // ================================================================
    var modal = document.getElementById('newTicketModal');
    var openBtn = document.getElementById('newTicketBtn');
    var closeBtn = document.getElementById('closeTicketModalBtn');
    var cancelBtn = document.getElementById('cancelTicketBtn');
    var submitBtn = document.getElementById('submitTicketBtn');
    var saveDraftBtn = document.getElementById('saveDraftBtn');

    function openModal() {
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    }
    function closeModalFn() {
      modal.classList.remove('is-open');
      document.body.style.overflow = '';
      document.getElementById('ticketTitle').value = '';
      document.getElementById('ticketDescription').value = '';
      currentDraftId = null;
    }

    openBtn.addEventListener('click', function() {
      currentDraftId = null;
      openModal();
    });
    closeBtn.addEventListener('click', closeModalFn);
    cancelBtn.addEventListener('click', closeModalFn);
    modal.addEventListener('click', function(e) {
      if (e.target === modal) closeModalFn();
    });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModalFn();
    });

    submitBtn.addEventListener('click', function() {
      var title = document.getElementById('ticketTitle').value.trim();
      var description = document.getElementById('ticketDescription').value.trim();
      var priority = document.getElementById('ticketPriority').value;

      if (!title || !description) {
        alert('يرجى تعبئة جميع الحقول.');
        return;
      }

      submitBtn.disabled = true;

      // إذا كانت التذكرة مسودة موجودة في قاعدة البيانات، نحولها إلى تذكرة مفتوحة
      if (currentDraftId) {
        fetch(window.NextStepRoutes.supportSendBase + '/' + currentDraftId + '/send', {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken,
            'Accept': 'application/json'
          }
        })
          .then(function(res) { return res.json(); })
          .then(function(data) {
            if (!data.success) {
              alert('حدث خطأ أثناء إرسال التذكرة.');
              return;
            }

            ticketsData.push(data.ticket);
            currentDraftId = null;

            closeModalFn();
            applyFilters();
            loadSavedTickets();
          })
          .catch(function(err) {
            console.error('فشل إرسال المسودة:', err);
            alert('تعذر الاتصال بالخادم.');
          })
          .finally(function() {
            submitBtn.disabled = false;
          });

        return;
      }

      // تذكرة جديدة
      fetch(window.NextStepRoutes.supportStore, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ title: title, description: description, priority: priority })
      })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (!data.success) {
            alert('حدث خطأ أثناء إرسال التذكرة.');
            return;
          }

          ticketsData.push(data.ticket);

          closeModalFn();
          applyFilters();
          loadSavedTickets();
        })
        .catch(function(err) {
          console.error('فشل إرسال التذكرة:', err);
          alert('تعذر الاتصال بالخادم.');
        })
        .finally(function() {
          submitBtn.disabled = false;
        });
    });

    saveDraftBtn.addEventListener('click', function() {
      var title = document.getElementById('ticketTitle').value.trim();
      var description = document.getElementById('ticketDescription').value.trim();
      var priority = document.getElementById('ticketPriority').value;

      if (!title || !description) {
        alert('يرجى تعبئة عنوان التذكرة ووصف المشكلة.');
        return;
      }

      saveDraftBtn.disabled = true;

      fetch(window.NextStepRoutes.supportDraft, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ title: title, description: description, priority: priority })
      })
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (!data.success) {
            alert('حدث خطأ أثناء حفظ التذكرة.');
            return;
          }

          alert('تم حفظ التذكرة بنجاح ضمن التذاكر المحفوظة.');

          currentDraftId = data.ticket.id;

          closeModalFn();
          loadSavedTickets();
        })
        .catch(function(err) {
          console.error('خطأ في حفظ المسودة:', err);
          alert('تعذر الاتصال بالخادم.');
        })
        .finally(function() {
          saveDraftBtn.disabled = false;
        });
    });

    // ================================================================
    // INIT
    // ================================================================
    renderTickets('all', '');
    loadSavedTickets();

  })();
</script>

<!-- ====== HEADER DATA (admin-shell.js) ====== -->
 <script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ route('university.statistics') }}",

    support:       "{{route('university.support')}}",

      supportStore:     "{{ route('university.support.store') }}",
    supportDraft:     "{{ route('university.support.draft') }}",
    supportDrafts:    "{{ route('university.support.drafts') }}",
    supportSendBase:  "{{ url('/university/support') }}",
    supportCloseBase: "{{ url('/university/support') }}",

    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications')}}",
    addProgram:    "{{ route('university.majors') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl: @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png')),

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>

</body>
</html>
