<?php

namespace App\Services;

use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RefreshTokenService
{
    public function __construct(
        private readonly Request $request
    ) {
    }

    public function issue(User $user): array
    {
        $plainToken = Str::random(64);
        $hash = hash('sha256', $plainToken);

        $refreshToken = $user->refreshTokens()->create([
            'token_hash' => $hash,
            'ip_address' => $this->request->ip(),
            'user_agent' => substr((string) $this->request->userAgent(), 0, 500),
            'expires_at' => now()->addDays((int) config('auth.refresh_token_ttl_days', 30)),
        ]);

        return [$plainToken, $refreshToken];
    }

    public function validate(?string $plainToken): ?RefreshToken
    {
        if (blank($plainToken)) {
            return null;
        }

        $hash = hash('sha256', $plainToken);

        /** @var RefreshToken|null $refreshToken */
        $refreshToken = RefreshToken::query()
            ->where('token_hash', $hash)
            ->first();

        if (! $refreshToken?->isValid()) {
            return null;
        }

        $refreshToken->markUsed();

        return $refreshToken;
    }

    public function revoke(?RefreshToken $refreshToken): void
    {
        if ($refreshToken && blank($refreshToken->revoked_at)) {
            $refreshToken->revoke();
        }
    }
}

