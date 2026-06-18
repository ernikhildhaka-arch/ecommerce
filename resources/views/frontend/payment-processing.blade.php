<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pay Securely — Abhinandan</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Fraunces:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --green:  #1e4d2b;
            --gold:   #c9a84c;
            --bg:     #f5f7f4;
            --white:  #ffffff;
            --text:   #1a2e1f;
            --muted:  #6b7a70;
            --border: #dce8de;
            --radius: 16px;
            --font:   'DM Sans', sans-serif;
        }
        body {
            font-family: var(--font);
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--text);
        }

        /* ── Main Card ── */
        .pay-card {
            background: var(--white);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(30,77,43,0.13);
            width: 100%;
            max-width: 460px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        /* ── Header ── */
        .pay-header {
            background: linear-gradient(135deg, #1a3d24 0%, #2e7d46 100%);
            padding: 28px 32px 24px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .pay-logo {
            width: 48px; height: 48px;
            border-radius: 12px;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }
        .pay-header-text h2 {
            font-family: 'Fraunces', serif;
            font-size: 18px; font-weight: 600;
            color: #fff; line-height: 1.2;
        }
        .pay-header-text p {
            font-size: 12px; color: rgba(255,255,255,0.65);
            margin-top: 2px;
        }
        .pay-secure-badge {
            margin-left: auto;
            display: flex; align-items: center; gap: 5px;
            background: rgba(255,255,255,0.12);
            border-radius: 20px; padding: 5px 12px;
            font-size: 11px; font-weight: 600; color: rgba(255,255,255,0.85);
        }

        /* ── Body ── */
        .pay-body { padding: 28px 32px; }

        /* Order Summary */
        .order-summary {
            background: #f8faf7;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 24px;
        }
        .order-summary h4 {
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .08em;
            color: var(--muted); margin-bottom: 14px;
        }
        .summary-row {
            display: flex; justify-content: space-between;
            font-size: 13px; font-weight: 500; color: var(--muted);
            margin-bottom: 8px;
        }
        .summary-row span:last-child { color: var(--text); font-weight: 600; }
        .summary-total {
            border-top: 1px solid var(--border);
            margin-top: 12px; padding-top: 12px;
            display: flex; justify-content: space-between;
            font-size: 16px; font-weight: 700; color: var(--text);
        }
        .summary-total .amount { color: var(--green); font-size: 18px; }

        /* Payment methods */
        .pay-methods {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 10px; margin-bottom: 24px;
        }
        .pay-method {
            border: 2px solid var(--border);
            border-radius: 12px; padding: 14px 12px;
            display: flex; flex-direction: column;
            align-items: center; gap: 6px;
            cursor: pointer; transition: all .2s;
            background: var(--white);
            font-size: 12px; font-weight: 600; color: var(--muted);
        }
        .pay-method i { font-size: 22px; color: var(--muted); transition: color .2s; }
        .pay-method:hover, .pay-method.active {
            border-color: var(--green);
            background: #f0f9f2;
            color: var(--green);
        }
        .pay-method:hover i, .pay-method.active i { color: var(--green); }

        /* Main Pay Button */
        .pay-btn {
            width: 100%; padding: 15px;
            background: var(--green);
            color: #fff; border: none; border-radius: 14px;
            font-size: 15px; font-weight: 700;
            cursor: pointer; transition: background .2s, transform .15s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            font-family: var(--font);
        }
        .pay-btn:hover { background: #2e7d46; }
        .pay-btn:active { transform: scale(0.98); }
        .pay-btn:disabled {
            background: #9ab8a2; cursor: not-allowed; transform: none;
        }
        .pay-btn.cod-btn { background: var(--gold); color: #1a2e1f; }
        .pay-btn.cod-btn:hover { background: #b8922e; }

        /* COD info */
        .cod-info {
            display: none;
            background: #fff9ec;
            border: 1px solid #f0d98a;
            border-radius: 12px; padding: 14px 16px;
            font-size: 13px; color: #7a5800;
            margin-bottom: 16px; line-height: 1.6;
        }
        .cod-info.show { display: flex; gap: 10px; align-items: flex-start; }
        .cod-info i { font-size: 18px; flex-shrink: 0; margin-top: 1px; }

        /* Spinner overlay */
        .pay-spinner {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.45); z-index: 9999;
            align-items: center; justify-content: center;
            flex-direction: column; gap: 14px;
        }
        .pay-spinner.show { display: flex; }
        .spinner-ring {
            width: 52px; height: 52px;
            border: 4px solid rgba(255,255,255,0.2);
            border-top-color: #fff; border-radius: 50%;
            animation: spin .8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner-text { color: #fff; font-size: 14px; font-weight: 600; }

        /* Footer note */
        .pay-note {
            text-align: center; margin-top: 20px;
            font-size: 12px; color: var(--muted);
            display: flex; align-items: center; justify-content: center; gap: 5px;
        }
    </style>
</head>
<body>

    {{-- Spinner overlay --}}
    <div class="pay-spinner" id="paySpinner">
        <div class="spinner-ring"></div>
        <span class="spinner-text">Processing your payment…</span>
    </div>

    <div class="pay-card">

        {{-- Header --}}
        <div class="pay-header">
            <div class="pay-logo">🌿</div>
            <div class="pay-header-text">
                <h2>Abhinandan Checkout</h2>
                <p>Order {{ $order->order_number }}</p>
            </div>
            <div class="pay-secure-badge">
                <i class="ti ti-lock"></i> Secure
            </div>
        </div>

        {{-- Body --}}
        <div class="pay-body">

            {{-- Order Summary --}}
            <div class="order-summary">
                <h4>Order Summary</h4>
                <div class="summary-row">
                    <span>Order Reference</span>
                    <span>{{ $order->order_number }}</span>
                </div>
                <div class="summary-row">
                    <span>Customer</span>
                    <span>{{ auth()->user()->name }}</span>
                </div>
                <div class="summary-row">
                    <span>Payment Status</span>
                    <span>{{ ucfirst($order->payment_status) }}</span>
                </div>
                <div class="summary-total">
                    <span>Total Amount</span>
                    <span class="amount">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            {{-- Payment Method Selector --}}
            <p style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:12px;">Select Payment Method</p>
            <div class="pay-methods">
                <div class="pay-method active" id="methodRazorpay" onclick="selectMethod('razorpay')">
                    <input type="radio" name="pay_radio" value="razorpay" checked style="display: none;">
                    <i class="ti ti-credit-card"></i>
                    <span>Card / UPI / Net Banking</span>
                </div>
                <div class="pay-method" id="methodCod" onclick="selectMethod('cod')">
                    <input type="radio" name="pay_radio" value="cod" style="display: none;">
                    <i class="ti ti-cash"></i>
                    <span>Cash on Delivery</span>
                </div>
            </div>

            {{-- COD Info --}}
            <div class="cod-info" id="codInfo">
                <i class="ti ti-info-circle"></i>
                <span>Your order is already placed. Please keep exact change ready at the time of delivery. COD charges may apply.</span>
            </div>

            {{-- Hidden Order form for Razorpay callback --}}
            <form action="{{ route('checkout.razorpay_verify', ['order_number' => $order->order_number]) }}" method="POST" id="order-form" style="display: none;">
                @csrf
                <input type="hidden" name="payment_method" id="payment_method" value="">
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" value="">
                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id" value="{{ $order->order_number }}">
                <input type="hidden" name="razorpay_signature" id="razorpay_signature" value="test_signature">
            </form>

            {{-- Pay Button --}}
            <button class="pay-btn" id="payBtn" onclick="handlePay()">
                <i class="ti ti-credit-card"></i>
                Pay ₹{{ number_format($order->total_amount, 2) }} Securely
            </button>

        </div>
    </div>

    {{-- Security footer --}}
    <p class="pay-note">
        <i class="ti ti-shield-check" style="color:var(--green);font-size:15px;"></i>
        256-bit SSL encryption &nbsp;·&nbsp; Powered by Razorpay
    </p>

<script>
    const ORDER_NUMBER   = '{{ $order->order_number }}';
    const ORDER_AMOUNT   = {{ (int) round($order->total_amount * 100) }}; // paise
    const VERIFY_URL     = '{{ route("checkout.razorpay_verify", ["order_number" => $order->order_number]) }}';
    const SUCCESS_URL    = '{{ route("checkout.success", ["order_number" => $order->order_number]) }}';
    const RAZORPAY_KEY   = '{{ config("services.razorpay.key_id", "rzp_test_placeholder") }}';
    const CSRF           = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const USER_NAME      = '{{ addslashes(auth()->user()->name) }}';
    const USER_EMAIL     = '{{ addslashes(auth()->user()->email) }}';

    let selectedMethod = 'razorpay';

    function selectMethod(method) {
        selectedMethod = method;
        document.getElementById('methodRazorpay').classList.toggle('active', method === 'razorpay');
        document.getElementById('methodCod').classList.toggle('active', method === 'cod');
        document.getElementById('codInfo').classList.toggle('show', method === 'cod');

        // Toggle radio check
        document.querySelector('input[value="razorpay"]').checked = (method === 'razorpay');
        document.querySelector('input[value="cod"]').checked = (method === 'cod');

        const btn = document.getElementById('payBtn');
        if (method === 'cod') {
            btn.className = 'pay-btn cod-btn';
            btn.innerHTML = '<i class="ti ti-check"></i> Confirm Order (COD)';
        } else {
            btn.className = 'pay-btn';
            btn.innerHTML = '<i class="ti ti-credit-card"></i> Pay ₹{{ number_format($order->total_amount, 2) }} Securely';
        }
    }

    function handlePay() {
        if (selectedMethod === 'cod') {
            // COD — order already placed, just redirect to success
            showSpinner();
            setTimeout(() => { window.location.href = SUCCESS_URL; }, 1200);
            return;
        }

        // Razorpay checkout
        const options = {
            key:          RAZORPAY_KEY,
            amount:       ORDER_AMOUNT,
            currency:     'INR',
            name:         'Abhinandan Chai & Spices',
            description:  'Order ' + ORDER_NUMBER,
            image:        '',
            // NOTE: In production, create a Razorpay Order via API and pass order_id here
            // order_id: '{{ $order->razorpay_order_id ?? "" }}',
            prefill: {
                name:  USER_NAME,
                email: USER_EMAIL,
                contact: '{{ auth()->user()->phone ?? "" }}'
            },
            theme: { color: '#1e4d2b' },
            modal: {
                ondismiss: function() {
                    hideSpinner();
                }
            },
            handler: function(response) {
                showSpinner();
                document.getElementById('payment_method').value = 'razorpay';
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                if (response.razorpay_signature) {
                    document.getElementById('razorpay_signature').value = response.razorpay_signature;
                }
                if (response.razorpay_order_id) {
                    document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                }
                document.getElementById('order-form').submit();
            }
        };

        const rzp = new Razorpay(options);
        rzp.on('payment.failed', function(resp) {
            hideSpinner();
            alert('Payment failed: ' + resp.error.description + '. Please try again.');
        });
        rzp.open();
    }

    function showSpinner() {
        document.getElementById('paySpinner').classList.add('show');
        document.getElementById('payBtn').disabled = true;
    }
    function hideSpinner() {
        document.getElementById('paySpinner').classList.remove('show');
        document.getElementById('payBtn').disabled = false;
    }

    // Auto-select based on original payment method (order already placed)
    @if($order->payment_status === 'paid')
        // Already paid (e.g. re-visit) — just show success
        setTimeout(() => { window.location.href = SUCCESS_URL; }, 800);
    @endif
</script>

</body>
</html>
