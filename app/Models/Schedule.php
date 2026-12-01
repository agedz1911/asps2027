<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'session_id',
        'topic_title',
        'speaker',
        'time',
        'sort'
    ];

    public function scheduleSession()
    {
        return $this->belongsTo(ScheduleSession::class, 'session_id');
    }

    public function faculties()
    {
        return $this->belongsToMany(Faculty::class, 'pivot_faculty_schedules')
            ->withTimestamps();
    }
}
