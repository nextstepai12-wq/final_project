/**
 * admin-dashboard.js
 * منطق التحكم والوظائف التفاعلية للوحة تحكم المشرف — NextStep AI
 * يشمل: فلترة الفترات الزمنية، توليد وتصدير التقارير، الرسوم البيانية، التبويبات، والإشعارات
 */

(function () {
  'use strict';

  // =========================================================================
  // 1. نظام النوافذ المنبثقة: توليد التقرير الشامل (Report Modal)
  // =========================================================================
  window.openReportModal = function () {
    var modal = document.getElementById('modalGenerateReport');
    if (modal) {
      modal.classList.add('open');
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }
  };

  window.closeReportModal = function () {
    var modal = document.getElementById('modalGenerateReport');
    if (modal) {
      modal.classList.remove('open');
      setTimeout(function () {
        if (!modal.classList.contains('open')) {
          modal.style.display = '';
        }
      }, 250);
      document.body.style.overflow = '';
    }
  };

  // =========================================================================
  // 1.1 نافذة تحليل مراحل رحلة الطالب (Funnel Analysis Modal)
  // =========================================================================
  window.openFunnelModal = function () {
    var modal = document.getElementById('modalFunnelAnalysis');
    if (modal) {
      modal.classList.add('open');
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }
  };

  window.closeFunnelModal = function () {
    var modal = document.getElementById('modalFunnelAnalysis');
    if (modal) {
      modal.classList.remove('open');
      setTimeout(function () {
        if (!modal.classList.contains('open')) {
          modal.style.display = '';
        }
      }, 250);
      document.body.style.overflow = '';
    }
  };

  window.exportFunnelAnalyticsReport = function () {
    var funnelTable = document.querySelector('#modalFunnelAnalysis table');
    var periodLabel = document.getElementById('dateFilterText');
    var reportDoc = '<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8">' +
      '<title>تقرير رحلة الطالب — NextStep AI</title>' +
      '<style>body{font-family:sans-serif;padding:32px;direction:rtl}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{padding:10px;border:1px solid #ddd;text-align:right}</style>' +
      '</head><body><h1>تقرير رحلة الطالب</h1><p>الفترة: ' + (periodLabel ? periodLabel.textContent : '') + '</p>' +
      (funnelTable ? funnelTable.outerHTML : '<p>لا تتوفر بيانات للعرض.</p>') +
      '<script>window.onload=function(){window.print();};<\/script></body></html>';

    var blob = new Blob([reportDoc], { type: 'text/html;charset=utf-8' });
    var blobUrl = URL.createObjectURL(blob);
    var printWindow = window.open(blobUrl, '_blank');
    if (!printWindow) {
      var a = document.createElement('a');
      a.href = blobUrl;
      a.download = 'NextStep_Student_Funnel_Analysis_2026.html';
      a.click();
    }
    window.closeFunnelModal();
    window.showToast('تم تصدير تقرير تحليل مراحل رحلة الطالب بنجاح');
  };

  // AI model performance and training history are not stored in the current schema.
  window.openAiTrainingModal = function () {
    var modal = document.getElementById('modalAiTraining');
    if (!modal) return;
    modal.classList.add('open');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  };

  window.closeAiTrainingModal = function () {
    var modal = document.getElementById('modalAiTraining');
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(function () {
      if (!modal.classList.contains('open')) modal.style.display = '';
    }, 250);
    document.body.style.overflow = '';
  };

  window.toggleDateFilterDropdown = function (e) {
    if (e) {
      e.preventDefault();
      e.stopPropagation();
    }
    var wrap = document.getElementById('dateFilterDropdownWrap');
    var btn = document.getElementById('dateFilterDropdownBtn');
    if (wrap && btn) {
      var isOpen = wrap.classList.contains('open');
      if (isOpen) {
        wrap.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
      } else {
        wrap.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
      }
    }
  };

  // =========================================================================
  // 2. نظام التنبيهات العائمة (Toast Notifications)
  // =========================================================================
  window.showToast = function (message) {
    var toast = document.getElementById('dashboardToastNotify');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'dashboardToastNotify';
      toast.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#173873;color:#ffffff;padding:12px 24px;border-radius:12px;font-size:14px;font-family:Cairo,sans-serif;font-weight:600;box-shadow:0 8px 24px rgba(23,56,115,0.25);z-index:9999;transition:all .3s ease;opacity:0;pointer-events:none;display:flex;align-items:center;gap:8px;';
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    requestAnimationFrame(function () {
      toast.style.opacity = '1';
      toast.style.transform = 'translateX(-50%) translateY(-6px)';
    });
    clearTimeout(toast._timer);
    toast._timer = setTimeout(function () {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(-50%)';
    }, 2800);
  };

  // تهيئة الأحداث بعد اكتمال تحميل عناصر الصفحة
  document.addEventListener('DOMContentLoaded', function () {

    // -----------------------------------------------------------------------
    // ربط زر توليد تقرير شامل (النجمة البيضاء والكبسولة الزرقاء)
    // -----------------------------------------------------------------------
    var btnGenerateReport = document.getElementById('btnGenerateReport');
    if (btnGenerateReport) {
      btnGenerateReport.onclick = function (e) {
        if (e) {
          e.preventDefault();
          e.stopPropagation();
        }
        window.openReportModal();
      };
    }

    var modalGen = document.getElementById('modalGenerateReport');
    if (modalGen) {
      modalGen.addEventListener('click', function (e) {
        if (e.target === modalGen) {
          window.closeReportModal();
        }
      });
    }

    // إغلاق المودال بزر Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        if (modalGen && modalGen.classList.contains('open')) {
          window.closeReportModal();
        }
      }
    });

    // اختيار صيغة التقرير في المودال (PDF مقابل Excel)
    var cardPdf = document.getElementById('formatCardPdf');
    var cardExcel = document.getElementById('formatCardExcel');
    if (cardPdf && cardExcel) {
      cardPdf.addEventListener('click', function () {
        cardPdf.classList.add('active');
        cardExcel.classList.remove('active');
        var rPdf = cardPdf.querySelector('input[type="radio"]');
        if (rPdf) rPdf.checked = true;
      });
      cardExcel.addEventListener('click', function () {
        cardExcel.classList.add('active');
        cardPdf.classList.remove('active');
        var rXls = cardExcel.querySelector('input[type="radio"]');
        if (rXls) rXls.checked = true;
      });
    }

    // تنفيذ توليد التقرير وتنزيله فعلياً
    var btnExecReport = document.getElementById('btnExecuteGenerateReport');
    if (btnExecReport) {
      btnExecReport.addEventListener('click', function () {
        var periodEl = document.getElementById('reportPeriodSelect');
        var periodVal = document.getElementById('dateFilterText')?.textContent || '';
        var isPdf = cardPdf ? cardPdf.classList.contains('active') : true;
        var escapeReportText = function (value) {
          return String(value).replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char];
          });
        };
        var reportKpis = Array.from(document.querySelectorAll('.kpi-box')).map(function (card) {
          return {
            label: card.querySelector('.kpi-box-title')?.textContent.trim() || '',
            value: card.querySelector('.kpi-box-val')?.textContent.trim() || ''
          };
        });
        var reportRankings = Array.from(document.querySelectorAll('#popularRanksContainer .rank-row-card')).map(function (row) {
          return Array.from(row.querySelectorAll('.rank-major-title, .rank-faculty-tag, .rank-view-num')).map(function (cell) {
            return cell.textContent.trim();
          });
        });

        btnExecReport.disabled = true;
        var originalHtml = btnExecReport.innerHTML;
        btnExecReport.innerHTML = '<span class="report-spinner" style="display:inline-block;width:14px;height:14px;border:2px solid #ffffff;border-top-color:transparent;border-radius:50%;animation:spin 0.8s linear infinite;margin-left:6px;"></span> <span>جاري تجميع المؤشرات وإنشاء التقرير...</span>';

        setTimeout(function () {
          if (isPdf) {
            // إنشاء تقرير رسمي منسق بصيغة HTML جاهز للطباعة أو الحفظ كـ PDF
            var reportDoc = '<!DOCTYPE html>' +
              '<html lang="ar" dir="rtl">' +
              '<head>' +
              '<meta charset="UTF-8">' +
              '<title>التقرير الأكاديمي الشامل — NextStep AI</title>' +
              '<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">' +
              '<style>' +
              'body{font-family:Cairo,sans-serif;padding:36px 44px;color:#0B1A33;background:#ffffff;direction:rtl;line-height:1.6;margin:0;}' +
              '.header{display:flex;align-items:center;justify-content:space-between;border-bottom:2px solid #2F68FF;padding-bottom:18px;margin-bottom:24px;}' +
              '.brand{font-size:24px;font-weight:800;color:#173873;font-family:Poppins,Cairo;}' +
              '.brand span{color:#35D0FF;}' +
              '.meta{font-size:12px;color:#64748B;text-align:left;}' +
              'h1{font-size:20px;color:#173873;margin-bottom:6px;}' +
              '.badge{display:inline-block;padding:5px 14px;background:#EFF6FF;color:#2F68FF;border-radius:20px;font-size:12.5px;font-weight:700;margin-bottom:22px;}' +
              '.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px;}' +
              '.card{border:1px solid #E2E8F0;border-radius:12px;padding:16px;background:#F8FAFC;}' +
              '.card-val{font-size:24px;font-weight:800;color:#173873;margin-top:4px;font-family:Poppins,Cairo;}' +
              '.card-lbl{font-size:12.5px;color:#64748B;font-weight:600;}' +
              'table{width:100%;border-collapse:collapse;margin-top:16px;font-size:13px;}' +
              'th,td{padding:10px 14px;border:1px solid #E2E8F0;text-align:right;}' +
              'th{background:#F1F5F9;color:#173873;font-weight:700;}' +
              '.footer{margin-top:40px;padding-top:16px;border-top:1px solid #E2E8F0;font-size:11.5px;color:#94A3B8;display:flex;justify-content:space-between;}' +
              '@media print{body{padding:0;}}' +
              '</style>' +
              '</head>' +
              '<body onload="setTimeout(function(){ window.print(); }, 400);">' +
              '<div class="header">' +
              '<div class="brand">NextStep <span>AI</span></div>' +
              '<div class="meta">تاريخ التوليد: ' + new Date().toLocaleDateString('ar-EG') + '<br>النطاق الزمني: ' + periodVal + '</div>' +
              '</div>' +
              '<h1>تقرير الأداء الأكاديمي والتحليلات الشاملة</h1>' +
              '<div class="badge">نظام إدارة التعليم العالي الذكي • لوحة تحكم المشرف</div>' +
              '<div class="grid">' + reportKpis.map(function (kpi) {
                return '<div class="card"><div class="card-lbl">' + escapeReportText(kpi.label) + '</div><div class="card-val">' + escapeReportText(kpi.value) + '</div></div>';
              }).join('') + '</div>' +
              '<h2 style="font-size:16px;color:#173873;margin-top:20px;">السجلات الأكثر ظهورًا في التبويب المحدد</h2>' +
              '<table><thead><tr><th>الترتيب</th><th>العنصر</th><th>التصنيف</th><th>العدد/القيمة</th></tr></thead><tbody>' +
              reportRankings.map(function (row, index) {
                return '<tr><td>' + (index + 1) + '</td><td>' + escapeReportText(row[0] || '') + '</td><td>' + escapeReportText(row[1] || '') + '</td><td>' + escapeReportText(row[2] || '') + '</td></tr>';
              }).join('') +
              '</tbody></table>' +
              '<div class="footer"><div>تم استخراج هذا التقرير تلقائياً بواسطة محرك NextStep AI المعتمد.</div><div>مدير النظام: أحمد التميمي (Admin)</div></div>' +
              '</body>' +
              '</html>';

            var blob = new Blob([reportDoc], { type: 'text/html;charset=utf-8' });
            var blobUrl = URL.createObjectURL(blob);
            var printWindow = window.open(blobUrl, '_blank');
            if (!printWindow) {
              var a = document.createElement('a');
              a.href = blobUrl;
              a.download = 'NextStep_AI_Comprehensive_Report_2026.html';
              a.click();
            }
          } else {
            // تنزيل ملف CSV إحصائي
            var csvRows = [['الترتيب', 'العنصر', 'التصنيف', 'العدد/القيمة']];
            reportRankings.forEach(function (row, index) {
              csvRows.push([index + 1, row[0] || '', row[1] || '', row[2] || '']);
            });
            var csvData = '\uFEFF' + csvRows.map(function (row) {
              return row.map(function (value) { return '"' + String(value).replace(/"/g, '""') + '"'; }).join(',');
            }).join('\n');
            var blobCsv = new Blob([csvData], { type: 'text/csv;charset=utf-8;' });
            var csvUrl = URL.createObjectURL(blobCsv);
            var aCsv = document.createElement('a');
            aCsv.href = csvUrl;
            aCsv.download = 'NextStep_AI_Data_Report_2026.csv';
            aCsv.click();
          }

          btnExecReport.disabled = false;
          btnExecReport.innerHTML = originalHtml;
          window.closeReportModal();
          window.showToast('تم توليد التقرير الشامل بنجاح وتنزيله!');
        }, 800);
      });
    }

    // =========================================================================
    // 3. فلترة الفترة الزمنية مع القائمة المنسدلة التفاعلية (Date Filter Dropdown)
    // =========================================================================
    var dateFilterWrap = document.getElementById('dateFilterDropdownWrap');
    var dateFilterBtn = document.getElementById('dateFilterDropdownBtn');
    var dateFilterText = document.getElementById('dateFilterText');

    function navigateWithDashboardFilters(filters) {
      var params = new URLSearchParams(window.location.search);
      Object.keys(filters).forEach(function (key) {
        if (filters[key] === null || filters[key] === '') params.delete(key);
        else params.set(key, filters[key]);
      });
      var query = params.toString();
      window.location.assign(window.location.pathname + (query ? '?' + query : ''));
    }

    if (dateFilterBtn && dateFilterWrap) {
      dateFilterBtn.onclick = function (e) {
        window.toggleDateFilterDropdown(e);
      };

      var dateOptions = dateFilterWrap.querySelectorAll('.date-filter-option');
      dateOptions.forEach(function (opt) {
        opt.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          var val = opt.getAttribute('data-value');

          if (val === 'custom') {
            var customRange = prompt('أدخل تاريخ البداية والنهاية بصيغة YYYY-MM-DD,YYYY-MM-DD');
            if (customRange) {
              var range = customRange.split(',').map(function (date) { return date.trim(); });
              if (range.length === 2) navigateWithDashboardFilters({ period: 'custom', from: range[0], to: range[1] });
            }
            return;
          }

          dateOptions.forEach(function (o) { o.classList.remove('active'); });
          opt.classList.add('active');
          var optNameEl = opt.querySelector('.option-name');
          var selectedText = optNameEl ? optNameEl.textContent.trim() : 'آخر 90 يومًا';
          if (dateFilterText) {
            dateFilterText.textContent = selectedText;
          }
          dateFilterWrap.classList.remove('open');
          dateFilterBtn.setAttribute('aria-expanded', 'false');

          navigateWithDashboardFilters({ period: val, from: null, to: null });
        });
      });

      document.addEventListener('click', function (e) {
        if (!dateFilterWrap.contains(e.target)) {
          dateFilterWrap.classList.remove('open');
          dateFilterBtn.setAttribute('aria-expanded', 'false');
        }
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && dateFilterWrap.classList.contains('open')) {
          dateFilterWrap.classList.remove('open');
          dateFilterBtn.setAttribute('aria-expanded', 'false');
          dateFilterBtn.focus();
        }
      });
    }

    // =========================================================================
    // 4. التبديل التفاعلي لتبويبات "الأكثر اهتماماً" (Popular Ranks Tabs)
    // =========================================================================
    var popularTabPills = document.getElementById('popularTabPills');
    var popularRanksContainer = document.getElementById('popularRanksContainer');

    var tabContentData = window.AdminDashboardData ? window.AdminDashboardData.popularTabs : {};

    if (popularTabPills && popularRanksContainer) {
      var pillBtns = popularTabPills.querySelectorAll('.tab-pill-btn');
      pillBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          pillBtns.forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
          var key = btn.getAttribute('data-tab');
          var items = tabContentData[key] || [];
          var html = '';
          items.forEach(function (it) {
            html += '<div class="rank-row-card">' +
              '<div class="rank-right-flex">' +
                '<span class="rank-badge-box b' + (items.indexOf(it) + 1) + '">' + (items.indexOf(it) + 1) + '</span>' +
                '<div class="rank-names-col">' +
                  '<span class="rank-major-title">' + it.title + '</span>' +
                  '<span class="rank-faculty-tag">' + it.tag + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="rank-left-stats">' +
                '<span class="rank-view-num">' + it.count + '</span>' +
              '</div>' +
            '</div>';
          });
          popularRanksContainer.innerHTML = html;
        });
      });
    }

    // =========================================================================
    // 5. إدارة القائمة الجانبية للشاشات الصغيرة (Mobile Drawer)
    // =========================================================================
    var mobileMenuBtn = document.getElementById('mobileMenuBtn');
    var sidebarPanelClose = document.getElementById('sidebarPanelClose');
    var mobileSidebarBackdrop = document.getElementById('mobileSidebarBackdrop');
    var sidebarPanel = document.getElementById('sidebarPanel');

    function openSidebar() {
      if (sidebarPanel) sidebarPanel.classList.add('open');
      if (mobileSidebarBackdrop) mobileSidebarBackdrop.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
      if (sidebarPanel) sidebarPanel.classList.remove('open');
      if (mobileSidebarBackdrop) mobileSidebarBackdrop.classList.remove('active');
      document.body.style.overflow = '';
    }

    var btnOpenMobileDrawer = document.getElementById('btnOpenMobileDrawer');
    var mobileNavToggle = document.getElementById('mobileNavToggle');

    if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openSidebar);
    if (mobileNavToggle) mobileNavToggle.addEventListener('click', openSidebar);
    if (btnOpenMobileDrawer) btnOpenMobileDrawer.addEventListener('click', openSidebar);
    if (sidebarPanelClose) sidebarPanelClose.addEventListener('click', closeSidebar);
    if (mobileSidebarBackdrop) mobileSidebarBackdrop.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && sidebarPanel && sidebarPanel.classList.contains('open')) {
        closeSidebar();
      }
    });

    // =========================================================================
    // 6. تحديث البيانات السريع (Topbar Refresh)
    // =========================================================================
    var topbarRefreshBtn = document.getElementById('topbarRefreshBtn');
    var topbarRefreshIcon = document.getElementById('topbarRefreshIcon');
    if (topbarRefreshBtn && topbarRefreshIcon) {
      topbarRefreshBtn.addEventListener('click', function () {
        topbarRefreshIcon.style.transition = 'transform 0.8s ease';
        topbarRefreshIcon.style.transform = 'rotate(360deg)';
        topbarRefreshBtn.disabled = true;
        setTimeout(function () {
          window.location.reload();
        }, 800);
      });
    }

    // =========================================================================
    // 7. القائمة المنسدلة لحساب المشرف في الهيدر (Admin Account Dropdown)
    // =========================================================================
    var accountTrigger = document.getElementById('accountTrigger');
    var accountDropdown = document.getElementById('accountDropdown');

    if (accountTrigger && accountDropdown) {
      accountTrigger.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = accountDropdown.classList.contains('open');
        if (isOpen) {
          accountDropdown.classList.remove('open');
          accountTrigger.setAttribute('aria-expanded', 'false');
        } else {
          accountDropdown.classList.add('open');
          accountTrigger.setAttribute('aria-expanded', 'true');
        }
      });

      document.addEventListener('click', function (e) {
        if (!accountDropdown.contains(e.target) && !accountTrigger.contains(e.target)) {
          accountDropdown.classList.remove('open');
          accountTrigger.setAttribute('aria-expanded', 'false');
        }
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && accountDropdown.classList.contains('open')) {
          accountDropdown.classList.remove('open');
          accountTrigger.setAttribute('aria-expanded', 'false');
          accountTrigger.focus();
        }
      });
    }

    // =========================================================================
    // 8. تأثير الهيدر عند التمرير (Scrolled State)
    // =========================================================================
    var topbarElement = document.querySelector('.global-topbar');
    if (topbarElement) {
      window.addEventListener('scroll', function () {
        if (window.scrollY > 20) {
          topbarElement.classList.add('scrolled');
        } else {
          topbarElement.classList.remove('scrolled');
        }
      }, { passive: true });
    }

    // =========================================================================
    // 9. فلترة مراحل رحلة الطالب (Funnel Cohort Filter Dropdown)
    // =========================================================================
    var btnFunnelFilter = document.getElementById('btnFunnelFilter');
    var funnelFilterWrap = document.getElementById('funnelFilterWrap');

    if (btnFunnelFilter && funnelFilterWrap) {
      btnFunnelFilter.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var isOpen = funnelFilterWrap.classList.contains('open');
        if (isOpen) {
          funnelFilterWrap.classList.remove('open');
          btnFunnelFilter.setAttribute('aria-expanded', 'false');
        } else {
          funnelFilterWrap.classList.add('open');
          btnFunnelFilter.setAttribute('aria-expanded', 'true');
        }
      });

      var funnelOpts = funnelFilterWrap.querySelectorAll('.funnel-filter-opt');
      funnelOpts.forEach(function (opt) {
        opt.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          var cohort = opt.getAttribute('data-cohort') || 'all';
          navigateWithDashboardFilters({ cohort: cohort === 'all' ? null : cohort });
        });
      });

      document.addEventListener('click', function (e) {
        if (!funnelFilterWrap.contains(e.target)) {
          funnelFilterWrap.classList.remove('open');
          btnFunnelFilter.setAttribute('aria-expanded', 'false');
        }
      });
    }

    // =========================================================================
    // 10. تحديث توزيع نشاط الطلاب (Activity Distribution Refresh)
    // =========================================================================
    var btnRefreshActivity = document.getElementById('btnRefreshActivity');
    var refreshActivityIcon = document.getElementById('refreshActivityIcon');

    if (btnRefreshActivity && refreshActivityIcon) {
      btnRefreshActivity.addEventListener('click', function () {
        refreshActivityIcon.style.transition = 'transform 0.8s ease';
        refreshActivityIcon.style.transform = 'rotate(360deg)';
        btnRefreshActivity.disabled = true;
        window.location.reload();
      });
    }

    // =========================================================================
    // 11. رابط عرض سجل الطلاب الكامل
    // =========================================================================
    var btnViewAllStudents = document.getElementById('btnViewAllStudents');
    if (btnViewAllStudents) {
      btnViewAllStudents.addEventListener('click', function (e) {
        window.showToast('جاري فتح سجل الطلاب وإدارة الشؤون الأكاديمية...');
      });
    }

    // =========================================================================
    // 12. إغلاق النوافذ المنبثقة الإضافية بالنقر خارجها أو بزر Escape
    // =========================================================================
    var modalFunnel = document.getElementById('modalFunnelAnalysis');
    var modalAi = document.getElementById('modalAiTraining');

    if (modalFunnel) {
      modalFunnel.addEventListener('click', function (e) {
        if (e.target === modalFunnel) window.closeFunnelModal();
      });
    }

    if (modalAi) {
      modalAi.addEventListener('click', function (e) {
        if (e.target === modalAi) window.closeAiTrainingModal();
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        if (modalFunnel && modalFunnel.classList.contains('open')) window.closeFunnelModal();
        if (modalAi && modalAi.classList.contains('open')) window.closeAiTrainingModal();
        if (funnelFilterWrap && funnelFilterWrap.classList.contains('open')) {
          funnelFilterWrap.classList.remove('open');
          if (btnFunnelFilter) btnFunnelFilter.setAttribute('aria-expanded', 'false');
        }
      }
    });

  });
})();
