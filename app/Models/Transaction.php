<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
   protected $fillable = ['sub_total', 'discount', 'grand_total', 'user_id'];
}
