"""Every Greek form the legacy program could produce, for every verb, voice,
tense, mood and person, must be reproduced exactly (both data files)."""
import collections

import pytest

from sphinxdrill.greek.forms import NOT_VALID, verb_form
from sphinxdrill.greek.verbs import load_verbs
from tools.oracle import has_garbage, load_forms

BLOCKS = [(v, t) for v in ("ACT", "MID", "PASS") for t in ("PRES", "IMP", "FUT", "AOR", "PER", "PLU")]


@pytest.fixture(scope="module", params=["en", "de"])
def dataset(request):
    verbs = {v.dictionary: v for v in load_verbs(lang=request.param)}
    rows = collections.defaultdict(list)
    for verb, voice, tense, mood, person, expected in load_forms("greek", request.param):
        if not has_garbage(expected):
            if expected == "keine gültige Form":
                expected = NOT_VALID
            rows[(voice, tense)].append((verb, mood, person, expected))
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
