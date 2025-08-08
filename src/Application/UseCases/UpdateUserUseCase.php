<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Application\DTOs\UpdateUserDTO;
use App\Domain\Entities\User;
use App\Domain\Interfaces\UserRepositoryInterface;
use App\Domain\ValueObjects\Email;
use App\Domain\Exceptions\UserNotFoundException;
use App\Domain\Exceptions\InvalidUserDataException;

/**
 * UpdateUserUseCase
 * 
 * Caso de uso para atualizar usuário.
 * Implementa a lógica de negócio para atualizar um usuário existente.
 */
class UpdateUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Executa o caso de uso
     */
    public function execute(int $id, UpdateUserDTO $dto): User
    {
        // Busca o usuário
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw new UserNotFoundException('Usuário não encontrado');
        }

        // Cria o value object do email
        $email = new Email($dto->email);

        // Verifica se o email já existe (excluindo o usuário atual)
        if ($this->userRepository->emailExists($email, $id)) {
            throw new InvalidUserDataException('Email já está em uso');
        }

        // Atualiza o usuário
        $user->update($dto->name, $email);

        // Salva no repositório
        return $this->userRepository->update($user);
    }
} 