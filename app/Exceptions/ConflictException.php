<?php

namespace App\Exceptions;

use Throwable;

class ConflictException extends AppException
{
    /**
     * @param array<string, mixed>|null $errors
     */
    public function __construct(string $message = 'Conflict', ?array $errors = null, ?Throwable $previous = null)
    {
        parent::__construct($message, 409, $errors, $previous);
    }
}
