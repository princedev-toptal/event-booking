<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Concerns\HasUuids;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class UserRole extends Model
{
    /** @use HasFactory<\Database\Factories\UserRoleFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'role_id',
        'scope_type',
        'scope_id',
        'assigned_by',
        'assigned_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
