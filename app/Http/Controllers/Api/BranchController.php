<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Branch\CreateBranchRequest;
use App\Http\Requests\Branch\UpdateBranchRequest;
use App\Models\Branch;
use Illuminate\Http\JsonResponse;

class BranchController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $branches = Branch::query()
            ->searchByTitle(request('search'), 'name')
            ->filterByDate(request('from'), request('to'))
            ->latest()
            ->paginate(request('per_page', 15));

        return $this->successResponse($branches);
    }

    public function store(CreateBranchRequest $request): JsonResponse
    {
        $branch = Branch::create($request->validated());

        return $this->successResponse($branch, 'Branch created.', 201);
    }

    public function show(Branch $branch): JsonResponse
    {
        return $this->successResponse($branch);
    }

    public function update(UpdateBranchRequest $request, Branch $branch): JsonResponse
    {
        $branch->update($request->validated());

        return $this->successResponse($branch->fresh(), 'Branch updated.');
    }
}

