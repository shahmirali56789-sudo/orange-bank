
<?php $__env->startSection('title', 'Cards'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero" style="min-height:70vh;">
    <div class="hero-container" style="text-align:center;">
        <div style="grid-column:1/-1;">
            <div class="hero-badge" data-aos="fade-down"><i class="fas fa-credit-card"></i> Premium Cards</div>
            <h1 data-aos="fade-up">Cards designed for your <span class="gradient-text">lifestyle</span></h1>
            <p style="margin:0 auto;" data-aos="fade-up" data-aos-delay="100">From virtual to metal — find your perfect card.</p>
        </div>
    </div>
</section>

<section class="features">
    <div class="section-container">
        <div class="section-head">
            <div class="eyebrow" data-aos="fade-up">Choose Your Card</div>
            <h2 data-aos="fade-up" data-aos-delay="100">Three tiers. <span class="gradient-text">Zero compromises.</span></h2>
        </div>

        <div class="pricing-grid">
            <div class="pricing-card" data-aos="fade-up">
                <h3>Standard</h3>
                <p style="color:var(--muted);">Perfect for everyday use</p>
                <div class="price">$0<span>/mo</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Free virtual card</li>
                    <li><i class="fas fa-check"></i> Instant transfers</li>
                    <li><i class="fas fa-check"></i> 1% cashback</li>
                    <li><i class="fas fa-check"></i> Mobile app access</li>
                </ul>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-outline">Get Started</a>
            </div>

            <div class="pricing-card featured" data-aos="fade-up" data-aos-delay="100">
                <div class="pricing-badge">Most Popular</div>
                <h3>Premium</h3>
                <p style="opacity:0.9;">For power users</p>
                <div class="price">$15<span>/mo</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Physical + virtual cards</li>
                    <li><i class="fas fa-check"></i> 3% cashback</li>
                    <li><i class="fas fa-check"></i> Travel insurance</li>
                    <li><i class="fas fa-check"></i> Airport lounge access</li>
                    <li><i class="fas fa-check"></i> Priority support</li>
                </ul>
                <a href="<?php echo e(route('register')); ?>" class="btn" style="background:white;color:var(--orange);">Go Premium</a>
            </div>

            <div class="pricing-card" data-aos="fade-up" data-aos-delay="200">
                <h3>Metal Elite</h3>
                <p style="color:var(--muted);">Luxury banking</p>
                <div class="price">$50<span>/mo</span></div>
                <ul>
                    <li><i class="fas fa-check"></i> Metal card</li>
                    <li><i class="fas fa-check"></i> 5% cashback</li>
                    <li><i class="fas fa-check"></i> Concierge service</li>
                    <li><i class="fas fa-check"></i> Unlimited lounges</li>
                    <li><i class="fas fa-check"></i> Investment access</li>
                </ul>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-outline">Apply Now</a>
            </div>
        </div>
    </div>
</section>

<div class="cta">
    <h2 data-aos="zoom-in">Get your card today</h2>
    <p data-aos="zoom-in" data-aos-delay="100">Free delivery worldwide. No annual fees.</p>
    <a href="<?php echo e(route('register')); ?>" class="btn" data-aos="zoom-in" data-aos-delay="200">Order Now <i class="fas fa-arrow-right"></i></a>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/public/cards.blade.php ENDPATH**/ ?>