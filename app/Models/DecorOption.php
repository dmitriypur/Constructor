<?php

namespace App\Models;

use App\Models\Concerns\HasCatalogVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DecorOption extends Model
{
    use HasCatalogVisibility;
    use HasFactory;
    protected $fillable = ['title', 'desc', 'options', 'img', 'visible'];
    protected $casts = [
        'options' => 'array',
    ];
}
