<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'price', 'image_path'];

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class)
            ->withPivot(['quantity', 'unit']); // 🔥 FIX HERE
    }
}