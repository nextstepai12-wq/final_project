import httpx

from src.config import settings
from src.providers.base import LLMProvider, ProviderError, parse_structured_output
from src.security import ChatOutput

_ENDPOINT = "https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent"


class GeminiRateLimitError(ProviderError):
    """ترفع تحديدًا لما Gemini يرجّع 429 — router.py بيلتقطها ويحوّل لـ Claude."""


class GeminiProvider(LLMProvider):
    name = "gemini"

    def __init__(self) -> None:
        self.api_key = settings.gemini_api_key
        self.model = settings.gemini_model

    async def generate(self, system_prompt: str, user_message: str, context: str | None) -> ChatOutput:
        full_prompt = system_prompt
        if context:
            full_prompt += f"\n\nالمرجع المتاح:\n{context}"

        url = _ENDPOINT.format(model=self.model)
        payload = {
            "system_instruction": {"parts": [{"text": full_prompt}]},
            "contents": [{"role": "user", "parts": [{"text": user_message}]}],
            "generationConfig": {"temperature": 0.3, "responseMimeType": "application/json"},
        }

        async with httpx.AsyncClient(timeout=20.0) as client:
            response = await client.post(url, params={"key": self.api_key}, json=payload)

        if response.status_code == 429:
            raise GeminiRateLimitError("Gemini rate limit")
        response.raise_for_status()

        data = response.json()
        try:
            raw_text = data["candidates"][0]["content"]["parts"][0]["text"]
        except (KeyError, IndexError) as exc:
            raise ProviderError(f"رد Gemini بصيغة غير متوقعة: {data}") from exc

        return parse_structured_output(raw_text)