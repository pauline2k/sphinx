"""Load the golden form tables produced from the legacy PHP (see tests/README.md)."""
import base64
import gzip
import json
from pathlib import Path

GOLDEN = Path(__file__).resolve().parent.parent / "tests" / "golden"


def has_garbage(s: str) -> bool:
    """True for legacy output that is not valid UTF-8 (the old code sliced
    multi-byte letters in half for nonsensical voice/verb combinations)."""
    return any("\udc80" <= c <= "\udcff" for c in s)


def load_forms(lang: str, dataset: str = "en"):
    """Yield (dictionary_form, voice, tense, mood, person, expected) rows.

    ``expected`` is the legacy output, or the legacy "not a valid form" string.
    ``person`` is an int, or "x" for the Latin PART/GER/SUP calls that the
    legacy paradigm page made with a scalar instead of a selector array.
    """
    name = f"oracle-{lang}{'-de' if dataset == 'de' else ''}.json.gz"
    with gzip.open(GOLDEN / name, "rt", encoding="utf-8") as f:
        for verb, voice, tense, mood, person, b64 in json.load(f):
            yield (verb, voice, tense, mood, person,
                   base64.b64decode(b64).decode("utf-8", errors="surrogateescape"))
