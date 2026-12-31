<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Log\AppLogger;
use App\Log\Handlers\StructuredJsonHandler;
use App\Log\LogContext;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Logger as LoggerConfig;
use RuntimeException;

final class LoggerTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private string $tempLogDir;

    protected function setUp(): void
    {
        parent::setUp();

        LogContext::reset();
        $this->tempLogDir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'ci4-logger-test-' . bin2hex(random_bytes(4)) . DIRECTORY_SEPARATOR;
        mkdir($this->tempLogDir, 0755, true);
    }

    protected function tearDown(): void
    {
        LogContext::reset();

        if (is_dir($this->tempLogDir)) {
            foreach (glob($this->tempLogDir . '*') ?: [] as $file) {
                @unlink($file);
            }
            @rmdir($this->tempLogDir);
        }

        parent::tearDown();
    }

    public function testHttpResponseContainsGeneratedRequestIdHeader(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $requestId = $result->response()->getHeaderLine('X-Request-Id');
        $this->assertNotSame('', $requestId);
    }

    public function testHttpResponseEchoesSanitizedIncomingRequestIdHeader(): void
    {
        $result = $this->withHeaders([
            'X-Request-Id' => 'req-abc_123.test',
        ])->get('/');

        $result->assertOK();
        $this->assertSame('req-abc_123.test', $result->response()->getHeaderLine('X-Request-Id'));
    }

    public function testStructuredJsonLogWritesMetadataAndRedactsSensitiveFields(): void
    {
        LogContext::setRequestId('test-corr-001');
        LogContext::set('user_id', 99);

        $config           = new LoggerConfig();
        $config->threshold = 9;
        $config->handlers = [
            StructuredJsonHandler::class => [
                'handles'       => ['debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'],
                'driver'        => 'file',
                'path'          => $this->tempLogDir,
                'filePrefix'    => 'app-',
                'fileExtension' => 'log',
                'retentionDays' => 14,
                'appName'       => 'ci4-test',
            ],
        ];

        $logger = new AppLogger($config, false);
        $logger->error('Failed login for {email}', [
            'email'     => 'user@example.com',
            'password'  => 'super-secret-pass',
            'nested'    => [
                'token'   => 'jwt-secret-token',
                'api_key' => 'key-123',
                'safe'    => 'ok',
            ],
            'exception' => new RuntimeException('Invalid credentials', 401),
        ]);

        $logFile = $this->tempLogDir . 'app-' . date('Y-m-d') . '.log';
        $this->assertFileExists($logFile);

        $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->assertIsArray($lines);
        $this->assertCount(1, $lines);

        $decoded = json_decode($lines[0], true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('ERROR', $decoded['level']);
        $this->assertSame('ci4-test', $decoded['app']);
        $this->assertSame('test-corr-001', $decoded['request_id']);
        $this->assertSame('Failed login for user@example.com', $decoded['message']);
        $this->assertSame(99, $decoded['context']['user_id']);
        $this->assertSame('[REDACTED]', $decoded['context']['password']);
        $this->assertSame('[REDACTED]', $decoded['context']['nested']['token']);
        $this->assertSame('[REDACTED]', $decoded['context']['nested']['api_key']);
        $this->assertSame('ok', $decoded['context']['nested']['safe']);
        $this->assertSame(RuntimeException::class, $decoded['context']['exception']['class']);
        $this->assertSame('Invalid credentials', $decoded['context']['exception']['message']);
    }
}
