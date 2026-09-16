import asyncio

from src.faq_matcher import match


async def main():
    questions = [
        "أنا محتار شو التخصص اللي بناسب قدراتي، كيف ممكن تساعدني NextStep؟",
        "كيف ممكن أعرف المجال الجامعي الأقرب لشخصيتي؟",
        "شو أفضل نوع بيتزا بالعالم؟",
    ]

    for q in questions:
        result = await match(q)

        print("\nالسؤال:", q)
        print("النتيجة:", result)


asyncio.run(main())