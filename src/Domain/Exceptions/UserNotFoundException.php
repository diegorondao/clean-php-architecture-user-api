<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

use Exception;

/**
 * UserNotFoundException
 * 
 * Exceção lançada quando um usuário não é encontrado.
 */
class UserNotFoundException extends Exception
{
    public function __construct(string $message = 'Usuário não encontrado', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
} 