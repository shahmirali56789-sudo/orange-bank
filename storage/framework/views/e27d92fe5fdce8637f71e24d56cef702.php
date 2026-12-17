
<?php $__env->startSection('title', 'Savings Goals'); ?>
<?php $__env->startSection('content'); ?>

<!-- Create Goal Form -->
<div class="panel" style="margin-bottom:24px; max-width:600px;">
    <h3><i class="fas fa-bullseye" style="color:var(--orange);"></i> Create New Savings Goal</h3>
    <form method="POST" action="<?php echo e(route('customer.savings.store')); ?>">
        <?php echo csrf_field(); ?>
        <div style="display:grid; grid-template-columns: 2fr 1fr auto; gap:12px; align-items:end;">
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Goal Name</label>
                <input type="text" name="name" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;" placeholder="e.g. New Car" required>
            </div>
            <div>
                <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Target Amount ($)</label>
                <input type="number" name="target_amount" step="0.01" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;" placeholder="5000" required>
            </div>
            <button type="submit" class="btn btn-primary" style="padding:10px 20px; height:42px;">Create</button>
        </div>
    </form>
</div>

<!-- Goals Grid -->
<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:20px;">
    <?php $__empty_1 = true; $__currentLoopData = $goals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $goal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card-box" style="position:relative;">
            <?php if($goal->status == 'completed'): ?>
                <div style="position:absolute;top:10px;right:10px;background:#10b981;color:white;padding:4px 8px;border-radius:20px;font-size:11px;font-weight:bold;">COMPLETED 🎉</div>
            <?php endif; ?>
            
            <h4 style="margin-bottom:8px;"><?php echo e($goal->name); ?></h4>
            <div style="color:var(--muted);font-size:13px;margin-bottom:16px;">
                Target: <strong>$<?php echo e(number_format($goal->target_amount, 2)); ?></strong>
            </div>

            <!-- Progress Bar -->
            <div style="background:#f1f5f9;height:12px;border-radius:10px;overflow:hidden;margin-bottom:12px;">
                <div style="width:<?php echo e($goal->progress); ?>%;height:100%;background:linear-gradient(90deg, #FF7900, #FF9B35);transition:width 0.5s ease;"></div>
            </div>

            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:16px;">
                <span style="color:var(--orange);font-weight:700;">$<?php echo e(number_format($goal->current_amount, 2)); ?></span>
                <span style="color:var(--muted);"><?php echo e($goal->progress); ?>% Saved</span>
            </div>

            <?php if($goal->status != 'completed'): ?>
                <form method="POST" action="<?php echo e(route('customer.savings.add', $goal->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline" style="width:100%;padding:8px;font-size:13px;">
                        <i class="fas fa-plus"></i> Add $100 (Demo)
                    </button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="panel" style="grid-column: 1/-1; text-align:center; padding:40px;">
            <i class="fas fa-piggy-bank" style="font-size:40px;color:var(--orange-3);margin-bottom:12px;"></i>
            <p style="color:var(--muted);">No savings goals yet. Create one above!</p>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/savings/index.blade.php ENDPATH**/ ?>