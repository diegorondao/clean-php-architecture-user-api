<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidPasswordException;

/**
 * Password Value Object
 * 
 * Representa uma senha segura.
 * Encapsula a lógica de hash e verificação de senhas.
 */
class Password
{
    private string $hash;

    public function __construct(string $password, bool $isHashed = false)
    {
        if ($isHashed) {
            $this->hash = $password;
        } else {
            $this->validate($password);
            $this->hash = $this->hashPassword($password);
        }
    }

    /**
     * Valida a senha
     */
    private function validate(string $password): void
    {
        if (empty($password)) {
            throw new InvalidPasswordException('Senha não pode estar vazia');
        }

        if (strlen($password) < 6) {
            throw new InvalidPasswordException('Senha deve ter pelo menos 6 caracteres');
        }

        if (strlen($password) > 255) {
            throw new InvalidPasswordException('Senha não pode ter mais de 255 caracteres');
        }
    }

    /**
     * Faz o hash da senha
     */
    private function hashPassword(string $password): string
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        if ($hash === false) {
            throw new InvalidPasswordException('Erro ao gerar hash da senha');
        }

        return $hash;
    }

    /**
     * Verifica se a senha fornecida é válida
     */
    public function verify(string $password): bool
    {
        return password_verify($password, $this->hash);
    }

    /**
     * Retorna o hash da senha
     */
    public function getHash(): string
    {
        return $this->hash;
    }

    /**
     * Verifica se a senha precisa ser re-hasheada
     */
    public function needsRehash(): bool
    {
        return password_needs_rehash($this->hash, PASSWORD_DEFAULT);
    }

    /**
     * Converte para string (retorna o hash)
     */
    public function __toString(): string
    {
        return $this->hash;
    }
} 