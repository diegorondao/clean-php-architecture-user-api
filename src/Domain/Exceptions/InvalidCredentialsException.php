<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

use Exception;

/**
 * InvalidCredentialsException
 * 
 * Exceção lançada quando as credenciais de autenticação são inválidas.
 */
class InvalidCredentialsException extends Exception
{
    public function __construct(string $message = 'Credenciais inválidas', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
} 