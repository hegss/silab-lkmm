<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistantSchedule extends Model
{
    protected $fillable = [
        'lab_schedule_id',
        'assistant_id',
        'role_in_class',
    ];

    public function labSchedule()
    {
        return $this->belongsTo(LabSchedule::class);
    }

    public function assistant()
    {
        return $this->belongsTo(User::class, 'assistant_id');
    }

    public function attendances()
    {
        return $this->hasMany(AssistantAttendance::class);
    }
}
