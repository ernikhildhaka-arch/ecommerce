<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', 0)
                     ->withCount('orders')
                     ->with('orders')
                     ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10);

        return view('admin.customers.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::where('is_admin', 0)
                    ->withCount('orders')
                    ->findOrFail($id);

        $orders = \App\Models\Order::where('user_id', $id)->latest()->paginate(10);
        $addresses = \App\Models\Address::where('user_id', $id)->get();

        return view('admin.customers.show', compact('user', 'orders', 'addresses'));
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Customer deleted successfully');
    }
}