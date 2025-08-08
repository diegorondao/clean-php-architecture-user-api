<?php

declare(strict_types=1);

namespace App\Domain\Interfaces;

use App\Domain\Entities\User;
use App\Domain\ValueObjects\Email;

/**
 * UserRepositoryInterface
 * 
 * Interface que define os contratos para o repositório de usuários.
 * Segue o padrão Repository para abstrair o acesso a dados.
 */
interface UserRepositoryInterface
{
    /**
     * Salva um usuário
     */
    public function save(User $user): User;

    /**
     * Busca um usuário por ID
     */
    public function findById(int $id): ?User;

    /**
     * Busca um usuário por email
     */
    public function findByEmail(Email $email): ?User;

    /**
     * Lista todos os usuários
     */
    public function findAll(): array;

    /**
     * Atualiza um usuário
     */
    public function update(User $user): User;

    /**
     * Remove um usuário
     */
    public function delete(int $id): bool;

    /**
     * Verifica se um email já existe
     */
    public function emailExists(Email $email, ?int $excludeId = null): bool;
} 