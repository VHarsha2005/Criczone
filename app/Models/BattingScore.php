<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BattingScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'inning_id', 'player_id', 'runs', 'balls_faced', 'fours', 'sixes',
        'how_out', 'bowler_id', 'fielder_id', 'batting_position',
    ];

    public function inning()
    {
        return $this->belongsTo(Inning::class);
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function bowler()
    {
        return $this->belongsTo(Player::class, 'bowler_id');
    }

    public function fielder()
    {
        return $this->belongsTo(Player::class, 'fielder_id');
    }

    public function strikeRate(): float
    {
        return $this->balls_faced > 0 ? round(($this->runs / $this->balls_faced) * 100, 2) : 0;
    }
}
