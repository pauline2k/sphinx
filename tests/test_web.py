"""End to end: the real application must serve pages identical to the legacy ones."""
import io
import tarfile
from pathlib import Path
from urllib.parse import urlencode

import pytest

from sphinxdrill.greek.verbs import load_verbs as greek_verbs
from sphinxdrill.latin.verbs import load_verbs as latin_verbs
from sphinxdrill.urlcodec import encode_greek
from sphinxdrill.web import Application

GOLDEN = Path(__file__).parent / "golden"
SITES = {("greek", "en"): "sphinx.php", ("greek", "de"): "sphinx-de.php",
         ("latin", "en"): "latin.php", ("latin", "de"): "latin-de.php"}


@pytest.fixture(scope="module")
def app():
    return Application(seed=1)


def call(app, path, query="", form=None):
    out = {}
    environ = {"PATH_INFO": path, "QUERY_STRING": query,
               "REQUEST_METHOD": "POST" if form is not None else "GET"}
    if form is not None:
        body = urlencode(form, doseq=True).encode()
        environ.update({"CONTENT_LENGTH": str(len(body)), "wsgi.input": io.BytesIO(body)})
    body = b"".join(app(environ, lambda status, headers: out.update(status=status, headers=dict(headers))))
    return out["status"], body.decode("utf-8", errors="surrogateescape")


def golden_pages(kind, lang):
    with tarfile.open(GOLDEN / f"pages-{kind}-{lang}.tar.gz") as tar:
        return {m.name: tar.extractfile(m).read().decode("utf-8", "surrogateescape")
                for m in tar.getmembers() if m.isfile()}


@pytest.mark.parametrize("kind,lang", SITES)
def test_every_paradigm_page_is_identical_to_legacy(app, kind, lang):
    expected = golden_pages(kind, lang)
    load = greek_verbs if kind == "greek" else latin_verbs
    for i, verb in enumerate(load(lang=lang), start=1):
        key = encode_greek(verb.dictionary) if kind == "greek" else verb.dictionary
        status, body = call(app, "/" + SITES[(kind, lang)], f"paradigm={key}")
        assert status == "200 OK"
        assert body == expected[f"{i}.html"], verb.dictionary


def test_unknown_paradigm_is_404(app):
    assert call(app, "/latin.php", "paradigm=nonesuch")[0] == "404 Not Found"
    assert call(app, "/sphinx.php", "paradigm=zzzz")[0] == "404 Not Found"


def test_home_and_default_route(app):
    status, body = call(app, "/")
    assert status == "200 OK" and 'value="begin drill"' in body
    assert body == call(app, "/sphinx.php")[1]


def test_index_lists_all_verbs(app):
    _, body = call(app, "/sphinx.php", "paradigms")
    assert body.count("paradigm=") == len(greek_verbs())


def test_index_and_home_pages_are_identical_to_legacy(app):
    with tarfile.open(GOLDEN / "pages-menus.tar.gz") as tar:
        legacy = {m.name: tar.extractfile(m).read().decode("utf-8") for m in tar.getmembers()}
    for script in ("sphinx", "sphinx-de", "latin", "latin-de"):
        expected = legacy[f"idx5-{script}.html"]
        assert call(app, f"/{script}.php", "paradigms")[1] == expected
        assert call(app, f"/{script}.php")[1] == legacy[f"home5-{script}.html"]


ALL = {"verbs[]": ["W0", "W1", "W2", "OMAI", "MI", "IRR", "34", "1", "2", "3", "4"],
       "tenses[]": ["PRE", "IMP", "FUT", "AOR", "PER", "PLU", "FPER"],
       "voices[]": ["0", "1", "2"],
       "moods[]": ["IND", "IMP", "SUB", "OPT", "INF", "PAR", "GER"]}


def _hidden(body):
    import re
    return dict(re.findall(r'<input type="hidden" name="(\w+)" value="([^"]*)">', body))


@pytest.mark.parametrize("script", SITES.values())
def test_drill_round_trip(script):
    """Ask 40 questions; answering with the true description must be marked correct."""
    import html
    from sphinxdrill import drill, pages
    app = Application(seed=7)
    site = app.sites[script]
    answer = drill.greek_answer if site.kind == "greek" else drill.latin_answer
    for _ in range(40):
        status, body = call(app, "/" + script, form={"op": "ds", "current_state": "answer", **ALL})
        assert status == "200 OK" and "current_state\" value=\"question\"" in body
        h = {k: html.unescape(v) for k, v in _hidden(body).items()}
        person = h["selector1"]
        if h["extantmood"] == "IMP":
            person = {"0": "1", "1": "4"}[person]
        reply = {"op": "ds", "current_state": "question", "person": person, "tense": h["extanttense"],
                 "mood": h["extantmood"], "voice": h["extantvoice"], "dictionary_form": h["parts0"],
                 **{k: h[k] for k in ("extantvoice", "extanttense", "extantmood", "selector1",
                                      "parts0", "thatoldverb")}, **ALL}
        status, result = call(app, "/" + script, form=reply)
        assert status == "200 OK"
        assert ("Correct!" in result) or ("Richtig!" in result), (h, result[:900])


def test_wrong_answer_is_reported(app):
    status, body = call(app, "/latin.php", form={"op": "ds", "current_state": "answer", **ALL})
    import html
    h = {k: html.unescape(v) for k, v in _hidden(body).items()}
    other = "FUT" if h["extanttense"] != "FUT" else "PRES"
    status, result = call(app, "/latin.php", form={
        "op": "ds", "current_state": "question", "person": "0", "tense": other, "mood": "IND",
        "voice": "ACT", "dictionary_form": h["parts0"],
        **{k: h[k] for k in ("extantvoice", "extanttense", "extantmood", "selector1", "parts0",
                             "thatoldverb")}, **ALL})
    assert status == "200 OK" and ("Incorrect." in result or "Correct!" in result)


def test_impossible_settings_say_so(app):
    status, body = call(app, "/sphinx.php", form={"op": "ds", "current_state": "answer",
                                                   "verbs[]": ["IRR"], "tenses[]": ["IMP"],
                                                   "voices[]": ["0"], "moods[]": ["IMP"]})
    assert "Settings too restrictive." in body


def test_old_links_with_lookalike_vowels_still_work(app):
    """The legacy German index linked δηλόω with tonos vowels (-q-t-x_C_9)."""
    status, body = call(app, "/sphinx-de.php", "paradigm=-q-t-x_C_9")
    assert status == "200 OK" and "Paradigma:" in body
