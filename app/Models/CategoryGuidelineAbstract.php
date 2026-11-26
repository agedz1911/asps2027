<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  

class CategoryGuidelineAbstract extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active'
    ];

    public function guidelineAbstracts()
    {
        return $this->hasMany(GuidelineAbstract::class, 'category_id');
    }
}
