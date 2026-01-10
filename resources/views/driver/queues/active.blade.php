@extends('driver.layouts.app')

@section('title', 'Antrian Aktif')

@section('content')
<div class="container py-4">

    <h4 class="mb-4">🚖 Antrian Aktif</h4>

    @if(!$activeQueue)
        <div class="alert alert-info">
            Tidak ada antrian aktif saat ini.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="35%">Kode Antrian</th>
                        <td><strong>{{ $activeQueue->queue_code ?? '-' }}</strong></td>
                    </tr>

                    <tr>
                        <th>Layanan</th>
                        <td>
                            <strong>{{ $activeQueue->service->name ?? 'Unknown Service' }}</strong>
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-primary">
                                {{ strtoupper($activeQueue->status ?? '-') }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Waktu Masuk</th>
                        <td>
                            {{ optional($activeQueue->created_at)->format('H:i') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Dipanggil</th>
                        <td>
                            {{ optional($activeQueue->called_at)->format('H:i:s') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Mulai Diproses</th>
                        <td>
                            {{ optional($activeQueue->processing_at)->format('H:i:s') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Estimasi Selesai</th>
                        <td>
                            {{ optional($activeQueue->estimated_completion_time)->format('H:i') ?? '-' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Menunggu</th>
                        <td>
                            <strong>
                                {{ $activeQueue->created_at
                                    ? $activeQueue->created_at->diffInMinutes(now()) . ' menit'
                                    : '-' }}
                            </strong>
                        </td>
                    </tr>

                    <tr>
                        <th>Durasi Proses</th>
                        <td>
                            <strong>
                                @if($activeQueue->processing_at)
                                    {{ $activeQueue->processing_at->diffInMinutes(now()) }} menit
                                @else
                                    -
                                @endif
                            </strong>
                        </td>
                    </tr>
                </table>
                <div class="mt-4 d-flex gap-2">

                    {{-- STATUS: CALLED → TOMBOL MULAI --}}
                    @if($activeQueue->status === 'called')
                        <form action="{{ route('driver.queues.start', $activeQueue->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                ▶️ Mulai Proses
                            </button>
                        </form>
                    @endif

                    {{-- STATUS: PROCESSING → TOMBOL SELESAI --}}
                    @if($activeQueue->status === 'processing')
                        <form action="{{ route('driver.queues.complete', $activeQueue->id) }}" method="POST">
                            @csrf

                            <input type="hidden" name="actual_amount" value="{{ $activeQueue->amount }}">

                            <button type="submit" class="btn btn-primary">
                                ✅ Selesaikan
                            </button>
                        </form>
                    @endif

                </div>

            </div>
        </div>
    @endif

</div>
@endsection
