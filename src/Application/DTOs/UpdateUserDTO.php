<?php

declare(strict_types=1);

namespace App\Application\DTOs;

/**
 * UpdateUserDTO
 * 
 * Data Transfer Object para atualização de usuário.
 * Encapsula os dados necessários para atualizar um usuário existente.
 */
class UpdateUserDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email
    ) {
    }

    /**
     * Cria um DTO a partir de um array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            email: $data['email'] ?? ''
        );
    }

    /**
     * Converte para array
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
        ];
    }
} 