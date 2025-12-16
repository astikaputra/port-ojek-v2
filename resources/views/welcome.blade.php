@extends('layouts.app')

@section('title', 'PORT-OJEK-V2 - Sistem Antrian Ojek Pelabuhan')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                Selamat Datang di <span class="text-port-primary">PORT-OJEK-V2</span>
            </h1>
            <p class="text-lg text-gray-600 mb-8">
                Sistem Antrian Digital untuk Pelayanan Ojek di Pelabuhan
            </p>
            
            <div class="flex justify-center space-x-4">
                <a href="{{ route('kiosk.index') }}" 
                   class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-port-primary hover:bg-port-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-port-primary transition">
                   <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                   </svg>
                   Ambil Antrian
                </a>
                
                <a href="{{ route('display.index') }}" 
                   class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-port-primary bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-port-primary transition border-port-primary">
                   <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                   </svg>
                   Lihat Display
                </a>
            </div>
        </div>

        <!-- Features Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-md bg-port-primary text-white mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Antrian Digital</h3>
                    <p class="text-gray-500">
                        Ambil nomor antrian secara digital tanpa perlu mengantri manual.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-md bg-port-success text-white mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Driver Management</h3>
                    <p class="text-gray-500">
                        Sistem terintegrasi untuk mengelola driver ojek secara real-time.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-md bg-port-info text-white mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Notifikasi Real-time</h3>
                    <p class="text-gray-500">
                        Terima notifikasi via WhatsApp, Telegram, dan Email saat antrian dipanggil.
                    </p>
                </div>
            </div>
        </div>

        <!-- Service Information -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Layanan Tersedia</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-semibold text-lg text-port-primary mb-2">PICKUP TRANSPORTASI</h3>
                    <ul class="space-y-1 text-gray-600">
                        <li>• Drop</li>
                        <li>• Tour</li>
                        <li>• Tirtayatre</li>
                    </ul>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-semibold text-lg text-port-success mb-2">TRANSUP</h3>
                    <ul class="space-y-1 text-gray-600">
                        <li>• Drop</li>
                        <li>• Tour</li>
                        <li>• Tirtayatre</li>
                    </ul>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-semibold text-lg text-port-warning mb-2">SEWA MOTOR</h3>
                    <ul class="space-y-1 text-gray-600">
                        <li>• 110 CC: Rp 80.000</li>
                        <li>• 125 CC: Rp 100.000</li>
                        <li>• 150 CC: Rp 150.000</li>
                        <li>• 160 CC: Rp 150.000</li>
                        <li>• 250 CC: Rp 500.000</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection