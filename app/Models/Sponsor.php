<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sponsor extends Model
{
    use HasFactory;

    protected $fillable = [
        'company',
        'logo',
        'website',
        'category_id',
        'is_active',
        'no_urut',
        'company_profile'
    ];

    public function catSponsor()
    {
        return $this->belongsTo(CategorySponsor::class, 'category_id');
    }
}
