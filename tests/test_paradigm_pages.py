"""Greek paradigm pages must be byte-identical to the legacy pages."""
import base64
import collections
import gzip
import json
import tarfile
from pathlib import Path

import pytest

from sphinxdrill import paradigm
from sphinxdrill.greek.verbs import load_verbs
from tools.oracle import load_forms

GOLDEN = Path(__file__).parent / "golden"


def golden_pages(name):
    with tarfile.open(GOLDEN / name) as tar:
        return {m.name: tar.extractfile(m).read().decode("utf-8", "surrogateescape") for m in tar.getmembers() if m.isfile()}


@pytest.mark.parametrize("lang", ["en", "de"])
def test_oracle_forms_render_identically(lang):
    """Layout only: feed the golden forms (not the engine) into the page code."""
    forms = collections.defaultdict(dict)
    for verb, voice, tense, mood, person, expected in load_forms("greek", lang):
        forms[verb][(voice, tense, mood, person)] = expected
    pages = golden_pages(f"pages-greek-{lang}.tar.gz")
    for i, verb in enumerate(load_verbs(lang=lang), start=1):
        table = forms[verb.dictionary]
        def lookup(voice, tense, mood, person):
            r = table[(voice, tense, mood, person)]
            return "not a valid form" if r == "keine gültige Form" else r
        html = paradigm.render(verb, lookup, lang)
        assert html == pages[f"{i}.html"], verb.dictionary
