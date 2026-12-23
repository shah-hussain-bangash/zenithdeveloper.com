"""Read-only public SEO regression checks; no credentials or analytics.
Run: python phase_260_public_seo_checks.py --self-test
     python phase_260_public_seo_checks.py
"""
import argparse
import sys
import unittest
from html.parser import HTMLParser
from urllib.parse import urljoin, urlsplit
from urllib.request import Request, urlopen

BASE = "https://zenithdeveloper.com/"
GUIDE = BASE + "best-dubai-property-for-investors-uae/"
LEGACY = BASE + "projects/marble-arch-tower/"
PORTFOLIO = BASE + "residential-and-commercial-projects-in-dubai/"
CALCULATORS = (
    "/dubai-property-purchase-cost-calculator/",
    "/dubai-property-rental-yield-calculator/",
)

class Signals(HTMLParser):
    def __init__(self):
        super().__init__()
        self.canonical = []
        self.robots = []
        self.links = []
        self.h1_count = 0

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "link" and "canonical" in (a.get("rel") or "").lower().split():
            self.canonical.append(a.get("href", ""))
        if tag == "meta" and (a.get("name") or "").lower() in ("robots", "googlebot"):
            self.robots.append(a.get("content", ""))
        if tag == "a" and a.get("href"):
            self.links.append(a["href"])
        if tag == "h1":
            self.h1_count += 1

def check_guide(html, url=GUIDE, header_robots=""):
    s = Signals()
    s.feed(html)
    absolute_links = {urljoin(url, link) for link in s.links}
    robots = " ".join([*s.robots, header_robots]).lower()
    return {
        "guide canonical": len(s.canonical) == 1 and urljoin(url, s.canonical[0]) == GUIDE,
        "guide not noindex": "noindex" not in robots and "none" not in robots,
        "guide has H1": s.h1_count >= 1,
        **{f"guide links {path}": urljoin(BASE, path) in absolute_links for path in CALCULATORS},
    }

def check_legacy(final_url, html):
    actual, expected = urlsplit(final_url), urlsplit(PORTFOLIO)
    return {
        "legacy reaches matching portfolio": (actual.scheme, actual.netloc, actual.path)
        == (expected.scheme, expected.netloc, expected.path),
        "portfolio contains Marble Arch Tower": "marble arch tower" in html.lower(),
    }

def fetch(url):
    req = Request(url, headers={"User-Agent": "Zenith-public-SEO-regression/1.0"})
    with urlopen(req, timeout=20) as resp:
        if urlsplit(resp.geturl()).netloc != urlsplit(BASE).netloc:
            raise ValueError("Unexpected destination outside Zenith domain")
        if resp.status != 200:
            raise ValueError("Expected HTTP 200 final response")
        return resp.geturl(), resp.read(5_000_000).decode("utf-8", "replace"), resp.headers.get("X-Robots-Tag", "")

class Fixtures(unittest.TestCase):
    def test_good_guide(self):
        html = f'<link rel="canonical" href="{GUIDE}"><h1>Guide</h1>' + "".join(
            f'<a href="{path}">Calculator</a>' for path in CALCULATORS
        )
        self.assertTrue(all(check_guide(html).values()))

    def test_bad_guide(self):
        checks = check_guide('<meta name="robots" content="noindex"><h1>Guide</h1>')
        self.assertFalse(checks["guide not noindex"])
        self.assertFalse(checks["guide canonical"])
        self.assertFalse(checks[f"guide links {CALCULATORS[0]}"])

    def test_legacy(self):
        self.assertTrue(all(check_legacy(PORTFOLIO + "#zr-portfolio", "Marble Arch Tower").values()))
        self.assertFalse(check_legacy(BASE, "Marble Arch Tower")["legacy reaches matching portfolio"])

    def test_header_robots(self):
        self.assertFalse(check_guide("", header_robots="noindex")["guide not noindex"])

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--self-test", action="store_true")
    args = parser.parse_args()
    if args.self_test:
        suite = unittest.defaultTestLoader.loadTestsFromTestCase(Fixtures)
        return 0 if unittest.TextTestRunner(verbosity=2).run(suite).wasSuccessful() else 1
    try:
        guide_url, guide_html, robots = fetch(GUIDE)
        legacy_url, portfolio_html, _ = fetch(LEGACY)
        checks = {**check_guide(guide_html, guide_url, robots), **check_legacy(legacy_url, portfolio_html)}
    except Exception as exc:
        print(f"UNVERIFIED: public fetch failed ({type(exc).__name__})", file=sys.stderr)
        return 2
    for label, passed in checks.items():
        print(f"{'PASS' if passed else 'FAIL'} {label}")
    return 0 if all(checks.values()) else 1

if __name__ == "__main__":
    sys.exit(main())
