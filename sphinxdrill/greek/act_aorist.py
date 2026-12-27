"""Greek active voice, aorist tense (legacy sphinx.php lines 1596-2327).

Three families of aorist are recognised from the form of the third principal
part (the first-person singular aorist indicative):

* "-α"   first (sigmatic) aorist, plus the kappa aorists of -μι verbs
* "-ον"  second (thematic) aorist
* "-ν"   root aorist (ἔστην, ἔβην, ...), but not the "-μην" middle forms
"""
from .common import pick
from .orthography import (
    Syllables, accent_clear, acute_penult_stem, acute_ult, acute_ult_stem, circumflex_if_long,
    circumflex_stem_if_long,
    cleared, recessive, remove_augment, scan_syllables,
)

# Second aorists whose imperative is formed on the bare, unaccented stem.
_OXYTONE_IMPERATIVE_STEMS = ("εἶδον", "ἔλαβον", "ηὗρον", "εἶπον", "ἦλθον")
_ROOT_AORISTS_IN_AI = ("ἔστην", "ἔφθην", "ἔβην")
_HEKA = "ἧκα"    # aorist of ἵημι: its own paradigm in most moods


def _is_first_aorist(p):
    return p.endswith("α")


def _is_second_aorist(p):
    return p.endswith("ον")


def _is_root_aorist(p):
    return p.endswith("ν") and not p.endswith("μην")


def _is_root_or_kappa(p):
    return _is_root_aorist(p) or p.endswith("κα")


def _is_sigmatic(p):
    """First aorist in the subjunctive/optative/infinitive/participle sense:
    "-α" but not a kappa aorist (unless it is -γκα, ἤνεγκα)."""
    return p.endswith("α") and (not p.endswith("κα") or p.endswith("γκα"))


def _second_aorist_stem(p, dic):
    """Unaugmented stem of a second aorist in -ον."""
    if p == "εἶδον":
        return "ἴδ"
    return remove_augment(p[:-2], dic)


# --------------------------------------------------------------------------
# Indicative

def _indicative(p, dic, person):
    if _is_first_aorist(p):
        stem = p[:-1]
        if person == 0:
            return p
        if person in (1, 2, 5):
            return stem + {1: "ας", 2: "ε", 5: "αν"}[person]
        if person in (3, 4):
            plural = person == 3
            if p.endswith("ηκα"):
                return p[:-3] + ("εμεν" if plural else "ετε")
            if p == "ἥκα":
                return "εἷμεν" if plural else "εἷτε"
            if p.endswith("ωκα"):
                return p[:-3] + ("ομεν" if plural else "οτε")
            return acute_ult(stem) + ("αμεν" if plural else "ατε")
        return ""
    if _is_second_aorist(p):
        stem = p[:-2]
        if person in (3, 4):
            return acute_ult(stem) + ("ομεν", "ετε")[person - 3]
        ending = pick(("ον", "ες", "ε", None, None, "ον"), person)
        return recessive(stem) + ending if ending else ""
    if _is_root_aorist(p):
        return p[:-1] + pick(("ν", "ς", "", "μεν", "τε", "σαν"), person)
    return ""


# --------------------------------------------------------------------------
# Imperative (persons 0 and 1 only: 2nd singular and plural)

def _imperative(p, dic, person):
    if person not in (0, 1):
        return ""
    if _is_first_aorist(p):
        if p.endswith("ηκα"):
            return remove_augment(p[:-3], dic) + ("ές", "έτε")[person]
        if p == "ἧκα":
            return ("ἕς", "ἕτε")[person]
        if p.endswith("ωκα"):
            return remove_augment(p[:-3], dic) + ("ός", "ότε")[person]
        stem = remove_augment(p[:-1], dic)
        if person == 0:
            return recessive(stem) + "ον"
        return acute_ult(stem) + "ατε"
    if _is_second_aorist(p):
        stem = _second_aorist_stem(p, dic)
        syl = scan_syllables(stem)
        if person == 0:
            if p in _OXYTONE_IMPERATIVE_STEMS:
                out, syl = accent_clear(stem, syl), Syllables([])
            elif len(syl) > 1:
                out = acute_penult_stem(stem, syl)
            else:
                out = acute_ult_stem(stem, syl)
            return out + ("έ" if len(syl) == 0 else "ε")
        return acute_ult_stem(stem, syl) + ("έτε" if len(syl) == 0 else "ετε")
    if _is_root_aorist(p):
        stem = remove_augment(p[:-1], dic)
        return recessive(stem) + ("θι", "τε")[person]
    return ""


# --------------------------------------------------------------------------
# Subjunctive

def _subjunctive(p, dic, person):
    if p == _HEKA:
        return pick(("ὧ", "ᾗς", "ᾗ", "ὧμεν", "ἧτε", "ὧσι"), person)
    if _is_sigmatic(p):
        stem = remove_augment(p[:-1], dic)
        out = acute_ult(stem)
        return out + pick(("ω", "ῃς", "ῃ", "ωμεν", "ητε", "ωσι"), person)
    if _is_second_aorist(p):
        stem = _second_aorist_stem(p, dic)
        syl = scan_syllables(stem)
        out = acute_ult_stem(stem, syl)
        if len(syl) == 0:
            endings = ("ῶ", "ῇς", "ῇ", "ῶμεν", "ῆτε", "ῶσι")
        else:
            endings = ("ω", "ῃς", "ῃ", "ωμεν", "ητε", "ωσι")
        return out + pick(endings, person)
    if _is_root_or_kappa(p):
        stem = remove_augment(p[:-1] if p.endswith("ν") else p[:-2], dic)
        if person in (0, 3, 5):
            return stem[:-1] + ("ῶ", None, None, "ῶμεν", None, "ῶσι")[person]
        if person in (1, 2):
            long_forms = {"α": "ᾷ", "η": "ῇ", "υ": "υῖ", "ω": "ῷ"}
            suffix = long_forms.get(stem[-1:], "")
            if suffix and person == 1:
                suffix += "ς"
            return stem[:-1] + suffix
        if person == 4:
            return recessive(stem) + "τε"
    return ""


# --------------------------------------------------------------------------
# Optative

def _optative(p, dic, person):
    if p == _HEKA:
        return pick(("εἵην", "εἵης", "εἵη", "εἷμεν", "εἷτε", "εἷεν"), person)
    if _is_sigmatic(p):
        stem = remove_augment(p[:-1], dic)
        out = acute_ult(stem)
        return out + pick(("αιμι", "ειας", "ειε", "αιμεν", "αιτε", "ειαν"), person)
    if _is_second_aorist(p):
        stem = _second_aorist_stem(p, dic)
        syl = scan_syllables(stem)
        out = acute_ult_stem(stem, syl)
        if len(syl) == 0:
            endings = ("οῖμι", "οῖς", "οῖ", "οῖμεν", "οῖτε", "οῖεν")
        else:
            endings = ("οιμι", "οις", "οι", "οιμεν", "οιτε", "οιεν")
        return out + pick(endings, person)
    if _is_root_or_kappa(p):
        stem = remove_augment(p[:-1] if p.endswith("ν") else p[:-2], dic)
        last = stem[-1:]
        if last in ("α", "η"):
            stem = stem[:-1] + ("αι" if p in _ROOT_AORISTS_IN_AI else "ει")
        elif last == "ω":
            stem = stem[:-1] + "οι"
        syl = scan_syllables(stem)
        if person in (0, 1, 2):
            return acute_ult_stem(stem, syl) + ("ην", "ης", "η")[person]
        # Plural: circumflex/acute on the stem, short endings.
        return circumflex_stem_if_long(stem, syl) + pick((None, None, None, "μεν", "τε", "εν"), person)
    return ""


# --------------------------------------------------------------------------
# Infinitive

def _infinitive(p, dic):
    if p == _HEKA:
        return "εἵναι"
    if _is_sigmatic(p):
        stem = remove_augment(p[:-1], dic)
        return circumflex_if_long(stem) + "αι"
    if _is_second_aorist(p):
        stem = _second_aorist_stem(p, dic)
        return cleared(stem) + "εῖν"
    if _is_root_or_kappa(p):
        if p.endswith("ν"):
            stem = remove_augment(p[:-1], dic)
        else:
            stem = remove_augment(p[:-3], dic)
            # the vowel before -κα decides the stem of the ηκα / ωκα aorists
            if p[-3] == "η":
                stem += "ει"
            elif p[-3] == "ω":
                stem += "ου"
        return recessive(stem) + "ναι"
    return ""


# --------------------------------------------------------------------------
# Participle (nominative singular, masculine / feminine / neuter)

def _participle(p, dic, person):
    if p == _HEKA:
        return pick(("εἵς", "εἷσα", "ἕν"), person)
    if person not in (0, 1, 2):
        return ""
    if _is_sigmatic(p):
        stem = remove_augment(p[:-1], dic)
        syl = scan_syllables(stem)
        if person == 2:
            return circumflex_stem_if_long(stem, syl) + "αν"
        return acute_ult_stem(stem, syl) + ("ας", "ασα")[person]
    if _is_second_aorist(p):
        stem = _second_aorist_stem(p, dic)
        return cleared(stem) + ("ών", "οῦσα", "όν")[person]
    if _is_root_or_kappa(p):
        return _root_participle(p, dic, person)
    return ""


def _root_participle(p, dic, person):
    if p.endswith("ν"):
        stem = remove_augment(p[:-1], dic)
        vowel_before_nu = p[-2:-1]
        if vowel_before_nu == "η":
            if stem in ("βη", "στη", "φθη"):
                stem = stem[:-1] + "α"
            else:
                stem = stem[:-1] + "ε"
        elif vowel_before_nu == "ω":
            stem = stem[:-1] + "ο"
    else:
        stem = remove_augment(p[:-2], dic)
        if p[-3:-2] == "η":
            stem = stem[:-1] + "ε"
        elif p[-3:-2] == "ω":
            stem = stem[:-1] + "ο"
    syl = scan_syllables(stem)

    if stem.endswith("α"):
        stem = stem[:-1]
        return cleared(stem) + ("άς", "ᾶσα", "άν")[person]
    if stem.endswith("ε"):
        if person == 2:
            stem = stem[:-1]
            return cleared(stem) + "έν"
        return accent_clear(stem, syl) + ("ίς", "ῖσα")[person]
    if stem.endswith("ο"):
        if person == 2:
            stem = stem[:-1]
            return cleared(stem) + "όν"
        return accent_clear(stem, syl) + ("ύς", "ῦσα")[person]
    if p[-2:-1] == "υ":
        stem = stem[:-1]
        return cleared(stem) + ("ύς", "ῦσα", "ύν")[person]
    return ""


def form(verb, mood, person):
    p, dic = verb.parts[2], verb.dictionary
    if mood == "IND":
        return _indicative(p, dic, person)
    if mood == "IMP":
        return _imperative(p, dic, person)
    if mood == "SUB":
        return _subjunctive(p, dic, person)
    if mood == "OPT":
        return _optative(p, dic, person)
    if mood == "INF":
        return _infinitive(p, dic)
    if mood == "PART":
        return _participle(p, dic, person)
    return ""
