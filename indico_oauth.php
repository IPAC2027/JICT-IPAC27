<?php

/* bY Stefano.Deiuri@Elettra.Eu

2026.12.15 - check the state, show login errors, go back to root_url
2024.02.05 - update
2023.03.31 - 1st version

*/

require( 'config.php' );

require_lib( 'jict', '1.0' );
require_lib( 'indico', '1.0' );

ob_start(); // the API requests print messages, which must not precede the redirect

session_start();

global $cws_echo_mode;

$cfg =config( 'global' );
$cfg['echo_mode'] ='none';


$Indico =new INDICO( $cfg );
$cws_echo_mode ='none';

$root_url =rtrim( $cfg['root_url'], '/' ) .'/';

// The state is valid for one reply only
$state =$_SESSION['oauth_state'] ?? '';
unset( $_SESSION['oauth_state'] );

if ($state === '' || !is_string( $_GET['state'] ?? null ) || !hash_equals( $state, $_GET['state'] )) {
    $error ='this login was not started from this browser session, or it has expired';

} else if (!empty($_GET['error'])) {
    $error ='Indico answered: ' .(is_string( $_GET['error'] ) ? $_GET['error'] : 'error');

} else if (empty($_GET['code']) || !is_string( $_GET['code'] )) {
    $error ='Indico did not send a login code';

} else {
    $error =$Indico->oauth( 'token' ) ? false : $_SESSION['indico_oauth']['error']['message'];
}

ob_end_clean();

if ($error) {
    error_log( "JICT login failed: $error" );
    http_response_code( 400 );
    printf( "Login failed: %s.<br /><br /><a href='%s'>Try again</a>",
        htmlspecialchars( $error, ENT_QUOTES ), htmlspecialchars( $root_url, ENT_QUOTES ));
    exit;
}

// Back to the page that asked for the login. Only paths of this site: "//host" is another site.
$redirect_uri =$_COOKIE['URI_before_oauth'] ?? '';
setcookie( 'URI_before_oauth', '', time() - 3600, '/' ); //delete cookie

if (!is_string( $redirect_uri ) || !preg_match( '#^/(?![/\\\\])#', $redirect_uri )) $redirect_uri =$root_url;

header( "Location: $redirect_uri" );
?>
