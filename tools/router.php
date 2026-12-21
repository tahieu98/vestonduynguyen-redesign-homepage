<?php
// Router for the local, loopback-only PHP development server.
$root = realpath(__DIR__ . '/../wordpress');
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = realpath($root . $uri);
if ($file && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file)) {
    if (str_contains($uri, '/uploads/') && !preg_match('/\.(?:jpe?g|png|gif|webp|avif|woff2?|pdf|mp4)$/i', $uri)) {
        http_response_code(404);
        exit;
    }
    if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['webp','woff2','mp4'],true)) {
        $mime = ['webp'=>'image/webp','woff2'=>'font/woff2','mp4'=>'video/mp4'][strtolower(pathinfo($file,PATHINFO_EXTENSION))];
        header('Content-Type: '.$mime);
        header('Accept-Ranges: bytes');
        $size=filesize($file);
        $start=0;
        $end=$size-1;
        if (preg_match('/^bytes=(\d+)-(\d*)$/', $_SERVER['HTTP_RANGE']??'', $parts)) {
            $start=(int)$parts[1];
            if ($parts[2]!=='') $end=min($end,(int)$parts[2]);
            if ($start>$end) { http_response_code(416); exit; }
            http_response_code(206);
            header("Content-Range: bytes $start-$end/$size");
        }
        header('Content-Length: '.($end-$start+1));
        if ($_SERVER['REQUEST_METHOD']!=='HEAD') {
            $fp=fopen($file,'rb');
            fseek($fp,$start);
            stream_copy_to_stream($fp,fopen('php://output','wb'),$end-$start+1);
        }
        exit;
    }
    return false;
}
if (preg_match('#^/wp-admin(?:/.*)?$#',$uri) && $file && is_dir($file)) return false;
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
unset($_SERVER['PATH_INFO']);
require $root . '/index.php';
