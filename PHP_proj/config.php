<?php
// Centralized URL configuration for Core PHP frontend (PHP_proj)
if (!defined('BACKEND_BASE_URL')) {
    define('BACKEND_BASE_URL', 'https://lostandfoundsystem.infinityfreeapp.com');
}

if (!defined('FRONTEND_BASE_URL')) {
    define('FRONTEND_BASE_URL', 'https://lostandfoundsystem.infinityfreeapp.com/PHP_proj');
}

if (!function_exists('resolve_image_url')) {
    function resolve_image_url($rawPath)
    {
        $path = trim((string) $rawPath);
        if ($path === '') {
            return rtrim(FRONTEND_BASE_URL, '/') . '/no_image.png';
        }
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#^(\./|/)+#', '', $path);
        $path = preg_replace('#^Lost_And_Found/PHP_proj/images/#i', 'images/', $path);
        $path = preg_replace('#^PHP_proj/images/#i', 'images/', $path);
        if (stripos($path, 'images/') === 0) {
            return rtrim(FRONTEND_BASE_URL, '/') . '/' . $path;
        }
        return rtrim(FRONTEND_BASE_URL, '/') . '/images/' . basename($path);
    }
}
?>
