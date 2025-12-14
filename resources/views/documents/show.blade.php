@extends('layouts.app')

@section('title', 'Document Details')

@section('content')
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Document Details</h1>
            <a href="{{ route('documents.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                Back
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Title</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->title }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Version</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->version }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Document Type</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->documentType->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Folder</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->folder->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                    <dd class="mt-1">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ ucfirst($document->status) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Size</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->size_in_kb ? $document->size_in_kb . ' KB' : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Uploaded By</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->uploader->name ?? 'N/A' }}</dd>
                </div>
                @if($document->approved_by)
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Approved By</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->approver->name ?? 'N/A' }}</dd>
                </div>
                @endif
                @if($document->secure_url)
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">URL</dt>
                    <dd class="mt-1 text-sm">
                        <a href="{{ $document->secure_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                            {{ $document->secure_url }}
                        </a>
                    </dd>
                </div>
                @endif
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created At</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->created_at->format('M d, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Updated At</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $document->updated_at->format('M d, Y') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection

