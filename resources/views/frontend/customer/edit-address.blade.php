{{--
    File: resources/views/frontend/customer/edit-address.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@editAddress($id)
    Route: GET /addresses/{id}/edit  →  customer.addresses.edit
           PUT /addresses/{id}       →  customer.addresses.update
--}}

@extends('frontend.layouts.customer')

@section('title', 'Edit Address')

@section('page-title')
<div class="flex items-center space-x-3 text-sm md:text-base">
    <a href="{{ route('customer.addresses') }}" class="text-gray-500 hover:text-organicGreen font-medium">
        <i class="fa-solid fa-arrow-left"></i> Back to Addresses
    </a>
    <span class="text-gray-300">/</span>
    <span class="text-gray-800 font-semibold">Edit Address</span>
</div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Edit Delivery Address</h3>
            <p class="text-xs text-gray-400 mt-1">Update your delivery information below to ensure successful shipments.</p>
        </div>

        <form action="{{ route('customer.addresses.update', $address->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Full Name --}}
                <div class="col-span-1">
                    <label for="full_name" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Full Name / Recipient
                    </label>
                    <input type="text" name="full_name" id="full_name" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('full_name', $address->full_name) }}" required>
                    @error('full_name')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone Number --}}
                <div class="col-span-1">
                    <label for="phone" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Contact Number
                    </label>
                    <input type="text" name="phone" id="phone" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('phone', $address->phone) }}" required>
                    @error('phone')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address Line 1 --}}
                <div class="col-span-full">
                    <label for="address_line_1" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Address Line 1 (Flat, House No., Building, Street)
                    </label>
                    <input type="text" name="address_line_1" id="address_line_1" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('address_line_1', $address->address_line_1) }}" required>
                    @error('address_line_1')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address Line 2 --}}
                <div class="col-span-full">
                    <label for="address_line_2" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Address Line 2 (Area, Colony, Road, Landmark)
                    </label>
                    <input type="text" name="address_line_2" id="address_line_2" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('address_line_2', $address->address_line_2) }}">
                    @error('address_line_2')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- City --}}
                <div class="col-span-1">
                    <label for="city" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        City
                    </label>
                    <input type="text" name="city" id="city" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('city', $address->city) }}" required>
                    @error('city')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- State --}}
                <div class="col-span-1">
                    <label for="state" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        State
                    </label>
                    <input type="text" name="state" id="state" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('state', $address->state) }}" required>
                    @error('state')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Postal Code / Pincode --}}
                <div class="col-span-1">
                    <label for="postal_code" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Pincode / Postal Code
                    </label>
                    <input type="text" name="postal_code" id="postal_code" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('postal_code', $address->postal_code) }}" required>
                    @error('postal_code')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Country --}}
                <div class="col-span-1">
                    <label for="country" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Country
                    </label>
                    <input type="text" name="country" id="country" 
                           class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition" 
                           value="{{ old('country', $address->country) }}" required>
                    @error('country')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Actions --}}
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                <a href="{{ route('customer.addresses') }}" 
                   class="bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 text-xs px-4 py-2.5 rounded-xl font-semibold transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-5 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Update Address</span>
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
