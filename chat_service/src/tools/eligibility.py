from dataclasses import dataclass

from src.db import get_pool

BORDERLINE_MARGIN = 3.0


@dataclass
class EligibilityResult:
    status: str  # "eligible" | "borderline" | "not_eligible" | "not_found"
    major: str | None = None
    university: str | None = None
    min_required: float | None = None
    student_score: float | None = None
    difference: float | None = None


async def check_eligibility(
    specialization: str,
    university: str,
    student_score: float,
) -> EligibilityResult:
    pool = await get_pool()

    row = await pool.fetchrow(
        """
        SELECT
            m.title,
            m.min_high_school_score,
            u.name AS university_name
        FROM majors m
        JOIN deanships d
            ON m.deanship_id = d.id
        JOIN universities u
            ON d.university_id = u.id
        WHERE m.title ILIKE $1
          AND u.name ILIKE $2
        LIMIT 1
        """,
        f"%{specialization}%",
        f"%{university}%",
    )

    if row is None:
        return EligibilityResult(status="not_found")

    min_required = float(row["min_high_school_score"])
    diff = round(student_score - min_required, 2)

    if diff >= 0:
        status = "eligible"
    elif diff >= -BORDERLINE_MARGIN:
        status = "borderline"
    else:
        status = "not_eligible"

    return EligibilityResult(
        status=status,
        major=row["title"],
        university=row["university_name"],
        min_required=min_required,
        student_score=student_score,
        difference=diff,
    )