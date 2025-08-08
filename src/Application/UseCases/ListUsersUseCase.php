<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Entities\User;
use App\Domain\Interfaces\UserRepositoryInterface;

/**
 * ListUsersUseCase
 * 
 * Caso de uso para listar todos os usuários.
 * Implementa a lógica de negócio para recuperar a lista de usuários.
 */
class ListUsersUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Executa o caso de uso
     */
    public function execute(): array
    {
        return $this->userRepository->findAll();
    }
} 