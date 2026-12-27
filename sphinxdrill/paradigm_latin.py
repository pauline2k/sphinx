"""Latin verb paradigm page; byte-identical to the legacy page (see paradigm.py)."""
from .i18n import LATIN_TEXT
from .latin.forms import NOT_VALID
from .latin.verbs import MISSING, IRREGULAR, Verb

# Column labels: key -> (English, German).  Spacing is the legacy markup's.
LABELS = {
    "pres_ind": ("Present <br>indicative", "Präsens <br>Indikativ"),
    "fut_ind": ("Future <br>indicative", "Futur I<br>Indikativ"),
    "imp_ind": ("Imperfect <br>indicative", "Imperfekt <br>Indikativ"),
    "per_ind": ("Perfect <br>indicative", "Perfekt <br>Indikativ"),
    "plu_ind": ("Pluperfect <br>indicative", "Plusquamperfekt <br>Indikativ"),
    "fper_ind": ("Future perfect<br>indicative", "Futur II<br>Indikativ"),
    "pres_sub": ("Present <br> subjunctive", "Präsens <br> Konjunktiv"),
    "pres_imp": ("Present <br>imperative", "Präsens <br>Imperativ"),
    "imp_sub": ("Imperfect <br>subjunctive", "Imperfekt <br>Konjunktiv"),
    "per_sub": ("Perfect <br>subjunctive", "Perfekt <br>Konjunktiv"),
    "plu_sub": ("Pluperfect <br>subjunctive", "Plusquamperfekt <br>Konjunktiv"),
    "pres_part": ("Present<br>participle", "Präsens<br>Partizip"),
    "fut_part": ("Future<br>participle", "Futur I<br>Partizip"),
    "per_part": ("Perfect<br>participle", "Perfekt<br>Partizip"),
    "pres_inf": ("Present<br>infinitive", "Präsens<br>Infinitiv"),
    "per_inf": ("Perfect<br>infinitive", "Perfekt<br>Infinitiv"),
    "gerund": ("Gerund<br>&nbsp;", "Gerund<br>&nbsp;"),
    "gerundive": ("Gerundive<br>&nbsp;", "Gerundivum<br>&nbsp;"),
    "supine": ("Supine<br>&nbsp;", "Supinum<br>&nbsp;"),
    "": ("", ""),
}
VOICE_TITLES = {
    "ACT": ("ACTIVE VOICE", "AKTIV"),
    "PASS": ("PASSIVE VOICE", "PASSIV"),
}


def render(verb: Verb, form, lang: str = "en") -> str:
    """Return the complete HTML page for one Latin verb.

    ``form(voice, tense, mood, person)`` returns the form or NOT_VALID;
    person is None for the participle/gerund/supine cells.
    """
    p = verb.parts
    text = LATIN_TEXT[lang]
    k = 0 if lang == "en" else 1
    out = []
    emit = lambda s: out.append(s + "\n")
    deponent = p[0].endswith("or")

    if deponent:
        parts = f"({p[0]}, {p[1]}, {p[2]})"
    elif p[1] == MISSING:
        parts = f"(-, {p[1]}, {p[2]}, {p[3]})"
    else:
        parts = f"({p[0]}, {p[1]}, {p[2]}, {p[3]})"
    out.append(text["head"].replace("@@DICT@@", p[0])
               .replace("@@GLOSS@@", text["gloss"].format(gloss=verb.gloss))
               .replace("@@PARTS@@", parts))

    def cell(opening, key, paragraph=""):
        emit(f"{opening}<span class=tensehead>{LABELS[key][k]}</span><p{paragraph}>")

    def forms(voice, tense, mood, count, person=None, suffix=""):
        """List ``count`` forms; blank for a missing one, ``suffix`` on real ones."""
        for i in range(count):
            n = form(voice, tense, mood, i if person is None else person)
            emit(f"{' ' if n == NOT_VALID else n + suffix}<br>")

    def single(voice, tense, mood, person, suffix=""):
        n = form(voice, tense, mood, person)
        emit(f"{' ' if n == NOT_VALID else n + suffix}<br>")

    def finite_columns(voice, paragraph):
        """The identical finite-verb grid used for active and passive voice."""
        wide, plain = "<td width=140 valign=top bgcolor=#", "<td valign=top bgcolor=#"
        cell("<tr>" + wide + "f0d8c8>", "pres_ind", paragraph)
        forms(voice, "PRES", "IND", 6)
        cell(wide + "f0e0d4>", "fut_ind", paragraph)
        forms(voice, "FUT", "IND", 6)
        cell(wide + "f0e8e0>", "imp_ind", paragraph)
        forms(voice, "IMP", "IND", 6)

    if not deponent:
        title = "SEMI-DEPONENT VERB" if p[2] == MISSING else VOICE_TITLES["ACT"][k]
        emit(f"<tr><td colspan=6 bgcolor=#000000 class=voicetitle><b>{title}</b></td>")
        finite_columns("ACT", "")
        cell("<td width=140 valign=top bgcolor=#f0e0d4>", "per_ind")
        forms("ACT", "PER", "IND", 6)
        cell("<td width=140 valign=top bgcolor=#f0e8e0>", "plu_ind")
        forms("ACT", "PLU", "IND", 6)
        cell("<td width=140 valign=top bgcolor=#f0e0d4>", "fper_ind")
        forms("ACT", "FPER", "IND", 6)
        cell("<tr><td valign=top bgcolor=#e8e0c8>", "pres_sub")
        forms("ACT", "PRES", "SUB", 6)
        cell("<td valign=top bgcolor=#ece4d0>", "pres_imp")
        forms("ACT", "PRES", "IMP", 2)
        cell("<td valign=top bgcolor=#f0e8d8>", "imp_sub")
        forms("ACT", "IMP", "SUB", 6)
        cell("<td valign=top bgcolor=#ece4d0>", "per_sub")
        forms("ACT", "PER", "SUB", 6)
        cell("<td valign=top bgcolor=#f0e8d8>", "plu_sub")
        forms("ACT", "PLU", "SUB", 6)
        emit("<td valign=top bgcolor=#ece4d0><p>")
        cell("<tr><td valign=top bgcolor=#d0e8d0>", "pres_part")
        single("ACT", "PRES", "PART", None, ", -ntis")
        cell("<td valign=top bgcolor=#d8ecd8>", "fut_part")
        single("ACT", "FUT", "PART", None, ", -a, -um")
        if p[1] == MISSING and p[3] != MISSING:
            cell("<td valign=top bgcolor=#e0f0e0>", "per_part")
            single("PASS", "PER", "PART", None)
        else:
            cell("<td valign=top bgcolor=#e0f0e0>", "pres_inf")
            single("ACT", "PRES", "INF", 5)
        if p[2] == MISSING:
            cell("<td valign=top bgcolor=#d8ecd8>", "per_part")
            single("PASS", "PER", "PART", None, ", -a, -um")
        else:
            cell("<td valign=top bgcolor=#d8ecd8>", "per_inf")
            single("ACT", "PER", "INF", 5)
        cell("<td valign=top bgcolor=#e0f0e0>", "gerund")
        single("ACT", "PRES", "GER", None)
        cell("<td bgcolor=#d8ecd8 valign=top>", "supine")
        single("ACT", "PRES", "SUP", None, ", -u")

    if (verb.klass != IRREGULAR or p[0] == "fero") and p[1] != MISSING and p[2] != MISSING:
        emit("<tr><td colspan=6 bgcolor=#700000 class=voicetitle>"
             + ("DEPONENT VERB" if deponent else VOICE_TITLES["PASS"][k]) + "</td>")
        red = " class=red"
        finite_columns("PASS", red)
        for opening in ("<td width=140 valign=top bgcolor=#f0e0d4>",
                        "<td width=140 valign=top bgcolor=#f0e8e0>",
                        "<td width=140 valign=top bgcolor=#f0e0d4>"):
            cell(opening, "", red)
        cell("<tr><td valign=top bgcolor=#e8e0c8>", "pres_sub", red)
        forms("PASS", "PRES", "SUB", 6)
        cell("<td valign=top bgcolor=#ece4d0>", "pres_imp", red)
        forms("PASS", "PRES", "IMP", 2)
        cell("<td valign=top bgcolor=#f0e8d8>", "imp_sub", red)
        forms("PASS", "IMP", "SUB", 6)
        cell("<td valign=top bgcolor=#ece4d0>", "", red)
        cell("<td valign=top bgcolor=#f0e8d8>", "", red)
        emit("<td valign=top bgcolor=#ece4d0><p class=red>")
        if deponent:
            cell("<tr><td valign=top bgcolor=#d0e8d0>", "pres_part", red)
            single("ACT", "PRES", "PART", None)
            cell("<td valign=top bgcolor=#d8ecd8>", "fut_part", red)
            single("ACT", "FUT", "PART", None)
        else:
            cell("<tr><td valign=top bgcolor=#d0e8d0>", "", red)
            cell("<td valign=top bgcolor=#d8ecd8>", "", red)
        cell("<td valign=top bgcolor=#e0f0e0>", "pres_inf", red)
        single("PASS", "PRES", "INF", 5)
        cell("<td valign=top bgcolor=#d8ecd8>", "per_part", red)
        single("PASS", "PER", "PART", None, ", -a, -um")
        cell("<td valign=top bgcolor=#e0f0e0>", "gerundive", red)
        single("PASS", "PRES", "GER", None, ", -a, -um")
        emit("<td bgcolor=#d8ecd8 valign=top><span class=tensehead><br>&nbsp;</span><p class=red>")
    out.append(text["tail"])
    return "".join(out)
