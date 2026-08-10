<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'city', 'address', 'ground_type',
        'arena_name', 'indoor_outdoor', 'turf_type', 'max_players', 'capacity',
    ];

    public function matches()
    {
        return $this->hasMany(CricketMatch::class, 'venue_id');
    }

    public function isBoxCricket(): bool
    {
        return $this->ground_type === 'box_cricket';
    }
}
