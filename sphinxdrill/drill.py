"""Drill logic: which question to ask, and whether an answer is right.

Pure Python, no HTML.  A *question* is a verb form picked at random from the
verbs and the voices/tenses/moods the user ticked.  The legacy code encoded the
choice of tense and mood as an index 0..22 (Greek) or 0..16 (Latin); the same
indices are used here so the rules read like the legacy ones.
"""
import random
from dataclasses import dataclass
from typing import Optional

from .greek.forms import NOT_VALID as GREEK_NOT_VALID, verb_form as greek_form
from .greek.verbs import MISSING
from .latin.forms import NOT_VALID as LATIN_NOT_VALID, verb_form as latin_form

IRREGULAR_GREEK = ("εἰμί", "εἶμι", "οἶδα", "φημί")
MAX_ATTEMPTS = 30


@dataclass(frozen=True)
class Settings:
    """What the user ticked in the right-hand menu."""
    verbs: frozenset      # verb class codes ("W0", "W1", ..., or "1", "2", "34", ..., "IRR")
    tenses: frozenset     # "PRE" "IMP" "FUT" "AOR" "PER" "PLU" "FPER"
    voices: frozenset     # "0" active, "1" middle, "2" passive (Latin: "0", "1")
    moods: frozenset      # "IND" "IMP" "SUB" "OPT" "INF" "GER" "PAR"


@dataclass(frozen=True)
class Question:
    verb: object          # greek.verbs.Verb or latin.verbs.Verb
    voice: str
    tense: str
    mood: str
    person: int
    form: str             # the form shown to the user


# ---------------------------------------------------------------- Greek

_GREEK_CLASS_CODES = {"W0": 0, "W1": 1, "W2": 2, "OMAI": 3, "MI": 4, "IRR": 5}
_GREEK_VOICES = ("ACT", "MID", "PASS")
_GREEK_MOOD_FLAGS = {"IND": 6, "IMP": 7, "SUB": 8, "OPT": 9, "INF": 10, "PAR": 11}
_GREEK_TENSE_FLAGS = {"PRE": 0, "IMP": 1, "FUT": 2, "AOR": 3, "PER": 4, "PLU": 5}

# Index -> (tense, mood).  The 23 selectable kinds of form.
GREEK_KINDS = (
    [("PRES", m) for m in ("IND", "IMP", "SUB", "OPT", "INF", "PART")]
    + [("IMP", "IND")]
    + [("FUT", m) for m in ("IND", "OPT", "INF", "PART")]
    + [("AOR", m) for m in ("IND", "IMP", "SUB", "OPT", "INF", "PART")]
    + [("PER", m) for m in ("IND", "SUB", "OPT", "INF", "PART")]
    + [("PLU", "IND")]
)
# The tense/mood rows excluded by each tense or mood checkbox.
_GREEK_BY_TENSE = {0: range(0, 6), 1: [6], 2: range(7, 11), 3: range(11, 17),
                   4: range(17, 22), 5: [22]}
_GREEK_BY_MOOD = {6: (0, 6, 7, 11, 17, 22), 7: (1, 12), 8: (2, 13, 18), 9: (3, 8, 14, 19),
                  10: (4, 9, 15, 20), 11: (5, 10, 16, 21)}


def _greek_licit(verb, voice_index, settings):
    """Indices of the kinds of form that exist for this verb and are ticked."""
    p = verb.parts
    licit = [True] * 23

    def forbid(*indices):
        for i in indices:
            licit[i] = False

    if p[0].endswith("μαι"):
        if voice_index == 0 and p[3] != MISSING:
            forbid(*range(0, 17))
        elif voice_index == 2 and p[5] != MISSING:
            forbid(*range(0, 7), *range(17, 23))
        else:
            voice_index = 1
    if voice_index == 0:
        if p[1].endswith("μαι") or p[1] == MISSING:
            forbid(7, 8, 9, 10)
        if p[2] == MISSING or p[2].endswith("μην"):
            forbid(*range(11, 17))
        if p[3] == MISSING:
            forbid(*range(17, 23))
    elif voice_index == 1:
        forbid(18, 19)
        if p[1] == MISSING:
            forbid(7, 8, 9, 10)
        if p[2] == MISSING:
            forbid(*range(11, 17))
        if p[4] == MISSING:
            forbid(17, 20, 21, 22)
    else:
        forbid(18, 19)
        if p[5] == MISSING:
            forbid(*range(7, 17))
        if p[4] == MISSING:
            forbid(17, 20, 21, 22)

    ticked_tenses = {_GREEK_TENSE_FLAGS[t] for t in settings.tenses if t in _GREEK_TENSE_FLAGS}
    for flag, indices in _GREEK_BY_TENSE.items():
        if flag not in ticked_tenses:
            forbid(*indices)
    ticked_moods = {_GREEK_MOOD_FLAGS[m] for m in settings.moods if m in _GREEK_MOOD_FLAGS}
    for flag, indices in _GREEK_BY_MOOD.items():
        if flag not in ticked_moods:
            forbid(*indices)
    return voice_index, [i for i, ok in enumerate(licit) if ok]


def greek_question(verbs, settings: Settings, rng: random.Random) -> Optional[Question]:
    """Pick a random Greek form, or None if the settings allow none."""
    classes = {_GREEK_CLASS_CODES[v] for v in settings.verbs if v in _GREEK_CLASS_CODES}
    pool = [v for v in verbs if v.klass in classes]
    voices = [int(v) for v in sorted(settings.voices) if v in ("0", "1", "2")]
    for _ in range(MAX_ATTEMPTS):
        if not pool:
            return None
        verb = rng.choice(pool)
        if verb.dictionary in IRREGULAR_GREEK:
            voice_index = 0
        elif voices:
            voice_index = rng.choice(voices)
        else:
            return None
        voice_index, indices = _greek_licit(verb, voice_index, settings)
        if not indices:
            continue
        tense, mood = GREEK_KINDS[rng.choice(indices)]
        if mood == "PART":
            person = rng.randint(0, 2)
        elif mood == "IMP":
            person = rng.randint(0, 1)
        else:
            person = rng.randint(0, 5)
        voice = _GREEK_VOICES[voice_index]
        form = greek_form(voice, tense, mood, person, verb)
        if form != GREEK_NOT_VALID:
            return Question(verb, voice, tense, mood, person, form)
    return None


def greek_answer(verbs, dictionary_form: str, voice: str, tense: str, mood: str, person: str):
    """The form the user's answer describes.  ``person`` is the raw menu value:
    for imperatives the menu offers 2nd sg./pl. as 1 and 4."""
    verb = next(v for v in verbs if v.dictionary == dictionary_form)
    if mood == "IMP":
        person = {"1": 0, "4": 1}.get(person, 0)
    return verb, greek_form(voice, tense, mood, int(person), verb)


# ---------------------------------------------------------------- Latin

_LATIN_CLASS_CODES = {"34": 0, "1": 1, "2": 2, "3": 3, "4": 4, "IRR": 5}
_LATIN_TENSE_FLAGS = {"PRE": 0, "IMP": 1, "FUT": 2, "PER": 3, "PLU": 4, "FPER": 5}
_LATIN_MOOD_FLAGS = {"IND": 6, "IMP": 7, "SUB": 8, "INF": 9, "GER": 10, "PAR": 11}

LATIN_KINDS = [
    ("PRES", "IND"), ("PRES", "IMP"), ("PRES", "SUB"), ("PRES", "INF"), ("PRES", "PART"),
    ("PRES", "GER"), ("IMP", "IND"), ("IMP", "SUB"), ("FUT", "IND"), ("FUT", "PART"),
    ("PER", "IND"), ("PER", "SUB"), ("PER", "INF"), ("PER", "PART"), ("FPER", "IND"),
    ("PLU", "IND"), ("PLU", "SUB"),
]
_LATIN_BY_TENSE = {0: range(0, 6), 1: (6, 7), 2: (8, 9), 3: range(10, 14), 4: (15, 16), 5: (14,)}
_LATIN_BY_MOOD = {6: (0, 6, 8, 10, 14, 15), 7: (1,), 8: (2, 7, 11, 16), 9: (3, 12),
                  10: (5,), 11: (4, 9, 13)}


def _latin_voice(verb, settings, rng):
    p = verb.parts
    if verb.klass == 5 and p[0] != "fero":
        return "ACT"
    if verb.is_deponent:
        return "PASS"
    wanted = [v for v in ("0", "1") if v in settings.voices]
    if not wanted:
        return None
    return "ACT" if rng.choice(wanted) == "0" else "PASS"


def _latin_licit(verb, voice, settings):
    p = verb.parts
    licit = [True] * 17

    def forbid(*indices):
        for i in indices:
            licit[i] = False

    if voice == "ACT":
        forbid(13)
        if p[0] == "sum":
            forbid(4, 5)
        elif p[0] == "possum":
            forbid(1, 9, 5)
        elif p[2] == MISSING:
            forbid(10, 11, 12, 14, 15, 16)
    else:
        forbid(4, 9, 10, 11, 12, 14, 15, 16)
        if p[2] == MISSING:
            forbid(0, 1, 2, 3, 5, 6, 7, 8)
    if p[1] == MISSING:
        forbid(0, 1, 2, 3, 5, 6, 7, 8)
    if p[3] == MISSING:
        forbid(9, 13)
    ticked_tenses = {_LATIN_TENSE_FLAGS[t] for t in settings.tenses if t in _LATIN_TENSE_FLAGS}
    for flag, indices in _LATIN_BY_TENSE.items():
        if flag not in ticked_tenses:
            forbid(*indices)
    ticked_moods = {_LATIN_MOOD_FLAGS[m] for m in settings.moods if m in _LATIN_MOOD_FLAGS}
    for flag, indices in _LATIN_BY_MOOD.items():
        if flag not in ticked_moods:
            forbid(*indices)
    return [i for i, ok in enumerate(licit) if ok]


def latin_question(verbs, settings: Settings, rng: random.Random) -> Optional[Question]:
    classes = {_LATIN_CLASS_CODES[v] for v in settings.verbs if v in _LATIN_CLASS_CODES}
    pool = [v for v in verbs if v.klass in classes]
    for _ in range(MAX_ATTEMPTS):
        if not pool:
            return None
        verb = rng.choice(pool)
        voice = _latin_voice(verb, settings, rng)
        if voice is None:
            return None
        indices = _latin_licit(verb, voice, settings)
        if not indices:
            continue
        tense, mood = LATIN_KINDS[rng.choice(indices)]
        person = (rng.randint(0, 17) if mood in ("PART", "GER")
                  else rng.randint(0, 1) if mood == "IMP" else rng.randint(0, 5))
        form = latin_form(voice, tense, mood, person, verb)
        if form != LATIN_NOT_VALID:
            return Question(verb, voice, tense, mood, person, form)
    return None


def latin_answer(verbs, dictionary_form: str, voice: str, tense: str, mood: str, person: str):
    verb = next(v for v in verbs if v.dictionary == dictionary_form)
    if mood == "IMP":
        person = {"1": 0, "4": 1}.get(person, 0)
    return verb, latin_form(voice, tense, mood, int(person), verb)
