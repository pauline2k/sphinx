"""Latin principal-parts data."""
import csv
from dataclasses import dataclass
from pathlib import Path

DATA_DIR = Path(__file__).resolve().parent.parent / "data"
MISSING = "-"   # a principal part that does not exist
IRREGULAR = 5   # class code of sum, possum, eo, fero, volo, nolo, malo


@dataclass(frozen=True)
class Verb:
    parts: tuple          # the four principal parts, as strings; "-" if absent
    gloss: str            # English or German meaning, from the data file
    klass: int            # conjugation: 1-4, 0 = third conjugation in -io, 5 = irregular
    row: int              # 1-based position in the data file

    @property
    def dictionary(self) -> str:
        return self.parts[0]

    @property
    def infinitive(self) -> str:
        return self.parts[1]

    @property
    def perfect(self) -> str:
        return self.parts[2]

    @property
    def supine(self) -> str:
        return self.parts[3]

    @property
    def is_deponent(self) -> bool:
        """Verbs whose dictionary form ends in -or have no active forms."""
        return self.dictionary.endswith("or")


def load_verbs(lang: str = "en") -> list:
    """Load the verbs, with glosses in ``lang`` ("en" or "de").

    ``row`` numbers the verbs from 1 in file order: the legacy site's
    ``?paradigm=<number>`` links used the line number in its data file, whose
    first line was a placeholder.
    """
    verbs = []
    with open(DATA_DIR / "latin_verbs.csv", encoding="utf-8", newline="") as f:
        for row, record in enumerate(csv.DictReader(f), start=1):
            parts = tuple(record[f"part{i}"] for i in range(1, 5))
            verbs.append(Verb(parts, record[f"gloss_{lang}"], int(record["class"]), row))
    return verbs
