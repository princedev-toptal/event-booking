<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\RefreshTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class RefreshTokenServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_refresh_token_issue_and_validation_flow(): void
    {
        $request = Request::create('/', 'GET');
        app()->instance('request', $request);

        $service = app(RefreshTokenService::class);
        $user = User::factory()->create();

        [$plainToken, $model] = $service->issue($user);

        $this->assertNotEmpty($plainToken);
        $this->assertNotNull($model->token_hash);

        $validated = $service->validate($plainToken);

        $this->assertNotNull($validated);
        $this->assertEquals($user->id, $validated->user_id);
    }
}

