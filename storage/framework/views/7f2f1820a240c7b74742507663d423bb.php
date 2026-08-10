<?php $__env->startSection('title', $match->teamA->name.' vs '.$match->teamB->name); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-controller"></i> <?php echo e($match->teamA->name); ?> vs <?php echo e($match->teamB->name); ?></h3>
    <div>
        <span class="badge badge-status-<?php echo e($match->status); ?> fs-6"><?php echo e(ucfirst(str_replace('_',' ',$match->status))); ?></span>
        <?php if(in_array($match->status, ['live','innings_break']) && in_array(auth()->user()->role, ['admin','team_manager'])): ?>
            <a href="<?php echo e(route('matches.live', $match)); ?>" class="btn btn-danger"><i class="bi bi-broadcast"></i> Live Scoring</a>
        <?php endif; ?>
        <a href="<?php echo e(route('matches.scorecard.pdf', $match)); ?>" class="btn btn-outline-secondary"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="<?php echo e(route('matches.report', $match)); ?>" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Print Report</a>
        <a href="<?php echo e(route('matches.edit', $match)); ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
</div>

<?php if($match->isSevereWeather()): ?>
    <div class="weather-warning mb-4">
        <i class="bi bi-exclamation-triangle-fill"></i>
        Weather Warning: Conditions are currently <strong><?php echo e(ucfirst(str_replace('_',' ',$match->weather_condition))); ?></strong>. Match may be delayed or abandoned.
    </div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header cz-card-header">Match Info</div><div class="card-body small">
            <p><i class="bi bi-calendar-event"></i> <?php echo e($match->match_date->format('d M Y')); ?> at <?php echo e(\Carbon\Carbon::parse($match->match_time)->format('h:i A')); ?></p>
            <p><i class="bi bi-geo-alt"></i> <?php echo e($match->venue->name); ?> (<?php echo e($match->venue->isBoxCricket() ? 'Box Cricket' : 'Cricket Ground'); ?>)</p>
            <p><i class="bi bi-stopwatch"></i> <?php echo e($match->overs); ?> overs <?php if($match->is_custom_overs): ?><span class="badge bg-info">Custom</span><?php endif; ?></p>
            <?php if($match->tournament): ?><p><i class="bi bi-trophy"></i> <?php echo e($match->tournament->name); ?> <?php if($match->round_name): ?> · <?php echo e($match->round_name); ?> <?php endif; ?></p><?php endif; ?>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header cz-card-header">Weather</div><div class="card-body small">
            <?php if($match->weather_condition): ?>
                <p><i class="bi bi-cloud"></i> <?php echo e(ucfirst(str_replace('_',' ',$match->weather_condition))); ?></p>
                <p><i class="bi bi-thermometer-half"></i> <?php echo e($match->temperature ?? '-'); ?>°C</p>
                <p><i class="bi bi-droplet"></i> Humidity: <?php echo e($match->humidity ?? '-'); ?>%</p>
                <p><i class="bi bi-wind"></i> Wind: <?php echo e($match->wind_speed ?? '-'); ?> km/h</p>
            <?php else: ?>
                <p class="text-muted">No weather data recorded.</p>
            <?php endif; ?>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header cz-card-header">Toss</div><div class="card-body small">
            <?php if($match->toss_winner_team_id): ?>
                <p><i class="bi bi-coin"></i> <?php echo e($match->tossWinner->name); ?> won the toss and chose to <?php echo e($match->toss_decision); ?>.</p>
            <?php elseif($match->status === 'scheduled' && in_array(auth()->user()->role, ['admin','team_manager'])): ?>
                <form method="POST" action="<?php echo e(route('matches.toss', $match)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label">Toss Winner</label>
                        <select name="toss_winner_team_id" class="form-select form-select-sm" required>
                            <option value="<?php echo e($match->team_a_id); ?>"><?php echo e($match->teamA->name); ?></option>
                            <option value="<?php echo e($match->team_b_id); ?>"><?php echo e($match->teamB->name); ?></option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Decision</label>
                        <select name="toss_decision" class="form-select form-select-sm" required>
                            <option value="bat">Bat</option>
                            <option value="bowl">Bowl</option>
                        </select>
                    </div>
                    <button class="btn btn-sm btn-cz-primary w-100">Record Toss</button>
                </form>
            <?php else: ?>
                <p class="text-muted">Toss not recorded.</p>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<?php if($match->status !== 'completed' && $match->status !== 'scheduled' && in_array(auth()->user()->role, ['admin','team_manager'])): ?>
<div class="card mb-4"><div class="card-body">
    <form method="POST" action="<?php echo e(route('matches.status', $match)); ?>" class="row g-2 align-items-end">
        <?php echo csrf_field(); ?>
        <div class="col-md-4">
            <label class="form-label small">Update Match Status</label>
            <select name="status" class="form-select form-select-sm">
                <?php $__currentLoopData = ['scheduled','toss_completed','live','innings_break','completed','abandoned','postponed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($st); ?>" <?php if($match->status==$st): echo 'selected'; endif; ?>><?php echo e(ucfirst(str_replace('_',' ',$st))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small">Result Summary</label>
            <input type="text" name="result_summary" class="form-control form-control-sm" value="<?php echo e($match->result_summary); ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-sm btn-cz-primary w-100">Update</button>
        </div>
    </form>
</div></div>
<?php endif; ?>

<?php if($match->status === 'completed'): ?>
<div class="alert alert-success"><i class="bi bi-trophy-fill"></i> <strong><?php echo e($match->result_summary); ?></strong></div>
<?php endif; ?>

<?php $__currentLoopData = $match->innings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="card mb-4">
    <div class="card-header cz-card-header d-flex justify-content-between">
        <span>Innings <?php echo e($inning->innings_number); ?>: <?php echo e($inning->battingTeam->name); ?></span>
        <span class="fw-bold"><?php echo e($inning->total_runs); ?>/<?php echo e($inning->total_wickets); ?> (<?php echo e($inning->overs_completed); ?> ov)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Batsman</th><th>How Out</th><th>R</th><th>B</th><th>4s</th><th>6s</th><th>SR</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $inning->battingScores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($bs->player->name); ?></td>
                    <td class="small text-muted"><?php echo e(str_replace('_',' ',$bs->how_out)); ?></td>
                    <td><?php echo e($bs->runs); ?></td><td><?php echo e($bs->balls_faced); ?></td>
                    <td><?php echo e($bs->fours); ?></td><td><?php echo e($bs->sixes); ?></td>
                    <td><?php echo e($bs->strikeRate()); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="table-responsive border-top">
        <table class="table table-sm mb-0">
            <thead><tr><th>Bowler</th><th>O</th><th>M</th><th>R</th><th>W</th><th>Econ</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $inning->bowlingScores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($bw->player->name); ?></td>
                    <td><?php echo e($bw->overs_bowled); ?></td><td><?php echo e($bw->maidens); ?></td>
                    <td><?php echo e($bw->runs_conceded); ?></td><td><?php echo e($bw->wickets); ?></td>
                    <td><?php echo e($bw->economy()); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/matches/show.blade.php ENDPATH**/ ?>