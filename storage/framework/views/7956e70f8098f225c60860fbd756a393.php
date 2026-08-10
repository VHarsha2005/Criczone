<?php $__env->startSection('title', 'Players'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-person-vcard"></i> Players</h3>
    <a href="<?php echo e(route('players.create')); ?>" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Add Player</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search player name...">
            </div>
            <div class="col-md-3">
                <select name="team_id" class="form-select">
                    <option value="">All Teams</option>
                    <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($team->id); ?>" <?php if(request('team_id') == $team->id): echo 'selected'; endif; ?>><?php echo e($team->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <?php $__currentLoopData = ['batsman'=>'Batsman','bowler'=>'Bowler','all_rounder'=>'All Rounder','wicket_keeper'=>'Wicket Keeper']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($val); ?>" <?php if(request('role') == $val): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i> Filter</button></div>
        </form>
    </div>
</div>

<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4 col-lg-3">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <?php if($player->photo): ?>
                        <img src="<?php echo e(asset('storage/'.$player->photo)); ?>" class="rounded-circle mb-2" width="80" height="80" style="object-fit:cover">
                    <?php else: ?>
                        <i class="bi bi-person-circle display-4 text-primary"></i>
                    <?php endif; ?>
                    <h6 class="mb-0 mt-2"><a href="<?php echo e(route('players.show', $player)); ?>" class="text-decoration-none"><?php echo e($player->name); ?></a></h6>
                    <p class="text-muted small mb-1"><?php echo e($player->team->name ?? 'No Team'); ?> <?php if($player->jersey_number): ?> · #<?php echo e($player->jersey_number); ?> <?php endif; ?></p>
                    <span class="badge bg-secondary"><?php echo e(ucwords(str_replace('_',' ',$player->role))); ?></span>
                    <div class="d-flex justify-content-around mt-2 small text-muted">
                        <span><strong><?php echo e($player->total_runs); ?></strong><br>Runs</span>
                        <span><strong><?php echo e($player->total_wickets); ?></strong><br>Wkts</span>
                        <span><strong><?php echo e($player->total_matches); ?></strong><br>Mat</span>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-center gap-2">
                    <a href="<?php echo e(route('players.edit', $player)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    <form action="<?php echo e(route('players.destroy', $player)); ?>" method="POST" onsubmit="return confirm('Delete this player?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">No players found.</p>
    <?php endif; ?>
</div>
<div class="mt-3"><?php echo e($players->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/players/index.blade.php ENDPATH**/ ?>