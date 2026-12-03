<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistantPicket extends Model
{
    protected $fillable = [
        'assistant_id',
        'lab_id',
        'picket_date',
        'shift',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'picket_date' => 'date', // Agar otomatis jadi objek Carbon untuk format Hari & Tanggal Indonesia
    ];

    public function assistant()
    {
        return $this->belongsTo(User::class, 'assistant_id');
    }

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }
}
