<?php $__env->startSection('title', 'Live Scoring'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-broadcast text-danger"></i> Live Scoring</h3>
    <a href="<?php echo e(route('matches.show', $match)); ?>" class="btn btn-outline-primary">Back to Match</a>
</div>

<?php if($match->isSevereWeather()): ?>
<div class="weather-warning mb-3"><i class="bi bi-exclamation-triangle-fill"></i> Severe weather (<?php echo e(ucfirst($match->weather_condition)); ?>) — consider pausing play.</div>
<?php endif; ?>

<div class="cz-scoreboard mb-4">
    <div class="row align-items-center">
        <div class="col-md-5">
            <div class="small opacity-75"><?php echo e($inning->battingTeam->name); ?> batting</div>
            <div class="big-score"><?php echo e($inning->total_runs); ?>/<?php echo e($inning->total_wickets); ?></div>
            <div class="small">Overs: <?php echo e($inning->overs_completed); ?> / <?php echo e($match->overs); ?></div>
        </div>
        <div class="col-md-4 small">
            <div>CRR: <strong><?php echo e($inning->currentRunRate()); ?></strong></div>
            <?php if($target): ?>
                <div>Target: <strong><?php echo e($target); ?></strong></div>
                <div>RRR: <strong><?php echo e($inning->requiredRunRate($target) ?? '-'); ?></strong></div>
            <?php endif; ?>
            <div>Partnership: <strong><?php echo e($inning->current_partnership_runs); ?> (<?php echo e($inning->current_partnership_balls); ?>)</strong></div>
        </div>
        <div class="col-md-3">
            <div class="small opacity-75 mb-1">Last 6 balls</div>
            <div class="d-flex gap-1 flex-wrap">
                <?php $__empty_1 = true; $__currentLoopData = $lastSixBalls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ball): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <span class="ball-chip <?php echo e($ball->is_wicket ? 'wicket' : ''); ?> <?php echo e($ball->runs==4 ? 'boundary4' : ''); ?> <?php echo e($ball->runs==6 ? 'boundary6' : ''); ?> <?php echo e($ball->extra_type!=='none' ? 'extra' : ''); ?>"><?php echo e($ball->displayLabel()); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <span class="small opacity-75">No balls yet</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if(!$inning->striker_id || !$inning->non_striker_id || !$inning->current_bowler_id): ?>
<div class="card mb-4">
    <div class="card-header cz-card-header">Set Opening Players</div>
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('innings.set-players', $inning)); ?>" class="row g-3">
            <?php echo csrf_field(); ?>
            <div class="col-md-4">
                <label class="form-label">Striker</label>
                <select name="striker_id" class="form-select" required>
                    <?php $__currentLoopData = $battingSquad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Non-Striker</label>
                <select name="non_striker_id" class="form-select" required>
                    <?php $__currentLoopData = $battingSquad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Opening Bowler</label>
                <select name="current_bowler_id" class="form-select" required>
                    <?php $__currentLoopData = $bowlingSquad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12"><button class="btn btn-cz-success">Start Innings</button></div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Current Batsmen</div><div class="card-body">
            <p><i class="bi bi-star-fill text-warning"></i> <strong><?php echo e($inning->striker->name); ?></strong> * (on strike)</p>
            <p><?php echo e($inning->nonStriker->name); ?></p>
            <form method="POST" action="<?php echo e(route('innings.swap-batsman', $inning)); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left-right"></i> Swap Strike</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Current Bowler</div><div class="card-body">
            <p><strong><?php echo e($inning->currentBowler->name); ?></strong></p>
            <form method="POST" action="<?php echo e(route('innings.change-bowler', $inning)); ?>" class="d-flex gap-2">
                <?php echo csrf_field(); ?>
                <select name="current_bowler_id" class="form-select form-select-sm">
                    <?php $__currentLoopData = $bowlingSquad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>" <?php if($p->id==$inning->current_bowler_id): echo 'selected'; endif; ?>><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button class="btn btn-sm btn-cz-primary">Change</button>
            </form>
        </div></div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header cz-card-header">Record Ball</div>
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('innings.ball', $inning)); ?>" id="ballForm">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label">Runs off bat</label>
                <div class="btn-group flex-wrap" role="group">
                    <?php $__currentLoopData = [0,1,2,3,4,5,6]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <input type="radio" class="btn-check" name="runs" id="runs<?php echo e($r); ?>" value="<?php echo e($r); ?>" <?php echo e($r==0?'checked':''); ?>>
                        <label class="btn btn-outline-primary" for="runs<?php echo e($r); ?>"><?php echo e($r); ?></label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Extra Type</label>
                    <select name="extra_type" class="form-select">
                        <option value="none">None (legal ball)</option>
                        <option value="wide">Wide</option>
                        <option value="no_ball">No Ball</option>
                        <option value="bye">Bye</option>
                        <option value="leg_bye">Leg Bye</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Wicket?</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_wicket" value="1" id="isWicket" onchange="document.getElementById('wicketFields').style.display=this.checked?'block':'none'">
                        <label class="form-check-label" for="isWicket">Wicket fell on this ball</label>
                    </div>
                </div>
            </div>
            <div id="wicketFields" style="display:none" class="row g-3 mb-3 border rounded p-3 bg-light">
                <div class="col-md-6">
                    <label class="form-label">Wicket Type</label>
                    <select name="wicket_type" class="form-select">
                        <option value="bowled">Bowled</option>
                        <option value="caught">Caught</option>
                        <option value="lbw">LBW</option>
                        <option value="run_out">Run Out</option>
                        <option value="stumped">Stumped</option>
                        <option value="hit_wicket">Hit Wicket</option>
                        <option value="retired">Retired</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Batsman</label>
                    <select name="new_batsman_id" class="form-select">
                        <option value="">-- Select --</option>
                        <?php $__currentLoopData = $battingSquad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Record Ball</button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="text-end mb-4">
    <form method="POST" action="<?php echo e(route('matches.end-innings', $match)); ?>" onsubmit="return confirm('End this innings?')">
        <?php echo csrf_field(); ?>
        <button class="btn btn-outline-danger"><i class="bi bi-flag-fill"></i> End Innings</button>
    </form>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Batting</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Batsman</th><th>R</th><th>B</th><th>4s</th><th>6s</th><th>SR</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $battingScores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($bs->player->name); ?></td><td><?php echo e($bs->runs); ?></td><td><?php echo e($bs->balls_faced); ?></td><td><?php echo e($bs->fours); ?></td><td><?php echo e($bs->sixes); ?></td><td><?php echo e($bs->strikeRate()); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card"><div class="card-header cz-card-header">Bowling</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Bowler</th><th>O</th><th>M</th><th>R</th><th>W</th><th>Econ</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $bowlingScores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($bw->player->name); ?></td><td><?php echo e($bw->overs_bowled); ?></td><td><?php echo e($bw->maidens); ?></td><td><?php echo e($bw->runs_conceded); ?></td><td><?php echo e($bw->wickets); ?></td><td><?php echo e($bw->economy()); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/matches/live-scoring.blade.php ENDPATH**/ ?>