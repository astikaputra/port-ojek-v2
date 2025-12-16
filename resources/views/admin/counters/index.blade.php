@extends('layouts.admin')

@section('title', 'Manajemen Loket')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Loket</h1>
        <a href="{{ route('admin.counters.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Loket
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Loket</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_counters'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-desktop fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_counters'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Online</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['online_counters'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wifi fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Dilayani Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_served_today'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Counters Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Loket</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            <a class="dropdown-item" href="{{ route('admin.counters.create') }}">
                                <i class="fas fa-plus me-2"></i> Tambah Loket
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Lokasi</th>
                                    <th>Layanan</th>
                                    <th>Staff</th>
                                    <th>Status</th>
                                    <th>Online</th>
                                    <th>Antrian</th>
                                    <th>Dilayani</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($counters as $counter)
                                @php
                                    $onlineStatus = $counter->onlineStatus;
                                @endphp
                                <tr>
                                    <td>{{ $counter->display_order }}</td>
                                    <td>
                                        <span class="badge bg-dark">{{ $counter->code }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $counter->name }}</strong>
                                        @if($counter->description)
                                        <br>
                                        <small class="text-muted">{{ Str::limit($counter->description, 30) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $counter->location ?? '-' }}</td>
                                    <td>
                                        @if($counter->service_types)
                                        <div class="service-badges">
                                            @foreach($counter->service_types as $service)
                                            <span class="badge bg-secondary mb-1">{{ $service }}</span>
                                            @endforeach
                                        </div>
                                        @endif
                                    </td>
                                    <td>{{ $counter->staff->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $counter->status == 'active' ? 'success' : ($counter->status == 'maintenance' ? 'warning' : 'secondary') }}">
                                            {{ $counter->statusLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($counter->is_online)
                                        <span class="badge bg-success">
                                            <i class="fas fa-circle me-1"></i> Online
                                        </span>
                                        @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-circle me-1"></i> Offline
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($counter->currentQueue)
                                        <span class="badge bg-primary">{{ $counter->currentQueue->queue_number }}</span>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div>Hari: <span class="badge bg-info">{{ $counter->today_served }}</span></div>
                                            <div>Total: <span class="badge bg-secondary">{{ $counter->total_served }}</span></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.counters.show', $counter) }}" 
                                               class="btn btn-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.counters.edit', $counter) }}" 
                                               class="btn btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.counters.destroy', $counter) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus loket ini?')">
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
                                    <td colspan="11" class="text-center">Belum ada loket terdaftar</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .service-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 3px;
    }
    .btn-group {
        flex-wrap: nowrap;
    }
</style>
@endsection