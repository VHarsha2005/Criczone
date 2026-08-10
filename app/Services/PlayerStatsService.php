<?php

namespace App\Services;

use App\Models\CricketMatch;
use App\Models\Player;

class PlayerStatsService
{
    /**
     * Roll up this match's batting/bowling scores into each player's career totals.
     */
    public function syncCareerStats(CricketMatch $match): void
    {
        $playersInvolved = [];

        foreach ($match->innings as $inning) {
            foreach ($inning->battingScores as $bs) {
                $playersInvolved[$bs->player_id] = true;
                $player = Player::find($bs->player_id);
                if (! $player) continue;
                $player->increment('total_runs', $bs->runs);
                $player->increment('total_balls_faced', $bs->balls_faced);
                $player->increment('total_fours', $bs->fours);
                $player->increment('total_sixes', $bs->sixes);
            }

            foreach ($inning->bowlingScores as $bw) {
                $playersInvolved[$bw->player_id] = true;
                $player = Player::find($bw->player_id);
                if (! $player) continue;
                $player->increment('total_wickets', $bw->wickets);
                $player->increment('total_runs_conceded', $bw->runs_conceded);
                $player->total_overs_bowled += $bw->overs_bowled;
                $player->save();
            }
        }

        foreach (array_keys($playersInvolved) as $playerId) {
            Player::where('id', $playerId)->increment('total_matches');
        }
    }
}
