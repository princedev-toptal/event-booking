<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Concerns\HasUuids;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Permission extends Model
{
    /** @use HasFactory<\Database\Factories\PermissionFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'assignable_type',
        'assignable_id',
        'resource_type',
        'resource_id',
        'ability',
        'constraints',
        'expires_at',
    ];

    protected $casts = [
        'constraints' => 'array',
        'expires_at' => 'datetime',
    ];

    public function assignable()
    {
        return $this->morphTo();
    }
}
