"""Helpers shared by the active and passive conjugations."""

ACTIVE_PERSONAL = ("m", "s", "t", "mus", "tis", "nt")        # after a tense stem
PASSIVE_PERSONAL = ("r", "ris", "tur", "mur", "mini", "ntur")


def pick(endings: tuple, person: int) -> str:
    """The ending for this person, or "" if the table has none (e.g. the
    imperative has only 2 forms; the legacy code then leaves the bare stem)."""
    return endings[person] if 0 <= person < len(endings) else ""
