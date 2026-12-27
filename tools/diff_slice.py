"""Compare the Python Greek engine with the legacy oracle, block by block.

    python3 -m tools.diff_slice                       # summary of every block
    python3 -m tools.diff_slice -v ACT -t PRES        # one block, with mismatches
    python3 -m tools.diff_slice -v ACT -t PRES -m IND --verb ἄγω --limit 50
    python3 -m tools.diff_slice --dataset de          # German data file

Rows whose expected output is garbage (invalid UTF-8) are ignored.  Code points
are shown when two strings look the same (oxia vs tonos, etc).
"""
import argparse
import collections
import unicodedata

from sphinxdrill.greek.forms import NOT_VALID, verb_form
from sphinxdrill.greek.verbs import load_verbs
from tools.oracle import has_garbage, load_forms


def show(s):
    return s


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("-v", "--voice")
    ap.add_argument("-t", "--tense")
    ap.add_argument("-m", "--mood")
    ap.add_argument("--verb")
    ap.add_argument("--dataset", default="en", choices=["en", "de"])
    ap.add_argument("--limit", type=int, default=0, help="print this many mismatches")
    a = ap.parse_args()

    verbs = {v.dictionary: v for v in load_verbs(lang=a.dataset)}
    total = collections.Counter()
    bad = collections.Counter()
    shown = 0
    for verb, voice, tense, mood, person, expected in load_forms("greek", a.dataset):
        if (a.voice and voice != a.voice) or (a.tense and tense != a.tense) \
                or (a.mood and mood != a.mood) or (a.verb and verb != a.verb):
            continue
        if has_garbage(expected):
            continue
        if expected in ("not a valid form", "keine gültige Form"):
            expected = NOT_VALID
        key = (voice, tense, mood)
        total[key] += 1
        got = verb_form(voice, tense, mood, person, verbs[verb])
        if got != expected:
            bad[key] += 1
            if shown < a.limit:
                shown += 1
                note = ""
                if unicodedata.normalize("NFC", got) == unicodedata.normalize("NFC", expected):
                    note = "   [same after NFC: " + " ".join(f"{ord(c):x}" for c in got if ord(c) > 0x37f) + \
                           " vs " + " ".join(f"{ord(c):x}" for c in expected if ord(c) > 0x37f) + "]"
                print(f"{verb} {voice} {tense} {mood} {person}: expected {expected!r} got {got!r}{note}")
    print()
    for key in sorted(total):
        flag = "ok " if not bad[key] else "BAD"
        print(f"{flag} {'/'.join(key):16} {total[key] - bad[key]:5}/{total[key]:5}")
    print(f"TOTAL mismatches: {sum(bad.values())} of {sum(total.values())}")


if __name__ == "__main__":
    main()
