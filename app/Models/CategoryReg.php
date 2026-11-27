<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryReg extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_registration',
        'wilayah_registration',
        'is_active',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
