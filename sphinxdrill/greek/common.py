"""Helpers shared by the Greek tense/voice blocks."""


def pick(items, person: int, default=""):
    """``items[person]``, or ``default`` when the person has no entry
    (out of range, or the table holds None for it)."""
    item = items[person] if 0 <= person < len(items) else None
    return default if item is None else item


# Perfects that already carry their augment / Attic reduplication, so the
# pluperfect adds no further augment (ἐλήλακα -> ἐληλάκη, εἴρηκα -> εἰρήκη).
PERFECTS_WITH_AUGMENT = frozenset(("εἶρηκα", "εἶρημαι", "ἐλήλακα", "ἐλήλαμαι"))
