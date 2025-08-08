<?php

declare(strict_types=1);

namespace App\Application\DTOs;

/**
 * LoginDTO
 * 
 * Data Transfer Object para login de usuário.
 * Encapsula os dados necessários para autenticação.
 */
class LoginDTO
{
    public function __construct(
        public readonly string $email,
        public readonly string $password
    ) {
    }

    /**
     * Cria um DTO a partir de um array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'] ?? '',
            password: $data['password'] ?? ''
        );
    }

    /**
     * Converte para array
     */
    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'password' => $this->password,
        ];
    }
} 