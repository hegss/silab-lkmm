<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistantPicket extends Model
{
    public const SHIFTS = [
        '1' => ['label' => 'Shift 1 (Pagi)',  'time' => '07:00 – 12:00'],
        '2' => ['label' => 'Shift 2 (Siang)', 'time' => '12:00 – 17:00'],
        '3' => ['label' => 'Shift 3 (Malam)', 'time' => '17:00 – 21:30'],
    ];

    protected $fillable = [
        'picket_session_id',
        'assistant_id',
        'shift',
    ];

    protected $casts = [
        'shift' => 'integer',
    ];

    public function picketSession()
    {
        return $this->belongsTo(PicketSession::class);
    }

    public function assistant()
    {
        return $this->belongsTo(User::class, 'assistant_id');
    }

    public function attendances()
    {
        return $this->hasOne(PicketAttendance::class);
    }
}
