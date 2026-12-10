<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DecorCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'sides_id', 'coating_id', 'type_id'];

    public function sides(){
        return $this->belongsTo(Side::class);
    }

    public function coating(){
        return $this->belongsTo(Coating::class);
    }
    public function type(){
        return $this->belongsTo(Type::class);
    }

    public function decors()
    {
        return $this->hasMany(Decor::class);
    }

    public static function boot() {
        parent::boot();

        static::deleting(function($user) { // before delete() method call this
            $user->decors()->delete();
            // do the rest of the cleanup...
        });
    }
}
