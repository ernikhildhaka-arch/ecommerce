@extends('frontend.layouts.app')
@section('title', 'Contact Us — Abhinandan')

@push('styles')
<style>
    .contact-container {
        max-width: 1200px;
        margin: 40px auto 60px;
        padding: 0 24px;
    }
    .contact-header {
        text-align: center;
        margin-bottom: 48px;
    }
    .contact-header h1 {
        font-family: var(--serif);
        font-size: 38px;
        color: var(--green);
        margin-bottom: 12px;
    }
    .contact-header p {
        font-size: 16px;
        color: var(--muted);
        max-width: 600px;
        margin: 0 auto;
    }
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.3fr;
        gap: 40px;
        align-items: start;
    }
    .contact-info-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 40px 32px;
        box-shadow: var(--shadow);
    }
    .contact-info-card h3 {
        font-family: var(--serif);
        font-size: 24px;
        color: var(--green);
        margin-bottom: 24px;
    }
    .info-item {
        display: flex;
        gap: 16px;
        margin-bottom: 28px;
    }
    .info-item:last-child {
        margin-bottom: 0;
    }
    .info-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--green-light);
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .info-details h5 {
        font-size: 15px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 4px;
    }
    .info-details p {
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }
    .contact-form-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 40px 36px;
        box-shadow: var(--shadow);
    }
    .contact-form-card h3 {
        font-family: var(--serif);
        font-size: 24px;
        color: var(--green);
        margin-bottom: 24px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .form-group label {
        display: block;
        font-size: 13.5px;
        font-weight: 550;
        color: var(--text);
        margin-bottom: 8px;
    }
    .form-group input, .form-group textarea {
        width: 100%;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        padding: 12px 16px;
        font-family: inherit;
        font-size: 14px;
        color: var(--text);
        outline: none;
        background: var(--bg);
        transition: all .2s;
    }
    .form-group input:focus, .form-group textarea:focus {
        border-color: var(--green);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(30,77,43,0.08);
    }
    .error-text {
        color: #b02a37;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }
    .submit-btn {
        width: 100%;
        background: var(--green);
        color: #white;
        border: none;
        border-radius: 8px;
        padding: 14px 20px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all .2s;
        box-shadow: 0 4px 12px rgba(30,77,43,0.15);
    }
    .submit-btn:hover {
        background: var(--green-mid);
    }
    .submit-btn:active {
        transform: scale(0.98);
    }
    @media(max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="contact-container">
    <div class="contact-header">
        <h1>Get In Touch</h1>
        <p>Have any questions, feedback, or inquiries? We would love to hear from you. Send us a message or contact us directly.</p>
    </div>

    <div class="contact-grid">
        <!-- Contact Info Column -->
        <div class="contact-info-card">
            <h3>Contact Information</h3>
            <p style="font-size: 14px; color: var(--muted); margin-bottom: 32px; line-height: 1.6;">
                Reach out to us directly through any of our channels. Our support team is available to assist you.
            </p>

            <div class="info-item">
                <div class="info-icon">
                    <i class="ti ti-map-pin"></i>
                </div>
                <div class="info-details">
                    <h5>Our Head Office</h5>
                    <p>102, Green Avenue, Sector 5, HSR Layout, Bengaluru, Karnataka - 560102</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="ti ti-phone"></i>
                </div>
                <div class="info-details">
                    <h5>Call Us</h5>
                    <p>+91 98765 43210<br><span style="font-size: 12px; opacity: 0.8;">Mon - Sat, 9:00 AM to 6:00 PM</span></p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="ti ti-mail"></i>
                </div>
                <div class="info-details">
                    <h5>Email Support</h5>
                    <p>support@abhinandan.com<br><span style="font-size: 12px; opacity: 0.8;">Response within 24 hours</span></p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="ti ti-clock"></i>
                </div>
                <div class="info-details">
                    <h5>Store Operating Hours</h5>
                    <p>Open Daily: 7:00 AM - 10:00 PM</p>
                </div>
            </div>
        </div>

        <!-- Contact Form Column -->
        <div class="contact-form-card">
            <h3>Send a Message</h3>
            
            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" required placeholder="John Doe">
                        @error('name')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required placeholder="john@example.com">
                        @error('email')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required placeholder="How can we help you?">
                    @error('subject')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message">Your Message</label>
                    <textarea id="message" name="message" rows="6" required placeholder="Write your message here...">{{ old('message') }}</textarea>
                    @error('message')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="submit-btn" style="color: #fff;">
                    <i class="ti ti-send"></i> Submit Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
