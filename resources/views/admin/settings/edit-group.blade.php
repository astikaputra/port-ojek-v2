@extends('layouts.admin')

@section('title', "Edit Pengaturan - $groupName")

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ $groupName }}</h1>
        <div>
            <a href="{{ route('admin.settings.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Pengaturan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.group.update', $group) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        @foreach($fieldConfigs as $key => $config)
                        @php
                            $setting = $settings->where('key', $key)->first();
                            $value = $setting ? $setting->value : '';
                            $type = $config['type'];
                        @endphp
                        
                        <div class="mb-4">
                            <label for="{{ $key }}" class="form-label">
                                <strong>{{ $config['label'] }}</strong>
                                @if(isset($config['validation']) && str_contains($config['validation'], 'required'))
                                <span class="text-danger">*</span>
                                @endif
                            </label>
                            
                            @if(isset($config['description']))
                            <p class="text-muted small mb-2">{{ $config['description'] }}</p>
                            @endif
                            
                            @if($type === 'boolean')
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       id="{{ $key }}" name="{{ $key }}" 
                                       value="1" {{ $value ? 'checked' : '' }}>
                                <label class="form-check-label" for="{{ $key }}">
                                    {{ $value ? 'Aktif' : 'Nonaktif' }}
                                </label>
                            </div>
                            
                            @elseif($type === 'array')
                            <div class="border rounded p-3">
                                @php
                                    $arrayValue = $value ? json_decode($value, true) : [];
                                    $options = ['cash' => 'Tunai', 'qris' => 'QRIS', 'bank_transfer' => 'Transfer Bank', 
                                                'e_wallet' => 'E-Wallet', 'credit_card' => 'Kartu Kredit'];
                                @endphp
                                @foreach($options as $optionValue => $optionLabel)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           id="{{ $key }}_{{ $optionValue }}" 
                                           name="{{ $key }}[]" 
                                           value="{{ $optionValue }}"
                                           {{ in_array($optionValue, $arrayValue) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="{{ $key }}_{{ $optionValue }}">
                                        {{ $optionLabel }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            
                            @elseif($type === 'text' || $type === 'string')
                            <input type="text" class="form-control" id="{{ $key }}" name="{{ $key }}" 
                                   value="{{ old($key, $value) }}"
                                   @if(isset($config['placeholder'])) placeholder="{{ $config['placeholder'] }}" @endif>
                            
                            @elseif($type === 'email')
                            <input type="email" class="form-control" id="{{ $key }}" name="{{ $key }}" 
                                   value="{{ old($key, $value) }}">
                            
                            @elseif($type === 'url')
                            <input type="url" class="form-control" id="{{ $key }}" name="{{ $key }}" 
                                   value="{{ old($key, $value) }}">
                            
                            @elseif($type === 'number' || $type === 'integer' || $type === 'float')
                            <input type="number" class="form-control" id="{{ $key }}" name="{{ $key }}" 
                                   value="{{ old($key, $value) }}"
                                   @if(isset($config['min'])) min="{{ $config['min'] }}" @endif
                                   @if(isset($config['max'])) max="{{ $config['max'] }}" @endif
                                   @if(isset($config['step'])) step="{{ $config['step'] }}" @endif>
                            
                            @elseif($type === 'textarea')
                            <textarea class="form-control" id="{{ $key }}" name="{{ $key }}" 
                                      rows="3">{{ old($key, $value) }}</textarea>
                            
                            @elseif($type === 'select')
                            <select class="form-control" id="{{ $key }}" name="{{ $key }}">
                                @foreach($config['options'] as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" {{ $value == $optionValue ? 'selected' : '' }}>
                                    {{ $optionLabel }}
                                </option>
                                @endforeach
                            </select>
                            @endif
                            
                            @error($key)
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        @endforeach
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Info Panel -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Info Grup</h6>
                </div>
                <div class="card-body">
                    <h6>{{ $groupName }}</h6>
                    <p class="small text-muted">
                        Grup ini berisi {{ count($fieldConfigs) }} pengaturan.
                    </p>
                    
                    <hr>
                    
                    <h6>Pengaturan Tersedia:</h6>
                    <ul class="list-unstyled small">
                        @foreach($fieldConfigs as $key => $config)
                        <li class="mb-1">
                            <i class="fas fa-cog text-primary me-1"></i>
                            {{ $config['label'] }}
                            @if(isset($config['validation']) && str_contains($config['validation'], 'required'))
                            <span class="badge bg-danger ms-1">Required</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection