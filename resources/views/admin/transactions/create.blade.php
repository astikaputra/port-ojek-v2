@extends('layouts.admin')

@section('title', 'Tambah Transaksi Baru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tambah Transaksi Baru</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transactions.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Pelanggan *</label>
                            <select class="form-control" id="user_id" name="user_id" required>
                                <option value="">Pilih Pelanggan</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="service_id" class="form-label">Layanan *</label>
                            <select class="form-control" id="service_id" name="service_id" required>
                                <option value="">Pilih Layanan</option>
                                @foreach($services as $service)
                                <option value="{{ $service->id }}" data-price="{{ $service->price }}"
                                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Jumlah (Rp) *</label>
                                <input type="number" class="form-control" id="amount" name="amount" 
                                       value="{{ old('amount') }}" min="0" step="100" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tax" class="form-label">Pajak (Rp)</label>
                                <input type="number" class="form-control" id="tax" name="tax" 
                                       value="{{ old('tax', 0) }}" min="0" step="100">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">Metode Pembayaran *</label>
                                <select class="form-control" id="payment_method" name="payment_method" required>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Tunai</option>
                                    <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                    <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                                    <option value="edc" {{ old('payment_method') == 'edc' ? 'selected' : '' }}>EDC</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="payment_reference" class="form-label">Referensi Pembayaran</label>
                                <input type="text" class="form-control" id="payment_reference" name="payment_reference" 
                                       value="{{ old('payment_reference') }}" placeholder="Nomor referensi...">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="success" {{ old('status') == 'success' ? 'selected' : '' }}>Sukses</option>
                                <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Gagal</option>
                                <option value="refunded" {{ old('status') == 'refunded' ? 'selected' : '' }}>Refund</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-fill amount based on selected service
    document.getElementById('service_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const price = selectedOption.getAttribute('data-price');
        if (price) {
            document.getElementById('amount').value = price;
        }
    });
</script>
@endsection