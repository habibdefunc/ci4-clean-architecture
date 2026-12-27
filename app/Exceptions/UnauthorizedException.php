<?php

namespace App\Exceptions;

use Throwable;

class UnauthorizedException extends AppException
{
    /**
     * @param array<string, mixed>|null $errors
     */
    public function __construct(string $message = 'Unauthorized', ?array $errors = null, ?Throwable $previous = null)
    {
        parent::__construct($message, 401, $errors, $previous);
    }
}
