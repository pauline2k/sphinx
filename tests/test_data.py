"""Sanity checks for the verb data files."""
import collections

import pytest

from sphinxdrill.greek.verbs import load_verbs as greek_verbs
from sphinxdrill.latin.verbs import load_verbs as latin_verbs
from tools.fix_oxia import TONOS_TO_OXIA


@pytest.mark.parametrize("load", [greek_verbs, latin_verbs])
@pytest.mark.parametrize("lang", ["en", "de"])
def test_verbs_are_complete_and_unique(load, lang):
    verbs = load(lang=lang)
    assert all(v.gloss.strip() for v in verbs)
    duplicates = [d for d, n in collections.Counter(v.dictionary for v in verbs).items() if n > 1]
    assert not duplicates


def test_greek_data_uses_oxia_not_tonos():
    """Tonos vowels look right but make the engine's ending tests fail silently."""
    for v in greek_verbs():
        assert not any(ch in part for part in v.parts for ch in TONOS_TO_OXIA), v.parts


def test_both_languages_have_the_same_verbs():
    for load in (greek_verbs, latin_verbs):
        assert [v.parts for v in load("en")] == [v.parts for v in load("de")]
