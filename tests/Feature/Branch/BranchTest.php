<?php

namespace Tests\Feature\Branch;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BranchTest extends TestCase
{
    use RefreshDatabase;

    protected function apiUrl(string $path): string
    {
        $version = config('app.api_version', 'v1');

        return "/api/{$version}/{$path}";
    }

    public function test_super_admin_can_create_branch(): void
    {
        $user = User::factory()->create([
            'default_role' => 'super_admin',
        ]);

        Sanctum::actingAs($user);

        $payload = [
            'name' => 'North Hub',
            'code' => strtoupper(Str::random(6)),
            'address' => '123 Main Street',
            'phone' => '+123456789',
        ];

        $response = $this->postJson($this->apiUrl('branch'), $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'North Hub');

        $this->assertDatabaseHas('branches', ['code' => $payload['code']]);
    }
}

