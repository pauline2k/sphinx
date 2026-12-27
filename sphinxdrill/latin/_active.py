"""Active-voice forms (and the participles, which deponents also have)."""
from ._common import ACTIVE_PERSONAL, pick
from ._decline import decline_3, decline_12
from .verbs import IRREGULAR, MISSING, Verb

_PRES_IND_IRREGULAR = {
    "sum": ("sum", "es", "est", "sumus", "estis", "sunt"),
    "possum": ("possum", "potes", "potest", "possumus", "potestis", "possunt"),
    "eo": ("eo", "is", "it", "imus", "itis", "eunt"),
    "uolo": ("uolo", "uis", "uult", "uolumus", "uultis", "uolunt"),
    "nolo": ("nolo", "non uis", "non uult", "nolumus", "non uultis", "nolunt"),
    "malo": ("malo", "mauis", "mauult", "malumus", "mauultis", "malunt"),
    "fero": ("fero", "fers", "fert", "ferimus", "fertis", "ferunt"),
}
_FIO_PRES_IND = ("fio", "fis", "fit", "fimus", "fitis", "fiunt")

# Whole imperatives; possum, uolo and malo have none.
_IMPERATIVE_IRREGULAR = {
    "sum": ("es", "este"), "eo": ("i", "ite"), "fio": ("fie", "fite"),
    "possum": (), "uolo": (), "malo": (), "fero": ("fer", "ferte"),
    "nolo": ("noli", "nolite"),
}
_PRES_SUB_IRREGULAR_STEM = {"sum": "si", "possum": "possi", "eo": "ea", "uolo": "ueli",
                            "nolo": "noli", "malo": "mali", "fero": "fera"}
_PRES_PART_IRREGULAR_STEM = {"possum": "pote", "eo": "ie", "uolo": "uole",
                             "nolo": "nole", "fero": "fere"}   # sum and malo have none
_IMPERFECT_IRREGULAR_STEM = {"sum": "era", "possum": "potera", "eo": "iba", "uolo": "uoleba",
                             "nolo": "noleba", "malo": "maleba", "fero": "fereba"}


def active_form(tense: str, mood: str, person: int, v: Verb) -> str:
    """Active form, or "" where the legacy code builds nothing."""
    if v.is_deponent and mood != "PART":
        return ""
    if tense == "PRES" and v.infinitive != MISSING:
        return _present(mood, person, v)
    if tense == "IMP" and v.infinitive != MISSING:
        return _imperfect(mood, person, v)
    if tense == "FUT":
        return _future(mood, person, v)
    if tense == "PER" and v.perfect != MISSING:
        return _perfect(mood, person, v)
    if tense == "FPER" and v.perfect != MISSING:
        return _future_perfect(person, v)        # whatever the mood
    if tense == "PLU" and v.perfect != MISSING:
        return _pluperfect(mood, person, v)
    return ""


def _present(mood, person, v):
    if mood == "IND":
        return _present_indicative(person, v)
    if mood == "IMP":
        return _imperative(person, v)
    if mood == "SUB":
        return _present_subjunctive(person, v)
    if mood == "INF":
        return v.infinitive
    if mood == "PART":
        return _present_participle(person, v)
    if mood == "GER":
        return _gerundive(person, v)
    if mood == "SUP":
        return "" if v.supine == MISSING else v.supine
    return ""


def _present_indicative(person, v):
    d = v.dictionary
    if v.klass == IRREGULAR:
        return pick(_PRES_IND_IRREGULAR.get(d, ()), person)
    if v.klass == 1:
        return d[:-1] + pick(("o", "as", "at", "amus", "atis", "ant"), person)
    if v.klass == 2:
        return d[:-1] + pick(("o", "s", "t", "mus", "tis", "nt"), person)
    if v.klass == 3:
        if d == "fio":
            return pick(_FIO_PRES_IND, person)
        return d[:-1] + pick(("o", "is", "it", "imus", "itis", "unt"), person)
    return d[:-1] + pick(("o", "s", "t", "mus", "tis", "unt"), person)   # classes 0 and 4


def _imperative(person, v):
    d = v.dictionary
    if d in _IMPERATIVE_IRREGULAR:
        return pick(_IMPERATIVE_IRREGULAR[d], person)
    if v.klass == 1:
        stem, endings = d[:-1], ("a", "ate")
    elif v.klass == 2:
        stem, endings = d[:-2], ("e", "ete")
    elif v.klass == 4:
        stem, endings = d[:-2], ("i", "ite")
    else:
        stem, endings = (d[:-2] if v.klass == 0 else d[:-1]), ("e", "ite")
    return stem + pick(endings, person)


def _present_subjunctive(person, v):
    d = v.dictionary
    if v.klass == IRREGULAR:
        stem = _PRES_SUB_IRREGULAR_STEM.get(d, "")
    elif v.klass == 1:
        stem = d[:-1] + "e"
    else:
        stem = d[:-1] + "a"
    return stem + pick(ACTIVE_PERSONAL, person)


def _present_participle(person, v):
    d, inf = v.dictionary, v.infinitive
    if d in ("sum", "malo"):
        return ""
    if v.klass == IRREGULAR:
        stem = _PRES_PART_IRREGULAR_STEM.get(d, "")
    elif v.klass in (0, 4):
        stem = inf + "e" if v.klass == 0 and v.is_deponent else inf[:-3] + "ie"
    elif v.klass == 3 and v.is_deponent:
        stem = inf[:-1] + "e"
    else:
        stem = inf[:-2]
    return decline_3(stem + "ns", person)


def _gerundive(person, v):
    d, inf = v.dictionary, v.infinitive
    if v.klass == IRREGULAR and d not in ("eo", "fero"):
        return ""
    if d == "eo":
        stem = "eu"
    elif d == "fero":
        stem = "fere"
    elif v.klass in (0, 4):
        stem = inf[:-3] + "ie"
    else:
        stem = inf[:-2]
    return decline_12(stem + "ndus", person)


def _imperfect(mood, person, v):
    inf = v.infinitive
    if mood == "IND":
        if v.klass == IRREGULAR:
            stem = _IMPERFECT_IRREGULAR_STEM.get(v.dictionary, "")
        elif v.klass in (0, 4):
            stem = inf[:-3] + "ieba"
        else:
            stem = inf[:-2] + "ba"
    elif mood == "SUB":
        stem = inf
    else:
        return ""
    return stem + pick(ACTIVE_PERSONAL, person)


def _future(mood, person, v):
    d, inf = v.dictionary, v.infinitive
    if mood == "PART":
        return _future_participle(person, v)
    if mood != "IND" or inf == MISSING:
        return ""
    if v.klass in (1, 2) or d in ("sum", "possum", "eo"):
        stem = {"sum": "er", "possum": "poter", "eo": "ib"}.get(d) or inf[:-2] + "b"
        return stem + pick(("o", "is", "it", "imus", "itis", "unt"), person)
    if v.klass == 3:
        stem = inf[:-3]
    elif v.klass == IRREGULAR:
        stem = d[:-1]
    else:
        stem = inf[:-3] + "i"
    return stem + pick(("am", "es", "et", "emus", "etis", "ent"), person)


def _future_participle(person, v):
    if v.supine == MISSING:
        return ""
    stem = {"sum": "futurus", "eo": "iturus", "morior": "moriturus"}.get(v.dictionary)
    return decline_12(stem or v.supine[:-1] + "rus", person)


def _perfect(mood, person, v):
    perf = v.perfect
    if mood == "IND":
        return perf[:-1] + pick(("i", "isti", "it", "imus", "istis", "erunt"), person)
    if mood == "SUB":
        return perf[:-1] + "eri" + pick(ACTIVE_PERSONAL, person)
    if mood == "INF":
        return "isse" if v.dictionary == "eo" else perf + "sse"
    return ""


def _future_perfect(person, v):
    stem = v.perfect[:-1] + "eri"
    if person == 0:
        return stem[:-1] + "o"
    return stem + pick(ACTIVE_PERSONAL, person)


def _pluperfect(mood, person, v):
    if mood == "IND":
        stem = v.perfect[:-1] + "era"
    elif mood == "SUB":
        stem = "isse" if v.dictionary == "eo" else v.perfect[:-1] + "isse"
    else:
        return ""
    return stem + pick(ACTIVE_PERSONAL, person)
