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

// Discovery details go to the browser console (see console.php), not into the page.
require_once( __DIR__ .'/console.php' );

// DATA_PATH is the resolved data directory; $cws_config['global']['data_path'] is
// still the raw "{root_path}/data" template, which made the cache files unwritable.
$tracksfile=DATA_PATH."/conference_tracks.json";
$questionsfile=DATA_PATH."/questions_numbers.json";
/*
if ($cws_config['global']['indico_event_id']==37) {
    $cws_config['SPC_tools']['first_question_id'] =19; //to find this value check an abstract on which you voted
    $cws_config['SPC_tools']['second_question_id'] = 20;
} else if ($cws_config['global']['indico_event_id']==95) {
    $cws_config['SPC_tools']['first_question_id'] =67; //to find this value check an abstract on which you voted
    $cws_config['SPC_tools']['second_question_id'] = 68;
}
*/
//load questions file
$questions=file_read_json( $questionsfile, true );
if ((!($questions))||(str_contains($_SERVER["QUERY_STRING"],"reload_config"))){

    //Trying to get question ID:

    $data_key= $Indico->request( '/event/{id}/manage/abstracts/abstracts.json', 'GET', false, false);
    $qid=false;
    while((!$qid)&&($abstract=next($Indico->data[$data_key]['abstracts']))){
        $base_url='/event/{id}/abstracts/'.$abstract['id'].'/review/track/'.$abstract["submitted_for_tracks"][0]['id'];
        spc_console( "autoconfig: looking for question IDs in ".str_replace('{id}', $cws_config['global']['indico_event_id'], $base_url) );
        $abstract_key= $Indico->request( $base_url, 'GET', false, array( 'quiet' =>true ));
        if ($Indico->data[$abstract_key]) {
            $matches = null;
            //$returnValue = preg_match_all("#<div id=\\\"track-".$abstract["submitted_for_tracks"][0]['id']."-question_(.*)\\\"#", $Indico->data[$abstract_key] , $matches);
            $returnValue = preg_match_all("#track-".$abstract["submitted_for_tracks"][0]['id']."-question_([0-9]+)\"#", $Indico->data[$abstract_key]["html"] , $matches);
            $question_ids =array_values(array_unique($matches[1]));
            if (count($question_ids)>=2) {
                $cws_config['SPC_tools']['first_question_id'] =$question_ids[0];
                $cws_config['SPC_tools']['second_question_id'] =$question_ids[1];
                spc_console( "autoconfig: first_question_id=".$question_ids[0].", second_question_id=".$question_ids[1], 'info' );
                $questions=[];
                $questions['first_question_id']=$cws_config['SPC_tools']['first_question_id'];
                $questions['second_question_id']=$cws_config['SPC_tools']['second_question_id'];
                if (!file_write_json($questionsfile,$questions)) {
                    error_log("SPC_tools autoconfig: unable to write $questionsfile");
                    spc_console( "autoconfig: unable to write $questionsfile", 'error' );
                }
                $qid=true;
            }
        } // if match
    } // while each abstract
} else {
    $cws_config['SPC_tools']['first_question_id']=$questions['first_question_id'];
    $cws_config['SPC_tools']['second_question_id']=$questions['second_question_id'];
}



//parse the first abstract of asbtracts.json view-source:https://indico.jacow.org/event/37/abstracts/115/reviews/16839/edit and look for "-question_"
// or view-source:https://indico.jacow.org/event/37/abstracts/183/review/track/86

if (!(array_key_exists('tracks', $cws_config['SPC_tools']))){
    //load tracks file
    $tracks=file_read_json( $tracksfile, true );
    if ((!($tracks))||(str_contains($_SERVER["QUERY_STRING"],"reload_config"))){
        if (!($tracks)){
            //if unable to read the tracks file
            spc_console( "autoconfig: unable to read the tracks, fetching them again" );
        } else {
            spc_console( "autoconfig: reloading the tracks config" );
        }
        $tracks=[];
        //parse /event/95/manage/tracks/ to find the track labels (requires sufficient rights) and saves them in a json file.

        $req =$Indico->request( sprintf("/event/%s/manage/tracks/", $cws_config['global']['indico_event_id'] ), 'GET', false, array(  'return_data' =>true, 'quiet' =>true ) );
        $matches = null;
        $returnValue = preg_match_all("#<li class=\"track-row i-box\" data-id=\"(.*)\">.*\n.*\n.*\n.*<span class=\"i-box-title\">(.*)</span>#", $req , $matches);
        $labelMatches = null;
        $labelReturnValue = preg_match_all("#<span class=\"i-label small\">.*\n(.*)\n.*</span>#", $req , $labelMatches);
        $tracks=[];
        if ($returnValue!=$labelReturnValue){
            print("Error returnValue!=labelReturnValue");
            die("Unable to identify tracks");
        } else {
            for($iloop=0;$iloop<$returnValue;$iloop++){
                $track_code=trim($labelMatches[1][$iloop]);
                // A code with extra text after the name's prefix, e.g. code "MC2.A07: A07" for
                // "MC2.A07: Electrostatic Accelerators": use the prefix (MC2.A07) as the code.
                if (!str_contains($matches[2][$iloop],$track_code)
                    && preg_match('#^\s*([^:\s]+)\s*:#', $matches[2][$iloop], $prefix)
                    && preg_match('#^'.preg_quote($prefix[1],'#').'\s*:#', $track_code)){
                    spc_console( "autoconfig: track ".$matches[1][$iloop]." has the code \"".$track_code."\", using \"".$prefix[1]."\"" );
                    $track_code=$prefix[1];
                }
                if (str_contains($matches[2][$iloop],$track_code)){
                    $tracks[]=array( "id"=> $matches[1][$iloop], "name" => $matches[2][$iloop], "code" => $track_code);
                } else {
                    print("Error code (".trim($labelMatches[1][$iloop]).")not in name (".$matches[2][$iloop].")");
                    die("Unable to identify tracks");
                }
            }
        }
        spc_console( "autoconfig: ".count($tracks)." tracks: ".implode( ', ', array_column( $tracks, 'code' ) ), 'info' );
        if (!file_write_json($tracksfile,$tracks)) {
            error_log("SPC_tools autoconfig: unable to write $tracksfile");
            spc_console( "autoconfig: unable to write $tracksfile", 'error' );
        }
    } //re-read tracks config
    //print_r($tracks);
    $cws_config['SPC_tools']['tracks']=$tracks;
} // if tracks not defined
?>
