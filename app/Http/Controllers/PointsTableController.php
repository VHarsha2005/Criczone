<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PointsTableExport;

class PointsTableController extends Controller
{
    public function show(Tournament $tournament)
    {
        $pointsTable = $tournament->pointsTable()->with('team')->get();

        return view('points.index', compact('tournament', 'pointsTable'));
    }

    public function exportExcel(Tournament $tournament)
    {
        return Excel::download(new PointsTableExport($tournament), 'points-table-'.$tournament->id.'.xlsx');
    }
}
