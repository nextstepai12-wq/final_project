import httpx

from src.config import settings
from src.providers.base import LLMProvider, ProviderError, parse_structured_output
from src.security import ChatOutput

_ENDPOINT = "https://api.anthropic.com/v1/messages"


class ClaudeProvider(LLMProvider):
    name = "claude"

    def __init__(self) -> None:
        self.api_key = settings.claude_api_key
        self.model = settings.claude_model

    async def generate(self, system_prompt: str, user_message: str, context: str | None) -> ChatOutput:
        full_system = system_prompt
        if context:
            full_system += f"\n\nالمرجع المتاح:\n{context}"

        payload = {
            "model": self.model,
            "max_tokens": 1024,
            "system": full_system,
            "messages": [{"role": "user", "content": user_message}],
        }
        headers = {
            "x-api-key": self.api_key,
            "anthropic-version": "2023-06-01",
            "content-type": "application/json",
        }

        async with httpx.AsyncClient(timeout=20.0) as client:
            response = await client.post(_ENDPOINT, headers=headers, json=payload)

        if response.status_code == 429:
            raise ProviderError("Claude rate limit")
        response.raise_for_status()

        data = response.json()
        try:
            raw_text = data["content"][0]["text"]
        except (KeyError, IndexError) as exc:
            raise ProviderError(f"رد Claude بصيغة غير متوقعة: {data}") from exc

        return parse_structured_output(raw_text)