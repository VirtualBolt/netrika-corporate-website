<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> – Netrika Consulting</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div>
            <div class="brand">
                Netrika Admin
                <small>Consulting CMS</small>
            </div>
            <nav class="nav-links">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">Dashboard</a>
                <a href="<?php echo e(route('admin.settings.edit')); ?>" class="<?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">Homepage Content</a>
                <a href="<?php echo e(route('admin.services.index')); ?>" class="<?php echo e(request()->routeIs('admin.services.*') ? 'active' : ''); ?>">Services</a>
                <a href="<?php echo e(route('admin.messages.index')); ?>" class="<?php echo e(request()->routeIs('admin.messages.*') ? 'active' : ''); ?>">Messages</a>
                <a href="<?php echo e(route('home')); ?>" target="_blank">View Website ↗</a>
            </nav>
        </div>

        <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn outline" style="width:100%;justify-content:center;">Logout</button>
        </form>
    </aside>

    <main class="main">
        <div class="topbar-admin">
            <h1><?php echo $__env->yieldContent('heading', 'Dashboard'); ?></h1>
            <span style="font-size:13px;color:var(--muted)">Signed in as <strong><?php echo e(auth('admin')->user()->username); ?></strong></span>
        </div>

        <?php if(session('status')): ?>
            <div class="alert success"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert error">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo e($error); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
</body>
</html>
<?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/admin/layout.blade.php ENDPATH**/ ?>