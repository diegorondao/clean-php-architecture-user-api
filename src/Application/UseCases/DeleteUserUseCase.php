<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Interfaces\UserRepositoryInterface;
use App\Domain\Exceptions\UserNotFoundException;

/**
 * DeleteUserUseCase
 * 
 * Caso de uso para deletar usuário.
 * Implementa a lógica de negócio para remover um usuário.
 */
class DeleteUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Executa o caso de uso
     */
    public function execute(int $id): bool
    {
        // Verifica se o usuário existe
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw new UserNotFoundException('Usuário não encontrado');
        }

        // Remove o usuário
        return $this->userRepository->delete($id);
    }
} 