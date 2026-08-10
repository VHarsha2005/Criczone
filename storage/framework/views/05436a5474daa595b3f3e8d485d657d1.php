<?php $__env->startSection('title', $tournament->name); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-trophy-fill"></i> <?php echo e($tournament->name); ?></h3>
    <div>
        <span class="badge bg-secondary"><?php echo e(ucwords(str_replace('_',' ',$tournament->format))); ?></span>
        <a href="<?php echo e(route('points.show', $tournament)); ?>" class="btn btn-outline-primary"><i class="bi bi-table"></i> Points Table</a>
        <a href="<?php echo e(route('tournaments.edit', $tournament)); ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
    </div>
</div>

<?php if($tournament->winner): ?>
    <div class="alert alert-success"><i class="bi bi-trophy-fill"></i> Champion: <strong><?php echo e($tournament->winner->name); ?></strong></div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header cz-card-header d-flex justify-content-between">
                <span>Fixtures</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Round</th><th>Match</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tournament->matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($m->round_name ?? 'League'); ?></td>
                            <td><a href="<?php echo e(route('matches.show', $m)); ?>"><?php echo e($m->teamA->name); ?> vs <?php echo e($m->teamB->name); ?></a></td>
                            <td><?php echo e($m->match_date->format('d M Y')); ?></td>
                            <td><span class="badge badge-status-<?php echo e($m->status); ?>"><?php echo e(ucfirst(str_replace('_',' ',$m->status))); ?></span></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">No fixtures yet. Generate them below.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header cz-card-header">Generate Fixtures</div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('tournaments.generate-fixtures', $tournament)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small">Venue</label>
                        <select name="venue_id" class="form-select form-select-sm" required>
                            <?php $__currentLoopData = \App\Models\Venue::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($v->id); ?>"><?php echo e($v->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Start Date</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" required>
                    </div>
                    <button class="btn btn-sm btn-cz-success w-100"><i class="bi bi-shuffle"></i> Generate Fixtures</button>
                </form>
                <p class="small text-muted mt-2 mb-0">
                    League/Round Robin: round-robin schedule. Knockout: single-elimination bracket.
                </p>
            </div>
        </div>
        <div class="card">
            <div class="card-header cz-card-header">Teams (<?php echo e($tournament->teams->count()); ?>)</div>
            <div class="card-body">
                <?php $__currentLoopData = $tournament->teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="badge bg-light text-dark border mb-1"><?php echo e($team->name); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/tournaments/show.blade.php ENDPATH**/ ?>