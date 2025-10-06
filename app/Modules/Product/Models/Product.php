<?php

namespace App\Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model{

    protected $fillable = [
        'code',
        'name',
        'slug',
        'photo',
        'description',
        'price',
        'stock_qty'
    ];

}