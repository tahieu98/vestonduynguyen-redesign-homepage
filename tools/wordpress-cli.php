<?php
// Run from the project root with the Laragon PHP binary. No HTTP entry point.
if (PHP_SAPI!=='cli') exit;
$_SERVER['HTTP_HOST']='vestonduynguyen-redesign-web-local.test';
$_SERVER['REQUEST_URI']='/';
$_SERVER['SERVER_PROTOCOL']='HTTP/1.1';
$_SERVER['REQUEST_METHOD']='GET';
define('WP_USE_THEMES',false);

require dirname(__DIR__).'/wordpress/wp-load.php';
if (wp_get_environment_type()!=='local' || home_url()!=='http://vestonduynguyen-redesign-web-local.test') throw new RuntimeException('Unexpected environment');
switch ($argv[1]??'') {
    case 'export':
        echo wp_json_encode(dn_graph_feed(),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        break;
    case 'publish-index':
        $snapshot=json_decode(stream_get_contents(STDIN),true,10,JSON_THROW_ON_ERROR);
        $feed=dn_graph_feed();
        if (array_column($feed,'hash','key')!==$snapshot['hashes']) throw new RuntimeException('Content changed during indexing. Retry.');
        update_option('dn_embedding_snapshot',$snapshot,false);
        echo "Updated semantic map\n";
        break;
    case 'prepare':
        require __DIR__.'/prepare-editor.php';
        break;
    default:
        throw new InvalidArgumentException('Use prepare, export or publish-index');
}

