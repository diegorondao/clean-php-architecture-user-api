<?php

declare(strict_types=1);

namespace App\Interface\Controllers;

use App\Application\DTOs\CreateUserDTO;
use App\Application\DTOs\UpdateUserDTO;
use App\Application\UseCases\CreateUserUseCase;
use App\Application\UseCases\DeleteUserUseCase;
use App\Application\UseCases\GetUserUseCase;
use App\Application\UseCases\ListUsersUseCase;
use App\Application\UseCases\UpdateUserUseCase;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Exceptions\InvalidUserDataException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

/**
 * UserController
 * 
 * Controlador responsável por gerenciar as requisições relacionadas a usuários.
 * Implementa os endpoints CRUD para usuários.
 */
class UserController
{
    public function __construct(
        private CreateUserUseCase $createUserUseCase,
        private GetUserUseCase $getUserUseCase,
        private ListUsersUseCase $listUsersUseCase,
        private UpdateUserUseCase $updateUserUseCase,
        private DeleteUserUseCase $deleteUserUseCase
    ) {
    }

    /**
     * Lista todos os usuários
     */
    public function index(Request $request, Response $response): Response
    {
        try {
            $users = $this->listUsersUseCase->execute();
            
            $data = array_map(fn($user) => $user->toPublicArray(), $users);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'data' => $data,
                'message' => 'Usuários listados com sucesso'
            ]));

            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Erro ao listar usuários: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    /**
     * Busca um usuário por ID
     */
    public function show(Request $request, Response $response, array $args): Response
    {
        try {
            $id = (int) $args['id'];
            $user = $this->getUserUseCase->execute($id);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'data' => $user->toPublicArray(),
                'message' => 'Usuário encontrado com sucesso'
            ]));

            return $response->withHeader('Content-Type', 'application/json');
        } catch (UserNotFoundException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(404);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Erro ao buscar usuário: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    /**
     * Cria um novo usuário
     */
    public function store(Request $request, Response $response): Response
    {
        try {
            $data = $request->getParsedBody();
            $dto = CreateUserDTO::fromArray($data);
            
            $user = $this->createUserUseCase->execute($dto);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'data' => $user->toPublicArray(),
                'message' => 'Usuário criado com sucesso'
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
                'message' => 'Erro ao criar usuário: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    /**
     * Atualiza um usuário
     */
    public function update(Request $request, Response $response, array $args): Response
    {
        try {
            $id = (int) $args['id'];
            $data = $request->getParsedBody();
            $dto = UpdateUserDTO::fromArray($data);
            
            $user = $this->updateUserUseCase->execute($id, $dto);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'data' => $user->toPublicArray(),
                'message' => 'Usuário atualizado com sucesso'
            ]));

            return $response->withHeader('Content-Type', 'application/json');
        } catch (UserNotFoundException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(404);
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
                'message' => 'Erro ao atualizar usuário: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }

    /**
     * Remove um usuário
     */
    public function destroy(Request $request, Response $response, array $args): Response
    {
        try {
            $id = (int) $args['id'];
            $this->deleteUserUseCase->execute($id);
            
            $response->getBody()->write(json_encode([
                'success' => true,
                'message' => 'Usuário removido com sucesso'
            ]));

            return $response->withHeader('Content-Type', 'application/json');
        } catch (UserNotFoundException $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(404);
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Erro ao remover usuário: ' . $e->getMessage()
            ]));

            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(500);
        }
    }
} 