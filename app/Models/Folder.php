<?php

namespace App\Models;

use App\Traits\CommonQueryScopes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Folder extends Model
{
    /** @use HasFactory<\Database\Factories\FolderFactory> */
    use CommonQueryScopes, HasFactory, HasUuids;

    protected $fillable = [
        'shelf_id',
        'parent_id',
        'created_by',
        'name',
        'slug',
        'description',
        'is_private',
    ];

    protected $casts = [
        'is_private' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Folder $folder) {
            if (blank($folder->slug)) {
                $folder->slug = Str::slug($folder->name . '-' . Str::random(6));
            }
        });
    }

    public function shelf()
    {
        return $this->belongsTo(Shelf::class);
    }

    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
