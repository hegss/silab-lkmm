<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    public const CAMPUSES = [
        'Kampus A' => 'Kampus A (LKMM 1-6)',
        'Kampus B' => 'Kampus B (LKMM 7-9)',
    ];

    // kuota piket per shift
    public const PICKET_QUOTA = [
        'Kampus A' => 2,
        'Kampus B' => 3,
    ];

    protected $fillable = [
        'code',
        'campus_loc',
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
