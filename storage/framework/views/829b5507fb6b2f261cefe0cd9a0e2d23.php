<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="fw-bold mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-blue d-flex justify-content-between align-items-center">
            <div><div class="stat-value"><?php echo e($stats['total_teams']); ?></div><div class="stat-label">Teams</div></div>
            <i class="bi bi-people-fill stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-green d-flex justify-content-between align-items-center">
            <div><div class="stat-value"><?php echo e($stats['total_players']); ?></div><div class="stat-label">Players</div></div>
            <i class="bi bi-person-vcard stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-teal d-flex justify-content-between align-items-center">
            <div><div class="stat-value"><?php echo e($stats['total_tournaments']); ?></div><div class="stat-label">Tournaments</div></div>
            <i class="bi bi-trophy stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-purple d-flex justify-content-between align-items-center">
            <div><div class="stat-value"><?php echo e($stats['upcoming_matches']); ?></div><div class="stat-label">Upcoming</div></div>
            <i class="bi bi-calendar-event stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-red d-flex justify-content-between align-items-center">
            <div><div class="stat-value"><?php echo e($stats['live_matches']); ?></div><div class="stat-label">Live Now</div></div>
            <i class="bi bi-broadcast stat-icon"></i>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="cz-stat-card bg-cz-orange d-flex justify-content-between align-items-center">
            <div><div class="stat-value"><?php echo e($stats['completed_matches']); ?></div><div class="stat-label">Completed</div></div>
            <i class="bi bi-check-circle stat-icon"></i>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header cz-card-header">Top Run Scorers</div>
            <div class="card-body"><canvas id="runsChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header cz-card-header">Top Wicket Takers</div>
            <div class="card-body"><canvas id="wicketsChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header cz-card-header">Tournament Statistics</div>
            <div class="card-body"><canvas id="tournamentChart" height="220"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header cz-card-header d-flex justify-content-between">
                <span><i class="bi bi-broadcast text-danger"></i> Live Matches</span>
                <a href="<?php echo e(route('matches.index', ['status' => 'live'])); ?>" class="small">View all</a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $liveMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(in_array(auth()->user()->role, ['admin','team_manager']) ? route('matches.live', $m) : route('matches.show', $m)); ?>" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-dark">
                        <span><?php echo e($m->teamA->name); ?> vs <?php echo e($m->teamB->name); ?></span>
                        <span class="badge badge-status-<?php echo e($m->status); ?>"><?php echo e(ucfirst(str_replace('_',' ',$m->status))); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted mb-0">No live matches right now.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header cz-card-header d-flex justify-content-between">
                <span><i class="bi bi-calendar-event"></i> Upcoming Matches</span>
                <a href="<?php echo e(route('matches.index')); ?>" class="small">View all</a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $upcomingMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('matches.show', $m)); ?>" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-dark">
                        <span><?php echo e($m->teamA->name); ?> vs <?php echo e($m->teamB->name); ?></span>
                        <span class="text-muted small"><?php echo e($m->match_date->format('d M Y')); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted mb-0">No upcoming matches scheduled.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
new Chart(document.getElementById('runsChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($topRunScorers->pluck('name')); ?>,
        datasets: [{ label: 'Runs', data: <?php echo json_encode($topRunScorers->pluck('total_runs')); ?>, backgroundColor: '#0b3d91' }]
    },
    options: { plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('wicketsChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($topWicketTakers->pluck('name')); ?>,
        datasets: [{ label: 'Wickets', data: <?php echo json_encode($topWicketTakers->pluck('total_wickets')); ?>, backgroundColor: '#1fa855' }]
    },
    options: { plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('tournamentChart'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($tournamentStats->keys()); ?>,
        datasets: [{ data: <?php echo json_encode($tournamentStats->values()); ?>, backgroundColor: ['#0b3d91', '#1fa855', '#e07b16'] }]
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/dashboard/index.blade.php ENDPATH**/ ?>