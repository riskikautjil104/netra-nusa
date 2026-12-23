<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('NETRA NUSA');
        $response->assertSee('logo/logo.jpeg');
        $response->assertSee('maskot/banner.png');
        $response->assertSee('Lembar Pose Hiu Bintik Ceria.png');
        $response->assertDontSee('Status Pembangunan');
    }
}
