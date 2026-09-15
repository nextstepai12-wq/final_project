import asyncio

from src.db import get_pool


async def main():
    pool = await get_pool()

    row = await pool.fetchrow(
        """
        SELECT title, description, career_opportunities
        FROM majors
        WHERE title ILIKE $1
        LIMIT 1
        """,
        "%علم البيانات والذكاء الاصطناعي%",
    )

    print("TITLE:")
    print(row["title"])

    print("\nDESCRIPTION:")
    print(row["description"])

    print("\nCAREER OPPORTUNITIES:")
    print(row["career_opportunities"])


asyncio.run(main())