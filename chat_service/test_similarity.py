import asyncio

from src.db import get_pool
from src.embeddings import embed_text


async def main():
    questions = [
        "أنا محتار شو التخصص اللي بناسب قدراتي، كيف ممكن تساعدني NextStep؟",
        "كيف ممكن أعرف المجال الجامعي الأقرب لشخصيتي؟",
        "شو أفضل نوع بيتزا بالعالم؟",
    ]

    pool = await get_pool()

    for question in questions:
        embedding = embed_text(question)

        row = await pool.fetchrow(
            """
            SELECT
                question,
                1 - (embedding <=> $1) AS similarity
            FROM faq_bank
            WHERE embedding IS NOT NULL
            ORDER BY embedding <=> $1
            LIMIT 1
            """,
            embedding,
        )

        print("\nالسؤال:", question)
        print("أقرب FAQ:", row["question"] if row else None)
        print(
            "Similarity:",
            round(float(row["similarity"]), 4) if row else None
        )


asyncio.run(main())