<?php $__env->startSection('title', 'Matches'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-controller"></i> Matches</h3>
    <a href="<?php echo e(route('matches.create')); ?>" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Schedule Match</a>
</div>

<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <?php $__currentLoopData = ['scheduled','toss_completed','live','innings_break','completed','abandoned','postponed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($st); ?>" <?php if(request('status')==$st): echo 'selected'; endif; ?>><?php echo e(ucfirst(str_replace('_',' ',$st))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="ground_type" class="form-select">
                <option value="">All Grounds</option>
                <option value="cricket_ground" <?php if(request('ground_type')=='cricket_ground'): echo 'selected'; endif; ?>>Cricket Ground</option>
                <option value="box_cricket" <?php if(request('ground_type')=='box_cricket'): echo 'selected'; endif; ?>>Box Cricket</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="tournament_id" class="form-select">
                <option value="">All Tournaments</option>
                <?php $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>" <?php if(request('tournament_id')==$t->id): echo 'selected'; endif; ?>><?php echo e($t->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="date" value="<?php echo e(request('date')); ?>" class="form-control"></div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-funnel"></i> Filter</button></div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Date</th><th>Match</th><th>Venue</th><th>Overs</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($m->match_date->format('d M Y')); ?><br><span class="small text-muted"><?php echo e(\Carbon\Carbon::parse($m->match_time)->format('h:i A')); ?></span></td>
                    <td><?php echo e($m->teamA->name); ?> <span class="text-muted">vs</span> <?php echo e($m->teamB->name); ?> <?php if($m->tournament): ?><br><span class="small text-muted"><?php echo e($m->tournament->name); ?></span><?php endif; ?></td>
                    <td><?php echo e($m->venue->name); ?></td>
                    <td><?php echo e($m->overs); ?> ov</td>
                    <td><span class="badge badge-status-<?php echo e($m->status); ?>"><?php echo e(ucfirst(str_replace('_',' ',$m->status))); ?></span></td>
                    <td>
                        <a href="<?php echo e(route('matches.show', $m)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <?php if(in_array($m->status, ['live','innings_break']) && in_array(auth()->user()->role, ['admin','team_manager'])): ?>
                            <a href="<?php echo e(route('matches.live', $m)); ?>" class="btn btn-sm btn-danger"><i class="bi bi-broadcast"></i> Live</a>
                        <?php endif; ?>
                        <form action="<?php echo e(route('matches.destroy', $m)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this match?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No matches found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?php echo e($matches->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/matches/index.blade.php ENDPATH**/ ?>