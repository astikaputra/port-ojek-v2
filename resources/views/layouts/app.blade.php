<!DOCTYPE html>
<html lang="id">
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- PASTIKAN INI ADA -->
    <title>@yield('title', 'PORT-OJEK-V2')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Header -->
    <header class="bg-port-primary text-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h1 class="text-xl font-bold">PORT-OJEK-V2</h1>
                        <p class="text-sm text-port-secondary">Sistem Antrian Ojek Pelabuhan</p>
                    </div>
                </div>
                
                <nav class="hidden md:flex space-x-4">
                    <a href="{{ route('welcome') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-port-secondary transition">Home</a>
                    <a href="{{ route('kiosk.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-port-secondary transition">Kiosk</a>
                    <a href="{{ route('display.index') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-port-secondary transition">Display</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-port-secondary transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-port-secondary transition">Login</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-sm">&copy; {{ date('Y') }} PORT-OJEK-V2 - Sistem Antrian Ojek Pelabuhan. All rights reserved.</p>
                <p class="text-xs text-gray-400 mt-2">Version 2.0.0 | Laravel {{ app()->version() }}</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    @stack('scripts')
</body>
</html>