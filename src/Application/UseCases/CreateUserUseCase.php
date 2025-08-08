<?php

declare(strict_types=1);

namespace App\Application\UseCases;

use App\Application\DTOs\CreateUserDTO;
use App\Domain\Entities\User;
use App\Domain\Interfaces\UserRepositoryInterface;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Domain\Exceptions\InvalidUserDataException;

/**
 * CreateUserUseCase
 * 
 * Caso de uso para criação de usuário.
 * Implementa a lógica de negócio para criar um novo usuário.
 */
class CreateUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Executa o caso de uso
     */
    public function execute(CreateUserDTO $dto): User
    {
        // Cria os value objects
        $email = new Email($dto->email);
        $password = new Password($dto->password);

        // Verifica se o email já existe
        if ($this->userRepository->emailExists($email)) {
            throw new InvalidUserDataException('Email já está em uso');
        }

        // Cria a entidade de usuário
        $user = new User(
            name: $dto->name,
            email: $email,
            password: $password
        );

        // Salva no repositório
        return $this->userRepository->save($user);
    }
} 