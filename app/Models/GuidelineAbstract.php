<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GuidelineAbstract extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category_id',
        'description',
        'no_urut'
    ];

    public function categoryAbstract()
    {
        return $this->belongsTo(CategoryGuidelineAbstract::class, 'category_id');
    }
}
