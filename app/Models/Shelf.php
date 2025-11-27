<?php

namespace App\Models;

use App\Traits\CommonQueryScopes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    /** @use HasFactory<\Database\Factories\ShelfFactory> */
    use CommonQueryScopes, HasFactory, HasUuids;

    protected $fillable = [
        'department_id',
        'name',
        'code',
        'capacity',
        'is_active',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function folders()
    {
        return $this->hasMany(Folder::class);
    }
}
