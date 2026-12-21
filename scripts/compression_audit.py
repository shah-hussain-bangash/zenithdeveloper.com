#!/usr/bin/env python3
"""Read-only HTTP compression/cache audit (stdlib only). Not a Lighthouse test."""
import argparse
import json
import time
import unittest
from urllib.request import Request, urlopen
from urllib.parse import urlsplit
from datetime import datetime, timezone

DEFAULT_URLS = [
    "https://zenithdeveloper.com/",
    "https://zenithdeveloper.com/dubai-real-estate-investment-opportunities/",
    "https://zenithdeveloper.com/manarina/",
]
MAX_BYTES = 10 * 1024 * 1024

def probe(url, accept_encoding, timeout=20):
    started = time.monotonic()
    req = Request(url, headers={
        "Accept-Encoding": accept_encoding,
        "User-Agent": "Zenith-Performance-Audit/1.0",
        "Accept": "text/html,application/xhtml+xml",
    })
    with urlopen(req, timeout=timeout) as response:
        ttfb = round((time.monotonic() - started) * 1000)
        raw = response.read(MAX_BYTES + 1)
        if len(raw) > MAX_BYTES:
            raise ValueError("Response exceeded 10 MiB safety limit")
        return {
            "status": response.status,
            "final_url": response.geturl(),
            "accept_encoding": accept_encoding,
            "content_encoding": response.headers.get("Content-Encoding", "identity").lower(),
            "content_type": response.headers.get("Content-Type", ""),
            "cache_control": response.headers.get("Cache-Control", ""),
            "vary": response.headers.get("Vary", ""),
            "age": response.headers.get("Age", ""),
            "raw_body_bytes": len(raw),
            "headers_received_ms": ttfb,
        }

def compare(identity, compressed):
    comparable = (
        identity["status"] == compressed["status"] == 200
        and identity["final_url"] == compressed["final_url"]
        and "text/html" in identity["content_type"].lower()
        and "text/html" in compressed["content_type"].lower()
        and identity["content_encoding"] == "identity"
    )
    enabled = compressed["content_encoding"] in {"gzip", "br", "deflate"}
    size = identity["raw_body_bytes"]
    return {
        "comparable_html_responses": comparable,
        "compression_negotiated": enabled,
        "observed_byte_reduction_pct": (
            round(100 * (size - compressed["raw_body_bytes"]) / size, 1)
            if comparable and enabled and size else None
        ),
        "note": "Separate GETs; dynamic HTML may differ. Raw body bytes, not total network transfer or CWV.",
    }

def audit(url):
    if urlsplit(url).scheme not in {"http", "https"}:
        raise ValueError("Expected HTTP(S) URL")
    a = probe(url, "identity")
    b = probe(url, "gzip, br, deflate")
    return {"url": url, "identity": a, "compression_requested": b, "comparison": compare(a, b)}

class ComparisonTests(unittest.TestCase):
    def setUp(self):
        self.a = {"status": 200, "final_url": "https://example.test/",
                  "content_type": "text/html", "content_encoding": "identity",
                  "raw_body_bytes": 1000}

    def test_gzip_reduction(self):
        b = dict(self.a, content_encoding="gzip", raw_body_bytes=200)
        self.assertEqual(compare(self.a, b)["observed_byte_reduction_pct"], 80.0)

    def test_no_compression(self):
        out = compare(self.a, self.a)
        self.assertFalse(out["compression_negotiated"])
        self.assertIsNone(out["observed_byte_reduction_pct"])

    def test_non_html(self):
        b = dict(self.a, content_encoding="br", content_type="image/png")
        self.assertFalse(compare(self.a, b)["comparable_html_responses"])

    def test_different_destination(self):
        b = dict(self.a, content_encoding="gzip", final_url="https://example.test/other")
        self.assertIsNone(compare(self.a, b)["observed_byte_reduction_pct"])

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("urls", nargs="*", default=DEFAULT_URLS)
    parser.add_argument("--self-test", action="store_true")
    args = parser.parse_args()
    if args.self_test:
        suite = unittest.defaultTestLoader.loadTestsFromTestCase(ComparisonTests)
        return 0 if unittest.TextTestRunner(verbosity=2).run(suite).wasSuccessful() else 1
    results = []
    failed = False
    for url in args.urls:
        try:
            results.append(audit(url))
        except (OSError, ValueError) as exc:
            failed = True
            results.append({"url": url, "error": str(exc)})
    print(json.dumps({"captured_utc": datetime.now(timezone.utc).isoformat(),
                      "results": results}, indent=2))
    return int(failed)

if __name__ == "__main__":
    raise SystemExit(main())
