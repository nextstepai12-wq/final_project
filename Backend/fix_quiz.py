import sys

with open(r'D:\NextStep12-AI\Backend\resources\views\pages\quiz.blade.php', 'r', encoding='utf-8') as f:
    original_content = f.read()

# Extract the script block
script_start = original_content.find('<script>')
script_end = original_content.find('</script>', script_start) + 9
script_block = original_content[script_start:script_end]

# Extract the style block
style_start = original_content.find('<style>')
style_end = original_content.find('</style>', style_start) + 8
style_block = original_content[style_start:style_end]

new_html = f'''<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{{{ csrf_token() }}}}">
<title>الاستبيان الذكي — NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{{{ asset('css/app.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/header.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/quiz.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/footer.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/home.css') }}}}" rel="stylesheet">
{style_block}
</head>
<body>

<!-- ======================= HEADER ======================= -->
<script src="{{{{ asset('js/header-index.js') }}}}"></script>

<!-- ======================= QUIZ ======================= -->
<div class="quiz-wrap">

  <!-- عنصر الروبوت الإرشادي على أقصى اليسار -->
  <div class="robot-assistant">
    <div class="robot-speech-bubble">
      نحن هنا لمساعدتك على اكتشاف أفضل مستقبل لك
    </div>
    <div class="robot-img-container">
      <img src="{{{{ asset('assets/chatbot.png') }}}}" alt="NextStep AI Robot" class="robot-character">
    </div>
  </div>

  <!-- حاوية الاستبيان المركزية -->
  <div class="quiz-container-center">
    
    <!-- عنوان ووصف الصفحة المضاف -->
    <div class="quiz-page-header">
      <h1>الاستبيان الذكي</h1>
      <p>أجب بصدق للحصول على نتائج أدق</p>
    </div>

    <div class="ring-wrap" id="ringWrap">
      <div class="quiz-card" id="quizCard">

        <!-- Loading View -->
        <div class="quiz-loading" id="quizLoading">
          <div class="quiz-spinner"></div>
          <span>جاري تحميل أسئلة الاستبيان...</span>
        </div>

        <!-- Question View -->
        <div id="questionView" style="display:none;">
          <div class="card-top">
            <div class="mini-path" id="miniPath"></div>
            <div class="q-counter"><b id="qNum">1</b>/<span id="qTotal">...</span></div>
          </div>

          <div class="quiz-question" id="qText"></div>
          <div style="font-size: 12.5px; color: var(--blue, #2f6bff); font-weight: 700; margin-top: -16px; margin-bottom: 18px;">
            💡 يمكنك اختيار إجابة واحدة أو إجابتين كحد أقصى
          </div>
          <div class="quiz-options" id="qOptions"></div>

          <div class="quiz-nav">
            <button class="quiz-nav-btn" id="btnPrev" type="button" disabled>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M11 19l-7-7 7-7"/></svg>
              السابق
            </button>
            <button class="quiz-finish-btn" id="btnFinish" type="button" disabled>
              إنهاء الاختبار
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
            </button>
            <button class="quiz-nav-btn primary" id="btnNext" type="button">
              التالي
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path fill="rgb(252, 250, 255)" d="M41.4 297.4C28.9 309.9 28.9 330.2 41.4 342.7L169.4 470.7C181.9 483.2 202.2 483.2 214.7 470.7C227.2 458.2 227.2 437.9 214.7 425.4L141.3 352L576 352C593.7 352 608 337.7 608 320C608 302.3 593.7 288 576 288L141.3 288L214.7 214.6C227.2 202.1 227.2 181.8 214.7 169.3C202.2 156.8 181.9 156.8 169.4 169.3L41.4 297.3z"/></svg>
            </button>
          </div>
        </div>

        <!-- Completion state -->
        <div class="quiz-done" id="doneView" style="display:none;">
          <div class="done-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
          </div>
          <h2>خلصنا! 🎉</h2>
          <p>جاوبت على كل الأسئلة. حللنا إجاباتك وطلعنالك أنسب التخصصات المناسبة لميولك ومهاراتك.</p>
          <a href="{{{{ route('pages.results') }}}}" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;padding:12px 24px;border-radius:999px;background:var(--blue, #2f6bff);color:#fff;font-weight:700;">
            شوف النتيجة
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:20px;height:20px;"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="quiz-toast" id="quizToast">يمكنك اختيار إجابتين كحد أقصى لهذا السؤال</div>

<!-- ======================= FOOTER ======================= -->
<script src="{{{{ asset('js/footer-index.js') }}}}"></script>

{script_block}
</body>
</html>
'''

with open(r'D:\NextStep12-AI\Backend\resources\views\pages\quiz.blade.php', 'w', encoding='utf-8') as f:
    f.write(new_html)

