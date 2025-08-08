<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Domain\Exceptions\InvalidUserDataException;

/**
 * User Entity
 * 
 * Representa a entidade de usuário no domínio da aplicação.
 * Contém as regras de negócio relacionadas ao usuário.
 */
class User
{
    private ?int $id;
    private string $name;
    private Email $email;
    private Password $password;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        string $name,
        Email $email,
        Password $password,
        ?int $id = null,
        ?\DateTimeImmutable $createdAt = null,
        ?\DateTimeImmutable $updatedAt = null
    ) {
        $this->validateName($name);
        
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->createdAt = $createdAt ?? new \DateTimeImmutable();
        $this->updatedAt = $updatedAt ?? new \DateTimeImmutable();
    }

    /**
     * Valida o nome do usuário
     */
    private function validateName(string $name): void
    {
        if (empty(trim($name))) {
            throw new InvalidUserDataException('Nome não pode estar vazio');
        }

        if (strlen($name) < 2) {
            throw new InvalidUserDataException('Nome deve ter pelo menos 2 caracteres');
        }

        if (strlen($name) > 100) {
            throw new InvalidUserDataException('Nome não pode ter mais de 100 caracteres');
        }
    }

    /**
     * Atualiza os dados do usuário
     */
    public function update(string $name, Email $email): void
    {
        $this->validateName($name);
        
        $this->name = $name;
        $this->email = $email;
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * Atualiza a senha do usuário
     */
    public function updatePassword(Password $newPassword): void
    {
        $this->password = $newPassword;
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * Verifica se a senha fornecida é válida
     */
    public function verifyPassword(string $password): bool
    {
        return $this->password->verify($password);
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getPassword(): Password
    {
        return $this->password;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * Converte a entidade para array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email->getValue(),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Converte a entidade para array (sem dados sensíveis)
     */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email->getValue(),
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
        ];
    }
} 