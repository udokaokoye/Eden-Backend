<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Request;
use App\Response;
use Firebase\JWT\JWT;
use Firebase\JWT\JWK;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request): void
    {
        $header = $request->getHeader('authorization');

        if (!$header || !str_starts_with($header, 'Bearer ')) {
            Response::error('Missing or invalid authorization header', 401);
        }

        $token = substr($header, 7);
        $supabaseUrl = $_ENV['SUPABASE_URL'] ?? '';

        if ($supabaseUrl === '') {
            Response::error('Server misconfiguration', 500);
        }

        try {
            $keys = self::getJwks($supabaseUrl);
            $decoded = JWT::decode($token, $keys);
            $request->setUser([
                'sub'   => $decoded->sub,
                'email' => $decoded->email ?? null,
            ]);
        } catch (\Exception $e) {
            Response::error('Invalid or expired token', 401);
        }
    }

    /**
     * Fetch and cache JWKS from Supabase (cached for 1 hour)
     */
    private static function getJwks(string $supabaseUrl): array
    {
        $cacheFile = dirname(__DIR__, 2) . '/storage/jwks_cache.json';
        $cacheTtl = 3600;

        if (file_exists($cacheFile)) {
            $cached = json_decode(file_get_contents($cacheFile), true);
            if ($cached && ($cached['fetched_at'] ?? 0) > time() - $cacheTtl) {
                return JWK::parseKeySet($cached['jwks']);
            }
        }

        $jwksUrl = rtrim($supabaseUrl, '/') . '/auth/v1/.well-known/jwks.json';
        $jwksJson = file_get_contents($jwksUrl);

        if (!$jwksJson) {
            throw new \RuntimeException('Failed to fetch JWKS');
        }

        $jwks = json_decode($jwksJson, true);
        file_put_contents($cacheFile, json_encode([
            'fetched_at' => time(),
            'jwks' => $jwks,
        ]), LOCK_EX);

        return JWK::parseKeySet($jwks);
    }
}
