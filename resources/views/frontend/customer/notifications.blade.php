{{--
    File: resources/views/frontend/customer/notifications.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@notifications()
    Route: GET /notifications  →  customer.notifications
    Note: All unread notifications are marked as read when this page is visited.
--}}

@extends('frontend.layouts.customer')

@section('title', 'Notifications')

@section('page-title', 'Notifications')

@section('content')
<div class="space-y-6">

    {{-- Header Row --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h3 class="text-lg font-bold text-gray-800">All Notifications</h3>
            <p class="text-xs text-gray-400 mt-1">Stay updated with your order status, offers, and account activity.</p>
        </div>
        <span class="text-xs font-semibold bg-green-50 text-green-700 px-3 py-1.5 rounded-full border border-green-100">
            <i class="fa-solid fa-circle-check mr-1"></i> All marked as read
        </span>
    </div>

    {{-- Notifications List --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        @forelse($notifications as $notification)

            @php
                // Determine icon and color based on notification type
                $typeConfig = match($notification->type ?? 'general') {
                    'order'        => ['icon' => 'fa-box-open',       'bg' => 'bg-blue-50',   'text' => 'text-blue-500'],
                    'payment'      => ['icon' => 'fa-credit-card',    'bg' => 'bg-green-50',  'text' => 'text-green-500'],
                    'shipped'      => ['icon' => 'fa-truck-fast',     'bg' => 'bg-purple-50', 'text' => 'text-purple-500'],
                    'delivered'    => ['icon' => 'fa-circle-check',   'bg' => 'bg-teal-50',   'text' => 'text-teal-500'],
                    'cancelled'    => ['icon' => 'fa-circle-xmark',   'bg' => 'bg-red-50',    'text' => 'text-red-500'],
                    'promotion'    => ['icon' => 'fa-tag',            'bg' => 'bg-amber-50',  'text' => 'text-amber-500'],
                    'account'      => ['icon' => 'fa-user-shield',    'bg' => 'bg-indigo-50', 'text' => 'text-indigo-500'],
                    'support'      => ['icon' => 'fa-headset',        'bg' => 'bg-pink-50',   'text' => 'text-pink-500'],
                    default        => ['icon' => 'fa-bell',           'bg' => 'bg-gray-50',   'text' => 'text-gray-500'],
                };
            @endphp

            <div class="flex items-start space-x-4 px-6 py-5 border-b border-gray-50 last:border-b-0 hover:bg-gray-50 transition
                        {{ !$notification->is_read ? 'bg-green-50/40' : '' }}">

                {{-- Icon --}}
                <div class="flex-shrink-0 w-10 h-10 rounded-xl {{ $typeConfig['bg'] }} {{ $typeConfig['text'] }} flex items-center justify-center text-sm mt-0.5">
                    <i class="fa-solid {{ $typeConfig['icon'] }}"></i>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-800 leading-snug">
                                {{ $notification->title ?? 'Notification' }}
                                @if(!$notification->is_read)
                                    <span class="ml-2 inline-block w-1.5 h-1.5 bg-organicGreen rounded-full align-middle"></span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">
                                {{ $notification->message ?? $notification->body ?? '' }}
                            </p>
                        </div>
                        <span class="flex-shrink-0 text-[11px] text-gray-400 whitespace-nowrap mt-0.5">
                            {{ $notification->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>

            </div>

        @empty

            {{-- Empty State --}}
            <div class="text-center py-20 px-6">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mx-auto mb-4 text-2xl">
                    <i class="fa-solid fa-bell-slash"></i>
                </div>
                <h4 class="text-lg font-bold text-gray-800">No Notifications Yet</h4>
                <p class="text-sm text-gray-400 mt-1 max-w-sm mx-auto">
                    You're all caught up! Notifications about your orders, deliveries, and account activity will appear here.
                </p>
            </div>

        @endforelse
    </div>

    {{-- Pagination --}}
    @if(method_exists($notifications, 'links') && $notifications->hasPages())
        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection
