<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\UserRole\CreateUserRoleRequest;
use App\Models\UserRole;
use Illuminate\Http\JsonResponse;

class UserRoleController extends BaseApiController
{
    public function store(CreateUserRoleRequest $request): JsonResponse
    {
        $userRole = UserRole::create([
            ...$request->validated(),
            'assigned_by' => $request->user()->id,
            'assigned_at' => now(),
        ]);

        return $this->successResponse($userRole->load(['user', 'role']), 'Role assigned.', 201);
    }
}

