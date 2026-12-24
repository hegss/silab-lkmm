<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PicketAttendance extends Model
{
    public const STATUSES = [
        'hadir'      => 'Hadir',
        'izin'       => 'Izin',
        'digantikan' => 'Digantikan',
    ];

    protected $fillable = [
        'assistant_picket_id',
        'check_in_time',
        'check_out_time',
        'status',
        'notes',
    ];

    public function assistantPicket(): BelongsTo
    {
        return $this->belongsTo(AssistantPicket::class);
    }
}