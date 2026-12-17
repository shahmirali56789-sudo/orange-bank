
<?php $__env->startSection('title', 'Security'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero" style="min-height:70vh;">
    <div class="hero-container" style="text-align:center;">
        <div style="grid-column:1/-1;">
            <div class="hero-badge" data-aos="fade-down"><i class="fas fa-shield-alt"></i> Bank-Grade Security</div>
            <h1 data-aos="fade-up">Your money is <span class="gradient-text">safe with us</span></h1>
            <p style="margin:0 auto;" data-aos="fade-up" data-aos-delay="100">Military-grade encryption protects every penny.</p>
        </div>
    </div>
</section>

<section class="features">
    <div class="section-container">
        <div class="section-head">
            <div class="eyebrow" data-aos="fade-up">Security Layers</div>
            <h2 data-aos="fade-up" data-aos-delay="100">Multiple layers of <span class="gradient-text">protection</span></h2>
        </div>

        <div class="features-grid">
            <div class="premium-card" data-aos="fade-up">
                <div class="icon"><i class="fas fa-fingerprint"></i></div>
                <h3>Biometric Auth</h3>
                <p>Face ID and fingerprint login ensure only you can access your account.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fas fa-key"></i></div>
                <h3>Two-Factor Auth</h3>
                <p>Extra layer with SMS or authenticator app verification.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fas fa-user-shield"></i></div>
                <h3>AI Fraud Detection</h3>
                <p>Real-time monitoring detects suspicious activity instantly.</p>
            </div>
            <div class="premium-card" data-aos="fade-up">
                <div class="icon"><i class="fas fa-lock"></i></div>
                <h3>256-bit Encryption</h3>
                <p>All data encrypted with AES-256 in secure data centers.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fas fa-bell"></i></div>
                <h3>Instant Alerts</h3>
                <p>Get notified of every transaction via push or SMS.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fas fa-snowflake"></i></div>
                <h3>Card Freeze</h3>
                <p>Lost your card? Freeze it instantly from the app.</p>
            </div>
        </div>
    </div>
</section>

<div class="cta">
    <h2 data-aos="zoom-in">Bank with confidence</h2>
    <p data-aos="zoom-in" data-aos-delay="100">Your security is our top priority.</p>
    <a href="<?php echo e(route('register')); ?>" class="btn" data-aos="zoom-in" data-aos-delay="200">Open Secure Account <i class="fas fa-arrow-right"></i></a>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/public/security.blade.php ENDPATH**/ ?>