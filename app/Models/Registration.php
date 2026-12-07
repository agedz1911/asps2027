<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Registration extends Model
{
     use HasFactory;

     protected $fillable = [
        'category_id',
        'title',
        'early_bird_reg',
        'normal_reg',
        'onsite_reg',
        'is_Active',
        'date_early_bird',
        'date_normal_reg',
        'date_onsite',
        'subtitle',
        'description',
        'url',
    ];

    public function catReg()
    {
        return $this->belongsTo(CategoryReg::class, 'category_id');
    }
}
