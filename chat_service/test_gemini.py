import asyncio
from src.providers.router import router

TEST_PROMPT = """أنت مساعد اختبار. رد فقط بصيغة JSON بدون أي نص إضافي، بالشكل التالي:
{"answer": "...", "in_scope": true}
"""

async def test():
    result = await router.generate(
        system_prompt=TEST_PROMPT,
        user_message="قول مرحبا بجملة قصيرة",
        context=None,
    )

    print("المزوّد المستخدم:", result.provider)
    print("تحويل احتياطي؟", result.fallback_triggered)
    print("الجواب:", result.output.answer)
    print("داخل النطاق؟", result.output.in_scope)


asyncio.run(test())
