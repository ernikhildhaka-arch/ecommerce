{{--
    File: resources/views/frontend/customer/settings.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@settings()
    Route: GET  /settings              →  customer.settings
           POST /settings/password     →  customer.settings.password
           DELETE /settings/account   →  customer.settings.delete
--}}

@extends('frontend.layouts.customer')

@section('title', 'Account Settings')

@section('page-title', 'Account Settings')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">

    {{-- ════════════════════════════════════════════════════════════════════════
         SECTION A — CHANGE PASSWORD
    ════════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100 flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-organicGreen bg-opacity-10 text-organicGreen flex items-center justify-center">
                <i class="fa-solid fa-lock"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-gray-800">Change Password</h3>
                <p class="text-xs text-gray-400">Use a strong password with letters, numbers, and symbols.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="mx-6 mt-5 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700 flex items-start space-x-2">
                <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                <ul class="space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.settings.password') }}" method="POST" id="password-form" class="p-6 space-y-5">
            @csrf

            {{-- Current Password --}}
            <div>
                <label for="current_password" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Current Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </div>
                    <input type="password" name="current_password" id="current_password"
                           class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                           placeholder="Enter your current password" required autocomplete="current-password">
                    <button type="button" onclick="togglePassword('current_password', this)"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600 transition">
                        <i class="fa-solid fa-eye text-sm"></i>
                    </button>
                </div>
                @error('current_password')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- New Password --}}
            <div>
                <label for="password" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    New Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-key text-sm"></i>
                    </div>
                    <input type="password" name="password" id="password"
                           class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                           placeholder="Min. 8 characters" required autocomplete="new-password" oninput="checkStrength(this.value)">
                    <button type="button" onclick="togglePassword('password', this)"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600 transition">
                        <i class="fa-solid fa-eye text-sm"></i>
                    </button>
                </div>
                {{-- Strength Meter --}}
                <div class="mt-2 space-y-1">
                    <div class="flex space-x-1">
                        <div id="bar-1" class="h-1 flex-1 rounded-full bg-gray-100 transition-colors duration-300"></div>
                        <div id="bar-2" class="h-1 flex-1 rounded-full bg-gray-100 transition-colors duration-300"></div>
                        <div id="bar-3" class="h-1 flex-1 rounded-full bg-gray-100 transition-colors duration-300"></div>
                        <div id="bar-4" class="h-1 flex-1 rounded-full bg-gray-100 transition-colors duration-300"></div>
                    </div>
                    <p id="strength-label" class="text-[11px] text-gray-400"></p>
                </div>
                @error('password')
                    <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm New Password --}}
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                    Confirm New Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-shield-halved text-sm"></i>
                    </div>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                           placeholder="Re-enter your new password" required autocomplete="new-password">
                    <button type="button" onclick="togglePassword('password_confirmation', this)"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600 transition">
                        <i class="fa-solid fa-eye text-sm"></i>
                    </button>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-5 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Update Password</span>
                </button>
            </div>

        </form>
    </div>


    {{-- ════════════════════════════════════════════════════════════════════════
         SECTION B — NOTIFICATION PREFERENCES (UI-only, saved to session)
    ════════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-100 flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                <i class="fa-solid fa-bell"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-gray-800">Notification Preferences</h3>
                <p class="text-xs text-gray-400">Choose which notifications you'd like to receive.</p>
            </div>
        </div>

        <div class="p-6 space-y-4">

            @foreach([
                ['label' => 'Order Status Updates',      'desc' => 'Get notified when your order is placed, shipped, or delivered.',      'default' => true,  'id' => 'notif_orders'],
                ['label' => 'Promotional Offers',         'desc' => 'Receive deals, discounts, and seasonal organic product offers.',       'default' => true,  'id' => 'notif_offers'],
                ['label' => 'New Product Arrivals',       'desc' => 'Be the first to know when new organic products are added.',           'default' => false, 'id' => 'notif_new_products'],
                ['label' => 'Support Ticket Responses',  'desc' => 'Get notified when our team responds to your support request.',        'default' => true,  'id' => 'notif_support'],
                ['label' => 'Account Activity Alerts',   'desc' => 'Alerts for password changes, login from new devices, etc.',          'default' => true,  'id' => 'notif_account'],
                ['label' => 'Newsletter',                 'desc' => 'Weekly newsletter with organic farming tips and product spotlights.', 'default' => false, 'id' => 'notif_newsletter'],
            ] as $pref)
                <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-b-0">
                    <div class="flex-1 pr-6">
                        <p class="text-sm font-semibold text-gray-800">{{ $pref['label'] }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $pref['desc'] }}</p>
                    </div>
                    <button type="button"
                            id="{{ $pref['id'] }}"
                            onclick="togglePref(this)"
                            class="relative flex-shrink-0 w-12 h-6 rounded-full transition-colors duration-200 focus:outline-none {{ $pref['default'] ? 'bg-organicGreen' : 'bg-gray-200' }}"
                            role="switch"
                            aria-checked="{{ $pref['default'] ? 'true' : 'false' }}">
                        <span class="absolute inset-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200 {{ $pref['default'] ? 'translate-x-6' : 'translate-x-0' }}"></span>
                    </button>
                </div>
            @endforeach

            <div class="flex justify-end pt-2">
                <button type="button" onclick="alert('Notification preferences saved!')"
                        class="bg-blue-600 text-white hover:bg-blue-700 text-xs px-5 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Preferences</span>
                </button>
            </div>
        </div>

    </div>


    {{-- ════════════════════════════════════════════════════════════════════════
         SECTION C — DANGER ZONE: DELETE ACCOUNT
    ════════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border-2 border-red-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-red-100 flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-red-50 text-red-500 flex items-center justify-center">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-red-700">Danger Zone</h3>
                <p class="text-xs text-red-400">These actions are irreversible. Please be absolutely sure.</p>
            </div>
        </div>

        <div class="p-6">
            <div class="bg-red-50 border border-red-100 rounded-xl p-4 mb-5">
                <p class="text-sm font-bold text-red-800">Delete My Account</p>
                <p class="text-xs text-red-600 mt-1 leading-relaxed">
                    Permanently delete your account and all associated data including orders history, addresses, wishlist, and notifications. 
                    <strong>This action cannot be undone.</strong>
                </p>
            </div>

            {{-- Confirmation Toggle --}}
            <div id="delete-confirm-area" class="hidden">
                <form action="{{ route('customer.settings.delete') }}" method="POST" id="delete-account-form">
                    @csrf
                    @method('DELETE')

                    <div class="flex items-start space-x-3 mb-5">
                        <input type="checkbox" name="confirm_delete" id="confirm_delete" value="1"
                               class="mt-0.5 w-4 h-4 border-gray-300 rounded accent-red-600 cursor-pointer">
                        <label for="confirm_delete" class="text-sm text-gray-700 leading-relaxed cursor-pointer">
                            I understand that deleting my account is <strong>permanent and irreversible</strong>. All my data, orders, and account information will be removed forever.
                        </label>
                    </div>

                    <div class="flex items-center space-x-3">
                        <button type="submit"
                                class="bg-red-600 text-white hover:bg-red-700 text-xs px-5 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Yes, Delete My Account</span>
                        </button>
                        <button type="button" onclick="hideDeleteConfirm()"
                                class="bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 text-xs px-4 py-2.5 rounded-xl font-semibold transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

            <div id="delete-trigger-area">
                <button type="button" onclick="showDeleteConfirm()"
                        class="bg-red-50 border border-red-200 text-red-700 hover:bg-red-100 text-xs px-5 py-2.5 rounded-xl font-bold transition flex items-center space-x-2">
                    <i class="fa-solid fa-user-xmark"></i>
                    <span>I Want to Delete My Account</span>
                </button>
            </div>
        </div>

    </div>

</div>

<!-- Custom Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-2xl max-w-md w-full p-6 mx-4 transform scale-95 transition-transform duration-300">
        <div class="flex items-center space-x-3 text-red-600 mb-4">
            <div class="w-12 h-12 bg-red-50 rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">Delete Account?</h3>
                <p class="text-xs text-gray-500">This action is irreversible.</p>
            </div>
        </div>
        
        <p class="text-sm text-gray-600 leading-relaxed mb-6">
            Are you absolutely sure you want to delete your account? All your order history, wishlist items, saved addresses, and profile data will be permanently wiped from our systems.
        </p>
        
        <div class="flex items-center justify-end space-x-3">
            <button type="button" id="confirm-delete-cancel-btn" class="bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 px-4 py-2 rounded-xl text-sm font-semibold transition">
                No, Keep My Account
            </button>
            <button type="button" id="confirm-delete-confirm-btn" class="bg-red-600 text-white hover:bg-red-700 px-4 py-2 rounded-xl text-sm font-bold transition flex items-center space-x-1">
                <i class="fa-solid fa-trash-can"></i>
                <span>Yes, Delete Permanently</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ── Password Visibility Toggle ──────────────────────────────────────────
    function togglePassword(fieldId, btn) {
        const field = document.getElementById(fieldId);
        const icon  = btn.querySelector('i');
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // ── Password Strength Meter ─────────────────────────────────────────────
    function checkStrength(pw) {
        let score = 0;
        if (pw.length >= 8)                     score++;
        if (/[A-Z]/.test(pw))                  score++;
        if (/[0-9]/.test(pw))                  score++;
        if (/[^A-Za-z0-9]/.test(pw))           score++;

        const bars   = [1,2,3,4].map(n => document.getElementById('bar-' + n));
        const colors = ['bg-red-400', 'bg-orange-400', 'bg-yellow-400', 'bg-green-500'];
        const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];

        bars.forEach((b, i) => {
            b.className = 'h-1 flex-1 rounded-full transition-colors duration-300 ';
            b.classList.add(i < score ? colors[score - 1] : 'bg-gray-100');
        });

        const label = document.getElementById('strength-label');
        label.textContent = score > 0 ? 'Password strength: ' + labels[score] : '';
        label.className = 'text-[11px] font-medium ' + (
            score >= 4 ? 'text-green-600' :
            score >= 3 ? 'text-yellow-600' :
            score >= 2 ? 'text-orange-500' : 'text-red-500'
        );
    }

    // ── Notification Toggle ─────────────────────────────────────────────────
    function togglePref(btn) {
        const isOn = btn.getAttribute('aria-checked') === 'true';
        btn.setAttribute('aria-checked', !isOn);
        const thumb = btn.querySelector('span');
        if (!isOn) {
            btn.classList.replace('bg-gray-200', 'bg-organicGreen');
            thumb.classList.replace('translate-x-0', 'translate-x-6');
        } else {
            btn.classList.replace('bg-organicGreen', 'bg-gray-200');
            thumb.classList.replace('translate-x-6', 'translate-x-0');
        }
    }

    // ── Delete Account Reveal / Hide ────────────────────────────────────────
    function showDeleteConfirm() {
        document.getElementById('delete-trigger-area').classList.add('hidden');
        document.getElementById('delete-confirm-area').classList.remove('hidden');
    }
    function hideDeleteConfirm() {
        document.getElementById('delete-confirm-area').classList.add('hidden');
        document.getElementById('delete-trigger-area').classList.remove('hidden');
    }

    // Custom Modal logic
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForm = document.getElementById('delete-account-form');
        const deleteModal = document.getElementById('delete-modal');
        const cancelBtn = document.getElementById('confirm-delete-cancel-btn');
        const confirmBtn = document.getElementById('confirm-delete-confirm-btn');

        if (deleteForm && deleteModal) {
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Show modal with animation
                deleteModal.classList.remove('hidden');
                // Force layout reflow to allow transition
                deleteModal.offsetHeight;
                deleteModal.classList.remove('opacity-0');
            });

            cancelBtn.addEventListener('click', function() {
                deleteModal.classList.add('hidden');
            });

            confirmBtn.addEventListener('click', function() {
                deleteModal.classList.add('hidden');
                deleteForm.submit();
            });
        }
    });
</script>
@endpush
