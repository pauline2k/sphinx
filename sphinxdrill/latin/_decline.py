"""Endings of the participles and the gerundive, indexed by the legacy "selector" 0-17
(the 18 cells of the declension table on the paradigm page).  An out-of-range
selector gives the bare stem, as in the legacy code."""

_ENDINGS_12 = ("us", "a", "um", "um", "am", "i", "ae", "o", "ae", "a", "i", "ae",
               "a", "os", "as", "orum", "arum", "is")
_ENDINGS_3 = ("s", "s", "s", "tem", "tem", "tis", "tis", "ti", "ti", "ti", "tes", "tes",
              "tia", "tes", "tes", "tium", "tium", "tibus")


def _pick(endings, selector):
    return endings[selector] if 0 <= selector < len(endings) else ""


def decline_12(root: str, selector: int) -> str:
    """Decline an adjective in -us (the root ends in "us", which is dropped)."""
    return root[:-2] + _pick(_ENDINGS_12, selector)


def decline_3(root: str, selector: int) -> str:
    """Decline a present participle (the root ends in "ns", whose "s" is dropped)."""
    return root[:-1] + _pick(_ENDINGS_3, selector)
