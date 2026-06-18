<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register — Abhinandan Chai & Spices</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        organicGreen: '#1e4620',
                        organicGold:  '#d4af37',
                        lightBg:      '#f4f6f4',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-lightBg min-h-screen flex items-center justify-center p-4 sm:p-6 md:p-8">

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[600px]">
        
        {{-- Left Panel (Brand Showcase) --}}
        <div class="md:col-span-5 bg-organicGreen text-white p-8 md:p-12 flex flex-col justify-between relative overflow-hidden">
            {{-- Decorative pattern overlay --}}
            <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#d4af37_1px,transparent_1px)] [background-size:16px_16px]"></div>
            
            <div class="relative z-10 space-y-8">
                {{-- Brand Header --}}
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-2xl bg-white bg-opacity-15 flex items-center justify-center text-white text-2xl shadow-inner">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight">Abhinandan</h1>
                        <p class="text-[10px] text-organicGold font-bold uppercase tracking-widest">Chai & Spices</p>
                    </div>
                </div>

                {{-- Tagline & Info --}}
                <div class="space-y-4 pt-4">
                    <h2 class="text-2xl md:text-3xl font-bold font-serif leading-tight">
                        Ghar Ki Shuddhata, <br>
                        <span class="text-organicGold">Our Promise of Trust</span>
                    </h2>
                    <p class="text-sm text-gray-300 leading-relaxed font-medium">
                        Experience the purity of traditional Indian flavors. Hand-picked premium tea leaves and natural, stone-ground spices made with zero chemical preservatives.
                    </p>
                </div>
            </div>

            {{-- Trust Badge --}}
            <div class="relative z-10 pt-8 border-t border-white border-opacity-15 flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-organicGold flex items-center justify-center text-white text-lg shadow-md">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wider text-organicGold">Quality Verified</p>
                    <p class="text-[11px] text-gray-300">100% Organic & Locally Sourced</p>
                </div>
            </div>
        </div>

        {{-- Right Panel (Register Form) --}}
        <div class="md:col-span-7 p-8 md:p-12 flex flex-col justify-center">
            
            <div class="max-w-md w-full mx-auto space-y-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Create Account</h3>
                    <p class="text-sm text-gray-400 mt-1">Join the Abhinandan family and start ordering pure goodness today.</p>
                </div>

                {{-- Errors block --}}
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-2xl p-4 text-sm text-red-700 flex items-start space-x-3 animate-shake">
                        <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                        <ul class="space-y-0.5 font-medium">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    {{-- Name --}}
                    <div class="space-y-1">
                        <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Full Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-user text-sm"></i>
                            </div>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                   class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                                   placeholder="Rahul Kumar">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="space-y-1">
                        <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-envelope text-sm"></i>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="username"
                                   class="block w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                                   placeholder="rahul@example.com">
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1">
                        <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </div>
                            <input type="password" name="password" id="password" required autocomplete="new-password"
                                   class="block w-full pl-11 pr-11 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                                   placeholder="••••••••">
                            <button type="button" onclick="togglePassword('password', this)"
                                    class="absolute inset-y-0 right-3 px-2 flex items-center text-gray-400 hover:text-gray-600 transition">
                                <i class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="space-y-1">
                        <label for="password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-shield-halved text-sm"></i>
                            </div>
                            <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
                                   class="block w-full pl-11 pr-11 py-3 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-organicGreen focus:border-organicGreen text-sm text-gray-800 transition"
                                   placeholder="••••••••">
                            <button type="button" onclick="togglePassword('password_confirmation', this)"
                                    class="absolute inset-y-0 right-3 px-2 flex items-center text-gray-400 hover:text-gray-600 transition">
                                <i class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                            class="w-full py-3.5 bg-organicGreen text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:bg-opacity-95 transition transform active:scale-[0.98] flex items-center justify-center space-x-2 text-sm">
                        <i class="fa-solid fa-user-plus text-xs"></i>
                        <span>Register Now</span>
                    </button>
                </form>

                <div class="text-center pt-4 border-t border-gray-100 flex items-center justify-center space-x-1.5 text-xs text-gray-400">
                    <span>Already registered?</span>
                    <a href="{{ route('login') }}" class="font-extrabold text-organicGreen hover:underline transition">
                        Log In
                    </a>
                </div>

            </div>

        </div>

    </div>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
