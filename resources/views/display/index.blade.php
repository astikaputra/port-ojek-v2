<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Display Antrian</title>

    @vite(['resources/js/app.js'])

    <style>
        body {
            background: #000;
            color: #fff;
            font-family: Arial, sans-serif;
            overflow: hidden;
        }

        h1 {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 40px;
        }

        .queue-card {
            font-size: 5rem;
            padding: 2rem;
            margin-bottom: 1.5rem;
            background: #111;
            border-radius: 20px;
            text-align: center;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.5s ease;
        }

        .queue-card.show {
            opacity: 1;
            transform: translateY(0);
        }

        .driver-name {
            font-size: 2rem;
            color: #ffc107;
        }

        #enableAudio {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            padding: 10px 20px;
            font-size: 1rem;
        }
    </style>
</head>
<body>

<h1>📢 ANTRIAN SAAT INI</h1>

<div id="queueContainer">
    @foreach($queues as $queue)
        <div class="queue-card show">
            <div>{{ $queue->queue_number }}</div>
            <div style="font-size:2rem">{{ $queue->counter->name ?? '-' }}</div>
            <div class="driver-name">{{ $queue->driver->name ?? '-' }}</div>
        </div>
    @endforeach
</div>

<button id="enableAudio">🔊 Aktifkan Suara</button>

<script>
/* =====================================================
   AUDIO GLOBAL STATE
===================================================== */
let audioEnabled = false;
let audioContext = null;
let dingBuffer = null;

/* =====================================================
   LOAD AUDIO BUFFER
===================================================== */
async function loadDing() {
    const res = await fetch('/audio/ding.mp3');
    const arrayBuffer = await res.arrayBuffer();
    dingBuffer = await audioContext.decodeAudioData(arrayBuffer);
}

/* =====================================================
   PLAY DING
===================================================== */
function playDing() {
    if (!dingBuffer) return;

    const source = audioContext.createBufferSource();
    source.buffer = dingBuffer;
    source.connect(audioContext.destination);
    source.start(0);
}

/* =====================================================
   ENABLE AUDIO
===================================================== */
document.getElementById('enableAudio').addEventListener('click', async () => {
    audioContext = new (window.AudioContext || window.webkitAudioContext)();
    await audioContext.resume();
    await loadDing();

    audioEnabled = true;
    playDing();

    const test = new SpeechSynthesisUtterance('Audio telah diaktifkan');
    test.lang = 'id-ID';
    speechSynthesis.speak(test);

    document.getElementById('enableAudio').remove();
    console.log('Audio enabled');
});

/* =====================================================
   CALL AUDIO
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
   DOM UPDATE (INI YANG FIX!)
===================================================== */
const container = document.getElementById('queueContainer');

function renderQueue(data) {
    const el = document.createElement('div');
    el.className = 'queue-card';

    el.innerHTML = `
        <div>${data.queue_number}</div>
        <div style="font-size:2rem">${data.counter_name}</div>
        <div class="driver-name">${data.driver_name}</div>
    `;

    container.prepend(el);

    requestAnimationFrame(() => el.classList.add('show'));

    // maksimal 3 kartu
    while (container.children.length > 3) {
        container.lastElementChild.remove();
    }
}

/* =====================================================
   WAIT ECHO
===================================================== */
function waitForEcho(cb) {
    if (window.Echo) cb();
    else setTimeout(() => waitForEcho(cb), 300);
}

document.addEventListener('DOMContentLoaded', () => {
    waitForEcho(() => {
        console.log('🟢 Echo siap, subscribe channel');

        window.Echo
            .channel('queue-display')
            .listen('.QueueCalled', (data) => {
                console.log('🔥 EVENT MASUK:', data);

                renderQueue(data);   // 🔥 ANGKA BERUBAH DISINI
                playCall(
                    data.queue_number,
                    data.counter_name,
                    data.driver_name
                );
            });
    });
});
</script>

</body>
</html>
