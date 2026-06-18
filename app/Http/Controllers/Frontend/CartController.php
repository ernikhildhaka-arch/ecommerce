<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function getOrCreateCart()
    {
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }

    public function index(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->with('items.product')
            ->first();

        $cartItems = $cart ? $cart->items : collect();
        $total     = $cartItems->sum(fn($i) => $i->price * $i->quantity);

        if ($request->expectsJson() || $request->ajax() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'count'   => $cartItems->sum('quantity'),
                'total'   => $total,
            ]);
        }

        return view('frontend.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'integer|min:1|max:20',
        ]);

        $product  = Product::findOrFail($request->product_id);
        $cart     = $this->getOrCreateCart();
        $quantity = $request->quantity ?? 1;
        $price    = $product->sale_price ?? $product->price;

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'quantity'   => $quantity,
                'price'      => $price,
            ]);
        }

        $totalCount = $cart->items()->sum('quantity');

        if ($request->expectsJson() || $request->ajax() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'message' => $product->name . ' added to cart!',
                'count'   => $totalCount,
            ]);
        }

        return back()->with('success', $product->name . ' added to cart!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id'  => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:0|max:20',
        ]);

        $item = CartItem::whereHas('cart', fn($q) => $q->where('user_id', Auth::id()))
            ->findOrFail($request->item_id);

        if ($request->quantity < 1) {
            $item->delete();
            $message = 'Item removed from cart!';
        } else {
            $item->update(['quantity' => $request->quantity]);
            $message = 'Quantity updated!';
        }

        $cart       = $this->getOrCreateCart();
        $totalCount = $cart->items()->sum('quantity');

        if ($request->expectsJson() || $request->ajax() || $request->isJson()) {
            return response()->json([
                'success'  => true,
                'message'  => $message,
                'count'    => $totalCount,
                'subtotal' => $item->quantity * $item->price,
            ]);
        }

        return back()->with('success', $message);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
        ]);

        $item = CartItem::whereHas('cart', fn($q) => $q->where('user_id', Auth::id()))
            ->findOrFail($request->item_id);

        $item->delete();

        $cart       = $this->getOrCreateCart();
        $totalCount = $cart->items()->sum('quantity');

        if ($request->expectsJson() || $request->ajax() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart!',
                'count'   => $totalCount,
            ]);
        }

        return back()->with('success', 'Item removed from cart!');
    }
}