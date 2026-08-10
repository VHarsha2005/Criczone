<?php

namespace App\Exports;

use App\Models\Tournament;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PointsTableExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected Tournament $tournament) {}

    public function collection()
    {
        return $this->tournament->pointsTable()->with('team')->get();
    }

    public function headings(): array
    {
        return ['Team', 'Played', 'Won', 'Lost', 'Tied', 'Points', 'Net Run Rate'];
    }

    public function map($row): array
    {
        return [
            $row->team->name,
            $row->played,
            $row->won,
            $row->lost,
            $row->tied,
            $row->points,
            number_format($row->net_run_rate, 3),
        ];
    }
}
