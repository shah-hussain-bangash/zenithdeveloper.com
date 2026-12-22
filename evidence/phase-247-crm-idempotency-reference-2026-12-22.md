# Phase 247 — CRM integration readiness and idempotency reference

Date: 22 December 2026 (Dubai).

## Live staging check

Reopened the existing n8n staging draft and confirmed the Odoo lookup, duplicate decision, update and create nodes are still deactivated. The draft explicitly identifies the unassigned credentials and approved test database requirement. The previously successful Phase 246 fixture execution remains visible; no new live enquiry or CRM operation was performed. No approved test database or restricted integration identity could be verified in this session. Production routing remains unchanged.

## Implemented offline reference

Source: [lead_delivery_reference.py](../tools/phase-247/lead_delivery_reference.py), commit `1b90e83d6b6e0a612b98185ebf742391e9f6e734`.

The standard-library Python/SQLite harness uses a temporary database, synthetic-only email guard and a unique request ID. It performs the storage transaction before acknowledgement, rejects a conflicting replay of the same request ID, and checks rollback/retry behavior. It makes no network requests. This is a demonstrator, not a deployed WordPress, n8n or Odoo integration.

Reproduce from repository root:

```sh
python tools/phase-247/lead_delivery_reference.py
```

Execution observed locally: Python 3.12.16, exit code 0, 7 tests passed in 0.059 seconds.

| Test | Observed |
| --- | --- |
| Durable acknowledgement with subsequent database read | PASS |
| Retry with same ID yields one record | PASS |
| Reused ID with different payload rejected | PASS |
| Simulated pre-commit failure rolls back; retry works | PASS |
| Missing name rejected | PASS |
| Non-fixture email rejected | PASS |
| Two independent request IDs remain independent | PASS |

Tests are synthetic and narrowly scoped: no concurrent stress, real external database, SMTP, consent, retention enforcement, or GA4 test was performed. Success in this local harness does not establish a successful CRM conversion, production lead delivery or production duplicate protection.

## Next gates

- Obtain a confirmed isolated Odoo test database, restricted integration identity and approved test-only notification destination. Enter credentials privately in n8n, not in the repository.
- Map authenticated server-generated submission IDs to an enforceable unique CRM key; verify durable read-back, retry behavior, conflict handling, and notification failure handling with synthetic inputs.
- Confirm retention, access, anti-spam, data minimization, monitoring and rollback before separate approval of production routing.
- Verify production submission only under explicit test authorization; reconcile confirmed CRM receipt with success-only GA4 tracking.

No private customer data, credentials, correspondence or account IDs were published.
