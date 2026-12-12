<?php

declare(strict_types=1);

namespace App\Exception;

use App\Response;

class ExceptionHandler
{
    public static function register(): void
    {
        set_exception_handler([self::class, 'handle']);
    }

    public static function handle(\Throwable $e): void
    {
        if ($e instanceof ValidationException) {
            Response::error($e->getMessage(), 422, $e->getErrors());
        }

        if ($e instanceof NotFoundException) {
            Response::error($e->getMessage(), 404);
        }

        error_log('[ExceptionHandler] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        error_log('[ExceptionHandler] ' . $e->getTraceAsString());

        $message = ($_ENV['APP_DEBUG'] ?? 'false') === 'true'
            ? $e->getMessage()
            : 'Internal server error';

        Response::error($message, 500);
    }
}
