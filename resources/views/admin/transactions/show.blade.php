@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Transaksi</h6>
                    <div class="btn-group">
                        <a href="{{ route('admin.transactions.edit', $transaction) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Kode Transaksi</th>
                                    <td><strong>{{ $transaction->transaction_code }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Pelanggan</th>
                                    <td>
                                        {{ $transaction->user->name }}<br>
                                        <small class="text-muted">{{ $transaction->user->email }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Layanan</th>
                                    <td>{{ $transaction->service->name }}</td>
                                </tr>
                                @if($transaction->queue)
                                <tr>
                                    <th>Antrian</th>
                                    <td>
                                        {{ $transaction->queue->queue_number }}<br>
                                        <small class="text-muted">{{ $transaction->queue->service->name }}</small>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Jumlah</th>
                                    <td>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Pajak</th>
                                    <td>Rp {{ number_format($transaction->tax, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td>{{ $transaction->payment_method_label }}</td>
                                </tr>
                                @if($transaction->payment_reference)
                                <tr>
                                    <th>Referensi</th>
                                    <td>{{ $transaction->payment_reference }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @php
                                            $statusInfo = $transaction->status_info;
                                        @endphp
                                        <span class="badge bg-{{ $statusInfo['color'] }}">
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </td>
                                </tr>
                                @if($transaction->paid_at)
                                <tr>
                                    <th>Waktu Bayar</th>
                                    <td>{{ $transaction->paid_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    
                    @if($transaction->notes)
                    <div class="mt-3">
                        <h6>Catatan:</h6>
                        <div class="card card-body bg-light">
                            {{ $transaction->notes }}
                        </div>
                    </div>
                    @endif
                    
                    <!-- Payment Actions -->
                    @if($transaction->status === 'pending')
                    <div class="mt-4">
                        <h6>Tandai Sebagai Dibayar:</h6>
                        <form action="{{ route('admin.transactions.mark-paid', $transaction) }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label for="payment_method" class="form-label">Metode Pembayaran</label>
                                <select class="form-control" id="payment_method" name="payment_method" required>
                                    <option value="cash">Tunai</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="qris">QRIS</option>
                                    <option value="edc">EDC</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="payment_reference" class="form-label">Referensi Pembayaran</label>
                                <input type="text" class="form-control" id="payment_reference" name="payment_reference" 
                                       placeholder="Nomor referensi...">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check me-1"></i> Tandai Sebagai Dibayar
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection