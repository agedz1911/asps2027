<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Committee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'category_committee_id',
        'image',
        'no_urut',
        'is_active'
    ];

    public function catCommittee()
    {
        return $this->belongsTo(CategoryCommittee::class, 'category_committee_id');
    }
}
