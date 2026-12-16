# Cache migration — recovery gate checkpoint

Website: https://zenithdeveloper.com/
Date: 16 December 2026.

Prior diagnosis: Apache host; existing NitroPack had zero optimized pages and exhausted resource limits. Existing page-cache and object-cache drop-ins reported by WordPress. Persistent object cache and opcode cache recommendations unresolved. Avoid overlapping page cache engines.

Authorized plan: full backup, retain NitroPack for rollback, use official free WP Super Cache with conservative Simple mode, exclude authenticated and dynamic requests where needed, test cache and public functionality, then measure mobile and desktop Lighthouse.

Actual actions:
- Initiated a manual UpdraftPlus backup with database and files both selected, using local server storage (no external backup storage configured).
- Checked log progress, refreshed the dashboard and rescanned local backup archives. A new complete recovery set did not appear in the available backup list. A temporary admin dashboard connection error cleared; public homepage loaded in browser. No backup success or restored test claimed.
- Identified WP Super Cache 3.1.7, by Automattic, in the official WordPress installer; installer reported compatibility. Not installed or activated.
- NitroPack remains active; no cache drop-in files or server configuration changed. No purchase, no plugin deletion, no new performance result claimed.

Next gate: verify fresh backup entry with database, plugins, themes, uploads and other files before switching production cache. If backup cannot complete, request hosting-level recovery point or investigate UpdraftPlus failure. After verified backup, deactivate existing plugin without deleting, check drop-in conflicts, configure Simple mode only if safe, check cache test and canonical, project links and form visibility. Retest mobile/desktop Lighthouse; no lead submissions without authorization. Roll back if site malfunction occurs.
