import asyncio

from src.db import get_pool
from src.embeddings import embed_batch


async def backfill() -> None:
    pool = await get_pool()

    rows = await pool.fetch(
        """
        SELECT
            m.id,
            m.title,
            m.description,
            m.career_opportunities
        FROM majors m
        WHERE m.description IS NOT NULL
           OR m.career_opportunities IS NOT NULL
           OR m.title IS NOT NULL
        ORDER BY m.id
        """
    )

    if not rows:
        print("ما في تخصصات لمعالجة embeddings.")
        return

    # نضمّن اسم التخصص + الوصف + الفرص الوظيفية
    texts = [
        "\n".join(
            p
            for p in (
                r["title"],
                r["description"],
                r["career_opportunities"],
            )
            if p
        )
        for r in rows
    ]

    print(f"جاري حساب embeddings لـ {len(rows)} تخصص...")

    vectors = embed_batch(texts)

    async with pool.acquire() as conn:
        async with conn.transaction():
            for row, vec in zip(rows, vectors):
                await conn.execute(
                    """
                    INSERT INTO major_embeddings (
                        major_id,
                        embedding,
                        updated_at
                    )
                    VALUES ($1, $2, now())
                    ON CONFLICT (major_id)
                    DO UPDATE SET
                        embedding = EXCLUDED.embedding,
                        updated_at = now()
                    """,
                    row["id"],
                    vec,
                )

    print(f"تم إعادة حساب وتحديث embedding لـ {len(rows)} تخصص.")


if __name__ == "__main__":
    asyncio.run(backfill())