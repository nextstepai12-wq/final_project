from dataclasses import dataclass

from rapidfuzz import fuzz, process

from src.config import settings
from src.db import get_pool
from src.embeddings import embed_text
from src.normalize import normalize_arabic


@dataclass
class FaqMatch:
    id: int
    question: str
    answer: str
    score: float
    source: str  # "fuzzy" أو "semantic"


async def _load_faq_bank() -> list[dict]:
    pool = await get_pool()
    rows = await pool.fetch(
        "SELECT id, question, question_normalized, answer FROM faq_bank"
    )
    return [dict(r) for r in rows]


async def fuzzy_match(user_question: str) -> FaqMatch | None:
    bank = await _load_faq_bank()
    if not bank:
        return None

    normalized_q = normalize_arabic(user_question)
    choices = {row["id"]: row["question_normalized"] for row in bank}

    result = process.extractOne(normalized_q, choices, scorer=fuzz.token_sort_ratio)
    if result is None:
        return None

    _matched_text, score, matched_id = result
    if score < settings.fuzzy_match_threshold:
        return None

    row = next(r for r in bank if r["id"] == matched_id)
    return FaqMatch(id=row["id"], question=row["question"], answer=row["answer"], score=score, source="fuzzy")


async def semantic_match(user_question: str) -> FaqMatch | None:
    pool = await get_pool()
    query_embedding = embed_text(user_question)

    row = await pool.fetchrow(
        """
        SELECT id, question, answer, 1 - (embedding <=> $1) AS similarity
        FROM faq_bank
        WHERE embedding IS NOT NULL
        ORDER BY embedding <=> $1
        LIMIT 1
        """,
        query_embedding,
    )

    if row is None or row["similarity"] < settings.semantic_match_threshold:
        return None

    return FaqMatch(
        id=row["id"],
        question=row["question"],
        answer=row["answer"],
        score=round(row["similarity"] * 100, 1),
        source="semantic",
    )


async def match(user_question: str) -> FaqMatch | None:
    """نقطة الدخول الوحيدة: نجرب المطابقة النصية أول، وإذا فشلت ندوّر بالمعنى."""
    result = await fuzzy_match(user_question)
    if result:
        return result
    return await semantic_match(user_question)