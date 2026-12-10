<?php

namespace App\Models;

use App\Models\Concerns\HasCatalogVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Threshold extends Model
{
    use HasCatalogVisibility;
    use HasFactory;
    protected $fillable = ['title', 'desc', 'type_id', 'photo', 'price', 'img', 'visible'];

    public function type()
    {
        return $this->belongsTo(Type::class);
    }
}
