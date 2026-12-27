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
   `curl -s 'localhost:8000/latin.php?paradigm=accendo' | head`.
3. Compare old and new while nginx still serves the old site:
   `python3 deploy/compare_sites.py https://sphinx.metameat.net http://127.0.0.1:8000`.
   Expected: every Latin page identical; Greek pages identical except the ones the PHP 8 upgrade
   broke (the script lists them) and the verbs whose data typos were fixed (see `tests/README.md`).
4. Edit the nginx config of `sphinx.metameat.net` as shown in `nginx-sphinx.conf` (your current
   block plus one `location`; `deploy.sh` has already installed the proxy snippet it includes).
   `sudo nginx -t && sudo systemctl reload nginx`, then check the live site in a browser.
   (If the GitHub repo is private, clone it with a deploy key instead of the https URL.)

Leave `/home/mastodon/metameat/public/sphinx` as it is: nginx keeps serving the images, help page
and old data files from there, and it is the rollback.

## Updating
`sudo bash deploy/deploy.sh` from the checkout (pulls, reinstalls, restarts).

## Rolling back
Remove (or comment out) the new `location` and reload nginx; the PHP code is untouched.  The Python
service can stay running (it only listens on localhost).

## Differences a visitor could notice
* Greek paradigms that PHP 8 rendered wrongly (doubled stems) or with HTTP 500 are now correct.
* Corrected data typos (δηλόω, πίμπλημι, ἐλαύνω, the duplicate Latin `defendo`, German εἰμί/οἶδα layout).
* The drill works again; it is rewritten, so its HTML differs in detail from the PHP's.
* Nothing else changes for visitors: static files, the old `.txt`/`.zip` downloads and any other
  `.php` file are still served by nginx / PHP-FPM from the existing directory.
