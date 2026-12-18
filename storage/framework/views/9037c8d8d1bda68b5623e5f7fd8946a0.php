<?php $__env->startSection('title', 'Messages'); ?>
<?php $__env->startSection('heading', 'Contact Submissions'); ?>

<?php $__env->startSection('content'); ?>
<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Received</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($msg->name); ?></strong></td>
                    <td><?php echo e($msg->email); ?></td>
                    <td><?php echo e($msg->phone ?? '—'); ?></td>
                    <td><?php echo e($msg->subject); ?></td>
                    <td><?php echo $msg->is_read ? '<span class="badge gray">Read</span>' : '<span class="badge blue">Unread</span>'; ?></td>
                    <td><?php echo e($msg->created_at?->format('d M Y, H:i')); ?></td>
                    <td style="display:flex;gap:6px;">
                        <a href="<?php echo e(route('admin.messages.show', $msg)); ?>" class="btn sm outline">View</a>
                        <form action="<?php echo e(route('admin.messages.destroy', $msg)); ?>" method="POST" onsubmit="return confirm('Delete this message?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn sm danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" style="text-align:center;color:var(--muted)">No contact submissions yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top:16px;"><?php echo e($messages->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/admin/messages/index.blade.php ENDPATH**/ ?>