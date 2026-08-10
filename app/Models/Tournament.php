<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'format', 'start_date', 'end_date', 'overs_per_match',
        'venue', 'status', 'winner_team_id', 'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'tournament_team');
    }

    public function matches()
    {
        return $this->hasMany(CricketMatch::class);
    }

    public function pointsTable()
    {
        return $this->hasMany(PointsTable::class)->orderByDesc('points')->orderByDesc('net_run_rate');
    }

    public function winner()
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}
