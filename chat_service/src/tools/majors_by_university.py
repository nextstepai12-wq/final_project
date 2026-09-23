from dataclasses import dataclass

from src.db import get_pool


@dataclass
class MajorsByUniversityResult:
    university_title: str | None   # None = الجامعة نفسها ما انلقت
    majors: list[str]


async def list_majors_by_university(university: str) -> MajorsByUniversityResult:
    pool = await get_pool()

    uni_row = await pool.fetchrow(
        "SELECT id, name FROM universities WHERE name ILIKE $1 LIMIT 1",
        f"%{university}%",
    )
    if uni_row is None:
        return MajorsByUniversityResult(university_title=None, majors=[])

    rows = await pool.fetch(
        """
        SELECT m.title
        FROM majors m
        JOIN deanships d ON m.deanship_id = d.id
        WHERE d.university_id = $1
        ORDER BY m.title
        """,
        uni_row["id"],
    )
    return MajorsByUniversityResult(
        university_title=uni_row["name"],
        majors=[r["title"] for r in rows],
    )