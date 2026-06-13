<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$publicRoot = realpath(__DIR__.'/public');
$publicPath = realpath(__DIR__.'/public'.$uri);

if ($uri !== '/' && $publicRoot && $publicPath && is_file($publicPath) && str_starts_with($publicPath, $publicRoot.DIRECTORY_SEPARATOR)) {
    $extension = strtolower(pathinfo($publicPath, PATHINFO_EXTENSION));
    $contentTypes = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'application/javascript; charset=UTF-8',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'json' => 'application/json; charset=UTF-8',
    ];

    header('Content-Type: '.($contentTypes[$extension] ?? 'application/octet-stream'));
    header('Content-Length: '.filesize($publicPath));
    readfile($publicPath);

    return true;
}

require_once __DIR__.'/public/index.php';
