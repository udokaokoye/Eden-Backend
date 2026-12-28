<?php

declare(strict_types=1);

use App\Response;
use App\Middleware\CorsMiddleware;
use App\Middleware\RateLimitMiddleware;
use App\Controller\UserController;
use App\Controller\InvitationController;
use App\Middleware\AuthMiddleware;

$router->group('', function ($router) {

    // Public routes
    $router->group('/api/v1', function ($router) {
        $router->get('/health', function ($request) {
            Response::success(['status' => 'ok']);
        });

        $router->get('/auth/check-email', [UserController::class, 'checkProfile']);
        
    });

    // Protected routes
    $router->group('/api/v1', function ($router) {
        $router->post('/users', [UserController::class, 'store']);
        $router->get('/users/me', [UserController::class, 'me']);
        
        $router->post('/invite/create', [InvitationController::class, 'addInvite']);
        $router->get('/invite/status', [InvitationController::class, 'checkStatus']);
        $router->post('/invite/verify', [InvitationController::class, 'verifyInvite']);
        $router->get('/auth/test-token', [UserController::class, 'testToken']);
    }, [AuthMiddleware::class]);

}, [CorsMiddleware::class, RateLimitMiddleware::class]);
