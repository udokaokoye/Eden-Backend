<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Request;
use App\Response;

class CorsMiddleware implements MiddlewareInterface
{
    public function handle(Request $request): void
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $allowedOrigins = $config['cors_origins'];
        $origin = $request->getHeader('origin') ?? '';

        if (in_array($origin, $allowedOrigins, true) || in_array('*', $allowedOrigins, true)) {
            header("Access-Control-Allow-Origin: $origin");
        }

        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        header('Access-Control-Max-Age: 86400');

        if ($request->getMethod() === 'OPTIONS') {
            Response::json(null, 204);
        }
    }
}
