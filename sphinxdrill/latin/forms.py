"""Latin verb forms, reproducing the legacy return_verb_form() exactly,
including its output for combinations that make no linguistic sense."""
from ._active import active_form
from ._passive import passive_form
from .verbs import Verb

NOT_VALID = "not a valid form"


def verb_form(voice: str, tense: str, mood: str, person, verb: Verb) -> str:
    """One form of ``verb``, or NOT_VALID where the legacy code builds nothing.

    voice: "ACT" / "PASS"; tense: "PRES" "IMP" "FUT" "PER" "PLU" "FPER";
    mood: "IND" "IMP" "SUB" "INF" "PART" "GER" "SUP".
    person: 0-2 singular, 3-5 plural for finite forms; for PART and GER a cell
    (0-17) of the declension table.  None (the legacy page passed a scalar there,
    which PHP reads as "no selector") behaves as 0.
    """
    person = person or 0
    if voice == "ACT":
        form = active_form(tense, mood, person, verb)
    elif voice == "PASS":
        form = passive_form(tense, mood, person, verb)
    else:
        form = ""
    return form or NOT_VALID
