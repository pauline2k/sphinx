"""Greek verb paradigm page (``?paradigm=...``).

The HTML is deliberately byte-identical to what the legacy PHP produced (old
table-based markup, quirky label spacing and all), so that the visible output
of the site does not change.  The layout rules below mirror the legacy page's
conditions; ``form`` is any callable ``(voice, tense, mood, person) -> str``
returning the legacy "not a valid form" string for missing forms.
"""
from typing import Callable

from .greek.forms import NOT_VALID
from .greek.verbs import MISSING, Verb
from .i18n import GREEK_TEXT

Form = Callable[[str, str, str, int], str]

# Background colours per (tense, mood); the same in every voice.
COLORS = {
    ("PRES", "IND"): "f0d8c8", ("PRES", "SUB"): "f0e0d4", ("PRES", "OPT"): "f0e8e0",
    ("PRES", "INF"): "f0e0d4", ("PRES", "PART"): "f0e8e0", ("PRES", "IMP"): "f0e0d4",
    ("AOR", "IND"): "e8e0c8", ("AOR", "SUB"): "ece4d0", ("AOR", "OPT"): "f0e8d8",
    ("AOR", "INF"): "ece4d0", ("AOR", "PART"): "f0e8d8", ("AOR", "IMP"): "ece4d0",
    ("FUT", "IND"): "d0e8d0", ("FUT", "OPT"): "e0f0e0", ("FUT", "INF"): "d8ecd8",
    ("FUT", "PART"): "e0f0e0",
    ("PER", "IND"): "c8e0e8", ("PER", "SUB"): "d0e4ec", ("PER", "OPT"): "d8e0f0",
    ("PER", "INF"): "d0e4ec", ("PER", "PART"): "d8e0f0",
    ("PLU", "IND"): "e0c0f0",
}
IMPERFECT_COLOR = "d8c8f0"   # written without "#" in the legacy markup
FILLER = {"FUT": "d8ecd8", "PER_SUB": "d0e4ec", "PER_OPT": "d8e0f0"}

PARAGRAPH_CLASS = {"ACT": "", "MID": " class=blue", "PASS": " class=red"}
VOICE_TITLE_COLOR = {"ACT": "000000", "MID": "000070", "PASS": "700000"}

# Number of forms listed per mood: persons for finite moods, genders for
# participles, one for the infinitive.  (Active/middle/passive aorist and
# middle/passive present imperatives list all six persons, as legacy did.)
COUNT = {"IND": 6, "SUB": 6, "OPT": 6, "INF": 1, "PART": 3}

# Label spacing quirks in the legacy markup: (voice, tense, mood) -> text
# placed between "<br>" and the mood name.
_SPACE_AFTER_BR = {
    ("ACT", "AOR", "IND"), ("ACT", "AOR", "SUB"),
    ("MID", "AOR", "INF"), ("MID", "AOR", "PART"), ("MID", "AOR", "IMP"),
}


def _cell_label(text, voice, tense, mood):
    t, m = text["tenses"][tense], text["moods"][mood]
    if (voice, tense, mood) == ("ACT", "AOR", "IMP"):
        return f"{t}<br>{m}"
    sep = " " if (voice, tense, mood) in _SPACE_AFTER_BR else ""
    return f"{t} <br>{sep}{m}"


def _count(tense, mood, voice):
    if mood == "IMP":
        return 2 if (voice == "ACT" and tense == "PRES") else 6
    return COUNT[mood]


class _Page:
    def __init__(self, verb: Verb, form: Form, lang: str):
        self.p = verb.parts
        self.form = form
        self.text = GREEK_TEXT[lang]
        self.out: list = []

    def emit(self, s):
        self.out.append(s + "\n")

    def cell(self, voice, tense, mood, row_start=False, width=False):
        """One tense/mood column: header cell followed by its forms."""
        text = self.text
        if tense == "IMP" and mood == "IND":
            attrs = f"bgcolor={IMPERFECT_COLOR} valign=top"
        else:
            attrs = f"valign=top bgcolor=#{COLORS[(tense, mood)]}"
            if width:
                attrs = "width=140 " + attrs
        label = _cell_label(text, voice, tense, mood)
        start = "<tr>" if row_start else ""
        self.emit(f"{start}<td {attrs}><span class=tensehead>{label}</span>"
                  f"<p{PARAGRAPH_CLASS[voice]}>")
        for i in range(_count(tense, mood, voice)):
            # the legacy page passed the previous loop's last person to the
            # infinitive; it is person-independent for real forms.
            person = 5 if mood == "INF" else i
            n = self.form(voice, tense, mood, person)
            self.emit(f"{' ' if n == NOT_VALID else n}<br>")

    def filler(self, color):
        self.emit(f"<td valign=top bgcolor=#{color}><p>")

    def moods_row(self, voice, tense, moods, width=False):
        for k, mood in enumerate(moods):
            self.cell(voice, tense, mood, row_start=(k == 0), width=width)

    def title(self, voice, label):
        bold = ("<b>", "</b>") if voice == "ACT" else ("", "")
        self.emit(f"<tr><td colspan=6 bgcolor=#{VOICE_TITLE_COLOR[voice]} class=voicetitle>"
                  f"{bold[0]}{label}{bold[1]}</td>")


ALL_MOODS = ("IND", "SUB", "OPT", "INF", "PART", "IMP")


def render(verb: Verb, form: Form, lang: str = "en") -> str:
    """Return the complete HTML page for one Greek verb."""
    pg = _Page(verb, form, lang)
    p, text = verb.parts, pg.text
    mai = p[0].endswith("μαι")
    emit = pg.emit

    emit_head = (text["head"].replace("@@DICT@@", p[0])
                 .replace("@@GLOSS@@", text["gloss"].format(gloss=verb.gloss))
                 .replace("@@PARTS@@", ", ".join(p)))
    pg.out.append(emit_head)

    # ---- active
    if not mai or p[3] != MISSING:
        pg.title("ACT", text["voices"]["ACT"])
    if not mai:
        pg.moods_row("ACT", "PRES", ALL_MOODS, width=True)
    if (not mai or p[0] == "ἔρχομαι") and p[2] != MISSING and not p[2].endswith("μην"):
        pg.moods_row("ACT", "AOR", ALL_MOODS)
    if not p[1].endswith("μαι") and p[1] != MISSING:
        pg.cell("ACT", "FUT", "IND", row_start=True)
        pg.filler(FILLER["FUT"])
        for mood in ("OPT", "INF", "PART"):
            pg.cell("ACT", "FUT", mood)
    elif not mai:
        emit("<tr><td colspan=5><p>")
    if not mai:
        pg.cell("ACT", "IMP", "IND")
    if p[3] != MISSING:
        pg.moods_row("ACT", "PER", ("IND", "SUB", "OPT", "INF", "PART"))
        pg.cell("ACT", "PLU", "IND")

    if p[0] not in ("εἶμι", "φημί"):
        # ---- middle
        pg.title("MID", text["voices"]["MID"])
        defective = p[0] in ("εἰμί", "οἶδα")
        if not defective:
            pg.moods_row("MID", "PRES", ALL_MOODS)
            if p[2] != MISSING and p[2] != "ἦλθον":
                pg.moods_row("MID", "AOR", ALL_MOODS)
        if p[1] != MISSING:
            pg.cell("MID", "FUT", "IND", row_start=True)
            pg.filler(FILLER["FUT"])
            for mood in ("OPT", "INF", "PART"):
                pg.cell("MID", "FUT", mood)
        else:
            emit("<tr><td colspan=5><p>")
        if not defective:
            pg.cell("MID", "IMP", "IND")
        if p[4] != MISSING:
            pg.cell("MID", "PER", "IND", row_start=True)
            pg.filler(FILLER["PER_SUB"])
            pg.filler(FILLER["PER_OPT"])
            pg.cell("MID", "PER", "INF")
            pg.cell("MID", "PER", "PART")
            pg.cell("MID", "PLU", "IND")

        # ---- passive
        if (not mai or p[5] != MISSING) and not defective:
            pg.title("PASS", text["voices"]["PASS"])
        if not mai and not defective:
            pg.moods_row("PASS", "PRES", ALL_MOODS)
        if p[5] != MISSING:
            pg.moods_row("PASS", "AOR", ALL_MOODS)
            pg.cell("PASS", "FUT", "IND", row_start=True)
            pg.filler(FILLER["FUT"])
            for mood in ("OPT", "INF", "PART"):
                pg.cell("PASS", "FUT", mood)
        else:
            emit("<tr><td colspan=5><p>")
        if not mai and not defective:
            pg.cell("PASS", "IMP", "IND")
        if not mai and p[4] != MISSING:
            pg.cell("PASS", "PER", "IND", row_start=True)
            pg.filler(FILLER["PER_SUB"])
            pg.filler(FILLER["PER_OPT"])
            pg.cell("PASS", "PER", "INF")
            pg.cell("PASS", "PER", "PART")
            pg.cell("PASS", "PLU", "IND")

    pg.out.append(text["tail"])
    return "".join(pg.out)
