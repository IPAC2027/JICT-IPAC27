***Directory SPC_tools:***

Set of tool to help the Scientific Program Committee.

**Local access and configuration**

The `SPC_tools` entry in `conference-config.php` (per conference, not in `config.php`)
registers these pages in the JICT tool list:
the main `index.php` shows a "SPC tools" link (`default_page`), which opens
`SPC_tools/index.php`, the hub linking to `vote.php`, `myvotes.php` and
`count_votes.php`. Locally, start `php -S localhost:8000` from the repository root
and open http://localhost:8000/.

Roles are Indico event role codes, configured in two lists of the entry:

- `voter_roles` (default `SPC`, `SPM`, `SPO`): may open the pages, and their
  reviews are counted as votes by `counter.php` (`count_votes.php`, `myvotes.php`).
  Reviews by anyone else are reported as "vote by an unexpected user" and ignored.
- `admin_roles` (default `JAD`): may open the pages but are not counted as voters.

`allow_roles`, used by the login check, is built from the two lists right after the
entry; don't edit it directly. Roles are read at login and kept in the session:
after changing the event, the lists or a user's roles, log out (`?cmd=logout`) and
log in again. Voters only need reviewer rights on their tracks in Indico; reading
the abstracts uses the API token, whose owner needs event management rights.

Set `votes_to_cast_by_MC` to eight quotas, ordered MC1–MC8. Without this entry every SPC page (and the
`IPAC26/` pages) stops with "App (SPC_tools) undefined!".
Each quota applies separately to first
and second choices, and the counters warn rather than enforce limits.

The global Indico event ID, API token, and OAuth credentials must be configured.
Check the target event before voting: votes immediately update Indico reviews.
The data and cache directories must be writable. `autoconfig.php` discovers and
caches the review question IDs and tracks; initial discovery requires access to
the Indico review forms and track management page.

**vote.php**
Page to allows the SPC top vote on the abstracts.
This page requires PHP to work properley.

PHP reads the list of abstracts (without cache) and extracts the vote for each of them.
Eacxh abstract is a row of a table with 2 buttons allowing to vote. When one of these buttons is clicked a javacsript function is calle dto allow to cast of vote. The vote is recorded by making a POST request to record_vote.php. Then a javacsript function is called to update the row.

Comments can also be posted by adding a comment, using javascript to send the comment by a POST request to the record_comment.php script.

The votes summary table and the counters in the navigation bar are populated by the javacsript function count_votes() it is called automatically after the page is loaded and after an abstract is refreshed.

Configuration: For this page to work, the question numbers for 1st choice and 2nd choice must be found in the source code of an abstract page. This could be automated.

Troubleshooting: in case of problems check at the top of the page, below the conference logo that the user name is correctly displayed. The line below the username will give debug information as well as the javascript console and the color of the row on which the action was performed.

Features to be added: 
- Option to work without javascript. 
- Add the possibility to do track changes.
- Autoconfig for the question numbers.
- Create a page summarizing the votes by SPC member.
- Create a page ranking the abstracts by votes in each MC.
