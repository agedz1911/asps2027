<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterRoom extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    public function freepapers()
    {
        return $this->hasMany(SchedulePapper::class);
    }
}
