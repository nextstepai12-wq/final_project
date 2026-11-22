@extends('layouts.center')
@section('title', 'مركز الدعم الفني والمساعدة')
@section('active', 'support')
@section('content')

      <!-- 1. بنر البطل الموحد (Hero Banner) -->
      <section class="dash-hero">
        <div class="hero-header-row">
          <div class="dash-hero-badge">
            <span class="badge-dot pulse"></span>
            الدعم الفني المباشر • متاح 24/7 لمساندة مركزك التدريبي
          </div>
          <div class="flex items-center gap-3">
            <button onclick="openCenterModal('newTicketModal')" class="hero-btn-primary">
              <span class="material-symbols-outlined text-[18px]">add_task</span>
              فتح تذكرة دعم جديدة
            </button>
            <button onclick="showCenterToast('جاري بدء جلسة المحادثة المباشرة مع فريق الدعم الفني...', 'info')" class="hero-btn-outline">
              <span class="material-symbols-outlined text-[18px]">chat</span>
              المحادثة الفورية
            </button>
          </div>
        </div>

        <h1 class="dash-hero-title">مركز الدعم والمساعدة الفنية المباشرة</h1>
        <p class="dash-hero-subtitle">
          فريق الدعم الفني والأكاديمي في NextStep AI يقف معك خطوة بخطوة لحل أي استفسارات تتعلق بالربط البرمجي، التراخيص، وإدارة المتدربين.
        </p>

        <div class="dash-hero-pills">
          <div class="hero-pill">
            <span class="hero-pill-label">التذاكر النشطة:</span>
            <span class="hero-pill-val font-poppins text-cyan-300">{{ number_format($openTicketCount) }} تذكرة قيد المتابعة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">التذاكر المكتملة:</span>
            <span class="hero-pill-val font-poppins">{{ number_format($resolvedTicketCount) }} تذكرة محلولة</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">متوسط زمن الرد:</span>
            <span class="hero-pill-val font-poppins text-emerald-300">غير متاح</span>
          </div>
          <div class="hero-pill">
            <span class="hero-pill-label">نسبة رضا الدعم:</span>
            <span class="hero-pill-val font-poppins">{{ $supportRating !== null ? $supportRating . ' / 5 ★' : 'غير متاح' }}</span>
          </div>
        </div>
      </section>

      <!-- 2. بطاقات المؤشرات الرقمية الذكية (KPI Cards) -->
      <section class="kpi-stats-grid">
        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">التذاكر المفتوحة حالياً</span>
            <div class="kpi-icon-box kpi-icon-blue">
              <span class="material-symbols-outlined">pending</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($openTicketCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-blue">قيد المعالجة</span>
          </div>
          <div class="kpi-footer-note">جاري العمل عليها من فريق الهندسة</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">التذاكر المنجزة بنجاح</span>
            <div class="kpi-icon-box kpi-icon-mint">
              <span class="material-symbols-outlined">task_alt</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ number_format($resolvedTicketCount) }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">من قاعدة البيانات</span>
          </div>
          <div class="kpi-footer-note">التذاكر بحالة resolved أو closed</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">متوسط سرعة الاستجابة</span>
            <div class="kpi-icon-box kpi-icon-cyan">
              <span class="material-symbols-outlined">speed</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">—</span>
            <span class="kpi-trend-badge kpi-trend-mint">غير متاح</span>
          </div>
          <div class="kpi-footer-note">لا يوجد حقل زمن استجابة في قاعدة البيانات</div>
        </div>

        <div class="kpi-card-item">
          <div class="kpi-card-head">
            <span class="kpi-card-label">معدل تقييم جودة الدعم</span>
            <div class="kpi-icon-box kpi-icon-amber">
              <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
            </div>
          </div>
          <div class="kpi-value-row">
            <span class="kpi-number-big">{{ $supportRating !== null ? $supportRating : '—' }}</span>
            <span class="kpi-trend-badge kpi-trend-mint">من التقييمات</span>
          </div>
          <div class="kpi-footer-note">بناءً على {{ number_format($supportReviewCount) }} تقييم مرتبط بالمركز</div>
        </div>
      </section>

      <!-- 3. أقسام قاعدة المعرفة السريعة (Knowledge Base Categories) -->
      <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-1">دليل الاستخدام وقاعدة المعرفة السريعة</h2>
        <p class="text-xs text-slate-500 mb-5">تصفح الإجابات الشائعة والحلول الفورية قبل فتح تذكرة جديدة:</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
          <!-- Cat 1 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-blue-50/40 hover:border-blue-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات إدارة الحساب والتراخيص', 'info')">
            <span class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">manage_accounts</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">إدارة الحساب والتراخيص</h4>
            <p class="text-[11px] text-slate-500">تحديث بيانات المنشأة، رخصة TVTC، وإعدادات الفريق.</p>
          </div>

          <!-- Cat 2 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-emerald-50/40 hover:border-emerald-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات الربط البرمجي API', 'info')">
            <span class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">integration_instructions</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">الربط البرمجي وAPI</h4>
            <p class="text-[11px] text-slate-500">مفاتيح API، ربط منصة منار، ونظام الاختبارات LMS.</p>
          </div>

          <!-- Cat 3 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-amber-50/40 hover:border-amber-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات الفواتير والاشتراكات', 'info')">
            <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">receipt_long</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">الفواتير والاشتراكات</h4>
            <p class="text-[11px] text-slate-500">طرق الدفع، فواتير ZATCA الضريبية، وترقية الباقات.</p>
          </div>

          <!-- Cat 4 -->
          <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-purple-50/40 hover:border-purple-300 transition-all cursor-pointer group" onclick="showCenterToast('جاري فتح مقالات الشهادات والترويج', 'info')">
            <span class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-2xl">verified</span>
            </span>
            <h4 class="text-xs font-bold text-slate-900 mb-1">الشهادات والترويج الذكي</h4>
            <p class="text-[11px] text-slate-500">إصدار الشهادات المشفرة بـ QR وإطلاق الحملات الإعلانية.</p>
          </div>
        </div>
      </section>

      <!-- 4. جدول سجل تذاكر الدعم الفني (Support Tickets Table) -->
      <section class="center-table-card">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
          <div>
            <h2 class="text-base font-bold text-slate-900">سجل تذاكر الدعم الفني والمتابعة</h2>
            <p class="text-xs text-slate-500 mt-0.5">تتبع حالة التذاكر، الردود، والحلول المقدمة من مهندسي الدعم.</p>
          </div>
          <button onclick="openCenterModal('newTicketModal')" class="btn-primary text-xs h-9 px-4 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">add</span>
            تذكرة جديدة
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="center-data-table">
            <thead>
              <tr>
                <th>رقم التذكرة</th>
                <th>موضوع التذكرة والقسم</th>
                <th>الأولوية</th>
                <th>تاريخ الإنشاء</th>
                <th>آخر تحديث</th>
                <th>المسؤول</th>
                <th>الحالة</th>
                <th>الإجراء</th>
              </tr>
            </thead>
                        <tbody>
              @forelse ($tickets as $ticket)
                <tr>
                  <td><span class="font-poppins font-bold text-xs text-blue-600">{{ data_get($ticket, 'ticket_number', 'غير محدد') }}</span></td>
                  <td>
                    <div class="font-bold text-slate-900 text-sm">{{ data_get($ticket, 'subject', 'بدون موضوع') }}</div>
                    <div class="text-xs text-slate-500">{{ data_get($ticket, 'category', 'غير محدد') }}</div>
                  </td>
                  <td><span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-600">{{ data_get($ticket, 'priority', 'غير محدد') }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-600">{{ data_get($ticket, 'created_at', 'غير محدد') }}</span></td>
                  <td><span class="font-poppins text-xs text-slate-500">{{ data_get($ticket, 'updated_at', 'غير محدد') }}</span></td>
                  <td><span class="text-xs text-slate-700">{{ data_get($ticket, 'assigned_to', 'غير مسند') }}</span></td>
                  <td><span class="status-badge {{ in_array(data_get($ticket, 'status'), ['resolved', 'closed'], true) ? 'status-badge-archived' : 'status-badge-review' }}">{{ data_get($ticket, 'status', 'غير محدد') }}</span></td>
                  <td>
                    <button class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="إرسال رد على التذكرة" type="button" onclick="openReplyTicketModal({{ data_get($ticket, 'id') }}, @js(data_get($ticket, 'subject')))">
                      <span class="material-symbols-outlined text-[18px]">forum</span>
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="8" class="p-6 text-center text-slate-500">لا توجد تذاكر دعم مرتبطة بهذا المركز في قاعدة البيانات.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- تذييل الجدول -->
        <div class="table-pagination-footer">
          <div class="text-xs text-slate-500">
            عرض <span class="font-bold text-slate-800 font-poppins">1 - {{ $tickets->count() }}</span> من أصل <span class="font-bold text-slate-800 font-poppins">{{ $tickets->total() ?? $tickets->count() }}</span> تذكرة دعم فني
          </div>
          <div class="pagination-buttons">
            {{ $tickets->links() }}
          </div>
        </div>
      </section>

    </main>
  </div>


  <!-- ======================================================================
       3. نافذة منبثقة: فتح تذكرة دعم فني جديدة (Modal)
       ====================================================================== -->
  <div class="center-modal-backdrop hidden" id="newTicketModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">add_task</span>
          فتح تذكرة دعم فني جديدة
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('newTicketModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <form method="POST" action="{{ route('center.support.store') }}">
        @csrf
        <div class="center-modal-body space-y-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">موضوع التذكرة *</label>
            <input name="subject" class="form-input w-full text-sm font-cairo" placeholder="مثال: استفسار حول إصدار شهادات الدفعة الجديدة" type="text" id="ticketSubjectInput" required/>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">القسم المعني</label>
              <select name="category" class="form-input w-full text-sm font-cairo">
                <option value="التكامل والربط التقني">التكامل والربط التقني (API & Manar)</option>
                <option value="الفواتير والمدفوعات">الفواتير والمدفوعات</option>
                <option value="الاشتراكات وترقية الباقات">الاشتراكات وترقية الباقات</option>
                <option value="إدارة الدورات والشهادات">إدارة الدورات والشهادات</option>
                <option value="أخرى">أخرى</option>
              </select>
            </div>
            <div>
              <label class="text-xs font-bold text-slate-700 block mb-1">مستوى الأولوية</label>
              <select name="priority" class="form-input w-full text-sm font-cairo">
                <option value="normal">عادية</option>
                <option value="medium">متوسطة</option>
                <option value="high">عالية جداً / عاجلة</option>
              </select>
            </div>
          </div>

          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">تفاصيل المشكلة أو الاستفسار *</label>
            <textarea name="message" class="form-input w-full text-sm font-cairo h-28" placeholder="يرجى كتابة كافة التفاصيل لمساعدة فريق الدعم في حل المشكلة بسرعة..." required></textarea>
          </div>
        </div>

        <div class="center-modal-footer">
          <button class="btn-ghost" type="button" onclick="closeCenterModal('newTicketModal')">إلغاء</button>
          <button class="btn-primary" type="submit">
            إرسال التذكرة
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('modals')
  <!-- نافذة منبثقة: الرد على التذكرة -->
  <div class="center-modal-backdrop hidden" id="replyTicketModal">
    <div class="center-modal-box">
      <div class="center-modal-header">
        <div class="center-modal-title">
          <span class="material-symbols-outlined text-blue-600">reply</span>
          الرد على التذكرة: <span id="replyTicketSubjectTitle" class="text-xs text-slate-500 font-normal"></span>
        </div>
        <button class="center-modal-close" onclick="closeCenterModal('replyTicketModal')">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <form id="replyTicketForm" method="POST" action="">
        @csrf
        <div class="center-modal-body space-y-4">
          <div>
            <label class="text-xs font-bold text-slate-700 block mb-1">رسالة الرد *</label>
            <textarea name="message" class="form-input w-full text-sm font-cairo h-32" placeholder="اكتب ردك هنا..." required></textarea>
          </div>
        </div>

        <div class="center-modal-footer">
          <button class="btn-ghost" type="button" onclick="closeCenterModal('replyTicketModal')">إلغاء</button>
          <button class="btn-primary" type="submit">
            إرسال الرد
          </button>
        </div>
      </form>
    </div>
    @endpush
  </div>


@push('scripts')
<script>
  function openReplyModal(reviewId, reviewerName, courseTitle) {
    var form = document.getElementById('replyForm');
    if (form) form.action = '/center/reviews/' + reviewId + '/reply';
    var info = document.getElementById('replyReviewerInfo');
    if (info) info.value = reviewerName + ' — ' + (courseTitle || 'بدون دورة');
    openCenterModal('replyModal');
  }
</script>
@endpush
