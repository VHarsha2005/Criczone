<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inning extends Model
{
    use HasFactory;

    protected $fillable = [
        'match_id', 'innings_number', 'batting_team_id', 'bowling_team_id',
        'total_runs', 'total_wickets', 'overs_completed', 'extras',
        'wide_runs', 'no_ball_runs', 'bye_runs', 'leg_bye_runs',
        'striker_id', 'non_striker_id', 'current_bowler_id',
        'current_partnership_runs', 'current_partnership_balls', 'is_completed',
    ];

    protected function casts(): array
    {
        return ['is_completed' => 'boolean'];
    }

    public function match()
    {
        return $this->belongsTo(CricketMatch::class, 'match_id');
    }

    public function battingTeam()
    {
        return $this->belongsTo(Team::class, 'batting_team_id');
    }

    public function bowlingTeam()
    {
        return $this->belongsTo(Team::class, 'bowling_team_id');
    }

    public function striker()
    {
        return $this->belongsTo(Player::class, 'striker_id');
    }

    public function nonStriker()
    {
        return $this->belongsTo(Player::class, 'non_striker_id');
    }

    public function currentBowler()
    {
        return $this->belongsTo(Player::class, 'current_bowler_id');
    }

    public function battingScores()
    {
        return $this->hasMany(BattingScore::class);
    }

    public function bowlingScores()
    {
        return $this->hasMany(BowlingScore::class);
    }

    public function balls()
    {
        return $this->hasMany(Ball::class);
    }

    public function lastSixBalls()
    {
        return $this->balls()->latest('id')->take(6)->get()->reverse()->values();
    }

    public function currentRunRate(): float
    {
        return $this->overs_completed > 0
            ? round($this->total_runs / $this->overs_completed, 2)
            : 0;
    }

    public function requiredRunRate(int $target): ?float
    {
        $ballsRemaining = ($this->match->overs * 6) - $this->legalBallsBowled();
        if ($ballsRemaining <= 0) {
            return null;
        }
        $runsNeeded = $target - $this->total_runs;

        return round(($runsNeeded / $ballsRemaining) * 6, 2);
    }

    public function legalBallsBowled(): int
    {
        $wholeOvers = floor($this->overs_completed);
        $partial = round(($this->overs_completed - $wholeOvers) * 10);

        return ($wholeOvers * 6) + $partial;
    }
}
