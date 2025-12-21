@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Sistem</h1>
        <div>
            <button type="button" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm" 
                    onclick="confirmReset()">
                <i class="fas fa-redo fa-sm text-white-50"></i> Reset Default
            </button>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Settings Navigation -->
        <div class="col-xl-3 col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kelompok Pengaturan</h6>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($settingGroups as $groupKey => $group)
                        <a href="{{ route('admin.settings.group.edit', $groupKey) }}" 
                           class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="{{ $group['icon'] ?? 'fas fa-cog' }} me-2"></i>
                            {{ $group['label'] }}
                            @if($settings->has($groupKey))
                            <span class="badge bg-primary ms-auto">{{ $settings[$groupKey]->count() }}</span>
                            @endif
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Info Panel -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Sistem</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        @php
                            $companyLogo = \App\Models\Setting::getValue('company_logo');
                            $companyName = \App\Models\Setting::getValue('company_name', 'PORT-OJEK-V2');
                        @endphp
                        @if($companyLogo)
                        <img src="{{ asset('storage/' . $companyLogo) }}" alt="Logo" class="mb-3" style="max-height: 80px;">
                        @else
                        <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                        @endif
                        <h5>{{ $companyName }}</h5>
                        <p class="text-muted">Versi 2.0.0</p>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <h6>Status Sistem</h6>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Layanan:</span>
                            <span class="badge bg-success">Aktif</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Database:</span>
                            <span class="badge bg-success">Terhubung</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Storage:</span>
                            <span class="badge bg-success">Tersedia</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Timezone:</span>
                            <span>{{ \App\Models\Setting::getValue('timezone', 'Asia/Jakarta') }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <h6>Statistik</h6>
                        <small class="d-block">Layanan: {{ $stats['totalServices'] }}</small>
                        <small class="d-block">Transaksi: {{ $stats['totalTransactions'] }}</small>
                        <small class="d-block">Pendapatan: Rp {{ number_format($stats['monthlyRevenue'], 0, ',', '.') }}</small>
                        <small class="d-block">Komisi Driver: Rp {{ number_format($stats['driverCommission'], 0, ',', '.') }}</small>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Settings Content -->
        <div class="col-xl-9 col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Semua Pengaturan</h6>
                </div>
                <div class="card-body">
                    @foreach($settingGroups as $groupKey => $group)
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="{{ $group['icon'] ?? 'fas fa-cog' }} me-2"></i>
                            {{ $group['label'] }}
                            <a href="{{ route('admin.settings.group.edit', $groupKey) }}" 
                               class="btn btn-sm btn-outline-primary float-end">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </h5>
                        
                        @if($settings->has($groupKey))
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th width="30%">Key</th>
                                        <th>Value</th>
                                        <th width="15%">Type</th>
                                        <th width="10%">Public</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($settings[$groupKey] as $setting)
                                    <tr>
                                        <td>
                                            <strong>{{ $setting->key }}</strong>
                                            @if($setting->description)
                                            <br>
                                            <small class="text-muted">{{ $setting->description }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($setting->type === 'boolean')
                                            <span class="badge bg-{{ $setting->value ? 'success' : 'secondary' }}">
                                                {{ $setting->value ? 'Yes' : 'No' }}
                                            </span>
                                            @elseif($setting->type === 'array')
                                            <code>{{ json_decode($setting->value, true) ? implode(', ', json_decode($setting->value, true)) : 'Empty' }}</code>
                                            @elseif(strlen($setting->value) > 50)
                                            <span title="{{ $setting->value }}">
                                                {{ Str::limit($setting->value, 50) }}
                                            </span>
                                            @else
                                            {{ $setting->value }}
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $setting->type }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($setting->is_public)
                                            <i class="fas fa-eye text-success"></i>
                                            @else
                                            <i class="fas fa-eye-slash text-secondary"></i>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Belum ada pengaturan untuk grup ini.
                            <a href="{{ route('admin.settings.group.edit', $groupKey) }}" class="alert-link">
                                Tambah pengaturan baru
                            </a>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmReset() {
        Swal.fire({
            title: 'Reset Pengaturan?',
            text: 'Semua pengaturan akan dikembalikan ke nilai default. Tindakan ini tidak dapat dibatalkan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("admin.settings.reset") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire(
                            'Berhasil!',
                            'Pengaturan telah direset.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                })
                .catch(error => {
                    Swal.fire(
                        'Error!',
                        'Terjadi kesalahan saat mereset pengaturan.',
                        'error'
                    );
                });
            }
        });
    }
</script>
@endsection