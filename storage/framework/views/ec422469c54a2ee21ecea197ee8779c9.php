
<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<!-- ROW 1: Balance + 3D Card -->
<div style="display:grid; grid-template-columns: 1.5fr 1fr; gap:24px; margin-bottom:24px;">
    
    <!-- Balance Card -->
    <div class="balance-card">
        <div class="lbl">Available Balance</div>
        <div class="amt">$ <?php echo e(number_format($account->available_balance ?? 0, 2)); ?></div>
        <div class="row">
            <div><div class="k">Account Number</div><div class="v"><?php echo e($account->account_number ?? '—'); ?></div></div>
            <div><div class="k">Account Type</div><div class="v"><?php echo e($account->type->name ?? 'Savings'); ?></div></div>
            <div><div class="k">Status</div><div class="v" style="text-transform:capitalize;"><?php echo e($account->status ?? 'pending'); ?></div></div>
        </div>
    </div>

    <!-- 3D Virtual Card -->
    <div class="card-3d-wrap" id="cardWrap">
        <div class="virtual-card" id="virtualCard">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div class="card-chip"></div>
                <div class="card-brand">VISA</div>
            </div>
            <div class="card-number">•••• •••• •••• <?php echo e(substr($account->account_number ?? '0000', -4)); ?></div>
            <div class="card-bottom">
                <div>
                    <div class="card-label">Card Holder</div>
                    <div class="card-val"><?php echo e($user->full_name); ?></div>
                </div>
                <div style="text-align:right;">
                    <div class="card-label">Expires</div>
                    <div class="card-val">12/29</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ROW 2: Quick Stats -->
<div class="cards-grid">
    <div class="card-box">
        <div class="lbl">Total Deposits</div>
        <div class="val">$ <?php echo e(number_format($account->total_deposits ?? 0, 2)); ?></div>
        <div class="tag"><i class="fas fa-arrow-up"></i> All time</div>
    </div>
    <div class="card-box">
        <div class="lbl">Total Withdrawals</div>
        <div class="val">$ <?php echo e(number_format($account->total_withdrawals ?? 0, 2)); ?></div>
        <div class="tag" style="color:#ef4444;"><i class="fas fa-arrow-down"></i> All time</div>
    </div>
    <div class="card-box">
        <div class="lbl">Total Transfers</div>
        <div class="val">$ <?php echo e(number_format($account->total_transfers ?? 0, 2)); ?></div>
        <div class="tag"><i class="fas fa-exchange-alt"></i> All time</div>
    </div>
</div>

<!-- ROW 3: Chart + Notifications -->
<div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px; margin-bottom:24px;">
    
    <!-- Chart Panel -->
    <div class="panel">
        <h3><i class="fas fa-chart-line" style="color:var(--orange-1);"></i> Income vs Expenses (Last 6 Months)</h3>
        <div style="height: 300px;">
            <canvas id="financeChart"></canvas>
        </div>
    </div>

    <!-- Notifications Panel -->
    <div class="panel">
        <h3><i class="fas fa-bell" style="color:var(--orange-1);"></i> Notifications</h3>
        <div class="notif-item">
            <div class="notif-icon"><i class="fas fa-check"></i></div>
            <div>
                <div class="notif-text">Account Created Successfully</div>
                <div class="notif-time">Just now</div>
            </div>
        </div>
        <div class="notif-item">
            <div class="notif-icon"><i class="fas fa-shield-alt"></i></div>
            <div>
                <div class="notif-text">Your account is pending verification</div>
                <div class="notif-time">2 mins ago</div>
            </div>
        </div>
        <div class="notif-item">
            <div class="notif-icon"><i class="fas fa-gift"></i></div>
            <div>
                <div class="notif-text">Welcome to Orange Bank! 🍊</div>
                <div class="notif-time">2 mins ago</div>
            </div>
        </div>
    </div>
</div>

<!-- ROW 4: Recent Transactions -->
<div class="panel">
    <h3><i class="fas fa-history" style="color:var(--orange-1);"></i> Recent Transactions</h3>
    <?php if(count($transactions) > 0): ?>
        <table>
            <thead>
                <tr><th>Reference</th><th>Type</th><th>Description</th><th>Amount</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><code><?php echo e($t->reference); ?></code></td>
                        <td><span class="badge badge-blue"><?php echo e(str_replace('_',' ', $t->type)); ?></span></td>
                        <td><?php echo e($t->description); ?></td>
                        <td class="<?php echo e(in_array($t->type, ['deposit','transfer_in']) ? 'amt-in' : 'amt-out'); ?>">
                            <?php echo e(in_array($t->type, ['deposit','transfer_in']) ? '+' : '-'); ?> $<?php echo e(number_format($t->amount, 2)); ?>

                        </td>
                        <td><?php echo e($t->created_at->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align:center;padding:40px;color:var(--muted);">
            <i class="fas fa-receipt" style="font-size:40px;color:var(--orange-3);margin-bottom:12px;"></i>
            <p>No transactions yet. Your activity will show up here.</p>
        </div>
    <?php endif; ?>
</div>

<!-- JAVASCRIPT FOR CHART & 3D TILT -->
<script>
    // 1. Chart.js Initialization
    const ctx = document.getElementById('financeChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months, 15, 512) ?>,
            datasets: [
                {
                    label: 'Income',
                    data: <?php echo json_encode($income, 15, 512) ?>,
                    borderColor: '#FF7900',
                    backgroundColor: 'rgba(255, 121, 0, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3
                },
                {
                    label: 'Expense',
                    data: <?php echo json_encode($expense, 15, 512) ?>,
                    borderColor: '#171717',
                    backgroundColor: 'rgba(23, 23, 23, 0.05)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. 3D Card Tilt Effect
    const cardWrap = document.getElementById('cardWrap');
    const card = document.getElementById('virtualCard');

    if(cardWrap && card) {
        cardWrap.addEventListener('mousemove', (e) => {
            const rect = cardWrap.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / centerY) * -15; // Max 15 deg tilt
            const rotateY = ((x - centerX) / centerX) * 15;

            card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        cardWrap.addEventListener('mouseleave', () => {
            card.style.transform = `rotateX(0) rotateY(0)`;
        });
    }
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/dashboard.blade.php ENDPATH**/ ?>