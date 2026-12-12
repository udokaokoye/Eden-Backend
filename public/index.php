<?php

declare(strict_types=1);

// ── Load .env ──────────────────────────────────────────────────────────────
(function (string $path): void {
    if (!file_exists($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }
})(dirname(__DIR__) . '/.env');

// ── Autoloader ─────────────────────────────────────────────────────────────
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Router;
use App\Request;
use App\Exception\ExceptionHandler;

// ── Global exception handler ───────────────────────────────────────────────
ExceptionHandler::register();

// ── Bootstrap ──────────────────────────────────────────────────────────────
$router = new Router();
$request = new Request();

// Load route definitions
require dirname(__DIR__) . '/routes/api.php';

// Dispatch
$router->dispatch($request);
