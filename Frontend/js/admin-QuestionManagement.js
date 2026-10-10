/**
 * ==============================================================================
 * admin-QuestionManagement.js
 * المحرك التفاعلي لإدارة بنك الأسئلة ومصفوفة الأوزان الثمانية (8D Dimensions Vector)
 * منصة NextStep AI — التوجيه الأكاديمي والمهني الذكي
 * ==============================================================================
 */

// 1. قاعدة بيانات الأسئلة التفاعلية لعائلة الحوسبة والذكاء الاصطناعي
let questionsDatabase = [
  {
    id: 1,
    code: "Q-CS-0021",
    indexStr: "001",
    stem: "عند مواجهة مشكلة برمجية أو تقنية معقدة أثناء مشروع تطبيقي، ما هي الخطوة الأولى التي تفضل القيام بها عادة؟",
    status: "نشط",
    isActive: true,
    family: "الحوسبة والذكاء الاصطناعي",
    difficulty: "0.72",
    method: "اختيار من متعدد أحادي — (Single Vector Score)",
    associatedFamilies: ["الحوسبة والذكاء الاصطناعي", "الهندسة والطاقة", "العلوم الحيوية"],
    options: [
      {
        id: "A",
        letter: "أ",
        text: "أقوم بتفكيك المشكلة تحليلياً إلى أجزاء صغيرة وأبحث في وثائق النظام وخوارزميات الحل.",
        isAiBest: true,
        weights: {
          analytical: 3,
          technical: 3,
          creative: 2,
          practical: 1,
          communication: 0,
          leadership: 0,
          human: 0,
          precision: 3
        }
      },
      {
        id: "B",
        letter: "ب",
        text: "أفضل استشارة زملائي أو طرح المشكلة في مجتمعات المطورين للنقاش والوصول إلى حل مشترك.",
        isAiBest: false,
        weights: {
          analytical: 1,
          technical: 1,
          creative: 1,
          practical: 0,
          communication: 3,
          leadership: 2,
          human: 1,
          precision: 1
        }
      },
      {
        id: "C",
        letter: "ج",
        text: "أقوم بتجربة حلول ابتكارية غير تقليدية وبناء نماذج سريعة (Rapid Prototyping) حتى أكتشف نمط العطل.",
        isAiBest: false,
        weights: {
          analytical: 2,
          technical: 2,
          creative: 3,
          practical: 2,
          communication: 1,
          leadership: 1,
          human: 0,
          precision: 1
        }
      }
    ]
  },
  {
    id: 2,
    code: "Q-CS-0022",
    indexStr: "002",
    stem: "ما مدى اهتمامك بفهم بنية الشبكات العصبية العميقة وخوارزميات تعلم الآلة مقارنة بتطوير واجهات المستخدم؟",
    status: "نشط",
    isActive: true,
    family: "الحوسبة والذكاء الاصطناعي",
    difficulty: "0.85",
    method: "اختيار من متعدد أحادي — (Single Vector Score)",
    associatedFamilies: ["الحوسبة والذكاء الاصطناعي", "علم البيانات"],
    options: [
      {
        id: "A",
        letter: "أ",
        text: "أفضل التعمق الرياضي في نماذج تعلم الآلة وتدريب الخوارزميات على مجموعات البيانات الضخمة.",
        isAiBest: true,
        weights: { analytical: 3, technical: 3, creative: 1, practical: 2, communication: 0, leadership: 0, human: 0, precision: 3 }
      },
      {
        id: "B",
        letter: "ب",
        text: "أحب تصميم واجهات مستخدم جذابة تركز على تجربة المستخدم وسهولة الاستخدام.",
        isAiBest: false,
        weights: { analytical: 1, technical: 2, creative: 3, practical: 2, communication: 2, leadership: 1, human: 2, precision: 1 }
      },
      {
        id: "C",
        letter: "ج",
        text: "أفضل الدمج بين بنية البيانات الخلفية والتكامل السحابي لتطبيقات الويب.",
        isAiBest: false,
        weights: { analytical: 2, technical: 3, creative: 1, practical: 3, communication: 1, leadership: 1, human: 0, precision: 2 }
      }
    ]
  },
  {
    id: 3,
    code: "Q-CS-0023",
    indexStr: "003",
    stem: "إذا أتيحت لك فرصة قيادة مشروع برمجي جامعي، كيف تفضل توزيع المهام داخل فريق العمل؟",
    status: "نشط",
    isActive: true,
    family: "الحوسبة والذكاء الاصطناعي",
    difficulty: "0.64",
    method: "اختيار من متعدد أحادي — (Single Vector Score)",
    associatedFamilies: ["الحوسبة والذكاء الاصطناعي", "إدارة الأعمال والتكنولوجيا"],
    options: [
      {
        id: "A",
        letter: "أ",
        text: "أضع خطة عمل تفصيلية وجدولاً زمنياً وأتابع تنفيذ المهام التقنية بدقة يومية.",
        isAiBest: false,
        weights: { analytical: 2, technical: 2, creative: 1, practical: 2, communication: 2, leadership: 3, human: 1, precision: 3 }
      },
      {
        id: "B",
        letter: "ب",
        text: "أركز على تعزيز الروح الإيجابية وحل النزاعات بين أفراد الفريق ودعم من يواجه صعوبة.",
        isAiBest: false,
        weights: { analytical: 1, technical: 0, creative: 1, practical: 1, communication: 3, leadership: 2, human: 3, precision: 1 }
      },
      {
        id: "C",
        letter: "ج",
        text: "أشجع التفكير الابتكاري وتجربة أحدث التقنيات وأترك حرية التنفيذ لأعضاء الفريق.",
        isAiBest: true,
        weights: { analytical: 2, technical: 2, creative: 3, practical: 2, communication: 2, leadership: 2, human: 1, precision: 1 }
      }
    ]
  },
  {
    id: 4,
    code: "Q-CS-0024",
    indexStr: "004",
    stem: "عند اكتشاف ثغرة أمنية أو خلل غير متوقع في نظام محوسب يعمل فعلياً، ما التصرف الأمثل بالنسبة لك؟",
    status: "قيد المراجعة",
    isActive: false,
    family: "الحوسبة والذكاء الاصطناعي",
    difficulty: "0.78",
    method: "اختيار من متعدد أحادي — (Single Vector Score)",
    associatedFamilies: ["الحوسبة والذكاء الاصطناعي", "الأمن السيبراني"],
    options: [
      {
        id: "A",
        letter: "أ",
        text: "عزل الجزء المصاب فوراً وتحليل سجلات النظام لتحديد مسار الهجوم وسد الثغرة جذرياً.",
        isAiBest: true,
        weights: { analytical: 3, technical: 3, creative: 1, practical: 2, communication: 1, leadership: 1, human: 0, precision: 3 }
      },
      {
        id: "B",
        letter: "ب",
        text: "إبلاغ أصحاب المصلحة والمستخدمين المتأثرين وتنسيق خطة استجابة طارئة.",
        isAiBest: false,
        weights: { analytical: 1, technical: 1, creative: 0, practical: 1, communication: 3, leadership: 3, human: 2, precision: 2 }
      },
      {
        id: "C",
        letter: "ج",
        text: "بناء اختبارات اختراق وتحديث الجدران النارية ومحاكاة هجمات مماثلة مستقبلاً.",
        isAiBest: false,
        weights: { analytical: 2, technical: 3, creative: 2, practical: 3, communication: 1, leadership: 1, human: 0, precision: 2 }
      }
    ]
  }
];

let activeQuestionIndex = 0;
let studentSelectedChoice = "A";

// أسماء الأبعاد الثمانية ومسمياتها بالإنجليزية
const dimensionsInfo = {
  analytical: { ar: "تحليلي", en: "Analytical", dotColor: "#8B5CF6" },
  technical: { ar: "تقني", en: "Technical", dotColor: "#2F68FF" },
  creative: { ar: "إبداعي", en: "Creative", dotColor: "#F59E0B" },
  practical: { ar: "عملي", en: "Practical", dotColor: "#10B981" },
  communication: { ar: "تواصل", en: "Communication", dotColor: "#173873" },
  leadership: { ar: "قيادة", en: "Leadership", dotColor: "#D97706" },
  human: { ar: "إنساني", en: "Human-Centric", dotColor: "#EC4899" },
  precision: { ar: "دقة", en: "Precision", dotColor: "#35D0FF" }
};

// ------------------------------------------------------------------------------
// 2. تهيئة التطبيق عند اكتمال تحميل الصفحة (Initialization)
// ------------------------------------------------------------------------------
document.addEventListener("DOMContentLoaded", () => {
  loadQuestionIntoEditor(activeQuestionIndex);
  renderQuestionsNavigator();
  setupLiveSyncListeners();
  setupOptionExpandToggles();
  setupHeaderAccount();
});

// ------------------------------------------------------------------------------
// 3. تحميل بيانات السؤال المحدد داخل المحرر والمعاينة الحية
// ------------------------------------------------------------------------------
function loadQuestionIntoEditor(index) {
  if (index < 0 || index >= questionsDatabase.length) return;
  activeQuestionIndex = index;
  const q = questionsDatabase[index];

  // 1. هيدر السؤال
  const indexEl = document.getElementById("editorQuestionIndex");
  if (indexEl) indexEl.textContent = q.indexStr;

  const codeEl = document.getElementById("editorQuestionCode");
  if (codeEl) codeEl.textContent = `ID: ${q.code}`;

  const diffEl = document.getElementById("editorQuestionDiff");
  if (diffEl) diffEl.textContent = `صعوبة: ${q.difficulty}`;

  const activeToggle = document.getElementById("questionActiveToggle");
  if (activeToggle) activeToggle.checked = q.isActive;

  // 2. نص السؤال والعداد
  const stemInput = document.getElementById("questionStemInput");
  if (stemInput) {
    stemInput.value = q.stem;
    updateStemCharCounter();
  }

  // 3. خيارات الإجابة
  renderEditorOptions(q);

  // 4. تحديث المعاينة الحية للطالب
  updateStudentLivePreview();

  // 5. تمييز العنصر النشط في القائمة الجانبية للأسئلة
  renderQuestionsNavigator();
}

// تحديث عداد الحروف لنص السؤال
function updateStemCharCounter() {
  const stemInput = document.getElementById("questionStemInput");
  const counter = document.getElementById("stemCharCounter");
  if (stemInput && counter) {
    counter.textContent = `${stemInput.value.length} / 160 حرف`;
  }
}

// ------------------------------------------------------------------------------
// 4. بناء وعرض خيارات الإجابة ومصفوفة الأبعاد 8D التفاعلية
// ------------------------------------------------------------------------------
function renderEditorOptions(question) {
  const container = document.getElementById("optionsListContainer");
  if (!container) return;

  container.innerHTML = question.options.map((opt, optIdx) => {
    // حساب مجموع أوزان هذا الخيار
    const totalWeights = Object.values(opt.weights).reduce((a, b) => a + b, 0);

    // الخيار أ يكون مفتوحاً وموسعاً تلقائياً
    const isFirst = (optIdx === 0);
    const expandStyle = isFirst ? "display: block;" : "display: none;";
    const expandBtnText = isFirst ? "إخفاء مصفوفة الأبعاد ▲" : "تعديل الأوزان التفصيلية (8D Matrix) ▾";

    // توليد شبكة الأبعاد الثمانية 8D
    const dimensionsHtml = Object.keys(dimensionsInfo).map(dimKey => {
      const dim = dimensionsInfo[dimKey];
      const currentScore = opt.weights[dimKey] ?? 0;

      return `
        <div class="dimension-cell-item">
          <div class="dim-name-row">
            <span class="dim-icon-dot" style="background:${dim.dotColor};"></span>
            <span>${dim.ar}</span>
          </div>
          <div class="dim-weight-selector">
            ${[0, 1, 2, 3].map(scoreVal => `
              <button type="button" 
                      class="btn-weight-score ${currentScore === scoreVal ? (scoreVal >= 3 ? 'active score-high' : 'active') : ''}"
                      onclick="changeOptionWeight(${optIdx}, '${dimKey}', ${scoreVal})"
                      title="${dim.ar}: ${scoreVal} نقاط">
                ${scoreVal}
              </button>
            `).join("")}
          </div>
        </div>
      `;
    }).join("");

    // توليد شريط كبسولات الأوزان المختصرة
    const summaryPills = Object.keys(opt.weights)
      .filter(k => opt.weights[k] > 0)
      .map(k => `<span class="weight-pill-tag">${dimensionsInfo[k].ar}: <strong>${opt.weights[k]}</strong></span>`)
      .join("");

    return `
      <div class="option-item-card" id="optionCard-${optIdx}">
        <div class="option-card-head">
          <div class="option-title-left">
            <span class="option-symbol-badge">${opt.letter}</span>
            <span class="option-name-string">الخيار ${opt.letter === 'أ' ? 'الأول' : (opt.letter === 'ب' ? 'الثاني' : (opt.letter === 'ج' ? 'الثالث' : 'الرابع'))} (Option ${opt.id})</span>
            ${opt.isAiBest ? `<span class="option-ai-badge">الخيار الأكثر دقة للذكاء الاصطناعي</span>` : ''}
          </div>
          <div class="option-card-actions">
            <button type="button" class="btn-option-icon" title="نسخ الخيار" onclick="duplicateOption(${optIdx})">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
            </button>
            <button type="button" class="btn-option-icon delete" title="حذف الخيار" onclick="deleteOption(${optIdx})">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            </button>
          </div>
        </div>

        <div class="option-card-body">
          <input type="text" 
                 class="option-text-input" 
                 id="optionInput-${optIdx}" 
                 value="${opt.text}" 
                 oninput="handleOptionTextInput(${optIdx}, this.value)" 
                 placeholder="اكتب نص خيار الإجابة هنا...">

          <!-- شريط الملخص عند الإغلاق -->
          <div class="compact-weights-summary-bar">
            <div class="weights-pill-collection">
              ${summaryPills || '<span style="font-size:11px; color:#94A3B8;">لم يتم تعيين أوزان بعد</span>'}
            </div>
            <button type="button" class="btn-toggle-matrix-expand" onclick="toggleOptionMatrixExpand(${optIdx})">
              <span id="expandText-${optIdx}">${expandBtnText}</span>
            </button>
          </div>

          <!-- مصفوفة الأبعاد الثمانية 8D التفاعلية التفصيلية -->
          <div class="interactive-8d-matrix-box" id="matrixBox-${optIdx}" style="${expandStyle}">
            <div class="matrix-box-header">
              <div class="matrix-box-title">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#2F68FF" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                <span>معايرة متجهات الأبعاد الثمانية (Dimensions Vector 8D)</span>
              </div>
              <span class="matrix-total-pill" id="totalWeightsBadge-${optIdx}">مجموع الأوزان: ${totalWeights} نقطة</span>
            </div>
            <div class="dimensions-8d-grid">
              ${dimensionsHtml}
            </div>
          </div>
        </div>
      </div>
    `;
  }).join("");
}

// تغيير وزن أحد الأبعاد الثمانية
function changeOptionWeight(optIdx, dimKey, scoreVal) {
  const q = questionsDatabase[activeQuestionIndex];
  if (!q || !q.options[optIdx]) return;

  q.options[optIdx].weights[dimKey] = scoreVal;
  renderEditorOptions(q);
  showToast(`تم تعيين بُعد "${dimensionsInfo[dimKey].ar}" بقيمة ${scoreVal} نقاط`);
}

// توسيع أو طي مصفوفة الأبعاد
function toggleOptionMatrixExpand(optIdx) {
  const box = document.getElementById(`matrixBox-${optIdx}`);
  const textSpan = document.getElementById(`expandText-${optIdx}`);
  if (!box) return;

  const isHidden = box.style.display === "none";
  if (isHidden) {
    box.style.display = "block";
    if (textSpan) textSpan.textContent = "إخفاء مصفوفة الأبعاد ▲";
  } else {
    box.style.display = "none";
    if (textSpan) textSpan.textContent = "تعديل الأوزان التفصيلية (8D Matrix) ▾";
  }
}

// ------------------------------------------------------------------------------
// 5. المزامنة الفورية للمعاينة الحية لتجربة الطالب (Live Sync)
// ------------------------------------------------------------------------------
function setupLiveSyncListeners() {
  const stemInput = document.getElementById("questionStemInput");
  if (stemInput) {
    stemInput.addEventListener("input", (e) => {
      const text = e.target.value.trim();
      questionsDatabase[activeQuestionIndex].stem = text;
      updateStemCharCounter();
      updateStudentLivePreview();
    });
  }
}

function handleOptionTextInput(optIdx, newText) {
  const q = questionsDatabase[activeQuestionIndex];
  if (q && q.options[optIdx]) {
    q.options[optIdx].text = newText;
    updateStudentLivePreview();
  }
}

function updateStudentLivePreview() {
  const q = questionsDatabase[activeQuestionIndex];
  if (!q) return;

  const previewStem = document.getElementById("studentPreviewStem");
  if (previewStem) previewStem.textContent = q.stem;

  const choicesContainer = document.getElementById("studentPreviewChoices");
  if (!choicesContainer) return;

  choicesContainer.innerHTML = q.options.map(opt => `
    <div class="preview-choice-item ${studentSelectedChoice === opt.id ? 'selected' : ''}" 
         onclick="selectStudentPreviewChoice('${opt.id}')">
      <input type="radio" name="studentChoiceRadio" ${studentSelectedChoice === opt.id ? 'checked' : ''} style="margin-top:2px; accent-color:#2F68FF; cursor:pointer;">
      <span>${opt.text}</span>
    </div>
  `).join("");
}

function selectStudentPreviewChoice(choiceId) {
  studentSelectedChoice = choiceId;
  updateStudentLivePreview();
}

// ------------------------------------------------------------------------------
// 6. قائمة تصفح الأسئلة الجانبية (Questions Navigator)
// ------------------------------------------------------------------------------
function renderQuestionsNavigator() {
  const container = document.getElementById("questionsNavStack");
  if (!container) return;

  container.innerHTML = questionsDatabase.map((q, idx) => `
    <div class="q-nav-item ${activeQuestionIndex === idx ? 'active' : ''}" onclick="loadQuestionIntoEditor(${idx})">
      <div class="q-nav-num-pill font-poppins">${q.indexStr}</div>
      <div class="q-nav-meta">
        <span class="q-nav-desc" title="${q.stem}">${q.stem}</span>
        <span class="q-nav-subinfo">${q.options.length} خيارات • ${q.status}</span>
      </div>
    </div>
  `).join("");
}

// ------------------------------------------------------------------------------
// 7. تحسين الصياغة بالذكاء الاصطناعي (AI Rewrite Prompt)
// ------------------------------------------------------------------------------
function triggerAiRewrite() {
  const stemInput = document.getElementById("questionStemInput");
  if (!stemInput) return;

  showToast("محرك NextStep AI يقوم بتحليل ومعايرة صياغة السؤال...");
  
  setTimeout(() => {
    const original = stemInput.value;
    const improved = "عند مواجهة عقبة برمجية أو خلل تقني غير متوقع في مشروع تطبيقي، ما الاستراتيجية المنهجية الأولى التي تبادر لتطبيقها؟";
    
    document.getElementById("aiOriginalStem").textContent = original;
    document.getElementById("aiSuggestedStem").textContent = improved;
    openModal("modalAiRewrite");
  }, 400);
}

function applyAiRewrite() {
  const improved = document.getElementById("aiSuggestedStem")?.textContent;
  const stemInput = document.getElementById("questionStemInput");
  if (improved && stemInput) {
    stemInput.value = improved;
    questionsDatabase[activeQuestionIndex].stem = improved;
    updateStemCharCounter();
    updateStudentLivePreview();
    closeModal("modalAiRewrite");
    showToast("تم تطبيق الصياغة الأكاديمية المحسنة بنجاح عبر NextStep AI!");
  }
}

// ------------------------------------------------------------------------------
// 8. حفظ التعديلات وإضافة خيارات
// ------------------------------------------------------------------------------
function saveQuestionChanges() {
  const stemInput = document.getElementById("questionStemInput");
  const activeToggle = document.getElementById("questionActiveToggle");

  if (stemInput) {
    questionsDatabase[activeQuestionIndex].stem = stemInput.value.trim();
  }
  if (activeToggle) {
    questionsDatabase[activeQuestionIndex].isActive = activeToggle.checked;
    questionsDatabase[activeQuestionIndex].status = activeToggle.checked ? "نشط" : "معطل";
  }

  renderQuestionsNavigator();
  updateStudentLivePreview();
  showToast("تم حفظ السؤال ومصفوفة أوزان الأبعاد الثمانية (8D) بنجاح!");
}

function addNewOption() {
  const q = questionsDatabase[activeQuestionIndex];
  if (!q) return;

  if (q.options.length >= 5) {
    showToast("الحد الأقصى لخيارات السؤال الواحد هو 5 خيارات.");
    return;
  }

  const nextLetters = ["أ", "ب", "ج", "د", "هـ"];
  const nextIds = ["A", "B", "C", "D", "E"];
  const newIndex = q.options.length;

  q.options.push({
    id: nextIds[newIndex],
    letter: nextLetters[newIndex],
    text: "خيار إجابة إضافي جديد لتقييم ميول الطالب...",
    isAiBest: false,
    weights: { analytical: 1, technical: 1, creative: 1, practical: 1, communication: 1, leadership: 1, human: 1, precision: 1 }
  });

  renderEditorOptions(q);
  updateStudentLivePreview();
  showToast(`تمت إضافة الخيار (${nextLetters[newIndex]}) بنجاح`);
}

function duplicateOption(optIdx) {
  const q = questionsDatabase[activeQuestionIndex];
  if (!q || !q.options[optIdx]) return;
  
  if (q.options.length >= 5) {
    showToast("لا يمكن تجاوز 5 خيارات.");
    return;
  }

  const baseOpt = q.options[optIdx];
  const nextLetters = ["أ", "ب", "ج", "د", "هـ"];
  const nextIds = ["A", "B", "C", "D", "E"];
  const newIdx = q.options.length;

  q.options.push({
    id: nextIds[newIdx],
    letter: nextLetters[newIdx],
    text: baseOpt.text + " (نسخة)",
    isAiBest: false,
    weights: { ...baseOpt.weights }
  });

  renderEditorOptions(q);
  updateStudentLivePreview();
  showToast("تم نسخ الخيار وأوزانه بنجاح!");
}

function deleteOption(optIdx) {
  const q = questionsDatabase[activeQuestionIndex];
  if (!q || q.options.length <= 2) {
    showToast("يجب أن يحتوي السؤال على خياري إجابة على الأقل.");
    return;
  }

  q.options.splice(optIdx, 1);
  renderEditorOptions(q);
  updateStudentLivePreview();
  showToast("تم حذف خيار الإجابة.");
}

// ------------------------------------------------------------------------------
// 9. النوافذ المنبثقة التفاعلية (Modals Controller)
// ------------------------------------------------------------------------------
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add("active");
    document.body.style.overflow = "hidden";
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.remove("active");
    document.body.style.overflow = "";
  }
}

// إغلاق النوافذ عند النقر على الخلفية أو الضغط على Esc
document.addEventListener("click", (e) => {
  if (e.target.classList.contains("modal-layer-backdrop")) {
    closeModal(e.target.id);
  }
});

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    document.querySelectorAll(".modal-layer-backdrop.active").forEach(m => closeModal(m.id));
  }
});

// تفاعل راديو محاكاة اختبار الطالب
document.addEventListener("change", (e) => {
  if (e.target && e.target.name === "previewFullChoice") {
    document.querySelectorAll(".sim-option-label").forEach(l => l.classList.remove("selected"));
    const parentLabel = e.target.closest(".sim-option-label");
    if (parentLabel) parentLabel.classList.add("selected");
  }
});

// نافذة إضافة سؤال جديد
function openAddQuestionModal() {
  const stemInput = document.getElementById("modalNewQuestionStem");
  if (stemInput) stemInput.value = "";
  openModal("modalAddQuestion");
}

function handleAddQuestionSubmit(e) {
  if (e && e.preventDefault) e.preventDefault();
  const stem = (document.getElementById("modalNewQuestionStem")?.value || document.getElementById("newQuestionStem")?.value || "").trim();
  const family = document.getElementById("modalNewQuestionFamily")?.value || document.getElementById("newQuestionFamily")?.value || "الحوسبة والذكاء الاصطناعي";
  const diff = document.getElementById("modalNewQuestionDiff")?.value || "0.75";
  const customCode = document.getElementById("modalNewQuestionCode")?.value;
  
  if (!stem) {
    showToast("يرجى كتابة نص السؤال الأكاديمي أولاً!");
    const stemInput = document.getElementById("modalNewQuestionStem");
    if (stemInput) stemInput.focus();
    return;
  }

  const newIdx = questionsDatabase.length + 1;
  const newQ = {
    id: Date.now(),
    code: customCode || `Q-CS-002${newIdx}`,
    indexStr: String(newIdx).padStart(3, "0"),
    stem: stem,
    status: "نشط",
    isActive: true,
    family: family,
    difficulty: diff,
    method: "اختيار من متعدد أحادي — (Single Vector Score)",
    associatedFamilies: [family],
    options: [
      {
        id: "A",
        letter: "أ",
        text: "الخيار الأول الافتراضي...",
        isAiBest: true,
        weights: { analytical: 3, technical: 2, creative: 1, practical: 1, communication: 0, leadership: 0, human: 0, precision: 2 }
      },
      {
        id: "B",
        letter: "ب",
        text: "الخيار الثاني الافتراضي...",
        isAiBest: false,
        weights: { analytical: 1, technical: 1, creative: 2, practical: 2, communication: 2, leadership: 1, human: 1, precision: 1 }
      },
      {
        id: "C",
        letter: "ج",
        text: "الخيار الثالث الافتراضي...",
        isAiBest: false,
        weights: { analytical: 1, technical: 1, creative: 3, practical: 1, communication: 1, leadership: 2, human: 2, precision: 0 }
      }
    ]
  };

  questionsDatabase.push(newQ);
  closeModal("modalAddQuestion");
  loadQuestionIntoEditor(questionsDatabase.length - 1);
  showToast(`تمت إضافة السؤال رقم ${newQ.indexStr} بنجاح إلى مصفوفة الأوزان!`);
}

// تصدير مصفوفة الأوزان إلى CSV
function exportWeightsMatrixCsv() {
  let csv = "\uFEFFمعرف السؤال,رقم السؤال,العائلة الأكاديمية,نص السؤال,رمز الخيار,نص الخيار,تحليلي,تقني,إبداعي,عملي,تواصل,قيادة,إنساني,دقة,المجموع\r\n";
  
  questionsDatabase.forEach(q => {
    q.options.forEach(opt => {
      const w = opt.weights;
      const total = Object.values(w).reduce((a, b) => a + b, 0);
      csv += `"${q.code}","${q.indexStr}","${q.family}","${q.stem.replace(/"/g, '""')}","Option ${opt.id}","${opt.text.replace(/"/g, '""')}",${w.analytical},${w.technical},${w.creative},${w.practical},${w.communication},${w.leadership},${w.human},${w.precision},${total}\r\n`;
    });
  });

  const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = `nextstep_8d_weights_matrix_${new Date().toISOString().slice(0, 10)}.csv`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);

  showToast("تم تصدير مصفوفة الأوزان 8D بنجاح بصيغة CSV / Excel");
}

// ------------------------------------------------------------------------------
// 10. إشعارات التوست العائمة الموحدة
// ------------------------------------------------------------------------------
function showToast(message) {
  let container = document.getElementById("toastContainer");
  if (!container) {
    container = document.createElement("div");
    container.id = "toastContainer";
    container.className = "toast-floating-container";
    document.body.appendChild(container);
  }

  const toast = document.createElement("div");
  toast.className = "toast-pill-message";
  toast.innerHTML = `
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" style="color:#10B981;">
      <polyline points="20 6 9 17 4 12"></polyline>
    </svg>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = "0";
    toast.style.transform = "translateY(10px)";
    toast.style.transition = "all 0.25s ease";
    setTimeout(() => toast.remove(), 250);
  }, 3200);
}

// ------------------------------------------------------------------------------
// 11. إعداد هيدر الحساب وقائمة المشرف
// ------------------------------------------------------------------------------
function setupHeaderAccount() {
  const accountTrigger = document.getElementById("accountTrigger") || document.getElementById("accountTriggerBtn");
  const accountDropdown = document.getElementById("accountDropdown") || document.getElementById("accountDropdownMenu");

  if (accountTrigger && accountDropdown) {
    accountTrigger.addEventListener("click", (e) => {
      e.stopPropagation();
      const isOpen = accountDropdown.classList.toggle("open");
      accountTrigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    document.addEventListener("click", (e) => {
      if (!accountDropdown.contains(e.target) && !accountTrigger.contains(e.target)) {
        accountDropdown.classList.remove("open");
        accountTrigger.setAttribute("aria-expanded", "false");
      }
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        accountDropdown.classList.remove("open");
        accountTrigger.setAttribute("aria-expanded", "false");
      }
    });
  }
}

// دوال التصفية والبحث في بنك الأسئلة
function filterByTrack(trackVal) {
  const trackNames = {
    computing: "الحوسبة والذكاء الاصطناعي",
    engineering: "الهندسة والتقنيات المتقدمة",
    business: "إدارة الأعمال والتقنية المالية",
    health: "العلوم الصحية والطبية",
    arts: "الفنون والتصميم الرقمي"
  };
  const name = trackNames[trackVal] || trackVal;
  showToast(`تم تبديل العائلة التخصصية إلى: ${name}`);
}

function handleSearchQuestion(query) {
  query = (query || "").trim().toLowerCase();
  const navItems = document.querySelectorAll(".q-nav-item");
  let matchCount = 0;
  navItems.forEach(item => {
    const text = item.textContent.toLowerCase();
    if (!query || text.includes(query)) {
      item.style.display = "";
      matchCount++;
    } else {
      item.style.display = "none";
    }
  });
  const countBadge = document.getElementById("trackQuestionCountBadge");
  if (countBadge) {
    countBadge.textContent = query ? `${matchCount} أسئلة مطابقة للبحث` : "8 أسئلة في هذا المسار";
  }
}

// إتاحة الدوال على المستوى العام
window.filterByTrack = filterByTrack;
window.handleSearchQuestion = handleSearchQuestion;
window.loadQuestionIntoEditor = loadQuestionIntoEditor;
window.changeOptionWeight = changeOptionWeight;
window.toggleOptionMatrixExpand = toggleOptionMatrixExpand;
window.selectStudentPreviewChoice = selectStudentPreviewChoice;
window.triggerAiRewrite = triggerAiRewrite;
window.applyAiRewrite = applyAiRewrite;
window.saveQuestionChanges = saveQuestionChanges;
window.addNewOption = addNewOption;
window.duplicateOption = duplicateOption;
window.deleteOption = deleteOption;
window.openModal = openModal;
window.closeModal = closeModal;
window.openAddQuestionModal = openAddQuestionModal;
window.handleAddQuestionSubmit = handleAddQuestionSubmit;
window.exportWeightsMatrixCsv = exportWeightsMatrixCsv;
window.showToast = showToast;

