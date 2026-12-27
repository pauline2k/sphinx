"""Middle/passive perfect (legacy block: sphinx.php 4988-5142)."""
from .mp_tenses_stems import FIRST_PL, THIRD_PL, cluster_class, ends_in_sigma_or_lambda
from .orthography import accent_clear, acute_ult_stem, circumflex_stem_if_long, scan_syllables

# Endings for γ stems and μ stems (the final consonant has been removed).
_CLUSTER_ENDINGS = {
    "g": ("γμαι", "ξαι", "κται", "γμεθα", "χθε", "γμένοι εἰσί"),
    "m": ("μμαι", "ψαι", "πται", "μμεθα", "φθε", "μμένοι εἰσί"),
}
_INFINITIVE_ENDING = {"g": "χθαι", "m": "φθαι"}
_PARTICIPLE_ENDINGS = ("μένος", "μένη", "μένον")


def _indicative(stem, syl, person):
    stem, kind = cluster_class(stem)
    if kind:
        ending = _CLUSTER_ENDINGS[kind][person]
        if person == THIRD_PL:
            return accent_clear(stem, syl) + ending
    else:
        sigma_lambda = ends_in_sigma_or_lambda(stem)
        ending = (
            "μαι",
            "αι" if stem.endswith("σ") else "σαι",
            "ται",
            "μεθα",
            "θε" if sigma_lambda else "σθε",
            "μένοι εἰσί" if sigma_lambda else "νται",
        )[person]
        if person == THIRD_PL and sigma_lambda:
            return accent_clear(stem, syl) + ending
    if person == FIRST_PL:
        return acute_ult_stem(stem, syl) + ending
    return stem + ending


def _infinitive(stem, syl):
    stem, kind = cluster_class(stem)
    if kind:
        ending = _INFINITIVE_ENDING[kind]
    else:
        ending = "θαι" if ends_in_sigma_or_lambda(stem) else "σθαι"
    return circumflex_stem_if_long(stem, syl) + ending


def form(verb, voice, mood, person):
    if mood not in ("IND", "INF", "PART"):
        return ""
    stem = verb.parts[4][:-3]        # drop -μαι
    syl = scan_syllables(stem)       # scanned before any consonant is removed
    if mood == "IND":
        return _indicative(stem, syl, person)
    if mood == "INF":
        return _infinitive(stem, syl)
    if person > 2:
        return ""
    return accent_clear(stem, syl) + _PARTICIPLE_ENDINGS[person]
