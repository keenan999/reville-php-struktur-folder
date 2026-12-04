<?php

// Restrict the document root when running PHP's development server with this router.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
$public = $path === '/' || preg_match(
    '~^/(?:index\.php|(?:pages|actions|admin)/[a-z][a-z-]*\.php|assets/(?:[a-z0-9_-]+/)+[a-z0-9_-]+\.(?:css|js|svg|webp|jpe?g|png|woff2))$~iD',
    $path
);
if ($public && ($path === '/' || is_file(__DIR__ . $path))) {
    return false;
}
http_response_code(404);
header('Content-Type: text/html; charset=UTF-8');
echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Halaman tidak ditemukan | Adidus La Dadas</title><h1>Halaman tidak ditemukan</h1><p><a href="/">Kembali ke beranda</a></p></html>';
return true;
