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
                
                
                <div id="currentQueueContainer" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- realtime injected here -->
                </div>

               
            </div>

            <!-- Next Queues Section -->
            <div>
                <h2 class="text-3xl font-bold text-white mb-6 text-center">
                    ANTRIAN BERIKUTNYA
                </h2>
                
                <div class="bg-gray-800 rounded-xl p-6">
                <div id="nextQueueContainer" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- realtime injected -->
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
                    Terakhir Update: <span id="last-updated">--:--:--</span>
                </div>
                <div>
                    <span id="connection-status" class="text-green-400">● TERHUBUNG</span>
                </div>
            </div>
        </div>
    </div>

<script>
/* =====================================================
   AUDIO STATE
===================================================== */
let audioEnabled = false;
let audioContext = null;
let dingBuffer = null;

/* =====================================================
   LOAD DING
===================================================== */
async function loadDing() {
    const res = await fetch('/audio/ding.mp3');
    const arrayBuffer = await res.arrayBuffer();
    dingBuffer = await audioContext.decodeAudioData(arrayBuffer);
}

function playDing() {
    if (!dingBuffer) return;
    const source = audioContext.createBufferSource();
    source.buffer = dingBuffer;
    source.connect(audioContext.destination);
    source.start();
}

/* =====================================================
   ENABLE AUDIO (USER CLICK)
===================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.createElement('button');
    btn.textContent = '🔊 Aktifkan Suara';
    btn.className = 'fixed bottom-6 right-6 bg-blue-600 text-white px-6 py-3 rounded-xl shadow-lg z-50';
    document.body.appendChild(btn);

    btn.onclick = async () => {
        audioContext = new (window.AudioContext || window.webkitAudioContext)();
        await audioContext.resume();
        await loadDing();

        audioEnabled = true;
        playDing();

        const test = new SpeechSynthesisUtterance('Audio telah diaktifkan');
        test.lang = 'id-ID';
        speechSynthesis.speak(test);

        btn.remove();
        console.log('Audio enabled');
    };
});

/* =====================================================
   PLAY CALL AUDIO
===================================================== */
async function playCall(queue, counter, driver) {
    if (!audioEnabled || !audioContext) return;

    if (audioContext.state !== 'running') {
        await audioContext.resume();
    }

    playDing();

    setTimeout(() => {
        const text = `Nomor antrian ${queue}, silakan menuju ${counter}, bersama driver ${driver}`;
        const utter = new SpeechSynthesisUtterance(text);
        utter.lang = 'id-ID';
        utter.rate = 0.9;

        speechSynthesis.cancel();
        speechSynthesis.speak(utter);

        console.log('Speak:', text);
    }, 600);
}

/* =====================================================
   DOM RENDER CURRENT QUEUE (TAILWIND VERSION)
===================================================== */
const container = document.getElementById('currentQueueContainer');

function renderQueue(data) {
    const card = document.createElement('div');
    card.className =
        'bg-white rounded-xl shadow-2xl overflow-hidden transform transition-all duration-500 scale-90 opacity-0';

    card.innerHTML = `
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6 text-center">
            <div class="text-2xl font-bold mb-1">${data.counter_name ?? '-'}</div>
            <div class="text-sm opacity-90">Dipanggil</div>
        </div>

        <div class="p-6 text-center">
            <div class="queue-number-display text-7xl text-blue-600 mb-4 blink">
                ${data.queue_number}
            </div>

            <div class="text-gray-700 mb-2">
                <div class="font-semibold">DRIVER</div>
                <div class="text-lg">${data.driver_name ?? '-'}</div>
            </div>

            <div class="mt-4">
                <span class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-full animate-pulse">
                    ⚡ SEGERA MENUJU LOKET
                </span>
            </div>
        </div>
    `;

    container.prepend(card);

    requestAnimationFrame(() => {
        card.classList.remove('scale-90', 'opacity-0');
        card.classList.add('scale-100', 'opacity-100');
    });

    // maksimal 3 antrian
    while (container.children.length > 3) {
        container.lastElementChild.remove();
    }
}

/* =====================================================
   WAIT FOR ECHO
===================================================== */
function waitForEcho(cb) {
    if (window.Echo) cb();
    else setTimeout(() => waitForEcho(cb), 300);
}

/* =====================================================
   REALTIME SUBSCRIBE
===================================================== */
document.addEventListener('DOMContentLoaded', () => {
    waitForEcho(() => {
        console.log('🟢 Echo siap, subscribe channel');

        Echo.channel('queue-display')
            .listen('.QueueCalled', (data) => {
                console.log('🔥 EVENT MASUK:', data);

                renderQueue(data); // ✅ ANGKA LANGSUNG BERUBAH
                playCall(
                    data.queue_number,
                    data.counter_name,
                    data.driver_name
                );
            });
    });
});

const nextContainer = document.getElementById('nextQueueContainer');

function renderNextQueues(queues) {
    nextContainer.innerHTML = '';

    queues.forEach(q => {
        nextContainer.innerHTML += `
            <div class="bg-gray-700 rounded-lg p-4 text-center">
                <div class="queue-number-display text-3xl text-yellow-400 mb-2">
                    ${q.queue_number}
                </div>
                <div class="text-gray-300 text-sm">
                    ${q.service_type}
                </div>
            </div>
        `;
    });
}
</script>


</body>
</html>