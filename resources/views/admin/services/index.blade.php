@extends('layouts.admin')

@section('title', 'Manajemen Layanan')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Layanan</h1>
        <a href="{{ route('admin.services.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Layanan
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
                                Total Layanan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_services'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list fa-2x text-gray-300"></i>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_services'] }}</div>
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
                                Kategori</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['categories_count'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services by Category -->
    @foreach($servicesByCategory as $category => $services)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-tag me-2"></i>
                        {{ $categories[$category] ?? $category }}
                    </h6>
                    <span class="badge bg-primary">{{ $services->count() }} Layanan</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($services as $service)
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-{{ $service->is_active ? 'success' : 'secondary' }} shadow h-100">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="d-flex align-items-center mb-2">
                                                @if($service->icon)
                                                <i class="{{ $service->icon }} fa-lg text-primary me-2"></i>
                                                @endif
                                                <div class="text-xs font-weight-bold text-uppercase">
                                                    {{ $service->code }}
                                                </div>
                                            </div>
                                            <h5 class="mb-1">{{ $service->name }}</h5>
                                            @if($service->description)
                                            <p class="text-muted small mb-2">{{ Str::limit($service->description, 80) }}</p>
                                            @endif
                                            
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="text-xs text-muted">Harga</div>
                                                    <div class="font-weight-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-xs text-muted">Estimasi</div>
                                                    <div class="font-weight-bold">{{ $service->estimated_time }} menit</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-{{ $service->is_active ? 'success' : 'secondary' }}">
                                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.services.show', $service) }}" 
                                               class="btn btn-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.services.edit', $service) }}" 
                                               class="btn btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.services.destroy', $service) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Jika tidak ada layanan -->
    @if($services->isEmpty())
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body text-center py-5">
                    <i class="fas fa-list-alt fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada layanan terdaftar</h5>
                    <p class="text-muted">Tambahkan layanan baru untuk memulai</p>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-primary mt-2">
                        <i class="fas fa-plus me-2"></i> Tambah Layanan
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('styles')
<style>
    .service-card:hover {
        transform: translateY(-2px);
        transition: transform 0.3s;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection