<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'stock',
          'unit_quantity',
           'purchase_date',
        'expiration_date',
    ];

    // Optional relationship (keep only if you use menus/recipes)
    public function menuItems()
    {
        return $this->belongsToMany(MenuItem::class, 'recipe_items')
            ->withPivot('quantity');
    }

    public function menus()
{
    return $this->belongsToMany(Menu::class)
        ->withPivot('quantity');
}
}