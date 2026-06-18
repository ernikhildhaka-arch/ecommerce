<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Address;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class CustomerController extends Controller
{
    /**
     * Dashboard Overview
     */
    public function index()
    {
        $userId = Auth::id();

        // 1. Stat cards counts
        $activeOrdersCount = Order::where('user_id', $userId)
            ->whereIn('status', ['pending', 'processing', 'shipped'])
            ->count();

        $totalSpent = Order::where('user_id', $userId)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $wishlist = Wishlist::where('user_id', $userId)->first();
        $wishlistCount = $wishlist ? WishlistItem::where('wishlist_id', $wishlist->id)->count() : 0;

        $completedOrdersCount = Order::where('user_id', $userId)
            ->where('status', 'delivered')
            ->count();

        // 2. Recommended Products: 3 products user hasn't ordered, random if none
        $orderedProductIds = OrderItem::whereHas('order', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->pluck('product_id')->toArray();

        $recommendedProducts = Product::where('status', 1)
            ->whereNotIn('id', $orderedProductIds)
            ->inRandomOrder()
            ->take(3)
            ->get();

        if ($recommendedProducts->isEmpty()) {
            $recommendedProducts = Product::where('status', 1)
                ->inRandomOrder()
                ->take(3)
                ->get();
        }

        // 3. Recent Orders
        $recentOrders = Order::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.customer.dashboard', compact(
            'activeOrdersCount',
            'totalSpent',
            'wishlistCount',
            'completedOrdersCount',
            'recommendedProducts',
            'recentOrders'
        ));
    }

    /**
     * Orders List
     */
    public function orders(Request $request)
    {
        $userId = Auth::id();
        $status = $request->query('status');

        $query = Order::where('user_id', $userId);

        if ($status && in_array(strtolower($status), ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
            $query->where('status', strtolower($status));
        }

        $orders = $query->latest()->paginate(10);

        return view('frontend.customer.orders', compact('orders', 'status'));
    }

    /**
     * Order Details
     */
    public function orderShow($id)
    {
        $order = Order::with(['items.product', 'shippingAddress', 'billingAddress'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('frontend.customer.order-details', compact('order'));
    }

    /**
     * Profile Display
     */
    public function profile()
    {
        $user = Auth::user();
        return view('frontend.customer.profile', compact('user'));
    }

    /**
     * Edit Profile Form
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('frontend.customer.edit-profile', compact('user'));
    }

    /**
     * Update Profile Data
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()
            ->route('customer.profile')
            ->with('success', 'Profile updated successfully');
    }

    /**
     * Saved Addresses List
     */
    public function addresses()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        return view('frontend.customer.addresses', compact('addresses'));
    }

    /**
     * Add Address Form
     */
    public function addAddress()
    {
        return view('frontend.customer.add-address');
    }

    /**
     * Store Address Data
     */
    public function storeAddress(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:255'],
        ]);

        Address::create([
            'user_id' => Auth::id(),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
        ]);

        return redirect()
            ->route('customer.addresses')
            ->with('success', 'Address added successfully');
    }

    /**
     * Edit Address Form
     */
    public function editAddress($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        return view('frontend.customer.edit-address', compact('address'));
    }

    /**
     * Update Address Data
     */
    public function updateAddress(Request $request, $id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:255'],
        ]);

        $address->update([
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
        ]);

        return redirect()
            ->route('customer.addresses')
            ->with('success', 'Address updated successfully');
    }

    /**
     * Delete Address
     */
    public function deleteAddress($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $address->delete();

        return redirect()
            ->route('customer.addresses')
            ->with('success', 'Address deleted successfully');
    }

    /**
     * Wishlist display
     */
    public function wishlist()
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);
        $items = WishlistItem::with('product')->where('wishlist_id', $wishlist->id)->get();

        return view('frontend.customer.wishlist', compact('items'));
    }

    /**
     * Remove item from wishlist
     */
    public function removeFromWishlist(Request $request)
    {
        $request->validate([
            'wishlist_item_id' => ['required', 'exists:wishlist_items,id'],
        ]);

        $item = WishlistItem::whereHas('wishlist', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($request->wishlist_item_id);

        $item->delete();

        return redirect()
            ->route('customer.wishlist')
            ->with('success', 'Item removed from wishlist successfully.');
    }

    /**
     * Notifications display and update read status
     */
    public function notifications()
    {
        $userId = Auth::id();
        $notifications = Notification::where('user_id', $userId)->latest()->get();

        // Mark all as read
        Notification::where('user_id', $userId)->where('is_read', false)->update(['is_read' => true]);

        return view('frontend.customer.notifications', compact('notifications'));
    }

    /**
     * Support / Contact Tickets List & Form
     */
    public function support()
    {
        $userId = Auth::id();
        $orders = Order::where('user_id', $userId)->get();
        $tickets = \App\Models\SupportTicket::where('customer_id', $userId)->latest()->get();

        return view('frontend.customer.support', compact('orders', 'tickets'));
    }

    /**
     * Store support ticket
     */
    public function supportStore(Request $request)
    {
        $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'order_id' => ['nullable', 'exists:orders,id'],
        ]);

        $subject = $request->subject;
        if ($request->order_id) {
            $order = Order::findOrFail($request->order_id);
            $subject .= " (Order #" . $order->order_number . ")";
        }

        \App\Models\SupportTicket::create([
            'customer_id' => Auth::id(),
            'subject' => $subject,
            'message' => $request->message,
            'status' => 'open',
        ]);

        return redirect()
            ->route('customer.support')
            ->with('success', 'Support ticket submitted successfully. Our team will get back to you shortly.');
    }

    /**
     * Show support ticket details
     */
    public function supportShow($id)
    {
        $ticket = \App\Models\SupportTicket::where('customer_id', Auth::id())
            ->with(['replies' => function($query) {
                $query->orderBy('created_at', 'asc');
            }])
            ->findOrFail($id);

        return view('frontend.customer.support-details', compact('ticket'));
    }

    /**
     * Reply to support ticket
     */
    public function supportReply(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $ticket = \App\Models\SupportTicket::where('customer_id', Auth::id())->findOrFail($id);

        \App\Models\TicketReply::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'customer',
            'message' => $request->message,
        ]);

        // Re-open ticket status when customer replies
        $ticket->update(['status' => 'open']);

        return back()->with('success', 'Reply submitted successfully.');
    }

    /**
     * Settings display (Change Password form, preferences)
     */
    public function settings()
    {
        return view('frontend.customer.settings');
    }

    /**
     * Change Password GET endpoint (Redirects to settings page)
     */
    public function changePassword()
    {
        return redirect()->route('customer.settings');
    }

    /**
     * Update Password
     */
    public function changePasswordUpdate(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('customer.settings')
            ->with('success', 'Password updated successfully');
    }

    /**
     * Delete Account
     */
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'confirm_delete' => ['required', 'accepted'],
        ]);

        $user = Auth::user();
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Your account has been successfully deleted.');
    }
}