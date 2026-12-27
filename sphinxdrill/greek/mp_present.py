"""Greek middle/passive voice, present tense (legacy PRES block, non-ACT voices)."""
from .common import pick
from .mp_pres_imperf_stems import (
    contract_class, contract_stem, drop_bytes, is_mi_verb, mi_stem, contract_ending, thematic_stem)
from .orthography import accent_clear, acute_ult, acute_ult_stem, cleared, scan_syllables

# Endings of the contract verbs.  A pair is (ending when the stem has no vowel
# of its own, ending otherwise).
_IND = {
    "ά": ("ῶμαι", "ᾷ", "ᾶται", "ώμεθα", "ᾶσθε", "ῶνται"),
    "έ": (("έομαι", "οῦμαι"), "εῖ", "εῖται", ("εόμεθα", "ούμεθα"),
          "εῖσθε", ("έονται", "οῦνται")),
    "ό": ("οῦμαι", "οῖ", "οῦται", "ούμεθα", "οῦσθε", "οῦνται"),
}
_IMP = {
    "ά": ("ῶ", "ᾶσθε"),
    "έ": (("έου", "οῦ"), "εῖσθε"),
    "ό": ("οῦ", "οῦσθε"),
}
_SUB = {
    "ά": ("ῶμαι", "ᾷ", "ᾶται", "ώμεθα", "ᾶσθε", "ῶντο"),  # sic: 3rd pl. -ῶντο
    "έ": (("έωμαι", "ῶμαι"), ("έῃ", "ῇ"), ("έηται", "ῆται"),
          ("εώμεθα", "ώμεθα"), ("έησθε", "ῆσθε"), ("έωνται", "ῶνται")),
    "ό": ("ῶμαι", "οῖ", "ῶται", "ώμεθα", "ῶσθε", "ῶνται"),
}
_OPT = {
    "ά": ("ῴμην", "ῷο", "ῷτο", "ῴμεθα", "ῴσθε", "ῷντο"),
    "έ": (("έοιμην", "οίμην"), ("έοιο", "οῖο"), ("έοιτο", "οῖτο"),
          ("εοίμεθα", "οίμεθα"), ("έοισθε", "οῖσθε"), ("έοιντο", "οῖντο")),
}
_OPT["ό"] = _OPT["έ"]
_INF = {"ά": "ᾶσθαι", "έ": "εῖσθαι", "ό": "οῦσθαι"}
_PART = {
    "ά": ("ώμενος", "ωμένη", "ώμενον"),
    "έ": ("ούμενος", "ουμένη", "ούμενον"),
}
_PART["ό"] = _PART["έ"]


def _contract(table, vowel, stem, person):
    """Cleared stem plus the person's ending from ``table``."""
    ending = pick(table[vowel], person, None)
    if ending is None:
        return ""
    syl = scan_syllables(stem)
    if isinstance(ending, tuple):
        ending = contract_ending(syl, *ending)
    return accent_clear(stem, syl) + ending


def _simple(stem, endings, person, clear_persons=()):
    """``stem`` + the person's ending; the stem's accent is cleared for the
    persons in ``clear_persons`` (those whose ending carries the accent)."""
    ending = pick(endings, person, None)
    if ending is None:
        return ""
    if person in clear_persons:
        stem = cleared(stem)
    return stem + ending


def _indicative(d, person):
    if d.endswith(("ω", "ομαι")):
        vowel, stem = contract_class(d)
        if vowel:
            return _contract(_IND, vowel, stem, person)
        return _simple(thematic_stem(d), ("ομαι", "ει", "εται", "όμεθα", "εσθε", "ονται"),
                       person, clear_persons=(3,))
    if is_mi_verb(d):
        stem, _ = mi_stem(d)
        if person == 3:
            return acute_ult(stem) + "μεθα"
        return _simple(stem, ("μαι", "σαι", "ται", None, "σθε", "νται"), person)
    return ""


def _imperative(d, person):
    vowel, stem = contract_class(d)
    if vowel:
        return _contract(_IMP, vowel, stem, person)
    if is_mi_verb(d):
        return _simple(mi_stem(d)[0], ("σο", "σθε"), person)
    return _simple(thematic_stem(d), ("ου", "εσθε"), person)


def _subjunctive(d, person):
    if d.endswith(("ω", "ομαι")):
        vowel, stem = contract_class(d)
        if vowel:
            return _contract(_SUB, vowel, stem, person)
        return _simple(thematic_stem(d), ("ωμαι", "ῃ", "ηται", "ώμεθα", "ησθε", "ωνται"),
                       person, clear_persons=(3,))
    if not is_mi_verb(d):
        return ""
    # -μαι verbs keep their stem and take the plain thematic endings; the
    # stem here loses four letters (the legacy cut), unlike the other moods.
    letter = d[-3:-2]
    if d.endswith("μαι"):
        return _simple(drop_bytes(d, 8), ("ωμαι", "ῃ", "ηται", "ώμεθα", "ησθε", "ωνται"),
                       person, clear_persons=(3,))
    stem = drop_bytes(d, 6)
    endings = {
        "υ": ("ύωμαι", "ύῃ", "ύηται", "υώμεθα", "ύησθε", "ύωνται"),
        "ω": ("ῶμαι", "ῷ", "ῶται", "ώμεθα", "ῶσθε", "ῶνται"),
    }.get(letter, ("ῶμαι", "ῇ", "ῆται", "ώμεθα", "ῆσθε", "ῶνται"))
    return _simple(stem, endings, person, clear_persons=range(6))


def _optative(d, person):
    if d.endswith(("ω", "ομαι")):
        vowel, stem = contract_class(d)
        if vowel:
            return _contract(_OPT, vowel, stem, person)
        return _simple(thematic_stem(d), ("οίμην", "οιο", "οιτο", "οίμεθα", "οισθε", "οιντο"),
                       person, clear_persons=(0, 3))
    if not is_mi_verb(d):
        return ""
    stem, letter = mi_stem(d, upsilon=False)
    if d.endswith("μαι"):
        # Only the 1st persons clear the accent; the others add -ιο, -ιτο ...
        if person in (0, 3):
            return _simple(stem, ("ίμην", None, None, "ίμεθα"), person, clear_persons=(0, 3))
        return _simple(stem, (None, "ιο", "ιτο", None, "ισθε", "ιντο"), person)
    if letter == "υ":
        endings = ("υοίμην", "ύοιο", "ύοιτο", "υοίμεθα", "ύοισθε", "ύοιντο")
    else:
        endings = ("ίμην", "ῖο", "ῖτο", "ίμεθα", "ῖσθε", "ῖντο")
    return _simple(stem, endings, person, clear_persons=range(6))


def _infinitive(d, person):
    vowel, stem = contract_class(d)
    if vowel:
        return cleared(stem) + _INF[vowel]
    if is_mi_verb(d):
        return mi_stem(d)[0] + "σθαι"
    return thematic_stem(d) + "εσθαι"


def _participle(d, person):
    if contract_stem(d, "ά") is not None:
        return _contract(_PART, "ά", contract_stem(d, "ά"), person)
    vowel, stem = contract_class(d)
    if vowel:
        # Legacy quirk: the syllable count tested here was never set, so the
        # stem always gets an extra ε.
        return _contract(_PART, vowel, stem + "ε", person)
    if is_mi_verb(d, deponent_too=True):
        # Unlike the other moods, deponent -ομαι verbs also land here (the
        # legacy exclusion test used a Latin "o").
        stem = mi_stem(d)[0]
        syl = scan_syllables(stem)
        if person == 1:
            return accent_clear(stem, syl) + "μένη"
        ending = pick(("μενος", None, "μενον"), person, None)
        return acute_ult_stem(stem, syl) + ending if ending else ""
    return _simple(thematic_stem(d), ("όμενος", "ομένη", "όμενον"), person,
                   clear_persons=range(3))


_MOODS = {"IND": _indicative, "IMP": _imperative, "SUB": _subjunctive,
          "OPT": _optative, "INF": _infinitive, "PART": _participle}


def form(verb, voice, mood, person):
    handler = _MOODS.get(mood)
    return handler(verb.dictionary, person) if handler else ""
