
<?php $__env->startSection('title', 'Send Money'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel" style="max-width:600px;">
    <h3><i class="fas fa-paper-plane" style="color:var(--orange-1);"></i> Send Money</h3>
    <form method="POST" action="<?php echo e(route('customer.transfers.store')); ?>">
        <?php echo csrf_field(); ?>
        <div style="margin-bottom:16px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Receiver Account Number (14 digits)</label>
            <input type="text" name="receiver_account" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;" maxlength="14" required>
            <?php $__errorArgs = ['receiver_account'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color:red;font-size:12px;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div style="margin-bottom:16px;">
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
        <div style="margin-bottom:20px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;">Purpose (Optional)</label>
            <input type="text" name="purpose" class="form-control" style="width:100%;padding:12px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;">Send Money</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/transfers/create.blade.php ENDPATH**/ ?>