<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    public const CAMPUSES = [
        'A' => 'Kampus A (LKMM 1-6)',
        'B' => 'Kampus B (LKMM 7-9)',
    ];

    // kuota piket per shift
    public const PICKET_QUOTA = [
        'A' => 2,
        'B' => 3,
    ];

    protected $fillable = [
        'code',
        'campus',
        'name',
        'room_location',
        'capacity',
        'status',
        'description',
    ];

    public function getCampusLabelAttribute()
    {
        return self::CAMPUSES[$this->campus_loc] ?? "{$this->campus_loc}";
    }

    public function computers()
    {
        return $this->hasMany(Computer::class);
    }

    public function schedules()
    {
        return $this->hasMany(LabSchedule::class);
    }

    public function pickets()
    {
        return $this->hasMany(AssistantPicket::class);
    }
}
