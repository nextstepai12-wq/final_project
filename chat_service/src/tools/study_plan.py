from dataclasses import dataclass

from src.db import get_pool


@dataclass
class CourseEntry:
    course_code: str
    course_name_ar: str
    year_number: int
    semester_number: int
    credit_total: int | None
    course_type: str | None


async def get_study_plan(
    specialization: str,
    university: str,
    year_number: int | None = None,
) -> list[CourseEntry]:
    pool = await get_pool()
    query = """
        SELECT spc.course_code, spc.course_name_ar, spc.year_number,
               spc.semester_number, spc.credit_total, spc.course_type
        FROM study_plan_courses spc
        JOIN majors m ON spc.major_id = m.id
        JOIN deanships_faculties df ON m.deanship_faculty_id = df.id
        JOIN universities u ON df.university_id = u.id
        WHERE m.title ILIKE $1 AND u.name ILIKE $2
    """
    params: list = [f"%{specialization}%", f"%{university}%"]
    if year_number is not None:
        params.append(year_number)
        query += f" AND spc.year_number = ${len(params)}"
    query += " ORDER BY spc.year_number, spc.semester_number"

    rows = await pool.fetch(query, *params)
    return [
        CourseEntry(
            course_code=r["course_code"], course_name_ar=r["course_name_ar"],
            year_number=r["year_number"], semester_number=r["semester_number"],
            credit_total=r["credit_total"], course_type=r["course_type"],
        )
        for r in rows
    ]