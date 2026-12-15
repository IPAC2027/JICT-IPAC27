<?php

/* by Nicolas.delerue@ijclab.in2p3.fr

NOTE: IPAC'26 only, kept for reference. Disabled for any other Indico event (see README.md).

Poster session actions for one contribution (?contrib_id=...):
- reschedule it to another day's poster session
- unschedule it
- duplicate it to the student session

Moved from edit_contribution.php and ipac26_tools.php.

*/


if (str_contains($_SERVER["QUERY_STRING"],"debug")){
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} //if debug

require( '../../config.php' );
// IPAC'26 only: the values used here belong to its Indico event (see README.md)
if (intval( $cws_config['global']['indico_event_id'] ) !== 95) die("This page is specific to IPAC'26 (Indico event 95) and is disabled for the configured event.\n");
require_lib( 'jict', '1.0' );
require_lib( 'indico', '1.0' );
require( '../../contribution_tools/contribution_tools.php' );

$cfg =config( 'contribution_tools', false, false );

$cfg['verbose'] =0;
//$cfg['disable_cache'] = true;

$Indico =new INDICO( $cfg );

$user =$Indico->auth();
if (!$user) exit;

//global $contributions,$contributions_by_abs_id,$contributions_by_fr_id,$all_contributions;


$allowed_roles=array("SS" , "STU", "LCC", "REG");
if (empty(array_intersect( $allowed_roles, $_SESSION['indico_oauth']['user']['roles'] ))) {
    print("You don't have the right to access this page.<BR/>\n");
    print("You are identified as ".$_SESSION['indico_oauth']['user']['first_name']." ".$_SESSION['indico_oauth']['user']['last_name']."<BR/>\n");
    print("Your roles: ".implode(", ",$_SESSION['indico_oauth']['user']['roles'])."<BR/>\n");
    print("Expected roles: ".implode(", ",$allowed_roles)."<BR/>\n");
    die("End");
}

if ($_SERVER["QUERY_STRING"]) {
    parse_str($_SERVER["QUERY_STRING"], $queryArray);
    //print($_SERVER["QUERY_STRING"]."\n");
    //print_r($queryArray);
} else {
    die("No GET arguments passed, exiting\n");
}

print("<A HREF='".$_SERVER['REQUEST_URI']."&nochache=1'>Reload cache (slower)</A><BR/>\n");
if (isset($queryArray["nochache"])){
    print("Reloading contributions...<BR/>\n");
    load_contributions(disable_contributions_cache: true);
} else {
    print("Using contributions from cache...<BR/>\n");
    load_contributions();
}


$contrib_id=$queryArray["contrib_id"];
if ((!$contrib_id)||(!isset($contributions[$contrib_id]))){
    die("No valid contribution ID (contrib_id) passed, exiting\n");
}

print("Contribution ID: ".$contrib_id."<BR/>\n");
print("Title: ".$contributions[$contrib_id]["title"]."<BR/>\n");
print("Session: ".$contributions[$contrib_id]["session"]["title"]."<BR/>\n");
print("Schedule: ".$contributions[$contrib_id]["start_dt"]."<BR/>\n");
print("Code: ".$contributions[$contrib_id]["code"]."<BR/>\n");

if (isset($queryArray["student_session"])){
    print("Duplicate to the student poster session...<BR/>\n");
    clone_contribution_to_student_session($contrib_id,$contributions[$contrib_id]["track"]);
} else if ((isset($queryArray["reschedule"]))||(isset($queryArray["unschedule"]))){
    print("Unscheduling contribution by moving it to the student poster session...<BR/>\n");
    $Indico->api->config('header_content_type', 'application/json');
    $post_data=array( "session_id" => "980" ,  ); //Student poster session
    $req =$Indico->request( "/event/{id}/manage/contributions/".$contrib_id, 'PATCH', $post_data ,  array(  'return_data' =>true, 'quiet' =>true, 'disable_cache' => true));
    if (!($Indico->api->response_code==200)){
        print("Response code: ". $Indico->api->response_code. "<BR/>\n");
        //die("Response code indicates an error, please investigate...");
    }
    print("Response code: ". $Indico->api->response_code. "<BR/>\n");

    print("Set session id back to poster session: <BR/>\n");
    $post_data=array( "session_id" => "1003" ,  ); //1003 poster session 
    $req =$Indico->request( "/event/{id}/manage/contributions/".$contrib_id, 'PATCH', $post_data ,  array(  'return_data' =>true, 'quiet' =>true, 'disable_cache' => true));
    //var_dump($req);
    if (!($Indico->api->response_code==200)){
        print("Response code: ". $Indico->api->response_code. "<BR/>\n");
        die("Response code indicates an error, please investigate...");
    }
    print("Response code: ". $Indico->api->response_code. "<BR/>\n");
    print("<BR/>\n");

    if (isset($queryArray["reschedule"])){
        $contribution=$contributions[$contrib_id];
        if (str_contains($contributions[$contrib_id]["type"]["name"],"Invited Oral")){
            die("Can not reschedule this type of contribution: ".$contributions[$contrib_id]["type"]["name"]);
        } elseif (str_contains($contributions[$contrib_id]["type"]["name"],"Contributed Oral")){
            die("Can not reschedule this type of contribution: ".$contributions[$contrib_id]["type"]["name"]);
        } elseif (str_contains($contributions[$contrib_id]["type"]["name"],"Invited poster")){
            $presentation_type="V";
        } elseif (str_contains($contribution["type"]["name"],"Poster Presentation")){
            $presentation_type="P";
        } else {
            print("Error determining presentation type for contribution ID: ".$contribution["id"]."<BR/>\n");
            die("Can not reschedule this type of contribution: ".$contributions[$contrib_id]["type"]["name"]);
        }
        $room_assign=[];
        if ($queryArray["reschedule"]=="monday"){
            $room_assign["date"]="2026/05/18";
            $room_assign["id"]="1454";
        } else if ($queryArray["reschedule"]=="tuesday"){
            $room_assign["date"]="2026/05/19";
            $room_assign["id"]="1455";
        } else if ($queryArray["reschedule"]=="wednesday"){
            $room_assign["date"]="2026/05/20";
            $room_assign["id"]="1456";
        } else if ($queryArray["reschedule"]=="thursday"){
            $room_assign["date"]="2026/05/21";
            $room_assign["id"]="1462";
        } else {
            die("Unable to classify contribution.");
        }
        print("Schedule contribution in room assigned for ".$queryArray["reschedule"]." (id: ".$room_assign["id"].", date: ".$room_assign["date"].")<BR/>\n");
        print("Set schedule:<BR/>\n");
        //1454  "2026/05/18" ; 1455  "2026/05/19"  ; 1456  "2026/05/20" ; 1462  "2026/05/21" ; 
        $post_data=array( "contribution_ids" => array ( intval($contrib_id) ) , "day" => $room_assign["date"] );
        $req =$Indico->request( "/event/{id}/manage/timetable/block/".$room_assign["id"]."/schedule", 'POST', $post_data ,  array(  'return_data' =>true, 'quiet' =>true, 'disable_cache' => true));
        //var_dump($req);
        if (!($Indico->api->response_code==200)){
            print("Response code: ". $Indico->api->response_code. "<BR/>\n");
            die("Response code indicates an error, please investigate...");
        }
        print("Response code: ". $Indico->api->response_code. "<BR/>\n");
        print("<BR/>\n");

        //reassigning contribution code
        $assigned_codes=[];
        $assigned_codes=file_read_json(  $cws_config['global']['data_path']."/assigned_codes.json",true);
        $session_date=substr($room_assign["date"],8,2);
        print("Session date: $session_date<BR/>\n");
        $days=Array("SU","MO","TU","WE","TH","FR");
        $session_day=$days[$session_date-17];
        $MC_number=substr($contribution["track"]["code"],2,1);
        print("MC number: $MC_number<BR/>\n");
        print("Region: ".$contribution["region"]."<BR/>\n");
        $session_prefix=$session_day.$presentation_type.$MC_number;
        $key=$session_prefix;
        print("Contribution ID: $contrib_id, region: ".$contribution["region"]."<BR/>\n");
        $format="%03d";
        if ($contribution["region"]=="EMEA"){
            $counter=1;
        } else if ($contribution["region"]=="Americas"){
            $counter=301;
        } else if ($contribution["region"]=="Asia"){
            $counter=601;
        } else {
            die("Unable to identify region");
        }
        $number=sprintf($format,$counter);
        $contribution_code=$key.$number;
        while (in_array($contribution_code,array_keys($assigned_codes))){
            print("Error: contribution code $contribution_code already assigned to contribution ID: ".$assigned_codes[$contribution_code]."<BR/>\n");
            $counter++;
            $number=sprintf($format,$counter);
            $contribution_code=$key.$number;
        }
        $contributions[$contribution["id"]]["code"]=$contribution_code;
        print("contribution_code: $contribution_code<BR/>\n");
        $assigned_codes[$contribution_code]=$contribution["id"];

        $ret=assign_contribution_code($contribution["id"],$contribution_code);
        if ($ret["value"]){
            print("Code assigned successfully<BR/>\n");
        } else {
            print("Error assigning code: ".$ret["content"]."<BR/>\n");
        }

        print("Send email:<BR/>\n");
        $recipient_role=array ( "speaker" );
        $contribution_id=array( $contrib_id );
        $copy_for_sender=true;
        send_email_file_to_contributor_as_editor("contribution_reassigned_to_poster_session.txt",$recipient_role,$contribution_id,$copy_for_sender,$contributions[$contrib_id]);
        $fwret=file_write_json(  $cws_config['global']['data_path']."/assigned_codes.json",$assigned_codes);
        print($fwret?"Contribution codes saved successfully<BR/>\n":"Error saving contribution codes<BR/>\n");
    }
    print("Fixing contributions cache...<BR/>\n");
    load_contributions(disable_contributions_cache: true);

    print("Done\n");
} else {
    print("<BR/>\n<BR/>\n<b>Would you like to reschedule this contribution?</b> <BR/>\n");
    print("<A HREF='".$_SERVER['REQUEST_URI']."&reschedule=monday'>Yes, reschedule it to Monday 18th 's poster session - MC1 (Europe, Middle-East and Africa), MC6 (Americas and Asia), MC7 (Europe, Middle-East and Africa) and MC8 (Americas and Asia).</A><BR/>\n");
    print("<A HREF='".$_SERVER['REQUEST_URI']."&reschedule=tuesday'>Yes, reschedule it to Tuesday 19th 's poster session - MC2 (Americas and Asia), MC3 (Europe, Middle-East and Africa), MC7 (Americas and Asia), MC8 (Europe, Middle-East and Africa)
</A><BR/>\n");
    print("<A HREF='".$_SERVER['REQUEST_URI']."&reschedule=wednesday'>Yes, reschedule it to Wednesday 20th 's poster session - MC1 (Americas and Asia), MC4 (Americas and Asia), MC5 (Europe, Middle-East and Africa), MC6 (Europe, Middle-East and Africa)</A><BR/>\n");
    print("<A HREF='".$_SERVER['REQUEST_URI']."&reschedule=thursday'>Yes, reschedule it to Thursday 21st 's poster session - MC2 (Europe, Middle-East and Africa), MC3 (Americas and Asia), MC4 (Europe, Middle-East and Africa), MC5 (Americas and Asia)</A><BR/>\n");
    print("<BR/>\n<BR/>\n<b>Student session</b> <BR/>\n");
    print("<A HREF='".$_SERVER['REQUEST_URI']."&student_session=1'>Duplicate to the student session</A><BR/>\n");
    print("<BR/>\n<BR/>\n<b>Would you like to unschedule this contribution?</b> <BR/>\n");
    print("<A HREF='".$_SERVER['REQUEST_URI']."&unschedule=1'>Yes, unschedule this contribution</A><BR/>\n");
}

function clone_contribution_to_student_session($contribution_id,$contrib_track){
    global $Indico;
    global $contributions;
    //Clone contribution                
    $reqContrib =$Indico->request( "/event/{id}/manage/contributions/".$contribution_id."/clone", 'POST', false, array( 'return_data' =>true, 'quiet' =>true, 'disable_cache' =>true , 'use_session_token' => true ) );
    var_dump($reqContrib["success"]);
    if (!($reqContrib["success"]==true)){
        print("Error cloning contribution: ".$reqContrib["content"]."<BR/>\n");
        die("Stopping execution due to error.");
    }
    load_contributions(disable_contributions_cache: true, query_affiliations: false);
    $new_contribution_id=array_last(array_keys($contributions));
    print("New contribution ID: ".$new_contribution_id."<BR/>\n");
    $ret=update_contribution_field($contribution_id,"custom_160","Cloned to student session: ".$new_contribution_id);
    var_dump($ret);
    print("<BR/>\n");
    $ret=update_contribution_field($new_contribution_id,"custom_160","Cloned from contribution: ".$contribution_id);
    var_dump($ret);
    print("<BR/>\n");
    print("<BR/>\nSet duration:<BR/>\n");
    $post_data=array( "duration" => "14400" ,  );
    $reqContrib =$Indico->request( "/event/{id}/manage/contributions/".$new_contribution_id."/duration", 'POST', $post_data ,  array(  'return_data' =>true, 'quiet' =>true, 'disable_cache' => true));
    //var_dump($reqContrib);
    if (!($Indico->api->response_code==200)){
        print("Response code: ". $Indico->api->response_code. "<BR/>\n");
    }
    print("<BR/>\n");
    print("Schedule contribution in room assigned for Sunday <BR/>\n");
    print("Set schedule:<BR/>\n");
    $post_data=array( "contribution_ids" => array ( intval($new_contribution_id) ) , "day" => "2026/05/17" );
    $reqContrib =$Indico->request( "/event/{id}/manage/timetable/block/1400/schedule", 'POST', $post_data ,  array(  'return_data' =>true, 'quiet' =>true, 'disable_cache' => true));
    //var_dump($reqContrib);
    if (!($Indico->api->response_code==200)){
        print("Response code: ". $Indico->api->response_code. "<BR/>\n");
        die("Response code indicates an error, please investigate...");
    }
    print("Response code: ". $Indico->api->response_code. "<BR/>\n");
    print("<BR/>\n");
    $ret=assign_contribution_code($new_contribution_id,"");
    if ($ret["value"]){
        print("Code assigned successfully<BR/>\n");
    } else {
        print("Error assigning code: ".$ret["content"]."<BR/>\n");
    }
    print("<BR/>\n");

    //assign track            
    print("Assign track: ".$contrib_track["id"]." - ".$contrib_track["title"]." to contribution: ".$new_contribution_id."<BR/>\n");
    $post_data=array( "track_id" => $contrib_track["id"] );
    $reqTrack =$Indico->request( "/event/{id}/manage/contributions/".$new_contribution_id, 'PATCH', $post_data ,  array(  'return_data' =>true, 'quiet' =>true, 'disable_cache' => true));
    var_dump($post_data);
    var_dump($reqTrack);
} // clone_contribution_to_student_session

?>
