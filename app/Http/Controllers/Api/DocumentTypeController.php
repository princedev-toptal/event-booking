<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\DocumentType\CreateDocumentTypeRequest;
use App\Http\Requests\DocumentType\UpdateDocumentTypeRequest;
use App\Models\DocumentType;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class DocumentTypeController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $hasFilters = request()->filled('search') || request()->filled('from') || request()->filled('to');
        $query = DocumentType::query()
            ->searchByTitle(request('search'), 'name')
            ->filterByDate(request('from'), request('to'));

        if ($hasFilters) {
            $types = $query->get();
        } else {
            $types = Cache::remember('document-types:index', now()->addMinutes(15), fn () => $query->get());
        }

        return $this->successResponse($types);
    }

    public function store(CreateDocumentTypeRequest $request): JsonResponse
    {
        $type = DocumentType::create($request->validated());

        Cache::forget('document-types:index');

        return $this->successResponse($type, 'Document type created.', 201);
    }

    public function show(DocumentType $documentType): JsonResponse
    {
        return $this->successResponse($documentType);
    }

    public function update(UpdateDocumentTypeRequest $request, DocumentType $documentType): JsonResponse
    {
        $documentType->update($request->validated());
        Cache::forget('document-types:index');

        return $this->successResponse($documentType->fresh(), 'Document type updated.');
    }
}

