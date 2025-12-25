@extends('layouts.app')

@section('title', 'Kiosk - Ambil Antrian')

@section('content')
<div class="min-h-screen bg-gray-50 py-8" id="kiosk-app">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Kiosk -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                KIOSK AMBIL ANTRIAN (FIXED VERSION)
            </h1>
            <p class="text-gray-600">
                Silakan pilih layanan yang Anda butuhkan
            </p>
            
            <!-- Real-time Status Bar -->
            <div class="mt-4 bg-white rounded-lg shadow p-4 max-w-2xl mx-auto">
                <div class="flex justify-between items-center">
                    <div class="text-left">
                        <div class="text-sm text-gray-500">Waktu Saat Ini</div>
                        <div class="text-xl font-bold text-port-primary" id="current-time">{{ now()->format('H:i') }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-500">Tanggal</div>
                        <div class="text-lg font-semibold" id="current-date">{{ now()->format('d F Y') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Status Sistem</div>
                        <div class="text-lg font-semibold text-green-600" id="system-status">● ONLINE</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Categories -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            @php
                $categories = [
                    'PICKUP_TRANSPORTASI' => [
                        'color' => 'blue',
                        'title' => 'PICKUP TRANSPORTASI',
                        'subtitle' => 'Layanan Antar Jemput'
                    ],
                    'TRANSUP' => [
                        'color' => 'green',
                        'title' => 'TRANSUP',
                        'subtitle' => 'Layanan Transportasi Khusus'
                    ],
                    'SEWA_MOTOR' => [
                        'color' => 'yellow',
                        'title' => 'SEWA MOTOR',
                        'subtitle' => 'Rental Motor Berbagai CC'
                    ],
                ];
            @endphp
            
            @foreach($categories as $categoryKey => $categoryInfo)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-{{ $categoryInfo['color'] }}-500 to-{{ $categoryInfo['color'] }}-600 text-white p-4">
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-lg bg-white bg-opacity-20 flex items-center justify-center mr-3">
                            @if($categoryKey === 'PICKUP_TRANSPORTASI')
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            @elseif($categoryKey === 'TRANSUP')
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            @else
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">{{ $categoryInfo['title'] }}</h3>
                            <div class="text-sm opacity-90">{{ $categoryInfo['subtitle'] }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="p-4">
                    <!-- Service Buttons -->
                    <div class="space-y-3">
                        @foreach($services[$categoryKey] ?? [] as $service)
                        <button class="service-btn w-full text-left p-4 rounded-lg border border-{{ $categoryInfo['color'] }}-200 hover:border-{{ $categoryInfo['color'] }}-400 hover:bg-{{ $categoryInfo['color'] }}-50 transition-all duration-200"
                                data-service-id="{{ $service->id }}"
                                data-service-name="{{ $service->full_name }}"
                                data-service-price="{{ $service->price }}"
                                data-service-time="{{ $service->estimated_time }}">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-md bg-{{ $categoryInfo['color'] }}-100 flex items-center justify-center mr-3">
                                        @if($categoryKey === 'SEWA_MOTOR')
                                        <span class="text-{{ $categoryInfo['color'] }}-600 font-bold text-xs">{{ $service->unit }}</span>
                                        @else
                                        <span class="text-{{ $categoryInfo['color'] }}-600 font-bold">{{ substr($service->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $service->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $service->description }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    @if($service->price)
                                    <div class="font-bold text-lg text-gray-900">
                                        Rp {{ number_format($service->price, 0, ',', '.') }}
                                    </div>
                                    @endif
                                    <div class="text-sm text-gray-500">{{ $service->estimated_time }} menit</div>
                                </div>
                            </div>
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Modals -->
        <!-- Customer Form Modal -->
        <div id="customer-form-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-900">Konfirmasi Layanan</h3>
                        <button id="close-form-btn" class="text-gray-400 hover:text-gray-600">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Selected Service Info -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="font-semibold text-gray-900" id="service-name-display"></div>
                                <div class="text-sm text-gray-500" id="service-description-display"></div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-lg" id="service-price-display"></div>
                                <div class="text-sm text-gray-500" id="service-time-display"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Customer Form -->
                    <form id="customer-form">
                        @csrf
                        <input type="hidden" id="service_id" name="service_id">
                        
                        <div class="space-y-4">
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama (Opsional)
                                </label>
                                <input type="text" id="customer_name" name="customer_name" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-port-primary focus:border-transparent"
                                       placeholder="Nama Anda">
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor HP (Opsional)
                                    </label>
                                    <input type="tel" id="customer_phone" name="customer_phone" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-port-primary focus:border-transparent"
                                           placeholder="0812-3456-7890">
                                </div>
                                <div>
                                    <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-1">
                                        Email (Opsional)
                                    </label>
                                    <input type="email" id="customer_email" name="customer_email" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-port-primary focus:border-transparent"
                                           placeholder="email@contoh.com">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8 flex justify-end space-x-3">
                            <button type="button" id="cancel-form-btn" 
                                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                                Batal
                            </button>
                            <button type="submit" id="submit-btn"
                                    class="px-6 py-2 bg-port-primary text-white rounded-lg hover:bg-port-secondary transition font-semibold flex items-center">
                                <span>Ambil Nomor Antrian</span>
                                <svg id="submit-spinner" class="h-5 w-5 ml-2 hidden animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Queue Result Modal -->
        <div id="queue-result-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full mx-4">
                <div class="p-8">
                    <!-- Success Icon -->
                    <div class="text-center mb-6">
                        <div class="mx-auto h-16 w-16 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Queue Info -->
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">ANTRIAN ANDA TELAH DICETAK</h3>
                        <p class="text-gray-600 mb-4">Simpan tiket ini dan tunggu panggilan</p>
                        
                        <div class="bg-port-primary text-white py-4 rounded-lg mb-4">
                            <div class="text-sm">NOMOR ANTRIAN ANDA</div>
                            <div class="text-5xl font-bold tracking-wider queue-number" id="result-queue-number"></div>
                        </div>
                        
                        <div class="text-left bg-gray-50 p-4 rounded-lg space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Layanan:</span>
                                <span class="font-semibold" id="result-service-name"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Waktu:</span>
                                <span class="font-semibold" id="result-queue-time"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Estimasi Tunggu:</span>
                                <span class="font-semibold text-port-primary" id="result-estimated-wait"></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Instructions -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8">
                        <h4 class="font-semibold text-yellow-800 mb-2">Instruksi Penting:</h4>
                        <ul class="text-sm text-yellow-700 space-y-1">
                            <li>• Tunggu di area tunggu yang tersedia</li>
                            <li>• Perhatikan monitor display untuk panggilan antrian</li>
                            <li>• Siapkan nomor antrian ketika dipanggil</li>
                            <li>• Hubungi petugas jika ada pertanyaan</li>
                        </ul>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex justify-center space-x-4">
                        <button id="print-btn" 
                                class="px-6 py-2 bg-port-primary text-white rounded-lg hover:bg-port-secondary transition font-semibold flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Ulang
                        </button>
                        <button id="new-queue-btn" 
                                class="px-6 py-2 border border-port-primary text-port-primary rounded-lg hover:bg-gray-50 transition font-semibold">
                            Ambil Antrian Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Instructions -->
        <div class="mt-8 text-center text-sm text-gray-500">
            <p>Sentuh layar untuk memilih layanan. Tiket akan otomatis tercetak setelah Anda mengambil nomor antrian.</p>
            <p class="mt-1">Untuk bantuan, hubungi petugas di loket informasi.</p>
        </div>
    </div>
</div>

<script>
// Simple JavaScript tanpa framework
document.addEventListener('DOMContentLoaded', function() {
    console.log('Kiosk loaded');
    
    // Elements
    const serviceButtons = document.querySelectorAll('.service-btn');
    const customerFormModal = document.getElementById('customer-form-modal');
    const queueResultModal = document.getElementById('queue-result-modal');
    const closeFormBtn = document.getElementById('close-form-btn');
    const cancelFormBtn = document.getElementById('cancel-form-btn');
    const customerForm = document.getElementById('customer-form');
    const submitBtn = document.getElementById('submit-btn');
    const submitSpinner = document.getElementById('submit-spinner');
    const printBtn = document.getElementById('print-btn');
    const newQueueBtn = document.getElementById('new-queue-btn');
    
    // Current selected service
    let selectedService = null;
    
    // Service button click handlers
    serviceButtons.forEach(button => {
        button.addEventListener('click', function() {
            console.log('Service button clicked');
            
            selectedService = {
                id: this.getAttribute('data-service-id'),
                name: this.getAttribute('data-service-name'),
                price: this.getAttribute('data-service-price'),
                time: this.getAttribute('data-service-time')
            };
            
            // Update form display
            document.getElementById('service_id').value = selectedService.id;
            document.getElementById('service-name-display').textContent = selectedService.name;
            
            const priceDisplay = selectedService.price && selectedService.price !== '0' 
                ? 'Rp ' + parseInt(selectedService.price).toLocaleString('id-ID') 
                : 'GRATIS';
            
            document.getElementById('service-price-display').textContent = priceDisplay;
            document.getElementById('service-price-display').className = selectedService.price && selectedService.price !== '0'
                ? 'font-bold text-lg text-gray-900' 
                : 'font-bold text-lg text-green-600';
            
            document.getElementById('service-time-display').textContent = 'Estimasi: ' + selectedService.time + ' menit';
            
            // Show modal
            customerFormModal.classList.remove('hidden');
        });
    });
    
    // Close modal buttons
    closeFormBtn.addEventListener('click', function() {
        customerFormModal.classList.add('hidden');
    });
    
    cancelFormBtn.addEventListener('click', function() {
        customerFormModal.classList.add('hidden');
    });
    
    // Form submission
    customerForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        console.log('Form submitted');
        
        // Show loading
        submitBtn.disabled = true;
        submitSpinner.classList.remove('hidden');
        
        try {
            // Get form data
            const formData = new FormData(this);
            
            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // Send request
            const response = await fetch('{{ route("kiosk.take-number") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            
            const result = await response.json();
            console.log('Response:', result);
            
            // if (result.success) {
            //     // Show success modal
            //     document.getElementById('result-queue-number').textContent = result.queue.queue_number;
            //     document.getElementById('result-service-name').textContent = result.queue.service_name;
            //     document.getElementById('result-queue-time').textContent = result.queue.created_at;
            //     document.getElementById('result-estimated-wait').textContent = result.queue.estimated_wait_time_formatted;
                
            //     // Hide customer form, show result
            //     customerFormModal.classList.add('hidden');
            //     queueResultModal.classList.remove('hidden');
                
            //     // Reset form
            //     customerForm.reset();
            // } 
            if (result.success) {
            // Tampilkan data hasil
            document.getElementById('result-queue-number').textContent = result.queue.queue_number;
            document.getElementById('result-service-name').textContent = result.queue.service_name;
            document.getElementById('result-queue-time').textContent = result.queue.created_at;
            document.getElementById('result-estimated-wait').textContent = result.queue.estimated_wait_time_formatted;

            // Tutup form, tampilkan modal hasil
            customerFormModal.classList.add('hidden');
            queueResultModal.classList.remove('hidden');

            // 🔥 AUTO PRINT (opsional kalau sudah cetak via Python, ini bisa di-skip)
            // window.print();

            // 🔁 AUTO REDIRECT KE LAYAR KIOSK
            setTimeout(() => {
                window.location.href = '{{ route("kiosk.index") }}';
            }, 3000); // 3 detik setelah cetak
        }

            else {
                alert(result.message || 'Gagal mengambil antrian');
                if (result.errors) {
                    console.error('Errors:', result.errors);
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
        } finally {
            // Hide loading
            submitBtn.disabled = false;
            submitSpinner.classList.add('hidden');
        }
    });
    
    // Print button
    printBtn.addEventListener('click', function() {
        window.print();
    });
    
    // New queue button
    newQueueBtn.addEventListener('click', function() {
        queueResultModal.classList.add('hidden');
        selectedService = null;
    });
    
    // Close modals on outside click
    window.addEventListener('click', function(e) {
        if (e.target === customerFormModal) {
            customerFormModal.classList.add('hidden');
        }
        if (e.target === queueResultModal) {
            queueResultModal.classList.add('hidden');
        }
    });
    
    // Escape key to close modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            customerFormModal.classList.add('hidden');
            queueResultModal.classList.add('hidden');
        }
    });
    
    // Update time every minute
    function updateTime() {
        const now = new Date();
        const timeElement = document.getElementById('current-time');
        const dateElement = document.getElementById('current-date');
        
        if (timeElement) {
            timeElement.textContent = now.getHours().toString().padStart(2, '0') + ':' + 
                                     now.getMinutes().toString().padStart(2, '0');
        }
        
        if (dateElement) {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            dateElement.textContent = now.toLocaleDateString('id-ID', options);
        }
    }
    
    updateTime();
    setInterval(updateTime, 60000);
    
    // Test button clicks
    console.log('Service buttons found:', serviceButtons.length);
    console.log('Form modal:', customerFormModal ? 'Found' : 'Not found');
});
</script>

<style>
.service-btn {
    transition: all 0.2s ease;
    cursor: pointer;
}

.service-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.queue-number {
    font-family: 'Courier New', monospace;
    letter-spacing: 2px;
}

/* PERBAIKAN: Gunakan !important untuk override */
.hidden {
    display: none !important;
}

.fixed {
    position: fixed;
}

.inset-0 {
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
}

.z-50 {
    z-index: 50;
}

.bg-gray-500 {
    background-color: #6b7280;
}

.bg-opacity-75 {
    --tw-bg-opacity: 0.75;
}

.flex {
    display: flex;
}

.items-center {
    align-items: center;
}

.justify-center {
    justify-content: center;
}
</style>
@endsection