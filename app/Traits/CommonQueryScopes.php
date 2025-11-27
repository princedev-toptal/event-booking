<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

trait CommonQueryScopes
{
    /**
     * Apply a date range filter on the provided column.
     */
    public function scopeFilterByDate(Builder $query, ?string $from, ?string $to, string $column = 'created_at'): Builder
    {
        if ($from) {
            $query->where($column, '>=', Carbon::parse($from));
        }

        if ($to) {
            $query->where($column, '<=', Carbon::parse($to));
        }

        return $query;
    }

    /**
     * Apply a LIKE search on a title column.
     */
    public function scopeSearchByTitle(Builder $query, ?string $term, string $column = 'title'): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where($column, 'like', '%' . $term . '%');
    }
}

