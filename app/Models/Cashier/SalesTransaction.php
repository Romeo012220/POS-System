<?php

namespace App\Models\Cashier;

use Illuminate\Database\Eloquent\Model;
use App\Models\Menu;

class SalesTransaction extends Model
{
    protected $table = 'sales_transactions';

    protected $fillable = [
         'collection_by',
        'customer_name',
        'menu_id',
        'quantity',
        'total',
        'cash',
        'change',
    ];

    /*
    |----------------------------------------------------
    | RELATIONSHIP: MENU (PIZZA)
    |----------------------------------------------------
    */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /*
    |----------------------------------------------------
    | ACCESSOR: FORMATTED TOTAL
    |----------------------------------------------------
    */
    public function getFormattedTotalAttribute()
    {
        return number_format($this->total, 2);
    }

    /*
    |----------------------------------------------------
    | ACCESSOR: FORMATTED CHANGE
    |----------------------------------------------------
    */
    public function getFormattedChangeAttribute()
    {
        return number_format($this->change, 2);
    }

    /*
    |----------------------------------------------------
    | HELPER: CHECK IF FULLY PAID
    |----------------------------------------------------
    */
    public function getIsPaidAttribute()
    {
        return $this->cash >= $this->total;
    }

    public function cashier()
{
    return $this->belongsTo(\App\Models\User::class, 'collection_by');
}
}