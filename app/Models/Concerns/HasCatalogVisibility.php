<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasCatalogVisibility
{
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('visible'), true);
    }
}
