<?php

namespace App\Controllers;

use App\Services\HealthService;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Throwable;

class HealthController extends BaseApiController
{
    private HealthService $healthService;

    public function __construct(?HealthService $healthService = null)
    {
        $this->healthService = $healthService ?? Services::healthService();
    }

    public function index(): ResponseInterface
    {
        try {
            return $this->respondSuccess($this->healthService->getStatus());
        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }
}
