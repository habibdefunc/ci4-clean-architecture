<?php

namespace App\Exceptions;

use Throwable;

class NotFoundException extends AppException
{
    /**
     * @param array<string, mixed>|null $errors
     */
    public function __construct(string $message = 'Resource not found', ?array $errors = null, ?Throwable $previous = null)
    {
        parent::__construct($message, 404, $errors, $previous);
    }
}
