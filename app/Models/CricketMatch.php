<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\MatchFactory;

class CricketMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected static function newFactory()
    {
        return MatchFactory::new();
    }

    protected $fillable = [
        'tournament_id', 'round_name', 'team_a_id', 'team_b_id', 'match_date', 'match_time',
        'venue_id', 'overs', 'is_custom_overs',
        'weather_condition', 'temperature', 'humidity', 'wind_speed',
        'toss_winner_team_id', 'toss_decision',
        'status', 'winner_team_id', 'result_summary', 'current_innings',
    ];

    protected function casts(): array
    {
        return [
            'match_date' => 'date',
            'is_custom_overs' => 'boolean',
        ];
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function teamA()
    {
        return $this->belongsTo(Team::class, 'team_a_id');
    }

    public function teamB()
    {
        return $this->belongsTo(Team::class, 'team_b_id');
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function tossWinner()
    {
        return $this->belongsTo(Team::class, 'toss_winner_team_id');
    }

    public function winner()
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function innings()
    {
        return $this->hasMany(Inning::class, 'match_id');
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'match_id');
    }

    public function isSevereWeather(): bool
    {
        return in_array($this->weather_condition, ['rainy', 'thunderstorm']);
    }

    public function currentInning()
    {
        return $this->innings()->where('innings_number', $this->current_innings)->first();
    }

    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', ['scheduled', 'toss_completed'])
            ->where('match_date', '>=', now()->toDateString());
    }

    public function scopeLive($query)
    {
        return $query->whereIn('status', ['live', 'innings_break']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
