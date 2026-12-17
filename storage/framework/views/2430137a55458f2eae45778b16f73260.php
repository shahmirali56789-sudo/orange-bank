
<?php $__env->startSection('title', 'Pay Bill'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel" style="max-width:600px;">
    <h3><i class="fas fa-bolt" style="color:var(--orange);"></i> Pay Utility Bill</h3>
    <form method="POST" action="<?php echo e(route('customer.bills.store')); ?>">
        <?php echo csrf_field(); ?>
        <div style="margin-bottom:16px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Bill Type</label>
            <select name="bill_type" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" required>
                <option value="electricity">⚡ Electricity Bill</option>
                <option value="gas">🔥 Gas Bill</option>
                <option value="water">💧 Water Bill</option>
                <option value="internet">🌐 Internet Bill</option>
                <option value="phone">📱 Phone Bill</option>
            </select>
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Consumer / Account Number</label>
            <input type="text" name="consumer_number" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" placeholder="e.g. 1400-1234-5678" required>
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Amount ($)</label>
            <input type="number" name="amount" step="0.01" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" required>
            <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color:red;font-size:12px;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">Pay Bill Now</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/bills/create.blade.php ENDPATH**/ ?>