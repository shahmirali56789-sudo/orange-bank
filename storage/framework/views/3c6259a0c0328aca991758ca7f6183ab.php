
<?php $__env->startSection('title', 'Statements'); ?>
<?php $__env->startSection('content'); ?>

<div class="panel" style="margin-bottom:24px;">
    <h3><i class="fas fa-filter" style="color:var(--orange);"></i> Filter Statements</h3>
    <form method="GET" action="<?php echo e(route('customer.statements.index')); ?>"
          style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;align-items:end;">
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Search</label>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Ref / Description"
                   style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Type</label>
            <select name="type" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
                <option value="">All Types</option>
                <option value="deposit" <?php if(request('type')=='deposit'): ?> selected <?php endif; ?>>Deposit</option>
                <option value="withdrawal" <?php if(request('type')=='withdrawal'): ?> selected <?php endif; ?>>Withdrawal</option>
                <option value="transfer_in" <?php if(request('type')=='transfer_in'): ?> selected <?php endif; ?>>Transfer In</option>
                <option value="transfer_out" <?php if(request('type')=='transfer_out'): ?> selected <?php endif; ?>>Transfer Out</option>
                <option value="bill_payment" <?php if(request('type')=='bill_payment'): ?> selected <?php endif; ?>>Bill Payment</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">From</label>
            <input type="date" name="from" value="<?php echo e(request('from')); ?>"
                   style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <div>
            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">To</label>
            <input type="date" name="to" value="<?php echo e(request('to')); ?>"
                   style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
        </div>
        <div style="grid-column:span 4;display:flex;gap:12px;margin-top:6px;">
            <button type="submit" class="btn btn-primary" style="padding:10px 24px;"><i class="fas fa-search"></i> Apply Filter</button>
            <a href="<?php echo e(route('customer.statements.index')); ?>" class="btn btn-outline" style="padding:10px 24px;">Reset</a>
            <button type="button" onclick="window.print()" class="btn btn-outline" style="padding:10px 24px;margin-left:auto;">
                <i class="fas fa-download"></i> Download / Print
            </button>
        </div>
    </form>
</div>

<!-- Summary -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:24px;">
    <div class="card-box">
        <div class="lbl">Total Money In</div>
        <div class="val" style="color:#10b981;">+ $<?php echo e(number_format($totalIn, 2)); ?></div>
    </div>
    <div class="card-box">
        <div class="lbl">Total Money Out</div>
        <div class="val" style="color:#ef4444;">- $<?php echo e(number_format($totalOut, 2)); ?></div>
    </div>
    <div class="card-box">
        <div class="lbl">Net Flow</div>
        <div class="val" style="color:var(--orange);">$<?php echo e(number_format($totalIn - $totalOut, 2)); ?></div>
    </div>
</div>

<!-- Table -->
<div class="panel">
    <h3><i class="fas fa-file-alt" style="color:var(--orange);"></i> Transaction Records (<?php echo e(count($transactions)); ?>)</h3>
    <?php if(count($transactions) > 0): ?>
        <table>
            <thead>
                <tr><th>Date</th><th>Reference</th><th>Type</th><th>Description</th><th>Amount</th><th>Balance After</th></tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($t->created_at->format('M d, Y H:i')); ?></td>
                        <td><code><?php echo e($t->reference); ?></code></td>
                        <td><span class="badge badge-blue"><?php echo e(str_replace('_',' ', $t->type)); ?></span></td>
                        <td><?php echo e($t->description); ?></td>
                        <td class="<?php echo e(in_array($t->type, ['deposit','transfer_in','interest']) ? 'amt-in' : 'amt-out'); ?>">
                            <?php echo e(in_array($t->type, ['deposit','transfer_in','interest']) ? '+' : '-'); ?> $<?php echo e(number_format($t->amount, 2)); ?>

                        </td>
                        <td>$<?php echo e(number_format($t->balance_after, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align:center;color:var(--muted);padding:30px;">No transactions match your filter.</p>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/statements/index.blade.php ENDPATH**/ ?>