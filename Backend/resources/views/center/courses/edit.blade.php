<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <title>تعديل الدورة التدريبية | {{ $course->title }} — NextStep AI</title>

  <!-- Google Fonts: Cairo & Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo.png') }}">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            'brand-navy': '#16233D',
            'brand-blue': '#2F6BFF',
            'brand-cyan': '#35D0FF',
            'brand-mint': '#16C088',
            'surface-light': '#F8FAFC',
            'card-border': '#E2E8F0',
            primary: '#16233D',
            secondary: '#2F6BFF',
            background: '#F8FAFC',
            surface: '#FFFFFF',
          },
          fontFamily: {
            sans: ['Cairo', 'Poppins', 'sans-serif'],
            cairo: ['Cairo', 'sans-serif'],
            poppins: ['Poppins', 'sans-serif']
          }
        }
      }
    };
  </script>

  <!-- Portal Stylesheets -->
  <link rel="stylesheet" href="{{ asset('css/center-portal.css') }}">
  <link rel="stylesheet" href="{{ asset('css/center-sidebar.css') }}">
</head>
<body class="bg-surface-light text-slate-800 font-sans antialiased">
  <div class="portal-wrapper min-h-screen flex">
    <!-- السايدبار الموحد -->
    <aside id="centerSidebar" class="center-portal-sidebar"></aside>

    <!-- المحتوى الرئيسي -->
    <main class="portal-main-content flex-1 p-6 md:p-8 max-w-5xl mx-auto">
      <!-- ترويسة الصفحة والتنقل السريع -->
      <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
          <div class="flex items-center gap-2 text-xs text-slate-500 font-medium mb-1">
            <a href="{{ route('center.courses') }}" class="hover:text-blue-600 transition-colors">الدورات التدريبية</a>
            <span>/</span>
            <span class="text-slate-700 font-bold">تعديل الدورة</span>
          </div>
          <h1 class="text-2xl font-black text-slate-900 tracking-tight">تعديل الدورة التدريبية</h1>
        </div>
        <div class="flex items-center gap-3">
          <a href="{{ route('center.courses') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">
            إلغاء والعودة
          </a>
          <a href="{{ route('center.courses.dashboard', $course->id) }}" class="px-4 py-2 rounded-xl text-xs font-bold text-blue-600 bg-blue-50 border border-blue-200 hover:bg-blue-100 transition-colors flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">monitoring</span>
            لوحة مؤشرات الدورة
          </a>
        </div>
      </div>

      @if (session('status'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
          <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
          <div class="font-bold mb-1 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]">error</span>
            يرجى تصحيح الأخطاء التالية:
          </div>
          <ul class="list-disc list-inside space-y-1 text-xs">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- بطاقة نموذج التعديل -->
      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-blue-600">edit_square</span>
            <div>
              <h2 class="text-base font-bold text-slate-900">بيانات الدورة التدريبية</h2>
              <p class="text-xs text-slate-500">قم بتحديث معلومات الدورة والأسعار والمحتوى التدريبي</p>
            </div>
          </div>
          <span class="status-badge {{ $course->status === 'published' ? 'status-badge-active' : 'status-badge-pending' }}">
            {{ $course->status === 'published' ? 'منشورة' : 'مسودة' }}
          </span>
        </div>

        <form method="POST" action="{{ route('center.courses.update', $course->id) }}" class="p-6 md:p-8 space-y-6">
          @csrf
          @method('PUT')

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-2">عنوان الدورة التدريبية *</label>
            <input name="title" type="text" class="form-input w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" value="{{ old('title', $course->title) }}" required>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-2">المجال / التصنيف</label>
              <input name="category" type="text" class="form-input w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" value="{{ old('category', $course->category) }}" placeholder="مثال: الذكاء الاصطناعي">
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-2">المستوى التدريبي</label>
              <select name="level" class="form-input w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none bg-white">
                <option value="all" {{ old('level', $course->level) === 'all' ? 'selected' : '' }}>جميع المستويات</option>
                <option value="beginner" {{ old('level', $course->level) === 'beginner' ? 'selected' : '' }}>مبتدئ</option>
                <option value="intermediate" {{ old('level', $course->level) === 'intermediate' ? 'selected' : '' }}>متوسط</option>
                <option value="advanced" {{ old('level', $course->level) === 'advanced' ? 'selected' : '' }}>متقدم / احترافي</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-2">المدة (بالساعات)</label>
              <input name="duration" type="number" min="1" class="form-input w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none font-poppins" value="{{ old('duration', $course->duration) }}">
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-2">رسوم الدورة (ريال سعودي)</label>
              <input name="price" type="number" step="0.01" min="0" class="form-input w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none font-poppins" value="{{ old('price', $course->price) }}">
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 mb-2">الوصف والمخرجات التعليمية</label>
            <textarea name="description" rows="5" class="form-input w-full rounded-xl border border-slate-200 p-3 text-sm focus:ring-2 focus:ring-blue-600 outline-none" placeholder="اكتب وصفاً مفصلاً للدورة وأهدافها والجمهور المستهدف...">{{ old('description', $course->description) }}</textarea>
          </div>

          <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('center.courses') }}" class="px-6 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">إلغاء</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition-colors flex items-center gap-2">
              <span class="material-symbols-outlined text-[18px]">save</span>
              <span>حفظ التعديلات</span>
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script src="{{ asset('js/center-sidebar.js') }}"></script>
</body>
</html>
