<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Auth\AuthRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\SignUpRequest;
use App\Models\User;
use App\Services\RefreshTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends BaseApiController
{
    public function __construct(
        private readonly RefreshTokenService $refreshTokenService
    ) {
    }

    public function register(SignUpRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'default_role' => $data['default_role'] ?? 'user',
            'password' => Hash::make($data['password']),
        ]);

        return $this->successResponse([
            'user' => $user->fresh(),
        ], 'Account created successfully.', 201);
    }

    public function login(AuthRequest $request): JsonResponse
    {
        $credentials = $request->only(['email', 'password']);

        /** @var User|null $user */
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return $this->errorResponse('Invalid credentials.', 422);
        }

        $token = $user->createToken('api-token');
        [$refreshToken, $refreshModel] = $this->refreshTokenService->issue($user);

        $ttlDays = (int) config('auth.refresh_token_ttl_days', 30);

        $cookie = cookie(
            'refresh_token',
            $refreshToken,
            $ttlDays * 24 * 60,
            path: '/',
            secure: app()->environment('production'),
            httpOnly: true,
            sameSite: 'lax'
        );

        $user->markLoggedIn();

        return $this->successResponse([
            'access_token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_in' => config('sanctum.expiration') ? now()->addMinutes((int) config('sanctum.expiration'))->timestamp : null,
            'user' => $user,
        ], 'Authenticated successfully.')
            ->cookie($cookie);
    }

    public function refresh(Request $request): JsonResponse
    {
        $storedToken = $request->cookie('refresh_token');
        $refreshToken = $this->refreshTokenService->validate($storedToken);

        if (! $refreshToken) {
            return $this->errorResponse('Refresh token is invalid or expired.', 401);
        }

        $user = $refreshToken->user;
        $refreshToken->revoke();

        $accessToken = $user->createToken('api-token');
        [$newRefresh, $model] = $this->refreshTokenService->issue($user);

        $ttlDays = (int) config('auth.refresh_token_ttl_days', 30);

        $cookie = cookie(
            'refresh_token',
            $newRefresh,
            $ttlDays * 24 * 60,
            path: '/',
            secure: app()->environment('production'),
            httpOnly: true,
            sameSite: 'lax'
        );

        return $this->successResponse([
            'access_token' => $accessToken->plainTextToken,
            'token_type' => 'Bearer',
            'expires_in' => config('sanctum.expiration') ? now()->addMinutes((int) config('sanctum.expiration'))->timestamp : null,
            'user' => $user,
        ], 'Token refreshed successfully.')->cookie($cookie);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user && $request->user()?->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        $storedToken = $request->cookie('refresh_token');
        $refreshToken = $this->refreshTokenService->validate($storedToken);
        $this->refreshTokenService->revoke($refreshToken);

        return $this->successResponse(message: 'Logged out successfully.')
            ->withCookie(cookie()->forget('refresh_token'));
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $status = Password::sendResetLink($request->only('email'));

        if ($status !== Password::RESET_LINK_SENT) {
            return $this->errorResponse(__($status), 422);
        }

        return $this->successResponse(message: 'Password reset link sent.');
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return $this->errorResponse(__($status), 422);
        }

        return $this->successResponse(message: 'Password has been reset.');
    }
}

