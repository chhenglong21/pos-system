<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

      protected $fillable= [
        'name',
        'description',
        'image',
        'base_price',
        'selling_price',
        'category_id',
        'SKU',
        'barcode',
        'quantity',

    ];
}
