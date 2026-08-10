<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'team_id', 'photo', 'name', 'age', 'jersey_number',
        'role', 'batting_style', 'bowling_style',
        'total_matches', 'total_runs', 'total_balls_faced', 'total_fours', 'total_sixes',
        'total_wickets', 'total_overs_bowled', 'total_runs_conceded',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function battingScores()
    {
        return $this->hasMany(BattingScore::class);
    }

    public function bowlingScores()
    {
        return $this->hasMany(BowlingScore::class);
    }

    public function battingStrikeRate(): float
    {
        return $this->total_balls_faced > 0
            ? round(($this->total_runs / $this->total_balls_faced) * 100, 2)
            : 0;
    }

    public function bowlingEconomy(): float
    {
        return $this->total_overs_bowled > 0
            ? round($this->total_runs_conceded / $this->total_overs_bowled, 2)
            : 0;
    }
}
