"""Active future: indicative, optative, infinitive and participle only."""
from .common import pick
from .orthography import accent_clear, scan_syllables

_THEMATIC = {
    "IND": ("ω", "εις", "ει", "ομεν", "ετε", "ουσι"),
    "OPT": ("οιμι", "οις", "οι", "οιμεν", "οιτε", "οιεν"),
}


def _contract_forms(mood, alpha):
    """Endings after the cleared stem; the second element is used when the stem
    has no vowel (so the contraction vowel carries its own accent)."""
    if mood == "IND":
        if alpha:
            return (("ῶ", "ᾷς", "ᾷ", "ῶμεν", "ᾶτε", "ῶσι"),
                    {0: "ῶ", 3: "άομεν", 5: "άουσι"})
        return (("ῶ", "εῖς", "εῖ", "οῦμεν", "εῖτε", "οῦσι"),
                {0: "έω", 3: "έομεν", 5: "έουσι"})
    if mood == "OPT":
        if alpha:
            return (("ῷμι", "ῷς", "ῷ", "ῷμεν", "ῷτε", "ῷεν"),
                    {0: "άοιμι", 3: "άοιμεν", 5: "άοιεν"})
        return (("οῖμι", "οῖς", "οῖ", "οῖμεν", "οῖτε", "οῖεν"),
                {0: "έοιμι", 3: "έοιμεν", 5: "έοιεν"})
    if mood == "INF":
        return (("ᾶν" if alpha else "εῖν",) * 6, {})
    if mood == "PART":
        return (("ῶν", "ῶσα", "ῶν") if alpha else ("ῶν", "οῦσα", "οῦν"), {})
    return None


def _contract(future, mood, person, alpha):
    forms = _contract_forms(mood, alpha)
    if forms is None:
        return ""
    endings, vowelless = forms
    stem = future[:-2]
    syl = scan_syllables(stem)
    ending = pick(endings, person)
    if len(syl) == 0:
        ending = vowelless.get(person, ending)
    return accent_clear(stem, syl) + ending if ending else ""


def _plain_participle(stem, person):
    ending = pick(("ων", "ουσα", "ον"), person)
    if not ending:
        return ""
    if person == 2:
        # neuter: circumflex on a few stems (θῆσον, but φύσον stays)
        if stem == "θήσ":
            stem = "θῆσ"
        if stem != "φύσ" and stem.endswith("ύσ"):
            stem = stem[:-2] + "ῦσ"
    return stem + ending


def form(verb, mood, person):
    future = verb.parts[1]
    if future.endswith("άω") or future.endswith("έω"):
        if mood not in ("IND", "OPT", "INF", "PART"):
            return ""
        return _contract(future, mood, person, future.endswith("άω"))

    stem = future[:-1]
    if mood in _THEMATIC:
        if not future.endswith("ω"):
            return ""
        if mood == "IND" and person == 0:
            return future
        ending = pick(_THEMATIC[mood], person)
        return stem + ending if ending else ""
    if mood == "INF":
        return stem + "ειν"
    if mood == "PART":
        return _plain_participle(stem, person)
    return ""
