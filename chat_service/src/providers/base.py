import json
import re
from abc import ABC, abstractmethod

from src.security import ChatOutput


class ProviderError(Exception):
    """ترفع لما مزوّد معيّن يفشل — خطأ شبكة، حد استخدام، أو رد غير صالح."""


class LLMProvider(ABC):
    name: str

    @abstractmethod
    async def generate(self, system_prompt: str, user_message: str, context: str | None) -> ChatOutput:
        ...


def parse_structured_output(raw_text: str) -> ChatOutput:
    """
    يحاول يفهم رد النموذج كـ JSON مطابق لـ ChatOutput (answer + in_scope).
    لو النموذج غلّف الرد بـ ```json ... ```، بننضفها أول.
    """
    cleaned = re.sub(r"^```(?:json)?|```$", "", raw_text.strip(), flags=re.MULTILINE).strip()
    try:
        data = json.loads(cleaned)
        return ChatOutput(**data)
    except (json.JSONDecodeError, TypeError, ValueError) as exc:
        raise ProviderError(f"رد النموذج مش JSON صالح: {raw_text[:200]}") from exc