# Tests and golden data

The golden data in `tests/golden/` was produced from the legacy PHP program (`legacy/`), so the Python
rewrite can be checked against it form by form.

* `oracle-greek*.json.gz`, `oracle-latin*.json.gz` - every form `return_verb_form()` produces for
  every verb x voice x tense x mood x person, from the English (`*.json.gz`) and German (`*-de`)
  data files.  Rows are `[dictionary form, voice, tense, mood, person, base64(output)]`.
* `oracle-helpers.json.gz`, `oracle-accent.json.gz` - behaviour of the legacy Greek helper
  functions (accent_scanner, add_augment, ...) over every stem the engine can reach.

**PHP version.** The legacy site now runs PHP 8, whose `substr()` / `count()` semantics changed and
broke ~90 of 105 Greek paradigms (some even return HTTP 500).  The golden data therefore comes from
the *original* code run under PHP 8 with two shims that restore PHP 5 behaviour
(`substr($s, $i, null)` is "" and `count(null)` is 0).  Latin output is the same under PHP 5 and 8
and matches the live site byte for byte.

## Deliberate deviations from the legacy output
The golden data was edited in place for these, and nothing else:
* **ἐλαύνω (en and de data):** the data files spelled the perfect `ελήλακα` with an unmarked ε, so
  the legacy paradigm showed `ελήλακα, ελήλακας...` and a garbled pluperfect (`εκη, εκης...`); the
  middle/passive pluperfect also got a spurious augment (`ἠληλάμην`).  The packaged data now has
  `ἐλήλακα`, and the pluperfect of perfects that already carry the Attic reduplication
  (`ἐλήλακα`, `ἐλήλαμαι`, like `εἶρηκα`, `εἶρημαι`) is formed without a further augment
  (`ἐληλάκη`, `ἐληλάμην`).  135 rows and the paradigm page (number 34) changed in each dataset.
* **Data typos fixed when the English and German data files were merged into one file per
  language** (`sphinxdrill/data/greek_verbs.csv`, `latin_verbs.csv`, with `gloss_en` / `gloss_de`
  columns):
  * German file: tonos instead of oxia in δηλόω, δηλώσω and ἐλεύσομαι.  The engine silently failed
    to recognise δηλόω as a contract verb, and garbled the future of ἐλεύσομαι (ἔρχομαι), so the
    German paradigms of those two verbs differed from the English ones.  Now both languages give
    identical forms for every verb (the golden German data was updated: δηλόω, ἔρχομαι).
  * Both files: δηλόω's aorist passive was `ἐδελώσθην` (English) / `ἐδελώθην` (German); it is now
    `ἐδηλώθην`.
  * English file: πίμπλημι's aorist was `έπλησα` (no breathing mark); now `ἔπλησα`, as in the
    German file.
  * English Latin file: `defendo` was listed twice, which doubled it in the index and the drill's
    random choice; the duplicate (and its paradigm page, and the bogus empty last link of the
    Latin index) is gone from the golden data.
* **German paradigm page, εἰμί and οἶδα:** the German page omitted the middle (and passive)
  sections for these two verbs, whereas the English page shows the middle future (ἔσομαι, εἴσομαι)
  and, for οἶδα/εἰμί, nothing else.  The German page now has the same layout as the English one
  (pages 32 and 67 of the German golden pages were regenerated).
* **Spacer image:** the menu/drill pages referenced a non-existent `sphinx.gif` for spacing; they now
  use the bundled `clear.gif` (only the `pages-menus` golden file changed).
