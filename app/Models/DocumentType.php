<?php

namespace App\Models;

use App\Traits\CommonQueryScopes;
use MongoDB\Laravel\Eloquent\Concerns\HasUuids;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class DocumentType extends Model
{
    /** @use HasFactory<\Database\Factories\DocumentTypeFactory> */
    use CommonQueryScopes, HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'description',
        'retention_days',
        'is_active',
    ];

    protected $casts = [
        'retention_days' => 'integer',
        'is_active' => 'boolean',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
