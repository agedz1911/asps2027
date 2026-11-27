<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class SchedulePapper extends Model
{
    use HasFactory;

     protected $fillable = [
        'category_id',
        'code_abstract',
        'name_participant',
        'title',
        'institution',
        'country',
        'date_presenter',
        'time_presenter',
        'room_id',
        'is_active',
    ];

    public function paperCategory(): BelongsTo
    {
        return $this->belongsTo(CategoryPapper::class, 'category_id', 'id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(MasterRoom::class, 'room_id', 'id');
    }
}
