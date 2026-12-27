<?php

namespace App\Services;

use Config\Database;
use Throwable;

class HealthService
{
    /**
     * Return server and database connectivity status.
     *
     * @return array{status: string, message: string, app: string, database: string}
     */
    public function getStatus(): array
    {
        $appName = env('APP_NAME', 'ci4-clean-architecture');

        return [
            'status'   => 'ok',
            'message'  => 'Server is running and API connected successfully',
            'app'      => (string) $appName,
            'database' => $this->checkDatabase(),
        ];
    }

    private function checkDatabase(): string
    {
        $hostname = (string) env('database.default.hostname', '');
        $database = (string) env('database.default.database', '');

        if ($hostname === '' || $database === '') {
            return 'not_configured';
        }

        try {
            $db = Database::connect();
            $db->initialize();

            return $db->connID ? 'connected' : 'disconnected';
        } catch (Throwable) {
            return 'disconnected';
        }
    }
}
