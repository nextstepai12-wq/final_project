@extends('layouts.student')

@section('title', 'الاستبيان الذكي | NextStep AI')

@push('styles')
<link href="{{ asset('css/quiz.css') }}" rel="stylesheet">
@endpush

@section('content')

<!-- ======================= QUIZ ======================= -->
<div class="quiz-wrap">

  <div class="robot-assistant">
    <div class="robot-speech-bubble">
      نحن هنا لمساعدتك على اكتشاف أفضل مستقبل لك
    </div>
    <div class="robot-img-container">
      <img src="{{ asset('assets/chatbot.png') }}" alt="NextStep AI Robot" class="robot-character">
    </div>
  </div>

  <div class="quiz-container-center">

    <div class="quiz-page-header">
      <h1>الاستبيان الذكي</h1>
      <p>أجب بصدق للحصول على نتائج أدق</p>
    </div>

    <div class="ring-wrap" id="ringWrap">
      <div class="quiz-card" id="quizCard">

        <div id="questionView">
          <div class="card-top">
            <div class="mini-path" id="miniPath"></div>
            <div class="q-counter"><b id="qNum">0</b>/<span id="qTotal">0</span></div>
          </div>

          <div class="quiz-question" id="qText"></div>
          <div class="quiz-options" id="qOptions"></div>

          <div class="quiz-nav">
            <button class="quiz-nav-btn" id="btnPrev" type="button">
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
          <p>جاوبت على كل الأسئلة. راح نحلل إجاباتك ونطلعلك أنسب التخصصات المناسبة لك.</p>
          <a href="{{ route('student.results') }}" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
            شوف النتيجة
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
          </a>
        </div>

        <!-- Locked state (إعادة الاختبار غير متاحة الآن) -->
        <div class="quiz-done" id="lockedView" style="display:none;">
          <div class="done-icon" style="background:#FEF3C7;color:#B45309;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <h2>إعادة الاختبار غير متاحة الآن</h2>
          <p id="lockedMsg"></p>
          <a href="{{ route('student.results') }}" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
            العودة للنتائج
          </a>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
/* ======================= QUIZ DATA ======================= */
let questions = [];
const brandColors = ['#2f6bff', '#48e6b0', '#173b73'];

/* ======================= STATE ======================= */
let current = 0;
let answers = [];
let attemptToken = '';
let interestId = null;

/* ======================= DOM ======================= */
const ringWrap = document.getElementById('ringWrap');
const miniPath = document.getElementById('miniPath');
const qNum = document.getElementById('qNum');
const qText = document.getElementById('qText');
const qOptions = document.getElementById('qOptions');
const btnPrev = document.getElementById('btnPrev');
const btnNext = document.getElementById('btnNext');
const btnFinish = document.getElementById('btnFinish');
const questionView = document.getElementById('questionView');
const doneView = document.getElementById('doneView');
const lockedView = document.getElementById('lockedView');
const quizCard = document.getElementById('quizCard');

function showLocked(message) {
  questionView.style.display = 'none';
  doneView.style.display = 'none';
  document.getElementById('lockedMsg').textContent =
    message || 'يمكنك إعادة الاختبار لاحقاً.';
  lockedView.style.display = 'block';
}

async function loadQuestions() {
  try {
    const res = await fetch('/student/quiz/questions', {
      headers: { 'Accept': 'application/json' }
    });

    if (res.status === 401) {
      window.location.href = '/login';
      return;
    }

    const data = await res.json().catch(() => ({}));

    if (res.status === 429) {
      showLocked(data.message);
      return;
    }

    if (data.status === 'success') {
      questions = data.questions;
      attemptToken = data.attempt_token;
      interestId = data.interest_id;
      answers = new Array(questions.length).fill(null);

      document.getElementById('qTotal').textContent = questions.length;
      document.getElementById('qNum').textContent = "1";

      buildMiniPath();
      renderQuestion();
      updateFinishState();
    } else {
      alert('خطأ في تحميل الأسئلة: ' + (data.message || ''));
    }
  } catch (err) {
    console.error(err);
    alert('تعذر تحميل الأسئلة. يرجى تحديث الصفحة.');
  }
}

function buildMiniPath(){
  miniPath.innerHTML = '';
  questions.forEach((_, i) => {
    const dot = document.createElement('span');
    dot.className = 'mini-dot';
    dot.dataset.index = i;
    miniPath.appendChild(dot);
  });
}

function updateMiniPath(){
  const dots = miniPath.querySelectorAll('.mini-dot');
  dots.forEach((dot, i) => {
    dot.classList.remove('done', 'active');
    if (i < current) dot.classList.add('done');
    else if (i === current) dot.classList.add('active');
  });
}

function updateRing(){
  const pct = Math.round(((current + 1) / questions.length) * 100);
  ringWrap.style.setProperty('--progress', pct);
}

function renderQuestion(){
  const q = questions[current];
  qNum.textContent = current + 1;
  qText.textContent = q.text;

  qOptions.innerHTML = '';
  q.options.forEach((opt, i) => {
    const el = document.createElement('div');
    el.className = 'quiz-option' + (answers[current] === i ? ' selected' : '');
    el.innerHTML = '<span>' + opt.text + '</span><span class="opt-check"></span>';
    el.addEventListener('click', () => {
      answers[current] = i;
      spawnBurst(el);
      renderQuestion();
      updateFinishState();
    });
    qOptions.appendChild(el);
  });

  btnPrev.disabled = current === 0;
  btnNext.style.display = current === questions.length - 1 ? 'none' : 'inline-flex';

  updateMiniPath();
  updateRing();
}

function updateFinishState(){
  const allAnswered = answers.every(a => a !== null);
  btnFinish.disabled = !allAnswered;
}

function spawnBurst(targetEl){
  const rect = targetEl.getBoundingClientRect();
  const cardRect = quizCard.getBoundingClientRect();
  const originX = rect.left - cardRect.left + rect.width / 2;
  const originY = rect.top - cardRect.top + rect.height / 2;

  for (let i = 0; i < 10; i++){
    const dot = document.createElement('span');
    dot.className = 'burst-dot';
    const angle = (Math.PI * 2 * i) / 10 + Math.random() * 0.4;
    const dist = 34 + Math.random() * 26;
    const fx = Math.cos(angle) * dist;
    const fy = Math.sin(angle) * dist;
    dot.style.left = originX + 'px';
    dot.style.top = originY + 'px';
    dot.style.background = brandColors[i % brandColors.length];
    dot.style.setProperty('--fly', 'translate(' + fx + 'px,' + fy + 'px)');
    quizCard.appendChild(dot);
    dot.addEventListener('animationend', () => dot.remove());
  }
}

function spawnConfetti(){
  const cardWidth = quizCard.clientWidth;
  for (let i = 0; i < 36; i++){
    const piece = document.createElement('span');
    piece.className = 'confetti-piece';
    const startX = Math.random() * cardWidth;
    const fallY = 220 + Math.random() * 140;
    const driftX = (Math.random() - 0.5) * 120;
    piece.style.left = startX + 'px';
    piece.style.background = brandColors[i % brandColors.length];
    piece.style.setProperty('--fall', 'translate(' + driftX + 'px,' + fallY + 'px)');
    piece.style.setProperty('--spin', (Math.random() * 480 - 240) + 'deg');
    piece.style.animationDelay = (Math.random() * 0.3) + 's';
    quizCard.appendChild(piece);
    piece.addEventListener('animationend', () => piece.remove());
  }
}

btnPrev.addEventListener('click', () => {
  if (current > 0){ current--; renderQuestion(); }
});
btnNext.addEventListener('click', () => {
  if (current < questions.length - 1){ current++; renderQuestion(); }
});

function resetFinishBtn() {
  btnFinish.disabled = false;
  btnFinish.textContent = "إنهاء الاختبار";
}

btnFinish.addEventListener('click', async () => {
  if (btnFinish.disabled) return;

  btnFinish.disabled = true;
  btnFinish.textContent = "جاري الحفظ...";

  const payload = {
    interest_id: interestId,
    attempt_token: attemptToken,
    answers: questions.map((q, idx) => ({
      question_id: q.id,
      selected_option_ids: [q.options[answers[idx]].id]
    }))
  };

  try {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': csrfToken
    };

    // 1) حفظ الإجابات
    const res = await fetch('/student/quiz/responses', {
      method: 'POST',
      headers,
      body: JSON.stringify(payload)
    });

    if (!res.ok) {
      const data = await res.json().catch(() => ({}));
      if (res.status === 429) { showLocked(data.message); return; }
      alert(data.message || 'خطأ في إرسال الإجابات');
      resetFinishBtn();
      return;
    }

    // 2) احتساب التوصيات (لازم نتأكد من نجاحه)
    const gen = await fetch('/quiz/generate-recommendations', {
      method: 'POST',
      headers
    });

    if (!gen.ok) {
      const g = await gen.json().catch(() => ({}));
      if (gen.status === 429) { showLocked(g.message); return; }
      alert(g.message || 'تعذر احتساب النتائج، حاول مرة أخرى.');
      resetFinishBtn();
      return;
    }

    questionView.style.display = 'none';
    doneView.style.display = 'block';
    ringWrap.classList.add('complete');
    spawnConfetti();

  } catch (err) {
    console.error(err);
    alert('تعذر إرسال الإجابات');
    resetFinishBtn();
  }
});

loadQuestions();
</script>
@endpush
