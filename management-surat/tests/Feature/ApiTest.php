<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_requires_token(): void
    {
        $this->getJson('/api/letters')->assertStatus(401);
    }

    public function test_api_returns_letters_with_valid_token(): void
    {
        $user = User::factory()->admin()->create();
        $token = $user->generateApiToken();

        Letter::factory()->keluar()->create(['nomor_surat' => 'API-001']);

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/letters');

        $response->assertOk()
            ->assertJsonFragment(['nomor_surat' => 'API-001']);
    }
}
