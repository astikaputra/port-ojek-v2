@extends('driver.layouts.app')

@section('title', 'Antrian Tersedia')
@section('page-title', 'Antrian Tersedia')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="mb-0">Daftar Antrian Tersedia</h5>
                        <p class="text-muted mb-0">Pilih antrian yang sesuai dengan lokasi Anda</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="badge-earnings">
                            <i class="bi bi-geo-alt me-1"></i>
                            Radius: {{ auth()->user()->driver->max_distance }} km
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('driver.queues.available') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Layanan</label>
                            <select class="form-select" name="service_id">
                                <option value="">Semua Layanan</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" 
                                            {{ request('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Jarak Maks (km)</label>
                            <input type="number" class="form-control" name="max_distance" 
                                   value="{{ request('max_distance', auth()->user()->driver->max_distance) }}" 
                                   min="1" max="50">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Urutkan Berdasarkan</label>
                            <select class="form-select" name="sort_by">
                                <option value="distance" {{ request('sort_by') == 'distance' ? 'selected' : '' }}>Jarak Terdekat</option>
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Waktu Terlama</option>
                                <option value="amount" {{ request('sort_by') == 'amount' ? 'selected' : '' }}>Tarif Tertinggi</option>
                                <option value="priority" {{ request('sort_by') == 'priority' ? 'selected' : '' }}>Prioritas</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-portojek">
                                    <i class="bi bi-funnel me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Queues List -->
@if($queues->isEmpty())
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                <h5 class="text-muted mb-3">Tidak ada antrian tersedia</h5>
                <p class="text-muted mb-4">Semua antrian telah diambil atau belum ada antrian baru</p>
                <button class="btn btn-portojek" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    @foreach($queues as $queue)
    <div class="col-md-4 mb-4">
        <div class="queue-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge bg-primary">{{ $queue->queue_number }}</span>
                    @if($queue->priority > 0)
                        <span class="badge bg-danger ms-1">Prioritas</span>
                    @endif
                </div>
                <div class="text-end">
                    <h5 class="text-success mb-0">Rp {{ number_format($queue->amount, 0, ',', '.') }}</h5>
                    <small class="text-muted">Estimasi: {{ $queue->estimated_wait_time }} menit</small>
                </div>
            </div>
            
            <h6 class="mb-2">{{ $queue->customer_name }}</h6>
            <p class="text-muted small mb-3">
                <i class="bi bi-telephone me-1"></i> {{ $queue->customer_phone }}
                @if($queue->customer_email)
                    <br><i class="bi bi-envelope me-1"></i> {{ $queue->customer_email }}
                @endif
            </p>
            
            <div class="mb-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-geo-alt text-primary me-2"></i>
                    <div>
                        <small class="text-muted">Lokasi Penjemputan</small>
                        <div class="small">{{ $queue->pickup_location ?? 'Tidak tersedia' }}</div>
                    </div>
                </div>
                
                @if(isset($queue['distance']))
                <div class="d-flex align-items-center">
                    <i class="bi bi-signpost text-warning me-2"></i>
                    <div>
                        <small class="text-muted">Jarak dari Anda</small>
                        <div class="small">
                            <strong>{{ $queue['distance']['text'] }}</strong> 
                            ({{ $queue['distance']['estimation'] }})
                        </div>
                    </div>
                </div>
                @endif
            </div>
            
            @if($queue->notes)
            <div class="alert alert-light small mb-3">
                <i class="bi bi-info-circle me-1"></i> {{ $queue->notes }}
            </div>
            @endif
            
            <div class="d-grid gap-2">
                <form action="{{ route('driver.queues.take', $queue->id) }}" method="POST" 
                      onsubmit="return confirm('Ambil antrian {{ $queue->queue_number }}?')">
                    @csrf
                    <button type="submit" class="btn btn-portojek w-100" 
                            {{ auth()->user()->driver->status != 'available' ? 'disabled' : '' }}>
                        <i class="bi bi-hand-thumbs-up me-1"></i> Ambil Antrian
                    </button>
                </form>
                
                <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" 
                        data-bs-target="#queueDetailModal{{ $queue->id }}">
                    <i class="bi bi-eye me-1"></i> Detail
                </button>
            </div>
        </div>
    </div>
    
    <!-- Queue Detail Modal -->
    <div class="modal fade" id="queueDetailModal{{ $queue->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Antrian {{ $queue->queue_number }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informasi Customer</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="40%">Nama</td>
                                    <td><strong>{{ $queue->customer_name }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Telepon</td>
                                    <td>{{ $queue->customer_phone }}</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>{{ $queue->customer_email ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Informasi Antrian</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="40%">No. Antrian</td>
                                    <td><span class="badge bg-primary">{{ $queue->queue_number }}</span></td>
                                </tr>
                                <tr>
                                    <td>Layanan</td>
                                    <td>{{ $queue->service->name ?? 'Unknown' }}</td>
                                </tr>
                                <tr>
                                    <td>Tarif</td>
                                    <td class="text-success">Rp {{ number_format($queue->amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Estimasi Waktu</td>
                                    <td>{{ $queue->estimated_wait_time }} menit</td>
                                </tr>
                                <tr>
                                    <td>Status Pembayaran</td>
                                    <td>
                                        <span class="badge bg-{{ $queue->payment_status == 'paid' ? 'success' : 'warning' }}">
                                            {{ $queue->payment_status }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($queue->pickup_location)
                    <div class="mt-3">
                        <h6>Lokasi Penjemputan</h6>
                        <p class="mb-0">{{ $queue->pickup_location }}</p>
                        @if(isset($queue['distance']))
                        <small class="text-muted">
                            Jarak: {{ $queue['distance']['text'] }} • 
                            Estimasi: {{ $queue['distance']['estimation'] }}
                        </small>
                        @endif
                    </div>
                    @endif
                    
                    @if($queue->notes)
                    <div class="mt-3">
                        <h6>Catatan</h6>
                        <div class="alert alert-light">
                            {{ $queue->notes }}
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <form action="{{ route('driver.queues.take', $queue->id) }}" method="POST" 
                          class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-portojek" 
                                {{ auth()->user()->driver->status != 'available' ? 'disabled' : '' }}>
                            <i class="bi bi-hand-thumbs-up me-1"></i> Ambil Antrian
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
@if($queues->hasPages())
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                {{ $queues->links() }}
            </div>
        </div>
    </div>
</div>
@endif

<!-- Auto Refresh Toggle -->
<div class="row mt-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="autoRefreshToggle" checked>
                    <label class="form-check-label" for="autoRefreshToggle">
                        Auto Refresh (30 detik)
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    // Auto Refresh
    let autoRefreshInterval;
    
    function startAutoRefresh() {
        autoRefreshInterval = setInterval(function() {
            if($('#autoRefreshToggle').is(':checked')) {
                $('#filterForm').submit();
            }
        }, 30000);
    }
    
    function stopAutoRefresh() {
        clearInterval(autoRefreshInterval);
    }
    
    $('#autoRefreshToggle').change(function() {
        if($(this).is(':checked')) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }
    });
    
    // Start auto refresh on page load
    $(document).ready(function() {
        startAutoRefresh();
    });
</script>
@endpush
@endsection