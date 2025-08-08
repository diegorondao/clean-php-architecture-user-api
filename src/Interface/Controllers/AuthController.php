<?php

declare(strict_types=1);

namespace App\Interface\Controllers;

use App\Application\DTOs\CreateUserDTO;
use App\Application\DTOs\LoginDTO;
use App\Application\Services\AuthService;
use App\Application\UseCases\CreateUserUseCase;
use App\Domain\Entities\User;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Domain\Exceptions\InvalidCredentialsException;
use App\Domain\Exceptions\InvalidUserDataException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

/**
 * AuthController
 * 
 * Controlador responsável por gerenciar a autenticação.
 * Implementa os endpoints de registro e login.
 */
class AuthController
{
    public function __construct(
        private AuthService $authService,
        private CreateUserUseCase $createUserUseCase
    ) {
    }

    /**
     * Registra um novo usuário
     */
    public function register(Request $request, Response $response): Response
    {
        try {
            $data = $request->getParsedBody();
            $dto = CreateUserDTO::fromArray($data);
            
            // Cria a entidade de usuário
            $user = new User(
                name: $dto->name,
                email: new Email($dto->email),
                password: new Password($dto->password)
            );
            
            // Registra e gera token
            $result = $this->authService->register($user);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'data' => $result,
                'message' => 'Usuário registrado com sucesso'
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(201);
        } catch (InvalidUserDataException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(400);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Erro ao registrar usuário: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    /**
     * Autentica um usuário
     */
    public function login(Request $request, Response $response): Response
    {
        try {
            $data = $request->getParsedBody();
            $dto = LoginDTO::fromArray($data);
            
            // Autentica e gera token
            $result = $this->authService->authenticate($dto);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'data' => $result,
                'message' => 'Login realizado com sucesso'
            ]));

            return $response->withHeader('Content-Type', 'application/json');
        } catch (InvalidCredentialsException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(401);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Erro ao realizar login: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    /**
     * Valida um token JWT
     */
    public function me(Request $request, Response $response): Response
    {
        try {
            $token = $this->extractTokenFromRequest($request);
            $userData = $this->authService->validateToken($token);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'data' => $userData,
                'message' => 'Token válido'
            ]));

            return $response->withHeader('Content-Type', 'application/json');
        } catch (InvalidCredentialsException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(401);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Erro ao validar token: ' . $e->getMessage()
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