{{--
    File: resources/views/frontend/customer/addresses.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@addresses()
    Route: GET /addresses  →  customer.addresses
--}}

@extends('frontend.layouts.customer')

@section('title', 'My Addresses')

@section('page-title', 'My Addresses')

@section('content')
<div class="space-y-6">

    {{-- Header with Action --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Saved Addresses</h3>
            <p class="text-xs text-gray-400 mt-1">Manage your delivery and billing addresses for faster checkout.</p>
        </div>
        <a href="{{ route('customer.addresses.create') }}" 
           class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-4 py-2.5 rounded-xl font-bold transition flex items-center space-x-2 w-full sm:w-auto justify-center">
            <i class="fa-solid fa-plus"></i>
            <span>Add New Address</span>
        </a>
    </div>

    {{-- Addresses Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($addresses as $address)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between hover:border-organicGreen transition relative overflow-hidden group">
                
                {{-- Card Top: Icon & Type Badge --}}
                <div class="flex items-start justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-organicGreen flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    
                    @if($address->is_default)
                        <span class="text-[10px] bg-amber-50 text-organicGold font-semibold px-2 py-1 rounded-full uppercase tracking-wider">
                            Default Address
                        </span>
                    @endif
                </div>

                {{-- Address details --}}
                <div class="space-y-2 text-sm text-gray-600 flex-1">
                    <p class="font-bold text-gray-800 text-base mb-1">{{ $address->full_name }}</p>
                    <p class="leading-relaxed">{{ $address->address_line_1 }}</p>
                    @if($address->address_line_2)
                        <p class="leading-relaxed">{{ $address->address_line_2 }}</p>
                    @endif
                    <p class="leading-relaxed">{{ $address->city }}, {{ $address->state }}</p>
                    <p class="leading-relaxed font-semibold text-gray-800">{{ $address->country }} - {{ $address->postal_code }}</p>
                    
                    <div class="pt-3 border-t border-gray-100 flex items-center space-x-2 text-xs">
                        <i class="fa-solid fa-phone text-gray-400"></i>
                        <span>{{ $address->phone }}</span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-end space-x-2">
                    <a href="{{ route('customer.addresses.edit', $address->id) }}" 
                       class="text-xs bg-gray-50 border border-gray-200 hover:bg-gray-100 text-gray-700 px-3 py-1.5 rounded-lg font-semibold transition flex items-center space-x-1.5">
                        <i class="fa-solid fa-pencil"></i>
                        <span>Edit</span>
                    </a>
                    
                    <form action="{{ route('customer.addresses.delete', $address->id) }}" method="POST" class="delete-address-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="text-xs bg-red-50 border border-red-100 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-lg font-semibold transition flex items-center space-x-1.5">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Delete</span>
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <div class="col-span-full bg-white text-center py-16 px-6 rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4 text-2xl">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h4 class="text-lg font-bold text-gray-800">No Addresses Found</h4>
                <p class="text-sm text-gray-400 mt-1 max-w-md mx-auto">
                    You haven't saved any addresses yet. Add a new address to speed up your checkout process next time.
                </p>
                <a href="{{ route('customer.addresses.create') }}" 
                   class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-5 py-2.5 rounded-xl font-bold transition inline-flex items-center space-x-2 mt-6">
                    <i class="fa-solid fa-plus"></i>
                    <span>Add Your First Address</span>
                </a>
            </div>
        @endforelse
    </div>

</div>

<!-- Custom Address Delete Confirmation Modal -->
<div id="address-delete-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-2xl max-w-md w-full p-6 mx-4 transform scale-95 transition-transform duration-300">
        <div class="flex items-center space-x-3 text-red-600 mb-4">
            <div class="w-12 h-12 bg-red-50 rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Delete Address?</h3>
                <p class="text-xs text-gray-500">This action is irreversible.</p>
            </div>
        </div>
        
        <p class="text-sm text-gray-600 leading-relaxed mb-6">
            Are you sure you want to delete this address? You will not be able to select it for future order checkouts.
        </p>
        
        <div class="flex items-center justify-end space-x-3">
            <button type="button" id="confirm-addr-delete-cancel-btn" class="bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 px-4 py-2 rounded-xl text-sm font-semibold transition">
                Cancel
            </button>
            <button type="button" id="confirm-addr-delete-confirm-btn" class="bg-red-600 text-white hover:bg-red-700 px-4 py-2 rounded-xl text-sm font-bold transition flex items-center space-x-1">
                <i class="fa-solid fa-trash-can"></i>
                <span>Delete Address</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForms = document.querySelectorAll('.delete-address-form');
        const deleteModal = document.getElementById('address-delete-modal');
        const cancelBtn = document.getElementById('confirm-addr-delete-cancel-btn');
        const confirmBtn = document.getElementById('confirm-addr-delete-confirm-btn');
        let currentForm = null;

        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                currentForm = this;
                deleteModal.classList.remove('hidden');
            });
        });

        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                deleteModal.classList.add('hidden');
                currentForm = null;
            });
        }

        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                if (currentForm) {
                    deleteModal.classList.add('hidden');
                    currentForm.submit();
                }
            });
        }
    });
</script>
@endpush
