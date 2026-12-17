<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $__env->yieldContent('title','Dashboard'); ?> — Orange Bank</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?php echo e(asset('css/orange.css')); ?>">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="dash-wrap">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo"><span class="dot"></span> Orange Bank</div>
        <ul class="menu">
            <li><a href="<?php echo e(route('dashboard')); ?>" class="active"><span class="ic"><i class="fas fa-th-large"></i></span> Dashboard</a></li>
            <li><a href="<?php echo e(route('customer.transfers.index')); ?>"><span class="ic"><i class="fas fa-paper-plane"></i></span> Transfers</a></li>
            <li><a href="<?php echo e(route('customer.deposits.index')); ?>"><span class="ic"><i class="fas fa-arrow-down"></i></span> Deposits</a></li>
            <li><a href="<?php echo e(route('customer.withdrawals.index')); ?>"><span class="ic"><i class="fas fa-arrow-up"></i></span> Withdrawals</a></li>
           <li><a href="<?php echo e(route('customer.cards.index')); ?>"><span class="ic"><i class="fas fa-credit-card"></i></span> My Cards</a></li>
           <li><a href="<?php echo e(route('customer.bills.index')); ?>"><span class="ic"><i class="fas fa-file-invoice"></i></span> Bill Pay</a></li>
           <li><a href="<?php echo e(route('customer.savings.index')); ?>"><span class="ic"><i class="fas fa-piggy-bank"></i></span> Savings</a></li>
           <li><a href="<?php echo e(route('customer.statements.index')); ?>"><span class="ic"><i class="fas fa-file-alt"></i></span> Statements</a></li>
            <li><a href="<?php echo e(route('customer.profile.index')); ?>"><span class="ic"><i class="fas fa-user"></i></span> Profile</a></li>
            <li><a href="<?php echo e(route('2fa.enable')); ?>"><span class="ic"><i class="fas fa-shield-alt"></i></span> Security (2FA)</a></li>
            <li><a href="<?php echo e(route('customer.kyc.index')); ?>"><span class="ic"><i class="fas fa-id-card"></i></span> KYC Verification</a></li>
                  <li>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="all:unset;cursor:pointer;display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;width:100%;color:#ef4444;font-weight:500;">
                        <span class="ic"><i class="fas fa-sign-out-alt"></i></span> Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <div class="sub">Welcome back, <?php echo e(auth()->user()->full_name); ?> · <?php echo e(auth()->user()->customer_id); ?></div>
            </div>
            <div class="avatar"><?php echo e(strtoupper(substr(auth()->user()->full_name, 0, 1))); ?></div>
        </div>

        <?php if(session('success')): ?>
            <div style="background:#d1fae5;color:#065f46;padding:14px 20px;border-radius:12px;margin-bottom:20px;">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>