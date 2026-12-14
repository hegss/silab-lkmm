<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'identity_number', 'email', 'role', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $fillable = [
        'name',
        'identity_number',
        'email',
        'role',
        'phone',
        'password',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function assistantSchedules()
    {
        return $this->hasMany(AssistantSchedule::class, 'assistant_id');
    }

    public function pickets()
    {
        return $this->hasMany(AssistantPicket::class, 'assistant_id');
    }

    public function damageReports()
    {
        return $this->hasMany(DamageReport::class, 'reporter_id');
    }

    public function handledReports()
    {
        return $this->hasMany(DamageReport::class, 'handled_by');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isAssistant()
    {
        return $this->role === 'asisten';
    }

    public function isLecturer()
    {
        return $this->role === 'dosen';
    }

    public function isStudent()
    {
        return $this->role === 'mahasiswa';
    }
}
