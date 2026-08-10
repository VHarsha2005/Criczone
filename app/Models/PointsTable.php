<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointsTable extends Model
{
    use HasFactory;

    protected $table = 'points_tables';

    protected $fillable = [
        'tournament_id', 'team_id', 'played', 'won', 'lost', 'tied', 'no_result',
        'points', 'net_run_rate', 'runs_scored', 'overs_faced', 'runs_conceded', 'overs_bowled',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Recalculate Net Run Rate = (runs scored / overs faced) - (runs conceded / overs bowled)
     */
    public function recalculateNrr(): void
    {
        $forRate = $this->overs_faced > 0 ? $this->runs_scored / $this->overs_faced : 0;
        $againstRate = $this->overs_bowled > 0 ? $this->runs_conceded / $this->overs_bowled : 0;

        $this->net_run_rate = round($forRate - $againstRate, 3);
        $this->save();
    }
}
