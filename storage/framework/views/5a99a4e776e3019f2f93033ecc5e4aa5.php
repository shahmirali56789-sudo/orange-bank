<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orange Bank - 2FA Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 16px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .btn-orange { background: #ff8c00; color: #fff; border: none; }
        .btn-orange:hover { background: #e67e00; color: #fff; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark text-center py-3">
                    <h4 class="mb-0">🔒 2FA Enable Karein</h4>
                </div>
                <div class="card-body text-center p-4">
                    <p>Apne phone mein <strong>Google Authenticator</strong> ya <strong>Authy</strong> app se QR code scan karein.</p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?php echo e(urlencode($qrCodeUrl)); ?>" alt="QR Code" class="border p-2 mb-3 rounded">
                    <form action="<?php echo e(route('2fa.verify')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">6-digit OTP darj karein:</label>
                            <input type="text" name="otp" class="form-control text-center fs-3" maxlength="6" pattern="[0-9]{6}" placeholder="000 000" required autofocus>
                            <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-danger small"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <button type="submit" class="btn btn-orange w-100 fw-bold py-2">Verify & Enable 2FA</button>
                    </form>
                    <div class="mt-3">
                        <a href="<?php echo e(route('dashboard')); ?>" class="text-decoration-none small">← Baad mein karna hai</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/auth/2fa/enable.blade.php ENDPATH**/ ?>