<?php $__env->startSection('title', 'Write Article'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Write News Article</h3>
<div class="card"><div class="card-body">
    <form method="POST" action="<?php echo e(route('news.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo $__env->make('news._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <button type="submit" class="btn btn-cz-success"><i class="bi bi-check-lg"></i> Publish</button>
        <a href="<?php echo e(route('news.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/news/create.blade.php ENDPATH**/ ?>