<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    protected $fillable = [
        'code',
        'name',
        'room_location',
        'capacity',
        'status',
        'description',
    ];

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
