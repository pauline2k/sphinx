"""WSGI application serving the four sites at their legacy URLs.

    /sphinx.php  /sphinx-de.php  /latin.php  /latin-de.php   (and / for sphinx.php)

Each takes the legacy query strings: ``?paradigms`` (list of verbs),
``?paradigm=<verb>`` (one verb's paradigm) or nothing (the drill).  There are
no dependencies beyond the standard library; any WSGI server will do, e.g.
``gunicorn sphinxdrill.web:application`` or ``python -m sphinxdrill``.
"""
import random
import unicodedata
from pathlib import Path
from urllib.parse import parse_qs

from . import drill, pages, paradigm, paradigm_latin
from .greek.forms import verb_form as greek_form
from .latin.forms import verb_form as latin_form
from .urlcodec import decode_greek

STATIC = Path(__file__).resolve().parent / "static"
STATIC_TYPES = {"sphinx.jpg": "image/jpeg", "clear.gif": "image/gif",
                "sphinx_help.html": "text/html; charset=UTF-8"}
SCRIPTS = {"sphinx.php": ("greek", "en"), "sphinx-de.php": ("greek", "de"),
           "latin.php": ("latin", "en"), "latin-de.php": ("latin", "de")}
HTML = "text/html; charset=UTF-8"


class NotFound(Exception):
    pass


class BadRequest(Exception):
    pass


def _settings(form: dict) -> drill.Settings:
    return drill.Settings(*(frozenset(form.get(f"{k}[]", [])) for k in
                            ("verbs", "tenses", "voices", "moods")))


def _paradigm_page(site: pages.Site, key: str) -> str:
    if site.kind == "greek":
        name = decode_greek(key)
        verb = site.find(name)
        if verb is None:
            # Old links may spell a verb with look-alike code points (the legacy
            # German data had "tonos" vowels): match on the normalised spelling.
            wanted = unicodedata.normalize("NFC", name)
            verb = next((v for v in site.verbs
                         if unicodedata.normalize("NFC", v.dictionary) == wanted), None)
        if verb is None and key.isdigit():           # legacy links by line number
            verb = next((v for v in site.verbs if v.row == int(key)), None)
    else:
        verb = site.find(key)
    if verb is None:
        raise NotFound
    if site.kind == "greek":
        return paradigm.render(verb, lambda vo, te, mo, pe: greek_form(vo, te, mo, pe, verb), site.lang)
    return paradigm_latin.render(verb, lambda vo, te, mo, pe: latin_form(vo, te, mo, pe, verb), site.lang)


class Application:
    def __init__(self, seed=None):
        self.sites = {script: pages.load_site(*spec) for script, spec in SCRIPTS.items()}
        self.rng = random.Random(seed)

    def __call__(self, environ, start_response):
        try:
            status, content_type, body = self.dispatch(environ)
        except NotFound:
            status, content_type, body = "404 Not Found", "text/plain; charset=utf-8", b"Not found\n"
        except BadRequest:
            status, content_type, body = "400 Bad Request", "text/plain; charset=utf-8", b"Bad request\n"
        start_response(status, [("Content-Type", content_type), ("Content-Length", str(len(body)))])
        return [body]

    def dispatch(self, environ):
        path = environ.get("PATH_INFO", "/").lstrip("/") or "sphinx.php"
        if path in STATIC_TYPES:
            return "200 OK", STATIC_TYPES[path], (STATIC / path).read_bytes()
        if path not in self.sites:
            raise NotFound
        site = self.sites[path]
        query = environ.get("QUERY_STRING", "")
        if query == "paradigms":
            return self.html(pages.render_index(site))
        if query.startswith("paradigm="):
            return self.html(_paradigm_page(site, query[len("paradigm="):]))
        if query:
            raise NotFound
        form = self.read_form(environ)
        if form.get("op", [""])[0] == "ds":
            settings = _settings(form)
            if form.get("current_state", [""])[0] == "question":
                data = {k: v[0] for k, v in form.items()}
                try:
                    left = pages.answer_left(site, data)
                except (KeyError, ValueError, IndexError):
                    raise BadRequest
            else:
                q = pages.new_question(site, settings, self.rng)
                left = pages.too_restrictive_left(site) if q is None else pages.question_left(site, q)
            return self.html(pages.render_home(site, left, settings))
        return self.html(pages.render_home(site, pages.initial_left(site)))

    @staticmethod
    def html(text: str):
        return "200 OK", HTML, text.encode("utf-8")

    @staticmethod
    def read_form(environ) -> dict:
        if environ.get("REQUEST_METHOD") != "POST":
            return {}
        try:
            length = min(int(environ.get("CONTENT_LENGTH") or 0), 1_000_000)
        except ValueError:
            raise BadRequest
        body = environ["wsgi.input"].read(length).decode("utf-8", errors="replace")
        return parse_qs(body, keep_blank_values=True)


application = Application()
