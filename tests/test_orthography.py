"""Differential tests of the Greek orthography helpers against the legacy PHP.

The golden files were produced by running the original sphinx.php helper
functions (under PHP 5 semantics, see tests/README.md) over every stem the
engine can reach.  The legacy code worked on UTF-8 bytes, so syllable offsets
in the golden data are byte offsets and are converted here.
"""
import base64
import gzip
import json
from pathlib import Path

import pytest

from sphinxdrill.greek import orthography as o

GOLDEN = Path(__file__).parent / "golden"


def load(name):
    with gzip.open(GOLDEN / name, "rt", encoding="utf-8") as f:
        return json.load(f)


def b64(s: str) -> str:
    return base64.b64decode(s).decode("utf-8", errors="surrogateescape")


def _is_text(s: str) -> bool:
    """Golden values that are not valid UTF-8 are artefacts of the legacy code
    slicing multi-byte letters in half; there is nothing meaningful to match."""
    return not any("\udc80" <= c <= "\udcff" for c in s)


HELPERS = [r for r in load("oracle-helpers.json.gz") if _is_text(b64(r[0]))]
ACCENT = load("oracle-accent.json.gz")


@pytest.mark.parametrize("row", ACCENT, ids=lambda r: repr(r[:4]))
def test_accent_change(row):
    char, accent, breath, iota, expected = row
    assert o.accent_change(char, accent, breath, iota) == b64(expected)


def byte_to_char_pos(word: str, byte_pos: int) -> int:
    return len(word.encode()[:byte_pos].decode("utf-8", errors="surrogateescape"))


@pytest.mark.parametrize("row", HELPERS, ids=lambda r: b64(r[0]))
def test_stem_helpers(row):
    word, dictionary, scan = b64(row[0]), b64(row[1]), row[2]
    syl = o.scan_syllables(word)
    expected = [] if scan is None else [
        (b64(v), byte_to_char_pos(word, pos), long_, acc) for v, pos, long_, acc in scan
    ]
    got = [(s.vowel, s.pos, s.long, s.accent) for s in syl._rev]
    assert got == expected

    clear, acute_ult, acute_penult, circ, aug, unaug = (b64(x) for x in row[3:9])
    assert o.accent_clear(word, syl) == clear
    assert o.acute_ult_stem(word, syl) == acute_ult
    assert o.acute_penult_stem(word, syl) == acute_penult
    assert o.circumflex_stem_if_long(word, syl) == circ
    if _is_text(aug):
        assert o.add_augment(word) == aug
    if _is_text(unaug):
        assert o.remove_augment(word, dictionary) == unaug
