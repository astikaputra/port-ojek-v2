@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div>
            <a href="{{ route('admin.reports') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
            </a>
            <button onclick="updateDashboard()" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm">
                <i class="fas fa-sync-alt fa-sm text-white-50"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Total Queues Today -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Antrian Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_queues_today'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Waiting Queues -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Antrian Menunggu</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['waiting_queues'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Counters -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Counter Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_counters'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-desktop fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Drivers -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Driver Tersedia</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['available_drivers'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-motorcycle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row -->
    <div class="row">
        <!-- Completed Today -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Selesai Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed_today'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings Today -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Pendapatan Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($stats['total_earnings_today'] ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Recent Queues -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Antrian Terbaru (Hari Ini)</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                            <a class="dropdown-item" href="{{ route('admin.queues.index') }}">Lihat Semua</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No. Antrian</th>
                                    <th>Layanan</th>
                                    <th>Counter</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentQueues as $queue)
                                <tr>
                                    <td>
                                        <span class="badge badge-primary">{{ $queue->queue_number }}</span>
                                    </td>
                                    <td>{{ $queue->service->name ?? 'N/A' }}</td>
                                    <td>{{ $queue->counter->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ 
                                            $queue->status == 'completed' ? 'success' : 
                                            ($queue->status == 'processing' ? 'info' : 
                                            ($queue->status == 'called' ? 'warning' : 'secondary')) 
                                        }}">
                                            {{ strtoupper($queue->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $queue->created_at->format('H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.queues.show', $queue->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada antrian hari ini</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Counters -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Counter Aktif</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($activeCounters as $counter)
                        <div class="col-12 mb-3">
                            <div class="card border-left-{{ $counter->current_queue_id ? 'warning' : 'success' }} shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-{{ $counter->current_queue_id ? 'warning' : 'success' }} text-uppercase mb-1">
                                                {{ $counter->name }}
                                            </div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                @if($counter->currentQueue)
                                                    Sedang melayani: 
                                                    <span class="badge badge-primary">{{ $counter->currentQueue->queue_number }}</span>
                                                @else
                                                    <span class="text-success">Siap melayani</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-muted mt-1">
                                                Staff: {{ $counter->staff->name ?? 'N/A' }}
                                                • Dilayani: {{ $counter->today_served ?? 0 }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-desktop fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="text-center text-muted">
                                <i class="fas fa-desktop fa-3x mb-2"></i>
                                <p>Tidak ada counter aktif</p>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Waiting Queues by Category -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Antrian Menunggu per Kategori</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $categoryColors = [
                                'PICKUP_TRANSPORTASI' => 'primary',
                                'TRANSUP' => 'success',
                                'SEWA_MOTOR' => 'info'
                            ];
                            
                            $categoryIcons = [
                                'PICKUP_TRANSPORTASI' => 'car',
                                'TRANSUP' => 'truck',
                                'SEWA_MOTOR' => 'motorcycle'
                            ];
                            
                            $categoryNames = [
                                'PICKUP_TRANSPORTASI' => 'Pickup Transportasi',
                                'TRANSUP' => 'Transup',
                                'SEWA_MOTOR' => 'Sewa Motor'
                            ];
                        @endphp

                        @foreach($waitingQueues as $category => $queues)
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-{{ $categoryColors[$category] ?? 'secondary' }} shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-{{ $categoryColors[$category] ?? 'secondary' }} text-uppercase mb-1">
                                                {{ $categoryNames[$category] ?? $category }}
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ count($queues) }} Antrian</div>
                                            <div class="mt-2 mb-0 text-muted">
                                                @if($queues->first())
                                                <span>Berikutnya: 
                                                    <span class="font-weight-bold">{{ $queues->first()->queue_number }}</span>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-{{ $categoryIcons[$category] ?? 'list' }} fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                    @if(count($queues) > 0)
                                    <div class="mt-3">
                                        <small class="text-muted">Daftar Antrian:</small>
                                        <div class="d-flex flex-wrap gap-1 mt-1">
                                            @foreach($queues->take(8) as $queue)
                                            <span class="badge badge-secondary">{{ $queue->queue_number }}</span>
                                            @endforeach
                                            @if(count($queues) > 8)
                                            <span class="badge badge-light">+{{ count($queues) - 8 }} lagi</span>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <!-- Jika tidak ada antrian menunggu -->
                        @if(count($waitingQueues) === 0)
                        <div class="col-12">
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-check-circle fa-3x mb-2"></i>
                                <p>Tidak ada antrian yang menunggu</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Driver Status Summary -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Driver</h6>
                    <a href="{{ route('admin.drivers.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-list"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Tersedia</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['available_drivers'] ?? 0 }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-motorcycle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Sibuk</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-secondary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                                Offline</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-power-off fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Real-time update function
    function updateDashboard() {
        Swal.fire({
            title: 'Memperbarui data...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        fetch('{{ route("admin.dashboard.data") }}')
            .then(response => response.json())
            .then(data => {
                Swal.close();
                
                if (data.success) {
                    // Show success notification
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data dashboard telah diperbarui',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // Refresh page after 1.5 seconds
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Gagal memperbarui data dashboard'
                    });
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat memperbarui data'
                });
            });
    }

    // Update every 60 seconds
    setInterval(updateDashboard, 60000);
</script>
@endsection

@section('styles')
<style>
    .badge {
        font-size: 0.85em;
        padding: 0.35em 0.65em;
    }
    .card {
        border-radius: 0.5rem;
    }
    .table td, .table th {
        vertical-align: middle;
    }
    .gap-1 {
        gap: 0.25rem;
    }
</style>
@endsection