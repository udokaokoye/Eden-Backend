<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Request;
use App\Response;

class RateLimitMiddleware implements MiddlewareInterface
{
    public function handle(Request $request): void
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        $maxRequests = (int) $config['rate_limit_max'];
        $windowSeconds = (int) $config['rate_limit_window'];
        $storageDir = dirname(__DIR__, 2) . '/storage/rate_limits';

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $file = $storageDir . '/' . md5($ip) . '.json';

        $now = time();
        $data = ['timestamps' => []];

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?: ['timestamps' => []];
        }

        $data['timestamps'] = array_values(array_filter(
            $data['timestamps'],
            fn(int $ts) => $ts > ($now - $windowSeconds)
        ));

        if (count($data['timestamps']) >= $maxRequests) {
            header('Retry-After: ' . $windowSeconds);
            Response::error('Too many requests', 429);
        }

        $data['timestamps'][] = $now;
        file_put_contents($file, json_encode($data), LOCK_EX);
    }
}
