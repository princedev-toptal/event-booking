<?php

namespace Tests\Feature\Document;

use App\Models\DocumentType;
use App\Models\Folder;
use App\Models\User;
use App\Services\CloudinarySignatureService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Mockery;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function apiUrl(string $path): string
    {
        $version = config('app.api_version', 'v1');

        return "/api/{$version}/{$path}";
    }

    public function test_authenticated_user_can_initialize_document_upload(): void
    {
        $this->mock(CloudinarySignatureService::class, function ($mock) {
            $mock->shouldReceive('generate')
                ->once()
                ->andReturn([
                    'signature' => 'signature',
                    'timestamp' => 1234567890,
                    'cloud_name' => 'demo',
                    'api_key' => 'key',
                    'params' => [],
                ]);
        });

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $folder = Folder::factory()->create();
        $documentType = DocumentType::factory()->create();

        $response = $this->postJson($this->apiUrl('document'), [
            'folder_id' => $folder->id,
            'document_type_id' => $documentType->id,
            'title' => 'Policy Manual',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.document.title', 'Policy Manual')
            ->assertJsonPath('data.upload.signature', 'signature');
    }
}

