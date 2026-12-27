"""Greek middle/passive voice, imperfect tense (legacy IMP block, non-ACT voices).

The legacy block never looked at the mood: every mood gets the indicative forms.
"""
from .common import pick
from .mp_pres_imperf_stems import (
    contract_class, is_mi_verb, mi_stem, contract_ending, thematic_stem)
from .orthography import (
    accent_clear, acute_penult_stem, acute_ult_stem, add_augment, scan_syllables)

# Contract endings.  A pair is (ending when the augmented stem has a single
# syllable, ending otherwise).
_CONTRACT = {
    "ά": ("ώμην", "ῶ", "ᾶτο", "ώμεθα", "ᾶσθε", "ῶντο"),
    "έ": (("εόμην", "ούμην"), ("έου", "οῦ"), "εῖτο", ("εόμεθα", "ούμεθα"),
          "εῖσθε", ("έοντο", "οῦντο")),
    "ό": ("ούμην", "οῦ", "οῦτο", "ούμεθα", "οῦσθε", "οῦντο"),
}
_THEMATIC = ("όμην", "ου", "ετο", "όμεθα", "εσθε", "οντο")
_MI = ("μην", "σο", "το", "μεθα", "σθε", "ντο")
_ONE_SYLLABLE = 1


def _contract(vowel, stem, person):
    ending = pick(_CONTRACT[vowel], person, None)
    if ending is None:
        return ""
    stem = add_augment(stem)
    syl = scan_syllables(stem)
    if isinstance(ending, tuple):
        ending = contract_ending(syl, *ending, bare_count=_ONE_SYLLABLE)
    return accent_clear(stem, syl) + ending


def _mi(d, person):
    ending = pick(_MI, person, None)
    if ending is None:
        return ""
    stem = add_augment(mi_stem(d)[0])
    syl = scan_syllables(stem)
    # 1st persons accent the stem's last syllable, the others its penult.
    accent = acute_ult_stem if person in (0, 3) else acute_penult_stem
    return accent(stem, syl) + ending


def _thematic(d, person):
    ending = pick(_THEMATIC, person, None)
    if ending is None:
        return ""
    stem = add_augment(thematic_stem(d))
    syl = scan_syllables(stem)
    if person in (0, 3):
        return accent_clear(stem, syl) + ending
    return acute_ult_stem(stem, syl) + ending


def form(verb, voice, mood, person):
    d = verb.dictionary
    vowel, stem = contract_class(d)
    if vowel:
        return _contract(vowel, stem, person)
    if is_mi_verb(d):
        return _mi(d, person)
    return _thematic(d, person)
