<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $loket->name }} - Loket</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center">

<div class="w-full max-w-xl bg-gray-800 rounded-2xl shadow-2xl p-8">

    {{-- HEADER --}}
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-blue-400">{{ $loket->name }}</h1>
        <p class="text-gray-400">Kode Loket: {{ $loket->code }}</p>
    </div>

    {{-- CURRENT QUEUE --}}
<div class="bg-gray-900 rounded-xl p-6 text-center mb-6">
    <p class="text-gray-400 mb-2">Antrian Saat Ini</p>

    @if($currentQueue)
        <div class="text-6xl font-mono font-bold text-yellow-400 mb-2">
            {{ $currentQueue->queue_number }}
        </div>

        <span class="inline-block mt-3 px-4 py-1 rounded-full text-sm
            {{ $currentQueue->status == 'called' ? 'bg-red-600' : 'bg-green-600' }}">
            {{ strtoupper($currentQueue->status) }}
        </span>
    @else
        <div class="text-5xl font-bold text-gray-600">—</div>
        <p class="text-gray-500 mt-2">Tidak ada antrian aktif</p>
    @endif
</div>

    {{-- NEXT QUEUE --}}
    <div class="bg-gray-700 rounded-xl p-4 text-center mb-6">
        <p class="text-gray-400">Antrian Berikutnya</p>
        <div class="text-2xl font-mono text-blue-300">
            {{ $nextQueue->queue_number ?? '—' }}
        </div>
    </div>

    {{-- ACTION BUTTONS --}}
    <div class="grid grid-cols-2 gap-4">

        {{-- CALL --}}
        <button
            id="btnCall"
            class="bg-blue-600 hover:bg-blue-700 py-4 rounded-xl font-bold disabled:opacity-40"
            {{ $currentQueue ? 'disabled' : '' }}>
            📣 PANGGIL
        </button>

        {{-- RECALL --}}
        <button
            id="btnRecall"
            class="bg-indigo-600 hover:bg-indigo-700 py-4 rounded-xl font-bold disabled:opacity-40"
            {{ !$currentQueue ? 'disabled' : '' }}>
            🔁 PANGGIL ULANG
        </button>

        {{-- PROCESS --}}
        <button
            id="btnProcess"
            class="bg-green-600 hover:bg-green-700 py-4 rounded-xl font-bold disabled:opacity-40"
            {{ ($currentQueue->status ?? null) !== 'called' ? 'disabled' : '' }}>
            ▶️ PROSES
        </button>

        {{-- FINISH --}}
        <button
            id="btnFinish"
            class="bg-emerald-600 hover:bg-emerald-700 py-4 rounded-xl font-bold disabled:opacity-40"
            {{ ($currentQueue->status ?? null) !== 'processing' ? 'disabled' : '' }}>
            ✅ SELESAI
        </button>

        {{-- SKIP --}}
        <button
            id="btnSkip"
            class="col-span-2 bg-red-600 hover:bg-red-700 py-4 rounded-xl font-bold disabled:opacity-40"
            {{ !$currentQueue ? 'disabled' : '' }}>
            ⏭️ SKIP / NO SHOW
        </button>
    </div>
</div>

<script>
const counterId = {{ $loket->id }}

function post(url) {
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }).then(() => location.reload())
}

document.getElementById('btnCall')?.addEventListener('click', () => {
    post(`/loket/${counterId}/call-next`)
})

document.getElementById('btnProcess')?.addEventListener('click', () => {
    post(`/loket/${counterId}/process`)
})

document.getElementById('btnFinish')?.addEventListener('click', () => {
    post(`/loket/${counterId}/finish`)
})

document.getElementById('btnRecall')?.addEventListener('click', () => {
    post(`/loket/${counterId}/recall`)
})

document.getElementById('btnSkip')?.addEventListener('click', () => {
    post(`/loket/${counterId}/skip`)
})
</script>

</body>
</html>
