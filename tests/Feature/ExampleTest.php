<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_portfolio_page_is_available(): void
    {
        $response = $this->get('/portofarel');

        $response->assertOk()
            ->assertSee('Garasi Pilihan')
            ->assertSee('Unit unggulan');
    }
}
