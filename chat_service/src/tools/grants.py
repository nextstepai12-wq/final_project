from dataclasses import dataclass

from src.db import get_pool


@dataclass
class Grant:
    title: str
    description: str | None
    discount_percentage: float
    min_score: float
    max_score: float


async def get_grants(
    major_id: int | None = None,
    university_id: int | None = None,
    student_score: float | None = None,
) -> list[Grant]:
    pool = await get_pool()
    conditions = ["is_active = true"]
    params: list = []

    if major_id is not None:
        params.append(major_id)
        conditions.append(f"major_id = ${len(params)}")
    if university_id is not None:
        params.append(university_id)
        conditions.append(f"university_id = ${len(params)}")
    if student_score is not None:
        params.append(student_score)
        conditions.append(f"min_score <= ${len(params)}")
        params.append(student_score)
        conditions.append(f"max_score >= ${len(params)}")

    query = (
        "SELECT title, description, discount_percentage, min_score, max_score "
        f"FROM scholarships WHERE {' AND '.join(conditions)}"
    )
    rows = await pool.fetch(query, *params)
    return [
        Grant(
            title=r["title"],
            description=r["description"],
            discount_percentage=float(r["discount_percentage"]),
            min_score=float(r["min_score"]),
            max_score=float(r["max_score"]),
        )
        for r in rows
    ]