@php
    $labels = [
        'scheduled' => 'Scheduled', 'toss_completed' => 'Toss Completed', 'live' => 'Live',
        'innings_break' => 'Innings Break', 'completed' => 'Completed',
        'abandoned' => 'Abandoned', 'postponed' => 'Postponed',
    ];
@endphp
<span class="badge badge-status-{{ $status }} text-white">
    {{ $labels[$status] ?? ucfirst($status) }}
</span>
