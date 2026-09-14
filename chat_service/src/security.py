from fastapi import Header, HTTPException
from pydantic import BaseModel

from src.config import settings


async def verify_internal_request(x_internal_key: str = Header(...)) -> None:
    """يتأكد إن الطلب جاي فعلاً من Laravel، مش من أي مصدر تاني."""
    if x_internal_key != settings.internal_service_key:
        raise HTTPException(status_code=403, detail="Unauthorized")


class ChatOutput(BaseModel):
    """
    شكل رد النموذج الإجباري — مش نص حر.
    in_scope=False يعني الرد خرج عن نطاق الخدمة (محاولة تجاوز تعليمات
    أو سؤال خارج الـ Pilot) ويُرفض قبل ما يوصل للطالب.
    """
    answer: str
    in_scope: bool