<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CricZone - Cricket & Box Cricket Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar cz-navbar">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="/"><i class="bi bi-trophy-fill"></i> CricZone</a>
        <div>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-sm btn-outline-light me-2">Login</a>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-sm btn-cz-success">Register</a>
        </div>
    </div>
</nav>
<div class="text-center py-5" style="background: linear-gradient(135deg, var(--cz-blue), var(--cz-green)); color:#fff;">
    <div class="container py-5">
        <i class="bi bi-trophy-fill" style="font-size:3.5rem;"></i>
        <h1 class="fw-bold mt-3">CricZone</h1>
        <p class="lead">Complete Cricket &amp; Box Cricket Management System — Teams, Players, Live Scoring, Tournaments &amp; more.</p>
        <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg mt-2">Get Started</a>
    </div>
</div>
<div class="container py-5">
    <div class="row g-4 text-center">
        <div class="col-md-3"><i class="bi bi-people-fill fs-1 text-primary"></i><h5 class="mt-2">Team Management</h5><p class="text-muted small">Manage teams, squads &amp; captains</p></div>
        <div class="col-md-3"><i class="bi bi-broadcast fs-1 text-success"></i><h5 class="mt-2">Live Scoring</h5><p class="text-muted small">Ball-by-ball live match updates</p></div>
        <div class="col-md-3"><i class="bi bi-trophy fs-1 text-warning"></i><h5 class="mt-2">Tournaments</h5><p class="text-muted small">Leagues, knockouts &amp; fixtures</p></div>
        <div class="col-md-3"><i class="bi bi-bar-chart-line-fill fs-1 text-danger"></i><h5 class="mt-2">Statistics</h5><p class="text-muted small">Orange cap, purple cap &amp; more</p></div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\CricZone\resources\views/welcome.blade.php ENDPATH**/ ?>