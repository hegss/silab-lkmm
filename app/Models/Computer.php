<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Computer extends Model
{
    protected $fillable = [
        'lab_id',
        'seat_number',
        'pc_code',
        'processor',
        'ram',
        'storage',
        'gpu',
        'os',
        'status',
        'notes',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }

    public function damageReports()
    {
        return $this->hasMany(DamageReport::class);
    }
}
