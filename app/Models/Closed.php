<?php

namespace App\Models;

use App\Models\Concerns\HasCatalogVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Closed extends Model
{
    use HasCatalogVisibility;
    use HasFactory;

    protected $fillable = ['title', 'name', 'options', 'description', 'type_id', 'fitting_categories_id', 'electro', 'two_closed', 'price', 'img', 'out_photo', 'in_photo', 'visible'];
    protected $casts = [
        'options' => 'array',
    ];

    public function fitting_categories(){
        return $this->belongsTo(FittingCategory::class);
    }
    public function type(){
        return $this->belongsTo(Type::class);
    }

}
