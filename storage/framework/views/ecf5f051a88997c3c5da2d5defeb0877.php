<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Netrika Consulting</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <h1>Netrika Admin Login</h1>
        <p>Sign in with your admin username and password.</p>

        <?php if(session('status')): ?>
            <div class="alert success"><?php echo e(session('status')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert error"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.login.submit')); ?>" method="POST" class="form-grid">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?php echo e(old('username')); ?>" placeholder="admin" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="••••••••" required>
            </div>
            <div class="checkbox-row">
                <label><input type="checkbox" name="remember" value="1"> Remember me</label>
            </div>
            <button type="submit" class="btn" style="width:100%;justify-content:center;">Sign In</button>
        </form>

        <div style="margin-top:16px;text-align:center;">
            <a href="<?php echo e(route('home')); ?>" style="font-size:12.5px;color:var(--blue)">← Back to Website</a>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/admin/login.blade.php ENDPATH**/ ?>