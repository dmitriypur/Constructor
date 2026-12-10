<?php

namespace App\Models;

use App\Models\Concerns\HasCatalogVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Decor extends Model
{
    use HasCatalogVisibility;
    use HasFactory;
    protected $fillable = ['title','sides_id', 'decor_category_id', 'photo', 'price', 'img', 'visible'];

    public function sides(){
        return $this->belongsTo(Side::class);
    }
    public function decor_category(){
        return $this->belongsTo(DecorCategory::class);
    }
}
