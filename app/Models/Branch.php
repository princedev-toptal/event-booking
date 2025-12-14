<?php

namespace App\Models;

use App\Traits\CommonQueryScopes;
use MongoDB\Laravel\Eloquent\Concerns\HasUuids;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Branch extends Model
{
    /** @use HasFactory<\Database\Factories\BranchFactory> */
    use CommonQueryScopes, HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    public function departments()
    {
        return $this->hasMany(Department::class);
    }
}
