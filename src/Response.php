<?php

declare(strict_types=1);

namespace App;

class Response
{
    public static function json(mixed $data, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function success(mixed $data = null, ?string $message = null, int $statusCode = 200): never
    {
        $response = ['success' => true];
        if ($message !== null) $response['message'] = $message;
        $response['data'] = $data;
        self::json($response, $statusCode);
    }

    public static function error(string $message, int $statusCode = 400, mixed $errors = null): never
    {
        $response = ['success' => false, 'message' => $message];
        if ($errors !== null) $response['errors'] = $errors;
        self::json($response, $statusCode);
    }
}
