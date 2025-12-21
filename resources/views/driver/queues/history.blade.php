@extends('driver.layouts.app')

@section('title', 'Riwayat Antrian')
@section('page-title', 'Riwayat Antrian')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Riwayat Antrian</h5>
                        <p class="text-muted mb-0">Total {{ $queues->total() }} antrian ditemukan</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="badge-earnings">
                            <i class="bi bi-cash-coin me-1"></i>
                            Total Pendapatan: Rp {{ number_format(auth()->user()->driver->total_earnings, 0, ',', '.') }}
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
                <form method="GET" action="{{ route('driver.queues.history') }}">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="">Semua Status</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>Tidak Hadir</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" class="form-control" name="start_date" 
                                   value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" class="form-control" name="end_date" 
                                   value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Urutkan</label>
                            <select class="form-select" name="sort_by">
                                <option value="created_at_desc" {{ request('sort_by') == 'created_at_desc' ? 'selected' : '' }}>Terbaru</option>
                                <option value="created_at_asc" {{ request('sort_by') == 'created_at_asc' ? 'selected' : '' }}>Terlama</option>
                                <option value="amount_desc" {{ request('sort_by') == 'amount_desc' ? 'selected' : '' }}>Tarif Tertinggi</option>
                                <option value="amount_asc" {{ request('sort_by') == 'amount_asc' ? 'selected' : '' }}>Tarif Terendah</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid gap-2 d-md-flex">
                                <button type="submit" class="btn btn-portojek me-2">
                                    <i class="bi bi-funnel me-1"></i> Filter
                                </button>
                                <a href="{{ route('driver.queues.history') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Stats Summary -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary bg-opacity-10">
            <div class="card-body text-center">
                <h3 class="text-primary mb-1">{{ $stats['total'] ?? 0 }}</h3>
                <small class="text-muted">Total Antrian</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success bg-opacity-10">
            <div class="card-body text-center">
                <h3 class="text-success mb-1">{{ $stats['completed'] ?? 0 }}</h3>
                <small class="text-muted">Selesai</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger bg-opacity-10">
            <div class="card-body text-center">
                <h3 class="text-danger mb-1">{{ $stats['cancelled'] ?? 0 }}</h3>
                <small class="text-muted">Dibatalkan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info bg-opacity-10">
            <div class="card-body text-center">
                <h3 class="text-info mb-1">Rp {{ number_format($stats['earnings'] ?? 0, 0, ',', '.') }}</h3>
                <small class="text-muted">Total Pendapatan</small>
            </div>
        </div>
    </div>
</div>

<!-- History Table -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                @if($queues->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                    <h5 class="text-muted mb-3">Tidak ada riwayat antrian</h5>
                    <p class="text-muted">Riwayat antrian akan muncul setelah Anda menyelesaikan antrian</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal/Waktu</th>
                                <th>No. Antrian</th>
                                <th>Customer</th>
                                <th>Layanan</th>
                                <th>Status</th>
                                <th>Tarif</th>
                                <th>Komisi</th>
                                <th>Durasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($queues as $queue)
                            <tr>
                                <td>
                                    <div>{{ $queue->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $queue->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $queue->queue_number }}</span>
                                </td>
                                <td>
                                    <div>{{ $queue->customer_name }}</div>
                                    <small class="text-muted">{{ $queue->customer_phone }}</small>
                                </td>
                                <td>{{ $queue->service->name ?? 'Unknown' }}</td>
                                <td>
                                    @if($queue->status == 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($queue->status == 'cancelled')
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @elseif($queue->status == 'no_show')
                                        <span class="badge bg-warning">Tidak Hadir</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $queue->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div>Rp {{ number_format($queue->amount, 0, ',', '.') }}</div>
                                    @if($queue->actual_amount && $queue->actual_amount != $queue->amount)
                                        <small class="text-muted">Aktual: Rp {{ number_format($queue->actual_amount, 0, ',', '.') }}</small>
                                    @endif
                                </td>
                                <td class="text-success">
                                    Rp {{ number_format(($queue->actual_amount ?? $queue->amount) * (auth()->user()->driver->commission_rate / 100), 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($queue->processing_at && $queue->completed_at)
                                        {{ $queue->processing_at->diffInMinutes($queue->completed_at) }} mnt
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                            data-bs-target="#detailModal{{ $queue->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Detail Modal -->
                            <div class="modal fade" id="detailModal{{ $queue->id }}" tabindex="-1">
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
                                                            <td width="40%">Status</td>
                                                            <td>
                                                                @if($queue->status == 'completed')
                                                                    <span class="badge bg-success">Selesai</span>
                                                                @elseif($queue->status == 'cancelled')
                                                                    <span class="badge bg-danger">Dibatalkan</span>
                                                                @else
                                                                    <span class="badge bg-secondary">{{ $queue->status }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Layanan</td>
                                                            <td>{{ $queue->service->name ?? 'Unknown' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Tarif</td>
                                                            <td>Rp {{ number_format($queue->amount, 0, ',', '.') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Jumlah Aktual</td>
                                                            <td>Rp {{ number_format($queue->actual_amount ?? $queue->amount, 0, ',', '.') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Komisi ({{ auth()->user()->driver->commission_rate }}%)</td>
                                                            <td class="text-success">
                                                                Rp {{ number_format(($queue->actual_amount ?? $queue->amount) * (auth()->user()->driver->commission_rate / 100), 0, ',', '.') }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <h6>Timeline</h6>
                                                    <div class="timeline">
                                                        <div class="timeline-item active">
                                                            <div class="timeline-marker"></div>
                                                            <div class="timeline-content">
                                                                <small class="text-muted">Dibuat</small>
                                                                <p class="mb-0">{{ $queue->created_at->format('Y-m-d H:i') }}</p>
                                                            </div>
                                                        </div>
                                                        @if($queue->called_at)
                                                        <div class="timeline-item active">
                                                            <div class="timeline-marker"></div>
                                                            <div class="timeline-content">
                                                                <small class="text-muted">Dipanggil</small>
                                                                <p class="mb-0">{{ $queue->called_at->format('H:i:s') }}</p>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @if($queue->processing_at)
                                                        <div class="timeline-item active">
                                                            <div class="timeline-marker"></div>
                                                            <div class="timeline-content">
                                                                <small class="text-muted">Diproses</small>
                                                                <p class="mb-0">{{ $queue->processing_at->format('H:i:s') }}</p>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @if($queue->completed_at)
                                                        <div class="timeline-item active">
                                                            <div class="timeline-marker"></div>
                                                            <div class="timeline-content">
                                                                <small class="text-muted">Selesai</small>
                                                                <p class="mb-0">{{ $queue->completed_at->format('H:i:s') }}</p>
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            @if($queue->notes)
                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <h6>Catatan</h6>
                                                    <div class="alert alert-light">
                                                        {{ $queue->notes }}
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $queues->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Export Button -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
                <button class="btn btn-portojek-outline me-2">
                    <i class="bi bi-download me-1"></i> Export ke Excel
                </button>
                <button class="btn btn-portojek-outline">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection