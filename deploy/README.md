# Deploying on EC2 (Ubuntu + nginx) as a drop-in for the PHP site

The old site is nginx + PHP.  The Python app answers the **same URLs** (`/sphinx.php`,
`/sphinx-de.php`, `/latin.php`, `/latin-de.php`, with `?paradigms`, `?paradigm=...` and the drill
form posts), so nothing that links to the site has to change.  Only nginx's handling of those four
paths changes: instead of PHP-FPM they are proxied to gunicorn on 127.0.0.1:8000.

Files here: `sphinxdrill.service` (systemd), `nginx-sphinx.conf` + `sphinxdrill-proxy.conf` (the
location blocks and the proxy snippet),
`deploy.sh` (install / update, idempotent), `requirements.txt` (gunicorn, pinned),
`compare_sites.py` (old vs new check).

## First time
1. On the server (as a sudoer): `sudo apt install python3-venv git`, then
   `sudo REPO=https://github.com/pauline2k/sphinx.git bash deploy/deploy.sh` (clone the repo first,
   or run the script from a checkout; it installs to `/opt/sphinxdrill`, creates the `sphinxdrill`
   system user and venv, installs and starts the service).
2. Before touching nginx, check the new app directly:
   `curl -s localhost:8000/latin.php?paradigm=amo | head`.
3. In the existing nginx server block for `sphinx.metameat.net`, replace the PHP handling of those
   four files with the blocks in `nginx-sphinx.conf` (keep `root` and the static-file handling as
   they are).  `sudo nginx -t && sudo systemctl reload nginx`.
4. Compare: `python3 deploy/compare_sites.py https://sphinx.metameat.net http://127.0.0.1:8000`
   *before step 3* (old site vs new app).  Expected: every Latin page identical; Greek pages
   identical except the ones the PHP 8 upgrade broke (the script lists them) and the verbs whose
   data typos were fixed (see `tests/README.md`).

## Updating
`sudo bash deploy/deploy.sh` from the checkout (pulls, reinstalls, restarts).

## Rolling back
Put the old PHP location blocks back and reload nginx; the PHP code is untouched.  The Python
service can stay running (it only listens on localhost).

## Differences a visitor could notice
* Greek paradigms that PHP 8 rendered wrongly (doubled stems) or with HTTP 500 are now correct.
* Corrected data typos (δηλόω, πίμπλημι, ἐλαύνω, the duplicate Latin `defendo`, German εἰμί/οἶδα layout).
* The drill works again; it is rewritten, so its HTML differs in detail from the PHP's.
* The old site also served `principalparts.txt`, `latinparts.txt`, `sphinx.zip` etc. as plain
  files.  They are not served now (they are in `legacy/`; the live data is in
  `sphinxdrill/data/`).  Add a `location` with `alias` if anything still needs them.
