<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $__env->yieldContent('title', 'Home'); ?> — Orange Bank | Next-Gen Digital Banking</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?php echo e(asset('css/public.css')); ?>">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-container">
        <a href="/" class="logo"><span class="logo-dot"></span> Orange Bank</a>
        <ul class="nav-links">
            <li><a href="/">Home</a></li>
            <li><a href="<?php echo e(route('features')); ?>">Features</a></li>
<li><a href="<?php echo e(route('cards-page')); ?>">Cards</a></li>
<li><a href="<?php echo e(route('security')); ?>">Security</a></li>
<li><a href="<?php echo e(route('contact')); ?>">Contact</a></li>
        </ul>
        <div class="nav-buttons">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-primary">Dashboard</a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Open Account</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<?php echo $__env->yieldContent('content'); ?>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-col">
            <div class="logo" style="color:white;"><span class="logo-dot"></span> Orange Bank</div>
            <p>Premium digital banking reimagined. Secure, elegant, and built for the future.</p>
        </div>
        <div class="footer-col">
            <h4>Banking</h4>
            <ul><li><a href="#">Personal</a></li><li><a href="#">Business</a></li><li><a href="#">Cards</a></li></ul>
        </div>
        <div class="footer-col">
            <h4>Company</h4>
            <ul><li><a href="#">About Us</a></li><li><a href="#">Careers</a></li><li><a href="#">Press</a></li></ul>
        </div>
        <div class="footer-col">
            <h4>Support</h4>
            <ul><li><a href="#">Help Center</a></li><li><a href="#">Contact</a></li><li><a href="#">Security</a></li></ul>
        </div>
    </div>
    <div class="footer-bottom">
        © 2024 Orange Bank. All rights reserved. | Demo Project.
    </div>
</footer>

<script src="<?php echo e(asset('js/public.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/layouts/public.blade.php ENDPATH**/ ?>