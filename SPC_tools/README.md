***Directory SPC_tools:***

Set of tool to help the Scientific Program Committee.

**Local access and configuration**

The `SPC_tools` entry in `conference-config.php` (per conference, not in `config.php`)
registers these pages in the JICT tool list:
the main `index.php` shows a "SPC tools" link (`default_page`), which opens
`SPC_tools/index.php`, the hub linking to `vote.php`, `myvotes.php` and
`count_votes.php`. Locally, start `php -S localhost:8000 router.php` from the
repository root (the router blocks `data/`, `tmp/` and `logs/`, see the main README)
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
`stats.php` and `abstracts_qa.php` in `contribution_tools/`) stops with "App (SPC_tools) undefined!".
Each quota applies separately to first
and second choices, and the counters warn rather than enforce limits.

**Development only: access without OAuth, `indico_token_spc_tools`**

For local development and tests. Never create this file on a public server; use OAuth there.

If `indico_oauth` has no `client_id`, create `conference-secrets-local.php` in the
repository root (gitignored, loaded by `config.php` if it exists) with a personal
Indico API token:

    <?php
    $cws_config['global']['indico_token_spc_tools'] ='indp_...';

Create the token at `<indico_server_url>/user/tokens/` with the scopes "User information
(read only)" and "Everything (all methods)". Its owner needs one of the `voter_roles`
or `admin_roles`. After changing the owner's roles, open `index.php?cmd=logout` to
read them again.

There is no login page in this mode: **everyone who can open the pages acts as the
token's owner**, and all votes and comments are saved under that name. The index page
shows a "Development only" notice with that name. The token is
ignored once OAuth is configured, and applies to `SPC_tools/` and to `stats.php` and
`abstracts_qa.php` in `contribution_tools/`, which use the same configuration entry.
Without this file, the pages are open without a user and votes cannot be saved.

The global Indico event ID and API token must be configured, with OAuth credentials or
`indico_token_spc_tools`.
Check the target event before voting: votes immediately update Indico reviews.
The data and cache directories must be writable.

**Cached event settings: `questions_numbers.json` and `conference_tracks.json`**

`autoconfig.php` (loaded by every SPC page) needs two values from Indico that
are not in the abstracts export. It discovers them once and caches them in the
global data directory (`DATA_PATH`, i.e. `<root_path>/data/`, which is gitignored):

- `questions_numbers.json`: the IDs of the review questions used for the
  1st and 2nd choice, e.g. `{"first_question_id":"19","second_question_id":"20"}`.
  Found by opening review forms (`/event/<id>/abstracts/<abstract>/review/track/<track>`)
  with the API token and reading the `track-<track>-question_<N>` fields: the first
  two question IDs are taken as 1st and 2nd choice, so the review form must list
  them in that order.
- `conference_tracks.json`: the list of tracks `[{"id", "name", "code"}, ...]`
  used for the "Change track" menus. Parsed from `/event/<id>/manage/tracks/`,
  which needs management rights for the API token owner.

Notes:
- The files are not tied to an event ID. After changing `indico_event_id`, or the
  review questions or tracks in Indico, load any SPC page once with
  `?reload_config` (or delete the two files) to rediscover them.
- Discovery makes many Indico requests, so the first page load is slow (about
  30 s); later loads read the files.
- If discovery fails, the question IDs stay undefined and every abstract shows
  "No vote". You can then write `questions_numbers.json` by hand, taking the IDs
  from the HTML of an abstract's review form (search for `-question_`).
- If a file cannot be written, the error is logged by PHP and shown in the
  browser console.

**Debug messages**

Debug and warning messages (autoconfig discovery, reviews by users not in
`voter_roles`, votes on abstracts that are no longer submitted) are not printed
in the pages: they are written to the browser's developer console with the
prefix `[SPC tools]` (see `console.php`).

**vote.php**
Page to allows the SPC top vote on the abstracts.
This page requires PHP to work properley.

PHP reads the list of abstracts (without cache) and extracts the vote for each of them.
Eacxh abstract is a row of a table with 2 buttons allowing to vote. When one of these buttons is clicked a javacsript function is calle dto allow to cast of vote. The vote is recorded by making a POST request to record_vote.php. Then a javacsript function is called to update the row.

Comments can also be posted by adding a comment, using javascript to send the comment by a POST request to the record_comment.php script.

The votes summary table and the counters in the navigation bar are populated by the javacsript function count_votes() it is called automatically after the page is loaded and after an abstract is refreshed.

Configuration: the question numbers for 1st choice and 2nd choice are discovered automatically and cached in `questions_numbers.json` (see above).

Troubleshooting: in case of problems check at the top of the page, below the conference logo that the user name is correctly displayed. The line below the username will give debug information as well as the javascript console (messages prefixed `[SPC tools]`) and the color of the row on which the action was performed.

Features to be added: 
- Option to work without javascript. 
- Add the possibility to do track changes.
- Autoconfig for the question numbers.
- Create a page summarizing the votes by SPC member.
- Create a page ranking the abstracts by votes in each MC.
