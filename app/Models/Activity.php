<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'activity_date',
        'location',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];
}