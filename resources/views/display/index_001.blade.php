<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Display Antrian</title>

    @vite(['resources/js/app.js','resources/css/app.css'])

    <style>
        body {
            margin: 0;
            background: #0f172a;
            font-family: Inter, sans-serif;
        }
        .blink {
            animation: blink 1s infinite;
        }
        @keyframes blink {
            50% { opacity: .4 }
        }
    </style>
</head>
<body>

<div class="min-h-screen p-10">
    <h1 class="text-white text-4xl font-bold text-center mb-10">
        ANTRIAN SEDANG DIPANGGIL
    </h1>

    <!-- 🔥 INI YANG DI-UPDATE REALTIME -->
    <div id="current-queues" class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- JS inject -->
    </div>
</div>

<script>
/* ===============================
   ECHO + REVERB
================================ */
window.Echo.channel('queue-display')
.listen('.QueueCalled', (e) => {
    console.log('🔥 EVENT MASUK:', e);
    updateDisplay(e);
    speak(e);
});

/* ===============================
   RENDER QUEUE
================================ */
const container = document.getElementById('current-queues');

function renderQueue(queue) {
    return `
    <div class="bg-white rounded-xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-5 text-center">
            <div class="text-xl font-bold">${queue.counter_name}</div>
            <div class="text-sm opacity-80">DIPANGGIL</div>
        </div>

        <div class="p-6 text-center">
            <div class="text-7xl font-black text-blue-600 blink mb-4">
                ${queue.queue_number}
            </div>

            <div class="text-gray-700">
                <div class="font-semibold">DRIVER</div>
                <div class="text-lg">${queue.driver_name}</div>
            </div>
        </div>
    </div>
    `;
}

/* ===============================
   UPDATE DOM REALTIME
================================ */
function updateDisplay(queue) {
    // Tambah paling depan
    container.insertAdjacentHTML('afterbegin', renderQueue(queue));

    // Maksimal 3 kartu
    while (container.children.length > 3) {
        container.lastElementChild.remove();
    }
}

/* ===============================
   AUDIO PANGGILAN
================================ */
function speak(queue) {
    if (!('speechSynthesis' in window)) return;

    const text =
        `Nomor antrian ${queue.queue_number}, silakan menuju ${queue.counter_name}, bersama driver ${queue.driver_name}`;

    const utter = new SpeechSynthesisUtterance(text);
    utter.lang = 'id-ID';
    utter.rate = 0.9;
    utter.pitch = 1;

    speechSynthesis.cancel();
    speechSynthesis.speak(utter);
}
</script>

</body>
</html>
