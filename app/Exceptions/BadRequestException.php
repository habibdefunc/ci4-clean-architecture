<?php

namespace App\Exceptions;

use Throwable;

class BadRequestException extends AppException
{
    /**
     * @param array<string, mixed>|null $errors
     */
    public function __construct(string $message = 'Bad request', ?array $errors = null, ?Throwable $previous = null)
    {
        parent::__construct($message, 400, $errors, $previous);
    }
}
