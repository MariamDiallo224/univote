<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'sondage_id',
        'option_id',
        'date_vote',
    ];

    protected $casts = [
        'date_vote' => 'datetime',
    ];

    // ---- Relations ----
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sondage()
    {
        return $this->belongsTo(Sondage::class);
    }

    public function option()
    {
        return $this->belongsTo(Option::class);
    }
}