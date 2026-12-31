<?php

namespace App\Controllers;

use App\Exceptions\AppException;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

abstract class BaseApiController extends BaseController
{
    use ResponseTrait;

    /**
     * @param mixed                     $data
     * @param array<string, mixed>|null $paging
     */
    protected function respondSuccess($data = null, int $statusCode = 200, ?array $paging = null): ResponseInterface
    {
        $payload = ['data' => $data];

        if ($paging !== null) {
            $payload['paging'] = $paging;
        }

        return $this->respond($payload, $statusCode);
    }

    /**
     * @param array<string, mixed>|string|null $errors
     */
    protected function respondError(string $message, int $statusCode = 500, $errors = null): ResponseInterface
    {
        $payload = [
            'errors' => $errors ?? $message,
        ];

        return $this->respond($payload, $statusCode);
    }

    protected function handleException(Throwable $e): ResponseInterface
    {
        if ($e instanceof AppException) {
            return $this->respondError(
                $e->getMessage(),
                $e->getStatusCode(),
                $e->getErrors() ?? $e->getMessage()
            );
        }

        log_message('error', '[API] Unhandled exception: {message}', [
            'message'   => $e->getMessage(),
            'exception' => $e,
        ]);

        return $this->respondError('Internal server error', 500);
    }
}
