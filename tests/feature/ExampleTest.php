<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class ExampleTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testCreateExampleReturnsBadRequestWhenNameMissing(): void
    {
        $result = $this->withBodyFormat('json')->post('/api/examples', [
            'name' => '',
        ]);

        $result->assertStatus(400);
        $result->assertJSONFragment([
            'errors' => [
                'name' => 'Field name is required.',
            ],
        ]);
    }

    public function testCreateExampleReturnsBadRequestWhenNameTooLong(): void
    {
        $result = $this->withBodyFormat('json')->post('/api/examples', [
            'name' => str_repeat('a', 101),
        ]);

        $result->assertStatus(400);
        $result->assertJSONFragment([
            'errors' => [
                'name' => 'Field name must be at most 100 characters.',
            ],
        ]);
    }
}
