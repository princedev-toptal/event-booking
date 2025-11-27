<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Department\CreateDepartmentRequest;
use App\Http\Requests\Department\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\JsonResponse;

class DepartmentController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $departments = Department::query()
            ->with('branch')
            ->searchByTitle(request('search'), 'name')
            ->filterByDate(request('from'), request('to'))
            ->paginate(request('per_page', 15));

        return $this->successResponse($departments);
    }

    public function store(CreateDepartmentRequest $request): JsonResponse
    {
        $department = Department::create($request->validated());

        return $this->successResponse($department->load('branch'), 'Department created.', 201);
    }

    public function show(Department $department): JsonResponse
    {
        return $this->successResponse($department->load('branch'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department): JsonResponse
    {
        $department->update($request->validated());

        return $this->successResponse($department->fresh()->load('branch'), 'Department updated.');
    }
}

