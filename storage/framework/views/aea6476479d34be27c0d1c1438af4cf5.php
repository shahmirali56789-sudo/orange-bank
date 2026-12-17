
<?php $__env->startSection('title', 'Profile Settings'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px;">

    <!-- Profile Update Section -->
    <div class="panel">
        <h3><i class="fas fa-user-edit" style="color:var(--orange);"></i> Update Profile</h3>
        <form method="POST" action="<?php echo e(route('customer.profile.update')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Full Name</label>
                <input type="text" value="<?php echo e(auth()->user()->full_name); ?>" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;background:#f8f9fa;" readonly>
                <small style="color:var(--muted);">Name change karne ke liye admin se contact karein.</small>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Email</label>
                <input type="email" value="<?php echo e(auth()->user()->email); ?>" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;background:#f8f9fa;" readonly>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Phone Number</label>
                <input type="text" name="phone" value="<?php echo e(auth()->user()->phone); ?>" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;" required>
            </div>
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Address</label>
                <textarea name="address" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;" required><?php echo e(auth()->user()->address); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">Update Profile</button>
        </form>
    </div>

    <!-- Security / PIN Section -->
    <div class="panel">
        <h3><i class="fas fa-shield-alt" style="color:var(--orange);"></i> Security Settings</h3>
        
        <div style="background:#fffaf5; border:1px solid var(--orange); padding:16px; border-radius:10px; margin-bottom:20px;">
            <h4 style="margin-bottom:8px; font-size:15px;">🔒 Transaction PIN</h4>
            <p style="font-size:13px; color:var(--muted); margin-bottom:12px;">
                Apna 4-digit PIN set karein. Ye PIN aapke transfers aur withdrawals ko secure karega.
            </p>
            <form method="POST" action="<?php echo e(route('customer.profile.pin')); ?>">
                <?php echo csrf_field(); ?>
                <div style="display:flex; gap:10px;">
                    <input type="password" name="transaction_pin" maxlength="4" placeholder="Enter 4-digit PIN" 
                           class="form-control" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:8px;" required>
                    <button type="submit" class="btn btn-primary" style="padding:10px 20px;">Set PIN</button>
                </div>
            </form>
        </div>

        <div style="background:#f8f9fa; padding:16px; border-radius:10px;">
            <h4 style="margin-bottom:8px; font-size:15px;">📋 Account Info</h4>
            <div style="font-size:13px; color:var(--muted); line-height:1.8;">
                <div><strong>Customer ID:</strong> <?php echo e(auth()->user()->customer_id); ?></div>
                <div><strong>Account Number:</strong> <?php echo e(auth()->user()->primaryAccount->account_number ?? 'N/A'); ?></div>
                <div><strong>Account Status:</strong> 
                    <span class="badge badge-<?php echo e(auth()->user()->primaryAccount->status == 'active' ? 'green' : 'yellow'); ?>">
                        <?php echo e(ucfirst(auth()->user()->primaryAccount->status ?? 'pending')); ?>

                    </span>
                </div>
                <div><strong>Member Since:</strong> <?php echo e(auth()->user()->created_at->format('M d, Y')); ?></div>
            </div>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/profile/index.blade.php ENDPATH**/ ?>