<?php $__env->startSection('title', 'News'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="bi bi-newspaper"></i> News</h3>
    <?php if(auth()->check() && in_array(auth()->user()->role, ['admin','team_manager'])): ?>
        <a href="<?php echo e(route('news.create')); ?>" class="btn btn-cz-success"><i class="bi bi-plus-lg"></i> Write Article</a>
    <?php endif; ?>
</div>
<div class="card mb-4"><div class="card-body">
    <form method="GET" class="row g-2">
        <div class="col-md-6"><input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Search news..."></div>
        <div class="col-md-2"><button class="btn btn-cz-primary w-100"><i class="bi bi-search"></i></button></div>
    </form>
</div></div>
<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4">
            <div class="card h-100">
                <?php if($article->cover_image): ?>
                    <img src="<?php echo e(asset('storage/'.$article->cover_image)); ?>" class="card-img-top" style="height:180px;object-fit:cover;">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:180px;"><i class="bi bi-newspaper display-4 text-muted"></i></div>
                <?php endif; ?>
                <div class="card-body">
                    <h5><a href="<?php echo e(route('news.show', $article)); ?>" class="text-decoration-none"><?php echo e($article->title); ?></a></h5>
                    <p class="small text-muted"><?php echo e($article->excerpt); ?></p>
                    <p class="small text-muted mb-0"><i class="bi bi-calendar"></i> <?php echo e(optional($article->published_at)->format('d M Y')); ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted">No news articles yet.</p>
    <?php endif; ?>
</div>
<div class="mt-3"><?php echo e($news->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/news/index.blade.php ENDPATH**/ ?>