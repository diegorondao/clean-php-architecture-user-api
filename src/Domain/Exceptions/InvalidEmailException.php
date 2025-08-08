<?php

declare(strict_types=1);

namespace App\Domain\Exceptions;

use Exception;

/**
 * InvalidEmailException
 * 
 * Exceção lançada quando o email é inválido.
 */
class InvalidEmailException extends Exception
{
    public function __construct(string $message = 'Email inválido', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
} 