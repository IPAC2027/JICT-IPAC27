<?php

/* Created by Nicolas.Delerue@ijclab.in2p3.fr
2025.11.12 1st version

This page gives links to several tools needed by SPC.

*/
if (str_contains($_SERVER["QUERY_STRING"],"debug")){
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} //if debug on

require( '../config.php' );
require_lib( 'jict', '1.0' );
require_lib( 'indico', '1.0' );

$cfg =config( 'SPC_tools', false, false );
$cfg['verbose'] =0;

$Indico =new INDICO( $cfg );

$user =$Indico->auth();
if (!$user) exit;

require( 'access.php' );

$Indico->load();

// Votes expected from each member: the same quota applies to 1st and 2nd choices
$quotas =array_values( $cfg['votes_to_cast_by_MC'] );
$n_mc =count( $quotas );
$total =2 *array_sum( $quotas );

if (count( array_unique( $quotas )) == 1) {
    $quota_html ="<p>Pick $quotas[0] first choices and $quotas[0] second choices in each main classification, MC1 to MC$n_mc. That makes $total votes in all.</p>";

} else {
    $quota_html ="<p>Pick this many first choices, and as many second choices, in each main classification. That makes $total votes in all.</p>
            <table class='quota'>
                <thead><tr>";
    foreach ($quotas as $i =>$q) $quota_html .="<th scope='col'>MC" .($i +1) ."</th>";
    $quota_html .="</tr></thead>
                <tbody><tr>" .__h( 'td', $quotas ) ."</tr></tbody>
            </table>";
}

// Admins can open the pages, but counter.php ignores their reviews
$roles =$_SESSION['indico_oauth']['user']['roles'] ?? [];
$voter_roles =$cfg['voter_roles'] ?? [ 'SPC', 'SPM', 'SPO' ];
$role_note =empty($user['public']) && !array_intersect( $voter_roles, $roles )
    ? "<p class='note'>Your Indico role gives you access to these pages, but your own votes are not counted.</p>"
    : "";

// Development only: without OAuth, everyone uses the account of indico_token_spc_tools
if (!empty($user['spc_token'])) $role_note .="<p class='dev'><strong>Development only.</strong> There is no login: votes and comments made here are saved in Indico as " .htmlspecialchars( $user['full_name'] ) .".</p>";

$user_html =htmlspecialchars( $user['full_name'] );
if (empty($user['public']) && empty($user['spc_token'])) $user_html .=" <a href='index.php?cmd=logout'>Log out</a>";

$T =new TMPL( $cfg['template'] );
$T->set([
    'title' =>$cfg['name'],
    'logo' =>$cfg['logo'],
    'conf_name' =>$cfg['conf_name'],
    'user' =>__h( 'small', $user_html ),
    'path' =>'../',
    'head' =>""
    ]);

$count_votes_html =!spc_can_count_votes( $cfg, $user ) ? "" : "
            <div>
                <dt><a href='count_votes.php' target='_blank' rel='noopener'>Votes by member</a></dt>
                <dd>How many votes each committee member has cast in each classification.</dd>
            </div>";

$content ="
<div class='hub'>
    <header class='intro'>
        <div>
            <h1>Vote on abstracts</h1>
            $quota_html
            <p>Each vote is saved to Indico as soon as you click, and you can change it later.</p>
            $role_note
        </div>
        <img src='../$cfg[logo]' alt='$cfg[conf_name]'>
    </header>

    <div class='modes'>
        <a class='mode' href='vote.php?text=0' target='_blank' rel='noopener'>
            <div class='sketch' aria-hidden='true'>
                <div><b>101</b><b>1</b><b>MC1</b><i style='width:72%'></i><i class='who' style='width:80%'></i><i class='who' style='width:90%'></i><span>No vote</span></div>
                <div class='first'><b>102</b><b>2</b><b>MC1</b><i style='width:90%'></i><i class='who' style='width:65%'></i><i class='who' style='width:75%'></i><span>1st choice</span></div>
                <div><b>103</b><b>3</b><b>MC2</b><i style='width:58%'></i><i class='who' style='width:90%'></i><i class='who' style='width:60%'></i><span>No vote</span></div>
                <div class='second'><b>104</b><b>4</b><b>MC2</b><i style='width:80%'></i><i class='who' style='width:70%'></i><i class='who' style='width:95%'></i><span>2nd choice</span></div>
                <div><b>105</b><b>5</b><b>MC3</b><i style='width:66%'></i><i class='who' style='width:85%'></i><i class='who' style='width:70%'></i><span>No vote</span></div>
                <div><b>106</b><b>6</b><b>MC3</b><i style='width:84%'></i><i class='who' style='width:60%'></i><i class='who' style='width:85%'></i><span>No vote</span></div>
            </div>
            <strong>Vote from titles</strong>
            <span>A compact list with title, speaker and affiliation. Best for scanning many abstracts.</span>
        </a>
        <a class='mode' href='vote.php?text=1' target='_blank' rel='noopener'>
            <div class='sketch text' aria-hidden='true'>
                <div><b>101</b><b>1</b><b>MC1</b><i style='--n:2'></i><i class='who'></i><i class='who' style='--n:2'></i><i style='--n:5'></i><span>No vote</span></div>
                <div class='first'><b>102</b><b>2</b><b>MC1</b><i style='--n:2'></i><i class='who'></i><i class='who' style='--n:2'></i><i style='--n:6'></i><span>1st choice</span></div>
                <div><b>103</b><b>3</b><b>MC2</b><i style='--n:1'></i><i class='who'></i><i class='who' style='--n:2'></i><i style='--n:5'></i><span>No vote</span></div>
            </div>
            <strong>Vote with full abstracts</strong>
            <span>The same list with the text of each abstract. Best for reading before you decide.</span>
        </a>
    </div>

    <section class='checks'>
        <h2>Check the votes</h2>
        <dl>
            <div>
                <dt><a href='myvotes.php' target='_blank' rel='noopener'>My votes</a></dt>
                <dd>The abstracts you chose, and your count against the number expected in each classification.</dd>
            </div>$count_votes_html
        </dl>
    </section>
</div>
";

$T->set( 'content', $content );

echo $T->get();

?>
