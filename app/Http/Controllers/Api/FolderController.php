<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Folder\CreateFolderRequest;
use App\Http\Requests\Folder\UpdateFolderRequest;
use App\Models\Folder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FolderController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $folders = Folder::query()
            ->with(['shelf.department'])
            ->searchByTitle($request->get('search'), 'name')
            ->filterByDate($request->get('from'), $request->get('to'))
            ->paginate($request->get('per_page', 15));

        return $this->successResponse($folders);
    }

    public function store(CreateFolderRequest $request): JsonResponse
    {
        $folder = Folder::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
        ]);

        return $this->successResponse($folder->load('shelf.department'), 'Folder created.', 201);
    }

    public function show(Folder $folder): JsonResponse
    {
        return $this->successResponse($folder->load(['shelf.department', 'children']));
    }

    public function update(UpdateFolderRequest $request, Folder $folder): JsonResponse
    {
        $folder->update($request->validated());

        return $this->successResponse($folder->fresh()->load('shelf.department'), 'Folder updated.');
    }
}

