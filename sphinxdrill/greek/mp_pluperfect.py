"""Middle/passive pluperfect (legacy block: sphinx.php 5143-5290).

The legacy block never tests the mood: every mood gets the indicative forms,
indexed by ``person``.
"""
from .common import PERFECTS_WITH_AUGMENT
from .mp_tenses_stems import (
    FIRST_PL, THIRD_PL, cluster_class, ends_in_sigma_or_lambda, penult_or_circumflex,
)
from .orthography import accent_clear, acute_ult_stem, add_augment, scan_syllables

_CLUSTER_ENDINGS = {
    "g": ("γμην", "ξο", "κτο", "γμεθα", "χθε", "γμένοι ἦσαν"),
    "m": ("μμην", "ψο", "πτο", "μμεθα", "φθε", "μμένοι ἦσαν"),
}


def form(verb, voice, mood, person):
    perfect = verb.parts[4]
    stem = perfect[:-3]              # drop -μαι
    if perfect not in PERFECTS_WITH_AUGMENT:
        stem = add_augment(stem)
    syl = scan_syllables(stem)       # scanned before any consonant is removed

    stem, kind = cluster_class(stem)
    if kind:
        ending = _CLUSTER_ENDINGS[kind][person]
        sigma_lambda = True          # persons 4/5 never reach the generic rule
    else:
        sigma_lambda = ends_in_sigma_or_lambda(stem)
        ending = (
            "μην",
            "ο" if stem.endswith("σ") else "σο",
            "το",
            "μεθα",
            "θε" if sigma_lambda else "σθε",
            "μένοι ἦσαν" if sigma_lambda else "ντο",
        )[person]

    if person == 0 or person == FIRST_PL:
        return acute_ult_stem(stem, syl) + ending
    if person == THIRD_PL and sigma_lambda:
        return accent_clear(stem, syl) + ending
    return penult_or_circumflex(stem, syl) + ending
