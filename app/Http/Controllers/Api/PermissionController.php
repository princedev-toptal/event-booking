<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Permission\PermissionRequest;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;

class PermissionController extends BaseApiController
{
    public function store(PermissionRequest $request): JsonResponse
    {
        $permission = Permission::create($request->validated());

        return $this->successResponse($permission, 'Permission created.', 201);
    }
}

