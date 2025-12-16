@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div class="d-flex align-items-center">
            <span class="mr-3" id="current-time">{{ now()->format('H:i') }}</span>
            <button onclick="refreshDashboard()" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <!-- Total Queues Today -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Antrian Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-queues">
                                {{ $stats['total_queues_today'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list-ol fa-2x text-gray-300"></i>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="waiting-queues">
                                {{ $stats['waiting_queues'] }}
                            </div>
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
                                Loket Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="active-counters">
                                {{ $stats['active_counters'] }}
                            </div>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="available-drivers">
                                {{ $stats['available_drivers'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-motorcycle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column: Call Queue & Active Counters -->
        <div class="col-lg-8">
            <!-- Call Queue Panel -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Panggil Antrian</h6>
                </div>
                <div class="card-body">
                    <!-- Active Counters -->
                    <div class="row mb-4">
                        @foreach($activeCounters as $counter)
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-{{ $counter->current_queue_id ? 'warning' : 'success' }} h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="font-weight-bold">{{ $counter->name }}</h6>
                                            <small class="text-muted">{{ $counter->location }}</small>
                                        </div>
                                        <div class="text-right">
                                            @if($counter->current_queue_id)
                                            <span class="badge badge-warning">Sibuk</span>
                                            <div class="mt-1">
                                                <strong>{{ $counter->currentQueue->queue_number }}</strong>
                                            </div>
                                            @else
                                            <span class="badge badge-success">Tersedia</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    @if($counter->current_queue_id)
                                    <div class="mt-3">
                                        <button onclick="completeQueue({{ $counter->current_queue_id }})" 
                                                class="btn btn-sm btn-success btn-block">
                                            <i class="fas fa-check"></i> Selesaikan
                                        </button>
                                    </div>
                                    @else
                                    <div class="mt-3">
                                        <button onclick="callNextQueue({{ $counter->id }})" 
                                                class="btn btn-sm btn-primary btn-block">
                                            <i class="fas fa-bullhorn"></i> Panggil Berikutnya
                                        </button>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Waiting Queues by Category -->
                    <h6 class="font-weight-bold mb-3">Antrian Menunggu</h6>
                    <div class="row">
                        @foreach($waitingQueues as $category => $queues)
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-header py-2">
                                    <h6 class="m-0 font-weight-bold">
                                        @if($category == 'PICKUP_TRANSPORTASI')
                                        <i class="fas fa-car mr-1"></i> PICKUP
                                        @elseif($category == 'TRANSUP')
                                        <i class="fas fa-truck mr-1"></i> TRANSUP
                                        @else
                                        <i class="fas fa-motorcycle mr-1"></i> MOTOR
                                        @endif
                                        ({{ count($queues) }})
                                    </h6>
                                </div>
                                <div class="card-body p-3">
                                    @if(count($queues) > 0)
                                    <div class="list-group list-group-flush">
                                        @foreach($queues->take(3) as $queue)
                                        <div class="list-group-item d-flex justify-content-between align-items-center px-2 py-2 border-0">
                                            <div>
                                                <strong>{{ $queue->queue_number }}</strong>
                                                <br>
                                                <small>{{ $queue->customer_name ?: 'Tanpa Nama' }}</small>
                                            </div>
                                            <div>
                                                <small class="text-muted">{{ $queue->created_at->format('H:i') }}</small>
                                                <br>
                                                <button onclick="callQueue({{ $queue->id }})" 
                                                        class="btn btn-sm btn-outline-primary mt-1">
                                                    Panggil
                                                </button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @if(count($queues) > 3)
                                    <div class="text-center mt-2">
                                        <small class="text-muted">+{{ count($queues) - 3 }} antrian lainnya</small>
                                    </div>
                                    @endif
                                    @else
                                    <p class="text-center text-muted mb-0">Tidak ada antrian</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Recent Queues -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Antrian Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="recentQueuesTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No. Antrian</th>
                                    <th>Layanan</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentQueues as $queue)
                                <tr>
                                    <td>
                                        <strong>{{ $queue->queue_number }}</strong>
                                        @if($queue->customer_name)
                                        <br><small>{{ $queue->customer_name }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $queue->service->full_name }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'waiting' => 'secondary',
                                                'called' => 'warning',
                                                'processing' => 'info',
                                                'completed' => 'success',
                                                'cancelled' => 'danger',
                                                'skipped' => 'dark'
                                            ];
                                            $statusLabels = [
                                                'waiting' => 'Menunggu',
                                                'called' => 'Dipanggil',
                                                'processing' => 'Diproses',
                                                'completed' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                                'skipped' => 'Dilewati'
                                            ];
                                        @endphp
                                        <span class="badge badge-{{ $statusColors[$queue->status] ?? 'secondary' }}">
                                            {{ $statusLabels[$queue->status] ?? $queue->status }}
                                        </span>
                                    </td>
                                    <td>{{ $queue->created_at->format('H:i') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button onclick="viewQueue({{ $queue->id }})" 
                                                    class="btn btn-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if($queue->status == 'waiting')
                                            <button onclick="callQueue({{ $queue->id }})" 
                                                    class="btn btn-warning" title="Panggil">
                                                <i class="fas fa-bullhorn"></i>
                                            </button>
                                            @endif
                                            @if(in_array($queue->status, ['called', 'processing']))
                                            <button onclick="completeQueue({{ $queue->id }})" 
                                                    class="btn btn-success" title="Selesai">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Actions & Stats -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.queues.index') }}" class="btn btn-primary">
                            <i class="fas fa-list mr-2"></i> Kelola Antrian
                        </a>
                        <a href="{{ route('admin.drivers.index') }}" class="btn btn-info">
                            <i class="fas fa-motorcycle mr-2"></i> Kelola Driver
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-success">
                            <i class="fas fa-cogs mr-2"></i> Kelola Layanan
                        </a>
                        <a href="{{ route('admin.counters.index') }}" class="btn btn-warning">
                            <i class="fas fa-desktop mr-2"></i> Kelola Loket
                        </a>
                        <a href="{{ route('admin.reports') }}" class="btn btn-secondary">
                            <i class="fas fa-chart-bar mr-2"></i> Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status Sistem</h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Kiosk</span>
                            </div>
                            <span class="badge badge-success">Online</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Display</span>
                            </div>
                            <span class="badge badge-success">Online</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span>Database</span>
                            </div>
                            <span class="badge badge-success">Online</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <i class="fas fa-exclamation-circle text-warning mr-2"></i>
                                <span>Printer</span>
                            </div>
                            <span class="badge badge-warning">Simulasi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Summary -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Hari Ini</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <div class="text-muted">Antrian Selesai</div>
                            <div class="h3 font-weight-bold">{{ $stats['completed_today'] }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="text-muted">Pendapatan</div>
                            <div class="h3 font-weight-bold text-success">
                                Rp {{ number_format($stats['total_earnings_today'], 0, ',', '.') }}
                            </div>
                        </div>
                        <hr>
                        <small class="text-muted">
                            Mulai: {{ now()->format('d M Y') }}<br>
                            Terakhir update: <span id="last-update">{{ now()->format('H:i:s') }}</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Update time every second
function updateTime() {
    const now = new Date();
    const timeStr = now.getHours().toString().padStart(2, '0') + ':' + 
                   now.getMinutes().toString().padStart(2, '0') + ':' +
                   now.getSeconds().toString().padStart(2, '0');
    document.getElementById('current-time').textContent = timeStr;
}
setInterval(updateTime, 1000);

// Refresh dashboard data
function refreshDashboard() {
    fetch('/admin/dashboard-data')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update stats
                document.getElementById('total-queues').textContent = 
                    data.data.queue_stats.waiting + 
                    data.data.queue_stats.called + 
                    data.data.queue_stats.processing;
                
                document.getElementById('waiting-queues').textContent = 
                    data.data.queue_stats.waiting;
                
                document.getElementById('active-counters').textContent = 
                    data.data.counters.length;
                
                document.getElementById('available-drivers').textContent = 
                    data.data.drivers.available;
                
                document.getElementById('last-update').textContent = 
                    new Date().toLocaleTimeString('id-ID');
                
                showToast('success', 'Dashboard diperbarui');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Gagal memperbarui dashboard');
        });
}

// Call next queue for counter
function callNextQueue(counterId) {
    if (!confirm('Panggil antrian berikutnya?')) return;
    
    fetch('/admin/queues/call-next', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ counter_id: counterId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', data.message);
        }
    });
}

// Call specific queue
function callQueue(queueId) {
    // In production, this would open a modal to select counter
    if (!confirm('Panggil antrian ini?')) return;
    
    // For now, assign to first available counter
    fetch('/admin/queues/' + queueId + '/call', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', data.message);
        }
    });
}

// Complete queue
function completeQueue(queueId) {
    if (!confirm('Selesaikan antrian ini?')) return;
    
    fetch('/admin/queues/' + queueId + '/complete', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('error', data.message);
        }
    });
}

// View queue details
function viewQueue(queueId) {
    window.open('/admin/queues/' + queueId, '_blank');
}

// Toast notification
function showToast(type, message) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    // Add to container
    const container = document.getElementById('toast-container') || createToastContainer();
    container.appendChild(toast);
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Remove after hide
    toast.addEventListener('hidden.bs.toast', function () {
        toast.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '1050';
    document.body.appendChild(container);
    return container;
}

// Auto-refresh every 30 seconds
setInterval(refreshDashboard, 30000);
</script>
@endpush