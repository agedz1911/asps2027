<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryPapper extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'sort'
    ];

    public function freepapers()
    {
        return $this->hasMany(SchedulePapper::class);
    }
}
