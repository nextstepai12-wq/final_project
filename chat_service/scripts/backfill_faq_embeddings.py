import asyncio

from src.db import get_pool
from src.embeddings import embed_batch


async def backfill() -> None:
    pool = await get_pool()
    rows = await pool.fetch(
        """
        SELECT m.id, m.description, m.career_opportunities
        FROM majors m
        LEFT JOIN major_embeddings me ON me.major_id = m.id
        WHERE me.major_id IS NULL
          AND (m.description IS NOT NULL OR m.career_opportunities IS NOT NULL)
        """
    )

    if not rows:
        print("كل التخصصات عندها embedding أصلًا، ما في شي نعمله.")
        return

    texts = ["\n".join(p for p in (r["description"], r["career_opportunities"]) if p) for r in rows]
    vectors = embed_batch(texts)

    async with pool.acquire() as conn:
        async with conn.transaction():
            for row, vec in zip(rows, vectors):
                await conn.execute(
                    """
                    INSERT INTO major_embeddings (major_id, embedding, updated_at)
                    VALUES ($1, $2, now())
                    ON CONFLICT (major_id) DO UPDATE SET embedding = $2, updated_at = now()
                    """,
                    row["id"],
                    vec,
                )

    print(f"تم حساب وتخزين embedding لـ {len(rows)} تخصص.")


if __name__ == "__main__":
    asyncio.run(backfill())