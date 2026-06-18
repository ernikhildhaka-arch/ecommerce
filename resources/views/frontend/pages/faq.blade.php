@extends('frontend.layouts.app')
@section('title', 'Frequently Asked Questions — Abhinandan')

@push('styles')
<style>
    .faq-container {
        max-width: 900px;
        margin: 40px auto 60px;
        padding: 0 24px;
    }
    .faq-header {
        text-align: center;
        margin-bottom: 48px;
    }
    .faq-header h1 {
        font-family: var(--serif);
        font-size: 38px;
        color: var(--green);
        margin-bottom: 12px;
    }
    .faq-header p {
        font-size: 16px;
        color: var(--muted);
    }
    .faq-category-section {
        margin-bottom: 40px;
    }
    .faq-category-title {
        font-family: var(--serif);
        font-size: 22px;
        color: var(--green);
        margin-bottom: 16px;
        border-bottom: 2px solid var(--green-light);
        padding-bottom: 8px;
    }
    .faq-item {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        margin-bottom: 12px;
        overflow: hidden;
        transition: border-color .25s, box-shadow .25s;
    }
    .faq-item:hover {
        border-color: var(--green-mid);
        box-shadow: 0 4px 12px rgba(30,77,43,0.04);
    }
    .faq-question {
        padding: 18px 24px;
        font-size: 15px;
        font-weight: 600;
        color: var(--text);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        user-select: none;
    }
    .faq-question i {
        font-size: 18px;
        color: var(--muted);
        transition: transform .25s ease, color .25s;
    }
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height .3s cubic-bezier(0, 1, 0, 1);
        background: var(--bg);
    }
    .faq-answer-content {
        padding: 20px 24px;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.6;
        border-top: 1px solid var(--border);
    }
    .faq-item.active {
        border-color: var(--green);
    }
    .faq-item.active .faq-question {
        color: var(--green);
    }
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
        color: var(--green);
    }
    .faq-item.active .faq-answer {
        max-height: 1000px;
        transition: max-height .3s cubic-bezier(1, 0, 1, 0);
    }
</style>
@endpush

@section('content')
<div class="faq-container">
    <div class="faq-header">
        <h1>Frequently Asked Questions</h1>
        <p>Quick answers to common questions about shopping, delivery, accounts, and support.</p>
    </div>

    <!-- Category: General -->
    <div class="faq-category-section">
        <h3 class="faq-category-title">General Questions</h3>
        
        <div class="faq-item">
            <div class="faq-question">
                <span>What is Abhinandan?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Abhinandan is a premium online grocery and wellness store. We specialize in bringing you the freshest organic fruits, vegetables, pure seed oils, authentic spices, and select quality teas delivered straight to your doorstep.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Are your products 100% organic?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    We source directly from certified farms and trusted growers. While the majority of our fresh produce, oils, and spices are certified organic, any conventionally grown products are clearly labeled on their respective detail pages.
                </div>
            </div>
        </div>
    </div>

    <!-- Category: Ordering & Payments -->
    <div class="faq-category-section">
        <h3 class="faq-category-title">Ordering & Payments</h3>
        
        <div class="faq-item">
            <div class="faq-question">
                <span>How do I place an order?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Simply browse our catalog, add items to your cart, and proceed to checkout. You will need to create an account or sign in to complete your transaction, choose a delivery address, and select a payment method.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>What payment methods do you accept?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    We accept a wide variety of payment options, including major credit/debit cards, Net Banking, UPI (Google Pay, PhonePe, Paytm), and mobile wallets. Secure online payments are processed via Razorpay.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Can I apply coupon codes to my order?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Yes! During checkout, enter your valid coupon code in the discount field and click "Apply". The discount amount will be instantly deducted from your order total.
                </div>
            </div>
        </div>
    </div>

    <!-- Category: Shipping & Delivery -->
    <div class="faq-category-section">
        <h3 class="faq-category-title">Shipping & Delivery</h3>
        
        <div class="faq-item">
            <div class="faq-question">
                <span>What is the minimum order for free delivery?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    We offer free home delivery on all orders above ₹500. For orders below this threshold, a flat delivery fee of ₹40 is applied.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How long does delivery take?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Most grocery orders are delivered within 24 to 48 hours. Fresh produce and daily essentials are delivered in dedicated morning slots if ordered before 8:00 PM the previous evening.
                </div>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How can I track my delivery?</span>
                <i class="ti ti-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-content">
                    Once your order is shipped, you will receive an SMS and email notification with tracking details. You can also view current updates under the "My Orders" tab in your customer dashboard.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(function(item) {
            var question = item.querySelector('.faq-question');
            question.addEventListener('click', function() {
                var isActive = item.classList.contains('active');
                
                // Close all other items
                faqItems.forEach(function(otherItem) {
                    otherItem.classList.remove('active');
                });
                
                // Toggle clicked item
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });
    });
</script>
@endpush
