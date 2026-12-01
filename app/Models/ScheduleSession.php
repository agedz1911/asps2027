<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleSession extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    
    protected $fillable = [
        'category_session_id',
        'title',
        'date',
        'time',
        'room_id',
        'moderator',
        'panelist',
        'sort'
    ];
    
    public function categorySession()
    {
        return $this->belongsTo(CategorySession::class, 'category_session_id');
    }
    
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'session_id');
    }

    public function room()
    {
        return $this->belongsTo(MasterRoom::class, 'room_id', 'id');
    }

    public function faculties()
    {
        return $this->belongsToMany(Faculty::class, 'pivot_faculty_schedule_sessions')
            ->withTimestamps();
    }
}
