<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - CricZone</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg cz-navbar sticky-top">
        <div class="container-fluid px-3">
            <button class="btn btn-sm text-white d-lg-none me-2" id="sidebarToggle"><i class="bi bi-list fs-4"></i></button>
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?php echo e(route('dashboard')); ?>">
                <i class="bi bi-trophy-fill"></i> CricZone
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-white-50 d-none d-md-inline small">
                    <i class="bi bi-person-badge"></i> <?php echo e(ucwords(str_replace('_',' ', auth()->user()->role))); ?>

                </span>
                <div class="dropdown">
                    <a class="btn btn-sm cz-btn-outline dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo e(auth()->user()->name); ?>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                            <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </form></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="cz-layout">
        <aside class="cz-sidebar" id="sidebar">
            <ul class="nav flex-column py-3">
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('teams.*') ? 'active' : ''); ?>" href="<?php echo e(route('teams.index')); ?>"><i class="bi bi-people-fill"></i> Teams</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('players.*') ? 'active' : ''); ?>" href="<?php echo e(route('players.index')); ?>"><i class="bi bi-person-vcard"></i> Players</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('venues.*') ? 'active' : ''); ?>" href="<?php echo e(route('venues.index')); ?>"><i class="bi bi-geo-alt-fill"></i> Venues</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('matches.*') ? 'active' : ''); ?>" href="<?php echo e(route('matches.index')); ?>"><i class="bi bi-controller"></i> Matches</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('tournaments.*') ? 'active' : ''); ?>" href="<?php echo e(route('tournaments.index')); ?>"><i class="bi bi-trophy"></i> Tournaments</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('statistics.*') ? 'active' : ''); ?>" href="<?php echo e(route('statistics.index')); ?>"><i class="bi bi-bar-chart-line-fill"></i> Statistics</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('news.*') ? 'active' : ''); ?>" href="<?php echo e(route('news.index')); ?>"><i class="bi bi-newspaper"></i> News</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('gallery.*') ? 'active' : ''); ?>" href="<?php echo e(route('gallery.index')); ?>"><i class="bi bi-images"></i> Gallery</a></li>
            </ul>
        </aside>

        <main class="cz-content">
            <div class="container-fluid py-4 px-4">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i> <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="bi bi-exclamation-triangle-fill"></i> Please fix the following:</strong>
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\CricZone\resources\views/layouts/app.blade.php ENDPATH**/ ?>