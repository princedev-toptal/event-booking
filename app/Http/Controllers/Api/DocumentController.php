<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Document\CreateDocumentRequest;
use App\Models\Document;
use App\Services\CloudinarySignatureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class DocumentController extends BaseApiController
{
    public function __construct(
        private readonly CloudinarySignatureService $cloudinarySignatureService
    ) {
    }

    public function createUpload(CreateDocumentRequest $request): JsonResponse
    {
        $document = Document::create([
            ...$request->validated(),
            'uploaded_by' => $request->user()->id,
            'status' => 'pending',
        ]);

        $publicId = 'documents/' . $document->id;

        try {
            $signature = $this->cloudinarySignatureService->generate([
                'public_id' => $publicId,
                'folder' => 'documents',
            ]);
        } catch (Throwable $exception) {
            return $this->errorResponse($exception->getMessage(), 500);
        }

        $document->update([
            'cloudinary_public_id' => $publicId,
        ]);

        return $this->successResponse([
            'upload' => $signature,
            'document' => $document->fresh(),
        ], 'Upload initialized.', 201);
    }

    public function handleWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $publicId = data_get($payload, 'public_id');

        if (! $publicId) {
            return $this->errorResponse('Invalid payload.', 422);
        }

        $document = Document::where('cloudinary_public_id', $publicId)->first();

        if (! $document) {
            return $this->errorResponse('Document not found.', 404);
        }

        $document->update([
            'status' => data_get($payload, 'resource_type') === 'image' ? 'available' : 'processing',
            'size_in_kb' => (int) data_get($payload, 'bytes', 0) / 1024,
            'secure_url' => data_get($payload, 'secure_url'),
            'metadata' => array_merge($document->metadata ?? [], [
                'etag' => data_get($payload, 'etag'),
                'format' => data_get($payload, 'format'),
            ]),
            'uploaded_at' => now(),
            'processed_at' => now(),
        ]);

        return response()->json();
    }
}

