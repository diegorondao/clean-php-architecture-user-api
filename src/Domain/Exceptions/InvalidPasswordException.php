<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

use Exception;

/**
 * InvalidPasswordException
 * 
 * Exceção lançada quando a senha é inválida.
 */
class InvalidPasswordException extends Exception
{
    public function __construct(string $message = 'Senha inválida', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
} 