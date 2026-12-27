"""Compare the Python Latin engine with the legacy oracle, block by block.

    python3 -m tools.diff_latin                       # summary of every block
    python3 -m tools.diff_latin -v ACT -t PRES        # one block, with mismatches
    python3 -m tools.diff_latin -v PASS -t FUT -m IND --verb amo --limit 50
    python3 -m tools.diff_latin --dataset de          # German data file
"""
import argparse
import collections

from sphinxdrill.latin.forms import NOT_VALID, verb_form
from sphinxdrill.latin.verbs import load_verbs
from tools.oracle import load_forms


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
    for verb, voice, tense, mood, person, expected in load_forms("latin", a.dataset):
        if (a.voice and voice != a.voice) or (a.tense and tense != a.tense) \
                or (a.mood and mood != a.mood) or (a.verb and verb != a.verb):
            continue
        if expected == "keine gültige Form":
            expected = NOT_VALID
        key = (voice, tense, mood)
        total[key] += 1
        got = verb_form(voice, tense, mood, None if person == "x" else person, verbs[verb])
        if got != expected:
            bad[key] += 1
            if shown < a.limit:
                shown += 1
                print(f"{verb} {voice} {tense} {mood} {person}: expected {expected!r} got {got!r}")
    print()
    for key in sorted(total):
        flag = "ok " if not bad[key] else "BAD"
        print(f"{flag} {'/'.join(key):16} {total[key] - bad[key]:5}/{total[key]:5}")
    print(f"TOTAL mismatches: {sum(bad.values())} of {sum(total.values())}")


if __name__ == "__main__":
    main()
