<?php $__env->startSection('title', 'Services'); ?>
<?php $__env->startSection('heading', 'Manage Services'); ?>

<?php $__env->startSection('content'); ?>
<div class="panel">
    <div class="panel-head">
        <form method="GET" action="<?php echo e(route('admin.services.index')); ?>" style="display:flex;gap:8px;">
            <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search services..." style="padding:7px 12px;border:1px solid var(--line);border-radius:8px;">
            <button type="submit" class="btn sm outline">Search</button>
        </form>
        <a href="<?php echo e(route('admin.services.create')); ?>" class="btn sm">+ Add Service</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Title</th>
                <th>Slug</th>
                <th>Featured</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($svc->sort_order); ?></td>
                    <td><strong><?php echo e($svc->title); ?></strong></td>
                    <td><code><?php echo e($svc->slug); ?></code></td>
                    <td><?php echo $svc->is_featured ? '<span class="badge blue">Featured</span>' : '<span class="badge gray">Standard</span>'; ?></td>
                    <td><?php echo $svc->is_active ? '<span class="badge green">Active</span>' : '<span class="badge gray">Inactive</span>'; ?></td>
                    <td style="display:flex;gap:6px;">
                        <a href="<?php echo e(route('admin.services.show', $svc)); ?>" class="btn sm outline">View</a>
                        <a href="<?php echo e(route('admin.services.edit', $svc)); ?>" class="btn sm">Edit</a>
                        <form action="<?php echo e(route('admin.services.destroy', $svc)); ?>" method="POST" onsubmit="return confirm('Delete this service?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn sm danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--muted)">No services found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top:16px;"><?php echo e($services->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/admin/services/index.blade.php ENDPATH**/ ?>