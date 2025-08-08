<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

use Exception;

/**
 * InvalidUserDataException
 * 
 * Exceção lançada quando os dados do usuário são inválidos.
 */
class InvalidUserDataException extends Exception
{
    public function __construct(string $message = 'Dados do usuário inválidos', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
} 