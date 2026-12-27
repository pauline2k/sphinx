"""Greek middle and passive voice, aorist tense.

Middle forms are built from the third principal part (aorist active/middle,
e.g. ἐπαίδευσα), passive forms from the sixth (ἐπαιδεύθην).  Which middle
pattern applies is decided by the *ending of the aorist as printed*:

    HEKA      the single irregular ἧκα
    WEAK      -α (not -κα, except -γκα) or -άμην: first (sigmatic) aorist
    THEMATIC  -ον, -όμην or -κα: second aorist, and the kappa aorists
              (ἔθηκα, ἔδωκα) which take thematic endings
    ROOT      -ν: root aorists such as ἔστην, ἔβην, ἔγνων, ἔδυν

Endings are listed per person (0-5: 1st-3rd singular, 1st-3rd plural;
imperatives 0-1; participles 0-2); a person outside the table has no form.
The accent of the stem is either cleared (``cleared``) or put on its last
syllable (``acute_ult``), depending on whether the ending carries the accent.
"""
from .common import pick
from .orthography import (
    acute_ult, circumflex_if_long, cleared, recessive, remove_augment, scan_syllables,
)

HEKA, WEAK, THEMATIC, ROOT = "heka", "weak", "thematic", "root"


def _vowelless(stem):
    """True if nothing but consonants is left (εἶδον gives ἴδ-)."""
    return len(scan_syllables(stem)) == 0


def _build(rows, stem, person):
    """rows: per person, (stem accent function, ending)."""
    row = pick(rows, person, None)
    return "" if row is None else row[0](stem) + row[1]


def _with_clear_or_acute(clear_persons, endings, stem, person):
    """Endings per person; persons in ``clear_persons`` clear the stem accent."""
    ending = pick(endings, person, None)
    if ending is None:
        return ""
    accent = cleared if person in clear_persons else acute_ult
    return accent(stem) + ending


# --------------------------------------------------------------------------
# Middle voice

def _middle_class(aor):
    if aor == "ἧκα":
        return HEKA
    if ((aor.endswith("α") and (not aor.endswith("κα") or aor.endswith("γκα")))
            or aor.endswith("άμην")):
        return WEAK
    if aor.endswith(("ον", "όμην", "κα")):
        return THEMATIC
    if aor.endswith("ν"):
        return ROOT
    return None


def _stripped(aor, cls):
    """The aorist with its ending removed (augment still on)."""
    if cls == WEAK:
        return aor[:-1] if aor.endswith("α") else aor[:-4]
    if aor.endswith("ον"):
        return aor[:-2]
    if aor.endswith("κα"):
        return aor[:-3]
    return aor[:-4]


_HEKA_FORMS = {
    "IND": ("εἵμην", "εἷσο", "εἷτο", "εἵμεθα", "εἷσθε", "εἷντο"),
    "IMP": ("οὗ", "ἕσθε"),
    "SUB": ("ὧμαι", "ᾗ", "ἧται", "ὥμεθα", "ἧσθε", "ὧνται"),
    "OPT": ("εἵμην", "εἷο", "εἷτο", "εἵμεθα", "εἷσθε", "εἷντο"),
    "PART": ("ἕμενος", "ἑμένη", "ἕμενον"),
}


def _middle_heka(mood, person):
    if mood == "INF":
        return "ἕσθαι"
    return pick(_HEKA_FORMS.get(mood, ()), person) or ""


def _middle_weak(stem, mood, person):
    """First aorist middle; ``stem`` is unaugmented except in the indicative."""
    if mood == "IND":
        return _with_clear_or_acute(
            (0, 3), ("άμην", "ω", "ατο", "άμεθα", "ασθε", "αντο"), stem, person)
    if mood == "IMP":
        if person == 0:
            return recessive(stem) + "αι"
        return acute_ult(stem) + "ασθε" if person == 1 else ""
    if mood == "SUB":
        return _with_clear_or_acute(
            (3,), ("ωμαι", "ῃ", "ηται", "ώμεθα", "ησθε", "ωνται"), stem, person)
    if mood == "OPT":
        return _with_clear_or_acute(
            (0, 3), ("αίμην", "αιο", "αιτο", "αίμεθα", "αισθε", "αιντο"),
            stem, person)
    if mood == "INF":
        return acute_ult(stem) + "ασθαι"
    if mood == "PART":
        return _with_clear_or_acute(
            (0, 1, 2), ("άμενος", "αμένη", "άμενον"), stem, person)
    return ""


def _thematic_subjunctive(stem, person, omega):
    # Each row is (ending after a vowel, ending after a bare consonant stem),
    # the latter carrying the circumflex.
    second, third, plural2 = (("ῳ", "ῷ"), ("ωται", "ῶται"), ("ωσθε", "ῶσθε")) \
        if omega else (("ῃ", "ῇ"), ("ηται", "ῆται"), ("ησθε", "ῆσθε"))
    rows = (("ωμαι", "ῶμαι"), second, third, ("ώμεθα", "ώμεθα"), plural2,
            ("ωνται", "ῶνται"))
    row = pick(rows, person, None)
    if row is None:
        return ""
    if person == 3:
        return cleared(stem) + row[0]
    return acute_ult(stem) + row[1 if _vowelless(stem) else 0]


def _thematic_optative(stem, person, vowel):
    # ``vowel`` is ε for -ηκα aorists, otherwise ο.
    accented = "έ" if vowel == "ε" else "ό"
    circ = vowel + "ῖ"
    rows = ((vowel + "ίμην",) * 2,
            (vowel + "ιο", circ + "ο"), (vowel + "ιτο", circ + "το"),
            (vowel + "ίμεθα",) * 2,
            (vowel + "ισθε", circ + "σθε"), (vowel + "ιντο", circ + "ντο"))
    row = pick(rows, person, None)
    if row is None:
        return ""
    if person in (0, 3):
        return cleared(stem) + row[0]
    return acute_ult(stem) + row[1 if _vowelless(stem) else 0]


def _middle_thematic(aor, stem, mood, person):
    """Second and kappa aorists middle; ``stem`` is unaugmented except in IND."""
    eta = aor.endswith("ηκα")      # ἔθηκα: ε-vowel endings (ἐθέμην)
    omega = aor.endswith("ωκα")    # ἔδωκα: ο in -οτο/-οσθε, -όσθαι
    vowel, accented = ("ε", "έ") if eta else ("ο", "ό")
    if mood == "IND":
        rows = ((cleared, accented + "μην"), (acute_ult, "ου"),
                (acute_ult, "οτο" if omega else "ετο"),
                (cleared, accented + "μεθα"),
                (acute_ult, "οσθε" if omega else "εσθε"),
                (acute_ult, vowel + "ντο"))
        return _build(rows, stem, person)
    if mood == "IMP":
        if person == 0:
            return cleared(stem) + "οῦ"
        if person == 1:
            ending = "ο" if omega else "ε"
            if _vowelless(stem):
                ending = "ό" if omega else "έ"
            return acute_ult(stem) + ending + "σθε"
        return ""
    if mood == "SUB":
        return _thematic_subjunctive(stem, person, omega)
    if mood == "OPT":
        return _thematic_optative(stem, person, vowel)
    if mood == "INF":
        return cleared(stem) + ("ό" if omega else "έ") + "σθαι"
    if mood == "PART":
        rows = ((cleared, accented + "μενος"), (cleared, vowel + "μένη"),
                (cleared, accented + "μενον"))
        return _build(rows, stem, person)
    return ""


def _root_subjunctive(stem, person):
    # The stem's last vowel is dropped; the 2nd/3rd singular endings depend on
    # it (and are missing, leaving the bare stem, for any other vowel).
    head = cleared(stem[:-1])
    if person == 0:
        return head + "ῶ"
    if person in (1, 2):
        endings = {"α": ("ᾷς", "ᾷ"), "η": ("ῇς", "ῇ"),
                   "υ": ("υῖς", "υῖ"), "ω": ("ῷς", "ῷ")}
        ending = endings.get(stem[-1:])
        return head + (ending[person - 1] if ending else "")
    ending = pick(("", "", "", "ῶμεν", "ῶτε", "ῶσι"), person, None)
    return head + ending if ending else ""


def _root_optative(aor, stem, person):
    last = stem[-1:]
    if last in ("α", "η"):
        # ἔστην, ἔφθην, ἔβην have -αι-, the others -ει-
        short = aor in ("ἔστην", "ἔφθην", "ἔβην")
        stem = stem[:-1] + ("αι" if short else "ει")
    elif last == "ω":
        stem = stem[:-1] + "οι"
    if 0 <= person < 3:
        return acute_ult(stem) + ("ην", "ης", "η")[person]
    ending = pick(("", "", "", "μεν", "τε", "εν"), person, None)
    return circumflex_if_long(stem) + ending if ending else ""


def _root_participle(aor, stem, person):
    before_nu = aor[-2:-1]
    if before_nu == "η":
        stem = stem[:-1] + ("α" if stem in ("βη", "στη", "φθη") else "ε")
    elif before_nu == "ω":
        stem = stem[:-1] + "ο"
    if not 0 <= person < 3:
        return ""
    last = stem[-1:]
    if last == "α":
        return cleared(stem[:-1]) + ("άς", "ᾶσα", "άν")[person]
    if last in ("ε", "ο"):
        if person < 2:
            endings = ("ίς", "ῖσα") if last == "ε" else ("ύς", "ῦσα")
            return cleared(stem) + endings[person]
        return cleared(stem[:-1]) + ("έν" if last == "ε" else "όν")
    if before_nu == "υ":
        return cleared(stem[:-1]) + ("ύς", "ῦσα", "ύν")[person]
    return ""


def _middle_root(aor, dictionary, mood, person):
    """Root aorists in -ν (ἔστην, ἔβην, ἔγνων, ἔδυν)."""
    base = aor[:-1]
    if mood == "IND":
        ending = pick(("ν", "ς", "", "μεν", "τε", "σαν"), person, None)
        return "" if ending is None else base + ending
    stem = remove_augment(base, dictionary)
    if mood == "IMP":
        ending = pick(("θι", "τε"), person, None)
        return "" if ending is None else recessive(stem) + ending
    if mood == "SUB":
        return _root_subjunctive(stem, person)
    if mood == "OPT":
        return _root_optative(aor, stem, person)
    if mood == "INF":
        return circumflex_if_long(stem) + "ναι"
    if mood == "PART":
        return _root_participle(aor, stem, person)
    return ""


def _middle(verb, mood, person):
    aor = verb.parts[2]
    cls = _middle_class(aor)
    if cls == HEKA:
        return _middle_heka(mood, person)
    if cls == ROOT:
        return _middle_root(aor, verb.dictionary, mood, person)
    if cls is None:
        return ""
    stem = _stripped(aor, cls)
    if mood != "IND":
        # εἶδον has its own unaugmented stem
        if cls == THEMATIC and aor == "εἶδον":
            stem = "ἴδ"
        else:
            stem = remove_augment(stem, verb.dictionary)
    if cls == WEAK:
        return _middle_weak(stem, mood, person)
    return _middle_thematic(aor, stem, mood, person)


# --------------------------------------------------------------------------
# Passive voice

_PASSIVE_ENDINGS = {
    "SUB": ("ῶ", "ῇς", "ῇ", "ῶμεν", "ῆτε", "ῶσι"),
    "OPT": ("είην", "είης", "είη", "εῖμεν", "εῖτε", "εῖεν"),
    "PART": ("είς", "εῖσα", "έν"),
}


def _passive(verb, mood, person):
    aor = verb.parts[5]
    # IND, SUB and OPT insist on a printed -ην; the others just drop two letters.
    if mood in ("IND", "SUB", "OPT") and not aor.endswith("ην"):
        return ""
    if mood == "IND":
        ending = pick(("ην", "ης", "η", "ημεν", "ητε", "ησαν"), person, None)
        return "" if ending is None else aor[:-2] + ending
    stem = remove_augment(aor[:-2], verb.dictionary)
    if mood == "IMP":
        ending = pick(("ητι", "ητε"), person, None)
        return "" if ending is None else acute_ult(stem) + ending
    if mood == "INF":
        return cleared(stem) + "ῆναι"
    ending = pick(_PASSIVE_ENDINGS.get(mood, ()), person, None)
    return "" if ending is None else cleared(stem) + ending


def form(verb, voice, mood, person):
    if voice == "MID":
        return _middle(verb, mood, person)
    return _passive(verb, mood, person)
