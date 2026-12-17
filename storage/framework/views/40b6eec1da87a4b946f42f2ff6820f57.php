<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orange Bank - 2FA Login</title>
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
        <div class="col-md-5">
            <div class="card">
                <div class="card-header bg-warning text-dark text-center py-3">
                    <h4 class="mb-0">🔐 Two-Factor Authentication</h4>
                </div>
                <div class="card-body p-4">
                    <p class="text-center text-muted">Apne Authenticator app se 6-digit OTP darj karein.</p>
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger py-2"><?php echo e($errors->first()); ?></div>
                    <?php endif; ?>
                    <form action="<?php echo e(route('2fa.login.verify')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <input type="text" name="otp" class="form-control form-control-lg text-center" maxlength="6" pattern="[0-9]{6}" placeholder="000000" autocomplete="one-time-code" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-orange w-100 fw-bold py-2">Verify & Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="<?php echo e(route('login')); ?>" class="text-decoration-none small">← Login page par wapas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/auth/2fa/login.blade.php ENDPATH**/ ?>