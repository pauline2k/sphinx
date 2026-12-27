"""Greek active voice, present tense (legacy: ACT / PRES, not a -μαι verb).

Moods IND, IMP, SUB, OPT, INF, PART.  The verb falls into one of these classes,
tested in the legacy order: the four irregular verbs (εἰμί, εἶμι, οἶδα, φημί),
contract verbs in -άω / -έω / -όω, -μι verbs, and plain thematic -ω verbs.
"""
from .common import pick
from .orthography import (
    acute_ult, circumflex_stem_if_long, acute_penult_stem, cleared, scan_syllables,
)

# Irregular verbs: complete paradigms, indexed by person.
_IRREGULAR = {
    "εἰμί": {
        "IND": ("εἰμί", "εἶ", "ἐστί", "ἐσμέν", "ἐστέ", "εἰσί"),
        "IMP": ("ἴσθι", "ἔστε"),
        "SUB": ("ὦ", "ᾖς", "ᾖ", "ὦμεν", "ἦτε", "ὦσι"),
        "OPT": ("εἴην", "εἴης", "εἴη", "εἶμεν", "εἶτε", "εἶεν"),
        "INF": ("εἶναι",),
        "PART": ("ὤν", "οὖσα", "ὄν"),
    },
    "εἶμι": {
        "IND": ("εἶμι", "εἶ", "εἶσι", "ἴμεν", "ἴτε", "ἴασι"),
        "IMP": ("ἴθι", "ἴτε"),
        "SUB": ("ἴω", "ἴῃς", "ἴη", "ἴωμεν", "ἴητε", "ἴωσι"),
        "OPT": ("ἴοιμι", "ἴοις", "ἴοι", "ἴοιμεν", "ἴοιτε", "ἴοιεν"),
        "INF": ("ἰέναι",),
        "PART": ("ἰών", "ἰοῦσα", "ἰόν"),
    },
    "οἶδα": {
        "IND": ("οἶδα", "οἶσθα", "οἶδε", "ἴσμεν", "ἴστε", "ἴσασι"),
        "IMP": ("ἴσθι", "ἴστε"),
        "SUB": ("εἰδῶ", "εἰδῇς", "εἰδῇ", "εἰδῶμεν", "εἰδῆτε", "εἰδῶσι"),
        "OPT": ("εἰδείην", "εἰδείης", "εἰδείη", "εἰδεῖμεν", "εἰδεῖτε", "εἰδεῖεν"),
        "INF": ("εἰδέναι",),
        "PART": ("εἰδώς", "εἰδυῖα", "εἰδός"),
    },
    "φημί": {
        "IND": ("φημί", "φῄς", "φησί", "φαμέν", "φατέ", "φασί"),
        "IMP": ("φάθι", "φάτε"),
        "SUB": ("φῶ", "φῇς", "φῇ", "φῶμεν", "φῆτε", "φῶσι"),
        "OPT": ("φαίην", "φαίης", "φαίη", "φαῖμεν", "φαίητε", "φαῖεν"),
        "INF": ("φάναι",),
        "PART": ("φάς", "φᾶσα", "φάν"),
    },
}

# Contract verbs.  Each entry maps a mood to (endings, monosyllabic_endings);
# the endings are added to the accent-cleared stem (the dictionary form minus
# -άω/-έω/-όω).  ``monosyllabic_endings`` is used when the stem has no vowel
# at all (e.g. δέω) and is None when the verb class has no such variant.
_CONTRACT_ENDINGS = {
    "άω": {
        "IND": (("ῶ", "ᾷς", "ᾷ", "ῶμεν", "ᾶτε", "ῶσι"), None),
        "SUB": (("ῶ", "ᾷς", "ᾷ", "ῶμεν", "ᾶτε", "ῶσι"), None),
        "OPT": (("ῴην", "ῴης", "ῴη", "ῷμεν", "ῷτε", "ῷεν"), None),
        "INF": (("ᾶν",), None),
        # The legacy code has no neuter participle (a duplicated "== 1" test).
        "PART": (("ῶν", "ῶσα"), None),
    },
    "έω": {
        "IND": (("ῶ", "εῖς", "εῖ", "οῦμεν", "εῖτε", "οῦσι"),
                ("έω", "εῖς", "εῖ", "έομεν", "εῖτε", "έουσι")),
        "SUB": (("ῶ", "ῇς", "ῇ", "ῶμεν", "ῆτε", "ῶσι"),
                ("έω", "έῃς", "έῃ", "έωμεν", "έητε", "έωσι")),
        "OPT": (("οίην", "οίης", "οίη", "οῖμεν", "οῖτε", "οῖεν"),
                ("έοιμι", "έοις", "έοι", "έοιμεν", "έοιτε", "έοιεν")),
        "INF": (("εῖν",), None),
        "PART": (("ῶν", "οῦσα", "οῦν"), ("έων", "έουσα", "έον")),
    },
    "όω": {
        "IND": (("ῶ", "οῖς", "οῖ", "ούμεν", "οῦτε", "οῦσι"), None),
        "SUB": (("ῶ", "οῖς", "οῖ", "ῶμεν", "ῶτε", "ῶσι"), None),
        # Unlike the other moods, -όω shares the -έω monosyllabic optative.
        "OPT": (("οίην", "οίης", "οίη", "οῖμεν", "οῖτε", "οῖεν"),
                ("έοιμι", "έοις", "έοι", "έοιμεν", "έοιτε", "έοιεν")),
        "INF": (("οῦν",), None),
        "PART": (("ῶν", "οῦσα", "οῦν"), None),
    },
}

# Thematic verbs in -ω: endings added to the dictionary form minus ω.
_THEMATIC_ENDINGS = {
    "IND": ("ω", "εις", "ει", "ομεν", "ετε", "ουσι"),
    "SUB": ("ω", "ῃς", "ῃ", "ωμεν", "ητε", "ωσι"),
    "OPT": ("οιμι", "οις", "οι", "οιμεν", "οιτε", "οιεν"),
    "INF": ("ειν",),
    "PART": ("ων", "ουσα"),   # the neuter is built separately
}

# -μι verbs, subjunctive: ending set chosen by the vowel before -μι.
_MI_SUBJUNCTIVE = {
    "υ": ("ύω", "ύῃς", "ύῃ", "ύωμεν", "ύητε", "ύωσι"),
    "ω": ("ῶ", "ῷς", "ῷ", "ῶμεν", "ῶτε", "ῶσι"),
}
_MI_SUBJUNCTIVE_DEFAULT = ("ῶ", "ῇς", "ῇ", "ῶμεν", "ῆτε", "ῶσι")

_MI_OPTATIVE = {
    "υ": ("ύοιμι", "ύοις", "ύοι", "ύοιμεν", "ύοιτε", "ύοιεν"),
}
_MI_OPTATIVE_DEFAULT = ("ίην", "ίης", "ίη", "ῖμεν", "ῖτε", "ῖεν")


def _contract_form(kind, mood, person, stem):
    endings, monosyllabic = _CONTRACT_ENDINGS[kind][mood]
    if monosyllabic is not None and len(scan_syllables(stem)) == 0:
        endings = monosyllabic
    ending = pick(endings, person)
    return cleared(stem) + ending if ending else ""


def _contract_imperative(kind, person, stem):
    if person == 1:
        return cleared(stem) + {"άω": "ᾶτε", "έω": "εῖτε", "όω": "οῦτε"}[kind]
    if person != 0:
        return ""
    if kind == "άω":
        return acute_ult(stem) + "α"
    if kind == "όω":
        return acute_ult(stem) + "ου"
    if len(scan_syllables(stem)) == 0:
        return cleared(stem) + "εῖ"
    return acute_ult(stem) + "ει"


def _mi_stem(verb_form, vowel):
    """Stem of a -μι verb, with the vowel before -μι adjusted (OPT, INF, PART)."""
    stem = verb_form[:-3]
    if vowel == "η":
        return stem + ("α" if stem in ("ἵστ", "πίμπρ") else "ε")
    if vowel == "ω":
        return stem + "ο"
    return stem


def _mi_indicative(verb_form, person):
    stem = verb_form[:-2]
    if person < 3:
        return pick((stem + "μι", stem + "ς", stem + "σι"), person)
    if stem == "ἵστη":
        stem = "ἵστα"
    elif stem == "πίμπρη":
        stem = "πίμπρα"
    elif stem.endswith("η"):
        stem = stem[:-1] + "ε"
    elif stem == "δίδω":
        stem = "δίδο"
    if person == 3:
        return stem + "μεν"
    if person == 4:
        return stem + "τε"
    if person != 5:
        return ""
    if stem.endswith("α") or stem == "ἵε":
        return cleared(stem[:-1]) + "ᾶσι"
    return acute_ult(stem) + "ασι"


def _mi_imperative(verb_form, person):
    stem = verb_form[:-2]
    if stem.endswith("η"):
        if stem in ("ἴστη", "πίμπρη"):
            return pick((stem, stem[:-1] + "ατε"), person)
        return pick((stem[:-1] + "ει", stem[:-1] + "ετε"), person)
    if stem.endswith("ω"):
        return pick((stem[:-1] + "ου", stem[:-1] + "οτε"), person)
    if stem.endswith("υ"):
        return pick((stem, stem + "τε"), person)
    return ""


def _mi_participle(verb_form, person):
    vowel = verb_form[-3]
    stem = _mi_stem(verb_form, vowel)
    if stem.endswith("α"):
        stem = stem[:-1]
        return pick((cleared(stem) + "άς", cleared(stem) + "ᾶσα",
                      cleared(stem) + "άν"), person)
    if stem.endswith("ε"):
        if person == 2:
            return cleared(stem[:-1]) + "έν"
        return pick((cleared(stem) + "ίς", cleared(stem) + "ῖσα"), person)
    if stem.endswith("ο"):
        if person == 2:
            return cleared(stem[:-1]) + "όν"
        return pick((cleared(stem) + "ύς", cleared(stem) + "ῦσα"), person)
    if vowel == "υ":
        return pick((cleared(stem) + "ύς", cleared(stem) + "ῦσα",
                      cleared(stem) + "ύν"), person)
    return ""


def _mi_form(verb_form, mood, person):
    vowel = verb_form[-3]
    if mood == "IND":
        return _mi_indicative(verb_form, person)
    if mood == "IMP":
        return _mi_imperative(verb_form, person)
    if mood == "PART":
        return _mi_participle(verb_form, person)
    if mood == "INF":
        stem = _mi_stem(verb_form, vowel)
        if vowel == "υ":
            stem += "υ"
        return acute_ult(stem) + "ναι"
    if mood == "SUB":
        endings = _MI_SUBJUNCTIVE.get(vowel, _MI_SUBJUNCTIVE_DEFAULT)
        stem = verb_form[:-3]
    elif mood == "OPT":
        endings = _MI_OPTATIVE.get(vowel, _MI_OPTATIVE_DEFAULT)
        stem = _mi_stem(verb_form, vowel)
    else:
        return ""
    ending = pick(endings, person)
    return cleared(stem) + ending if ending else ""


def _thematic_imperative(verb_form, person):
    stem = verb_form[:-1]
    if person == 1:
        return stem + "ετε"
    if person != 0:
        return ""
    syl = scan_syllables(stem)
    if len(syl) < 2:
        return circumflex_stem_if_long(stem, syl) + "ε"
    return acute_penult_stem(stem, syl) + "ε"


def _thematic_form(verb_form, mood, person):
    stem = verb_form[:-1]
    if mood == "IMP":
        return _thematic_imperative(verb_form, person)
    if mood == "PART" and person == 2:
        # Neuter: ύ before -ον becomes the circumflexed ῦ (except in φύω).
        if stem != "φύ" and stem.endswith("ύ"):
            stem = stem[:-1] + "ῦ"
        return stem + "ον"
    ending = pick(_THEMATIC_ENDINGS[mood], person)
    return stem + ending if ending else ""


def form(verb, mood, person):
    dictionary = verb.dictionary
    if mood not in ("IND", "IMP", "SUB", "OPT", "INF", "PART"):
        return ""
    if mood == "INF":
        person = 0   # the infinitive is a single form

    irregular = _IRREGULAR.get(dictionary)
    if irregular is not None:
        return pick(irregular[mood], person)

    contract = dictionary[-2:]
    if contract in _CONTRACT_ENDINGS:
        stem = dictionary[:-2]
        if mood == "IMP":
            return _contract_imperative(contract, person, stem)
        return _contract_form(contract, mood, person, stem)

    if dictionary.endswith("μι"):
        return _mi_form(dictionary, mood, person)

    # Plain -ω verbs; the legacy code also falls back on this for the
    # infinitive, imperative and participle of anything else.
    if mood in ("SUB", "OPT", "IND") and not dictionary.endswith("ω"):
        return ""
    return _thematic_form(dictionary, mood, person)
