
<?php $__env->startSection('title', 'My Cards'); ?>
<?php $__env->startSection('content'); ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <h2 style="font-size:24px;font-weight:800;">💳 My Cards</h2>
    <form method="POST" action="<?php echo e(route('customer.cards.store')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Generate New Card</button>
    </form>
</div>

<?php if(session('success')): ?>
    <div style="background:#d1fae5;color:#065f46;padding:14px;border-radius:10px;margin-bottom:20px;">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div style="background:#fee2e2;color:#991b1b;padding:14px;border-radius:10px;margin-bottom:20px;">
        <?php echo e($errors->first()); ?>

    </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(360px,1fr));gap:30px;">
    <?php $__empty_1 = true; $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card-3d-container" style="perspective:1500px;height:220px;">
            <div class="card-inner" style="position:relative;width:100%;height:100%;transform-style:preserve-3d;transition:transform 0.6s;">
                
                <!-- FRONT -->
                <div style="position:absolute;inset:0;backface-visibility:hidden;border-radius:18px;padding:24px;color:white;
                            background:<?php echo e($card->is_frozen ? 'linear-gradient(135deg,#64748b,#94a3b8)' : 'linear-gradient(135deg,#FF7900,#FF9B35)'); ?>;
                            box-shadow:0 20px 50px rgba(255,121,0,0.35);">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <div style="width:42px;height:32px;background:linear-gradient(135deg,#f4d03f,#c9a227);border-radius:6px;"></div>
                        <div style="font-weight:900;font-style:italic;font-size:22px;"><?php echo e(strtoupper($card->network)); ?></div>
                    </div>
                    <div style="font-family:'Courier New',monospace;font-size:20px;letter-spacing:2px;margin-top:28px;">
                        <?php echo e($card->card_number_masked); ?>

                    </div>
                    <div style="display:flex;justify-content:space-between;margin-top:22px;font-size:12px;">
                        <div>
                            <div style="opacity:0.7;text-transform:uppercase;">Cardholder</div>
                            <div style="font-weight:700;margin-top:2px;"><?php echo e($card->cardholder_name); ?></div>
                        </div>
                        <div style="text-align:right;">
                            <div style="opacity:0.7;text-transform:uppercase;">Expires</div>
                            <div style="font-weight:700;margin-top:2px;"><?php echo e($card->expiry_month); ?>/<?php echo e($card->expiry_year); ?></div>
                        </div>
                    </div>
                    <?php if($card->is_frozen): ?>
                        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) rotate(-15deg);
                                    border:3px solid rgba(255,255,255,0.6);padding:6px 18px;border-radius:8px;
                                    font-weight:800;font-size:18px;letter-spacing:3px;">FROZEN ❄️</div>
                    <?php endif; ?>
                </div>

                <!-- BACK -->
                <div style="position:absolute;inset:0;backface-visibility:hidden;transform:rotateY(180deg);border-radius:18px;padding:20px;color:white;
                            background:linear-gradient(135deg,#171717,#2a2a2a);box-shadow:0 20px 50px rgba(0,0,0,0.4);">
                    <div style="height:40px;background:#000;margin:10px -20px;"></div>
                    <div style="background:white;color:#333;padding:8px 12px;border-radius:4px;font-family:monospace;text-align:right;margin-top:14px;">
                        ***
                    </div>
                    <div style="margin-top:14px;font-size:11px;opacity:0.8;">Daily Limit: $<?php echo e(number_format($card->daily_limit, 2)); ?></div>
                </div>
            </div>
        </div>

        <!-- Card Actions -->
        <div style="margin-top:-20px;display:flex;gap:10px;">
            <form method="POST" action="<?php echo e(route('customer.cards.freeze', $card->id)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn <?php echo e($card->is_frozen ? 'btn-primary' : 'btn-outline'); ?>" style="padding:8px 16px;font-size:13px;">
                    <?php echo e($card->is_frozen ? '🔓 Unfreeze' : '❄️ Freeze'); ?>

                </button>
            </form>
            <button class="btn btn-outline" onclick="this.closest('.card-3d-container').querySelector('.card-inner').style.transform='rotateY(180deg)'"
                    onmouseleave="this.closest('.card-3d-container').querySelector('.card-inner').style.transform='rotateY(0)'"
                    style="padding:8px 16px;font-size:13px;">
                🔄 Flip
            </button>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="panel" style="grid-column:1/-1;text-align:center;padding:60px;">
            <i class="fas fa-credit-card" style="font-size:60px;color:var(--orange-3);margin-bottom:16px;"></i>
            <h3 style="margin-bottom:8px;">No Cards Yet</h3>
            <p style="color:var(--muted);">Click "Generate New Card" to create your first virtual card!</p>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/cards/index.blade.php ENDPATH**/ ?>