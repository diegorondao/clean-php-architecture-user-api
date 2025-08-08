<?php

declare(strict_types=1);

namespace App\Interface\Routes;

use App\Interface\Controllers\AuthController;
use App\Interface\Controllers\UserController;
use App\Interface\Middleware\AuthMiddleware;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

/**
 * ApiRoutes
 * 
 * Configuração das rotas da API.
 * Define todos os endpoints disponíveis.
 */
class ApiRoutes
{
    public static function register(App $app): void
    {
        // Grupo de rotas da API
        $app->group('/api', function (RouteCollectorProxy $group) {
            
            // Rotas de autenticação (públicas)
            $group->group('/auth', function (RouteCollectorProxy $authGroup) {
                $authGroup->post('/register', [AuthController::class, 'register']);
                $authGroup->post('/login', [AuthController::class, 'login']);
                $authGroup->get('/me', [AuthController::class, 'me']);
            });

            // Rotas de usuários (protegidas)
            $group->group('/users', function (RouteCollectorProxy $usersGroup) {
                $usersGroup->get('', [UserController::class, 'index']);
                $usersGroup->get('/{id}', [UserController::class, 'show']);
                $usersGroup->post('', [UserController::class, 'store']);
                $usersGroup->put('/{id}', [UserController::class, 'update']);
                $usersGroup->delete('/{id}', [UserController::class, 'destroy']);
            })->add(AuthMiddleware::class);
        });
    }
} 