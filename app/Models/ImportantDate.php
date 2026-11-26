<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ImportantDate extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'end_date',
        'no_urut',
        'is_active'
    ];
}
