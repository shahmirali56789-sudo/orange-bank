
<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>

<!-- ===================== HERO SECTION ===================== -->
<section class="hero" style="min-height:100vh;">
    <div class="hero-container">
        <div class="hero-content" data-aos="fade-right">
            <div class="hero-badge"><i class="fas fa-bolt"></i> Next-Gen Digital Banking</div>
            <h1>Banking that moves <span class="gradient-text">as fast</span> as you do.</h1>
            <p>Experience premium digital banking with world-class security, instant transfers, and intelligent insights. Your money, elevated.</p>
            <div class="hero-buttons">
                <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Open Free Account <i class="fas fa-arrow-right"></i></a>
                <a href="#features" class="btn btn-outline">Learn More</a>
            </div>
            <div style="display:flex;gap:30px;margin-top:40px;">
                <div>
                    <div style="font-size:28px;font-weight:900;color:var(--orange);">2.4M+</div>
                    <div style="font-size:13px;color:var(--muted);">Happy Users</div>
                </div>
                <div>
                    <div style="font-size:28px;font-weight:900;color:var(--orange);">$8B+</div>
                    <div style="font-size:13px;color:var(--muted);">Processed</div>
                </div>
                <div>
                    <div style="font-size:28px;font-weight:900;color:var(--orange);">4.9★</div>
                    <div style="font-size:13px;color:var(--muted);">App Rating</div>
                </div>
            </div>
        </div>

        <div class="hero-card-stage" id="cardStage" data-aos="fade-left">
            <div class="hero-card" id="heroCard">
                <div class="chip"></div>
                <div class="number">4821 •••• •••• 3092</div>
                <div class="bottom">
                    <div><div class="label">Cardholder</div><div class="val">ORANGE MEMBER</div></div>
                    <div><div class="label">Expires</div><div class="val">12/29</div></div>
                </div>
                <div class="brand">VISA</div>
            </div>
            <div class="float-card c1">
                <div style="font-size:12px;color:var(--muted);">Transfer Sent</div>
                <div style="font-size:20px;font-weight:800;margin-top:4px;">$2,450.00</div>
                <div style="font-size:12px;color:#10b981;margin-top:4px;"><i class="fas fa-check-circle"></i> Completed</div>
            </div>
            <div class="float-card c2">
                <div style="font-size:12px;color:var(--muted);">Balance</div>
                <div style="font-size:20px;font-weight:800;margin-top:4px;color:var(--orange);">$24,890</div>
                <div style="font-size:12px;color:#10b981;margin-top:4px;"><i class="fas fa-arrow-up"></i> +12.4%</div>
            </div>
        </div>
    </div>
    <div class="scroll-indicator"><i class="fas fa-chevron-down"></i></div>
</section>

<!-- ===================== TRUSTED BY ===================== -->
<section style="background:white;padding:60px 24px;text-align:center;">
    <p style="color:var(--muted);font-size:13px;text-transform:uppercase;letter-spacing:3px;font-weight:600;margin-bottom:30px;" data-aos="fade-up">Trusted by leading companies worldwide</p>
    <div style="display:flex;justify-content:center;align-items:center;gap:60px;flex-wrap:wrap;max-width:1200px;margin:0 auto;opacity:0.6;" data-aos="fade-up" data-aos-delay="100">
        <div style="font-size:24px;font-weight:900;">🏢 TechCorp</div>
        <div style="font-size:24px;font-weight:900;">🌐 GlobalBank</div>
        <div style="font-size:24px;font-weight:900;">💼 FinanceHub</div>
        <div style="font-size:24px;font-weight:900;">🚀 StartupXYZ</div>
        <div style="font-size:24px;font-weight:900;">🎯 InnovateCo</div>
    </div>
</section>

<!-- ===================== FEATURES ===================== -->
<section class="features" id="features">
    <div class="section-container">
        <div class="section-head">
            <div class="eyebrow" data-aos="fade-up">Powerful Features</div>
            <h2 data-aos="fade-up" data-aos-delay="100">Everything you need to <span class="gradient-text">master your money</span></h2>
            <p data-aos="fade-up" data-aos-delay="200">From everyday banking to advanced financial tools — we've built a complete ecosystem.</p>
        </div>

        <div class="features-grid">
            <div class="premium-card" data-aos="fade-up">
                <div class="icon"><i class="fas fa-bolt"></i></div>
                <h3>Instant Transfers</h3>
                <p>Send money globally in seconds with industry-leading security and zero hidden fees.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fas fa-chart-line"></i></div>
                <h3>Smart Analytics</h3>
                <p>AI-powered insights that help you understand and optimize your spending habits.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fas fa-credit-card"></i></div>
                <h3>Premium Cards</h3>
                <p>Virtual and physical cards with cashback, travel perks, and contactless payments.</p>
            </div>
            <div class="premium-card" data-aos="fade-up">
                <div class="icon"><i class="fas fa-piggy-bank"></i></div>
                <h3>Savings Goals</h3>
                <p>Set goals, track progress with beautiful animations, and reach your dreams faster.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="100">
                <div class="icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Bank-Grade Security</h3>
                <p>256-bit encryption, biometric auth, and 24/7 fraud monitoring protect every transaction.</p>
            </div>
            <div class="premium-card" data-aos="fade-up" data-aos-delay="200">
                <div class="icon"><i class="fas fa-headset"></i></div>
                <h3>24/7 Support</h3>
                <p>Expert human support whenever you need it, plus an intelligent AI assistant.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== BIG NUMBERS ===================== -->
<div class="big-numbers" style="background:linear-gradient(135deg, var(--dark), #2a2a2a);border-radius:30px;margin:40px 24px;max-width:1200px;margin-left:auto;margin-right:auto;">
    <div class="big-number-item" data-aos="zoom-in">
        <div class="num">2.4M+</div>
        <div class="lbl" style="color:rgba(255,255,255,0.7);">Happy Customers</div>
    </div>
    <div class="big-number-item" data-aos="zoom-in" data-aos-delay="100">
        <div class="num">$8B+</div>
        <div class="lbl" style="color:rgba(255,255,255,0.7);">Transactions</div>
    </div>
    <div class="big-number-item" data-aos="zoom-in" data-aos-delay="200">
        <div class="num">180+</div>
        <div class="lbl" style="color:rgba(255,255,255,0.7);">Countries</div>
    </div>
    <div class="big-number-item" data-aos="zoom-in" data-aos-delay="300">
        <div class="num">99.9%</div>
        <div class="lbl" style="color:rgba(255,255,255,0.7);">Uptime</div>
    </div>
</div>

<!-- ===================== HOW IT WORKS ===================== -->
<section style="padding:100px 24px;background:white;">
    <div class="section-container">
        <div class="section-head">
            <div class="eyebrow" data-aos="fade-up">How It Works</div>
            <h2 data-aos="fade-up" data-aos-delay="100">Get started in <span class="gradient-text">3 simple steps</span></h2>
            <p data-aos="fade-up" data-aos-delay="200">Open your account in under 5 minutes.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:40px;max-width:1200px;margin:0 auto;">
            <div style="text-align:center;" data-aos="fade-up">
                <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--orange),var(--orange-light));color:white;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:900;margin:0 auto 24px;box-shadow:0 20px 40px rgba(255,121,0,0.3);">1</div>
                <h3 style="font-size:22px;font-weight:800;margin-bottom:12px;">Sign Up</h3>
                <p style="color:var(--muted);line-height:1.7;">Create your free account with just your email and basic details.</p>
            </div>
            <div style="text-align:center;" data-aos="fade-up" data-aos-delay="100">
                <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--orange),var(--orange-light));color:white;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:900;margin:0 auto 24px;box-shadow:0 20px 40px rgba(255,121,0,0.3);">2</div>
                <h3 style="font-size:22px;font-weight:800;margin-bottom:12px;">Verify Identity</h3>
                <p style="color:var(--muted);line-height:1.7;">Quick KYC verification to secure your account and unlock features.</p>
            </div>
            <div style="text-align:center;" data-aos="fade-up" data-aos-delay="200">
                <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--orange),var(--orange-light));color:white;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:900;margin:0 auto 24px;box-shadow:0 20px 40px rgba(255,121,0,0.3);">3</div>
                <h3 style="font-size:22px;font-weight:800;margin-bottom:12px;">Start Banking</h3>
                <p style="color:var(--muted);line-height:1.7;">Deposit, transfer, save, and pay bills — all from one beautiful dashboard.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CARD SHOWCASE ===================== -->
<section style="padding:100px 24px;background:linear-gradient(135deg, #FFF5EB, #FFE8D1);">
    <div style="max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">
        <div data-aos="fade-right">
            <div class="eyebrow" style="display:inline-block;padding:8px 20px;background:rgba(255,121,0,0.1);color:var(--orange);border-radius:50px;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin-bottom:20px;">Premium Cards</div>
            <h2 style="font-size:48px;font-weight:900;line-height:1.15;margin-bottom:20px;">Cards that match your <span class="gradient-text">lifestyle</span></h2>
            <p style="color:var(--muted);font-size:18px;line-height:1.7;margin-bottom:30px;">From virtual cards for online shopping to premium metal cards for travel — we have it all. Generate instant virtual cards, freeze them anytime, and enjoy cashback on every purchase.</p>
            <ul style="list-style:none;margin-bottom:30px;">
                <li style="padding:10px 0;display:flex;align-items:center;gap:12px;"><i class="fas fa-check-circle" style="color:var(--orange);font-size:20px;"></i> Instant virtual card generation</li>
                <li style="padding:10px 0;display:flex;align-items:center;gap:12px;"><i class="fas fa-check-circle" style="color:var(--orange);font-size:20px;"></i> Up to 5% cashback rewards</li>
                <li style="padding:10px 0;display:flex;align-items:center;gap:12px;"><i class="fas fa-check-circle" style="color:var(--orange);font-size:20px;"></i> Freeze/unfreeze in one tap</li>
                <li style="padding:10px 0;display:flex;align-items:center;gap:12px;"><i class="fas fa-check-circle" style="color:var(--orange);font-size:20px;"></i> Zero annual fees</li>
            </ul>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Get Your Card <i class="fas fa-arrow-right"></i></a>
        </div>
        <div data-aos="fade-left" style="display:flex;justify-content:center;">
            <div style="width:380px;height:240px;background:linear-gradient(135deg,#171717,#2a2a2a);border-radius:20px;padding:28px;color:white;position:relative;box-shadow:0 30px 60px rgba(0,0,0,0.3);">
                <div style="width:45px;height:32px;background:linear-gradient(135deg,#f4d03f,#c9a227);border-radius:6px;"></div>
                <div style="font-family:'Courier New',monospace;font-size:22px;letter-spacing:3px;margin-top:30px;">4821 •••• •••• 3092</div>
                <div style="display:flex;justify-content:space-between;margin-top:25px;">
                    <div><div style="font-size:10px;opacity:0.7;text-transform:uppercase;">Cardholder</div><div style="font-size:14px;font-weight:700;text-transform:uppercase;">ORANGE MEMBER</div></div>
                    <div style="text-align:right;"><div style="font-size:10px;opacity:0.7;text-transform:uppercase;">Expires</div><div style="font-size:14px;font-weight:700;">12/29</div></div>
                </div>
                <div style="position:absolute;bottom:25px;right:28px;font-size:24px;font-weight:900;font-style:italic;">VISA</div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="testimonial-section">
    <div class="section-head" style="color:white;">
        <div class="eyebrow" style="background:rgba(255,121,0,0.2);" data-aos="fade-up">Testimonials</div>
        <h2 data-aos="fade-up" data-aos-delay="100">Loved by <span class="gradient-text">millions</span></h2>
        <p data-aos="fade-up" data-aos-delay="200" style="color:rgba(255,255,255,0.7);">Don't just take our word for it.</p>
    </div>
    <div class="testimonial-grid">
        <div class="testimonial-card" data-aos="fade-up">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">"Orange Bank completely changed how I manage money. The analytics are insane and transfers are instant!"</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">S</div>
                <div>
                    <div class="testimonial-name">Sarah Ahmed</div>
                    <div class="testimonial-role">Entrepreneur</div>
                </div>
            </div>
        </div>
        <div class="testimonial-card" data-aos="fade-up" data-aos-delay="100">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">"Best banking app I've ever used. The 3D card interface is beautiful and the security is top-notch."</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">A</div>
                <div>
                    <div class="testimonial-name">Ali Raza</div>
                    <div class="testimonial-role">Freelancer</div>
                </div>
            </div>
        </div>
        <div class="testimonial-card" data-aos="fade-up" data-aos-delay="200">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text">"The savings goals feature helped me buy my first car in just 8 months! Highly recommended."</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">M</div>
                <div>
                    <div class="testimonial-name">Maria Khan</div>
                    <div class="testimonial-role">Doctor</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== PRICING ===================== -->
<section style="padding:100px 24px;background:var(--bg);">
    <div class="section-container">
        <div class="section-head">
            <div class="eyebrow" data-aos="fade-up">Pricing</div>
            <h2 data-aos="fade-up" data-aos-delay="100">Choose your <span class="gradient-text">plan</span></h2>
            <p data-aos="fade-up" data-aos-delay="200">Simple, transparent pricing for everyone.</p>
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
                    <li><i class="fas fa-check"></i> Basic analytics</li>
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

<!-- ===================== FAQ ===================== -->
<section class="faq-section">
    <div class="section-head">
        <div class="eyebrow" data-aos="fade-up">FAQ</div>
        <h2 data-aos="fade-up" data-aos-delay="100">Frequently Asked <span class="gradient-text">Questions</span></h2>
    </div>
    <div class="faq-container">
        <div class="faq-item" data-aos="fade-up">
            <div class="faq-question">Is Orange Bank free to use? <i class="fas fa-chevron-down"></i></div>
            <div class="faq-answer">Yes! Opening a Standard account is completely free with no hidden charges. Premium plans are optional.</div>
        </div>
        <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
            <div class="faq-question">How fast are transfers? <i class="fas fa-chevron-down"></i></div>
            <div class="faq-answer">Domestic transfers are instant. International transfers take 1-2 business days with real-time tracking.</div>
        </div>
        <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
            <div class="faq-question">Is my money safe? <i class="fas fa-chevron-down"></i></div>
            <div class="faq-answer">Absolutely. We use 256-bit encryption, biometric auth, and are fully regulated by central banks.</div>
        </div>
        <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
            <div class="faq-question">Can I have multiple cards? <i class="fas fa-chevron-down"></i></div>
            <div class="faq-answer">Yes! You can create up to 2 cards per account — both physical and virtual options available.</div>
        </div>
        <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
            <div class="faq-question">What countries do you support? <i class="fas fa-chevron-down"></i></div>
            <div class="faq-answer">We operate in 180+ countries with multi-currency support and competitive exchange rates.</div>
        </div>
    </div>
</section>

<!-- ===================== FINAL CTA ===================== -->
<div class="cta">
    <h2 data-aos="zoom-in">Ready to upgrade your banking?</h2>
    <p data-aos="zoom-in" data-aos-delay="100">Join millions who trust Orange Bank with their financial future.</p>
    <a href="<?php echo e(route('register')); ?>" class="btn" data-aos="zoom-in" data-aos-delay="200">Get Started Free <i class="fas fa-arrow-right"></i></a>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // 3D Tilt Effect for Hero Card
    const stage = document.getElementById('cardStage');
    const card = document.getElementById('heroCard');

    if(stage && card) {
        stage.addEventListener('mousemove', (e) => {
            const rect = stage.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / centerY) * -20;
            const rotateY = ((x - centerX) / centerX) * 20;

            card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        stage.addEventListener('mouseleave', () => {
            card.style.transform = `rotateX(0) rotateY(0)`;
        });
    }

    // FAQ Toggle
    document.querySelectorAll('.faq-question').forEach(q => {
        q.addEventListener('click', () => {
            q.parentElement.classList.toggle('active');
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) target.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bank_website\orange-bank\resources\views/public/home.blade.php ENDPATH**/ ?>