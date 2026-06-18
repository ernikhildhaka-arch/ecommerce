<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use App\Models\BillingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())
            ->with('items.product')
            ->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your basket is empty!');
        }

        $addresses = Address::where('user_id', Auth::id())->get();
        $codEnabled = \App\Models\Setting::where('key', 'cod_enabled')->value('value') !== '0';

        return view('frontend.checkout', compact('cart', 'addresses', 'codEnabled'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', strtoupper($request->code))
            ->where('status', true)
            ->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid or inactive coupon code.']);
        }

        if ($coupon->expiry_date && $coupon->expiry_date->isPast()) {
            return response()->json(['success' => false, 'message' => 'Coupon has expired.']);
        }

        // Check 1: Total usage limit
        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return response()->json(['success' => false, 'message' => 'This coupon has reached its usage limit.']);
        }

        // Check 2: Per-user usage limit
        if ($coupon->usage_per_user !== null) {
            $userUsageCount = Order::where('user_id', Auth::id())
                ->where('coupon_id', $coupon->id)
                ->count();
            if ($userUsageCount >= $coupon->usage_per_user) {
                return response()->json(['success' => false, 'message' => 'You have already used this coupon.']);
            }
        }

        return response()->json([
            'success'   => true,
            'message'   => 'Coupon applied!',
            'discount'  => $coupon->discount_amount,
            'coupon_id' => $coupon->id,
        ]);
    }

    public function place(Request $request)
    {
        $codEnabled = \App\Models\Setting::where('key', 'cod_enabled')->value('value') !== '0';
        $allowedMethods = ['razorpay'];
        if ($codEnabled) {
            $allowedMethods[] = 'cod';
        }

        $request->validate([
            'address_id'     => 'required|exists:addresses,id',
            'payment_method' => 'required|in:' . implode(',', $allowedMethods),
            'coupon_id'      => 'nullable|exists:coupons,id',
        ]);

        $cart = Cart::where('user_id', Auth::id())
            ->with('items.product')
            ->first();

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your basket is empty!');
        }

        $subtotal = $cart->items->sum(fn($i) => $i->price * $i->quantity);

        // Coupon discount
        $discount = 0;
        $couponId = null;
        if ($request->filled('coupon_id')) {
            $coupon = Coupon::find($request->coupon_id);
            if ($coupon && $coupon->status) {
                // Check 1: Total usage limit
                if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
                    return redirect()->back()->withErrors(['coupon' => 'This coupon has reached its usage limit.'])->withInput();
                }

                // Check 2: Per-user usage limit
                if ($coupon->usage_per_user !== null) {
                    $userUsageCount = Order::where('user_id', Auth::id())
                        ->where('coupon_id', $coupon->id)
                        ->count();
                    if ($userUsageCount >= $coupon->usage_per_user) {
                        return redirect()->back()->withErrors(['coupon' => 'You have already used this coupon.'])->withInput();
                    }
                }

                $discount = $coupon->discount_amount;
                $couponId = $coupon->id;
                
                // Increment coupon used_count
                $coupon->increment('used_count');
            }
        }

        $shipping    = $subtotal > 500 ? 0 : 50;
        $tax         = round($subtotal * 0.05, 2);
        $totalAmount = max(0, ($subtotal + $shipping + $tax) - $discount);

        // Create order
        $order = Order::create([
            'user_id'         => Auth::id(),
            'address_id'      => $request->address_id,
            'coupon_id'       => $couponId,
            'order_number'    => 'ORD-' . strtoupper(Str::random(10)),
            'subtotal'        => $subtotal,
            'discount'        => $discount,
            'shipping_charge' => $shipping,
            'total_amount'    => $totalAmount,
            'payment_status'  => 'pending',
            'status'          => 'pending',
        ]);

        // Copy address details to shipping_addresses and billing_addresses
        $userAddress = Address::find($request->address_id);
        if ($userAddress) {
            ShippingAddress::create([
                'order_id'       => $order->id,
                'name'           => $userAddress->full_name,
                'phone'          => $userAddress->phone,
                'email'          => Auth::user()->email,
                'address_line_1' => $userAddress->address_line_1,
                'address_line_2' => $userAddress->address_line_2,
                'city'           => $userAddress->city,
                'state'          => $userAddress->state,
                'country'        => $userAddress->country,
                'postal_code'    => $userAddress->postal_code,
            ]);

            BillingAddress::create([
                'order_id'       => $order->id,
                'name'           => $userAddress->full_name,
                'phone'          => $userAddress->phone,
                'email'          => Auth::user()->email,
                'address_line_1' => $userAddress->address_line_1,
                'address_line_2' => $userAddress->address_line_2,
                'city'           => $userAddress->city,
                'state'          => $userAddress->state,
                'country'        => $userAddress->country,
                'postal_code'    => $userAddress->postal_code,
            ]);
        }

        // Create order items & reduce stock
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->price,
            ]);

            // Reduce stock
            if ($item->product) {
                $newStock = max(0, $item->product->stock - $item->quantity);
                $item->product->update(['stock' => $newStock]);
            }
        }

        // Clear cart items
        $cart->items()->delete();

        if ($request->payment_method === 'razorpay') {
            return redirect()->route('checkout.payment_process', $order->order_number);
        }

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Order placed successfully!');
    }

    public function paymentProcess($orderNumber)
    {
        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('frontend.payment-processing', compact('order'));
    }

    public function razorpayVerify(Request $request, $orderNumber)
    {
        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id'   => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $order = Order::where('user_id', Auth::id())
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $keySecret = env('RAZORPAY_SECRET', 'test_secret');
        $payload   = $request->razorpay_order_id . '|' . $request->razorpay_payment_id;
        $expected  = hash_hmac('sha256', $payload, $keySecret);

        if (hash_equals($expected, $request->razorpay_signature)) {
            $order->update([
                'payment_status'    => 'paid',
                'payment_id'        => $request->razorpay_payment_id,
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success'      => true,
                    'redirect_url' => route('checkout.success', $order->order_number),
                ]);
            }
            return redirect()->route('checkout.success', $order->order_number)->with('success', 'Payment successful!');
        }

        $order->update(['payment_status' => 'failed']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed.',
            ], 422);
        }
        return redirect()->back()->with('error', 'Payment verification failed.');
    }

    public function success($orderNumber)
    {
        $order = Order::with(['items.product', 'address'])
            ->where('user_id', Auth::id())
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('frontend.order-success', compact('order'));
    }
}