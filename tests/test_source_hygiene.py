"""Guard against Greek 'tonos' characters sneaking into the source.

See tools/fix_oxia.py: the legacy code only ever used the oxia code points.
"""
from pathlib import Path

from tools.fix_oxia import TONOS_TO_OXIA

ROOT = Path(__file__).parent.parent


def test_no_tonos_characters():
    offenders = []
    for path in list((ROOT / "sphinxdrill").rglob("*.py")) + list((ROOT / "tests").rglob("*.py")):
        text = path.read_text(encoding="utf-8")
        for ch in TONOS_TO_OXIA:
            if ch in text and path.name != "test_source_hygiene.py":
                offenders.append((str(path.relative_to(ROOT)), hex(ord(ch))))
    assert not offenders, f"run tools/fix_oxia.py: {offenders}"
