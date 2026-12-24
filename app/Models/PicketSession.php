<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PicketSession extends Model
{
    protected $fillable = [
        'picket_date',
        'campus',
        'is_active',
        'quota_per_shift',
        'notes',
        'updated_by',
    ];

    protected $casts = [
        'picket_date' => 'date',
        'is_active' => 'boolean',
        'quota_per_shift' => 'integer',
    ];

    public function pickets()
    {
        return $this->hasMany(AssistantPicket::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
