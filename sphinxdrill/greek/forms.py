"""Entry point for Greek verb forms: ``verb_form``.

The legacy return_verb_form() was one 5,000-line function.  Here the outer
if-chain lives in verb_form() and each (voice, tense) block is a module with a
``form(verb, voice, mood, person)`` function (``form(verb, mood, person)`` for
active-voice modules).  A block returns "" when the verb has no such form.
"""
from importlib import import_module

from .verbs import MISSING, Verb

NOT_VALID = "not a valid form"

# Voices, tenses and moods are the legacy codes: ACT/MID/PASS,
# PRES/IMP/FUT/AOR/PER/PLU, IND/IMP/SUB/OPT/INF/PART.  ``person`` is 0-5
# (1st-3rd singular, 1st-3rd plural) except: imperatives use 0-1 (2nd sing., 2nd
# plur.), participles 0-2 (masc., fem., neut. nominative singular), and
# infinitives ignore it.


def _block(name):
    return import_module(f".{name}", __package__)


def _ends_in_mai(s: str) -> bool:
    return s.endswith("μαι")


def verb_form(voice: str, tense: str, mood: str, person: int, verb: Verb) -> str:
    p = verb.parts
    form = ""
    if voice == "ACT":
        if tense == "PRES" and not _ends_in_mai(p[0]):
            form = _block("act_present").form(verb, mood, person)
        elif tense == "IMP" and not _ends_in_mai(p[0]):
            form = _block("act_imperfect").form(verb, mood, person)
        elif tense == "FUT" and not _ends_in_mai(p[1]) and p[1] != MISSING:
            form = _block("act_future").form(verb, mood, person)
        elif tense == "AOR" and p[2] != MISSING:
            form = _block("act_aorist").form(verb, mood, person)
        elif tense == "PER" and p[3] != MISSING:
            form = _block("act_perfect").form(verb, mood, person)
        elif tense == "PLU" and p[3] != MISSING:
            form = _block("act_pluperfect").form(verb, mood, person)
    else:
        middle = voice == "MID"
        deponent_ok = not _ends_in_mai(p[0]) or middle
        if tense == "PRES" and deponent_ok:
            form = _block("mp_present").form(verb, voice, mood, person)
        elif tense == "IMP" and deponent_ok:
            form = _block("mp_imperfect").form(verb, voice, mood, person)
        elif tense == "FUT" and (middle or p[5] != MISSING):
            form = _block("mp_future").form(verb, voice, mood, person)
        elif tense == "AOR" and (middle or p[5] != MISSING):
            form = _block("mp_aorist").form(verb, voice, mood, person)
        elif tense == "PER" and p[4] != MISSING and deponent_ok:
            form = _block("mp_perfect").form(verb, voice, mood, person)
        elif tense == "PLU" and p[4] != MISSING and deponent_ok:
            form = _block("mp_pluperfect").form(verb, voice, mood, person)
    if any("\udc80" <= c <= "\udcff" for c in form):
        # Legacy code cut multi-byte letters in half for a few nonsensical
        # combinations (e.g. middle forms of εἶμι); there is no form to show.
        return NOT_VALID
    return form or NOT_VALID
