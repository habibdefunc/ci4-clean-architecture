<?php

declare(strict_types=1);

namespace App\Log;

/**
 * Request-scoped logging context (correlation ID & shared metadata such as user_id).
 */
final class LogContext
{
    private static ?string $requestId = null;

    /**
     * @var array<string, mixed>
     */
    private static array $extra = [];

    public static function getRequestId(): string
    {
        if (self::$requestId === null || self::$requestId === '') {
            self::$requestId = bin2hex(random_bytes(8));
        }

        return self::$requestId;
    }

    public static function setRequestId(?string $requestId): string
    {
        $sanitized = $requestId !== null
            ? substr((string) preg_replace('/[^a-zA-Z0-9._-]/', '', $requestId), 0, 64)
            : '';

        self::$requestId = $sanitized !== '' ? $sanitized : bin2hex(random_bytes(8));

        return self::$requestId;
    }

    public static function set(string $key, mixed $value): void
    {
        self::$extra[$key] = $value;
    }

    /**
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        return self::$extra;
    }

    public static function reset(): void
    {
        self::$requestId = null;
        self::$extra     = [];
    }
}
