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
    transition: all .5s ease;
}
.queue-card.show {
    opacity: 1;
    transform: translateY(0);
}
.driver-name {
    font-size: 2rem;
    color: #ffc107;
}
</style>
</head>
<body>

<h1>📢 ANTRIAN SAAT INI</h1>

<div id="queueContainer">
@foreach($queues as $queue)
    <div class="queue-card show" id="queue-{{ $queue->queue_number }}">
        <div>{{ $queue->queue_number }}</div>
        <div style="font-size:2rem">{{ $queue->counter->name ?? '-' }}</div>
        <div class="driver-name">{{ $queue->driver->name ?? '-' }}</div>
    </div>
@endforeach
</div>

<script>
/* ===============================
   AUTO AUDIO ENGINE (NO CLICK)
================================ */

let audioCtx = null;

function initAudio() {
    if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        // silent unlock
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        gain.gain.value = 0.001;
        osc.connect(gain).connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.02);
        console.log('🔊 Audio unlocked');
    }
}

function speak(text) {
    speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(text);
    u.lang = 'id-ID';
    u.rate = 0.9;
    u.volume = 1;
    speechSynthesis.speak(u);
}

/* AUTO INIT on load */
window.addEventListener('load', initAudio);

/* ===============================
   REALTIME LISTENER (REVERB)
================================ */

window.Echo
    .channel('queue-display')
    .listen('.QueueCalled', (data) => {
        console.log('🔥 EVENT MASUK:', data);

        // TAMPILKAN / UPDATE
        let el = document.getElementById('queue-' + data.queue_number);
        if (!el) {
            el = document.createElement('div');
            el.className = 'queue-card';
            el.id = 'queue-' + data.queue_number;
            el.innerHTML = `
                <div>${data.queue_number}</div>
                <div style="font-size:2rem">${data.counter_name}</div>
                <div class="driver-name">${data.driver_name}</div>
            `;
            document.getElementById('queueContainer').prepend(el);
            setTimeout(()=> el.classList.add('show'), 50);
        }

        // 🔊 AUTO VOICE
        const kalimat =
            `Nomor antrian ${data.queue_number}, ` +
            `silakan menuju ${data.counter_name}, ` +
            `bersama ${data.driver_name}`;

        speak(kalimat);
    });
</script>

</body>
</html>
