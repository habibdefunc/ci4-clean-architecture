<?php

namespace App\Exceptions;

use Throwable;

class ForbiddenException extends AppException
{
    /**
     * @param array<string, mixed>|null $errors
     */
    public function __construct(string $message = 'Forbidden', ?array $errors = null, ?Throwable $previous = null)
    {
        parent::__construct($message, 403, $errors, $previous);
    }
}
