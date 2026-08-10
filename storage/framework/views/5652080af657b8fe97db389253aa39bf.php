<?php $__env->startSection('title', 'Login'); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('login')); ?>">
    <?php echo csrf_field(); ?>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label" for="remember">Remember me</label>
    </div>
    <button type="submit" class="btn btn-cz-primary w-100 mb-2">Login</button>
    <div class="d-flex justify-content-between small">
        <a href="<?php echo e(route('password.request')); ?>">Forgot password?</a>
        <a href="<?php echo e(route('register')); ?>">Create account</a>
    </div>
</form>
<hr>
<p class="text-center small text-muted mb-0">
    Demo: admin@criczone.test / password
</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/auth/login.blade.php ENDPATH**/ ?>