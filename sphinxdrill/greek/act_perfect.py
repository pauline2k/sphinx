"""Active perfect (stem = first-person perfect minus its final α)."""
from .common import pick
from .orthography import accent_clear, acute_ult_stem, scan_syllables

_ENDINGS = {
    "SUB": ("ω", "ῃς", "ῃ", "ωμεν", "ητε", "ωσι"),
    "OPT": ("οιμι", "οις", "οι", "οιμεν", "οιτε", "οιεν"),
}
_PARTICIPLE = ("ώς", "υῖα", "ός")


def form(verb, mood, person):
    perfect = verb.parts[3]
    stem = perfect[:-1]
    syl = scan_syllables(stem)
    if mood == "IND":
        if not perfect.endswith("α"):
            return ""
        # singular keeps the stem's accent; the plural takes an acute on it
        endings = ("ας", "ε", "αμεν", "ατε", "ασι")
        if person == 0:
            return perfect
        if person == 5:
            person = 4
        else:
            person -= 1
        if person < 2:
            return stem + endings[person]
        return acute_ult_stem(stem, syl) + endings[person]
    if mood in _ENDINGS:
        ending = pick(_ENDINGS[mood], person)
        return acute_ult_stem(stem, syl) + ending if ending else ""
    if mood == "INF":
        return accent_clear(stem, syl) + "έναι"
    if mood == "PART":
        ending = pick(_PARTICIPLE, person)
        return accent_clear(stem, syl) + ending if ending else ""
    return ""
