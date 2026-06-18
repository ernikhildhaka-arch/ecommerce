@extends('frontend.layouts.app')
@section('title', 'Terms of Service — Abhinandan')

@push('styles')
<style>
    .terms-container {
        max-width: 850px;
        margin: 40px auto 60px;
        padding: 0 24px;
    }
    .terms-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .terms-header h1 {
        font-family: var(--serif);
        font-size: 38px;
        color: var(--green);
        margin-bottom: 8px;
    }
    .terms-header p {
        font-size: 14px;
        color: var(--muted);
    }
    .terms-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 48px 40px;
        box-shadow: var(--shadow);
    }
    .terms-section {
        margin-bottom: 32px;
    }
    .terms-section:last-child {
        margin-bottom: 0;
    }
    .terms-section h2 {
        font-family: var(--serif);
        font-size: 20px;
        color: var(--green);
        margin-bottom: 14px;
    }
    .terms-section p {
        font-size: 14.5px;
        color: var(--text);
        line-height: 1.7;
        margin-bottom: 14px;
    }
    .terms-section ul {
        margin-left: 20px;
        margin-bottom: 16px;
        font-size: 14.5px;
        line-height: 1.7;
        color: var(--text);
    }
    .terms-section li {
        margin-bottom: 8px;
    }
</style>
@endpush

@section('content')
<div class="terms-container">
    <div class="terms-header">
        <h1>Terms of Service</h1>
        <p>Last Updated: June 10, 2026</p>
    </div>

    <div class="terms-card">
        <div class="terms-section">
            <h2>1. Acceptance of Terms</h2>
            <p>
                By accessing, browsing, or using this website (Abhinandan), you acknowledge that you have read, understood, and agree to be bound by these Terms of Service. These terms constitute a legally binding agreement between you and Abhinandan. If you do not agree to these terms, please discontinue using this site immediately.
            </p>
        </div>

        <div class="terms-section">
            <h2>2. User Accounts and Account Security</h2>
            <p>
                To place orders, you may be required to register and create an account. You are solely responsible for maintaining the confidentiality of your account credentials (username and password) and for all activities that occur under your account.
            </p>
            <p>
                You agree to notify us immediately of any unauthorized use of your account or security breaches. We will not be liable for any losses caused by unauthorized access to your account.
            </p>
        </div>

        <div class="terms-section">
            <h2>3. Purchases, Prices, and Payments</h2>
            <p>
                All prices listed on the website are in Indian Rupees (INR) and are subject to change without notice. We make every effort to display product details and prices accurately, but errors may occasionally occur. In the event of a pricing error, we reserve the right to cancel any orders placed for the affected items.
            </p>
            <p>
                By placing an order, you warrant that all information provided is accurate and that you are authorized to use the chosen payment method. Transactions are secured and processed using verified third-party gateways.
            </p>
        </div>

        <div class="terms-section">
            <h2>4. Shipping, Delivery, and Cancellations</h2>
            <p>
                We deliver to addresses within defined regions. Delivery timelines provided are estimates and are not guaranteed. We are not responsible for delays caused by factors outside our control, such as weather conditions, transit delays, or logisitcal issues.
            </p>
            <p>
                Orders can only be cancelled before they are dispatched. Fresh and perishable items (fruits, vegetables, oils) are subject to quality inspection and cannot be returned unless they are damaged or incorrect upon arrival.
            </p>
        </div>

        <div class="terms-section">
            <h2>5. Intellectual Property Rights</h2>
            <p>
                All content on this website, including text, graphics, logos, images, icons, and software, is the property of Abhinandan or its content suppliers and is protected by copyright, trademark, and other intellectual property laws. You may not copy, reproduce, modify, distribute, or display any content from this site without our prior written consent.
            </p>
        </div>

        <div class="terms-section">
            <h2>6. Limitation of Liability</h2>
            <p>
                To the maximum extent permitted by law, Abhinandan shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues, whether incurred directly or indirectly, arising from your use or inability to use our website or services.
            </p>
        </div>

        <div class="terms-section">
            <h2>7. Governing Law and Disputes</h2>
            <p>
                These Terms of Service and any separate agreements shall be governed by and construed in accordance with the laws of India. Any disputes arising under or in connection with these terms shall be subject to the exclusive jurisdiction of the courts located in Bengaluru, Karnataka.
            </p>
        </div>

        <div class="terms-section">
            <h2>8. Changes to Terms of Service</h2>
            <p>
                We reserve the right, at our sole discretion, to update, change, or replace any part of these Terms of Service by posting updates and changes to our website. It is your responsibility to check our website periodically for changes. Your continued use of or access to our website following the posting of any changes constitutes acceptance of those changes.
            </p>
        </div>
    </div>
</div>
@endsection
