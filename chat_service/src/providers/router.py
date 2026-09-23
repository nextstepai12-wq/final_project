from dataclasses import dataclass
from datetime import date

from src.config import settings
from src.providers.base import ProviderError
from src.providers.claude import ClaudeProvider
from src.providers.gemini import GeminiProvider, GeminiRateLimitError
from src.security import ChatOutput


class _DailyQuotaTracker:
    """
    عدّاد بسيط بالذاكرة، بيصفر نفسه تلقائيًا كل يوم جديد.

    ⚠️ يشتغل صح طالما الخدمة عندها نسخة واحدة (instance وحدة) شغالة —
    مناسب تمامًا لحجم الـ Pilot الحالي. لو لاحقًا شغّلتوا أكتر من نسخة
    بالتوازي، لازم ينتقل هذا العداد لقاعدة البيانات أو Redis.
    """

    def __init__(self) -> None:
        self._count = 0
        self._day = date.today()

    def _maybe_reset(self) -> None:
        if date.today() != self._day:
            self._count = 0
            self._day = date.today()

    def record_call(self) -> None:
        self._maybe_reset()
        self._count += 1

    def usage_percent(self) -> float:
        self._maybe_reset()
        if settings.gemini_daily_quota == 0:
            return 100.0
        return (self._count / settings.gemini_daily_quota) * 100


quota_tracker = _DailyQuotaTracker()


@dataclass
class GenerateResult:
    output: ChatOutput
    provider: str
    fallback_triggered: bool


class ProviderRouter:
    def __init__(self) -> None:
        self.gemini = GeminiProvider()
        self.claude = ClaudeProvider()

    async def generate(self, system_prompt: str, user_message: str, context: str | None) -> GenerateResult:
        if quota_tracker.usage_percent() < 80:
            try:
                quota_tracker.record_call()
                output = await self.gemini.generate(system_prompt, user_message, context)
                return GenerateResult(output=output, provider="gemini", fallback_triggered=False)
            except (GeminiRateLimitError, ProviderError):
                pass  # سقوط فوري لـ Claude تحت

        output = await self.claude.generate(system_prompt, user_message, context)
        return GenerateResult(output=output, provider="claude", fallback_triggered=True)


router = ProviderRouter()