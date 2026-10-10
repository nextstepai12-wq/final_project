<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="المساعد الذكي NextStep AI - مساعدك لاكتشاف التخصص والجامعة والمسار الجامعي المناسب">
  <title>المساعد الذكي | NextStep AI</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="../css/header.css" rel="stylesheet">

  <link href="../css/chatbot.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/footer.css">
    <link href="../css/app.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/home.css">
</head>

<body>

  <!-- ======================= HEADER ======================= -->
@include('partials.header')
<script src="{{ asset('js/header-index.js') }}"></script>

  <!-- ======================= PAGE ======================= -->
  <main class="ai-page">

    <!-- Ambient brand background -->


    <!-- ======================= HERO ======================= -->


    <!-- ======================= CHAT EXPERIENCE ======================= -->
    <section class="chat-section" id="chat">
      <div class="ai-container">

        <div class="section-heading">
          <div>
            <span class="section-kicker">SMART GUIDANCE</span>
            <h2>مساعدك في <span>الخطوة التالية</span></h2>
          </div>
          <p>اكتب سؤالك أو اختر أحد الاقتراحات، وسنبدأ معك مباشرة.</p>
        </div>

        <div class="chat-layout">

          <!-- Side information -->
          <aside class="chat-side">
            <div class="side-card side-card-main">
              <div class="side-card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                  <rect x="3" y="7" width="18" height="13" rx="3"/>
                  <path d="M8 7V4h8v3M8 13h.01M16 13h.01M10 17h4"/>
                </svg>
              </div>
              <h3>كيف أساعدك؟</h3>
              <p>
                اسألني عن التخصص المناسب، الجامعات، نسبة التوافق،
                أو كيفية البدء في الاستبيان الذكي.
              </p>

              <div class="side-stat-list">
                <div>
                  <span class="stat-number">01</span>
                  <span>اكتب سؤالك</span>
                </div>
                <div>
                  <span class="stat-number">02</span>
                  <span>احصل على إرشاد</span>
                </div>
                <div>
                  <span class="stat-number">03</span>
                  <span>اتخذ خطوتك</span>
                </div>
              </div>
            </div>

            <div class="side-card side-card-gradient">
              <span class="gradient-label">نصيحة اليوم</span>
              <strong>لا تختار تخصصك بناءً على المعدل فقط.</strong>
              <p>ميولك ومهاراتك وأهدافك جزء مهم من الصورة.</p>
              <div class="gradient-line"></div>
            </div>
          </aside>

          <!-- Main chatbot -->
          <div class="chat-shell">

            <div class="chat-shell-header">
              <div class="chat-profile">
                <div class="chat-avatar-large">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="8" width="18" height="12" rx="3"/>
                    <path d="M12 8V4M8 4h8"/>
                    <circle cx="8.5" cy="14" r="1.1" fill="currentColor" stroke="none"/>
                    <circle cx="15.5" cy="14" r="1.1" fill="currentColor" stroke="none"/>
                  </svg>
                </div>
                <div>
                  <h3>المساعد الذكي</h3>
                  <p><span class="status-dot"></span> متواجد لمساعدتك الآن</p>
                </div>
              </div>

              <div class="chat-header-actions">
                <span class="secure-badge">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3 5 6v5c0 4.6 2.8 8.3 7 10 4.2-1.7 7-5.4 7-10V6l-7-3Z"/>
                    <path d="m9 12 2 2 4-4"/>
                  </svg>
                  آمن
                </span>
                <button class="chat-reset" id="resetChat" type="button" aria-label="إعادة المحادثة">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12a9 9 0 0 1 15.4-6.4L21 8"/>
                    <path d="M21 4v4h-4"/>
                    <path d="M21 12a9 9 0 0 1-15.4 6.4L3 16"/>
                    <path d="M3 20v-4h4"/>
                  </svg>
                </button>
              </div>
            </div>

            <div class="chat-messages" id="chatMessages" aria-live="polite">
              <div class="welcome-message">
                <div class="welcome-mark">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
                <h4>مرحباً بك في NextStep AI 👋</h4>
                <p>أنا هنا لأساعدك في فهم خياراتك الجامعية والوصول إلى الخطوة الأنسب لك.</p>
              </div>

              <div class="msg-row bot">
                <div class="msg-avatar">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="8" width="18" height="12" rx="3"/>
                    <path d="M12 8V4M8 4h8"/>
                    <circle cx="8.5" cy="14" r="1.2" fill="currentColor" stroke="none"/>
                    <circle cx="15.5" cy="14" r="1.2" fill="currentColor" stroke="none"/>
                  </svg>
                </div>
                <div class="msg-content">
                  <span class="msg-name">NextStep AI</span>
                  <div class="msg-bubble">
                    أهلاً فيك! 🌟 شو حابب تعرف اليوم؟ أقدر أساعدك في اختيار التخصص، الجامعات، نسبة التوافق أو الاستبيان الذكي.
                  </div>
                </div>
              </div>
            </div>

            <div class="suggestions-wrap" id="suggestionsWrap">
              <div class="suggestions-title">
                <span>ابدأ بسؤال</span>
                <small>أو اكتب سؤالك بنفسك</small>
              </div>

              <div class="suggestions-grid">
                <button class="suggestion-chip" data-q="كيف بختار التخصص المناسب؟" type="button">
                  <span class="chip-icon blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                      <path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V17h6v-1.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3Z"/>
                    </svg>
                  </span>
                  <span>
                    <b>اختيار التخصص</b>
                    <small>ساعدني أعرف المجال المناسب</small>
                  </span>
                  <svg class="chip-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                  </svg>
                </button>

                <button class="suggestion-chip" data-q="وش أفضل جامعة قريبة مني؟" type="button">
                  <span class="chip-icon cyan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                      <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
                      <path d="M9 10h1M14 10h1M9 14h1M14 14h1"/>
                    </svg>
                  </span>
                  <span>
                    <b>الجامعات</b>
                    <small>أين يمكنني الدراسة؟</small>
                  </span>
                  <svg class="chip-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                  </svg>
                </button>

                <button class="suggestion-chip" data-q="كيف أعرف نسبة توافقي مع تخصص معين؟" type="button">
                  <span class="chip-icon mint">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                      <circle cx="12" cy="12" r="9"/>
                      <path d="M12 3a9 9 0 0 1 9 9"/>
                      <path d="M12 12 17 9"/>
                    </svg>
                  </span>
                  <span>
                    <b>نسبة التوافق</b>
                    <small>هل يناسبني هذا التخصص؟</small>
                  </span>
                  <svg class="chip-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                  </svg>
                </button>

                <button class="suggestion-chip" data-q="كيف أبدأ الاستبيان الذكي؟" type="button">
                  <span class="chip-icon navy">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                      <rect x="3" y="4" width="18" height="16" rx="2"/>
                      <path d="M8 2v4M16 2v4M3 10h18"/>
                      <path d="M8 14h3M8 17h7"/>
                    </svg>
                  </span>
                  <span>
                    <b>الاستبيان الذكي</b>
                    <small>ابدأ رحلة اكتشاف نفسك</small>
                  </span>
                  <svg class="chip-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                  </svg>
                </button>
              </div>
            </div>

            <div class="chat-input-area">
              <div class="input-wrapper">
                <button class="input-tool" type="button" aria-label="اقتراح سؤال" title="اقتراح سؤال">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V17h6v-1.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3Z"/>
                    <path d="M9 21h6"/>
                  </svg>
                </button>

                <input
                  type="text"
                  id="chatInput"
                  autocomplete="off"
                  placeholder="اكتب سؤالك هنا..."
                  aria-label="اكتب سؤالك"
                >

                <button class="chat-send-btn" id="sendBtn" type="button" aria-label="إرسال السؤال">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M22 2 11 13"/>
                    <path d="m22 2-7 20-4-9-9-4 20-7Z"/>
                  </svg>
                </button>
              </div>

              <div class="input-hint">
                <span>اضغط Enter للإرسال</span>
                <span>NextStep AI • خطوتك الذكية نحو مستقبلك</span>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- ======================= FEATURES ======================= -->
    <section class="ai-features">
      <div class="ai-container">
        <div class="section-heading centered">
          <span class="section-kicker">NEXTSTEP EXPERIENCE</span>
          <h2>أكثر من مجرد <span>محادثة</span></h2>
          <p>المساعد جزء من تجربة متكاملة تساعدك على اتخاذ قرار جامعي أوضح.</p>
        </div>

        <div class="feature-grid">
          <article class="feature-card">
            <div class="feature-number">01</div>
            <div class="feature-icon blue">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M12 3a6 6 0 0 0-4 10.5c.6.5 1 1.3 1 2.1V17h6v-1.4c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3Z"/>
                <path d="M9 21h6"/>
              </svg>
            </div>
            <h3>اكتشاف التخصص</h3>
            <p>ابدأ من ميولك وقدراتك لفهم المسارات التي تستحق الاستكشاف.</p>
          </article>

          <article class="feature-card">
            <div class="feature-number">02</div>
            <div class="feature-icon cyan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
                <path d="M9 10h1M14 10h1M9 14h1M14 14h1"/>
              </svg>
            </div>
            <h3>استكشاف الجامعات</h3>
            <p>تعرف على الخيارات الجامعية بطريقة أبسط وأكثر تنظيمًا.</p>
          </article>

          <article class="feature-card">
            <div class="feature-number">03</div>
            <div class="feature-icon mint">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 12 17 9"/>
                <path d="M12 3v3M21 12h-3"/>
              </svg>
            </div>
            <h3>نسبة التوافق</h3>
            <p>افهم مدى توافقك مع التخصصات والخيارات المقترحة لك.</p>
          </article>
        </div>
      </div>
    </section>

  </main>
<div class="floating-widgets">
  <!-- أيقونة المرشد الذكي -->
  <a href="../chatbot.html" class="float-btn ai-guide-btn" aria-label="المرشد الذكي">
    <img src="../assets/chatbot.jpeg" alt="المرشد الذكي" class="ai-guide-avatar">
    <span class="tooltip">المرشد الذكي</span>
</a>

  <!-- أيقونة واتساب -->
  <a href="https://wa.me/970597967157" target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-btn" aria-label="تواصل عبر واتساب">
    <svg viewBox="0 0 24 24" fill="currentColor">
      <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.124-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
    </svg>
    <span class="tooltip">تواصل عبر واتساب</span>
  </a>
</div>
  <!-- ======================= FOOTER ======================= -->
<!-- Footer -->
    <script src="../../Frontend/js/footer-student.js"></script>


  <script>
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const suggestionsWrap = document.getElementById('suggestionsWrap');
    const resetChat = document.getElementById('resetChat');
const chatEndpoint = @json(route('student.chatbot.send'));

    const initialChatHTML = chatMessages.innerHTML;

    const botIconSvg = `
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="8" width="18" height="12" rx="3"/>
        <path d="M12 8V4M8 4h8"/>
        <circle cx="8.5" cy="14" r="1.2" fill="currentColor" stroke="none"/>
        <circle cx="15.5" cy="14" r="1.2" fill="currentColor" stroke="none"/>
      </svg>`;

    function scrollToBottom() {
      chatMessages.scrollTo({
        top: chatMessages.scrollHeight,
        behavior: 'smooth'
      });
    }

    function addUserMessage(text) {
      const row = document.createElement('div');
      row.className = 'msg-row user';
      row.innerHTML = `
        <div class="msg-avatar">أنت</div>
        <div class="msg-content">
          <span class="msg-name">أنت</span>
          <div class="msg-bubble"></div>
        </div>
      `;
      row.querySelector('.msg-bubble').textContent = text;
      chatMessages.appendChild(row);
      scrollToBottom();
    }

    function addBotMessage(text) {
      const row = document.createElement('div');
      row.className = 'msg-row bot';
      row.innerHTML = `
        <div class="msg-avatar">${botIconSvg}</div>
        <div class="msg-content">
          <span class="msg-name">NextStep AI</span>
          <div class="msg-bubble"></div>
        </div>
      `;
      row.querySelector('.msg-bubble').textContent = text;
      chatMessages.appendChild(row);
      scrollToBottom();
    }

    function showTyping() {
      const row = document.createElement('div');
      row.className = 'msg-row bot';
      row.id = 'typingRow';
      row.innerHTML = `
        <div class="msg-avatar">${botIconSvg}</div>
        <div class="msg-content">
          <span class="msg-name">NextStep AI</span>
          <div class="msg-bubble typing-bubble">
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
          </div>
        </div>
      `;
      chatMessages.appendChild(row);
      scrollToBottom();
    }

    function removeTyping() {
      const row = document.getElementById('typingRow');
      if (row) row.remove();
    }

    async function handleSend() {
  const text = chatInput.value.trim();
  if (!text || sendBtn.disabled) return;

  suggestionsWrap.classList.add('is-hidden');
  addUserMessage(text);
  chatInput.value = '';
  sendBtn.disabled = true;
  showTyping();

  try {
    const response = await fetch(chatEndpoint, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ message: text })
    });

    const result = await response.json().catch(() => ({}));

    if (!response.ok) {
      throw new Error(
        result.errors?.message?.[0] ||
        result.message ||
        'تعذر الحصول على رد من المساعد.'
      );
    }

    removeTyping();
    addBotMessage(result.answer || 'وصل رد فارغ من المساعد.');
  } catch (error) {
    removeTyping();
    addBotMessage(error.message || 'تعذر الاتصال بالمساعد، حاول مرة أخرى.');
  } finally {
    sendBtn.disabled = false;
    chatInput.focus();
  }
}

    function resetConversation() {

      chatMessages.innerHTML = initialChatHTML;
      suggestionsWrap.classList.remove('is-hidden');
      chatInput.value = '';
      sendBtn.disabled = false;
      chatInput.focus();
    }

    sendBtn.addEventListener('click', handleSend);

    chatInput.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        event.preventDefault();
        handleSend();
      }
    });

    resetChat.addEventListener('click', resetConversation);

    document.querySelectorAll('.suggestion-chip').forEach((chip) => {
      chip.addEventListener('click', () => {
        chatInput.value = chip.dataset.q;
        handleSend();
      });
    });

    document.querySelector('.input-tool').addEventListener('click', () => {
      const firstSuggestion = document.querySelector('.suggestion-chip');
      if (firstSuggestion) {
        chatInput.value = firstSuggestion.dataset.q;
        chatInput.focus();
      }
    });
  </script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const trigger = document.querySelector(".soon-trigger");
    const wrapper = document.querySelector(".popover-wrapper");

    trigger.addEventListener("click", function (e) {
      e.preventDefault();

      wrapper.classList.toggle("active");
    });

    // إغلاق القائمة عند الضغط خارجها
    document.addEventListener("click", function (e) {
      if (!wrapper.contains(e.target)) {
        wrapper.classList.remove("active");
      }
    });
  });
</script>
</body>
</html>
