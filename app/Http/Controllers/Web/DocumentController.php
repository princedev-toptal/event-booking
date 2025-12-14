<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\CreateDocumentRequest;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Folder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $documents = Document::query()
            ->with(['folder', 'documentType', 'uploader'])
            ->searchByTitle($request->get('search'), 'title')
            ->filterByDate($request->get('from'), $request->get('to'))
            ->latest()
            ->paginate($request->get('per_page', 15));

        return view('documents.index', compact('documents'));
    }

    public function create(): View
    {
        $folders = Folder::all();
        $documentTypes = DocumentType::all();
        return view('documents.create', compact('folders', 'documentTypes'));
    }

    public function store(CreateDocumentRequest $request): RedirectResponse
    {
        Document::create([
            ...$request->validated(),
            'uploaded_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('documents.index')
            ->with('success', 'Document created successfully.');
    }

    public function show(Document $document): View
    {
        $document->load(['folder', 'documentType', 'uploader', 'approver']);
        return view('documents.show', compact('document'));
    }
}

