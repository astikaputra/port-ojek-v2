<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PORT-OJEK Driver')</title>

    @vite(['resources/css/driver.css'])

    @stack('styles')
</head>
<body>

    {{-- HEADER --}}
    <div class="container-fluid">
        <div class="row bg-dark text-white p-3">
            <div class="col">
                <strong>PORT-OJEK DRIVER</strong>
            </div>
            <div class="col text-end">
                {{ auth()->user()->name ?? '' }}
            </div>
        </div>
    </div>

    {{-- 🔥 INI WAJIB --}}
    <main class="container my-4">
        @yield('content')
    </main>

    @vite(['resources/js/driver.js'])

    @stack('scripts')
</body>
</html>
