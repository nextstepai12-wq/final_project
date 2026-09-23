from functools import lru_cache

from sentence_transformers import SentenceTransformer


MODEL_NAME = "Omartificial-Intelligence-Space/Arabic-Triplet-Matryoshka-V2"


@lru_cache(maxsize=1)
def get_model() -> SentenceTransformer:
    return SentenceTransformer(MODEL_NAME)


def embed_text(text: str) -> list[float]:
    model = get_model()

    vector = model.encode(
        text,
        normalize_embeddings=True,
    )

    return vector.tolist()


def embed_batch(texts: list[str]) -> list[list[float]]:
    model = get_model()

    vectors = model.encode(
        texts,
        normalize_embeddings=True,
        batch_size=32,
    )

    return vectors.tolist()