<?php $__env->startSection('title', 'Points Table'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-table"></i> Points Table — <?php echo e($tournament->name); ?></h3>
    <div>
        <a href="<?php echo e(route('points.export', $tournament)); ?>" class="btn btn-cz-success"><i class="bi bi-file-earmark-excel"></i> Export to Excel</a>
        <a href="<?php echo e(route('tournaments.show', $tournament)); ?>" class="btn btn-outline-primary">Back</a>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Team</th><th>P</th><th>W</th><th>L</th><th>T</th><th>Pts</th><th>NRR</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pointsTable; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="<?php echo e($i < 4 ? 'table-success bg-opacity-25' : ''); ?>">
                    <td><?php echo e($i + 1); ?></td>
                    <td class="fw-semibold"><?php echo e($row->team->name); ?></td>
                    <td><?php echo e($row->played); ?></td>
                    <td><?php echo e($row->won); ?></td>
                    <td><?php echo e($row->lost); ?></td>
                    <td><?php echo e($row->tied); ?></td>
                    <td class="fw-bold"><?php echo e($row->points); ?></td>
                    <td><?php echo e(number_format($row->net_run_rate, 3)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No standings recorded yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<p class="small text-muted mt-2">Points table auto-updates after each completed match. Top 4 highlighted.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/points/index.blade.php ENDPATH**/ ?>