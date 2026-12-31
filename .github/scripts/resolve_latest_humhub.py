"""Resolve the highest published, stable HumHub release to an immutable commit."""
import json
import os
import re
import subprocess
import sys
from pathlib import Path

REPOSITORY = "humhub/humhub"
STABLE_TAG = re.compile(r"v(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)")
COMMIT_SHA = re.compile(r"[0-9a-f]{40}")
MINIMUM = (1, 19, 0)
PAGE_SIZE = 100
MAX_PAGES = 100
MAX_TAG_DEPTH = 8


def gh_api(path):
    result = subprocess.run(
        ["gh", "api", "--method", "GET", path],
        check=True, capture_output=True, text=True, timeout=30,
    )
    return json.loads(result.stdout)


def select_stable_release(releases):
    candidates = []
    for release in releases:
        if not isinstance(release, dict):
            raise ValueError("Ungültiger Release-Eintrag")
        if release.get("draft") is not False or release.get("prerelease") is not False:
            continue
        tag = release.get("tag_name")
        if not isinstance(tag, str):
            raise ValueError("Stabiler Release ohne gültigen Tag")
        match = STABLE_TAG.fullmatch(tag)
        if match:
            version = tuple(map(int, match.groups()))
            if version >= MINIMUM:
                candidates.append((version, tag))
    if not candidates:
        raise ValueError("Kein veröffentlichter stabiler HumHub-Release ab 1.19.0")
    return max(candidates)[1]


def fetch_releases(api):
    releases = []
    for page in range(1, MAX_PAGES + 1):
        batch = api(f"repos/{REPOSITORY}/releases?per_page={PAGE_SIZE}&page={page}")
        if not isinstance(batch, list):
            raise ValueError("Release-Antwort ist keine Liste")
        releases.extend(batch)
        if len(batch) < PAGE_SIZE:
            return releases
    raise ValueError("Release-Paginierung nicht vollständig")


def resolve_tag(api, tag):
    if STABLE_TAG.fullmatch(tag) is None:
        raise ValueError("Ungültiger Release-Tag")
    ref = api(f"repos/{REPOSITORY}/git/ref/tags/{tag}")
    if not isinstance(ref, dict) or ref.get("ref") != f"refs/tags/{tag}":
        raise ValueError("Tag-Referenz stimmt nicht mit dem Release überein")
    target = ref.get("object")
    seen = set()
    for _ in range(MAX_TAG_DEPTH + 1):
        if not isinstance(target, dict):
            raise ValueError("Ungültiges Git-Objekt")
        sha = target.get("sha")
        kind = target.get("type")
        if not isinstance(sha, str) or COMMIT_SHA.fullmatch(sha) is None:
            raise ValueError("Ungültige Git-Objekt-ID")
        if kind == "commit":
            return sha
        if kind != "tag" or sha in seen:
            raise ValueError("Release-Tag kann nicht auf einen Commit aufgelöst werden")
        seen.add(sha)
        annotated = api(f"repos/{REPOSITORY}/git/tags/{sha}")
        if not isinstance(annotated, dict) or annotated.get("sha") != sha:
            raise ValueError("Annotierter Tag stimmt nicht mit der Objekt-ID überein")
        target = annotated.get("object")
    raise ValueError("Zu viele verschachtelte Release-Tags")


def resolve_latest(api=gh_api):
    tag = select_stable_release(fetch_releases(api))
    return tag[1:], resolve_tag(api, tag)


def main():
    try:
        version, commit = resolve_latest()
        print(f"Neuester stabiler HumHub-Release: {version} ({commit})")
        if output := os.environ.get("GITHUB_OUTPUT"):
            with Path(output).open("a", encoding="utf-8") as file:
                file.write(f"version={version}\ncommit={commit}\n")
        if summary := os.environ.get("GITHUB_STEP_SUMMARY"):
            with Path(summary).open("a", encoding="utf-8") as file:
                file.write(f"### Neuester stabiler HumHub-Release: {version}\n\n"
                           f"Git-Commit: \x60{commit}\x60\n")
        return 0
    except (ValueError, OSError, subprocess.SubprocessError) as error:
        print(f"Release-Ermittlung nicht erfolgreich: {error}", file=sys.stderr)
        return 1


if __name__ == "__main__":
    sys.exit(main())
