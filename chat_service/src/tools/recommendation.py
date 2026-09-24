from dataclasses import dataclass

from src.db import get_pool


@dataclass
class RecommendationExplanation:
    major: str
    match_percentage: float
    ai_feedback: str | None
    description: str | None
    career_opportunities: str | None


async def explain_recommendation(user_id: int, major_id: int) -> RecommendationExplanation | None:
    pool = await get_pool()
    row = await pool.fetchrow(
        """
        SELECT r.match_percentage, r.ai_feedback,
               m.title, m.description, m.career_opportunities
        FROM recommendation_results r
        JOIN majors m ON r.major_id = m.id
        WHERE r.user_id = $1 AND r.major_id = $2
        ORDER BY r.created_at DESC
        LIMIT 1
        """,
        user_id,
        major_id,
    )
    if row is None:
        return None

    return RecommendationExplanation(
        major=row["title"],
        match_percentage=float(row["match_percentage"]),
        ai_feedback=row["ai_feedback"],
        description=row["description"],
        career_opportunities=row["career_opportunities"],
    )