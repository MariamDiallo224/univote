<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Sondage extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'question',
        'date_debut',
        'date_fin',
        'statut',
        'user_id',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin'   => 'datetime',
    ];

    // ---- Relations ----
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class)->orderBy('ordre');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // ---- Scopes ----
    public function scopeActif($query)
    {
        return $query->where('statut', 'actif')
                     ->where('date_debut', '<=', Carbon::now())
                     ->where('date_fin', '>=', Carbon::now());
    }

    // ---- Helpers ----
    public function estActif(): bool
    {
        return $this->statut === 'actif'
            && $this->date_debut <= Carbon::now()
            && $this->date_fin >= Carbon::now();
    }

    public function totalVotes(): int
    {
        return $this->votes()->count();
    }
}