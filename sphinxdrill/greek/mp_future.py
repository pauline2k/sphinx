"""Middle/passive future (legacy block: sphinx.php 3530-4017).

Middle: built from the future principal part (-ω / -ομαι, with the contracted
-έω/-έομαι/-οῦμαι and -άω types).  Passive: built from the aorist passive stem.
Only IND, OPT, INF and PART exist; imperative and subjunctive give "".
"""
from .orthography import accent_clear, remove_augment, scan_syllables

# Endings after the (accent-cleared) stem of a contracted future.  Each entry
# is (endings if the stem has no syllable, endings otherwise).
_CONTRACT_E = {
    "IND": (("έομαι", "εῖ", "εῖται", "εόμεθα", "εῖσθε", "έονται"),
            ("οῦμαι", "εῖ", "εῖται", "οῦμεθα", "εῖσθε", "οῦνται")),
    "OPT": (("έοιμην", "έοιο", "έοιτο", "εοίμεθα", "έοισθε", "έοιντο"),
            ("οίμην", "οῖο", "οῖτο", "οίμεθα", "οῖσθε", "οῖντο")),
}
_CONTRACT_A = {
    "IND": (("άομαι", "ᾷ", "ᾶται", "αόμεθα", "ᾶσθε", "άονται"),
            ("ῶμαι", "ᾷ", "ᾶται", "ώμεθα", "ᾶσθε", "ῶνται")),
    "OPT": (("αοίμην", "άοιο", "άοιτο", "αοίμεθα", "άοισθε", "άοιντο"),
            ("ῴμην", "ῷο", "ῷτο", "ῴμεθα", "ῷσθε", "ῷντο")),
}
# Uncontracted endings.  The persons in _PLAIN_CLEARED have the stem's accent
# cleared; the others append to the stem as it stands.
_PLAIN = {
    "IND": ("ομαι", "ει", "εται", "όμεθα", "εσθε", "ονται"),
    "OPT": ("οίμην", "οιο", "οιτο", "οίμεθα", "οισθε", "οιντο"),
}
_PLAIN_CLEARED = {"IND": (3,), "OPT": (0, 3)}
_PASSIVE = {
    "IND": ("ήσομαι", "ήσει", "ήσεται", "ησόμεθα", "ήσεσθε", "ήσονται"),
    "OPT": ("ησοίμην", "ήσοιο", "ήσοιτο", "ησοίμεθα", "ήσοισθε", "ήσοιντο"),
}
_PARTICIPLE = {
    "contract_e": ("ούμενος", "ουμένη", "ούμενον"),
    "contract_a": ("ώμενος", "ωμένη", "ώμενον"),
    "plain": ("όμενος", "ομένη", "όμενον"),
    "passive": ("ησόμενος", "ησομένη", "ησόμενον"),
}


def _strip_ending(future: str):
    """Return (stem, kind) for a middle future, or None if not -ω/-μαι."""
    if future.endswith("έω"):
        return future[:-2], "contract_e"
    if future.endswith("άω"):
        return future[:-2], "contract_a"
    if future.endswith(("έομαι", "οῦμαι")):
        return future[:-5], "contract_e"
    if future.endswith("ω"):
        return future[:-1], "plain"
    if future.endswith("μαι"):
        return future[:-4], "plain"     # -ομαι
    return None


def _middle_finite(verb, mood, person):
    future = verb.parts[1]
    if not future.endswith(("ω", "μαι")):
        return ""
    stem, kind = _strip_ending(future)
    syl = scan_syllables(stem)
    if kind == "contract_e" or kind == "contract_a":
        table = (_CONTRACT_E if kind == "contract_e" else _CONTRACT_A)[mood]
        endings = table[0 if len(syl) == 0 else 1]
        return accent_clear(stem, syl) + endings[person]
    ending = _PLAIN[mood][person]
    if person in _PLAIN_CLEARED[mood]:
        return accent_clear(stem, syl) + ending
    if mood == "IND" and person == 2 and future == "ἔσομαι":
        ending = "ται"
    return stem + ending


def _middle_nonfinite(verb, mood, person):
    future = verb.parts[1]
    if not future.endswith(("ω", "ομαι")):
        return ""
    stem, kind = _strip_ending(future)
    if kind == "contract_e" and future.endswith("οῦμαι"):
        return ""   # the legacy code cut these in the middle of a letter
    syl = scan_syllables(stem)
    if mood == "INF":
        if kind == "contract_e":
            return accent_clear(stem, syl) + "εῖσθαι"
        if kind == "contract_a":
            return accent_clear(stem, syl) + "ᾶσθαι"
        return stem + "εσθαι"
    if person > 2:
        return ""
    if kind == "contract_e" and person == 0 and len(syl) == 0:
        stem += "ε"
        syl = scan_syllables(stem)
    return accent_clear(stem, syl) + _PARTICIPLE[kind][person]


def _passive(verb, mood, person):
    aorist = verb.parts[5]
    if mood in ("IND", "OPT") and not aorist.endswith("ην"):
        return ""
    stem = remove_augment(aorist[:-2], verb.dictionary)
    syl = scan_syllables(stem)
    if mood in ("IND", "OPT"):
        return accent_clear(stem, syl) + _PASSIVE[mood][person]
    if mood == "INF":
        return accent_clear(stem, syl) + "ήσεσθαι"
    if person > 2:
        return ""
    return accent_clear(stem, syl) + _PARTICIPLE["passive"][person]


def form(verb, voice, mood, person):
    if mood not in ("IND", "OPT", "INF", "PART"):
        return ""
    if voice == "PASS":
        return _passive(verb, mood, person)
    if mood in ("IND", "OPT"):
        return _middle_finite(verb, mood, person)
    return _middle_nonfinite(verb, mood, person)
