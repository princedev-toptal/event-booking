<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Role\RoleRequest;
use App\Models\Role;
use Illuminate\Http\JsonResponse;

class RoleController extends BaseApiController
{
    public function store(RoleRequest $request): JsonResponse
    {
        $role = Role::create($request->validated());

        return $this->successResponse($role, 'Role created.', 201);
    }
}

