<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistantAttendance extends Model
{
    public const LECTURER_STATUSES = [
        'hadir' => 'Hadir',
        'tidak_hadir' => 'Tidak Hadir',
        'izin' => 'Izin',
    ];

    public const ASSISTANT_STATUSES = [
        'hadir' => 'Hadir',
        'izin' => 'Izin',
        'digantikan' => 'Digantikan',
    ];

    protected $fillable = [
        'assistant_schedule_id',
        'attendance_date',
        'start_time',
        'end_time',
        'lecturer_attendance',
        'assistant_status',
        'notes',
    ];

    protected $casts = [
        'attendance_date' => 'date', // Agar otomatis jadi objek Carbon untuk format Hari & Tanggal Indonesia
    ];

    public function assistantSchedule()
    {
        return $this->belongsTo(AssistantSchedule::class);
    }

    public function getDayNameAttribute(): string
    {
        if (! $this->attendance_date) {
            return '-';
        }

        return LabSchedule::DAYS[$this->attendance_date->dayOfWeekIso] ?? '-';
    }
}
