<?php

declare(strict_types=1);

// Allow PHP's development server to serve files from the public directory.
// The root entry point also supports /assets URLs for existing local setups.
if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $publicRoot = realpath(__DIR__);
    $file = is_string($path) ? realpath(__DIR__ . '/' . rawurldecode($path)) : false;
    if ($file !== false && is_file($file) && str_starts_with($file, $publicRoot . DIRECTORY_SEPARATOR)
        && !str_starts_with(basename($file), '.') && strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'php') {
        if (realpath($_SERVER['DOCUMENT_ROOT'] ?? '') === $publicRoot) {
            return false;
        }
        $types = ['css' => 'text/css', 'js' => 'application/javascript', 'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon', 'png' => 'image/png',
            'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'otf' => 'font/otf',
            'txt' => 'text/plain'];
        header('Content-Type: ' . ($types[strtolower(pathinfo($file, PATHINFO_EXTENSION))] ?? mime_content_type($file)));
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            readfile($file);
        }
        return;
    }
}

header('Content-Type: text/html; charset=UTF-8');
$isHead = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD';
if ($isHead) {
    ob_start();
}
try {
    $router = require dirname(__DIR__) . '/bootstrap/app.php';
    require ROOT_PATH . '/routes/web.php';
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    if ($isHead) {
        ob_end_clean();
    }
    error_log(sprintf('[Duvin 500] %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    http_response_code(500);
    $appDebug = class_exists('Config', false) ? Config::get('APP_DEBUG') : false;
    $debug = $appDebug === 'true' || $appDebug === true;
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
    $requestPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $wantsJson = str_starts_with($requestPath, '/api/') || str_contains($accept, 'application/json');
    if ($debug) {
        if ($wantsJson) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo '<h1>Application Error (500)</h1>';
            echo '<p><strong>Message:</strong> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<p><strong>File:</strong> ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine() . '</p>';
            echo '<pre>' . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</pre>';
        }
    } elseif ($wantsJson) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['error' => 'Internal Server Error'], JSON_UNESCAPED_UNICODE);
    } else {
        $status = 500;
        $errorView = dirname(__DIR__) . '/app/views/errors/http.php';
        if (is_file($errorView)) {
            require $errorView;
        } else {
            echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>500 | Duvin</title><link rel="stylesheet" href="/assets/css/duvin-light.css"></head><body><main class="duvin-http-error"><h1>500 — Hệ thống đang tạm gián đoạn</h1><p>Vui lòng thử lại sau ít phút hoặc quay về trang chủ Duvin.</p><p><a href="/">Về trang chủ Duvin</a></p></main></body></html>';
        }
    }
    exit;
} finally {
    if ($isHead) {
        ob_end_clean();
    }
}
 