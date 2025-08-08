<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\DTOs\LoginDTO;
use App\Domain\Entities\User;
use App\Domain\Interfaces\UserRepositoryInterface;
use App\Domain\ValueObjects\Email;
use App\Infrastructure\Auth\JWTService;
use App\Domain\Exceptions\InvalidCredentialsException;

/**
 * AuthService
 * 
 * Serviço de autenticação.
 * Responsável por autenticar usuários e gerar tokens JWT.
 */
class AuthService
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private JWTService $jwtService
    ) {
    }

    /**
     * Autentica um usuário e retorna um token JWT
     */
    public function authenticate(LoginDTO $loginDTO): array
    {
        // Busca o usuário por email
        $email = new Email($loginDTO->email);
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            throw new InvalidCredentialsException('Credenciais inválidas');
        }

        // Verifica a senha
        if (!$user->verifyPassword($loginDTO->password)) {
            throw new InvalidCredentialsException('Credenciais inválidas');
        }

        // Gera o token JWT
        $token = $this->jwtService->generateToken($user);

        return [
            'token' => $token,
            'user' => $user->toPublicArray(),
            'expires_in' => 3600, // 1 hora
        ];
    }

    /**
     * Registra um novo usuário e retorna um token JWT
     */
    public function register(User $user): array
    {
        // Salva o usuário
        $savedUser = $this->userRepository->save($user);

        // Gera o token JWT
        $token = $this->jwtService->generateToken($savedUser);

        return [
            'token' => $token,
            'user' => $savedUser->toPublicArray(),
            'expires_in' => 3600, // 1 hora
        ];
    }

    /**
     * Valida um token JWT e retorna os dados do usuário
     */
    public function validateToken(string $token): array
    {
        $payload = $this->jwtService->validateToken($token);
        $userId = (int) $payload['user_id'];

        $user = $this->userRepository->findById($userId);

        if ($user === null) {
            throw new InvalidCredentialsException('Usuário não encontrado');
        }

        return $user->toPublicArray();
    }
} 