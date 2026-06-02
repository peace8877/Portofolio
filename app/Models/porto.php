<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class porto extends Model
{
    protected $fillable = [
        'id',
        'title',
        'description',
        'image',
    ];
}
