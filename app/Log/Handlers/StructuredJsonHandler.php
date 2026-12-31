<?php

declare(strict_types=1);

namespace App\Log\Handlers;

use App\Log\LogContext;
use CodeIgniter\Log\Handlers\BaseHandler;
use DateTimeImmutable;

/**
 * Industry-standard structured JSON Lines (NDJSON) log handler for CI4.
 * Supports daily rotating files with retention cleanup ('file') and container 'stderr'.
 */
class StructuredJsonHandler extends BaseHandler
{
    protected string $driver;
    protected string $path;
    protected string $filePrefix;
    protected string $fileExtension;
    protected int $filePermissions;
    protected int $retentionDays;
    protected string $appName;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(array $config = [])
    {
        parent::__construct($config);

        $defaults = [
            'driver'          => (string) env('logger.driver', 'file'),
            'path'            => WRITEPATH . 'logs/',
            'filePrefix'      => 'app-',
            'fileExtension'   => 'log',
            'filePermissions' => 0644,
            'retentionDays'   => (int) env('logger.retentionDays', 14),
            'appName'         => (string) env('APP_NAME', 'ci4-app'),
        ];

        $config = [...$defaults, ...$config];

        $this->driver          = strtolower((string) $config['driver']);
        $this->path            = rtrim((string) ($config['path'] !== '' ? $config['path'] : $defaults['path']), '/\\') . DIRECTORY_SEPARATOR;
        $this->filePrefix      = (string) $config['filePrefix'];
        $this->fileExtension   = ltrim((string) ($config['fileExtension'] !== '' ? $config['fileExtension'] : $defaults['fileExtension']), '.');
        $this->filePermissions = (int) $config['filePermissions'];
        $this->retentionDays   = max(0, (int) $config['retentionDays']);
        $this->appName         = (string) $config['appName'];
    }

    /**
     * Standard CI4 HandlerInterface entry point.
     *
     * @param string $level
     * @param string $message
     */
    public function handle($level, $message): bool
    {
        return $this->handleStructured((string) $level, (string) $message);
    }

    /**
     * Writes a structured JSON line with metadata and sanitized context.
     *
     * @param array<string, mixed> $context
     */
    public function handleStructured(string $level, string $message, array $context = []): bool
    {
        $payload = [
            'timestamp'  => (new DateTimeImmutable())->format('Y-m-d\TH:i:s.uP'),
            'level'      => strtoupper($level),
            'app'        => $this->appName,
            'env'        => ENVIRONMENT,
            'request_id' => LogContext::getRequestId(),
            'method'     => $_SERVER['REQUEST_METHOD'] ?? 'CLI',
            'uri'        => $_SERVER['REQUEST_URI'] ?? null,
            'ip'         => $_SERVER['REMOTE_ADDR'] ?? null,
            'message'    => $message,
        ];

        $mergedContext = array_merge(LogContext::all(), $context);
        if ($mergedContext !== []) {
            $payload['context'] = $mergedContext;
        }

        $line = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        );

        if ($line === false) {
            return false;
        }

        $line .= "\n";

        if ($this->driver === 'stderr') {
            return $this->writeStream('php://stderr', $line);
        }

        return $this->writeDailyFile($line);
    }

    private function writeStream(string $stream, string $line): bool
    {
        $fp = @fopen($stream, 'ab');
        if ($fp === false) {
            return false;
        }

        $written = fwrite($fp, $line);
        fclose($fp);

        return is_int($written);
    }

    private function writeDailyFile(string $line): bool
    {
        if (! is_dir($this->path) && ! @mkdir($this->path, 0755, true) && ! is_dir($this->path)) {
            return false;
        }

        $filepath = $this->path . $this->filePrefix . date('Y-m-d') . '.' . $this->fileExtension;
        $isNew    = ! is_file($filepath);

        $fp = @fopen($filepath, 'ab');
        if ($fp === false) {
            return false;
        }

        flock($fp, LOCK_EX);

        $result = null;
        for ($written = 0, $length = strlen($line); $written < $length; $written += $result) {
            if (($result = fwrite($fp, substr($line, $written))) === false) {
                break;
            }
        }

        flock($fp, LOCK_UN);
        fclose($fp);

        if ($isNew) {
            @chmod($filepath, $this->filePermissions);
            $this->pruneOldLogs();
        }

        return is_int($result);
    }

    private function pruneOldLogs(): void
    {
        if ($this->retentionDays <= 0) {
            return;
        }

        $pattern = $this->path . $this->filePrefix . '*.' . $this->fileExtension;
        $files   = glob($pattern);
        if ($files === false || count($files) <= $this->retentionDays) {
            return;
        }

        $cutoff = time() - ($this->retentionDays * 86400);
        foreach ($files as $file) {
            if (is_file($file) && filemtime($file) < $cutoff) {
                @unlink($file);
            }
        }
    }
}
