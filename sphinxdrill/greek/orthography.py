"""Low-level Greek orthography: vowels, syllables, accents and augments.

Everything here works on ordinary Python ``str`` values holding precomposed
Unicode (the same code points the principal-parts data files use).  Nothing is
ever normalised: U+1F71 (oxia) and U+03AC (tonos) are different characters and
the drill's output must keep whichever one the rules produce.

Accent codes used throughout (same as the legacy code):
    accent: -1 none, 1 acute, 2 circumflex      (0 = "leave as it is")
    breath: -1 none, 1 rough, 2 smooth          (0 = "leave as it is")
    iota:   -1 no iota subscript, 1 subscript   (0 = "leave as it is")
"""

from typing import NamedTuple, Optional

from ._accent_data import COMPOSE, DECOMPOSE

CONSONANTS = frozenset("βγδζθκλμνξπρστφχψ")
UNMARKED_VOWELS = frozenset("αεηιουω")
ROUGH_RHO = "ῥ"

NONE, ACUTE, CIRCUMFLEX = -1, 1, 2
KEEP = 0


def is_consonant(letter: str) -> bool:
    return letter in CONSONANTS


def is_unmarked_vowel(letter: str) -> bool:
    return letter in UNMARKED_VOWELS


def accent_change(vowel: str, accent: int, breath: int, iota: int) -> str:
    """Re-accent a single vowel.

    A parameter of 0 keeps the vowel's current accent / breathing / subscript.
    Returns "" when no such vowel exists (the legacy code returned null).
    """
    parts = DECOMPOSE.get(vowel)
    if parts is None:
        return ""
    base, cur_accent, cur_breath, cur_iota = parts
    if accent == KEEP:
        accent = cur_accent
    if breath == KEEP:
        breath = cur_breath
    if cur_iota is None:
        # ε ι ο υ cannot carry an iota subscript.
        iota = NONE
    elif iota == KEEP:
        iota = cur_iota
    elif iota != NONE:
        iota = 1  # any other value means "add the subscript"
    return COMPOSE.get((base, accent, breath, iota), "")


class Syllable(NamedTuple):
    vowel: str          # the vowel or diphthong, as written
    pos: int            # index of its first character in the scanned word
    long: Optional[int]  # 1 if long by nature (η, ω, ᾳ, diphthongs), else 0
    accent: Optional[int]  # accent it currently carries: 0 none, 1 acute, 2 circumflex


# What the legacy code effectively saw when a word had fewer syllables than a
# rule expected: an empty vowel at offset 0.
_MISSING = Syllable("", 0, None, None)


class Syllables:
    """The syllables of a word, indexed from the end: ``ult`` is the last one."""

    def __init__(self, in_order: list[Syllable]):
        self._rev = list(reversed(in_order))

    def __len__(self) -> int:
        return len(self._rev)

    @property
    def ult(self) -> Syllable:
        return self._rev[0] if len(self._rev) > 0 else _MISSING

    @property
    def penult(self) -> Syllable:
        return self._rev[1] if len(self._rev) > 1 else _MISSING


_ACCENT_CLASS = {NONE: 0, ACUTE: 1, CIRCUMFLEX: 2}


def _accent_class(vowel: str) -> Optional[int]:
    """0 / 1 / 2 for an unaccented / acute / circumflex vowel, None if unknown."""
    parts = DECOMPOSE.get(vowel)
    return _ACCENT_CLASS.get(parts[1]) if parts else None


def scan_syllables(word: str) -> Syllables:
    """Split a word into vowel nuclei, recording length and current accent."""
    found: list[list] = []   # mutable [vowel, pos, long, accent]
    diphthong_watch = False
    i = 0
    while i < len(word):
        ch = word[i]
        if is_consonant(ch) or ch == ROUGH_RHO:
            diphthong_watch = False
            i += 1
            continue
        stripped = accent_change(ch, NONE, NONE, NONE)
        if stripped in ("ι", "υ") and diphthong_watch:
            last = found[-1]
            last[0] += ch
            last[2] = 1
            last[3] = _accent_class(accent_change(ch, KEEP, NONE, NONE))
            diphthong_watch = False
        elif ch in "αεηου":
            diphthong_watch = True
            found.append([ch, i, 1 if ch == "η" else 0, 0])
        else:
            long_ = 1 if (stripped in ("η", "ω")
                          or accent_change(ch, NONE, NONE, KEEP) == "ᾳ") else 0
            accent = _accent_class(accent_change(ch, KEEP, NONE, NONE))
            found.append([ch, i, long_, accent])
            diphthong_watch = False
        i += 1
    return Syllables([Syllable(*f) for f in found])


def _accent_vowel(vowel: str, accent: int) -> str:
    """Put ``accent`` on the vowel (on its second letter, for a diphthong)."""
    if len(vowel) > 1:
        return vowel[0] + accent_change(vowel[-1], accent, KEEP, KEEP)
    return accent_change(vowel, accent, KEEP, KEEP)


def restress(stem: str, syl: Syllables, penult_accent: int, ult_accent: int) -> str:
    """Rebuild ``stem`` with the given accents on its last two syllables.

    The other syllables are copied unchanged, and any accent they already
    carried is kept.
    """
    penult, ult = syl.penult, syl.ult
    out = stem[:penult.pos]
    out += _accent_vowel(penult.vowel, penult_accent)
    out += stem[penult.pos + len(penult.vowel):ult.pos]
    out += _accent_vowel(ult.vowel, ult_accent)
    out += stem[ult.pos + len(ult.vowel):]
    return out


def accent_clear(stem: str, syl: Syllables) -> str:
    return restress(stem, syl, NONE, NONE)


def acute_ult_stem(stem: str, syl: Syllables) -> str:
    return restress(stem, syl, NONE, ACUTE)


def acute_penult_stem(stem: str, syl: Syllables) -> str:
    return restress(stem, syl, ACUTE, NONE)


_ALWAYS_CIRCUMFLEX_STEMS = ("λύ", "λύσ", "λυ", "λυσ")


def circumflex_stem_if_long(stem: str, syl: Syllables) -> str:
    """Penult unaccented; ult circumflex if long by nature, else acute."""
    long_ult = syl.ult.long == 1 or stem in _ALWAYS_CIRCUMFLEX_STEMS
    return restress(stem, syl, NONE, CIRCUMFLEX if long_ult else ACUTE)


# One-argument versions for the common case where the accent rule applies to
# the same stem that is scanned.

def cleared(stem: str) -> str:
    return accent_clear(stem, scan_syllables(stem))


def acute_ult(stem: str) -> str:
    return acute_ult_stem(stem, scan_syllables(stem))


def acute_penult(stem: str) -> str:
    return acute_penult_stem(stem, scan_syllables(stem))


def circumflex_if_long(stem: str) -> str:
    return circumflex_stem_if_long(stem, scan_syllables(stem))


def recessive(stem: str) -> str:
    """Accent for a stem followed by an unaccented ending: the circumflex rule
    for a monosyllable, otherwise an acute on the penultimate syllable."""
    syl = scan_syllables(stem)
    if len(syl) < 2:
        return circumflex_stem_if_long(stem, syl)
    return acute_penult_stem(stem, syl)


# --------------------------------------------------------------------------
# Augment

_DIPHTHONG_AUGMENT = {
    "αἰ": "ᾐ", "εἰ": "ᾐ",
    "αἱ": "ᾑ", "εἱ": "ᾑ",
    "αὐ": "ηὐ", "εὐ": "ηὐ",
    "αὑ": "ηὑ", "εὑ": "ηὑ",
    "οἰ": "ᾠ", "οἱ": "ᾡ",
}
_VOWEL_AUGMENT = {"ᾁ": "ᾑ", "ᾀ": "ᾐ", "ὁ": "ὡ", "ὀ": "ὠ"}


def add_augment(stem: str) -> str:
    first = stem[:1]
    if is_consonant(first):
        return "ἐ" + stem
    if first == ROUGH_RHO:
        return "ἐρρ" + stem[1:]
    if is_unmarked_vowel(first):
        # a diphthong such as αἰ, εὐ, οἱ
        diphthong = first + accent_change(stem[1:2], NONE, KEEP, KEEP)
        return _DIPHTHONG_AUGMENT.get(diphthong, diphthong) + stem[2:]
    vowel = accent_change(first, NONE, KEEP, KEEP)
    if vowel in ("ἀ", "ἐ"):
        if stem.startswith("ἀνα"):
            return "ἀνη" + stem[3:]
        if stem[1:] == "χ" or stem == "ἐ" or stem == "ἕλκ":
            augment = "εἰ"
        else:
            augment = "ἠ"
    elif vowel in ("ἁ", "ἑ"):
        augment = "εἱ" if (stem[1:] == "π" or stem == "ἕλκ") else "ἡ"
    else:
        augment = _VOWEL_AUGMENT.get(vowel, vowel)
    return augment + stem[1:]


def remove_augment(stem: str, dictionary_form: str) -> str:
    """Undo the augment of a past-tense stem.

    ``dictionary_form`` (the verb's first principal part) disambiguates η and ᾐ,
    which could come from α or ε.
    """
    first = stem[:1]
    starts_alpha = dictionary_form[:1] == "α"
    dict_first = accent_change(dictionary_form[:1], NONE, NONE, NONE)

    if accent_change(first, NONE, KEEP, NONE) == "ἐ":
        rest = stem[1:]
        if is_consonant(rest[:1]):
            if rest[:2] == "ρρ":
                return ROUGH_RHO + rest[2:]
            return rest
        return accent_change(rest[:1], KEEP, 2, KEEP) + rest[1:]

    if is_unmarked_vowel(first):
        diphthong = first + accent_change(stem[1:2], NONE, KEEP, KEEP)
        if diphthong == "εἰ":
            if stem.startswith("εἶπ"):
                return stem
            plain = "ἐ"
        elif diphthong == "εἱ":
            plain = "ἑ"
        elif diphthong == "ηὐ":
            plain = "αὐ" if starts_alpha else "εὐ"
        elif diphthong == "ηὑ":
            plain = "αὑ" if starts_alpha else "εὑ"
        else:
            plain = ""
        return plain + stem[2:]

    vowel = accent_change(first, NONE, KEEP, KEEP)
    if vowel == "ἠ":
        plain = "ἀ" if (dict_first == "α" or starts_alpha) else "ἐ"
    elif vowel == "ἡ":
        plain = "ἁ" if (dict_first == "α" or starts_alpha) else "ἑ"
    elif vowel == "ᾑ":
        if starts_alpha:
            plain = "αἱ"
        elif accent_change(dictionary_form[:1], NONE, NONE, KEEP) == "ᾳ":
            plain = "ᾁ"
        else:
            plain = "εἱ"
    elif vowel == "ᾐ":
        if starts_alpha:
            plain = "αἰ"
        elif dictionary_form[:1] == "ε":
            plain = "εἰ"
        else:
            plain = "ᾀ"
    elif vowel == "ὡ":
        plain = "ὁ"
    elif vowel == "ὠ":
        plain = "ὀ"
    elif vowel == "ᾠ":
        plain = "οἰ"
    elif vowel == "ᾡ":
        plain = "οἱ"
    elif vowel == "ἀ":
        if stem.startswith("ἀνή"):
            return "ἀνά" + stem[3:]
        if stem.startswith("ἀνη"):
            return "ἀνα" + stem[3:]
        plain = vowel
    else:
        plain = vowel
    return plain + stem[1:]
