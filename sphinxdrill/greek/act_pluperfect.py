"""Active pluperfect (all moods give the indicative form, as in the legacy code)."""
from .common import PERFECTS_WITH_AUGMENT, pick
from .orthography import acute_ult, add_augment

_ENDINGS = ("η", "ης", "ει", "εμεν", "ετε", "εσαν")


def form(verb, mood, person):
    perfect = verb.parts[3]
    ending = pick(_ENDINGS, person)
    if not ending:
        return ""
    stem = perfect[:-1]
    if perfect not in PERFECTS_WITH_AUGMENT:
        stem = add_augment(stem)
    return acute_ult(stem) + ending
