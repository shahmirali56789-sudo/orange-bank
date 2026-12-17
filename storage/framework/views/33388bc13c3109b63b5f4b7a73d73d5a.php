<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orange Bank - KYC Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 16px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .btn-orange { background: #ff8c00; color: #fff; border: none; }
        .btn-orange:hover { background: #e67e00; color: #fff; }
        .status-badge { padding: 8px 16px; border-radius: 20px; font-weight: bold; }
        .bg-pending { background: #fff3cd; color: #856404; }
        .bg-approved { background: #d4edda; color: #155724; }
        .bg-rejected { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark text-center py-3">
                    <h4 class="mb-0"><i class="fas fa-id-card"></i> KYC Verification (Know Your Customer)</h4>
                </div>
                <div class="card-body p-4">
                    
                    
                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>

                    
                    <div class="text-center mb-4">
                        <p class="text-muted">Aapki KYC Status:</p>
                        <?php if($user->kyc_status == 'approved'): ?>
                            <span class="status-badge bg-approved">✅ Approved</span>
                            <p class="mt-2 text-success">Mubarak ho! Aapka account fully verified hai.</p>
                        <?php elseif($user->kyc_status == 'rejected'): ?>
                            <span class="status-badge bg-rejected">❌ Rejected</span>
                            <p class="mt-2 text-danger">Aapki documents reject ho gaye. Barah-e-karam dobara upload karein.</p>
                        <?php else: ?>
                            <span class="status-badge bg-pending">⏳ Pending</span>
                            <p class="mt-2 text-warning">Admin aapki documents verify kar raha hai.</p>
                        <?php endif; ?>
                    </div>

                    
                    <?php if($user->kyc_status !== 'approved'): ?>
                        <form action="<?php echo e(route('customer.kyc.store')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">CNIC Front (Samne wala hissa)</label>
                                <input type="file" name="cnic_front" class="form-control" required accept="image/*">
                                <?php $__errorArgs = ['cnic_front'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">CNIC Back (Peeche wala hissa)</label>
                                <input type="file" name="cnic_back" class="form-control" required accept="image/*">
                                <?php $__errorArgs = ['cnic_back'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <button type="submit" class="btn btn-orange w-100 fw-bold py-2">
                                <i class="fas fa-upload"></i> Submit KYC Documents
                            </button>
                        </form>
                    <?php endif; ?>

                    <div class="text-center mt-3">
                        <a href="<?php echo e(route('dashboard')); ?>" class="text-decoration-none small">← Dashboard par wapas jayein</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/customer/kyc.blade.php ENDPATH**/ ?>