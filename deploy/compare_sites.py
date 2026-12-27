"""Compare two running copies of the site page by page (old PHP vs new Python).

    python3 deploy/compare_sites.py https://sphinx.metameat.net http://127.0.0.1:8000

Fetches the verb list and every paradigm page of the four sites from both and reports pages that
differ.  Needs only the standard library; makes about 500 requests per host.
"""
import re
import sys
import urllib.error
import urllib.request

SCRIPTS = ["sphinx.php", "sphinx-de.php", "latin.php", "latin-de.php"]


def fetch(url):
    try:
        with urllib.request.urlopen(url, timeout=30) as r:
            return r.status, r.read()
    except urllib.error.HTTPError as e:
        return e.code, b""


def main(old, new):
    totals = {"same": 0, "different": 0, "old error": 0, "new error": 0}
    for script in SCRIPTS:
        _, index = fetch(f"{old}/{script}?paradigms")
        keys = re.findall(rb"\?paradigm=(\S+) target", index)
        print(f"{script}: {len(keys)} verbs in the old index")
        for key in keys:
            q = f"{script}?paradigm={key.decode('latin-1')}"
            (so, bo), (sn, bn) = fetch(f"{old}/{q}"), fetch(f"{new}/{q}")
            if so != 200:
                kind = "old error"
            elif sn != 200:
                kind = "new error"
            elif bo == bn:
                kind = "same"
            else:
                kind = "different"
            totals[kind] += 1
            if kind != "same":
                print(f"  {kind}: {q} (old {so}, new {sn})")
    print(totals)


if __name__ == "__main__":
    main(*(a.rstrip("/") for a in sys.argv[1:3]))
