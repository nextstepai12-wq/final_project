from dataclasses import dataclass

from src.db import get_pool


@dataclass
class UsageResult:
    granted: bool  # True = الطالب أخذ فرصته الآن، False = مستهلكة سابقًا


async def consume_free_question(user_id: int, question: str) -> UsageResult:
    """
    عملية ذرّية: تفحص وتسجّل استهلاك الفرصة المجانية بنفس الاستعلام.
    لا يوجد احتمال لاستهلاك فرصتين حتى مع طلبين متزامنين لنفس الطالب.
    """
    pool = await get_pool()
    row = await pool.fetchrow(
        """
        INSERT INTO ai_usage_tracking (user_id, used_free_llm_question, last_unmatched_question, used_at)
        VALUES ($1, TRUE, $2, now())
        ON CONFLICT (user_id) DO UPDATE
        SET used_free_llm_question = TRUE, last_unmatched_question = $2, used_at = now()
        WHERE ai_usage_tracking.used_free_llm_question = FALSE
        RETURNING id
        """,
        user_id,
        question,
    )
    return UsageResult(granted=row is not None)


async def log_event(
    user_id: int | None,
    source: str,  # "fuzzy" | "semantic" | "tool" | "rag_free" | "rag_blocked"
    provider: str | None = None,
    latency_ms: int | None = None,
    fallback_triggered: bool = False,
) -> None:
    pool = await get_pool()
    await pool.execute(
        """
        INSERT INTO ai_events (user_id, source, provider, latency_ms, fallback_triggered)
        VALUES ($1, $2, $3, $4, $5)
        """,
        user_id,
        source,
        provider,
        latency_ms,
        fallback_triggered,
    )


async def refund_free_question(user_id: int) -> None:
    """يُستدعى فقط لو فشل استدعاء الذكاء الاصطناعي فعليًا بعد ما استهلكنا الفرصة."""
    pool = await get_pool()
    await pool.execute(
        "UPDATE ai_usage_tracking SET used_free_llm_question = FALSE WHERE user_id = $1",
        user_id,
    )