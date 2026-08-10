<?php $__env->startSection('title', 'Tournaments'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-trophy"></i> Tournaments</h3>
    <a href="<?php echo e(route('tournaments.create')); ?>" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Create Tournament</a>
</div>
<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-4"><input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search tournament..."></div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="upcoming" <?php if(request('status')=='upcoming'): echo 'selected'; endif; ?>>Upcoming</option>
                <option value="ongoing" <?php if(request('status')=='ongoing'): echo 'selected'; endif; ?>>Ongoing</option>
                <option value="completed" <?php if(request('status')=='completed'): echo 'selected'; endif; ?>>Completed</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="format" class="form-select">
                <option value="">All Formats</option>
                <option value="league" <?php if(request('format')=='league'): echo 'selected'; endif; ?>>League</option>
                <option value="knockout" <?php if(request('format')=='knockout'): echo 'selected'; endif; ?>>Knockout</option>
                <option value="round_robin" <?php if(request('format')=='round_robin'): echo 'selected'; endif; ?>>Round Robin</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-funnel"></i> Filter</button></div>
    </form>
</div></div>

<div class="row g-3">
<?php $__empty_1 = true; $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5><a href="<?php echo e(route('tournaments.show', $t)); ?>" class="text-decoration-none"><?php echo e($t->name); ?></a></h5>
                <p class="small text-muted mb-1"><i class="bi bi-diagram-3"></i> <?php echo e(ucwords(str_replace('_',' ',$t->format))); ?></p>
                <p class="small text-muted mb-1"><i class="bi bi-people"></i> <?php echo e($t->teams_count); ?> teams &middot; <?php echo e($t->matches_count); ?> matches</p>
                <span class="badge badge-status-<?php echo e($t->status=='ongoing'?'live':($t->status=='completed'?'completed':'scheduled')); ?>"><?php echo e(ucfirst($t->status)); ?></span>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="text-muted">No tournaments found.</p>
<?php endif; ?>
</div>
<div class="mt-3"><?php echo e($tournaments->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/tournaments/index.blade.php ENDPATH**/ ?>