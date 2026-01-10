<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PORT-OJEK-V2 - Display Antrian</title>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css'])
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .display-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .marquee {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 15px 0;
            overflow: hidden;
            white-space: nowrap;
            box-sizing: border-box;
        }
        
        .marquee-content {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 30s linear infinite;
            font-size: 1.2rem;
        }
        
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
        
        .queue-number-display {
            font-family: 'Courier New', monospace;
            font-weight: 900;
            letter-spacing: 2px;
        }
        
        .blink {
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
    </style>
</head>
<body class="bg-gray-900">
    <div class="display-container">
        <!-- Header -->
        <div class="bg-gray-800 text-white py-4 px-8 shadow-lg">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <div class="mr-4">
                        <svg class="h-10 w-10 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold">PORT-OJEK-V2</h1>
                        <p class="text-blue-300">Sistem Antrian Ojek Pelabuhan</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold" id="current-time">{{ now()->format('H:i') }}</div>
                    <div class="text-lg" id="current-date">{{ now()->format('l, d F Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Marquee / Ticker -->
        <div class="marquee">
            <div class="marquee-content">
                🚀 SELAMAT DATANG DI PELABUHAN - SISTEM ANTRIAN DIGITAL OJEK - AMBIL ANTRIAN DI KIOSK YANG TERSEDIA - 
                NOMOR ANTRIAN AKAN DIPANGGIL MELALUI DISPLAY INI - TERIMA KASIH ATAS KEPERCAYAAN ANDA 🚀
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Current Queues Section -->
            <div class="mb-12">
                <h2 class="text-4xl font-bold text-white mb-8 text-center">
                    <span class="bg-blue-600 px-6 py-2 rounded-lg">ANTRIAN SEDANG DIPANGGIL</span>
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($currentQueues as $queue)
                    <div class="bg-white rounded-xl shadow-2xl overflow-hidden transform transition-all duration-300 hover:scale-105">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6">
                            <div class="text-center">
                                <div class="text-2xl font-bold mb-2">{{ $queue['counter'] }}</div>
                                <div class="text-sm opacity-90">{{ $queue['status'] }}</div>
                            </div>
                        </div>
                        
                        <div class="p-6 text-center">
                            <div class="queue-number-display text-7xl text-blue-600 mb-4 {{ $queue['status'] == 'Dipanggil' ? 'blink' : '' }}">
                                {{ $queue['queue_number'] }}
                            </div>
                            
                            <div class="text-gray-700 mb-2">
                                <div class="font-semibold">LAYANAN</div>
                                <div class="text-lg">{{ $queue['service_type'] }}</div>
                            </div>
                            
                            <div class="mt-6">
                                @if($queue['status'] == 'Dipanggil')
                                <div class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-full text-sm font-semibold animate-pulse">
                                    ⚡ SEGERA MENUJU LOKET
                                </div>
                                @elseif($queue['status'] == 'Diproses')
                                <div class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">
                                    ✓ SEDANG DIPROSES
                                </div>
                                @else
                                <div class="inline-block bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm font-semibold">
                                    ⏳ MENUNGGU
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Next Queues Section -->
            <div>
                <h2 class="text-3xl font-bold text-white mb-6 text-center">
                    ANTRIAN BERIKUTNYA
                </h2>
                
                <div class="bg-gray-800 rounded-xl p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($nextQueues as $queue)
                        <div class="bg-gray-700 rounded-lg p-4 text-center hover:bg-gray-600 transition">
                            <div class="queue-number-display text-3xl text-yellow-400 mb-2">
                                {{ $queue['number'] }}
                            </div>
                            <div class="text-gray-300 text-sm">
                                {{ $queue['service'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="mt-8 pt-6 border-t border-gray-700">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-white text-center">
                            <div class="p-4 bg-gray-700 rounded-lg">
                                <div class="text-2xl font-bold text-green-400" id="total-queues">24</div>
                                <div class="text-gray-300">Total Antrian Hari Ini</div>
                            </div>
                            <div class="p-4 bg-gray-700 rounded-lg">
                                <div class="text-2xl font-bold text-blue-400" id="active-counters">3</div>
                                <div class="text-gray-300">Loket Aktif</div>
                            </div>
                            <div class="p-4 bg-gray-700 rounded-lg">
                                <div class="text-2xl font-bold text-yellow-400" id="avg-wait-time">15</div>
                                <div class="text-gray-300">Rata-rata Tunggu (menit)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-900 text-gray-400 py-4 px-8 text-center border-t border-gray-800">
            <div class="flex justify-between items-center text-sm">
                <div>
                    <span class="text-blue-400">PORT-OJEK-V2 v2.0.0</span> | Sistem Antrian Digital
                </div>
                <div>
                    Terakhir Update: <span id="last-updated">{{ $lastUpdated }}</span>
                </div>
                <div>
                    <span id="connection-status" class="text-green-400">● TERHUBUNG</span>
                </div>
            </div>
        </div>
    </div>

    <!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Update waktu real-time
        function updateDateTime() {
            const now = new Date();
            
            // Format waktu
            const timeStr = now.getHours().toString().padStart(2, '0') + ':' + 
                           now.getMinutes().toString().padStart(2, '0');
            
            // Format tanggal Indonesia
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                           'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            const dateStr = days[now.getDay()] + ', ' + 
                           now.getDate() + ' ' + 
                           months[now.getMonth()] + ' ' + 
                           now.getFullYear();
            
            document.getElementById('current-time').textContent = timeStr;
            document.getElementById('current-date').textContent = dateStr;
            document.getElementById('last-updated').textContent = 
                now.getHours().toString().padStart(2, '0') + ':' + 
                now.getMinutes().toString().padStart(2, '0') + ':' + 
                now.getSeconds().toString().padStart(2, '0');
        }
        
        // Update setiap detik
        setInterval(updateDateTime, 1000);
        updateDateTime(); // Initial call
        
        // Simulasi update data antrian (nanti diganti dengan WebSocket)
        function simulateQueueUpdate() {
            const counters = ['LOKET 1', 'LOKET 2', 'LOKET 3'];
            const statuses = ['Dipanggil', 'Diproses', 'Menunggu'];
            const services = ['PICKUP - Drop', 'SEWA MOTOR - 125 CC', 'TRANSUP - Tour'];
            
            // Randomly update one counter
            const randomCounter = Math.floor(Math.random() * 3);
            const queueNumber = 'A' + (Math.floor(Math.random() * 50) + 1).toString().padStart(3, '0');
            
            console.log(`Simulasi update: LOKET ${randomCounter + 1} memanggil ${queueNumber}`);
            
            // In real implementation, this will be done via WebSocket
        }
        
        // Simulate every 30 seconds
        setInterval(simulateQueueUpdate, 30000);
        
        // Auto-refresh page every 5 minutes (fallback)
        setTimeout(() => {
            window.location.reload();
        }, 300000);
        
        // Play sound when queue is called (example)
        function playCallSound() {
            // This would be triggered via WebSocket event
            console.log('Playing call sound...');
        }
    });
    </script> -->

    <script>
    async function loadDashboardData() {
        try {
            const res = await fetch('{{ route("kiosk.dashboard-data") }}');
            const data = await res.json();

            // === CURRENT QUEUES ===
            const currentContainer = document.querySelector('.grid.grid-cols-1.md\\:grid-cols-3');
            currentContainer.innerHTML = '';

            data.current.forEach(queue => {
                currentContainer.innerHTML += `
                <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6 text-center">
                        <div class="text-2xl font-bold mb-2">${queue.counter}</div>
                        <div class="text-sm opacity-90">${queue.status}</div>
                    </div>
                    <div class="p-6 text-center">
                        <div class="queue-number-display text-7xl text-blue-600 mb-4 blink">
                            ${queue.queue_number}
                        </div>
                        <div class="text-gray-700">
                            <div class="font-semibold">LAYANAN</div>
                            <div class="text-lg">${queue.service_type}</div>
                        </div>
                    </div>
                </div>`;
            });

            // === NEXT QUEUES ===
            const nextContainer = document.querySelector('.grid.grid-cols-2.md\\:grid-cols-4');
            nextContainer.innerHTML = '';

            data.next.forEach(queue => {
                nextContainer.innerHTML += `
                <div class="bg-gray-700 rounded-lg p-4 text-center">
                    <div class="queue-number-display text-3xl text-yellow-400 mb-2">
                        ${queue.queue_number}
                    </div>
                    <div class="text-gray-300 text-sm">
                        ${queue.service_type}
                    </div>
                </div>`;
            });

            // === STATS ===
            document.getElementById('total-queues').textContent = data.stats.total;
            document.getElementById('active-counters').textContent = data.stats.active_counters;
            document.getElementById('avg-wait-time').textContent = data.stats.avg_wait;

            // Status koneksi
            document.getElementById('connection-status').textContent = '● TERHUBUNG';
            document.getElementById('connection-status').className = 'text-green-400';

        } catch (err) {
            console.error(err);
            document.getElementById('connection-status').textContent = '● TERPUTUS';
            document.getElementById('connection-status').className = 'text-red-400';
        }
    }

// Load awal
loadDashboardData();

// 🔁 Polling tiap 2 detik
setInterval(loadDashboardData, 2000);
</script>

</body>
</html>