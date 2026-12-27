"""Active imperfect.

The legacy block never looks at the mood: every mood (and imperative /
participle "person") simply returns the indicative form for that index.
"""
from .common import pick
from .orthography import (NONE, accent_change, accent_clear, acute_ult, acute_ult_stem, add_augment,
                          recessive, scan_syllables)

_IRREGULAR = {
    "εἰμί": ("ἦ", "ἦσθα", "ἦν", "ἦμεν", "ἦτε", "ἦσαν"),
    "εἶμι": ("ᾖα", "ᾔεισθα", "ᾔειν", "ᾖμεν", "ᾖτε", "ᾔεσαν"),
    "οἶδα": ("ᾔδη", "ᾔδησθα", "ᾔδει", "ᾖσμεν", "ᾖστε", "ᾖσαν"),
    "φημί": ("ἔφην", "ἔφησθα", "ἔφη", "ἔφαμεν", "ἔφατε", "ἔφασαν"),
}

# -μι verbs: endings by the stem vowel before -μι.  ἵστημι and ἐμπίπρημι
# (augmented stems ἱστ, ἐπιμπρ) have α-endings instead of ε-endings.
_MI_ENDINGS = {
    "η": ("ην", "εις", "ει", "εμεν", "ετε", "εσαν"),
    "ω": ("ουν", "ους", "ου", "ομεν", "οτε", "οσαν"),
    "υ": ("υν", "υς", "υ", "υμεν", "υτε", "υσαν"),
}
_MI_ALPHA_ENDINGS = ("ην", "ης", "η", "αμεν", "ατε", "ασαν")
_MI_ALPHA_STEMS = ("ἱστ", "ἐπιμπρ")


def _alpha_contract(dictionary, person):
    stem = add_augment(dictionary[:-2])
    syl = scan_syllables(stem)
    if person == 3:
        return accent_clear(stem, syl) + "ῶμεν"
    if person == 4:
        return accent_clear(stem, syl) + "ᾶτε"
    ending = ("ων", "ας", "α", None, None, "ων")[person]
    return acute_ult_stem(stem, syl) + ending


def _epsilon_contract(dictionary, person):
    stem = add_augment(dictionary[:-2])
    syl = scan_syllables(stem)
    # a monosyllabic stem is left open (ἔπλεον) unless it starts with ῃ
    open_stem = len(syl) == 1 and accent_change(stem[:1], NONE, NONE, 0) != "ῃ"
    if person in (0, 5):
        if open_stem:
            return accent_clear(stem, syl) + "έον"
        return acute_ult_stem(stem, syl) + "ουν"
    if person == 3:
        return accent_clear(stem, syl) + ("έομεν" if open_stem else "οῦμεν")
    if person == 4:
        return accent_clear(stem, syl) + "εῖτε"
    return acute_ult_stem(stem, syl) + ("εις", "ει")[person - 1]


def _omicron_contract(dictionary, person):
    stem = add_augment(dictionary[:-2])
    syl = scan_syllables(stem)
    if person in (3, 4):
        return accent_clear(stem, syl) + ("οῦμεν", "οῦτε")[person - 3]
    ending = ("ουν", "ους", "ου", None, None, "ουν")[person]
    return acute_ult_stem(stem, syl) + ending


def _mi_verb(dictionary, person):
    stem = add_augment(dictionary[:-3])
    endings = _MI_ENDINGS.get(dictionary[-3])
    if endings is None:
        return ""
    if dictionary[-3] == "η" and stem in _MI_ALPHA_STEMS:
        endings = _MI_ALPHA_ENDINGS
    ending = pick(endings, person)
    return acute_ult(stem) + ending if ending else ""


def _thematic(dictionary, person):
    stem = add_augment(dictionary[:-1])
    if person in (3, 4):
        return acute_ult(stem) + ("ομεν", "ετε")[person - 3]
    return recessive(stem) + ("ον", "ες", "ε", None, None, "ον")[person]


def form(verb, mood, person):
    d = verb.dictionary
    if not 0 <= person <= 5:
        return ""
    if d in _IRREGULAR:
        return _IRREGULAR[d][person]
    if d.endswith("άω"):
        return _alpha_contract(d, person)
    if d.endswith("έω"):
        return _epsilon_contract(d, person)
    if d.endswith("όω"):
        return _omicron_contract(d, person)
    if d.endswith("μι"):
        return _mi_verb(d, person)
    return _thematic(d, person)
