# IPAC'26 specific tools

**Note:** these pages were written for IPAC'26 and are kept for reference. They
contain values that exist only in the IPAC'26 Indico event (95), so each page
stops if `indico_event_id` is set to any other event.

| Page | What it does | What is specific to IPAC'26 |
|---|---|---|
| `poster_sessions.php?contrib_id=...` | Reschedules a contribution to another poster day, unschedules it, or duplicates it to the student session | Session IDs (980, 1003), timetable blocks (1400, 1454, 1455, 1456, 1462), custom field 160, May 2026 dates, MC/region split by day |
| `merge_contribs_qa.php` | Merges title check results (`contribs_qa.json`) from a second server into the local file | Server address (`lal.delerue.org`); records are matched by contribution ID only. The page has no login check and does not verify the server certificate |

The poster and student session actions were part of `edit_contribution.php`,
which still shows and withdraws contributions for any conference.

**For another conference:** create `conferences/<name>/`, copy the page you need,
and replace the values above and the event check at the top. Code useful to every
conference belongs in `contribution_tools/`, which must not depend on this folder.
