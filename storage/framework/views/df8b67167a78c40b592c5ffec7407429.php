
<?php $__env->startSection('content'); ?>
<div class="panel" style="max-width:600px;">
    <h3>Request Deposit</h3>
    <form method="POST" action="<?php echo e(route('customer.deposits.store')); ?>">
        <?php echo csrf_field(); ?>
        <div style="margin-bottom:16px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Amount ($)</label>
            <input type="number" name="amount" step="0.01" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" required>
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Method</label>
            <select name="method" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
                <option value="bank_transfer">Bank Transfer</option>
                <option value="cash">Cash</option>
                <option value="card">Card</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">Submit Request</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/deposits/create.blade.php ENDPATH**/ ?>