<?php $__env->startSection('title', 'Register'); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('register')); ?>">
    <?php echo csrf_field(); ?>
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone')); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Register as</label>
        <select name="role" class="form-select" required>
            <option value="viewer" selected>Viewer</option>
            <option value="team_manager">Team Manager</option>
            <option value="player">Player</option>
        </select>
        <div class="form-text">Admin accounts are created by existing administrators.</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-cz-success w-100 mb-2">Create Account</button>
    <p class="text-center small mb-0">Already have an account? <a href="<?php echo e(route('login')); ?>">Login</a></p>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CricZone\resources\views/auth/register.blade.php ENDPATH**/ ?>