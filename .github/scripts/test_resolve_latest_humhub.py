import unittest
from unittest.mock import patch

import resolve_latest_humhub as resolver


def release(tag, draft=False, prerelease=False):
    return {"tag_name": tag, "draft": draft, "prerelease": prerelease}


class ResolveReleaseTests(unittest.TestCase):
    def test_semantic_highest_and_parallel_older_release(self):
        entries = [release("v1.19.2"), release("v1.19.10"), release("v1.19.9"),
                   release("v1.18.99"), release("v1.20.0", prerelease=True)]
        self.assertEqual(resolver.select_stable_release(entries), "v1.19.10")

    def test_excludes_draft_and_nonstable_tags(self):
        entries = [release("v1.19.6"), release("v1.21.0", draft=True),
                   release("v1.20.0-beta.1"), release("v1.20.0-rc1")]
        self.assertEqual(resolver.select_stable_release(entries), "v1.19.6")

    def test_future_stable_release(self):
        self.assertEqual(resolver.select_stable_release(
            [release("v1.19.99"), release("v1.20.0")]), "v1.20.0")

    def test_no_stable_release_fails(self):
        with self.assertRaises(ValueError):
            resolver.select_stable_release([release("v1.18.9"), release("v1.20.0", prerelease=True)])

    def test_paginated_lookup(self):
        sha = "a" * 40
        calls = []
        def api(path):
            calls.append(path)
            if path.endswith("page=1"):
                return [release("v1.19.2"), release("v1.19.3")]
            if path.endswith("page=2"):
                return [release("v1.19.6")]
            if path.endswith("tags/v1.19.6"):
                return {"ref": "refs/tags/v1.19.6", "object": {"type": "commit", "sha": sha}}
            self.fail(path)
        with patch.object(resolver, "PAGE_SIZE", 2):
            self.assertEqual(resolver.resolve_latest(api), ("1.19.6", sha))
        self.assertEqual(len(calls), 3)

    def test_annotated_tag_resolves_to_commit(self):
        annotated_sha, commit_sha = "b" * 40, "c" * 40
        def api(path):
            if path.endswith("tags/v1.19.6"):
                return {"ref": "refs/tags/v1.19.6", "object": {"type": "tag", "sha": annotated_sha}}
            if path.endswith(annotated_sha):
                return {"sha": annotated_sha, "object": {"type": "commit", "sha": commit_sha}}
            self.fail(path)
        self.assertEqual(resolver.resolve_tag(api, "v1.19.6"), commit_sha)

    def test_wrong_tag_ref_fails(self):
        with self.assertRaises(ValueError):
            resolver.resolve_tag(lambda _: {"ref": "refs/tags/v1.19.5",
                                           "object": {"type": "commit", "sha": "a" * 40}}, "v1.19.6")

    def test_invalid_sha_fails(self):
        with self.assertRaises(ValueError):
            resolver.resolve_tag(lambda _: {"ref": "refs/tags/v1.19.6",
                                           "object": {"type": "commit", "sha": "master"}}, "v1.19.6")

    def test_unavailable_release_api_fails(self):
        def unavailable(_):
            raise OSError("API nicht erreichbar")
        with self.assertRaises(OSError):
            resolver.resolve_latest(unavailable)

    def test_unfinished_pagination_fails(self):
        with patch.object(resolver, "PAGE_SIZE", 1), patch.object(resolver, "MAX_PAGES", 2):
            with self.assertRaises(ValueError):
                resolver.fetch_releases(lambda _: [release("v1.19.6")])


if __name__ == "__main__":
    unittest.main()
