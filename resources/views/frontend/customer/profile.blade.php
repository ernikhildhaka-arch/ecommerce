{{--
    File: resources/views/frontend/customer/profile.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@profile()
    Route: GET /profile  →  customer.profile
--}}

@extends('frontend.layouts.customer')

@section('title', 'My Profile')

@section('page-title', 'My Profile')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        
        {{-- Profile Header Banner --}}
        <div class="h-32 bg-gradient-to-r from-organicGreen to-[#2e5d31] relative">
            <div class="absolute -bottom-10 left-8">
                <div class="w-24 h-24 rounded-full border-4 border-white bg-organicGreen text-white flex items-center justify-center text-3xl font-extrabold shadow-md">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
        </div>

        {{-- Profile Details --}}
        <div class="pt-14 p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-gray-100 pb-6 mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h3>
                    <p class="text-sm text-organicGold font-medium mt-1">
                        <i class="fa-solid fa-crown mr-1"></i> Valued Customer
                    </p>
                </div>
                <div class="mt-4 md:mt-0 flex gap-2">
                    <a href="{{ route('customer.profile.edit') }}" 
                       class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-4 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                        <i class="fa-solid fa-user-pen"></i>
                        <span>Edit Profile</span>
                    </a>
                    <a href="{{ route('customer.settings') }}" 
                       class="bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 text-xs px-4 py-2.5 rounded-xl font-semibold transition flex items-center space-x-2">
                        <i class="fa-solid fa-sliders"></i>
                        <span>Account Settings</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- Account Details --}}
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Contact Details</h4>
                    
                    {{-- Email --}}
                    <div class="flex items-center space-x-3 text-sm">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Email Address</p>
                            <p class="text-gray-700 font-medium">{{ $user->email }}</p>
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div class="flex items-center space-x-3 text-sm">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Phone Number</p>
                            <p class="text-gray-700 font-medium">{{ $user->phone ?? 'Not provided' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Status Details --}}
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Activity Summary</h4>

                    {{-- Member Since --}}
                    <div class="flex items-center space-x-3 text-sm">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Member Since</p>
                            <p class="text-gray-700 font-medium">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>

                    {{-- Default Address --}}
                    <div class="flex items-center space-x-3 text-sm">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Primary Address</p>
                            <a href="{{ route('customer.addresses') }}" class="text-organicGreen hover:underline font-semibold">
                                View saved addresses
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
