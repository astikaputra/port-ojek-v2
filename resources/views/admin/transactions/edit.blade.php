@extends('layouts.admin')

@section('title', 'Edit Transaksi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Transaksi</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transactions.update', $transaction) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Kode Transaksi</label>
                            <input type="text" class="form-control bg-light" value="{{ $transaction->transaction_code }}" readonly>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Jumlah (Rp) *</label>
                                <input type="number" class="form-control" id="amount" name="amount" 
                                       value="{{ old('amount', $transaction->amount) }}" min="0" step="100" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tax" class="form-label">Pajak (Rp)</label>
                                <input type="number" class="form-control" id="tax" name="tax" 
                                       value="{{ old('tax', $transaction->tax) }}" min="0" step="100">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">Metode Pembayaran *</label>
                                <select class="form-control" id="payment_method" name="payment_method" required>
                                    @foreach($paymentMethodOptions as $value => $label)
                                    <option value="{{ $value }}" {{ $transaction->payment_method == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="payment_reference" class="form-label">Referensi Pembayaran</label>
                                <input type="text" class="form-control" id="payment_reference" name="payment_reference" 
                                       value="{{ old('payment_reference', $transaction->payment_reference) }}" 
                                       placeholder="Nomor referensi...">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-control" id="status" name="status" required>
                                @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}" {{ $transaction->status == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $transaction->notes) }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection