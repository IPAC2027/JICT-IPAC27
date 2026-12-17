#!/usr/bin/php
<?php

/* Prepares the cached event settings of the SPC pages, data/questions_numbers.json
and data/conference_tracks.json, reading them again from Indico (see autoconfig.php).

    cd SPC_tools && php make.php        (or "make vote-data" in the repository root)

*/

if (php_sapi_name() !== 'cli') {
    http_response_code( 404 );
    exit;
}

// autoconfig.php can stop with die(), which would end with the exit code 0
$done =false;
register_shutdown_function( function() {
    global $done;
    if (!$done) {
        fwrite( STDERR, "\nERROR: the vote page data are not ready\n" );
        exit( 1 );
    }
});

$_SERVER['QUERY_STRING'] ='reload_config';

require( '../config.php' );
require_lib( 'jict', '1.0' );
require_lib( 'indico', '1.0' );

$cfg =config( 'SPC_tools', false, false );
$cfg['verbose'] =0;
$cfg['cache_time'] =-1; // always ask Indico (0 means the default, 60 s)

$Indico =new INDICO( $cfg );

require( 'autoconfig.php' );

foreach ($spc_console_messages as $m) echo "$m[0]: $m[1]\n";

$spc =$cws_config['SPC_tools'];
$done =!empty($spc['first_question_id']) && !empty($spc['second_question_id']) && !empty($spc['tracks'])
    && is_file( $questionsfile ) && is_file( $tracksfile );

if ($done) echo "\nReady for event $cfg[indico_event_id]:\n  $questionsfile\n  $tracksfile (" .count( $spc['tracks'] ) ." tracks)\n";

?>
