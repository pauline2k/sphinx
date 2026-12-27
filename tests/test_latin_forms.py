"""Every Latin form the legacy program could produce, for every verb, voice,
tense, mood and person, must be reproduced exactly (both data files)."""
import collections

import pytest

from sphinxdrill.latin.forms import NOT_VALID, verb_form
from sphinxdrill.latin.verbs import load_verbs
from tools.oracle import load_forms

BLOCKS = [(v, t) for v in ("ACT", "PASS") for t in ("PRES", "IMP", "FUT", "PER", "PLU", "FPER")]


@pytest.fixture(scope="module", params=["en", "de"])
def dataset(request):
    verbs = {v.dictionary: v for v in load_verbs(lang=request.param)}
    rows = collections.defaultdict(list)
    for verb, voice, tense, mood, person, expected in load_forms("latin", request.param):
        if expected == "keine gültige Form":
            expected = NOT_VALID
        # "x": the legacy paradigm page passed a scalar instead of a selector
        rows[(voice, tense)].append((verb, mood, None if person == "x" else person, expected))
    return verbs, rows


@pytest.mark.parametrize("voice,tense", BLOCKS)
def test_block_matches_legacy(dataset, voice, tense):
    verbs, rows = dataset
    mismatches = []
    for verb, mood, person, expected in rows[(voice, tense)]:
        got = verb_form(voice, tense, mood, person, verbs[verb])
        if got != expected:
            mismatches.append(f"{verb} {mood} {person}: expected {expected!r}, got {got!r}")
    assert not mismatches, f"{len(mismatches)} mismatches, e.g.\n" + "\n".join(mismatches[:15])
