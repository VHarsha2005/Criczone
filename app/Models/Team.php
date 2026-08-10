<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'short_name', 'logo', 'captain', 'coach',
        'home_ground_id', 'contact_email', 'contact_phone', 'description',
    ];

    public function homeGround()
    {
        return $this->belongsTo(Venue::class, 'home_ground_id');
    }

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function tournaments()
    {
        return $this->belongsToMany(Tournament::class, 'tournament_team');
    }

    public function matchesAsTeamA()
    {
        return $this->hasMany(CricketMatch::class, 'team_a_id');
    }

    public function matchesAsTeamB()
    {
        return $this->hasMany(CricketMatch::class, 'team_b_id');
    }

    public function pointsTables()
    {
        return $this->hasMany(PointsTable::class);
    }
}
