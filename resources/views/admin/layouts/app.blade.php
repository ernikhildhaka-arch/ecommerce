<!DOCTYPE html>
<html lang="en" data-theme="light">
  @php
      $storeName = \App\Models\Setting::where('key', 'store_name')->value('value') ?? 'Abhinandan';
  @endphp
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title', $storeName . ' Admin')</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:wght@600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<link rel="stylesheet" href="{{ asset('admin/css/style.css') }}?v={{ time() }}">
@stack('styles')
</head>



<body>
  

{{-- Toast Container for JS alerts --}}
<div id="toast-container"></div>

{{-- Hidden session flash data elements for JS interception --}}
@if(session('success'))
  <div id="session-success-message" style="display: none;">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div id="session-error-message" style="display: none;">{{ session('error') }}</div>
@endif

<div class="shell">

    {{-- SIDEBAR --}}
    @include('admin.layouts.partials.sidebar')

    <div class="main">

        {{-- TOPBAR --}}
        @include('admin.layouts.partials.topbar')

        {{-- PAGE CONTENT --}}
        <div class="content">
            @yield('content')
        </div>

    </div>

</div>

<script src="{{ asset('admin/js/app.js') }}?v={{ time() }}"></script>

@stack('scripts')

</body>
</html>