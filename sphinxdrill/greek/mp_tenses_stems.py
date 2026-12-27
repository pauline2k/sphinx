"""Helpers shared by the middle/passive perfect and pluperfect blocks."""
from .orthography import (
    Syllables, acute_penult_stem, circumflex_stem_if_long,
)

# Person indexes: 0-2 singular, 3-5 plural.
FIRST_PL, THIRD_PL = 3, 5


def cluster_class(stem: str):
    """Split off a final stem consonant that assimilates before -μαι/-σαι/....

    Returns (stem, kind) with kind "g" (γ stems), "m" (μ stems) or "" for all
    other stems, which are returned unchanged.  For γ and μ the consonant is
    removed because it is respelled in every ending.
    """
    if stem.endswith("γ"):
        return stem[:-1], "g"
    if stem.endswith("μ"):
        return stem[:-1], "m"
    return stem, ""


def ends_in_sigma_or_lambda(stem: str) -> bool:
    return stem.endswith(("σ", "λ"))


def penult_or_circumflex(stem: str, syl: Syllables) -> str:
    """Accent for the "recessive" pluperfect forms."""
    if len(syl) > 1:
        return acute_penult_stem(stem, syl)
    return circumflex_stem_if_long(stem, syl)


__all__ = [
    "FIRST_PL", "THIRD_PL", "cluster_class", "ends_in_sigma_or_lambda",
    "penult_or_circumflex", "accent_clear", "acute_ult_stem",
    "circumflex_stem_if_long",
]
