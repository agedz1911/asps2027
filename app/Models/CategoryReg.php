<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryReg extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_registration',
        'wilayah_registration',
        'is_active',
        'currency',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'category_id');
    }
}
