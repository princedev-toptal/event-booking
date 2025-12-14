<?php

namespace App\Models;

use App\Traits\CommonQueryScopes;
use MongoDB\Laravel\Eloquent\Concerns\HasUuids;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentFactory> */
    use CommonQueryScopes, HasFactory, HasUuids;

    protected $fillable = [
        'branch_id',
        'name',
        'code',
        'description',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function shelves()
    {
        return $this->hasMany(Shelf::class);
    }

    public function folders()
    {
        return $this->hasManyThrough(Folder::class, Shelf::class);
    }
}
