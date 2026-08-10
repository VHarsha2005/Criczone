<?php

namespace App\Services;

use App\Models\CricketMatch;
use App\Models\PointsTable;

class PointsTableService
{
    /**
     * Update the points table for a tournament after a match completes.
     */
    public function updateAfterMatch(CricketMatch $match): void
    {
        if (! $match->tournament_id) {
            return;
        }

        $inning1 = $match->innings()->where('innings_number', 1)->first();
        $inning2 = $match->innings()->where('innings_number', 2)->first();

        if (! $inning1 || ! $inning2) {
            return;
        }

        $teamAId = $match->team_a_id;
        $teamBId = $match->team_b_id;

        $rowA = PointsTable::firstOrCreate(['tournament_id' => $match->tournament_id, 'team_id' => $teamAId]);
        $rowB = PointsTable::firstOrCreate(['tournament_id' => $match->tournament_id, 'team_id' => $teamBId]);

        // Attribute runs scored/conceded and overs faced/bowled per team from the two innings
        foreach ([$inning1, $inning2] as $inning) {
            $battingRow = $inning->batting_team_id == $teamAId ? $rowA : $rowB;
            $bowlingRow = $inning->bowling_team_id == $teamAId ? $rowA : $rowB;

            $battingRow->runs_scored += $inning->total_runs;
            $battingRow->overs_faced += $inning->total_wickets >= 10
                ? $match->overs
                : $inning->overs_completed;

            $bowlingRow->runs_conceded += $inning->total_runs;
            $bowlingRow->overs_bowled += $inning->total_wickets >= 10
                ? $match->overs
                : $inning->overs_completed;
        }

        $rowA->played += 1;
        $rowB->played += 1;

        if ($match->winner_team_id == $teamAId) {
            $rowA->won += 1;
            $rowA->points += 2;
            $rowB->lost += 1;
        } elseif ($match->winner_team_id == $teamBId) {
            $rowB->won += 1;
            $rowB->points += 2;
            $rowA->lost += 1;
        } else {
            $rowA->tied += 1;
            $rowB->tied += 1;
            $rowA->points += 1;
            $rowB->points += 1;
        }

        $rowA->save();
        $rowB->save();
        $rowA->recalculateNrr();
        $rowB->recalculateNrr();
    }
}
