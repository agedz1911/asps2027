<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryVisiting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'icon',
        'color',
        'description',
    ];

    public function visitings()
    {
        return $this->hasMany(Visiting::class, 'category_visiting_id');
    }
}
