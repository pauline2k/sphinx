# Sphinx classical grammar drill (Python)

Rewrite of the PHP drill (`sphinx.php`, `latin.php` and the `-de` variants, kept unchanged in
`legacy/` for reference).  Standard library only, Python 3.9+.

    python3 -m sphinxdrill 8000      # development server, http://127.0.0.1:8000/
    gunicorn sphinxdrill.web:application   # or any WSGI server
    python3 -m pytest                # tests (pytest needed)

URLs are the legacy ones (`/sphinx.php?paradigm=...`, `/latin-de.php?paradigms`, ...).

## Layout
- `sphinxdrill/greek/` - Greek engine: `forms.verb_form()` dispatches to one module per
  voice/tense (`act_present.py`, `mp_aorist.py`, ...); `orthography.py` = accents, syllables, augments.
- `sphinxdrill/latin/` - Latin engine.
- `sphinxdrill/paradigm*.py` - paradigm pages, byte-identical to the legacy HTML.
- `sphinxdrill/drill.py`, `pages.py`, `web.py` - the drill itself and the WSGI app.
- `sphinxdrill/data/` - one CSV per language of verbs (`greek_verbs.csv`, `latin_verbs.csv`): principal
  parts, then one gloss column per interface language (`gloss_en`, `gloss_de`), then the drill class.
  Adding a language means adding a gloss column and a text table in `i18n.py`.
- `tests/` + `tests/README.md` - golden data from the legacy code and what it proves.
- `legacy/` - the original PHP program, its data files and assets; not used by the Python code.
- `tools/` - `fix_oxia.py` (see below), `diff_slice.py` / `diff_latin.py` (compare engine and golden data).

## Gotcha: oxia vs tonos
The data and legacy code use the Greek Extended *oxia* vowels (U+1F71 ...), never the visually
identical *tonos* ones (U+03AC ...).  Typed Greek tends to come out as tonos; run
`python3 tools/fix_oxia.py sphinxdrill tests` after editing (a test enforces it).  Never edit
the data files with it.
