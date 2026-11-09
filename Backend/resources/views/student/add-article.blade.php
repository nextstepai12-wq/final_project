@extends('layouts.student')

@section('title', 'كتابة مقال جديد | NextStep AI')

@push('styles')
<style>
  :root {
    --primary: #2166FF;
    --primary-dark: #0B1A4A;
    --border: #E2E8F0;
    --text-main: #0F172A;
    --text-muted: #64748B;
    --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.04);
  }

  .editor-header-card {
    background: #fff; border: 1px solid var(--border); border-radius: 20px;
    padding: 28px 32px; margin-bottom: 24px; box-shadow: var(--shadow-sm);
    display: flex; align-items: center; justify-content: space-between;
    gap: 20px; flex-wrap: wrap;
  }
  .editor-title-wrap h1 {
    font-size: 24px; font-weight: 800; color: var(--primary-dark);
    margin: 0 0 6px; display: flex; align-items: center; gap: 10px;
  }
  .editor-title-wrap p { color: var(--text-muted); font-size: 14px; margin: 0; }

  .approval-notice-box {
    background: #EFF6FF; border: 1.5px solid #BFDBFE; border-radius: 14px;
    padding: 16px 20px; margin-bottom: 24px; display: flex;
    align-items: flex-start; gap: 14px; color: #1E3A8A;
    font-size: 13.5px; line-height: 1.6;
  }
  .approval-notice-box.success { background: #ECFDF5; border-color: #A7F3D0; color: #065F46; }
  .approval-notice-box.error { background: #FEF2F2; border-color: #FECACA; color: #991B1B; }
  .approval-notice-box ul { margin: 4px 0 0; padding-inline-start: 18px; }
  .notice-icon { font-size: 20px; flex-shrink: 0; margin-top: 1px; }

  .editor-form-card {
    background: #fff; border: 1px solid var(--border); border-radius: 20px;
    padding: 36px; box-shadow: var(--shadow-sm); margin-bottom: 36px;
  }
  .form-group { margin-bottom: 24px; }
  .form-label { display: block; font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 8px; }
  .form-label span.req { color: #E11D48; }
  .form-hint { font-size: 12.5px; color: var(--text-muted); margin-top: 6px; }
  .form-error { font-size: 12.5px; color: #DC2626; margin-top: 6px; font-weight: 600; }

  .form-input, .form-select, .form-textarea {
    width: 100%; padding: 13px 18px; background: #F8FAFC;
    border: 1px solid var(--border); border-radius: 12px;
    font-family: 'Cairo', sans-serif; font-size: 14.5px; color: var(--text-main);
    outline: none; transition: all 0.2s ease; box-sizing: border-box;
  }
  .form-input:focus, .form-select:focus, .form-textarea:focus {
    border-color: var(--primary); background: #fff;
    box-shadow: 0 0 0 4px rgba(33, 102, 255, 0.1);
  }
  .form-textarea { resize: vertical; min-height: 100px; }
  .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

  .author-box {
    background: #F1F5F9; border: 1px dashed #CBD5E1; border-radius: 12px;
    padding: 12px 18px; font-size: 13.5px; color: #475569;
  }

  .cover-presets-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 10px; }
  .cover-preset-item {
    height: 70px; border-radius: 10px; overflow: hidden;
    border: 2px solid transparent; cursor: pointer; position: relative; transition: all 0.2s ease;
    display: block;
  }
  .cover-preset-item img { width: 100%; height: 100%; object-fit: cover; }
  .cover-preset-item.active { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(33, 102, 255, 0.25); }
  .cover-preset-item.active::after {
    content: '✓'; position: absolute; top: 4px; left: 4px; background: var(--primary);
    color: #fff; font-size: 10px; font-weight: 800; width: 18px; height: 18px;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
  }

  .editor-toolbar {
    display: flex; align-items: center; gap: 6px; background: #F1F5F9;
    padding: 8px 12px; border-radius: 10px 10px 0 0;
    border: 1px solid var(--border); border-bottom: none; flex-wrap: wrap;
  }
  .tool-btn {
    background: transparent; border: none; padding: 6px 10px; border-radius: 6px;
    cursor: pointer; font-size: 13px; font-weight: 700; color: #475569;
    font-family: 'Cairo', sans-serif; transition: all 0.15s ease;
  }
  .tool-btn:hover { background: #E2E8F0; color: var(--primary); }
  .editor-rich-area { border-radius: 0 0 12px 12px !important; min-height: 240px; line-height: 1.8; }

  .editor-actions-bar {
    display: flex; align-items: center; justify-content: flex-end;
    padding-top: 24px; border-top: 1px solid var(--border); margin-top: 32px;
  }
  .btn-secondary {
    background: #F1F5F9; color: #475569; border: 1px solid var(--border);
    padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14.5px;
    font-family: 'Cairo', sans-serif; text-decoration: none;
  }
  .btn-primary-publish {
    background: linear-gradient(135deg, #2166FF 0%, #1546BD 100%); color: #fff;
    border: none; padding: 13px 32px; border-radius: 12px; font-weight: 800;
    font-size: 15px; cursor: pointer; font-family: 'Cairo', sans-serif;
    box-shadow: 0 8px 20px rgba(33, 102, 255, 0.3); transition: all 0.25s ease;
  }
  .btn-primary-publish:hover { transform: translateY(-2px); filter: brightness(1.08); }

  .submissions-card {
    background: #fff; border: 1px solid var(--border); border-radius: 20px;
    padding: 32px; box-shadow: var(--shadow-sm);
  }
  .submissions-title { font-size: 18px; font-weight: 800; color: var(--text-main); margin: 0 0 18px; }
  .sub-item-card {
    background: #F8FAFC; border: 1px solid var(--border); border-radius: 14px;
    padding: 18px 20px; margin-bottom: 12px; display: flex; align-items: center;
    justify-content: space-between; gap: 16px; flex-wrap: wrap;
  }
  .status-badge {
    font-size: 12px; font-weight: 800; padding: 5px 12px; border-radius: 999px;
    display: inline-flex; align-items: center; gap: 5px;
  }
  .status-pending { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
  .status-approved { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
  .status-rejected { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }

  @media (max-width: 768px) {
    .form-grid-2 { grid-template-columns: 1fr; }
    .cover-presets-grid { grid-template-columns: repeat(2, 1fr); }
    .editor-form-card { padding: 20px; }
  }
</style>
@endpush

@section('content')

<div class="editor-header-card">
  <div class="editor-title-wrap">
    <h1>
      <span>✍️ إضافة مقال طالب جديد</span>
      <span style="font-size:12px;background:#EEF2FF;color:var(--primary);padding:3px 10px;border-radius:999px;">خاص بالطلاب</span>
    </h1>
    <p>شارك تجاربك الأكاديمية أو شروحاتك التقنية ليتم مراجعتها واعتمادها من قبل إدارة المنصة ونشرها للجميع.</p>
  </div>
  <a href="{{ route('articles.index') }}" class="btn-secondary">← تصفح مقالات المنصة</a>
</div>

@if (session('success'))
  <div class="approval-notice-box success">
    <span class="notice-icon">✅</span>
    <div>{{ session('success') }}</div>
  </div>
@endif

@if ($errors->any())
  <div class="approval-notice-box error">
    <span class="notice-icon">⚠️</span>
    <div>
      <strong>تعذّر إرسال المقال، يرجى تصحيح التالي:</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif

<div class="approval-notice-box">
  <span class="notice-icon">ℹ️</span>
  <div>
    <strong>آلية النشر المعتمدة:</strong> بعد إرسال المقال، سينتقل تلقائياً إلى لوحة مراجعة المشرف. وبمجرد موافقة الإدارة عليه، سيتم نشره في صفحة مقالات المنصة الرسمية ليظهر لجميع الزوار والطلاب.
  </div>
</div>

<div class="editor-form-card">
  <form id="addArticleForm" method="POST" action="{{ route('student.articles.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label class="form-label" for="articleTitle">عنوان المقال <span class="req">*</span></label>
      <input type="text" id="articleTitle" name="title" value="{{ old('title') }}" maxlength="200"
             class="form-input" required
             placeholder="مثال: تجربتي في اجتياز المقابلة التقنية والقبول في التدريب التعاوني">
      <div class="form-hint">اختر عنواناً واضحاً ومحفزاً يعبر عن الفكرة الرئيسية للمقال.</div>
      @error('title') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-grid-2">
      <div class="form-group">
        <label class="form-label" for="articleCategory">التصنيف الأكاديمي <span class="req">*</span></label>
        @php $selectedCategory = old('category', 'student-tips'); @endphp
        <select id="articleCategory" name="category" class="form-select" required>
          <option value="ai-tech" @selected($selectedCategory === 'ai-tech')>💻 الذكاء الاصطناعي والتقنية</option>
          <option value="scholarships" @selected($selectedCategory === 'scholarships')>🎓 المنح الدراسية والقبول الجامعي</option>
          <option value="career" @selected($selectedCategory === 'career')>🚀 سوق العمل والمهارات المهنية</option>
          <option value="student-tips" @selected($selectedCategory === 'student-tips')>💡 نصائح وتجارب طلابية ملهمة</option>
          <option value="tools" @selected($selectedCategory === 'tools')>🛠️ أدوات ودراسات حالة</option>
        </select>
        @error('category') <div class="form-error">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label class="form-label" for="articleReadTime">وقت القراءة التقديري <span class="req">*</span></label>
        <select id="articleReadTime" name="read_minutes" class="form-select" required>
          @foreach ([3 => '3 دقائق قراءة', 5 => '5 دقائق قراءة', 7 => '7 دقائق قراءة', 10 => '10 دقائق قراءة معمقة'] as $min => $label)
            <option value="{{ $min }}" @selected((int) old('read_minutes', 5) === $min)>⏱️ {{ $label }}</option>
          @endforeach
        </select>
        @error('read_minutes') <div class="form-error">{{ $message }}</div> @enderror
      </div>
    </div>

    @php
      $presets = ['cover-1' => 'تقنية', 'cover-2' => 'طلاب', 'cover-3' => 'ذكاء اصطناعي', 'cover-4' => 'دراسة'];
      $selectedPreset = old('preset_cover', 'cover-1');
    @endphp
    <div class="form-group">
      <label class="form-label">صورة غلاف المقال</label>

      <div class="cover-presets-grid">
        @foreach ($presets as $key => $alt)
          <label class="cover-preset-item {{ $selectedPreset === $key ? 'active' : '' }}" onclick="pickPreset(this)">
            <input type="radio" name="preset_cover" value="{{ $key }}" style="display:none" @checked($selectedPreset === $key)>
            <img src="{{ asset('images/article-covers/' . $key . '.jpg') }}" alt="{{ $alt }}">
          </label>
        @endforeach
      </div>

      <div class="form-hint" style="margin:12px 0 6px;">أو ارفع صورتك الخاصة (JPG/PNG/WEBP، حتى 2MB). عند رفع صورة تُستخدم بدل الجاهزة:</div>
      <input type="file" id="coverFile" name="cover_file" accept="image/png,image/jpeg,image/webp" class="form-input" onchange="previewCover(this)">
      <img id="coverPreview" alt="" style="display:none;margin-top:10px;max-height:160px;border-radius:12px;">

      @error('cover_file') <div class="form-error">{{ $message }}</div> @enderror
      @error('preset_cover') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label class="form-label" for="articleExcerpt">الموجز التعريفي <span class="req">*</span></label>
      <textarea id="articleExcerpt" name="summary" class="form-textarea" maxlength="600" required
                placeholder="اكتب فقرة موجزة توضح أهم النقاط التي يستفيد منها الطالب من مقالك...">{{ old('summary') }}</textarea>
      <div class="form-hint">يظهر هذا الموجز في بطاقة المقال عند عرضه للعامة (بحد أقصى 600 حرف).</div>
      @error('summary') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label class="form-label" for="articleContent">نص المقال الكامل <span class="req">*</span></label>
      <div class="editor-toolbar">
        <button type="button" class="tool-btn" onclick="insertTag('h3')">H3 عنوان فرعي</button>
        <button type="button" class="tool-btn" onclick="insertTag('b')"><b>B عريض</b></button>
        <button type="button" class="tool-btn" onclick="insertTag('i')"><i>I مائل</i></button>
        <button type="button" class="tool-btn" onclick="insertTag('li')">• نقطة قائمة</button>
        <button type="button" class="tool-btn" onclick="insertTag('p')">فقرة جديدة</button>
      </div>
      <textarea id="articleContent" name="content" class="form-textarea editor-rich-area" required
                placeholder="اكتب تفاصيل مقالك هنا...">{{ old('content') }}</textarea>
      <div class="form-hint">الوسوم المسموحة فقط: عنوان فرعي، فقرة، عريض، مائل، قوائم. أي وسوم أخرى تُحذف تلقائياً.</div>
      @error('content') <div class="form-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label class="form-label">الكاتب</label>
      <div class="author-box">سيُنشر المقال باسمك: <strong>{{ auth()->user()->name }}</strong></div>
    </div>

    <div class="editor-actions-bar">
      <button type="submit" class="btn-primary-publish">📤 إرسال المقال للمراجعة والاعتماد من الإدارة</button>
    </div>
  </form>
</div>

<section class="submissions-card">
  <h3 class="submissions-title">📋 سجل مقالاتي المرسلة وموقف الاعتماد</h3>
  <p style="font-size:13.5px;color:var(--text-muted);margin:0 0 18px;">
    تتبع حالة المقالات التي أرسلتها لإدارة المنصة:
  </p>

  @forelse ($articles as $item)
    <div class="sub-item-card">
      <div>
        <div style="font-weight:800;font-size:15px;color:#0F172A;margin-bottom:4px;">{{ $item->title }}</div>
        <div style="font-size:12.5px;color:#64748B;">
          <span>📁 {{ $item->category ?? 'مقال أكاديمي' }}</span>
          <span style="margin:0 6px;">•</span>
          <span>📅 {{ $item->created_at?->format('Y-m-d') }}</span>
        </div>
        @if ($item->status === 'rejected' && $item->rejection_reason)
          <div style="font-size:12.5px;color:#DC2626;margin-top:6px;">سبب الرفض: {{ $item->rejection_reason }}</div>
        @endif
      </div>
      <div>
        @if ($item->status === 'approved')
          <span class="status-badge status-approved">✓ معتمد ومنشور للعامة</span>
        @elseif ($item->status === 'rejected')
          <span class="status-badge status-rejected">✗ مرفوض</span>
        @else
          <span class="status-badge status-pending">⏳ قيد المراجعة</span>
        @endif
      </div>
    </div>
  @empty
    <p style="color:#64748B;font-size:13.5px;margin:0;">لم ترسل أي مقال بعد.</p>
  @endforelse
</section>

@endsection

@push('scripts')
<script>
  function pickPreset(label) {
    document.querySelectorAll('.cover-preset-item').forEach(i => i.classList.remove('active'));
    label.classList.add('active');
    label.querySelector('input').checked = true;
    document.getElementById('coverFile').value = '';
    document.getElementById('coverPreview').style.display = 'none';
  }

  function previewCover(input) {
    const prev = document.getElementById('coverPreview');
    if (input.files && input.files[0]) {
      prev.src = URL.createObjectURL(input.files[0]);
      prev.style.display = 'block';
      document.querySelectorAll('.cover-preset-item').forEach(i => i.classList.remove('active'));
    } else {
      prev.style.display = 'none';
    }
  }

  function insertTag(tag) {
    const ta = document.getElementById('articleContent');
    const start = ta.selectionStart, end = ta.selectionEnd;
    const sel = ta.value.substring(start, end) || 'النص هنا';
    const map = {
      h3: `<h3>${sel}</h3>\n`,
      b:  `<strong>${sel}</strong>`,
      i:  `<em>${sel}</em>`,
      li: `<li>${sel}</li>\n`,
      p:  `<p>${sel}</p>\n`,
    };
    ta.value = ta.value.substring(0, start) + map[tag] + ta.value.substring(end);
    ta.focus();
  }
</script>
@endpush
