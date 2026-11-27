<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country',
        'image',
        'no_urut',
        'description',
        'is_active',
    ];

    public function categoryFaculties(): BelongsToMany
    {
        return $this->belongsToMany(CategoryFaculty::class, 'pivot_faculty_category')
            ->withTimestamps();
    }
}
