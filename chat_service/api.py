import time
from contextlib import asynccontextmanager

from fastapi import Depends, FastAPI
from pydantic import BaseModel
from src.tools.majors_by_university import list_majors_by_university
from src.db import close_pool, get_pool
from src.faq_matcher import match as faq_match
from src.intent import detect_intent
from src.rag import answer_open_question
from src.security import verify_internal_request
from src.tools.eligibility import check_eligibility
from src.tools.grants import get_grants
from src.tools.recommendation import explain_recommendation
from src.tools.study_plan import get_study_plan
from src.usage import consume_free_question, log_event, refund_free_question


@asynccontextmanager
async def lifespan(app: FastAPI):
    await get_pool()
    yield
    await close_pool()


app = FastAPI(
    title="NextStep AI - Chat Service",
    lifespan=lifespan,
)


class ChatRequest(BaseModel):
    user_id: int
    message: str


class ChatResponse(BaseModel):
    answer: str
    source: str
    upgrade_required: bool = False


@app.get("/healthz")
def healthz():
    return {"status": "ok"}


@app.post(
    "/chat",
    response_model=ChatResponse,
    dependencies=[Depends(verify_internal_request)],
)
async def chat(payload: ChatRequest) -> ChatResponse:
    t0 = time.monotonic()
    question = payload.message.strip()

    # ============================================================
    # المرحلة ١: FAQ
    # مجاني، بدون حدود، بدون ذكاء اصطناعي
    # ============================================================
    faq_result = await faq_match(question)

    if faq_result is not None:
        await log_event(
            payload.user_id,
            source=faq_result.source,
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=faq_result.answer,
            source=faq_result.source,
        )

    # ============================================================
    # المرحلة ٢: الأدوات المباشرة
    # مجانية، بدون حدود، بدون ذكاء اصطناعي
    # ============================================================
    intent = await detect_intent(question)

    if intent.kind == "eligibility":
        if not intent.major_title:
            return ChatResponse(
                answer="ما قدرت أتعرف على اسم التخصص، ممكن تكتبه بصيغة تانية؟",
                source="tool_eligibility",
            )

        result = await check_eligibility(
            intent.major_title,
            intent.university_title or "",
            intent.score,
        )

        await log_event(
            payload.user_id,
            source="tool_eligibility",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=_format_eligibility(result),
            source="tool_eligibility",
        )

    if intent.kind == "grants":
        grants = await get_grants(
            major_id=intent.major_id,
            university_id=intent.university_id,
            student_score=intent.score,
        )

        await log_event(
            payload.user_id,
            source="tool_grants",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=_format_grants(grants),
            source="tool_grants",
        )

    if intent.kind == "recommendation":
        if not intent.major_id:
            return ChatResponse(
                answer="عن أي تخصص بالضبط بدك تعرف ليش انترشحت له؟",
                source="tool_recommendation",
            )

        rec = await explain_recommendation(
            payload.user_id,
            intent.major_id,
        )

        await log_event(
            payload.user_id,
            source="tool_recommendation",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=_format_recommendation(rec),
            source="tool_recommendation",
        )

    if intent.kind == "study_plan":
        if not (intent.major_title and intent.university_title):
            return ChatResponse(
                answer="عن أي تخصص وجامعة بالضبط بدك الخطة الدراسية؟",
                source="tool_study_plan",
            )

        courses = await get_study_plan(
            intent.major_title,
            intent.university_title,
        )

        await log_event(
            payload.user_id,
            source="tool_study_plan",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=_format_study_plan(courses),
            source="tool_study_plan",
        )

    if intent.kind == "majors_by_university":
        if not intent.university_title:
            return ChatResponse(
                answer="عن أي جامعة بالضبط بدك قائمة التخصصات؟",
                source="tool_majors_list",
            )

        result = await list_majors_by_university(
            intent.university_title,
        )

        await log_event(
            payload.user_id,
            source="tool_majors_list",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=_format_majors_list(result),
            source="tool_majors_list",
        )

    # ============================================================
    # المرحلة ٣: سؤال وصفي مفتوح
    # ============================================================
    #
    # لا نستهلك الفرصة المجانية قبل التأكد من وجود Context مناسب.
    #
    # check_only=True:
    #   - يبحث عن Context
    #   - لا يستدعي LLM
    #   - لا يستهلك الفرصة
    #
    # إذا وجد Context مناسب:
    #   → نستهلك الفرصة
    #   → نستدعي LLM
    # ============================================================

    try:
        rag_result = await answer_open_question(
            question,
            check_only=True,
        )

    except Exception:
        await log_event(
            payload.user_id,
            source="rag_error",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer="واجهنا مشكلة تقنية مؤقتة، جرب مرة ثانية بعد شوي.",
            source="rag_error",
        )

    # لا يوجد Context مناسب
    if not rag_result.grounded:
        await log_event(
            payload.user_id,
            source="rag_no_context",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=rag_result.answer,
            source="rag_no_context",
        )

    # ============================================================
    # يوجد Context مناسب
    # الآن فقط نستهلك الفرصة المجانية
    # ============================================================

    usage = await consume_free_question(
        payload.user_id,
        question,
    )

    if not usage.granted:
        await log_event(
            payload.user_id,
            source="rag_blocked",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=(
                "استخدمت فرصتك المجانية مع المساعد الذكي. "
                "اشترك بـ Premium لتكمل المحادثة الذكية بدون حدود."
            ),
            source="rag_blocked",
            upgrade_required=True,
        )

    # ============================================================
    # بعد قبول الفرصة → استدعاء LLM
    # ============================================================

    try:
        rag_result = await answer_open_question(
            question,
            check_only=False,
        )

    except Exception:
        # حصل خطأ بعد استهلاك الفرصة
        # نرجع الفرصة للمستخدم
        await refund_free_question(payload.user_id)

        await log_event(
            payload.user_id,
            source="rag_error",
            latency_ms=_elapsed(t0),
        )

        return ChatResponse(
            answer=(
                "واجهنا مشكلة تقنية مؤقتة، "
                "فرصتك المجانية ما زالت متاحة — "
                "جرب مرة ثانية بعد شوي."
            ),
            source="rag_error",
        )

    await log_event(
        payload.user_id,
        source="rag_free",
        provider=rag_result.provider,
        latency_ms=_elapsed(t0),
        fallback_triggered=rag_result.fallback_triggered,
    )

    return ChatResponse(
        answer=rag_result.answer,
        source="rag_free",
    )


def _elapsed(t0: float) -> int:
    return int((time.monotonic() - t0) * 1000)


def _format_eligibility(r) -> str:
    if r.status == "not_found":
        return (
            "ما لقيت هذا التخصص أو الجامعة بقاعدة البيانات، "
            "تأكد من الاسم وجرب مرة ثانية."
        )

    messages = {
        "eligible": (
            f"مبروك! معدلك ({r.student_score}) يؤهلك لـ"
            f"{r.major} بـ{r.university} "
            f"(الحد الأدنى {r.min_required})."
        ),
        "borderline": (
            f"معدلك ({r.student_score}) قريب من حد القبول لـ"
            f"{r.major} بـ{r.university} "
            f"(الحد الأدنى {r.min_required})، "
            "ينصح تتواصل مع الجامعة للتأكد."
        ),
        "not_eligible": (
            f"للأسف معدلك ({r.student_score}) أقل من الحد الأدنى "
            f"المطلوب لـ{r.major} بـ{r.university} "
            f"({r.min_required})."
        ),
    }

    return messages[r.status]


def _format_grants(grants) -> str:
    if not grants:
        return "ما لقيت منح متاحة مطابقة حاليًا."

    lines = [
        f"- {g.title}: خصم {g.discount_percentage}%"
        for g in grants[:5]
    ]

    return "المنح المتاحة:\n" + "\n".join(lines)


def _format_recommendation(rec) -> str:
    if rec is None:
        return (
            "ما لقيت نتيجة توصية مسجلة لهذا التخصص، "
            "جرب تاخذ استبيان التوصية أول."
        )

    return (
        f"نسبة توافقك مع {rec.major} هي "
        f"{rec.match_percentage}%. "
        f"{rec.ai_feedback or ''}"
    )


def _format_study_plan(courses) -> str:
    if not courses:
        return "ما لقيت خطة دراسية محفوظة لهذا التخصص حاليًا."

    lines = [
        (
            f"سنة {c.year_number} فصل {c.semester_number}: "
            f"{c.course_name_ar} ({c.credit_total} ساعة)"
        )
        for c in courses[:15]
    ]

    return "\n".join(lines)


def _format_majors_list(result) -> str:
    if result.university_title is None:
        return (
            "ما لقيت هذه الجامعة بقاعدة البيانات، "
            "تأكد من الاسم وجرب مرة ثانية."
        )

    if not result.majors:
        return f"ما لقيت تخصصات مسجلة لـ{result.university_title} حاليًا."

    lines = "\n".join(f"- {m}" for m in result.majors)

    return f"تخصصات {result.university_title}:\n{lines}"