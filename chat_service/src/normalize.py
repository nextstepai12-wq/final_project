import re

_DIACRITICS = re.compile(r"[\u064B-\u0652]")
_ALEF_VARIANTS = re.compile(r"[إأآا]")


def normalize_arabic(text: str) -> str:
    text = _DIACRITICS.sub("", text)
    text = _ALEF_VARIANTS.sub("ا", text)
    text = text.replace("ى", "ي").replace("ة", "ه")
    text = re.sub(r"\s+", " ", text).strip()
    return text