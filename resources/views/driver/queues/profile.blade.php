@extends('driver.layouts.app')

@section('title', 'Profil Driver')
@section('page-title', 'Profil Driver')

@php
    $driver = auth()->user()->driver;
    $user = auth()->user();
@endphp

@section('content')
<div class="row">
    <!-- Profile Information -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Driver</h5>
            </div>
            <div class="card-body text-center">
                <div class="driver-avatar mx-auto mb-3" style="width: 80px; height: 80px;">
                    {{ substr($user->name, 0, 1) }}
                </div>
                
                <h4>{{ $user->name }}</h4>
                <p class="text-muted mb-2">{{ $driver->driver_id }}</p>
                
                <div class="mb-4">
                    <span class="status-badge status-{{ $driver->status }}">
                        {{ $driver->status_label }}
                    </span>
                </div>
                
                <div class="text-start">
                    <div class="mb-3">
                        <small class="text-muted d-block">Email</small>
                        <strong>{{ $user->email }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Telepon</small>
                        <strong>{{ $user->phone }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Bergabung</small>
                        <strong>{{ $driver->joined_date->format('d F Y') }}</strong>
                    </div>
                </div>
                
                <button class="btn btn-portojek w-100 mt-3" data-bs-toggle="modal" 
                        data-bs-target="#editProfileModal">
                    <i class="bi bi-pencil me-1"></i> Edit Profil
                </button>
            </div>
        </div>
        
        <!-- Vehicle Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Informasi Kendaraan</h5>
            </div>
            <div class="card-body">
                @if($driver->vehicle_photo)
                    <img src="{{ asset('storage/' . $driver->vehicle_photo) }}" 
                         class="img-fluid rounded mb-3" alt="Vehicle Photo">
                @endif
                
                <table class="table table-sm">
                    <tr>
                        <td width="40%">Merek/Model</td>
                        <td><strong>{{ $driver->vehicle_brand }} {{ $driver->vehicle_model }}</strong></td>
                    </tr>
                    <tr>
                        <td>Tahun</td>
                        <td>{{ $driver->vehicle_year }}</td>
                    </tr>
                    <tr>
                        <td>Warna</td>
                        <td>{{ $driver->vehicle_color }}</td>
                    </tr>
                    <tr>
                        <td>Plat Nomor</td>
                        <td><strong>{{ $driver->vehicle_number ?? '-' }}</strong></td>
                    </tr>
                </table>
                
                <button class="btn btn-portojek-outline w-100" data-bs-toggle="modal" 
                        data-bs-target="#editVehicleModal">
                    <i class="bi bi-car-front me-1"></i> Edit Kendaraan
                </button>
            </div>
        </div>
    </div>
    
    <!-- Documents & Stats -->
    <div class="col-md-8 mb-4">
        <!-- Documents -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Dokumen & Lisensi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <h6>Lisensi Mengemudi</h6>
                                <div class="mb-2">
                                    <small class="text-muted">Nomor</small>
                                    <div>{{ $driver->license_number }}</div>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted">Masa Berlaku</small>
                                    <div>
                                        {{ $driver->license_expiry ? $driver->license_expiry->format('d F Y') : '-' }}
                                        @if($driver->has_valid_license)
                                            <span class="badge bg-success ms-2">Valid</span>
                                        @else
                                            <span class="badge bg-danger ms-2">Kadaluarsa</span>
                                        @endif
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-primary w-100" 
                                        data-bs-toggle="modal" data-bs-target="#editLicenseModal">
                                    <i class="bi bi-pencil me-1"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <h6>Asuransi Kendaraan</h6>
                                <div class="mb-2">
                                    <small class="text-muted">Nomor</small>
                                    <div>{{ $driver->insurance_number ?? '-' }}</div>
                                </div>
                                <div class="mb-3">
                                    <small class="text-muted">Masa Berlaku</small>
                                    <div>
                                        {{ $driver->insurance_expiry ? $driver->insurance_expiry->format('d F Y') : '-' }}
                                        @if($driver->has_valid_insurance)
                                            <span class="badge bg-success ms-2">Valid</span>
                                        @else
                                            <span class="badge bg-danger ms-2">Kadaluarsa</span>
                                        @endif
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-primary w-100" 
                                        data-bs-toggle="modal" data-bs-target="#editInsuranceModal">
                                    <i class="bi bi-pencil me-1"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Pastikan semua dokumen selalu valid untuk kelancaran layanan.
                </div>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Statistik Performa</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-4">
                        <div class="display-4 text-primary mb-2">{{ $driver->rating }}</div>
                        <small class="text-muted">Rating</small>
                        <div class="mt-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($driver->rating))
                                    <i class="bi bi-star-fill text-warning"></i>
                                @elseif($i - 0.5 <= $driver->rating)
                                    <i class="bi bi-star-half text-warning"></i>
                                @else
                                    <i class="bi bi-star text-warning"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                    
                    <div class="col-md-3 text-center mb-4">
                        <div class="display-4 text-success mb-2">{{ $driver->completed_rides }}</div>
                        <small class="text-muted">Selesai</small>
                        <div class="mt-2">
                            <small class="text-success">
                                {{ $driver->total_rides > 0 ? round(($driver->completed_rides / $driver->total_rides) * 100, 1) : 0 }}%
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-md-3 text-center mb-4">
                        <div class="display-4 text-info mb-2">{{ $driver->total_rides }}</div>
                        <small class="text-muted">Total Antrian</small>
                        <div class="mt-2">
                            <small class="text-muted">Sejak {{ $driver->joined_date->format('M Y') }}</small>
                        </div>
                    </div>
                    
                    <div class="col-md-3 text-center mb-4">
                        <div class="display-4 text-warning mb-2">{{ $driver->cancelled_rides }}</div>
                        <small class="text-muted">Dibatalkan</small>
                        <div class="mt-2">
                            <small class="text-danger">
                                {{ $driver->total_rides > 0 ? round(($driver->cancelled_rides / $driver->total_rides) * 100, 1) : 0 }}%
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <h6 class="mt-4 mb-3">Aktivitas Terakhir</h6>
                <div class="list-group">
                    @foreach($recentActivities as $activity)
                    <div class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">{{ $activity->description }}</h6>
                            <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                        </div>
                        <small class="text-muted">{{ $activity->queue_number ?? '' }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" name="name" 
                               value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" 
                               value="{{ $user->email }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telepon *</label>
                        <input type="text" class="form-control" name="phone" 
                               value="{{ $user->phone }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" class="form-control" name="avatar" 
                               accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-portojek">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div class="modal fade" id="editVehicleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Informasi Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.vehicle.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Merek</label>
                            <input type="text" class="form-control" name="vehicle_brand" 
                                   value="{{ $driver->vehicle_brand }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Model</label>
                            <input type="text" class="form-control" name="vehicle_model" 
                                   value="{{ $driver->vehicle_model }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" class="form-control" name="vehicle_year" 
                                   value="{{ $driver->vehicle_year }}" min="2000" max="{{ date('Y') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Warna</label>
                            <input type="text" class="form-control" name="vehicle_color" 
                                   value="{{ $driver->vehicle_color }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Plat Nomor</label>
                        <input type="text" class="form-control" name="vehicle_number" 
                               value="{{ $driver->vehicle_number }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Kendaraan</label>
                        <input type="file" class="form-control" name="vehicle_photo" 
                               accept="image/*">
                        @if($driver->vehicle_photo)
                            <small class="text-muted">Foto saat ini: {{ basename($driver->vehicle_photo) }}</small>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-portojek">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit License Modal -->
<div class="modal fade" id="editLicenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Lisensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.license.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nomor Lisensi *</label>
                        <input type="text" class="form-control" name="license_number" 
                               value="{{ $driver->license_number }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Masa Berlaku *</label>
                        <input type="date" class="form-control" name="license_expiry" 
                               value="{{ $driver->license_expiry ? $driver->license_expiry->format('Y-m-d') : '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Lisensi (Opsional)</label>
                        <input type="file" class="form-control" name="license_photo" 
                               accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-portojek">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Insurance Modal -->
<div class="modal fade" id="editInsuranceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Asuransi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.insurance.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nomor Asuransi</label>
                        <input type="text" class="form-control" name="insurance_number" 
                               value="{{ $driver->insurance_number }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Masa Berlaku</label>
                        <input type="date" class="form-control" name="insurance_expiry" 
                               value="{{ $driver->insurance_expiry ? $driver->insurance_expiry->format('Y-m-d') : '' }}">
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Asuransi yang valid akan meningkatkan kepercayaan customer.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-portojek">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .list-group-item {
        border: none;
        border-bottom: 1px solid #e5e7eb;
        padding: 12px 0;
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }
</style>
@endpush
@endsection