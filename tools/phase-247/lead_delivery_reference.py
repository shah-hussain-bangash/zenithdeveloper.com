"""Offline Phase 247 reference harness; not deployed and not an Odoo adapter.

Run: python lead_delivery_reference.py
Uses a temporary SQLite database and synthetic fixtures only. No network calls.
"""
import sqlite3
import tempfile
import unittest
import uuid
from pathlib import Path


def store_fixture(db, request_id, name, email, *, fail_before_commit=False):
    """Return an acknowledgement only after commit; replay by request ID.

    A production adapter must generate and authenticate request IDs server-side,
    validate real emails separately, and implement an approved retention policy.
    """
    if not isinstance(name, str) or not name.strip():
        raise ValueError("name required")
    if not isinstance(email, str) or not email.strip().lower().endswith("@example.invalid"):
        raise ValueError("synthetic email required")
    if str(uuid.UUID(request_id)) != request_id:
        raise ValueError("canonical request UUID required")
    name, email = name.strip(), email.strip().lower()
    with sqlite3.connect(db) as conn:
        conn.execute("BEGIN IMMEDIATE")
        conn.execute("""CREATE TABLE IF NOT EXISTS fixture_leads (
            request_id TEXT PRIMARY KEY, name TEXT NOT NULL, email TEXT NOT NULL
        )""")
        found = conn.execute(
            "SELECT name,email FROM fixture_leads WHERE request_id=?", (request_id,)
        ).fetchone()
        if found and found != (name, email):
            raise ValueError("request ID conflict")
        if not found:
            conn.execute("INSERT INTO fixture_leads VALUES (?,?,?)",
                         (request_id, name, email))
        if fail_before_commit:
            raise RuntimeError("simulated failure")
    return {"stored": True, "duplicate": bool(found)}


class StagingTests(unittest.TestCase):
    def setUp(self):
        self.temp = tempfile.TemporaryDirectory()
        self.addCleanup(self.temp.cleanup)
        self.db = Path(self.temp.name) / "test.sqlite"
        self.key = str(uuid.uuid4())
        self.name = "Synthetic fixture"
        self.email = "fixture@example.invalid"

    def submit(self, **kw):
        return store_fixture(self.db, self.key, self.name, self.email, **kw)

    def count(self):
        with sqlite3.connect(self.db) as conn:
            try:
                return conn.execute("SELECT COUNT(*) FROM fixture_leads").fetchone()[0]
            except sqlite3.OperationalError as exc:
                if "no such table" not in str(exc):
                    raise
                return 0

    def test_durable_acknowledgement(self):
        self.assertEqual(self.submit(), {"stored": True, "duplicate": False})
        self.assertEqual(self.count(), 1)

    def test_retry_no_duplicate(self):
        self.submit()
        self.assertEqual(self.submit(), {"stored": True, "duplicate": True})
        self.assertEqual(self.count(), 1)

    def test_conflicting_payload(self):
        self.submit()
        with self.assertRaises(ValueError):
            store_fixture(self.db, self.key, "Other fixture", self.email)
        self.assertEqual(self.count(), 1)

    def test_failure_rolls_back_then_retry(self):
        with self.assertRaises(RuntimeError):
            self.submit(fail_before_commit=True)
        self.assertEqual(self.count(), 0)
        self.assertTrue(self.submit()["stored"])
        self.assertEqual(self.count(), 1)

    def test_missing_name(self):
        with self.assertRaises(ValueError):
            store_fixture(self.db, self.key, "", self.email)
        self.assertEqual(self.count(), 0)

    def test_non_fixture_email(self):
        with self.assertRaises(ValueError):
            store_fixture(self.db, self.key, self.name, "fixture@example.com")
        self.assertEqual(self.count(), 0)

    def test_independent_requests(self):
        self.submit()
        store_fixture(self.db, str(uuid.uuid4()), self.name, self.email)
        self.assertEqual(self.count(), 2)


if __name__ == "__main__":
    unittest.main(verbosity=2)
