@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Transaksi</h1>
        <div>
            <a href="{{ route('admin.transactions.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Transaksi
            </a>
            <a href="{{ route('admin.transactions.export') }}?date={{ $date }}" class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm">
                <i class="fas fa-file-export fa-sm text-white-50"></i> Export CSV
            </a>
            <a href="{{ route('admin.transactions.report') }}" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm">
                <i class="fas fa-chart-bar fa-sm text-white-50"></i> Laporan
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Pendapatan Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($stats['today_amount'], 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Biaya Admin</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($stats['total_admin_fee'], 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Komisi Driver</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($stats['total_driver_commission'], 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-motorcycle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Menunggu Bayar</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['waiting_payment']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Sukses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['success']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Transaksi</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.transactions.index') }}">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    @foreach($statusOptions as $value => $label)
                                    <option value="{{ $value }}" {{ $status == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="payment_method" class="form-label">Metode Pembayaran</label>
                                <select class="form-control" id="payment_method" name="payment_method">
                                    @foreach($paymentMethodOptions as $value => $label)
                                    <option value="{{ $value }}" {{ $paymentMethod == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="date" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="date" name="date" 
                                       value="{{ $date }}" max="{{ date('Y-m-d') }}">
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="search" class="form-label">Cari</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="{{ $search }}" placeholder="Kode/Resi/Nama...">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            <a class="dropdown-item" href="{{ route('admin.transactions.create') }}">
                                <i class="fas fa-plus me-2"></i> Tambah Transaksi
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.transactions.export') }}?date={{ $date }}">
                                <i class="fas fa-file-export me-2"></i> Export CSV
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.transactions.report') }}">
                                <i class="fas fa-chart-bar me-2"></i> Laporan
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Driver</th>
                                    <th>Jumlah</th>
                                    <th>Biaya Admin</th>
                                    <th>Komisi</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr>
                                    <td>
                                        <strong>{{ $transaction->transaction_code }}</strong>
                                        @if($transaction->queue)
                                        <br>
                                        <small class="text-muted">Antrian: {{ $transaction->queue->queue_number }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $transaction->user->name ?? 'N/A' }}</td>
                                    <td>{{ $transaction->driver->name ?? '-' }}</td>
                                    <td>
                                        <strong>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        Rp {{ number_format($transaction->admin_fee, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        Rp {{ number_format($transaction->driver_commission, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $transaction->payment_method_label }}
                                        </span>
                                        @if($transaction->receipt_number)
                                        <br>
                                        <small>{{ $transaction->receipt_number }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusInfo = $transaction->status_info;
                                        @endphp
                                        <span class="badge bg-{{ $statusInfo['color'] }}">
                                            {{ $statusInfo['label'] }}
                                        </span>
                                        @if($transaction->paid_at)
                                        <br>
                                        <small>{{ $transaction->paid_at->format('d/m/Y H:i') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.transactions.show', $transaction) }}" 
                                               class="btn btn-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.transactions.edit', $transaction) }}" 
                                               class="btn btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if(in_array($transaction->status, ['pending', 'waiting_payment']))
                                            <form action="{{ route('admin.transactions.mark-paid', $transaction) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Tandai transaksi ini sebagai dibayar?')">
                                                @csrf
                                                <button type="submit" class="btn btn-success" title="Tandai Dibayar">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            @endif
                                            @if($transaction->status === 'success')
                                            <a href="{{ route('admin.transactions.confirm', $transaction) }}" 
                                               class="btn btn-primary" title="Konfirmasi"
                                               onclick="return confirm('Konfirmasi transaksi ini?')">
                                                <i class="fas fa-check-double"></i>
                                            </a>
                                            @endif
                                            <form action="{{ route('admin.transactions.destroy', $transaction) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center">Tidak ada transaksi ditemukan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($transactions->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $transactions->links() }}
                    </div>
                    @endif
                    
                    <!-- Summary -->
                    @if($transactions->isNotEmpty())
                    <div class="mt-4 p-3 bg-light rounded">
                        <div class="row">
                            <div class="col-md-3">
                                <strong>Total Transaksi:</strong> {{ $transactions->total() }}
                            </div>
                            <div class="col-md-3">
                                <strong>Total Jumlah:</strong> Rp {{ number_format($transactions->sum('total_amount'), 0, ',', '.') }}
                            </div>
                            <div class="col-md-3">
                                <strong>Total Komisi:</strong> Rp {{ number_format($transactions->sum('driver_commission'), 0, ',', '.') }}
                            </div>
                            <div class="col-md-3">
                                <strong>Rata-rata:</strong> Rp {{ number_format($transactions->avg('total_amount'), 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto submit form when date changes
    document.getElementById('date').addEventListener('change', function() {
        this.form.submit();
    });
    
    // Auto submit form when status changes
    document.getElementById('status').addEventListener('change', function() {
        this.form.submit();
    });
    
    document.getElementById('payment_method').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endsection