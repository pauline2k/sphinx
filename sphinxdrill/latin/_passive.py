"""Passive-voice forms (also the forms of deponent verbs)."""
from ._common import PASSIVE_PERSONAL, pick
from ._decline import decline_12
from .verbs import MISSING, Verb

_FERO_PRES_IND = ("feror", "ferris", "fertur", "ferimur", "ferimini", "feruntur")

# (classes, letters cut from the dictionary form if it ends in -or / otherwise, endings)
_PRES_IND = {
    1: (2, 1, ("or", "aris", "atur", "amur", "amini", "antur")),
    2: (2, 1, ("or", "ris", "tur", "mur", "mini", "ntur")),
    3: (2, 1, ("or", "eris", "itur", "imur", "imini", "untur")),
    0: (3, 2, ("ior", "eris", "itur", "imur", "imini", "iuntur")),
    4: (3, 2, ("ior", "iris", "itur", "imur", "imini", "iuntur")),
}
_IMPERATIVE = {
    1: (2, 1, ("are", "amini")),
    2: (3, 2, ("ere", "emini")),
    3: (2, 1, ("ere", "imini")),
    0: (3, 2, ("ere", "imini")),
    4: (3, 2, ("ire", "imini")),
}


def _cut(v: Verb, if_or: int, otherwise: int) -> str:
    """The dictionary form without its ending (-or verbs lose more letters)."""
    return v.dictionary[: -(if_or if v.is_deponent else otherwise)]


def passive_form(tense: str, mood: str, person: int, v: Verb) -> str:
    """Passive form, or "" where the legacy code builds nothing."""
    if tense == "PRES" and v.infinitive != MISSING:
        return _present(mood, person, v)
    if tense == "IMP" and v.infinitive != MISSING:
        return _imperfect(mood, person, v)
    if tense == "FUT" and v.infinitive != MISSING:
        return _future(person, v)               # whatever the mood
    if tense == "PER" and mood == "PART" and v.supine != MISSING:
        return decline_12(v.supine[:-1] + "s", person)
    return ""


def _present(mood, person, v):
    if mood == "IND":
        if v.dictionary == "fero":
            return pick(_FERO_PRES_IND, person)
        return _from_table(_PRES_IND, person, v)
    if mood == "IMP":
        return _from_table(_IMPERATIVE, person, v)
    if mood == "SUB":
        vowel = "e" if v.klass == 1 else "a"
        return _cut(v, 2, 1) + vowel + pick(PASSIVE_PERSONAL, person)
    if mood == "INF":
        return _infinitive(v)
    if mood == "GER":
        return decline_12(_gerundive_stem(v) + "ndus", person)
    return ""


def _from_table(table, person, v):
    if v.klass not in table:
        return ""
    if_or, otherwise, endings = table[v.klass]
    return _cut(v, if_or, otherwise) + pick(endings, person)


def _infinitive(v):
    inf = v.infinitive
    if v.is_deponent:
        return inf
    if v.klass in (3, 0):
        return inf[:-3] + "i"
    return inf[:-1] + "i"


def _gerundive_stem(v):
    inf = v.infinitive
    if v.klass in (0, 4):
        return inf + "e" if v.klass == 0 and v.is_deponent else inf[:-3] + "ie"
    if v.dictionary == "fero":
        return "fere"
    if v.klass == 3 and v.is_deponent:
        return inf[:-1] + "e"
    return inf[:-2]


def _imperfect(mood, person, v):
    inf = v.infinitive
    if mood == "IND":
        if v.klass in (0, 4):
            stem = inf + "eba" if v.klass == 0 and v.is_deponent else inf[:-3] + "ieba"
        elif v.dictionary == "fero":
            stem = "fereba"
        elif v.klass == 3 and v.is_deponent:
            stem = inf[:-1] + "eba"
        else:
            stem = inf[:-2] + "ba"
    elif mood == "SUB":
        if not v.is_deponent:
            stem = inf
        elif v.klass in (0, 3):
            stem = inf[:-1] + "ere"
        else:
            stem = inf[:-1] + "e"
    else:
        return ""
    return stem + pick(PASSIVE_PERSONAL, person)


def _future(person, v):
    inf = v.infinitive
    if v.klass in (1, 2):
        return inf[:-2] + "b" + pick(("or", "eris", "itur", "imur", "imini", "untur"), person)
    if v.klass == 3:
        stem = inf[:-1] if v.is_deponent else inf[:-3]
    elif v.dictionary == "fero":
        stem = "fer"
    elif v.is_deponent:
        stem = v.dictionary[:-2]
    else:
        stem = inf[:-3] + "i"
    return stem + pick(("ar", "eris", "etur", "emur", "emini", "entur"), person)
