<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$file = __DIR__ . $uri;

// Logs and config must not be readable from the browser
if (preg_match('#^/+(logs|config)(/|$)#i', $uri)) {
    http_response_code(403);
    return true;
}

if ($uri !== '/' && file_exists($file)) {
    if (is_dir($file)) {
        foreach (['index.php', 'index.html'] as $index) {
            $candidate = rtrim($file, '/\\') . DIRECTORY_SEPARATOR . $index;
            if (file_exists($candidate)) {
                require $candidate;
                return true;
            }
        }
    } else {
        return false;
    }
}

// Without this, a dot in the URL (e.g. /api/users/email/a@b.com) confuses FlightPHP
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
