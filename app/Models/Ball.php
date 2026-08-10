<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ball extends Model
{
    use HasFactory;

    protected $fillable = [
        'inning_id', 'over_number', 'ball_number', 'batsman_id', 'bowler_id',
        'runs', 'extra_type', 'extra_runs', 'is_wicket', 'wicket_type', 'commentary',
    ];

    protected function casts(): array
    {
        return ['is_wicket' => 'boolean'];
    }

    public function inning()
    {
        return $this->belongsTo(Inning::class);
    }

    public function batsman()
    {
        return $this->belongsTo(Player::class, 'batsman_id');
    }

    public function bowler()
    {
        return $this->belongsTo(Player::class, 'bowler_id');
    }

    public function displayLabel(): string
    {
        if ($this->is_wicket) return 'W';
        if ($this->extra_type === 'wide') return 'Wd'.($this->extra_runs > 1 ? '+'.($this->extra_runs - 1) : '');
        if ($this->extra_type === 'no_ball') return 'Nb'.($this->runs > 0 ? '+'.$this->runs : '');
        if ($this->extra_type === 'bye') return 'B'.$this->extra_runs;
        if ($this->extra_type === 'leg_bye') return 'Lb'.$this->extra_runs;

        return (string) $this->runs;
    }
}
