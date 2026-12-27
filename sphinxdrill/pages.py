"""HTML for the drill and index pages (everything except the paradigm tables).

The surrounding page (header, menu, checkbox list) comes from the templates in
``sphinxdrill/templates`` which are the legacy pages with placeholders, so the
site looks as before.  User-supplied values are always HTML-escaped.
"""
import random
from dataclasses import dataclass
from html import escape
from pathlib import Path

from . import drill
from .greek import verbs as greek_verbs
from .i18n import DRILL_UI
from .latin import verbs as latin_verbs
from .urlcodec import encode_greek

TEMPLATES = Path(__file__).resolve().parent / "templates"

# Person menu entries: (value, text) per language.  Greek has participle genders,
# Latin the 18 case/gender cells shared by participles and gerundives.
_PERSONS = {
    ("greek", "en"): (["1st singular", "2nd singular", "3rd singular", "1st plural", "2nd plural",
                       "3rd plural"], "--Participles---",
                      ["masc. nom. sing.", "fem. nom. sing.", "neut. nom. sing."]),
    ("greek", "de"): (["1. Person Singular", "2. Person Singular", "3. Person Singular",
                       "1. Person Plural", "2. Person Plural", "3. Person Plural"],
                      "--Partizipien---", ["Nom. Sg. Mask.", "Nom. Sg. Fem.", "Nom. Sg. Neut."]),
    ("latin", "en"): (["1st singular", "2nd singular", "3rd singular", "1st plural", "2nd plural",
                       "3rd plural"], "--Gerundives/Participles--",
                      ["m sing. nom.", "f sing. nom.", "n sing. nom./acc.", "m sing. acc.",
                       "f sing. acc.", "m/n sing. gen.", "f sing. gen.", "m/n sing. dat./abl.",
                       "f sing. dat.", "f sing. abl.", "m plur. nom.", "f plur. nom.",
                       "n plur. nom./acc.", "m plur. acc.", "f plur. acc.", "m/n plur. gen.",
                       "f plur. gen.", "m/f/n plur. dat./abl."]),
    ("latin", "de"): (["1. Person Singular", "2. Person Singular", "3. Person Singular",
                       "1. Person Plural", "2. Person Plural", "3. Person Plural"],
                      "--Gerundivum/Partizipien--",
                      ["Nom. Sg. Mask.", "Nom. Sg. Fem.", "Nom./Akk. Sg. Neut.", "Akk. Sg. Mask.",
                       "Akk. Sg. Fem.", "Gen. Sg. Mask./Neut.", "Gen. Sg. Fem.",
                       "Dat./Abl. Sg. Mask./Neut.", "Dat. Sg. Fem.", "Abl. Sg. Fem.", "Nom. Pl. Mask.",
                       "Nom. Pl. Fem.", "Nom./Akk. Pl. Neut.", "Akk. Pl. Mask.", "Akk. Pl. Fem.",
                       "Gen. Pl. Mask./Neut.", "Gen. Pl. Fem.", "Dat./Abl. Pl. Mask./Fem./Neut."]),
}
# Select menus: (value, English, German); order as in the legacy forms.
_TENSES = {
    "greek": [("PRES", "present", "Präsens"), ("FUT", "future", "Futur"),
              ("IMP", "imperfect", "Imperfekt"), ("AOR", "aorist", "Aorist"),
              ("PER", "perfect", "perfekt"), ("PLU", "pluperfect", "Plusquamperfekt")],
    "latin": [("PRES", "present", "Präsens"), ("FUT", "future", "Futur I"),
              ("IMP", "imperfect", "Imperfekt"), ("PER", "perfect", "Perfekt"),
              ("PLU", "pluperfect", "Plusquamperfekt"), ("FPER", "future perfect", "Futur II ")],
}
_MOODS = {
    "greek": [("IND", "indicative", "Indikativ"), ("IMP", "imperative", "Imperativ"),
              ("SUB", "subjunctive", "Konjunktiv"), ("OPT", "optative", "Optativ"),
              ("INF", "infinitive", "Infinitiv"), ("PART", "participle", "Partizipien")],
    "latin": [("IND", "indicative", "Indikativ"), ("IMP", "imperative", "Imperativ"),
              ("SUB", "subjunctive", "Konjunktiv"), ("INF", "infinitive", "Infinitiv"),
              ("PART", "participle", "Partizip"), ("GER", "gerundive", "Gerundivum")],
}
_VOICES = {
    "greek": [("ACT", "active", "Aktiv"), ("PASS", "passive", "Passiv"), ("MID", "middle", "Medium")],
    "latin": [("ACT", "active", "Aktiv"), ("PASS", "passive", "Passiv")],
}
_BEGIN = {"en": "begin drill", "de": "Übung starten"}
_ORDINAL_WORDS = {"en": ("1st", "2nd", "3rd"), "de": ("1", "2", "3")}
_GREEK_PARTICIPLE = {
    "en": ("masculine singular nominative participle", "feminine singular nominative participle",
           "neuter singular nominative participle"),
    "de": ("Nom. Sg. Mask. Partizip", "Nom. Sg. Fem. Partizip", "Nom. Sg. Neut. Partizip"),
}
_LATIN_CELLS = {
    "en": ["masculine singular nominative", "feminine singular nominative",
           "neuter singular nominative/accusative", "masculine singular accusative",
           "feminine singular accusative", "masculine/neuter singular genitive",
           "feminine singular genitive", "masculine/neuter singular dative/ablative",
           "feminine singular dative", "feminine singular ablative", "masculine plural nominative",
           "feminine plural nominative", "neuter plural nominative/accusative",
           "masculine plural accusative", "feminine plural accusative",
           "masculine/neuter plural genitive", "feminine plural genitive", "plural dative/ablative"],
    "de": ["Nom. Sg. Mask.", "Nom. Sg. Fem.", "Nom./Akk. Sg. Neut.", "Akk. Sg. Mask.",
           "Akk. Sg. Fem.", "Gen. Sg. Mask./Neut.", "Gen. Sg. Fem.", "Dat./Abl. Sg. Mask./Neut.",
           "Dat. Sg. Fem.", "Dat. Sg. Abl.", "Nom. Pl. Mask.", "Nom. Pl. Fem.", "Nom./Akk. Pl. Neut.",
           "Akk. Pl. Mask.", "Akk. Pl. Fem.", "Gen. Pl. Mask./Neut.", "Gen. Pl. Fem.", "Dat./Abl. Pl."],
}


@dataclass
class Site:
    """One of the four sites: Greek or Latin, English or German."""
    kind: str       # "greek" | "latin"
    lang: str       # "en" | "de"
    verbs: list

    @property
    def script(self) -> str:
        return {"greek": "sphinx", "latin": "latin"}[self.kind] + ("-de" if self.lang == "de" else "") + ".php"

    @property
    def template_name(self) -> str:
        return {"greek": "sphinx", "latin": "latin"}[self.kind] + ("-de" if self.lang == "de" else "")

    @property
    def ui(self) -> dict:
        return DRILL_UI[self.lang]

    def paradigm_link(self, dictionary_form: str) -> str:
        key = encode_greek(dictionary_form) if self.kind == "greek" else dictionary_form
        return f"{self.script}?paradigm={key}"

    def find(self, dictionary_form: str):
        return next((v for v in self.verbs if v.dictionary == dictionary_form), None)


def load_site(kind: str, lang: str) -> Site:
    loader = greek_verbs.load_verbs if kind == "greek" else latin_verbs.load_verbs
    return Site(kind, lang, loader(lang=lang))


# --------------------------------------------------------------- shell pages

def _template(site: Site, prefix: str) -> str:
    return (TEMPLATES / f"{prefix}_{site.template_name}.html").read_text(encoding="utf-8")


def render_index(site: Site) -> str:
    """The "all paradigms" list."""
    lines = []
    for v in site.verbs:
        gloss = f"to {v.gloss}" if site.lang == "en" else v.gloss
        lines.append(f"<a href={site.paradigm_link(v.dictionary)} target=_blank>"
                     f"{v.dictionary}, {gloss}</a><br>\n")
    return _template(site, "index").replace("@@LIST@@", "".join(lines))


def render_home(site: Site, left: str, settings: drill.Settings = None) -> str:
    """The drill page: ``left`` is the column under the picture; the menu on
    the right keeps the user's checkbox settings (all ticked on first visit)."""
    html = _template(site, "home").replace("@@LEFT@@", left)
    groups = {"verbs": settings.verbs, "tenses": settings.tenses,
              "voices": settings.voices, "moods": settings.moods} if settings else None

    def tick(match):
        group, value = match.group(1), match.group(2)
        return " checked" if groups is None or value in groups[group] else ""

    import re
    return re.sub(r"@@(verbs|tenses|voices|moods):(\w+)@@", tick, html)


def initial_left(site: Site) -> str:
    return ('\n<p>\n\n\n\n\n<input type="submit" value="%s" name="submit">\n'
            '<input type="hidden" name="current_state" value="answer">\n\n' % _BEGIN[site.lang])


# --------------------------------------------------------------- question

def _options(items, index) -> str:
    return "".join(f'<option value="{item[0]}"> {item[index]}</option>\n' for item in items)


def question_left(site: Site, q: drill.Question) -> str:
    ui = site.ui
    first, divider, others = _PERSONS[(site.kind, site.lang)]
    person_options = "".join(f"<option value={i}> {t}</option>\n" for i, t in enumerate(first))
    person_options += f"<option>{divider}\n" + "".join(
        f"<option value={i}> {t}</option>\n" for i, t in enumerate(others))
    idx = 1 if site.lang == "en" else 2   # column of the label in _TENSES etc.
    hidden = {
        "extantvoice": q.voice, "extanttense": q.tense, "extantmood": q.mood,
        "selector1": q.person, "parts0": q.verb.dictionary,
    }
    hidden_html = "".join(f'<input type="hidden" name="{k}" value="{escape(str(v), quote=True)}">\n'
                          for k, v in hidden.items())
    dictionary_options = "".join(
        f'<option value="{escape(v.dictionary, quote=True)}">{escape(v.dictionary)}</option>\n'
        for v in site.verbs)
    person_label, tense_label, mood_label, voice_label = ui["labels"]
    return (
        f'\n<p>\n<font size=+2>{escape(q.form)}</font>\n</font><p>\n\n'
        f'<input type="hidden" name="current_state" value="question">\n\n'
        f'<select name=person length=15>\n{person_options}</select>\n{person_label}\n<br>\n\n'
        f'<select name=tense length=15>\n{_options(_TENSES[site.kind], idx)}</select>\n{tense_label}\n<br>\n\n'
        f'<select name=mood length=15>\n{_options(_MOODS[site.kind], idx)}</select>\n{mood_label}\n<br>\n\n'
        f'<select name=voice length=15>\n{_options(_VOICES[site.kind], idx)}</select>\n{voice_label}\n<p>\n'
        f'{ui["dictionary"]}\n<select name=dictionary_form length=20>\n{dictionary_options}</select>\n<p>\n\n'
        f'{hidden_html}<input type="hidden" name="thatoldverb" value="{escape(q.form, quote=True)}">\n'
        f'<input type="submit" value="{ui["submit"]}" name="submit">\n'
    )


# --------------------------------------------------------------- answer

def describe(site: Site, voice, tense, mood, person, verb, bold) -> str:
    """The legacy report_render(): "2nd person singular form of the present ...".

    ``bold`` is the set of parts of the description the user got wrong
    ("person", "tense", "mood", "voice", "dictionary"); those are shown in bold.
    """
    ui = site.ui
    lang = site.lang

    def b(part, text):
        return f"<b>{text}</b>" if part in bold else text

    if mood in ("PART", "GER") and (site.kind == "latin" or mood == "PART"):
        if site.kind == "greek":
            who = _GREEK_PARTICIPLE[lang][person]
        else:
            who = _LATIN_CELLS[lang][person] + (
                (" participle" if mood == "PART" else " gerundive") if lang == "en"
                else (" Partizip" if mood == "PART" else " Gerundivum"))
    elif mood == "INF":
        who = ""
    elif mood == "IMP":
        who = _person_phrase(site, 1, 0 if person == 0 else 1, plural=person == 1)
    else:
        who = _person_phrase(site, person % 3, None, plural=person >= 3)
    text = b("person", who)

    if mood != "GER":
        if mood != "INF":
            text += ui["of_the"]
        tense_name = ui["tense_names"][tense]
        if site.kind == "latin" and lang == "de" and tense == "FUT":
            tense_name = "Futur I "
        text += b("tense", tense_name)
        text += b("mood", ui["mood_names"].get(mood, ""))
        text += b("voice", ui["voice_names"][voice])
    text += " " + ui["of"]
    return text + b("dictionary", escape(verb.dictionary)) + escape(f', "{verb.gloss}"')


def _person_phrase(site: Site, ordinal: int, _unused, plural: bool) -> str:
    ui = site.ui
    if site.lang == "en":
        n = ("1st", "2nd", "3rd")[ordinal]
        return f"{n} person {'plural' if plural else 'singular'} form"
    n = ("1", "2", "3")[ordinal]
    return f"{n}. Person {'Plural' if plural else 'Singular'}"


def answer_left(site: Site, form: dict, rng_unused=None) -> str:
    """The page shown after the user answers.  ``form`` is the posted data."""
    ui = site.ui
    shown = form["thatoldverb"]
    extant_verb = site.find(form["parts0"])
    chosen_verb = site.find(form["dictionary_form"])
    if extant_verb is None or chosen_verb is None:
        raise ValueError("unknown verb")
    answer = drill.greek_answer if site.kind == "greek" else drill.latin_answer
    verb, mine = answer(site.verbs, form["dictionary_form"], form["voice"], form["tense"],
                        form["mood"], form["person"])
    extant_person = int(form["selector1"])
    your_person = form["person"]
    if form["mood"] == "IMP":
        your_person = {"1": 0, "4": 1}.get(your_person, 0)
    your_person = int(your_person)

    bold = set()
    if your_person != extant_person:
        bold.add("person")
    if form["tense"] != form["extanttense"]:
        bold.add("tense")
    if form["mood"] != form["extantmood"]:
        bold.add("mood")
    if form["voice"] != form["extantvoice"]:
        bold.add("voice")
    if form["dictionary_form"] != form["parts0"]:
        bold.add("dictionary")

    correct = shown == mine
    out = [f'\n<p>\n<b>{ui["correct"] if correct else ui["incorrect"]}</b>\n<p>\n'
           f'<font size=+2>{escape(shown)}</font>\n<p>\n\n{ui["is_the"]}',
           describe(site, form["extantvoice"], form["extanttense"], form["extantmood"],
                    extant_person, extant_verb, bold), ".\n<p>\n"]
    if not correct:
        out += [ui["you_selected"],
                describe(site, form["voice"], form["tense"], form["mood"], your_person, verb, bold),
                ui["which_is"], f"<b>{escape(mine)}</b>{ui['end']}\n"]
    elif _worth_mentioning(site, form, bold):
        out += [ui["you_selected_identical"],
                describe(site, form["voice"], form["tense"], form["mood"], your_person, verb, bold),
                ui["which_is_also"], f"<b>{escape(mine)}</b>{ui['end_also']}\n"]
    out.append('\n<p>\n')
    out.append(f'<b><a href={site.paradigm_link(verb.dictionary)} target="_blank">'
               f'{ui["view_paradigm"]}{escape(verb.dictionary)}')
    if verb.dictionary != extant_verb.dictionary:
        out.append(f'</a></b></p>\n<p><b><a href={site.paradigm_link(extant_verb.dictionary)} '
                   f'target="_blank">{ui["view_paradigm"]}{escape(extant_verb.dictionary)}')
    out.append(f'</a></b>\n<p>\n\n<input type="submit" value="{ui["next"]}" name="submit">\n'
               f'<input type="hidden" name="current_state" value="answer">\n<p>\n')
    return "".join(out)


def _worth_mentioning(site: Site, form: dict, bold: set) -> bool:
    """Whether a correct answer differed from the question in a way to point out."""
    relevant = set(bold)
    if form["extantmood"] == "INF":
        relevant.discard("person")
    if site.kind == "greek" or form["extantmood"] == "GER":
        relevant.discard("voice") if form["extantmood"] == "GER" else None
    if site.kind == "greek":
        relevant.discard("dictionary")
    return bool(relevant)


def too_restrictive_left(site: Site) -> str:
    ui = site.ui
    return (f'\n<p>\n<font size=+2>{ui["too_restrictive"]}</font>\n<p>{ui["too_restrictive_more"]}\n'
            + initial_left(site))


def new_question(site: Site, settings: drill.Settings, rng: random.Random = None):
    rng = rng or random.Random()
    pick = drill.greek_question if site.kind == "greek" else drill.latin_question
    return pick(site.verbs, settings, rng)
