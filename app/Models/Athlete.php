<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Athlete extends Model
{
    protected $fillable = [
        'name',
        'nim',
        'gender',
        'category',
        'weight_class',
        'achievement',
    ];
}