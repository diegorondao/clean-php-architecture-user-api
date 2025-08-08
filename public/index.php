<?php

declare(strict_types=1);

use DI\ContainerBuilder;
use Slim\Factory\AppFactory;
use Dotenv\Dotenv;

require_once __DIR__ . '/../vendor/autoload.php';

// Carrega as variáveis de ambiente
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Configura o container de injeção de dependência
$containerBuilder = new ContainerBuilder();

// Adiciona definições do container
$containerBuilder->addDefinitions([
    // Repositórios
    \App\Domain\Interfaces\UserRepositoryInterface::class => \DI\create(\App\Infrastructure\Repositories\MySQLUserRepository::class),
    
    // Serviços
    \App\Infrastructure\Auth\JWTService::class => \DI\create(\App\Infrastructure\Auth\JWTService::class),
    \App\Application\Services\AuthService::class => \DI\create(\App\Application\Services\AuthService::class),
    
    // Casos de uso
    \App\Application\UseCases\CreateUserUseCase::class => \DI\create(\App\Application\UseCases\CreateUserUseCase::class),
    \App\Application\UseCases\GetUserUseCase::class => \DI\create(\App\Application\UseCases\GetUserUseCase::class),
    \App\Application\UseCases\ListUsersUseCase::class => \DI\create(\App\Application\UseCases\ListUsersUseCase::class),
    \App\Application\UseCases\UpdateUserUseCase::class => \DI\create(\App\Application\UseCases\UpdateUserUseCase::class),
    \App\Application\UseCases\DeleteUserUseCase::class => \DI\create(\App\Application\UseCases\DeleteUserUseCase::class),
    
    // Controladores
    \App\Interface\Controllers\AuthController::class => \DI\create(\App\Interface\Controllers\AuthController::class),
    \App\Interface\Controllers\UserController::class => \DI\create(\App\Interface\Controllers\UserController::class),
    
    // Middleware
    \App\Interface\Middleware\AuthMiddleware::class => \DI\create(\App\Interface\Middleware\AuthMiddleware::class),
]);

$container = $containerBuilder->build();

// Cria a aplicação Slim
$app = AppFactory::createFromContainer($container);

// Adiciona middleware de parsing JSON
$app->addBodyParsingMiddleware();

// Adiciona middleware de tratamento de erros
$errorMiddleware = $app->addErrorMiddleware(true, true, true);

// Registra as rotas
\App\Interface\Routes\ApiRoutes::register($app);

// Rota de teste
$app->get('/', function ($request, $response) {
    $response->getBody()->write(json_encode([
        'message' => 'Clean PHP Architecture - User Management API',
        'version' => '1.0.0',
        'status' => 'running'
    ]));
    return $response->withHeader('Content-Type', 'application/json');
});

// Executa a aplicação
$app->run(); 