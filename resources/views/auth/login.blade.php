<x-guest-layout>
    <div class="mb-6">
        <h3 class="font-serif text-2xl font-bold text-gray-900">Welcome Back</h3>
        <p class="text-gray-500 text-sm mt-1">Please enter your credentials to access your account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Email Address</label>
            <input id="email" class="block w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary focus:ring focus:ring-primary/10 outline-none transition" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="e.g. name@domain.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <label for="password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-primary hover:text-primary-dark font-semibold transition" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" class="block w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary focus:ring focus:ring-primary/10 outline-none transition"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring focus:ring-primary/20" name="remember">
                <span class="ms-2 text-sm text-gray-600">Remember me</span>
            </label>
        </div>

        <div>
            <button type="submit" class="w-full py-3 bg-primary hover:bg-primary-dark text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                <i class="ti ti-login"></i> Log In
            </button>
        </div>

        <div class="text-center pt-4 border-t border-gray-100">
            <span class="text-sm text-gray-500">Don't have an account?</span>
            <a href="{{ route('register') }}" class="text-sm text-primary hover:text-primary-dark font-semibold ms-1 transition">
                Create Account
            </a>
        </div>
    </form>
</x-guest-layout>
