<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidEmailException;

/**
 * Email Value Object
 * 
 * Representa um endereço de email válido.
 * Encapsula a lógica de validação de email.
 */
class Email
{
    private string $value;

    public function __construct(string $email)
    {
        $this->validate($email);
        $this->value = strtolower(trim($email));
    }

    /**
     * Valida o formato do email
     */
    private function validate(string $email): void
    {
        if (empty(trim($email))) {
            throw new InvalidEmailException('Email não pode estar vazio');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException('Formato de email inválido');
        }

        if (strlen($email) > 255) {
            throw new InvalidEmailException('Email não pode ter mais de 255 caracteres');
        }
    }

    /**
     * Retorna o valor do email
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Verifica se dois emails são iguais
     */
    public function equals(Email $other): bool
    {
        return $this->value === $other->getValue();
    }

    /**
     * Converte para string
     */
    public function __toString(): string
    {
        return $this->value;
    }
} 