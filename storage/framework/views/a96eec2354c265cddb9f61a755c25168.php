<?php $__env->startSection('title', 'Statistics'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="fw-bold mb-4"><i class="bi bi-bar-chart-line-fill"></i> Statistics</h3>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header bg-cz-orange text-white" style="background:#e07b16;"><i class="bi bi-award-fill"></i> Orange Cap — Most Runs</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>Team</th><th>Runs</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $orangeCap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($i+1); ?></td><td><?php echo e($p->name); ?></td><td><?php echo e($p->team->name ?? '-'); ?></td><td class="fw-bold"><?php echo e($p->total_runs); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header" style="background:#6a2fb0; color:#fff;"><i class="bi bi-award-fill"></i> Purple Cap — Most Wickets</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>Team</th><th>Wickets</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $purpleCap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($i+1); ?></td><td><?php echo e($p->name); ?></td><td><?php echo e($p->team->name ?? '-'); ?></td><td class="fw-bold"><?php echo e($p->total_wickets); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Highest Strike Rate</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>SR</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $highestStrikeRate; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($i+1); ?></td><td><?php echo e($p->name); ?></td><td class="fw-bold"><?php echo e($p->battingStrikeRate()); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Best Bowling Economy</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Player</th><th>Economy</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $bestEconomy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($i+1); ?></td><td><?php echo e($p->name); ?></td><td class="fw-bold"><?php echo e($p->bowlingEconomy()); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Highest Team Score</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Team</th><th>Score</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $highestTeamScore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $inn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($i+1); ?></td><td><?php echo e($inn->battingTeam->name); ?></td><td class="fw-bold"><?php echo e($inn->total_runs); ?>/<?php echo e($inn->total_wickets); ?> (<?php echo e($inn->overs_completed); ?> ov)</td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header cz-card-header">Highest Successful Chase</div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>#</th><th>Team</th><th>Score</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $highestChase; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $inn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($i+1); ?></td><td><?php echo e($inn->battingTeam->name); ?></td><td class="fw-bold"><?php echo e($inn->total_runs); ?>/<?php echo e($inn->total_wickets); ?> (<?php echo e($inn->overs_completed); ?> ov)</td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">No successful chases recorded yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/statistics/index.blade.php ENDPATH**/ ?>