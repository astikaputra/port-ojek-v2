@extends('driver.layouts.app')

@section('title', 'Antrian Aktif')
@section('page-title', 'Antrian Aktif')

@php
    $activeQueue = auth()->user()->driver->current_queue;
@endphp

@section('content')
@if(!$activeQueue)
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-clock-history display-1 text-muted mb-3"></i>
                <h5 class="text-muted mb-3">Tidak ada antrian aktif</h5>
                <p class="text-muted mb-4">Ambil antrian untuk mulai bekerja</p>
                <a href="{{ route('driver.queues.available') }}" class="btn btn-portojek">
                    <i class="bi bi-plus-circle me-1"></i> Ambil Antrian
                </a>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    <!-- Queue Details -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Antrian #{{ $activeQueue->queue_number }}</h5>
                    <div>
                        <span class="badge bg-{{ $activeQueue->status == 'called' ? 'warning' : 'info' }}">
                            {{ $activeQueue->status == 'called' ? 'Menunggu Diproses' : 'Sedang Diproses' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Customer</h6>
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="driver-avatar me-3">
                                    {{ substr($activeQueue->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $activeQueue->customer_name }}</h5>
                                    <div class="text-muted">
                                        <i class="bi bi-telephone me-1"></i> {{ $activeQueue->customer_phone }}
                                    </div>
                                </div>
                            </div>
                            
                            @if($activeQueue->customer_email)
                            <div class="mb-2">
                                <i class="bi bi-envelope me-2"></i>
                                <span>{{ $activeQueue->customer_email }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6>Informasi Layanan</h6>
                        <table class="table table-sm">
                            <tr>
                                <td width="40%">Layanan</td>
                                <td><strong>{{ $activeQueue->service->name ?? 'Unknown' }}</strong></td>
                            </tr>
                            <tr>
                                <td>Tarif</td>
                                <td class="text-success">
                                    <strong>Rp {{ number_format($activeQueue->amount, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td>Estimasi Waktu</td>
                                <td>{{ $activeQueue->estimated_wait_time }} menit</td>
                            </tr>
                            <tr>
                                <td>Status Pembayaran</td>
                                <td>
                                    <span class="badge bg-{{ $activeQueue->payment_status == 'paid' ? 'success' : 'warning' }}">
                                        {{ $activeQueue->payment_status }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6>Lokasi Penjemputan</h6>
                        @if($activeQueue->pickup_location)
                            <p class="mb-2">{{ $activeQueue->pickup_location }}</p>
                            @if($activeQueue->pickup_latitude && $activeQueue->pickup_longitude)
                                <div class="map-container mt-2" id="pickupMap"></div>
                            @endif
                        @else
                            <p class="text-muted">Lokasi tidak tersedia</p>
                        @endif
                    </div>
                </div>
                
                @if($activeQueue->notes)
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6>Catatan</h6>
                        <div class="alert alert-light">
                            {{ $activeQueue->notes }}
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Timeline -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6>Timeline</h6>
                        <div class="timeline">
                            <div class="timeline-item {{ $activeQueue->created_at ? 'active' : '' }}">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <small class="text-muted">Dibuat</small>
                                    <p class="mb-0">{{ $activeQueue->created_at->format('H:i') }}</p>
                                </div>
                            </div>
                            <div class="timeline-item {{ $activeQueue->called_at ? 'active' : '' }}">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <small class="text-muted">Dipanggil</small>
                                    <p class="mb-0">{{ $activeQueue->called_at ? $activeQueue->called_at->format('H:i:s') : '-' }}</p>
                                </div>
                            </div>
                            <div class="timeline-item {{ $activeQueue->processing_at ? 'active' : '' }}">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <small class="text-muted">Diproses</small>
                                    <p class="mb-0">{{ $activeQueue->processing_at ? $activeQueue->processing_at->format('H:i:s') : '-' }}</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <small class="text-muted">Estimasi Selesai</small>
                                    <p class="mb-0">{{ $activeQueue->estimated_completion_time ? $activeQueue->estimated_completion_time->format('H:i') : '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Aksi</h5>
            </div>
            <div class="card-body">
                @if($activeQueue->status == 'called')
                <div class="d-grid gap-2 mb-3">
                    <button class="btn btn-portojek btn-lg" data-bs-toggle="modal" 
                            data-bs-target="#startQueueModal">
                        <i class="bi bi-play-circle me-2"></i> Mulai Proses
                    </button>
                    
                    <button class="btn btn-outline-danger" data-bs-toggle="modal" 
                            data-bs-target="#cancelQueueModal">
                        <i class="bi bi-x-circle me-2"></i> Batalkan Antrian
                    </button>
                </div>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Klik "Mulai Proses" ketika Anda sudah sampai di lokasi penjemputan.
                </div>
                @endif
                
                @if($activeQueue->status == 'processing')
                <div class="d-grid gap-2 mb-3">
                    <button class="btn btn-success btn-lg" data-bs-toggle="modal" 
                            data-bs-target="#completeQueueModal">
                        <i class="bi bi-check-circle me-2"></i> Selesaikan Antrian
                    </button>
                    
                    <button class="btn btn-outline-danger" data-bs-toggle="modal" 
                            data-bs-target="#cancelQueueModal">
                        <i class="bi bi-x-circle me-2"></i> Batalkan Antrian
                    </button>
                </div>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Klik "Selesaikan Antrian" ketika layanan sudah selesai.
                </div>
                @endif
                
                <!-- Contact Customer -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6>Hubungi Customer</h6>
                        <div class="d-grid gap-2">
                            <a href="tel:{{ $activeQueue->customer_phone }}" 
                               class="btn btn-outline-primary">
                                <i class="bi bi-telephone me-2"></i> Telepon
                            </a>
                            <a href="https://wa.me/{{ $activeQueue->customer_phone }}" 
                               target="_blank" class="btn btn-outline-success">
                                <i class="bi bi-whatsapp me-2"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Info -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h6>Informasi Cepat</h6>
                        <div class="small">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Durasi Menunggu:</span>
                                <strong>{{ $activeQueue->created_at->diffInMinutes(now()) }} menit</strong>
                            </div>
                            @if($activeQueue->processing_at)
                            <div class="d-flex justify-content-between">
                                <span>Durasi Proses:</span>
                                <strong>{{ $activeQueue->processing_at->diffInMinutes(now()) }} menit</strong>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start Queue Modal -->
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
                        <textarea class="form-control" name="notes" rows="3" 
                                  placeholder="Contoh: Sudah sampai di lokasi, mobil warna merah..."></textarea>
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

<!-- Complete Queue Modal -->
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
                        <label class="form-label">Jumlah Bayar *</label>
                        <input type="number" class="form-control" name="actual_amount" 
                               value="{{ $activeQueue->amount }}" min="0" required>
                        <small class="text-muted">Biarkan sesuai tarif jika tidak ada perubahan</small>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Rating Customer</label>
                            <div class="rating-stars">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customer_rating" id="rating5" value="5">
                                    <label class="form-check-label" for="rating5">⭐ 5</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customer_rating" id="rating4" value="4">
                                    <label class="form-check-label" for="rating4">⭐ 4</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customer_rating" id="rating3" value="3">
                                    <label class="form-check-label" for="rating3">⭐ 3</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customer_rating" id="rating2" value="2">
                                    <label class="form-check-label" for="rating2">⭐ 2</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customer_rating" id="rating1" value="1">
                                    <label class="form-check-label" for="rating1">⭐ 1</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catatan</label>
                            <input type="text" class="form-control" name="notes" 
                                   placeholder="Catatan tambahan">
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Komisi Anda: <strong>{{ auth()->user()->driver->commission_rate }}%</strong>
                        ≈ Rp {{ number_format($activeQueue->amount * (auth()->user()->driver->commission_rate / 100), 0, ',', '.') }}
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

<!-- Cancel Queue Modal -->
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
                        <select class="form-select mb-2" name="reason" required>
                            <option value="">Pilih alasan...</option>
                            <option value="Customer tidak merespon">Customer tidak merespon</option>
                            <option value="Lokasi tidak ditemukan">Lokasi tidak ditemukan</option>
                            <option value="Kendaraan bermasalah">Kendaraan bermasalah</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        <textarea class="form-control" name="reason_details" rows="2" 
                                  placeholder="Keterangan tambahan..."></textarea>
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

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 11px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e5e7eb;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: #e5e7eb;
        border: 2px solid white;
        z-index: 1;
    }
    
    .timeline-item.active .timeline-marker {
        background-color: var(--primary-color);
    }
    
    .timeline-content {
        padding-bottom: 10px;
    }
    
    .rating-stars .form-check {
        margin-right: 15px;
    }
    
    .rating-stars .form-check-input:checked + .form-check-label {
        color: #f59e0b;
        font-weight: bold;
    }
</style>
@endpush

@push('scripts')
<script>
    // Initialize map if needed
    function initMap() {
        @if($activeQueue->pickup_latitude && $activeQueue->pickup_longitude)
        // This is a placeholder - integrate with Google Maps or Leaflet
        console.log('Map location:', {
            lat: {{ $activeQueue->pickup_latitude }},
            lng: {{ $activeQueue->pickup_longitude }}
        });
        @endif
    }
    
    $(document).ready(function() {
        initMap();
        
        // Auto-refresh page every 30 seconds to update status
        setInterval(function() {
            $.ajax({
                url: '{{ route("driver.queues.active.check") }}',
                method: 'GET',
                success: function(response) {
                    if(response.has_active !== true) {
                        window.location.reload();
                    }
                }
            });
        }, 30000);
    });
</script>
@endpush
@endif
@endsection