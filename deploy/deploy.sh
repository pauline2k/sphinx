#!/bin/bash
# Install or update the Sphinx drill on an Ubuntu host.  Run as root, from a checkout of the repo
# (or with REPO=<git url> to clone it).  Safe to run repeatedly.
set -euo pipefail

BASE=/opt/sphinxdrill
APP=$BASE/app

id -u sphinxdrill >/dev/null 2>&1 || useradd --system --home "$BASE" --shell /usr/sbin/nologin sphinxdrill
mkdir -p "$BASE"

if [ -d "$APP/.git" ]; then
    git -C "$APP" pull --ff-only
elif [ -n "${REPO:-}" ]; then
    git clone "$REPO" "$APP"
else
    # running from a checkout: copy it
    rsync -a --delete --exclude .git --exclude __pycache__ "$(dirname "$0")/../" "$APP/"
fi

[ -d "$BASE/venv" ] || python3 -m venv "$BASE/venv"
"$BASE/venv/bin/pip" install --quiet -r "$APP/deploy/requirements.txt"
chown -R root:root "$BASE"
chmod -R a+rX "$BASE"

install -m 644 "$APP/deploy/sphinxdrill.service" /etc/systemd/system/sphinxdrill.service
install -D -m 644 "$APP/deploy/sphinxdrill-proxy.conf" /etc/nginx/snippets/sphinxdrill-proxy.conf
systemctl daemon-reload
systemctl enable --now sphinxdrill
systemctl restart sphinxdrill
sleep 1
curl -fsS -o /dev/null http://127.0.0.1:8000/sphinx.php && echo "sphinxdrill is up on 127.0.0.1:8000"
