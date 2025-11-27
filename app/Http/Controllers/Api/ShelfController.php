<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Shelf/CreateShelfRequest;
use App\Http\Requests\Shelf/UpdateShelfRequest;
use App\Models\Shelf;
use Illuminate\Http\JsonResponse;

class ShelfController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $shelves = Shelf::query()
            ->with('department')
            ->searchByTitle(request('search'), 'name')
            ->filterByDate(request('from'), request('to'))
            ->paginate(request('per_page', 15));

        return $this->successResponse($shelves);
    }

    public function store(CreateShelfRequest $request): JsonResponse
    {
        $shelf = Shelf::create($request->validated());

        return $this->successResponse($shelf->load('department'), 'Shelf created.', 201);
    }

    public function show(Shelf $shelf): JsonResponse
    {
        return $this->successResponse($shelf->load('department'));
    }

    public function update(UpdateShelfRequest $request, Shelf $shelf): JsonResponse
    {
        $shelf->update($request->validated());

        return $this->successResponse($shelf->fresh()->load('department'), 'Shelf updated.');
    }
}

