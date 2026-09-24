import re
from dataclasses import dataclass

from rapidfuzz import fuzz, process

from src.db import get_pool


# =========================
# Intent keywords
# =========================

_ELIGIBILITY_KEYWORDS = [
    "اهلية",
    "أهلية",
    "مؤهل",
    "مؤهلة",
    "التحق",
    "ألتحق",
    "اقدر ادخل",
    "أقدر أدخل",
    "بقدر ادخل",
    "بقدر أدخل",
    "أستطيع دراسة",
    "استطيع دراسة",
    "أقدر أدرس",
    "اقدر ادرس",
    "بقدر ادرس",
    "بقدر أدرس",
    "ينفع ادرس",
    "ينفع أدرس",
    "هل يسمح",
    "يسمح لي",
    "شروط القبول",
    "شروط الدخول",
    "القبول في",
    "معدلي",
    "معدل  ",
]

_GRANTS_KEYWORDS = [
    "منحة",
    "منح",
    "خصم",
    "تخفيض",
    "منح دراسية",
    "مساعدات مالية",
]

_RECOMMENDATION_KEYWORDS = [
    "ليش انترشحت",
    "ليش رشحتوني",
    "لماذا رشحتني",
    "ليش ترشحت",
    "توصية",
    "ترشيح",
]

_STUDY_PLAN_KEYWORDS = [
    "خطة دراسية",
    "الخطة الدراسية",
    "مساقات",
    "المساقات",
    "الساعات المعتمدة",
    "مواد التخصص",
    "مواد الدراسة",
]

_MAJORS_LIST_KEYWORDS = ["تخصصات جامعة", "تخصصات", "شو التخصصات", "أي تخصصات"]
# =========================
# Score pattern
# =========================

_SCORE_PATTERN = re.compile(
    r"(?<!\d)(\d{2,3}(?:\.\d+)?)(?!\d)"
)


# =========================
# Intent model
# =========================

@dataclass
class Intent:
    kind: str
    # "eligibility" | "grants" | "recommendation"
    # | "study_plan" | "majors_by_university" | "open"

    major_id: int | None = None
    major_title: str | None = None

    university_id: int | None = None
    university_title: str | None = None

    score: float | None = None


# =========================
# Helpers
# =========================

def _has_any(text: str, keywords: list[str]) -> bool:
    return any(keyword in text for keyword in keywords)


async def _fuzzy_lookup(
    text: str,
    table: str,
    id_col: str,
    name_col: str,
) -> tuple[int, str] | None:

    pool = await get_pool()

    rows = await pool.fetch(
        f"""
        SELECT {id_col} AS id, {name_col} AS name
        FROM {table}
        """
    )

    choices = {
        row["id"]: row["name"]
        for row in rows
    }

    if not choices:
        return None

    # Try to find the best matching database value
    result = process.extractOne(
        text,
        choices,
        scorer=fuzz.partial_ratio,
    )

    if result is None:
        return None

    _matched_text, score, matched_id = result

    if score < 70:
        return None

    return matched_id, choices[matched_id]


# =========================
# Intent detection
# =========================

async def detect_intent(user_question: str) -> Intent:

    question = user_question.strip()

    # ---------------------------------
    # Extract score
    # ---------------------------------

    score_match = _SCORE_PATTERN.search(question)

    score = (
        float(score_match.group(1))
        if score_match
        else None
    )

    # ---------------------------------
    # Eligibility
    # ---------------------------------

    if _has_any(question, _ELIGIBILITY_KEYWORDS):

        major = await _fuzzy_lookup(
            question,
            "majors",
            "id",
            "title",
        )

        university = await _fuzzy_lookup(
            question,
            "universities",
            "id",
            "name",
        )

        if major:
            return Intent(
                kind="eligibility",
                major_id=major[0],
                major_title=major[1],
                university_id=(
                    university[0]
                    if university
                    else None
                ),
                university_title=(
                    university[1]
                    if university
                    else None
                ),
                score=score,
            )

    # ---------------------------------
    # Grants
    # ---------------------------------

    if _has_any(question, _GRANTS_KEYWORDS):

        major = await _fuzzy_lookup(
            question,
            "majors",
            "id",
            "title",
        )

        university = await _fuzzy_lookup(
            question,
            "universities",
            "id",
            "name",
        )

        return Intent(
            kind="grants",
            major_id=(
                major[0]
                if major
                else None
            ),
            major_title=(
                major[1]
                if major
                else None
            ),
            university_id=(
                university[0]
                if university
                else None
            ),
            university_title=(
                university[1]
                if university
                else None
            ),
            score=score,
        )

    # ---------------------------------
    # Study plan
    # ---------------------------------

    if _has_any(question, _STUDY_PLAN_KEYWORDS):

        major = await _fuzzy_lookup(
            question,
            "majors",
            "id",
            "title",
        )

        university = await _fuzzy_lookup(
            question,
            "universities",
            "id",
            "name",
        )

        return Intent(
            kind="study_plan",
            major_id=(
                major[0]
                if major
                else None
            ),
            major_title=(
                major[1]
                if major
                else None
            ),
            university_id=(
                university[0]
                if university
                else None
            ),
            university_title=(
                university[1]
                if university
                else None
            ),
        )

    # ---------------------------------
    # Majors by university
    # ---------------------------------

    if _has_any(question, _MAJORS_LIST_KEYWORDS):

        university = await _fuzzy_lookup(
            question,
            "universities",
            "id",
            "name",
        )

        return Intent(
            kind="majors_by_university",
            university_id=(
                university[0]
                if university
                else None
            ),
            university_title=(
                university[1]
                if university
                else None
            ),
        )

    # ---------------------------------
    # Recommendation
    # ---------------------------------

    if _has_any(
        question,
        _RECOMMENDATION_KEYWORDS,
    ):

        major = await _fuzzy_lookup(
            question,
            "majors",
            "id",
            "title",
        )

        return Intent(
            kind="recommendation",
            major_id=(
                major[0]
                if major
                else None
            ),
            major_title=(
                major[1]
                if major
                else None
            ),
        )

    # ---------------------------------
    # Default
    # ---------------------------------

    return Intent(kind="open")