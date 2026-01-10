@extends('driver.layouts.app')

@section('title', 'Dashboard Driver')
@section('page-title', 'Dashboard')

@php
    $driver = auth()->user()->driver;
    $activeQueue = $driver->current_queue;
    $todayStats = $driver->getTodayStats();
@endphp

@section('content')
<div class="row">
    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Antrian</h6>
                        <h3 class="mb-0">{{ $driver->total_rides }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="bi bi-list-check text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <small class="text-muted">
                    {{ $driver->completed_rides }} selesai • {{ $driver->cancelled_rides }} batal
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Rating</h6>
                        <h3 class="mb-0">{{ number_format($driver->rating, 1) }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="bi bi-star-fill text-warning" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <small class="text-muted">
                    Berdasarkan {{ $driver->completed_rides }} antrian
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Hari Ini</h6>
                        <h3 class="mb-0">Rp {{ number_format($driver->today_earnings, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="bi bi-cash-coin text-success" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <small class="text-muted">
                    {{ $todayStats['completed'] ?? 0 }} antrian selesai
                </small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Pendapatan</h6>
                        <h3 class="mb-0">Rp {{ number_format($driver->total_earnings, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="bi bi-wallet2 text-info" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <small class="text-muted">
                    Sejak {{ $driver->joined_date->format('d M Y') }}
                </small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Active Queue -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Antrian Aktif</h5>
                @if($activeQueue)
                    <span class="badge bg-warning">Sedang Berjalan</span>
                @endif
            </div>
            <div class="card-body">
                @if($activeQueue)
                    <div class="text-center mb-4">
                        <div class="display-1 text-primary mb-3">{{ $activeQueue->queue_number }}</div>
                        <h5>{{ $activeQueue->customer_name }}</h5>
                        <p class="text-muted mb-0">{{ $activeQueue->customer_phone }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">Detail Layanan</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Layanan</span>
                            <strong>{{ $activeQueue->service->name ?? 'Unknown' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Estimasi Waktu</span>
                            <strong>{{ $activeQueue->estimated_wait_time }} menit</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Tarif</span>
                            <strong class="text-success">Rp {{ number_format($activeQueue->amount, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        @if($activeQueue->status == 'called')
                            <button class="btn btn-portojek" data-bs-toggle="modal" 
                                    data-bs-target="#startQueueModal">
                                <i class="bi bi-play-circle me-1"></i> Mulai Proses
                            </button>
                        @elseif($activeQueue->status == 'processing')
                            <button class="btn btn-success" data-bs-toggle="modal" 
                                    data-bs-target="#completeQueueModal">
                                <i class="bi bi-check-circle me-1"></i> Selesaikan
                            </button>
                            <button class="btn btn-portojek-outline" data-bs-toggle="modal" 
                                    data-bs-target="#cancelQueueModal">
                                <i class="bi bi-x-circle me-1"></i> Batalkan
                            </button>
                        @endif
                        
                        <a href="{{ route('driver.queues.active') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-right-circle me-1"></i> Detail Lengkap
                        </a>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-clock-history display-1 text-muted mb-3"></i>
                        <h5 class="text-muted mb-3">Tidak ada antrian aktif</h5>
                        <p class="text-muted mb-4">Ambil antrian untuk mulai bekerja</p>
                        <form action="{{ route('driver.queues.take') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-portojek">
                                <i class="bi bi-plus-circle me-1"></i> Ambil Antrian
                            </button>
                        </form>                        
                        <!-- <a href="{{ route('driver.queues.available') }}" class="btn btn-portojek">
                            <i class="bi bi-plus-circle me-1"></i> Ambil Antrian
                        </a> -->
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Today's Summary -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Ringkasan Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-6 text-center">
                        <div class="p-3 bg-primary bg-opacity-10 rounded mb-2">
                            <i class="bi bi-check-circle-fill text-primary" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="mb-0">{{ $todayStats['completed'] ?? 0 }}</h4>
                        <small class="text-muted">Selesai</small>
                    </div>
                    <div class="col-6 text-center">
                        <div class="p-3 bg-danger bg-opacity-10 rounded mb-2">
                            <i class="bi bi-x-circle-fill text-danger" style="font-size: 1.5rem;"></i>
                        </div>
                        <h4 class="mb-0">{{ $todayStats['cancelled'] ?? 0 }}</h4>
                        <small class="text-muted">Dibatalkan</small>
                    </div>
                </div>
                
                <h6 class="text-muted mb-3">Pendapatan Per Antrian</h6>
                @if($todayStats['queues'] && count($todayStats['queues']) > 0)
                    @foreach($todayStats['queues'] as $queue)
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                            <div>
                                <strong>{{ $queue['queue_number'] }}</strong>
                                <div class="small text-muted">{{ $queue['customer_name'] }}</div>
                            </div>
                            <div class="text-end">
                                <div class="text-success">Rp {{ number_format($queue['commission'], 0, ',', '.') }}</div>
                                <div class="small text-muted">{{ $queue['completed_at'] }}</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <p class="text-muted mb-0">Belum ada antrian hari ini</p>
                    </div>
                @endif
                
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total Komisi Hari Ini</strong>
                        <h5 class="text-success mb-0">Rp {{ number_format($driver->today_earnings, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Actions -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('driver.queues.available') }}" class="card text-center text-decoration-none">
                            <div class="card-body">
                                <i class="bi bi-plus-circle display-6 text-primary mb-3"></i>
                                <h6>Ambil Antrian</h6>
                                <small class="text-muted">Lihat antrian tersedia</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('driver.queues.history') }}" class="card text-center text-decoration-none">
                            <div class="card-body">
                                <i class="bi bi-clock-history display-6 text-warning mb-3"></i>
                                <h6>Riwayat</h6>
                                <small class="text-muted">Lihat riwayat antrian</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('driver.profile.index') }}" class="card text-center text-decoration-none">
                            <div class="card-body">
                                <i class="bi bi-person-circle display-6 text-info mb-3"></i>
                                <h6>Profil</h6>
                                <small class="text-muted">Kelola profil driver</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('driver.settings.index') }}" class="card text-center text-decoration-none">
                            <div class="card-body">
                                <i class="bi bi-gear display-6 text-secondary mb-3"></i>
                                <h6>Pengaturan</h6>
                                <small class="text-muted">Pengaturan akun</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start Queue Modal -->
@if($activeQueue && $activeQueue->status == 'called')
<div class="modal fade" id="startQueueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mulai Proses Antrian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.queues.start', $activeQueue->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Konfirmasi untuk memulai proses antrian <strong>{{ $activeQueue->queue_number }}</strong></p>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" name="notes" rows="2" 
                                  placeholder="Contoh: Sudah sampai di lokasi..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-portojek">Mulai Proses</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Complete Queue Modal -->
@if($activeQueue && $activeQueue->status == 'processing')
<div class="modal fade" id="completeQueueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Selesaikan Antrian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.queues.complete', $activeQueue->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jumlah Bayar</label>
                        <input type="number" class="form-control" name="actual_amount" 
                               value="{{ $activeQueue->amount }}" min="0" required>
                        <small class="text-muted">Biarkan sesuai tarif jika tidak ada perubahan</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Rating Customer</label>
                            <select class="form-select" name="customer_rating">
                                <option value="">Pilih rating</option>
                                <option value="5">⭐ ⭐ ⭐ ⭐ ⭐ (5)</option>
                                <option value="4">⭐ ⭐ ⭐ ⭐ (4)</option>
                                <option value="3">⭐ ⭐ ⭐ (3)</option>
                                <option value="2">⭐ ⭐ (2)</option>
                                <option value="1">⭐ (1)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catatan</label>
                            <input type="text" class="form-control" name="notes" 
                                   placeholder="Catatan tambahan">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Selesaikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Cancel Queue Modal -->
@if($activeQueue && in_array($activeQueue->status, ['called', 'processing']))
<div class="modal fade" id="cancelQueueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Batalkan Antrian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.queues.cancel', $activeQueue->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-danger">Apakah Anda yakin ingin membatalkan antrian <strong>{{ $activeQueue->queue_number }}</strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Pembatalan *</label>
                        <textarea class="form-control" name="reason" rows="3" required 
                                  placeholder="Masukkan alasan pembatalan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection