<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegInfo extends Model
{
     use HasFactory;

     protected $fillable = [
        'title',
        'description',
        'no_urut',
        'is_active'
    ];
}
