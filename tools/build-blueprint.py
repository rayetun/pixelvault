"""Build .wordpress-org/blueprints/blueprint.json from the parts in tools/preview-seed/.

    python tools/build-blueprint.py

The seed PHP is kept as real .php files so it can be linted and edited; this
embeds it into the blueprint as runPHP steps. The `login` step goes LAST: with
it anywhere earlier, a sandbox opened in a second tab comes back logged out.

WordPress.org's importer silently drops a blueprint over 100 KB and then shows
"Missing or invalid blueprint.json file", so this fails rather than writing one.
"""
import io
import json
import os
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "tools", "preview-seed")
OUT = os.path.join(ROOT, ".wordpress-org", "blueprints", "blueprint.json")
LIMIT = 102400

def php(name):
    with io.open(os.path.join(SRC, name), encoding="utf-8") as fh:
        return fh.read()

def main():
    with io.open(os.path.join(SRC, "blueprint.base.json"), encoding="utf-8") as fh:
        bp = json.load(fh)
    bp["steps"] = list(bp["steps"]) + [
        {"step": "runPHP", "code": php("seed-media.php")},
        {"step": "runPHP", "code": php("seed-content.php")},
        {"step": "login", "username": "admin"},
    ]
    text = json.dumps(bp, indent="\t") + "\n"
    size = len(text.encode("utf-8"))
    if size > LIMIT:
        sys.exit("blueprint is %d bytes, over the %d-byte limit" % (size, LIMIT))
    with io.open(OUT, "w", encoding="utf-8", newline="\n") as fh:
        fh.write(text)
    print("%s  %d bytes (%d%% of the limit), %d steps"
          % (os.path.relpath(OUT, ROOT), size, round(size * 100.0 / LIMIT), len(bp["steps"])))

if __name__ == "__main__":
    main()
