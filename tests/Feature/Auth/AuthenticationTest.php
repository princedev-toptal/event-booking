<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function apiUrl(string $path): string
    {
        $version = config('app.api_version', 'v1');

        return "/api/{$version}/{$path}";
    }

    public function test_user_can_register(): void
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'user+' . Str::random(5) . '@example.com',
            'phone' => '+1234567890',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ];

        $response = $this->postJson($this->apiUrl('auth/register'), $payload);

        $response->assertCreated()
            ->assertJsonPath('data.user.email', $payload['email']);

        $this->assertDatabaseHas('users', ['email' => $payload['email']]);
    }

    public function test_user_can_login_and_receive_tokens(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('Password@123'),
        ]);

        $response = $this->postJson($this->apiUrl('auth/login'), [
            'email' => $user->email,
            'password' => 'Password@123',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonStructure(['data' => ['access_token']]);
    }
}

