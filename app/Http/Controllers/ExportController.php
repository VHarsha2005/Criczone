<?php

namespace App\Http\Controllers;

use App\Models\CricketMatch;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    /**
     * Export the full scorecard of a match as a PDF.
     */
    public function scorecardPdf(CricketMatch $match)
    {
        $match->load([
            'teamA', 'teamB', 'venue', 'tournament',
            'innings.battingTeam', 'innings.bowlingTeam',
            'innings.battingScores.player', 'innings.bowlingScores.player',
        ]);

        $pdf = Pdf::loadView('matches.scorecard-pdf', compact('match'))->setPaper('a4');

        return $pdf->download('scorecard-match-'.$match->id.'.pdf');
    }

    /**
     * Print-friendly match report (opens in browser, user can Ctrl+P).
     */
    public function matchReport(CricketMatch $match)
    {
        $match->load([
            'teamA', 'teamB', 'venue', 'tournament', 'tossWinner', 'winner',
            'innings.battingTeam', 'innings.bowlingTeam',
            'innings.battingScores.player', 'innings.bowlingScores.player',
        ]);

        return view('matches.report', compact('match'));
    }
}
