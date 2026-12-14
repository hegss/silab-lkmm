<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabSchedule extends Model
{
    protected $fillable = [
        'lab_id',
        'lecturer_name',
        'course_name',
        'class_code',
        'type',
        'day_of_week',
        'spesific_date',
        'start_time',
        'end_time',
        'semester',
        'assistant_quota',
        'status',
    ];

    protected $casts = [
        'spesific_date' => 'date',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function assistantSchedules()
    {
        return $this->hasMany(AssistantSchedule::class);
    }
}
