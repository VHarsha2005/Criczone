<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BowlingScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'inning_id', 'player_id', 'overs_bowled', 'maidens', 'runs_conceded', 'wickets', 'wides', 'no_balls',
    ];

    public function inning()
    {
        return $this->belongsTo(Inning::class);
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function economy(): float
    {
        return $this->overs_bowled > 0 ? round($this->runs_conceded / $this->overs_bowled, 2) : 0;
    }
}
