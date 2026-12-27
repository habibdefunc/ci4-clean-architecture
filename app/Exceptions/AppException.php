<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class AppException extends RuntimeException
{
    protected int $statusCode;

    /** @var array<string, mixed>|null */
    protected ?array $errors;

    /**
     * @param array<string, mixed>|null $errors
     */
    public function __construct(
        string $message = 'Internal server error',
        int $statusCode = 500,
        ?array $errors = null,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
        $this->statusCode = $statusCode;
        $this->errors     = $errors;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }
}
