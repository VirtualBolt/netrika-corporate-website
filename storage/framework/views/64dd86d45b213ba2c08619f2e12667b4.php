<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('heading', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="stats-grid">
    <div class="stat-card">
        <span>Total Services</span>
        <b><?php echo e($servicesCount); ?></b>
    </div>
    <div class="stat-card">
        <span>Unread Messages</span>
        <b><?php echo e($unreadCount); ?></b>
    </div>
    <div class="stat-card">
        <span>Total Contact Inquiries</span>
        <b><?php echo e($messagesCount); ?></b>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h2>Latest Contact Submissions</h2>
        <a href="<?php echo e(route('admin.messages.index')); ?>" class="btn sm outline">View All</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Subject / Service</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $latestMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($msg->name); ?></strong></td>
                    <td><?php echo e($msg->email); ?></td>
                    <td><?php echo e($msg->subject); ?></td>
                    <td>
                        <?php if($msg->is_read): ?>
                            <span class="badge gray">Read</span>
                        <?php else: ?>
                            <span class="badge blue">Unread</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($msg->created_at?->format('d M Y')); ?></td>
                    <td><a href="<?php echo e(route('admin.messages.show', $msg)); ?>" class="btn sm outline">View</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--muted)">No contact messages yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>