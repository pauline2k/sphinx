"""Stem analysis shared by the middle/passive present and imperfect blocks."""
from typing import Optional

from .orthography import Syllables

# Contract-verb classes, keyed by the accented vowel before -ω / -ομαι.
CONTRACT_VOWELS = ("ά", "έ", "ό")


def contract_stem(dictionary: str, vowel: str) -> Optional[str]:
    """Stem of a contract verb in -<vowel>ω or -<vowel>ομαι, else None."""
    if dictionary.endswith(vowel + "ω"):
        return dictionary[:-2]
    if dictionary.endswith(vowel + "ομαι"):
        return dictionary[:-5]
    return None


def contract_class(dictionary: str) -> tuple:
    """(vowel, stem) of an -άω/-έω/-όω verb (or its deponent -ομαι form);
    (None, "") for any other verb."""
    for vowel in CONTRACT_VOWELS:
        stem = contract_stem(dictionary, vowel)
        if stem is not None:
            return vowel, stem
    return None, ""


def drop_bytes(text: str, count: int) -> str:
    """Remove the last ``count`` UTF-8 bytes (what PHP's substr did).

    Only matters for irregular verbs such as εἰμί whose accented letters are
    three bytes long; a letter cut in half leaves a stray byte, kept as a surrogate.
    """
    return text.encode("utf-8")[:-count].decode("utf-8", "surrogateescape")


def is_mi_verb(dictionary: str, deponent_too: bool = False) -> bool:
    """-μι verbs and -μαι verbs such as κεῖμαι.

    Ordinary deponents in -ομαι also end in -μαι; most moods exclude them,
    but the participle (``deponent_too``) does not.
    """
    if dictionary.endswith("μι"):
        return True
    return dictionary.endswith("μαι") and (deponent_too or not dictionary.endswith("ομαι"))


def mi_stem(dictionary: str, upsilon: bool = True) -> tuple:
    """(stem, letter) for a -μι / -μαι verb.

    ``letter`` is the character before -μι (η, ω, υ ...), or "μ" for a -μαι
    verb; the legacy code tested exactly that letter.  The stem loses three
    letters (-ημι, -μαι) and regains the short vowel of the class.
    """
    stem = drop_bytes(dictionary, 6)
    letter = dictionary[-3:-2]
    if letter == "η":
        stem += "α" if dictionary in ("ἵστημι", "πίμπρημι") else "ε"
    elif letter == "ω":
        stem += "ο"
    elif letter == "υ" and upsilon:
        stem += "υ"
    return stem, letter


def thematic_stem(dictionary: str) -> str:
    """Stem of a plain -ω or deponent -ομαι verb."""
    return dictionary[:-1] if dictionary.endswith("ω") else drop_bytes(dictionary, 8)


def contract_ending(syl: Syllables, bare: str, ending: str, bare_count: int = 0) -> str:
    """Ending of a contract verb: ``bare`` when the stem has ``bare_count``
    syllables (no vowel of its own to absorb the contraction), else ``ending``."""
    return bare if len(syl) == bare_count else ending


