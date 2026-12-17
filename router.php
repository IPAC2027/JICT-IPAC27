<?php

/* Router for PHP's built-in web server, which ignores .htaccess files:

    php -S localhost:8000 router.php

Applies the same rules as the .htaccess files: data/, tmp/ and logs/ (data,
caches and logs read by PHP only), any hidden path (.git/, editor swap
files, ...) and backup copies (x.php~, x.php.bak, ...) are answered with 404.
Everything else is served as usual.

*/

if (php_sapi_name() !== 'cli-server') {
    http_response_code( 404 );
    exit;
}

// Not parse_url(): it reads "//data/x" as host "data" with path "/x".
$path =rawurldecode( explode( '?', $_SERVER['REQUEST_URI'], 2 )[0] );
$root =realpath( __DIR__ );

// Resolve "..", "." and duplicate slashes the same way the file system does.
$segments =[];
foreach (explode( '/', $path ) as $segment) {
    if ($segment === '' || $segment === '.') continue;
    if ($segment === '..') { array_pop( $segments ); continue; }
    $segments[] =$segment;
}

$blocked =false;
if (!empty($segments) && in_array( $segments[0], [ 'data', 'tmp', 'logs' ], true )) $blocked =true;
foreach ($segments as $segment) {
    if ($segment[0] === '.') $blocked =true; // .git, .htaccess, .file.swp, ...
    // Backup copies of PHP files would be sent as plain text
    if (preg_match( '/~$|\.(bak|old|orig|save|sw[a-p])$|^conference-secrets(-local)?\.php./i', $segment )) $blocked =true;
}

// Also check the real location, in case of symbolic links.
$real =realpath( $root .'/' .implode( '/', $segments ) );
if ($real !== false) {
    foreach ([ 'data', 'tmp', 'logs' ] as $dir) {
        if ($real === "$root/$dir" || str_starts_with( $real, "$root/$dir/" )) $blocked =true;
    }
}

if ($blocked) {
    http_response_code( 404 );
    echo "Not Found\n";
    return true;
}

return false; // let the built-in server handle the request

?>
