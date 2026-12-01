<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategorySession extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
        'sort',
    ];

    public function scheduleSessions()
    {
        return $this->hasMany(ScheduleSession::class, 'category_session_id');
    }
}
