@extends('layouts.public')
@section('title', 'Contact Us')

@section('content')

<section class="hero" style="min-height:50vh;">
    <div class="hero-container" style="text-align:center;">
        <div style="grid-column:1/-1;">
            <div class="hero-badge" data-aos="fade-down"><i class="fas fa-envelope"></i> Get in Touch</div>
            <h1 data-aos="fade-up">We're here to <span class="gradient-text">help you</span></h1>
            <p style="margin:0 auto;" data-aos="fade-up" data-aos-delay="100">Questions? Our team responds within 24 hours.</p>
        </div>
    </div>
</section>

<div class="contact-wrap">

    <!-- Left: Info -->
    <div class="contact-info-card" data-aos="fade-right">
        <h3>Let's talk</h3>
        <p>Whether you have a question about features, pricing, or anything else, our team is ready to answer.</p>

        <div class="contact-info-item">
            <div class="ic"><i class="fas fa-map-marker-alt"></i></div>
            <div>
                <strong>Visit Us</strong>
                <div style="opacity:0.9;font-size:14px;">123 Finance Street, Karachi, Pakistan</div>
            </div>
        </div>
        <div class="contact-info-item">
            <div class="ic"><i class="fas fa-phone"></i></div>
            <div>
                <strong>Call Us</strong>
                <div style="opacity:0.9;font-size:14px;">+92 300 1234567</div>
            </div>
        </div>
        <div class="contact-info-item">
            <div class="ic"><i class="fas fa-envelope"></i></div>
            <div>
                <strong>Email Us</strong>
                <div style="opacity:0.9;font-size:14px;">support@orangebank.com</div>
            </div>
        </div>
        <div class="contact-info-item">
            <div class="ic"><i class="fas fa-clock"></i></div>
            <div>
                <strong>Support Hours</strong>
                <div style="opacity:0.9;font-size:14px;">24/7 Customer Support</div>
            </div>
        </div>
    </div>

    <!-- Right: Form -->
    <div class="contact-form-card" data-aos="fade-left">
        <h3>Send us a message</h3>

        @if(session('success'))
            <div class="form-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}">
            @csrf
            <div class="form-group">
                <label>Your Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="How can we help?" required>
                @error('subject') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea name="message" rows="6" placeholder="Tell us more..." required>{{ old('message') }}</textarea>
                @error('message') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;padding:16px;">
                <i class="fas fa-paper-plane"></i> Send Message
            </button>
        </form>
    </div>

</div>

@endsection