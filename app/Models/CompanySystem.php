<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySystem extends Model
{
    protected $fillable = [
        'comp_name',
        'comp_address',
        'comp_phone'
    ];
}
