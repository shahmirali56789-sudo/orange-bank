
<?php $__env->startSection('content'); ?>
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3>Withdrawal History</h3>
        <a href="<?php echo e(route('customer.withdrawals.create')); ?>" class="btn btn-primary" style="padding:10px 20px;">Request Withdrawal</a>
    </div>
    <?php if($withdrawals->count() > 0): ?>
        <table>
            <thead><tr><th>Ref</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $withdrawals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><code><?php echo e($w->reference); ?></code></td>
                        <td>$<?php echo e(number_format($w->amount, 2)); ?></td>
                        <td><?php echo e(ucfirst($w->method)); ?></td>
                        <td><span class="badge badge-<?php echo e($w->status == 'approved' ? 'green' : ($w->status == 'rejected' ? 'yellow' : 'blue')); ?>"><?php echo e(ucfirst($w->status)); ?></span></td>
                        <td><?php echo e($w->created_at->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?> <p style="text-align:center;color:var(--muted);">No withdrawals yet.</p> <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/withdrawals/index.blade.php ENDPATH**/ ?>