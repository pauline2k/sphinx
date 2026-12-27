"""User-visible text, per language.  Strings that are part of the legacy page
markup are kept verbatim (including their odd spacing).  @@NAME@@ marks
where page-specific values are substituted."""

GREEK_TEXT = {
    "en": {
        "head": '\n<html>\n\n<head><title>Verb Paradigm: @@DICT@@</title>\n\n\n<style>\n.tensehead { font-family:verdana;font-size:8pt;font-weight:bold;color:#666666;text-transform:uppercase; }\n.voicetitle {font-family:verdana; font-weight:bold;font-size:10pt; color:#ffffff;}\np {font-family:georgia; font-size:18px; line-height:22px;color:#000000;}\np.blue {font-family:georgia; font-size:18px; line-height:22px;color:#000075;}\np.red {font-family:georgia; font-size:18px; line-height:22px;color:#750000;}\np.header {\n  font-size:15pt;\n  color:#ffffff;\n  padding-top:8px;\n  padding-bottom:8px;\n}\n</style>\n\n</head>\n\n<body bgcolor=#ffffee>\n<table border=0 width=100%>\n<tr><td colspan=6 bgcolor=#663333 cellpadding=0 align=right valign=middle>\n<p class=header>Σφίγξ Classical Grammar Drill&nbsp;&nbsp;\n</table>\n\n<p>Verb Paradigm: \n\n@@DICT@@, @@GLOSS@@<br>(@@PARTS@@)\n<p>\n\n<table border=0 cellpadding=10 cellspacing=0>\n\n',
        "tail": '\n</table>\n\n</body>\n\n\n\n</html>\n\n',
        "gloss": "to {gloss}",
        "voices": {"ACT": "ACTIVE VOICE", "MID": "MIDDLE VOICE", "PASS": "PASSIVE VOICE"},
        "tenses": {"PRES": "Present", "IMP": "Imperfect", "FUT": "Future", "AOR": "Aorist",
                   "PER": "Perfect", "PLU": "Pluperfect"},
        "moods": {"IND": "indicative", "SUB": "subjunctive", "OPT": "optative", "INF": "infinitive",
                  "PART": "participles", "IMP": "imperative"},
    },
    "de": {
        "head": '\n<html>\n\n<head><title>Paradigma: @@DICT@@</title>\n\n\n<style>\n.tensehead { font-family:verdana;font-size:8pt;font-weight:bold;color:#666666;text-transform:uppercase; }\n.voicetitle {font-family:verdana; font-weight:bold;font-size:10pt; color:#ffffff;}\np {font-family:georgia; font-size:18px; line-height:22px;color:#000000;}\np.blue {font-family:georgia; font-size:18px; line-height:22px;color:#000075;}\np.red {font-family:georgia; font-size:18px; line-height:22px;color:#750000;}\np.header {\n  font-size:15pt;\n  color:#ffffff;\n  padding-top:8px;\n  padding-bottom:8px;\n}\n</style>\n\n</head>\n\n<body bgcolor=#ffffee>\n<table border=0 width=100%>\n<tr><td colspan=6 bgcolor=#663333 cellpadding=0 align=right valign=middle>\n<p class=header>Σφίγξ Klassische Grammatikübung&nbsp;&nbsp;\n</table>\n\n<p>Paradigma: \n\n@@DICT@@, @@GLOSS@@<br>(@@PARTS@@)\n<p>\n\n<table border=0 cellpadding=10 cellspacing=0>\n\n',
        "tail": '\n</table>\n\n</body>\n\n\n\n</html>\n\n',
        "gloss": "{gloss}",
        "voices": {"ACT": "AKTIV", "MID": "MEDIUM", "PASS": "PASSIV"},
        "tenses": {"PRES": "Präsens", "IMP": "Imperfekt", "FUT": "Futur", "AOR": "Aorist",
                   "PER": "Perfekt", "PLU": "Plusquamperfekt"},
        "moods": {"IND": "Indikativ", "SUB": "Konjunktiv", "OPT": "Optativ", "INF": "Infinitiv",
                  "PART": "Partizipien", "IMP": "Imperativ"},
    },
}


LATIN_TEXT = {
    "en": {"head": '<html>\n\n<head><title>Verb Paradigm: @@DICT@@</title>\n\n\n<style>\n.tensehead { font-family:verdana;font-size:8pt;font-weight:bold;color:#666666;text-transform:uppercase; }\n.voicetitle {font-family:verdana; font-weight:bold;font-size:10pt; color:#ffffff;}\np {font-family:georgia; font-size:18px; line-height:22px;color:#000000;}\np.blue {font-family:georgia; font-size:18px; line-height:22px;color:#000075;}\np.red {font-family:georgia; font-size:18px; line-height:22px;color:#750000;}\np.header {\n  font-size:15pt;\n  color:#ffffff;\n  padding-top:8px;\n  padding-bottom:8px;\n}\n</style>\n\n</head>\n\n<body bgcolor=#ffffee>\n<table border=0 width=100%>\n<tr><td colspan=6 bgcolor=#663333 cellpadding=0 align=right valign=middle>\n<p class=header>\nSphinx Classical Grammar Drill&nbsp;&nbsp;\n</table>\n\n<p>Verb Paradigm: \n\n@@DICT@@, @@GLOSS@@<br>@@PARTS@@\n<p>\n\n<table border=0 cellpadding=10 cellspacing=0>\n\n',
        "tail": '\n</table>\n\n</body>\n\n\n\n</html>\n', "gloss": 'to {gloss}'},
    "de": {"head": '<html>\n\n<head><title>Paradigma: @@DICT@@</title>\n\n\n<style>\n.tensehead { font-family:verdana;font-size:8pt;font-weight:bold;color:#666666;text-transform:uppercase; }\n.voicetitle {font-family:verdana; font-weight:bold;font-size:10pt; color:#ffffff;}\np {font-family:georgia; font-size:18px; line-height:22px;color:#000000;}\np.blue {font-family:georgia; font-size:18px; line-height:22px;color:#000075;}\np.red {font-family:georgia; font-size:18px; line-height:22px;color:#750000;}\np.header {\n  font-size:15pt;\n  color:#ffffff;\n  padding-top:8px;\n  padding-bottom:8px;\n}\n</style>\n\n</head>\n\n<body bgcolor=#ffffee>\n<table border=0 width=100%>\n<tr><td colspan=6 bgcolor=#663333 cellpadding=0 align=right valign=middle>\n<p class=header>\nSphinx Klassische Grammatikübung&nbsp;&nbsp;\n</table>\n\n<p>Paradigma: \n\n@@DICT@@, @@GLOSS@@<br>@@PARTS@@\n<p>\n\n<table border=0 cellpadding=10 cellspacing=0>\n\n',
        "tail": '\n</table>\n\n</body>\n\n\n\n</html>\n\n', "gloss": '{gloss}'},
}


# ---------------------------------------------------------------------------
# Drill pages

DRILL_UI = {
    "en": {
        "correct": "Correct!", "incorrect": "Incorrect.", "is_the": "is the ", "of_the": " of the ",
        "of": " of ", "you_selected": "You selected the ", "you_selected_identical": "You selected the identical ",
        "which_is": ", which is ", "which_is_also": ", which is also ", "end": ".", "end_also": ".",
        "view_paradigm": "View paradigm: ", "next": "next verb", "submit": "submit",
        "too_restrictive": "Settings too restrictive.",
        "too_restrictive_more": "You must select more compatible drill settings.",
        "ordinal": {0: "1st", 1: "2nd", 2: "3rd"},
        "person_word": "{n} person {number} form", "singular": "singular", "plural": "plural",
        "labels": ("person;", "tense;", "mood;", "voice"), "dictionary": "of dictionary form ",
        "tense_names": {"PRES": "present ", "IMP": "imperfect ", "FUT": "future ", "AOR": "aorist ",
                         "PER": "perfect ", "PLU": "pluperfect ", "FPER": "future perfect "},
        "mood_names": {"IND": "indicative ", "IMP": "imperative ", "SUB": "subjunctive ",
                        "OPT": "optative ", "INF": "infinitive "},
        "voice_names": {"ACT": "active ", "MID": "middle ", "PASS": "passive "},
    },
    "de": {
        "correct": "Richtig!", "incorrect": "Falsch.", "is_the": "ist die Form ", "of_the": " ",
        "of": " von ", "you_selected": "Sie haben die ", "you_selected_identical": "Sie haben die ",
        "which_is": " ausgew\u00e4hlt, die ", "which_is_also": " ausgew\u00e4hlt, die auch ",
        "end": " lautet.", "end_also": " lautet.",
        "view_paradigm": "Zeige Paradigma: ", "next": "N\u00e4chstes Verb", "submit": "submit",
        "too_restrictive": "Settings too restrictive.",
        "too_restrictive_more": "You must select more compatible drill settings.",
        "person_word": "{n}. Person {number}", "singular": "Singular", "plural": "Plural",
        "labels": ("Person;", "Tempus;", "Modus;", "Diathese"), "dictionary": "des Lemmas ",
        "tense_names": {"PRES": "Pr\u00e4sens ", "IMP": "Imperfekt ", "FUT": "Futur ", "AOR": "Aorist ",
                         "PER": "Perfekt ", "PLU": "Plusquamperfekt ", "FPER": "Futur II "},
        "mood_names": {"IND": "Indikativ ", "IMP": "Imperativ ", "SUB": "Konjunktiv ",
                        "OPT": "Optativ ", "INF": "Infinitiv "},
        "voice_names": {"ACT": "Aktiv ", "MID": "Medium ", "PASS": "Passiv "},
    },
}
