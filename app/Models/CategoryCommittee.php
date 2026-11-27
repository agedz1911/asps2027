<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CategoryCommittee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'no_urut',
        'is_active'
    ];

    public function committees()
    {
        return $this->hasMany(Committee::class);
    }
}
