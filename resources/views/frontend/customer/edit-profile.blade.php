{{--
    File: resources/views/frontend/customer/edit-profile.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@editProfile()
    Route: GET /profile/edit  →  customer.profile.edit
           POST /profile/update → customer.profile.update
--}}

@extends('frontend.layouts.customer')

@section('title', 'Edit Profile')

@section('page-title')
<div class="flex items-center space-x-3 text-sm md:text-base">
    <a href="{{ route('customer.profile') }}" class="text-gray-500 hover:text-organicGreen font-medium">
        <i class="fa-solid fa-arrow-left"></i> Back to Profile
    </a>
    <span class="text-gray-300">/</span>
    <span class="text-gray-800 font-semibold">Edit Profile</span>
</div>
@endsection

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Edit Personal Details</h3>
            <p class="text-xs text-gray-400 mt-1">Keep your profile information up to date so we can serve you better.</p>
        </div>

        <form action="{{ route('customer.profile.update') }}" method="POST" class="p-6 space-y-5">
            @csrf

            {{-- Full Name --}}
            <div>
                <label for="name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Full Name
                </label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" name="name" id="name" 
                           class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('name', $user->name) }}" required>
                </div>
                @error('name')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email Address --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Email Address
                </label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <input type="email" name="email" id="email" 
                           class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('email', $user->email) }}" required>
                </div>
                @error('email')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone Number --}}
            <div>
                <label for="phone" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Phone Number
                </label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <input type="text" name="phone" id="phone" 
                           class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('phone', $user->phone) }}" placeholder="e.g. +91 98765 43210">
                </div>
                @error('phone')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="pt-2 flex items-center justify-end space-x-3">
                <a href="{{ route('customer.profile') }}" 
                   class="bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 text-xs px-4 py-2.5 rounded-xl font-semibold transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-5 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Save Changes</span>
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
