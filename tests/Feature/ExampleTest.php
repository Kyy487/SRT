<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_returns_api_status_json(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertExactJson([
                'status' => 'ok',
                'service' => 'SRT Digital API',
            ]);
    }
}
