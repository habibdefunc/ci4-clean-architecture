<?php

declare(strict_types=1);

namespace App\Log;

use App\Log\Handlers\StructuredJsonHandler;
use CodeIgniter\Log\Exceptions\LogException;
use CodeIgniter\Log\Logger as BaseLogger;
use Stringable;
use Throwable;

/**
 * Extended CI4 built-in Logger with automatic sensitive-data redaction
 * and structured context forwarding to StructuredJsonHandler.
 */
class AppLogger extends BaseLogger
{
    /**
     * Lowercase keys that will always be redacted recursively in log context.
     *
     * @var list<string>
     */
    private const SENSITIVE_KEYS = [
        'password',
        'pass',
        'passwd',
        'pwd',
        'token',
        'access_token',
        'refresh_token',
        'id_token',
        'authorization',
        'cookie',
        'set-cookie',
        'secret',
        'client_secret',
        'api_key',
        'apikey',
        'private_key',
        'otp',
        'pin',
        'cvv',
        'credit_card',
    ];

    /**
     * @param mixed                $level
     * @param array<string, mixed> $context
     */
    public function log($level, string|Stringable $message, array $context = []): void
    {
        if (is_numeric($level)) {
            $level = array_search((int) $level, $this->logLevels, true);
        }

        if (! is_string($level) || ! array_key_exists($level, $this->logLevels)) {
            throw LogException::forInvalidLogLevel((string) $level);
        }

        if (! in_array($level, $this->loggableLevels, true)) {
            return;
        }

        $sanitizedForInterpolation = $this->redactContext($context);
        $interpolatedMessage       = $this->interpolate($message, $sanitizedForInterpolation);
        $structuredContext         = $this->normalizeContext($sanitizedForInterpolation);

        if ($this->cacheLogs) {
            $this->logCache[] = ['level' => $level, 'msg' => $interpolatedMessage];
        }

        foreach ($this->handlerConfig as $className => $config) {
            if (! array_key_exists($className, $this->handlers)) {
                $this->handlers[$className] = new $className($config);
            }

            $handler = $this->handlers[$className];

            if (! $handler->canHandle($level)) {
                continue;
            }

            $handler->setDateFormat($this->dateFormat);

            $handled = $handler instanceof StructuredJsonHandler
                ? $handler->handleStructured($level, $interpolatedMessage, $structuredContext)
                : $handler->handle($level, $interpolatedMessage);

            if (! $handled) {
                break;
            }
        }
    }

    /**
     * Recursively masks sensitive keys in log context.
     *
     * @param array<int|string, mixed> $data
     *
     * @return array<int|string, mixed>
     */
    private function redactContext(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            if (in_array($normalizedKey, self::SENSITIVE_KEYS, true)) {
                $sanitized[$key] = '[REDACTED]';
                continue;
            }

            if (is_array($value)) {
                $sanitized[$key] = $this->redactContext($value);
                continue;
            }

            $sanitized[$key] = $value;
        }

        return $sanitized;
    }

    /**
     * Normalizes non-JSON-friendly objects (such as Throwable) for structured JSON logs.
     *
     * @param array<int|string, mixed> $data
     *
     * @return array<int|string, mixed>
     */
    private function normalizeContext(array $data): array
    {
        $normalized = [];

        foreach ($data as $key => $value) {
            if ($value instanceof Throwable) {
                $normalized[$key] = [
                    'class'   => $value::class,
                    'message' => $value->getMessage(),
                    'code'    => $value->getCode(),
                    'file'    => clean_path($value->getFile()),
                    'line'    => $value->getLine(),
                ];
                continue;
            }

            if (is_array($value)) {
                $normalized[$key] = $this->normalizeContext($value);
                continue;
            }

            if ($value instanceof Stringable) {
                $normalized[$key] = (string) $value;
                continue;
            }

            if (is_object($value)) {
                $normalized[$key] = $value::class;
                continue;
            }

            $normalized[$key] = $value;
        }

        return $normalized;
    }
}
