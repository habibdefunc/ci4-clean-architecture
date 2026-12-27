<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class HealthTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testRootEndpointReturnsServerStatus(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertJSONFragment([
            'data' => [
                'status'  => 'ok',
                'message' => 'Server is running and API connected successfully',
                'app'     => 'ci4-clean-architecture',
            ],
        ]);
    }

    public function testHealthEndpointReturnsServerStatus(): void
    {
        $result = $this->get('/health');

        $result->assertOK();
        $result->assertJSONFragment([
            'data' => [
                'status'  => 'ok',
                'message' => 'Server is running and API connected successfully',
                'app'     => 'ci4-clean-architecture',
            ],
        ]);
    }
}
