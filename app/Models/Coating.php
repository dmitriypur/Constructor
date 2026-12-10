<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coating extends Model
{
    use HasFactory;

    public static mixed $colors;
    protected $fillable = ['title', 'sides_id', 'type_id', 'desc', 'price', 'old_price', 'img', 'visible'];

    public function sides(){
        return $this->belongsTo(Side::class);
    }

    public function type(){
        return $this->belongsTo(Type::class);
    }

    public function colorCat(){
        return $this->hasMany(ColorCategory::class)->select('id', 'name', 'sides_id', 'coating_id');
    }

    public function decorCat(){
        return $this->hasMany(DecorCategory::class)->select('id', 'name', 'sides_id', 'coating_id');
    }

    // accessor для side
    public function getSideAttribute()
    {
        return match($this->sides_id) {
            1 => 'outer',
            2 => 'inner',
            default => null,
        };
    }

    // accessor для name (out-coating/in-coating)
    public function getSideNameAttribute()
    {
        return match($this->sides_id) {
            1 => 'out-coating',
            2 => 'in-coating',
            default => 'in-coating',
        };
    }
}
