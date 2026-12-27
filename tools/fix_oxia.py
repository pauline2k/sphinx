"""Rewrite Greek 'tonos' vowels to the 'oxia' code points, in place.

The legacy data and code use the Greek Extended oxia characters (U+1F71 ...)
and *never* the Greek tonos characters (U+03AC ...).  They look identical but
are different code points, and the drill's output has to match the legacy output
character for character.  Anything typed or pasted by hand tends to come out as
tonos, so run this over new source files:

    python3 tools/fix_oxia.py sphinxdrill tests tools    # directories or single files
"""
import sys
from pathlib import Path

TONOS_TO_OXIA = {
    "\u03ac": "\u1f71",
    "\u03ad": "\u1f73",
    "\u03ae": "\u1f75",
    "\u03af": "\u1f77",
    "\u03cc": "\u1f79",
    "\u03cd": "\u1f7b",
    "\u03ce": "\u1f7d",
}
TABLE = str.maketrans(TONOS_TO_OXIA)

if __name__ == "__main__":
    changed = 0
    for root in sys.argv[1:]:
        root = Path(root)
        for path in ([root] if root.is_file() else root.rglob("*")):
            if path.name == "fix_oxia.py":
                continue
            if path.suffix not in {".py"} or not path.is_file():
                continue
            text = path.read_text(encoding="utf-8")
            fixed = text.translate(TABLE)
            if fixed != text:
                path.write_text(fixed, encoding="utf-8")
                print("fixed", path)
                changed += 1
    print(changed, "file(s) changed")
