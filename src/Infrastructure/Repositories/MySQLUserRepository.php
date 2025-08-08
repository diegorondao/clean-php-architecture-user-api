<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\User;
use App\Domain\Interfaces\UserRepositoryInterface;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Infrastructure\Database\DatabaseConnection;
use PDO;

/**
 * MySQLUserRepository
 * 
 * Implementação do repositório de usuários usando MySQL.
 * Implementa a interface UserRepositoryInterface.
 */
class MySQLUserRepository implements UserRepositoryInterface
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = DatabaseConnection::getConnection();
    }

    /**
     * Salva um usuário
     */
    public function save(User $user): User
    {
        $sql = "INSERT INTO users (name, email, password, created_at, updated_at) 
                VALUES (:name, :email, :password, :created_at, :updated_at)";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            'name' => $user->getName(),
            'email' => $user->getEmail()->getValue(),
            'password' => $user->getPassword()->getHash(),
            'created_at' => $user->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at' => $user->getUpdatedAt()->format('Y-m-d H:i:s'),
        ]);

        $id = (int) $this->connection->lastInsertId();
        
        return new User(
            name: $user->getName(),
            email: $user->getEmail(),
            password: $user->getPassword(),
            id: $id,
            createdAt: $user->getCreatedAt(),
            updatedAt: $user->getUpdatedAt()
        );
    }

    /**
     * Busca um usuário por ID
     */
    public function findById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return $this->createUserFromData($data);
    }

    /**
     * Busca um usuário por email
     */
    public function findByEmail(Email $email): ?User
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['email' => $email->getValue()]);

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return $this->createUserFromData($data);
    }

    /**
     * Lista todos os usuários
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM users ORDER BY created_at DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();

        $users = [];
        while ($data = $stmt->fetch()) {
            $users[] = $this->createUserFromData($data);
        }

        return $users;
    }

    /**
     * Atualiza um usuário
     */
    public function update(User $user): User
    {
        $sql = "UPDATE users 
                SET name = :name, email = :email, password = :password, updated_at = :updated_at 
                WHERE id = :id";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            'id' => $user->getId(),
            'name' => $user->getName(),
            'email' => $user->getEmail()->getValue(),
            'password' => $user->getPassword()->getHash(),
            'updated_at' => $user->getUpdatedAt()->format('Y-m-d H:i:s'),
        ]);

        return $user;
    }

    /**
     * Remove um usuário
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Verifica se um email já existe
     */
    public function emailExists(Email $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        $params = ['email' => $email->getValue()];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Cria um objeto User a partir dos dados do banco
     */
    private function createUserFromData(array $data): User
    {
        return new User(
            name: $data['name'],
            email: new Email($data['email']),
            password: new Password($data['password'], true),
            id: (int) $data['id'],
            createdAt: new \DateTimeImmutable($data['created_at']),
            updatedAt: new \DateTimeImmutable($data['updated_at'])
        );
    }
} 