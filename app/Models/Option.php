<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    use HasFactory;

    protected $fillable = [
        'texte_option',
        'ordre',
        'sondage_id',
    ];

    // ---- Relations ----
    public function sondage()
    {
        return $this->belongsTo(Sondage::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // ---- Helpers ----
    public function nombreVotes(): int
    {
        return $this->votes()->count();
    }

    public function pourcentage(): float
    {
        $total = $this->sondage->totalVotes();
        if ($total === 0) return 0;
        return round(($this->nombreVotes() / $total) * 100, 1);
    }
}