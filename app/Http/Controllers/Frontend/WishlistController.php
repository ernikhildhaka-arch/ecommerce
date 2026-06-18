<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display customer's wishlist items
     */
    public function index()
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);
        $items = WishlistItem::with('product')
            ->where('wishlist_id', $wishlist->id)
            ->get();

        return view('frontend.customer.wishlist', compact('items'));
    }

    /**
     * Toggle item in wishlist (AJAX)
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $productId = $request->product_id;
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);

        $item = WishlistItem::where('wishlist_id', $wishlist->id)
            ->where('product_id', $productId)
            ->first();

        if ($item) {
            $item->delete();
            $inWishlist = false;
            $message = 'Removed from wishlist!';
        } else {
            WishlistItem::create([
                'wishlist_id' => $wishlist->id,
                'product_id' => $productId,
            ]);
            $inWishlist = true;
            $message = 'Added to wishlist!';
        }

        return response()->json([
            'success' => true,
            'in_wishlist' => $inWishlist,
            'message' => $message,
        ]);
    }

    /**
     * Remove item from wishlist (standard Form POST/DELETE)
     */
    public function remove(Request $request)
    {
        $request->validate([
            'wishlist_item_id' => 'required|exists:wishlist_items,id',
        ]);

        $item = WishlistItem::whereHas('wishlist', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($request->wishlist_item_id);

        $item->delete();

        return redirect()
            ->route('customer.wishlist')
            ->with('success', 'Item removed from wishlist successfully.');
    }
}
