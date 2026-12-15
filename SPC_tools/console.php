<?php

/* Debug/warning messages for the browser's developer console.

Messages are collected with spc_console() while the page is built, and
spc_console_script() returns a <script> block that writes them with
console.<level>(), so they don't appear in the page itself.
Levels: 'log', 'info', 'warn', 'error'.

*/

if (!function_exists('spc_console')) {

    $spc_console_messages =[];

    function spc_console( $_message, $_level ='log' ) {
        global $spc_console_messages;
        if (!in_array( $_level, [ 'log', 'info', 'warn', 'error' ] )) $_level ='log';
        $spc_console_messages[] =[ $_level, is_string($_message) ? $_message : print_r( $_message, true ) ];
    }

    function spc_console_script() {
        global $spc_console_messages;
        if (empty($spc_console_messages)) return '';

        $js ="<script>\n";
        foreach ($spc_console_messages as $m) {
            $js .=sprintf( "console.%s(%s);\n", $m[0],
                json_encode( '[SPC tools] ' .$m[1], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE ));
        }
        return $js ."</script>\n";
    }
}

?>
