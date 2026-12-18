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
        'date_of_week' => 'integer',
        'assistant_quota' => 'integer',
    ];

    public const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function getDayNameAttribute(): string
    {
        if ($this->day_of_week && isset(self::DAYS[$this->day_of_week])) {
            return self::DAYS[$this->day_of_week];
        }

        if ($this->spesific_date) {
            return self::DAYS[$this->spesific_date->dayOfWeekIso] ?? '-';
        }

        return '-';
    }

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
