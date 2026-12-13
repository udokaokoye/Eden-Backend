<?php

declare(strict_types=1);

use App\Response;
use App\Middleware\CorsMiddleware;
use App\Middleware\RateLimitMiddleware;
use App\Controller\UserController;
// use App\Middleware\AuthMiddleware;

$router->group('', function ($router) {

    // Public routes
    $router->group('/api/v1', function ($router) {
        $router->get('/health', function ($request) {
            Response::success(['status' => 'ok']);
        });

        $router->get('/auth/check-email', [UserController::class, 'checkProfile']);
    });

    // Protected routes
    // $router->group('/api/v1', function ($router) {
    //     // Add authenticated routes here, handled by controllers in src/Controller.
    // }, [AuthMiddleware::class]);

}, [CorsMiddleware::class, RateLimitMiddleware::class]);
