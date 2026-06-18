@extends('frontend.layouts.app')
@section('title', 'Privacy Policy — Abhinandan')

@push('styles')
<style>
    .policy-container {
        max-width: 850px;
        margin: 40px auto 60px;
        padding: 0 24px;
    }
    .policy-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .policy-header h1 {
        font-family: var(--serif);
        font-size: 38px;
        color: var(--green);
        margin-bottom: 8px;
    }
    .policy-header p {
        font-size: 14px;
        color: var(--muted);
    }
    .policy-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 48px 40px;
        box-shadow: var(--shadow);
    }
    .policy-section {
        margin-bottom: 32px;
    }
    .policy-section:last-child {
        margin-bottom: 0;
    }
    .policy-section h2 {
        font-family: var(--serif);
        font-size: 20px;
        color: var(--green);
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .policy-section p {
        font-size: 14.5px;
        color: var(--text);
        line-height: 1.7;
        margin-bottom: 14px;
    }
    .policy-section ul {
        margin-left: 20px;
        margin-bottom: 16px;
        font-size: 14.5px;
        line-height: 1.7;
        color: var(--text);
    }
    .policy-section li {
        margin-bottom: 8px;
    }
</style>
@endpush

@section('content')
<div class="policy-container">
    <div class="policy-header">
        <h1>Privacy Policy</h1>
        <p>Last Updated: June 10, 2026</p>
    </div>

    <div class="policy-card">
        <div class="policy-section">
            <h2>1. Introduction</h2>
            <p>
                Welcome to Abhinandan ("we", "our", or "us"). We are committed to protecting your personal information and your right to privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website and shop on our e-commerce platform.
            </p>
            <p>
                By accessing or using our services, you consent to the practices described in this Privacy Policy. If you do not agree with the terms outlined here, please do not use our services.
            </p>
        </div>

        <div class="policy-section">
            <h2>2. Information We Collect</h2>
            <p>We collect personal information that you voluntarily provide to us when you register, place an order, or contact us. This includes:</p>
            <ul>
                <li><strong>Personal Identifiers:</strong> Name, email address, telephone number, billing address, and shipping address.</li>
                <li><strong>Payment Details:</strong> Transaction details and secure tokens processed via our secure payment gateway provider (Razorpay). We do not store raw credit card numbers on our servers.</li>
                <li><strong>Account Credentials:</strong> Passwords and security details used for account creation and authentication.</li>
                <li><strong>Usage Data:</strong> Device info, IP address, operating system, and browsing habits recorded via analytical cookies.</li>
            </ul>
        </div>

        <div class="policy-section">
            <h2>3. How We Use Your Information</h2>
            <p>We use the information we collect to operate, manage, and optimize our store. Specifically, for:</p>
            <ul>
                <li>Processing and fulfilling your orders (including invoicing, shipping, and payment processing).</li>
                <li>Managing your customer account and communicating purchase confirmations or status updates.</li>
                <li>Sending updates, promotional offers, and marketing communications (where permitted).</li>
                <li>Responding to support tickets, enquiries, and general contact form queries.</li>
                <li>Detecting, preventing, and addressing fraud, security threats, or technical issues.</li>
            </ul>
        </div>

        <div class="policy-section">
            <h2>4. Data Security</h2>
            <p>
                We implement robust technical and organizational security measures designed to protect the security of any personal information we process. All data transfers are encrypted via Secure Socket Layer (SSL) protocols, and user authentication passwords are secure-hashed using standard industry practices.
            </p>
            <p>
                However, please remember that no transmission of data over the internet can be guaranteed to be 100% secure. Although we do our best to protect your personal info, transmission of data is at your own risk.
            </p>
        </div>

        <div class="policy-section">
            <h2>5. Cookies and Trackers</h2>
            <p>
                We use cookies and similar tracking technologies to access or store information. These assist us in maintaining your session, storing your shopping cart contents, and identifying user preferences to provide a personalized browsing experience. You can choose to disable cookies in your browser settings, though doing so may limit your ability to use certain features on our site.
            </p>
        </div>

        <div class="policy-section">
            <h2>6. Third-Party Sharing</h2>
            <p>
                We do not sell, trade, or otherwise transfer your personally identifiable information to outside parties except to trusted partners who assist us in operating our website, conducting our business, or shipping products to you (e.g. delivery services and payment aggregators), as long as those parties agree to keep this information confidential.
            </p>
        </div>

        <div class="policy-section">
            <h2>7. Contact Us</h2>
            <p>
                If you have any questions, comments, or concerns regarding this Privacy Policy or our data handling practices, please contact us at:
            </p>
            <p>
                <strong>Email:</strong> privacy@abhinandan.com<br>
                <strong>Address:</strong> 102, Green Avenue, Sector 5, HSR Layout, Bengaluru, Karnataka - 560102
            </p>
        </div>
    </div>
</div>
@endsection
