<?php

declare(strict_types=1);

namespace App\Interface\Middleware;

use App\Application\Services\AuthService;
use App\Domain\Exceptions\InvalidCredentialsException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * AuthMiddleware
 * 
 * Middleware para autenticação JWT.
 * Valida o token JWT em requisições protegidas.
 */
class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(
        private AuthService $authService
    ) {
    }

    /**
     * Processa o middleware
     */
    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        try {
            $token = $this->extractTokenFromRequest($request);
            $userData = $this->authService->validateToken($token);
            
            // Adiciona os dados do usuário à requisição
            $request = $request->withAttribute('user', $userData);
            
            return $handler->handle($request);
        } catch (InvalidCredentialsException $e) {
            $response = new \Slim\Psr7\Response();
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(401);
        } catch (\Exception $e) {
            $response = new \Slim\Psr7\Response();
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Erro de autenticação: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    /**
     * Extrai o token do header Authorization
     */
    private function extractTokenFromRequest(Request $request): string
    {
        $authorization = $request->getHeaderLine('Authorization');
        
        if (empty($authorization)) {
            throw new InvalidCredentialsException('Token não fornecido');
        }

        if (!str_starts_with($authorization, 'Bearer ')) {
            throw new InvalidCredentialsException('Formato de token inválido');
        }

        return substr($authorization, 7); // Remove "Bearer "
    }
} 