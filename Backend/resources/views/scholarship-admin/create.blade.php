<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>بوابة إدارة المنح — إضافة منحة دراسية جديدة</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../css/header.css">
  <link rel="stylesheet" href="../../css/admin-StudentManagement.css">
  <style>
    body { background: #F8FAFC; font-family: 'Cairo', sans-serif; color: #0F172A; }
    .form-container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
    .hero-card { background: linear-gradient(135deg, #102A54 0%, #081B3A 100%); color: #fff; border-radius: 20px; padding: 32px; margin-bottom: 24px; box-shadow: 0 10px 30px rgba(8, 27, 58, 0.15); }
    .hero-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38BDF8; padding: 6px 14px; border-radius: 30px; font-size: 13px; font-weight: 700; margin-bottom: 12px; }
    .card-box { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 28px; margin-bottom: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
    .card-title { font-size: 17px; font-weight: 800; color: #1E293B; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #F1F5F9; padding-bottom: 12px; }
    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .form-control { width: 100%; height: 44px; padding: 0 14px; border-radius: 10px; border: 1.5px solid #CBD5E1; font-family: 'Cairo', sans-serif; font-size: 14px; box-sizing: border-box; }
    .form-control:focus { outline: none; border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
    textarea.form-control { height: auto; padding: 12px; resize: vertical; }
    .btn-submit { background: #2563EB; color: #fff; border: none; padding: 12px 28px; border-radius: 10px; font-weight: 800; font-size: 15px; cursor: pointer; transition: background 0.2s; font-family: 'Cairo', sans-serif; }
    .btn-submit:hover { background: #1D4ED8; }
    .alert-success { background: #ECFDF5; border: 1px solid #10B981; color: #065F46; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; font-weight: 700; }
  </style>
</head>
<body>

  <header class="site-header ready" style="background:#fff; border-bottom:1px solid #E2E8F0; padding:12px 24px;">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <div style="font-size:20px; font-weight:900; color:#1E293B;">NextStep <span style="color:#2563EB;">AI</span> — بوابة مسؤول المنح</div>
      <div style="display:flex; align-items:center; gap:16px;">
        <span style="font-weight:700; color:#475569;">مرحباً، {{ auth()->user()->name }} (أدمن المنح)</span>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" style="background:#FEE2E2; border:none; color:#DC2626; padding:6px 14px; border-radius:8px; font-weight:700; cursor:pointer;">تسجيل الخروج</button>
        </form>
      </div>
    </div>
  </header>

  <div class="form-container">
    
    @if(session('success'))
      <div class="alert-success">
        ✓ {{ session('success') }}
      </div>
    @endif

    <div class="hero-card">
      <div class="hero-badge">لوحة اختصاصي المنح الدراسية</div>
      <h1 style="font-size:24px; font-weight:900; margin:0 0 8px 0;">إضافة فرصة دراسية / منحة جديدة</h1>
      <p style="color:#94A3B8; margin:0; font-size:14px;">قم بتعبئة تفاصيل المنحة بدقة. ستُحفظ المنحة كـ "قيد المراجعة" ويتم اعتماد نشرها مباشرة من طرف إدارة المنصة.</p>
    </div>

    <form action="{{ route('scholarship-admin.store') }}" method="POST">
      @csrf

      <!-- 1. المعلومات الأساسية -->
      <div class="card-box">
        <div class="card-title">1. المعلومات الأساسية والجهة المانحة</div>
        <div class="form-grid-2">
          <div class="form-group" style="grid-column: 1 / -1;">
            <label class="form-label">عنوان المنحة الدراسية *</label>
            <input type="text" name="title" required class="form-control" placeholder="مثال: منحة التميز في الذكاء الاصطناعي 2026">
          </div>
          <div class="form-group">
            <label class="form-label">الجهة المانحة / الراعية *</label>
            <input type="text" name="provider" required class="form-control" placeholder="مثال: وزارة التعليم العالي / جامعة أكسفورد">
          </div>
          <div class="form-group">
            <label class="form-label">الدولة *</label>
            <input type="text" name="country" required class="form-control" placeholder="مثال: المملكة العربية السعودية، بريطانيا، ألمانيا...">
          </div>
          <div class="form-group">
            <label class="form-label">المدينة أو الجامعة المضيفة</label>
            <input type="text" name="location" class="form-control" placeholder="مثال: الرياض / لندن">
          </div>
          <div class="form-group">
            <label class="form-label">نوع المنحة وتغطيتها *</label>
            <select name="type" class="form-control" required>
              <option value="منحة ممولة بالكامل">منحة ممولة بالكامل (100% Full Funded)</option>
              <option value="منحة جزئية">منحة جزئية (Partial Funded)</option>
              <option value="إعفاء دراسي وتأمين">إعفاء دراسي + رسوم السكن</option>
              <option value="تمويل أبحاث ودراسات عليا">تمويل أبحاث ودراسات عليا</option>
            </select>
          </div>
        </div>
      </div>

      <!-- 2. المعايير والشروط -->
      <div class="card-box">
        <div class="card-title">2. شروط القبول والتغطية</div>
        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label">نسبة التغطية / الخصم (%)</label>
            <input type="number" name="discount_percentage" class="form-control" value="100" min="1" max="100">
          </div>
          <div class="form-group">
            <label class="form-label">آخر موعد للتقديم (Deadline)</label>
            <input type="date" name="deadline" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">أدنى معدل مستحق (الحد الأدنى)</label>
            <input type="number" step="0.01" name="min_score" class="form-control" placeholder="مثال: 85.00">
          </div>
          <div class="form-group">
            <label class="form-label">رابط التقديم الرسمي المباشر *</label>
            <input type="url" name="apply_url" required class="form-control" placeholder="https://..." style="direction:ltr;">
          </div>
          <div class="form-group" style="grid-column: 1 / -1;">
            <label class="form-label">وصف المنحة الشامل *</label>
            <textarea name="description" rows="4" required class="form-control" placeholder="اكتب نبذة كاملة عن المنحة والفرص المتاحة للمتقدمين..."></textarea>
          </div>
        </div>
      </div>

      <!-- 3. المزايا والمستندات -->
      <div class="card-box">
        <div class="card-title">3. المزايا وشروط الأهلية والمستندات (كل عنصر في سطر جديد)</div>
        <div class="form-group">
          <label class="form-label">مزايا المنحة (سطر لكل ميزة)</label>
          <textarea name="benefits" rows="3" class="form-control" placeholder="تغطية كامل الرسوم الجامعية&#10;بدل معيشة شهري&#10;تأمين طبي شامل"></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">شروط القبول والأهلية (سطر لكل شرط)</label>
          <textarea name="eligibility" rows="3" class="form-control" placeholder="ألا يقل المعدل التراكمي عن 3.5 من 4&#10;إتقان اللغة الإنجليزية (IELTS 6.5)&#10;ألا يتجاوز عمر المتقدم 28 عاماً"></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">المستندات المطلوبة (سطر لكل مستند)</label>
          <textarea name="documents" rows="3" class="form-control" placeholder="كشف العلامات المصدق&#10;صورة جواز السفر ساري المفعول&#10;خطاب التوصية وخطة البحث"></textarea>
        </div>

        <div style="text-align:left; margin-top:24px;">
          <button type="submit" class="btn-submit">حفظ وإرسال المنحة للمراجعة</button>
        </div>
      </div>

    </form>
  </div>

</body>
</html>