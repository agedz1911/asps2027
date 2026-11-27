<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CategoryFaculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'no_urut',
        'is_active',
    ];

    public function faculties(): BelongsToMany
    {
        return $this->belongsToMany(Faculty::class, 'pivot_faculty_category')
            ->withTimestamps();
    }
}
