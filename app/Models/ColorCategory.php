<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ColorCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'sides_id', 'coating_id'];

    public function sides(){
        return $this->belongsTo(Side::class);
    }

    public function coating(){
        return $this->belongsTo(Coating::class);
    }

    public function colors(): HasMany
    {
        return $this->hasMany(Color::class);
    }

    public function scopeWithVisibleColors(Builder $query): Builder
    {
        return $query->whereHas('colors', fn (Builder $colors) => $colors->visible()
            ->whereColumn('colors.sides_id', 'color_categories.sides_id'));
    }
}
