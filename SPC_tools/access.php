<?php

/* Access to the votes of all the members (count_votes.php), for the roles in
$cws_config['SPC_tools']['count_votes_roles'] (conference-config.php). This comes
after the login check of allow_roles, and refuses visitors without a login.

*/

function spc_count_votes_roles( $_cfg ) {
    return $_cfg['count_votes_roles'] ?? [ 'SPC', 'JAD' ];
}

function spc_can_count_votes( $_cfg, $_user ) {
    return (bool)array_intersect( spc_count_votes_roles( $_cfg ), $_user['roles'] ?? [] );
}

?>
