<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class aboutMe extends Model
{
    protected $fillable = [
        'id',
        'title',
        'description',
        'image',
    ];
}
