<?php

namespace Config;

use App\Log\AppLogger;
use App\Models\ExampleModel;
use App\Services\ExampleService;
use App\Services\HealthService;
use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    public static function logger(bool $getShared = true): AppLogger
    {
        if ($getShared) {
            return static::getSharedInstance('logger');
        }

        return new AppLogger(config(Logger::class));
    }

    public static function healthService(bool $getShared = true): HealthService
    {
        if ($getShared) {
            return static::getSharedInstance('healthService');
        }

        return new HealthService();
    }

    public static function exampleModel(bool $getShared = true): ExampleModel
    {
        if ($getShared) {
            return static::getSharedInstance('exampleModel');
        }

        return new ExampleModel();
    }

    public static function exampleService(bool $getShared = true): ExampleService
    {
        if ($getShared) {
            return static::getSharedInstance('exampleService');
        }

        return new ExampleService();
    }
}
