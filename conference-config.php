<?php

// ============================================================
// IPAC27 - conference-config.php
// Generated from conference-config-example.php for LOCAL dev.
//
// Values marked  TODO  must be replaced with the real IPAC27
// values. This file is tracked in a PUBLIC repository: never put
// tokens or passwords here. They go in conference-secrets.php,
// which is gitignored.
// ============================================================

$folder_name = 'jict_ipac27';

// --- where the app lives (LOCAL) -----------------------------
// root_path: absolute path to THIS repo on the web server.
// root_url:  the base URL the app is served under, without a trailing slash.
//            A server sets it with the JICT_ROOT_URL environment variable.
$cws_config['global']['root_path'] = __DIR__;
$cws_config['global']['root_url']  = rtrim( getenv( 'JICT_ROOT_URL' ) ?: 'http://localhost:8000', '/' );

// --- Indico connection --------------------------------------
$cws_config['global']['indico_server_url'] = 'https://indico.jacow.org';
$cws_config['global']['indico_event_id']   = 109;
$cws_config['global']['indico_token']      = '';       // filled from conference-secrets.php

$cws_config['global']['conf_name'] = 'IPAC\'27';
$cws_config['global']['conf_label'] = "IPAC'27"; // name shown in emails and pages (default: conf_name)
$cws_config['global']['conf_url']  = 'https://ipac27.org';
$cws_config['global']['logo']      = 'ipac27.png';

// Conference addresses used as email senders and contacts (TODO: confirm)
$cws_config['global']['emails'] = [
    'contact'                => 'contact@ipac27.org',
    'scientific_secretariat' => 'scientific.secretariat@ipac27.org',
    'editor'                 => 'editor@ipac27.org',
    'registration'           => 'registration@ipac27.org',
    'peer_review'            => 'peer-review@ipac27.org',
];

// OAuth: ask the JACoW IT coordinator for client_id / client_secret.
$cws_config['global']['indico_oauth'] = [
    'client_id'     => '',
    'client_secret' => '',
    'redirect_uri'  => $cws_config['global']['root_url'] . '/indico_oauth.php',
];

$cws_config['global']['admin']        = 'stefano.deiuri@elettra.eu';
$cws_config['global']['location']     = 'Detroit, MI, USA';     // e.g. 'Malmö, Sweden'
$cws_config['global']['timezone']     = 'America/New_York'; // e.g. 'Europe/Stockholm'
$cws_config['global']['difftime_sec'] = 0;             // 8*3600 on the JACoW box

// --- dates (TODO: replace with real IPAC27 dates) ------------
$cws_config['global']['dates'] = [
    'conference' => [
        'from' => '2027-05-23',
        'to'   => '2027-05-28',
    ],
    'abstracts_submission' => [
        'from'     => '2026-10-01',
        'deadline' => '2026-12-03 10:00:00',
        'to'       => '2026-12-03 10:00:00',
    ],
    'papers_submission' => [
        'from'     => '2027-04-01',
        'deadline' => '2027-05-28',
        'to'       => '2027-06-06',
    ],
    'registration' => [
        'from'              => '2026-10-15 00:00:00',
        'early_bird_to'     => '2027-02-28 23:59:59',
        'deadline'          => '2027-05-06 23:59:59',
        'to'                => '2027-06-06 23:59:59',
        'chart_to_deadline' => '2027-06-01 23:59:59',
    ],
    'proceedings_office' => [
        'history_from' => '2027-05-28',
        'from'         => '2027-05-29',
        'to'           => '2027-06-06',
    ],
];

// --- cron ----------------------------------------------------
// Enable to let cron.php drive the make.php scripts on a schedule.
$cws_config['cron']['enabled'] = true;

$cws_config['data_bak']['cron']               = '23:59';
$cws_config['indico_importer']['cron']        = '*:00';
$cws_config['make_page_programme']['cron']    = '*:00';
$cws_config['indico_stats_importer']['cron']  = '*:*5';
$cws_config['page_authors_check']['cron']     = '*:*5';
$cws_config['page_papers']['cron']            = '*:*5';

$cws_config['make_page_participants']['cron']  = false;
$cws_config['app_paper_status']['cron']        = false;
$cws_config['app_poster_police']['cron']       = false;
$cws_config['barcode']['cron']                 = false;
$cws_config['make_chart_abstracts']['cron']    = false;
$cws_config['make_chart_papers']['cron']       = false;
$cws_config['make_chart_registrants']['cron']  = false;
$cws_config['make_colors_css']['cron']         = false;
$cws_config['page_authors']['cron']            = false;
$cws_config['page_statistics']['cron']         = false;
$cws_config['page_team']['cron']               = false;

$cws_config['data_bak']['cron_after'] = substr( $cws_config['global']['dates']['proceedings_office']['from'], 0, 10 );

foreach ( [ 'make_page_participants', 'cis', 'barcode' ] as $app ) {
    $cws_config[$app]['hide'] = true;
}

// Hidden sessions
$cws_config['hidden_sessions']
    = $cws_config['indico_importer']['papers_hidden_sessions']
    = $cws_config['indico_importer']['refs_hidden_sessions']
    = $cws_config['indico_importer']['posters_hidden_sessions']
    = $cws_config['page_edots']['hidden_sessions']
    = $cws_config['page_po_status']['hidden_sessions']
    = [ 'SUP', 'SUPM', 'SUPS', 'PRE' ];

$cws_config['indico_importer']['refs_final'] = false;

// --- Indico stats importer (TODO: set the IPAC27 registration form id) ---
$cws_config['indico_stats_importer']['registrants_form_id']      = 127;
$cws_config['indico_stats_importer']['registrants_load_extra_data'] = 1;   // read extra fields from the registration form

$cws_config['page_authors_check']['filter'] = [ 'key' => 'status', 'value' => 'g' ];

$cws_config['make_page_participants']['startdate'] = substr( $cws_config['global']['dates']['registration']['from'], 0, 10 );

$cws_config['make_page_programme']['tab_w']          = " width='100%'";
$cws_config['make_page_programme']['sessions_details'] = true;

$cws_config['page_edots']['paper_status_qrcode'] = false;
$cws_config['page_edots']['paper_status_url']    = false;
$cws_config['page_edots']['board_cols']          = '10';
$cws_config['page_edots']['board_rows']          = '21';

// Extra registration-form stats (edit field names to match the IPAC27 form)
$cws_config['indico_stats_importer']['registrants_extra'] = [
    [ 'name' => 'Visa', 'type' => 'count', 'field' => 'Do you need an invitation letter for visa' ],
    [ 'name' => 'Visits', 'type' => 'choice', 'field' => 'Facility Tours' ],
    [ 'name' => 'Lunch boxes', 'type' => 'multiple', 'fields' => [
        'Lunch box - Monday', 'Lunch box - Tuesday', 'Lunch box - Wednesday',
        'Lunch box - Thursday', 'Lunch box - Friday',
    ] ],
];

// Dashboard chart order
$cws_config['page_dashboard']['order']         = [ 'abstracts', 'registrants', 'registrants_extra', 'delegates', 'paid_status', 'country', 'payments', 'papers' ];
$cws_config['page_dashboard']['import_path']   = $cws_config['global']['root_path'] . '/stats';
$cws_config['page_dashboard']['import_past_conferences'] = []; // e.g. [ 'IPAC25' ] if you have ipac25.json

// SPC tools (SPC_tools/: vote.php, myvotes.php, count_votes.php; also used by contribution_tools/stats.php and abstracts_qa.php)
// Listed in the JICT tool menu (index.php) through 'name' + 'default_page'.
$cws_config['SPC_tools'] = [
    'name'                => 'SPC tools',
    'default_page'        => '{app}/index.php',
    // Indico event role codes (Event > Roles). Users must log out/in after a change.
    'voter_roles'         => [ 'SPC', 'SPM', 'SPO'], // may open the pages AND are counted as voters
    'admin_roles'         => [ 'JAD', 'EA'],                      // may open the pages, not counted as voters
    'count_votes_roles'   => [ 'SPC', 'JAD' ],                    // of the roles above, may see the votes of all members (count_votes.php)
    'echo_mode'           => 'web',
    'tmp_path'            => '{tmp_path}/indico',
    'template'            => 'template.html',
    'template_vote'       => 'template_vote.html',
    'template_my_votes'   => 'template_my_votes.html',
    'template_count'      => 'template_count.html',
    // TODO: 1st-choice quota per SPC member (MC1..MC8); 2nd-choice quota is the same, expected total = 2x
    'votes_to_cast_by_MC' => [ 5, 5, 5, 5, 5, 5, 5, 5 ],
];
// Page access = admins + voters (do not edit; change the two lists above)
$cws_config['SPC_tools']['allow_roles'] = array_values( array_unique( array_merge(
    $cws_config['SPC_tools']['admin_roles'], $cws_config['SPC_tools']['voter_roles'] ) ) );

// Pull in the Indico token + OAuth credentials (keeps secrets out of git)
if ( ( empty( $cws_config['global']['indico_token'] ) ) || ( empty( $cws_config['global']['indico_oauth'] ) ) ) {
    require( 'conference-secrets.php' );
}

?>
