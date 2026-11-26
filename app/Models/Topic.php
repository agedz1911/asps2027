<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Topic extends Model
{
    use HasFactory;

     protected $fillable = [
        'category',
        'name',
        'sub_name',
        'no_urut',
        'is_active'
    ];
}
