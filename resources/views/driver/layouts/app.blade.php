<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PORT-OJEK Driver')</title>
    
    <!-- Vite CSS -->
    @vite(['resources/css/driver.css'])
    
    @stack('styles')
</head>
<body>
    <!-- ... konten layout ... -->
    
    <!-- Vite JavaScript -->
    @vite(['resources/js/driver.js'])
    
    @stack('scripts')
</body>
</html>