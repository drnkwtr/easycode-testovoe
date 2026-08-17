<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class ApiErrorHandlingTest extends TestCase
{
    public function test_missing_api_route_returns_json_404(): void
    {
        $this->getJson('/api/v1/nope')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }
}
