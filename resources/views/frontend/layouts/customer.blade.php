<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Abhinandan Organic</title>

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

    @stack('styles')
</head>
<body class="bg-lightBg font-sans text-gray-800">

<div class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    @include('frontend.customer.sidebar')

    {{-- Main --}}
    <main class="flex-1 flex flex-col overflow-y-auto">

        {{-- Header --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center space-x-4">
                <button onclick="toggleMobileSidebar()" class="md:hidden text-gray-600 text-xl">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center space-x-4">
                <a href="{{ route('customer.notifications') }}" class="p-2 text-gray-400 hover:text-gray-600 relative">
                    <i class="fa-solid fa-bell text-lg"></i>
                    @if(isset($unreadNotifications) && $unreadNotifications > 0)
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    @endif
                </a>
                <a href="{{ route('customer.profile') }}"
                   class="w-9 h-9 rounded-full bg-organicGreen text-white flex items-center justify-center font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </a>
            </div>
        </header>

        {{-- Content --}}
        <div class="p-8 max-w-7xl w-full mx-auto flex-1">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-5 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                    <span><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                    <span><i class="fa-solid fa-circle-exclamation mr-2"></i>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

{{-- Mobile overlay --}}
<div id="mobile-overlay" onclick="toggleMobileSidebar()"
     class="fixed inset-0 bg-black bg-opacity-40 z-20 hidden md:hidden"></div>

<script>
    function toggleMobileSidebar() {
        document.getElementById('customer-sidebar').classList.toggle('-translate-x-full');
        document.getElementById('mobile-overlay').classList.toggle('hidden');
    }
</script>

@stack('scripts')
</body>
</html>