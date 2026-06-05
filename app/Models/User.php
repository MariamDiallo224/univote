<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ---- Relations ----
    public function sondages()
    {
        return $this->hasMany(Sondage::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // ---- Helpers ----
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function aVote(Sondage $sondage): bool
    {
        return $this->votes()->where('sondage_id', $sondage->id)->exists();
    }
}