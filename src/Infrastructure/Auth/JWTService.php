<?php

declare(strict_types=1);

namespace App\Infrastructure\Auth;

use App\Domain\Entities\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

/**
 * JWTService
 * 
 * Serviço para gerenciamento de tokens JWT.
 * Responsável por gerar e validar tokens de autenticação.
 */
class JWTService
{
    private string $secret;
    private int $expiration;

    public function __construct()
    {
        $this->secret = $_ENV['JWT_SECRET'] ?? 'default-secret-key';
        $this->expiration = (int) ($_ENV['JWT_EXPIRATION'] ?? 3600);
    }

    /**
     * Gera um token JWT para um usuário
     */
    public function generateToken(User $user): string
    {
        $payload = [
            'user_id' => $user->getId(),
            'email' => $user->getEmail()->getValue(),
            'name' => $user->getName(),
            'iat' => time(),
            'exp' => time() + $this->expiration,
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    /**
     * Valida um token JWT
     */
    public function validateToken(string $token): array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
            return (array) $decoded;
        } catch (Exception $e) {
            throw new Exception('Token inválido: ' . $e->getMessage());
        }
    }

    /**
     * Extrai o ID do usuário de um token
     */
    public function getUserIdFromToken(string $token): int
    {
        $payload = $this->validateToken($token);
        return (int) $payload['user_id'];
    }

    /**
     * Verifica se um token está expirado
     */
    public function isTokenExpired(string $token): bool
    {
        try {
            $payload = $this->validateToken($token);
            return time() > $payload['exp'];
        } catch (Exception $e) {
            return true;
        }
    }

    /**
     * Renova um token JWT
     */
    public function refreshToken(string $token): string
    {
        $payload = $this->validateToken($token);
        
        // Remove campos que não devem ser copiados
        unset($payload['iat'], $payload['exp']);
        
        // Adiciona novos timestamps
        $payload['iat'] = time();
        $payload['exp'] = time() + $this->expiration;

        return JWT::encode($payload, $this->secret, 'HS256');
    }
} 