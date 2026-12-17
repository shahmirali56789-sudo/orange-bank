
<?php $__env->startSection('title', 'Bill Payments'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3><i class="fas fa-file-invoice" style="color:var(--orange);"></i> Bill Payment History</h3>
        <a href="<?php echo e(route('customer.bills.create')); ?>" class="btn btn-primary" style="padding:10px 20px;">Pay New Bill</a>
    </div>
    <?php if($bills->count() > 0): ?>
        <table>
            <thead><tr><th>Date</th><th>Bill Type</th><th>Consumer No</th><th>Amount</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $bills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($bill->created_at->format('M d, Y')); ?></td>
                        <td><span class="badge badge-blue"><?php echo e(ucfirst(str_replace('_', ' ', $bill->description))); ?></span></td>
                        <td><?php echo e(explode('-', $bill->description)[2] ?? 'N/A'); ?></td>
                        <td class="amt-out">- $<?php echo e(number_format($bill->amount, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;color:var(--muted);padding:20px;">No bill payments yet.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/bills/index.blade.php ENDPATH**/ ?>