from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    database_url: str
    internal_service_key: str

    gemini_api_key: str = ""
    claude_api_key: str = ""

    gemini_daily_quota: int = 1500
    fuzzy_match_threshold: int = 80
    semantic_match_threshold: float = 0.80
    rag_similarity_threshold: float = 0.6
    gemini_model: str = "gemini-3.5-flash"
    claude_model: str = "claude-haiku-4-5-20251001"
    log_level: str = "INFO"

    model_config = SettingsConfigDict(env_file=".env", env_file_encoding="utf-8")


settings = Settings()