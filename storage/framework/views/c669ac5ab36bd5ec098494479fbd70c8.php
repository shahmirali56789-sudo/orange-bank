<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - KYC Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; }
        .cnic-img { width: 150px; height: 100px; object-fit: cover; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; }
        .cnic-img:hover { transform: scale(1.5); z-index: 10; position: relative; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🪪 Pending KYC Verifications</h2>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-secondary">← Wapas Dashboard</a>
    </div>

    <?php if(session('success')): ?> <div class="alert alert-success"><?php echo e(session('success')); ?></div> <?php endif; ?>
    <?php if(session('error')): ?> <div class="alert alert-danger"><?php echo e(session('error')); ?></div> <?php endif; ?>

    <?php if($users->count() > 0): ?>
        <div class="table-responsive bg-white p-3 rounded shadow-sm">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>CNIC Front</th>
                        <th>CNIC Back</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($user->full_name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td>
                                <?php if($user->cnic_front_image): ?>
                                    <img src="<?php echo e(asset('storage/' . $user->cnic_front_image)); ?>" class="cnic-img" alt="CNIC Front">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($user->cnic_back_image): ?>
                                    <img src="<?php echo e(asset('storage/' . $user->cnic_back_image)); ?>" class="cnic-img" alt="CNIC Back">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="<?php echo e(route('admin.kyc.approve', $user->id)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check"></i> Approve</button>
                                </form>
                                <form action="<?php echo e(route('admin.kyc.reject', $user->id)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-check-circle"></i> Koi pending KYC request nahi hai. Sab clear hai!
        </div>
    <?php endif; ?>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/admin/kyc.blade.php ENDPATH**/ ?>