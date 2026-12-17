
<?php $__env->startSection('title', 'Transfer History'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3><i class="fas fa-history" style="color:var(--orange-1);"></i> Transfer History</h3>
        <a href="<?php echo e(route('customer.transfers.create')); ?>" class="btn btn-primary" style="padding:10px 20px;">New Transfer</a>
    </div>
    <?php if($transfers->count() > 0): ?>
        <table>
            <thead><tr><th>Ref</th><th>Receiver Account</th><th>Amount</th><th>Purpose</th><th>Date</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $transfers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><code><?php echo e($t->reference); ?></code></td>
                        <td><?php echo e($t->receiverAccount->account_number); ?></td>
                        <td class="amt-out">- $<?php echo e(number_format($t->amount, 2)); ?></td>
                        <td><?php echo e($t->purpose); ?></td>
                        <td><?php echo e($t->created_at->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;color:var(--muted);padding:20px;">No transfers yet.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/transfers/index.blade.php ENDPATH**/ ?>