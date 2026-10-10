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
    var reportDoc = '<!DOCTYPE html>' +
      '<html lang="ar" dir="rtl">' +
      '<head>' +
      '<meta charset="UTF-8">' +
      '<title>تقرير تحليل مسار رحلة الطالب — NextStep AI</title>' +
      '<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">' +
      '<style>' +
      'body{font-family:Cairo,sans-serif;padding:36px 44px;color:#0B1A33;background:#ffffff;direction:rtl;line-height:1.6;margin:0;}' +
      '.header{display:flex;align-items:center;justify-content:space-between;border-bottom:2px solid #2F68FF;padding-bottom:18px;margin-bottom:24px;}' +
      '.brand{font-size:24px;font-weight:800;color:#173873;font-family:Poppins,Cairo;}' +
      '.brand span{color:#35D0FF;}' +
      'h1{font-size:20px;color:#173873;margin-bottom:6px;}' +
      'table{width:100%;border-collapse:collapse;margin-top:20px;font-size:13px;}' +
      'th,td{padding:10px 14px;border:1px solid #E2E8F0;text-align:right;}' +
      'th{background:#F1F5F9;color:#173873;font-weight:700;}' +
      '.kpi{display:inline-block;padding:12px 20px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;margin-left:12px;margin-bottom:16px;}' +
      '</style>' +
      '</head>' +
      '<body onload="setTimeout(function(){ window.print(); }, 400);">' +
      '<div class="header">' +
      '<div class="brand">NextStep <span>AI</span></div>' +
      '<div>تاريخ الاستخراج: ' + new Date().toLocaleDateString('ar-EG') + '</div>' +
      '</div>' +
      '<h1>تقرير تحليل مسار رحلة الطالب ونسب التحويل</h1>' +
      '<div class="kpi">معدل التحويل الكلي: <strong>43%</strong></div>' +
      '<div class="kpi">نقطة الانخفاض الحرجة: <strong>إكمال التقييم (-13%)</strong></div>' +
      '<table><thead><tr><th>المرحلة الأكاديمية</th><th>العدد التقديري</th><th>نسبة التحويل</th><th>معدل التسرب</th></tr></thead><tbody>' +
      '<tr><td>1. التسجيل الأولي</td><td>12,450 طالب</td><td>100%</td><td>0%</td></tr>' +
      '<tr><td>2. إكمال الملف الشخصي</td><td>10,707 طالب</td><td>86%</td><td>-14%</td></tr>' +
      '<tr><td>3. بدء اختبار الميول</td><td>8,839 طالب</td><td>71%</td><td>-15%</td></tr>' +
      '<tr><td>4. إكمال التقييم (نقطة حرجة)</td><td>7,221 طالب</td><td>58%</td><td>-13%</td></tr>' +
      '<tr><td>5. استعراض نتائج التوجيه</td><td>6,847 طالب</td><td>55%</td><td>-3%</td></tr>' +
      '<tr><td>6. التفاعل والتقديم الفعلي</td><td>5,353 طالب</td><td>43%</td><td>-12%</td></tr>' +
      '</tbody></table>' +
      '</body>' +
      '</html>';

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

  // =========================================================================
  // 1.2 نافذة محاكاة تحديث التوصيات الشاملة بالذكاء الاصطناعي (AI Training Modal)
  // =========================================================================
  var _aiTrainingTimer = null;

  window.openAiTrainingModal = function () {
    var modal = document.getElementById('modalAiTraining');
    if (!modal) return;

    modal.classList.add('open');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    var progressContainer = document.getElementById('aiTrainingProgressContainer');
    var completeView = document.getElementById('aiTrainingCompleteView');
    var progressBar = document.getElementById('aiTrainingProgressBar');
    var percentText = document.getElementById('aiTrainingPercentText');
    var stepText = document.getElementById('aiTrainingStepText');
    var btnCancel = document.getElementById('btnCancelAiTraining');
    var btnConfirm = document.getElementById('btnConfirmAiTraining');

    if (progressContainer) progressContainer.style.display = 'block';
    if (completeView) completeView.style.display = 'none';
    if (progressBar) progressBar.style.width = '0%';
    if (percentText) percentText.textContent = '0%';
    if (stepText) stepText.textContent = 'جاري تهيئة النماذج وسحب البيانات...';
    if (btnCancel) btnCancel.style.display = 'inline-block';
    if (btnConfirm) btnConfirm.style.display = 'none';

    for (var s = 1; s <= 4; s++) {
      var stepEl = document.getElementById('aiStep' + s);
      if (stepEl) {
        stepEl.style.color = '#64748B';
        var badge = stepEl.querySelector('.step-check');
        if (badge) {
          badge.style.background = '#E2E8F0';
          badge.textContent = s;
        }
      }
    }

    var progress = 0;
    clearInterval(_aiTrainingTimer);

    _aiTrainingTimer = setInterval(function () {
      progress += 5;
      if (progress > 100) progress = 100;

      if (progressBar) progressBar.style.width = progress + '%';
      if (percentText) percentText.textContent = progress + '%';

      if (progress >= 25) {
        var s1 = document.getElementById('aiStep1');
        if (s1) {
          s1.style.color = '#0F172A';
          var b1 = s1.querySelector('.step-check');
          if (b1) { b1.style.background = '#10B981'; b1.textContent = '✓'; }
        }
        if (stepText) stepText.textContent = 'تم استيراد اختبارات الميول... مطابقة شروط الجامعات';
      }

      if (progress >= 50) {
        var s2 = document.getElementById('aiStep2');
        if (s2) {
          s2.style.color = '#0F172A';
          var b2 = s2.querySelector('.step-check');
          if (b2) { b2.style.background = '#10B981'; b2.textContent = '✓'; }
        }
        if (stepText) stepText.textContent = 'تمت مطابقة معايير 28 جامعة... إعادة احتساب التوافق';
      }

      if (progress >= 75) {
        var s3 = document.getElementById('aiStep3');
        if (s3) {
          s3.style.color = '#0F172A';
          var b3 = s3.querySelector('.step-check');
          if (b3) { b3.style.background = '#10B981'; b3.textContent = '✓'; }
        }
        if (stepText) stepText.textContent = 'جاري ضبط أوزان التعلم الآلي وتحديث التوصيات...';
      }

      if (progress >= 100) {
        clearInterval(_aiTrainingTimer);
        var s4 = document.getElementById('aiStep4');
        if (s4) {
          s4.style.color = '#0F172A';
          var b4 = s4.querySelector('.step-check');
          if (b4) { b4.style.background = '#10B981'; b4.textContent = '✓'; }
        }

        setTimeout(function () {
          if (progressContainer) progressContainer.style.display = 'none';
          if (completeView) completeView.style.display = 'block';
          if (btnCancel) btnCancel.style.display = 'none';
          if (btnConfirm) btnConfirm.style.display = 'inline-block';

          // تحديث المؤشرات في اللوحة الرئيسية
          var dialPercent = document.querySelector('.dial-percent');
          if (dialPercent) dialPercent.textContent = '95.4%';

          var dialSvgPath = document.querySelectorAll('.ai-dial-svg path');
          if (dialSvgPath && dialSvgPath.length >= 2) {
            dialSvgPath[1].setAttribute('stroke-dasharray', '95.4, 100');
          }

          var aiBars = document.querySelectorAll('.ai-bars-col .ai-bar-metric');
          if (aiBars && aiBars.length >= 3) {
            var s1Strong = aiBars[0].querySelector('strong');
            var s1Fill = aiBars[0].querySelector('.ai-fill');
            if (s1Strong) s1Strong.textContent = '96.8%';
            if (s1Fill) s1Fill.style.width = '96.8%';

            var s2Strong = aiBars[1].querySelector('strong');
            var s2Fill = aiBars[1].querySelector('.ai-fill');
            if (s2Strong) s2Strong.textContent = '94.2%';
            if (s2Fill) s2Fill.style.width = '94.2%';

            var s3Strong = aiBars[2].querySelector('strong');
            var s3Fill = aiBars[2].querySelector('.ai-fill');
            if (s3Strong) s3Strong.textContent = '98.5%';
            if (s3Fill) s3Fill.style.width = '98.5%';
          }

          var aiLaunchBtn = document.getElementById('btnAiLaunchModel');
          if (aiLaunchBtn) {
            aiLaunchBtn.innerHTML = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg> <span>تم التحديث بنجاح (95.4%)</span>';
            setTimeout(function () {
              aiLaunchBtn.innerHTML = '<svg id="aiLaunchIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg> <span id="aiLaunchText">تحديث التوصيات الشاملة</span>';
            }, 6000);
          }

          window.showToast('تم تحديث ومطابقة التوصيات الأكاديمية بنجاح! دقة النموذج الآن: 95.4%');
        }, 500);
      }
    }, 90);
  };

  window.closeAiTrainingModal = function () {
    clearInterval(_aiTrainingTimer);
    var modal = document.getElementById('modalAiTraining');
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
        var periodVal = periodEl ? periodEl.options[periodEl.selectedIndex].text : 'آخر 90 يومًا';
        var isPdf = cardPdf ? cardPdf.classList.contains('active') : true;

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
              '<div class="grid">' +
              '<div class="card"><div class="card-lbl">إجمالي الطلاب والمستخدمين</div><div class="card-val">12,450</div></div>' +
              '<div class="card"><div class="card-lbl">جلسات الإرشاد الذكي AI</div><div class="card-val">8,920</div></div>' +
              '<div class="card"><div class="card-lbl">طلبات الالتحاق بالجامعات</div><div class="card-val">4,380</div></div>' +
              '<div class="card"><div class="card-lbl">دقة التوجيه الأكاديمي</div><div class="card-val">94.8%</div></div>' +
              '<div class="card"><div class="card-lbl">المنح الدراسية المعتمدة</div><div class="card-val">142</div></div>' +
              '<div class="card"><div class="card-lbl">الجامعات والمسارات النشطة</div><div class="card-val">28 جامعة</div></div>' +
              '</div>' +
              '<h2 style="font-size:16px;color:#173873;margin-top:20px;">أبرز التخصصات الأكثر طلباً واستقطاباً</h2>' +
              '<table><thead><tr><th>الترتيب</th><th>التخصص الأكاديمي</th><th>الكلية</th><th>عدد الاستفسارات</th><th>معدل النمو</th></tr></thead><tbody>' +
              '<tr><td>1#</td><td>هندسة البرمجيات والذكاء الاصطناعي</td><td>كلية الهندسة وتكنولوجيا المعلومات</td><td>4,850</td><td>+32%</td></tr>' +
              '<tr><td>2#</td><td>الطب البشري والجراحة العامة</td><td>كلية الطب والعلوم الصحية</td><td>3,940</td><td>+18%</td></tr>' +
              '<tr><td>3#</td><td>الأمن السيبراني والتحري الرقمي</td><td>كلية تكنولوجيا المعلومات</td><td>3,120</td><td>+45%</td></tr>' +
              '<tr><td>4#</td><td>إدارة الأعمال الرقمية والتسويق</td><td>كلية الاقتصاد والعلوم الإدارية</td><td>2,650</td><td>+14%</td></tr>' +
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
            var csvData = '\uFEFFالترتيب,التخصص الأكاديمي,الكلية,عدد الاستفسارات,النمو\n' +
              '1,هندسة البرمجيات والذكاء الاصطناعي,كلية الهندسة وتكنولوجيا المعلومات,4850,+32%\n' +
              '2,الطب البشري والجراحة العامة,كلية الطب والعلوم الصحية,3940,+18%\n' +
              '3,الأمن السيبراني والتحري الرقمي,كلية تكنولوجيا المعلومات,3120,+45%\n' +
              '4,إدارة الأعمال الرقمية والتسويق,كلية الاقتصاد,2650,+14%\n';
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

    // بيانات المؤشرات لكل فترة زمنية لمحاكاة الواقع التفاعلي
    var kpiPeriodData = {
      'today': {
        users: '340', usersTrend: '+4.2%',
        active: '185', activeTrend: '+6.1%',
        newUsers: '42', newTrend: '+12.0%',
        assessments: '120', assessmentsTrend: '+8.5%',
        opportunities: '142', oppTrend: 'مستمر',
        matchRate: '95.6%', matchTrend: '+0.5%'
      },
      '7days': {
        users: '1,920', usersTrend: '+9.4%',
        active: '960', activeTrend: '+7.2%',
        newUsers: '210', newTrend: '+14.1%',
        assessments: '840', assessmentsTrend: '+11.8%',
        opportunities: '142', oppTrend: '+2 فرص',
        matchRate: '95.1%', matchTrend: '+0.4%'
      },
      '30days': {
        users: '5,840', usersTrend: '+11.2%',
        active: '2,420', activeTrend: '+8.1%',
        newUsers: '480', newTrend: '+13.5%',
        assessments: '2,650', assessmentsTrend: '+12.7%',
        opportunities: '142', oppTrend: '+6 منح',
        matchRate: '94.9%', matchTrend: '+0.3%'
      },
      '90days': {
        users: '12,450', usersTrend: '+12.5%',
        active: '4,820', activeTrend: '+8.3%',
        newUsers: '840', newTrend: '+15.7%',
        assessments: '5,740', assessmentsTrend: '+14.2%',
        opportunities: '142', oppTrend: '+12 منحة',
        matchRate: '94.8%', matchTrend: '+0.2%'
      },
      'academic_year': {
        users: '28,900', usersTrend: '+24.6%',
        active: '11,400', activeTrend: '+18.2%',
        newUsers: '3,820', newTrend: '+29.4%',
        assessments: '14,250', assessmentsTrend: '+22.0%',
        opportunities: '156', oppTrend: '+28 منحة',
        matchRate: '94.2%', matchTrend: '+1.1%'
      }
    };

    function updateKpiValues(periodKey) {
      var data = kpiPeriodData[periodKey] || kpiPeriodData['90days'];
      var kpiValElements = document.querySelectorAll('.kpi-cards-grid .kpi-box-val');
      if (kpiValElements && kpiValElements.length >= 6) {
        kpiValElements[0].textContent = data.users;
        kpiValElements[1].textContent = data.active;
        kpiValElements[2].textContent = data.newUsers;
        kpiValElements[3].textContent = data.assessments;
        kpiValElements[4].textContent = data.opportunities;
        kpiValElements[5].textContent = data.matchRate;
      }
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
            var customRange = prompt('أدخل النطاق التاريخي المطلوب (مثال: 2026/01/01 - 2026/03/31):', '2026/01/01 - 2026/03/31');
            if (customRange) {
              dateOptions.forEach(function (o) { o.classList.remove('active'); });
              opt.classList.add('active');
              if (dateFilterText) {
                dateFilterText.textContent = customRange;
              }
              dateFilterWrap.classList.remove('open');
              dateFilterBtn.setAttribute('aria-expanded', 'false');
              updateKpiValues('90days');
              window.showToast('تم تطبيق النطاق المخصص: ' + customRange);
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

          updateKpiValues(val);
          window.showToast('تم تطبيق الفلترة: ' + selectedText + ' وتحديث المؤشرات');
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

    var tabContentData = {
      majors: [
        { rank: '1#', cls: 'b1', title: 'علوم الحاسوب (Computer Science)', tag: 'تقنية المعلومات والبرمجة', views: '2,340 مشاهدة', trend: '+18%', up: true },
        { rank: '2#', cls: 'b2', title: 'الذكاء الاصطناعي وتعلم الآلة', tag: 'علوم وهندسة البيانات والذكاء', views: '1,890 مشاهدة', trend: '+24%', up: true },
        { rank: '3#', cls: 'b3', title: 'إدارة الأعمال والتسويق الرقمي', tag: 'العلوم الإدارية والمالية', views: '1,420 مشاهدة', trend: '+7%', up: true },
        { rank: '4#', cls: 'b4', title: 'الهندسة المعمارية والتصميم', tag: 'البيئة والعمارة والتخطيط الحضري', views: '980 مشاهدة', trend: '-3%', up: false }
      ],
      universities: [
        { rank: '1#', cls: 'b1', title: 'جامعة النجاح الوطنية', tag: 'نابلس • معتمدة محلياً ودولياً', views: '3,890 زيارة', trend: '+22%', up: true },
        { rank: '2#', cls: 'b2', title: 'جامعة بيرزيت', tag: 'رام الله • تصنيف أكاديمي متقدم', views: '3,450 زيارة', trend: '+19%', up: true },
        { rank: '3#', cls: 'b3', title: 'الجامعة العربية الأمريكية', tag: 'جنين / رام الله • برامج متميزة', views: '2,810 زيارة', trend: '+14%', up: true },
        { rank: '4#', cls: 'b4', title: 'جامعة بوليتكنك فلسطين', tag: 'الخليل • ريادة التكنولوجيا', views: '2,150 زيارة', trend: '+8%', up: true }
      ],
      opportunities: [
        { rank: '1#', cls: 'b1', title: 'منحة التميز لطلبة الهندسة وتكنولوجيا المعلومات', tag: 'تغطية 100% • فصل الخريف', views: '4,120 تقديم', trend: '+35%', up: true },
        { rank: '2#', cls: 'b2', title: 'برنامج تدريب الذكاء الاصطناعي العملي', tag: 'شركة عالمية • معسكر تدريبي', views: '3,210 تقديم', trend: '+28%', up: true },
        { rank: '3#', cls: 'b3', title: 'منحة صندوق التعليم العالي الفلسطيني', tag: 'دعم سنوي للطلبة المتفوقين', views: '2,900 تقديم', trend: '+16%', up: true },
        { rank: '4#', cls: 'b4', title: 'تدريب الأمن السيبراني للجامعيين', tag: 'عن بُعد • مكافأة شهرية', views: '2,420 تقديم', trend: '+20%', up: true }
      ]
    };

    if (popularTabPills && popularRanksContainer) {
      var pillBtns = popularTabPills.querySelectorAll('.tab-pill-btn');
      pillBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          pillBtns.forEach(function (b) { b.classList.remove('active'); });
          btn.classList.add('active');
          var key = btn.getAttribute('data-tab');
          var items = tabContentData[key] || tabContentData.majors;
          var html = '';
          items.forEach(function (it) {
            var trendCls = it.up ? 'up' : 'down';
            html += '<div class="rank-row-card">' +
              '<div class="rank-right-flex">' +
                '<span class="rank-badge-box ' + it.cls + '">' + it.rank + '</span>' +
                '<div class="rank-names-col">' +
                  '<span class="rank-major-title">' + it.title + '</span>' +
                  '<span class="rank-faculty-tag">' + it.tag + '</span>' +
                '</div>' +
              '</div>' +
              '<div class="rank-left-stats">' +
                '<span class="rank-view-num">' + it.views + '</span>' +
                '<span class="rank-trend-indicator ' + trendCls + '">' + it.trend + '</span>' +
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
          topbarRefreshIcon.style.transition = 'none';
          topbarRefreshIcon.style.transform = 'rotate(0deg)';
          topbarRefreshBtn.disabled = false;
          window.showToast('تم تحديث بيانات اللوحة بنجاح');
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

    var funnelCohortData = {
      'all': {
        stages: ['100%', '86%', '71%', '58%', '55%', '43%'],
        widths: ['100%', '86%', '71%', '58%', '55%', '43%'],
        totalRate: '43%'
      },
      'uni': {
        stages: ['100%', '92%', '78%', '68%', '64%', '52%'],
        widths: ['100%', '92%', '78%', '68%', '64%', '52%'],
        totalRate: '52%'
      },
      'school': {
        stages: ['100%', '82%', '67%', '51%', '48%', '38%'],
        widths: ['100%', '82%', '67%', '51%', '48%', '38%'],
        totalRate: '38%'
      },
      'scholarship': {
        stages: ['100%', '95%', '88%', '76%', '72%', '61%'],
        widths: ['100%', '95%', '88%', '76%', '72%', '61%'],
        totalRate: '61%'
      }
    };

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
          var data = funnelCohortData[cohort] || funnelCohortData['all'];

          funnelOpts.forEach(function (o) { o.classList.remove('active'); });
          opt.classList.add('active');
          funnelFilterWrap.classList.remove('open');
          btnFunnelFilter.setAttribute('aria-expanded', 'false');

          var funnelRows = document.querySelectorAll('.funnel-steps-container .funnel-row');
          if (funnelRows && funnelRows.length >= 6) {
            for (var i = 0; i < 6; i++) {
              var valNum = funnelRows[i].querySelector('.funnel-val-num');
              var fillBar = funnelRows[i].querySelector('.funnel-bar-fill');
              if (valNum) valNum.textContent = data.stages[i];
              if (fillBar) fillBar.style.width = data.widths[i];
            }
          }

          var conversionStrong = document.querySelector('.conversion-pill strong');
          if (conversionStrong) conversionStrong.textContent = data.totalRate;

          window.showToast('تمت تصفية مسار رحلة الطالب: ' + opt.textContent.trim());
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

    var activitySets = [
      {
        percentages: ['32%', '25%', '21%', '14%', '8%'],
        sessions: '28,490',
        duration: '12.4 دقيقة'
      },
      {
        percentages: ['36%', '23%', '22%', '13%', '6%'],
        sessions: '29,150',
        duration: '13.2 دقيقة'
      },
      {
        percentages: ['29%', '28%', '23%', '14%', '6%'],
        sessions: '29,820',
        duration: '12.9 دقيقة'
      }
    ];
    var currentActivityIdx = 0;

    if (btnRefreshActivity && refreshActivityIcon) {
      btnRefreshActivity.addEventListener('click', function () {
        refreshActivityIcon.style.transition = 'transform 0.8s ease';
        refreshActivityIcon.style.transform = 'rotate(360deg)';
        btnRefreshActivity.disabled = true;

        currentActivityIdx = (currentActivityIdx + 1) % activitySets.length;
        var actData = activitySets[currentActivityIdx];

        setTimeout(function () {
          var activityItems = document.querySelectorAll('.funnel-steps-container .activity-item-col');
          if (activityItems && activityItems.length >= 5) {
            for (var a = 0; a < 5; a++) {
              var percEl = activityItems[a].querySelector('.activity-percentage');
              var barEl = activityItems[a].querySelector('.activity-fill-bar');
              if (percEl) percEl.textContent = actData.percentages[a];
              if (barEl) barEl.style.width = actData.percentages[a];
            }
          }

          var durationEl = document.querySelector('.activity-footer-badge strong');
          if (durationEl) durationEl.textContent = actData.duration;

          var totalSessionsEl = document.querySelector('.activity-footer-total strong');
          if (totalSessionsEl) totalSessionsEl.textContent = actData.sessions;

          refreshActivityIcon.style.transition = 'none';
          refreshActivityIcon.style.transform = 'rotate(0deg)';
          btnRefreshActivity.disabled = false;
          window.showToast('تم تحديث مؤشرات توزيع نشاط الطلاب بنجاح');
        }, 600);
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
