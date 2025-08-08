<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Entities\User;
use App\Domain\Interfaces\UserRepositoryInterface;
use App\Domain\Exceptions\UserNotFoundException;

/**
 * GetUserUseCase
 * 
 * Caso de uso para buscar usuário por ID.
 * Implementa a lógica de negócio para recuperar um usuário.
 */
class GetUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Executa o caso de uso
     */
    public function execute(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw new UserNotFoundException('Usuário não encontrado');
        }

        return $user;
    }
} 