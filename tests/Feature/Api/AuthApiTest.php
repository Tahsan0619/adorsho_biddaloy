<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_returns_token(): void
    {
        $user = User::factory()->create([
            'email' => 'api@test.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'api@test.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'data' => ['token'], 'message']);
    }

    public function test_api_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create([
            'email' => 'api@test.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'api@test.com',
            'password' => 'wrong',
        ]);

        $response->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    public function test_api_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/students');
        $response->assertStatus(401);
    }

    public function test_api_returns_consistent_json_format(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertJsonStructure(['success', 'message']);
    }
}
