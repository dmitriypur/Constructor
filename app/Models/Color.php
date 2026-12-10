<?php

namespace App\Models;

use App\Models\Concerns\HasCatalogVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    use HasCatalogVisibility;
    use HasFactory;
    protected $fillable = ['title', 'sides_id', 'color_category_id', 'photo', 'price', 'img', 'visible'];

    public function sides(){
        return $this->belongsTo(Side::class);
    }
    public function color_category(){
        return $this->belongsTo(ColorCategory::class);
    }

    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
}
