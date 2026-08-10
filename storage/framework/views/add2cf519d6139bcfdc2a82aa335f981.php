<?php $__env->startSection('title', 'Teams'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-people-fill"></i> Teams</h3>
    <a href="<?php echo e(route('teams.create')); ?>" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Add Team</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search by team name or captain...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i> Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Logo</th><th>Team</th><th>Captain</th><th>Coach</th><th>Home Ground</th><th>Players</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <?php if($team->logo): ?>
                            <img src="<?php echo e(asset('storage/'.$team->logo)); ?>" class="rounded" width="40" height="40" style="object-fit:cover">
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:40px;height:40px;"><i class="bi bi-shield"></i></div>
                        <?php endif; ?>
                    </td>
                    <td><a href="<?php echo e(route('teams.show', $team)); ?>" class="fw-semibold text-decoration-none"><?php echo e($team->name); ?></a></td>
                    <td><?php echo e($team->captain ?? '-'); ?></td>
                    <td><?php echo e($team->coach ?? '-'); ?></td>
                    <td><?php echo e($team->homeGround->name ?? '-'); ?></td>
                    <td><span class="badge bg-secondary"><?php echo e($team->players_count); ?></span></td>
                    <td>
                        <a href="<?php echo e(route('teams.show', $team)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="<?php echo e(route('teams.edit', $team)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="<?php echo e(route('teams.destroy', $team)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this team?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No teams found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?php echo e($teams->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/teams/index.blade.php ENDPATH**/ ?>