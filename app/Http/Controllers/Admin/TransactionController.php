<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request)
    {
        // Filter parameters
        $status = $request->input('status');
        $paymentMethod = $request->input('payment_method');
        $date = $request->input('date', today()->format('Y-m-d'));
        $search = $request->input('search');
        
        // Query transactions
        $query = Transaction::with(['user', 'queue', 'driver', 'confirmedBy'])
            ->latest();
        
        // Apply filters
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }
        
        if ($date) {
            $query->whereDate('created_at', $date);
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhere('receipt_number', 'like', "%{$search}%")
                  ->orWhere('external_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('driver', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        $transactions = $query->paginate(20);
        
        // Statistics
        $stats = [
            'total' => Transaction::count(),
            'today_total' => Transaction::whereDate('created_at', today())->count(),
            'today_amount' => Transaction::whereDate('created_at', today())->where('status', 'success')->sum('total_amount'),
            'total_amount' => Transaction::where('status', 'success')->sum('total_amount'),
            'total_admin_fee' => Transaction::where('status', 'success')->sum('admin_fee'),
            'total_driver_commission' => Transaction::where('status', 'success')->sum('driver_commission'),
            'pending' => Transaction::where('status', 'pending')->count(),
            'waiting_payment' => Transaction::where('status', 'waiting_payment')->count(),
            'success' => Transaction::where('status', 'success')->count(),
            'failed' => Transaction::whereIn('status', ['failed', 'expired'])->count(),
        ];
        
        // Filter options
        $statusOptions = [
            '' => 'Semua Status',
            'pending' => 'Menunggu',
            'waiting_payment' => 'Menunggu Pembayaran',
            'processing' => 'Diproses',
            'success' => 'Sukses',
            'failed' => 'Gagal',
            'expired' => 'Kadaluarsa',
            'refunded' => 'Dikembalikan',
        ];
        
        $paymentMethodOptions = [
            '' => 'Semua Metode',
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'credit_card' => 'Kartu Kredit',
        ];
        
        return view('admin.transactions.index', compact(
            'transactions', 
            'stats', 
            'statusOptions', 
            'paymentMethodOptions',
            'status',
            'paymentMethod',
            'date',
            'search'
        ));
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'queue', 'driver', 'confirmedBy']);
        
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $queues = Queue::with(['user', 'service'])
            ->where('status', 'completed')
            ->whereDoesntHave('transaction')
            ->get();
        
        $drivers = User::where('role', 'driver')->get();
        
        return view('admin.transactions.create', compact('queues', 'drivers'));
    }

    /**
     * Store a newly created transaction in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'queue_id' => 'required|exists:queues,id',
            'amount' => 'required|numeric|min:0',
            'admin_fee' => 'nullable|numeric|min:0',
            'driver_commission' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,qris,bank_transfer,e_wallet,credit_card',
            'status' => 'required|in:pending,waiting_payment,processing,success,failed,expired,refunded',
            'receipt_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'proof_of_payment' => 'nullable|image|max:2048',
        ]);
        
        $queue = Queue::findOrFail($request->queue_id);
        
        // Handle proof of payment upload
        $proofPath = null;
        if ($request->hasFile('proof_of_payment')) {
            $proofPath = $request->file('proof_of_payment')->store('proofs', 'public');
        }
        
        $transactionData = [
            'queue_id' => $request->queue_id,
            'user_id' => $queue->user_id,
            'driver_id' => $request->driver_id,
            'amount' => $request->amount,
            'admin_fee' => $request->admin_fee ?? 0,
            'driver_commission' => $request->driver_commission ?? 0,
            'total_amount' => $request->amount + ($request->admin_fee ?? 0),
            'payment_method' => $request->payment_method,
            'status' => $request->status,
            'receipt_number' => $request->receipt_number,
            'notes' => $request->notes,
            'proof_of_payment' => $proofPath,
        ];
        
        // Set payment dates based on status
        if ($request->status === 'success') {
            $transactionData['paid_at'] = now();
            $transactionData['confirmed_at'] = now();
            $transactionData['confirmed_by'] = auth()->id();
        }
        
        $transaction = Transaction::create($transactionData);
        
        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(Transaction $transaction)
    {
        $transaction->load(['user', 'queue', 'driver']);
        
        $queues = Queue::with(['user', 'service'])
            ->where('status', 'completed')
            ->where(function($query) use ($transaction) {
                $query->whereDoesntHave('transaction')
                      ->orWhere('id', $transaction->queue_id);
            })
            ->get();
        
        $drivers = User::where('role', 'driver')->get();
        
        $statusOptions = [
            'pending' => 'Menunggu',
            'waiting_payment' => 'Menunggu Pembayaran',
            'processing' => 'Diproses',
            'success' => 'Sukses',
            'failed' => 'Gagal',
            'expired' => 'Kadaluarsa',
            'refunded' => 'Dikembalikan',
        ];
        
        $paymentMethodOptions = [
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'credit_card' => 'Kartu Kredit',
        ];
        
        return view('admin.transactions.edit', compact(
            'transaction', 
            'queues', 
            'drivers',
            'statusOptions', 
            'paymentMethodOptions'
        ));
    }

    /**
     * Update the specified transaction in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'queue_id' => 'required|exists:queues,id',
            'driver_id' => 'nullable|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'admin_fee' => 'nullable|numeric|min:0',
            'driver_commission' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,qris,bank_transfer,e_wallet,credit_card',
            'status' => 'required|in:pending,waiting_payment,processing,success,failed,expired,refunded',
            'receipt_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'proof_of_payment' => 'nullable|image|max:2048',
        ]);
        
        $queue = Queue::findOrFail($request->queue_id);
        
        $updateData = [
            'queue_id' => $request->queue_id,
            'user_id' => $queue->user_id,
            'driver_id' => $request->driver_id,
            'amount' => $request->amount,
            'admin_fee' => $request->admin_fee ?? 0,
            'driver_commission' => $request->driver_commission ?? 0,
            'total_amount' => $request->amount + ($request->admin_fee ?? 0),
            'payment_method' => $request->payment_method,
            'status' => $request->status,
            'receipt_number' => $request->receipt_number,
            'notes' => $request->notes,
        ];
        
        // Handle proof of payment upload
        if ($request->hasFile('proof_of_payment')) {
            // Delete old proof if exists
            if ($transaction->proof_of_payment) {
                Storage::disk('public')->delete($transaction->proof_of_payment);
            }
            $updateData['proof_of_payment'] = $request->file('proof_of_payment')->store('proofs', 'public');
        }
        
        // Jika status berubah menjadi success, set paid_at dan confirmed_at
        if ($request->status === 'success' && $transaction->status !== 'success') {
            $updateData['paid_at'] = now();
            $updateData['confirmed_at'] = now();
            $updateData['confirmed_by'] = auth()->id();
        }
        
        // Jika status berubah dari success ke lainnya, reset paid_at dan confirmed_at
        if ($transaction->status === 'success' && $request->status !== 'success') {
            $updateData['paid_at'] = null;
            $updateData['confirmed_at'] = null;
            $updateData['confirmed_by'] = null;
        }
        
        $transaction->update($updateData);
        
        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified transaction from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // Delete proof of payment if exists
        if ($transaction->proof_of_payment) {
            Storage::disk('public')->delete($transaction->proof_of_payment);
        }
        
        $transaction->delete();
        
        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Mark transaction as paid.
     */
    public function markAsPaid(Request $request, Transaction $transaction)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,qris,bank_transfer,e_wallet,credit_card',
            'receipt_number' => 'nullable|string|max:255',
            'proof_of_payment' => 'nullable|image|max:2048',
        ]);
        
        $proofPath = null;
        if ($request->hasFile('proof_of_payment')) {
            // Delete old proof if exists
            if ($transaction->proof_of_payment) {
                Storage::disk('public')->delete($transaction->proof_of_payment);
            }
            $proofPath = $request->file('proof_of_payment')->store('proofs', 'public');
        }
        
        $transaction->markAsPaid(
            $request->payment_method,
            $request->receipt_number,
            $proofPath
        );
        
        return back()->with('success', 'Transaksi berhasil ditandai sebagai dibayar.');
    }

    /**
     * Confirm transaction manually.
     */
    public function confirmTransaction(Request $request, Transaction $transaction)
    {
        $request->validate([
            'receipt_number' => 'nullable|string|max:255',
        ]);
        
        $transaction->update([
            'status' => 'success',
            'confirmed_at' => now(),
            'confirmed_by' => auth()->id(),
            'receipt_number' => $request->receipt_number ?: $transaction->receipt_number,
        ]);
        
        return back()->with('success', 'Transaksi berhasil dikonfirmasi.');
    }

    /**
     * Mark as waiting payment.
     */
    public function markAsWaitingPayment(Transaction $transaction)
    {
        $transaction->markAsWaitingPayment();
        
        return back()->with('success', 'Transaksi ditandai sebagai menunggu pembayaran.');
    }

    /**
     * Delete proof of payment.
     */
    public function deleteProofOfPayment(Transaction $transaction)
    {
        if ($transaction->proof_of_payment) {
            Storage::disk('public')->delete($transaction->proof_of_payment);
            $transaction->update(['proof_of_payment' => null]);
        }
        
        return back()->with('success', 'Bukti pembayaran berhasil dihapus.');
    }

    /**
     * Export transactions to CSV.
     */
    public function export(Request $request)
    {
        $transactions = Transaction::with(['user', 'queue', 'driver'])
            ->whereDate('created_at', $request->input('date', today()))
            ->where('status', 'success')
            ->get();
        
        $filename = 'transactions-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, [
                'Kode Transaksi',
                'Tanggal',
                'Pelanggan',
                'Driver',
                'Jumlah',
                'Biaya Admin',
                'Komisi Driver',
                'Total',
                'Metode Pembayaran',
                'No. Resi',
                'Status'
            ]);
            
            // Data
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->transaction_code,
                    $transaction->created_at->format('d/m/Y H:i'),
                    $transaction->user->name,
                    $transaction->driver ? $transaction->driver->name : '-',
                    $transaction->amount,
                    $transaction->admin_fee,
                    $transaction->driver_commission,
                    $transaction->total_amount,
                    $transaction->payment_method_label,
                    $transaction->receipt_number ?? '-',
                    $transaction->status_info['label'],
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get daily transaction summary.
     */
    public function summary(Request $request)
    {
        $startDate = $request->input('start_date', today()->subDays(7)->format('Y-m-d'));
        $endDate = $request->input('end_date', today()->format('Y-m-d'));
        
        $transactions = Transaction::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'success')
            ->get()
            ->groupBy(function($item) {
                return $item->created_at->format('Y-m-d');
            })
            ->map(function($items) {
                return [
                    'count' => $items->count(),
                    'amount' => $items->sum('total_amount'),
                    'admin_fee' => $items->sum('admin_fee'),
                    'driver_commission' => $items->sum('driver_commission'),
                ];
            });
        
        return response()->json([
            'success' => true,
            'data' => $transactions,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * Show transaction report.
     */
    public function report(Request $request)
    {
        $startDate = $request->input('start_date', today()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', today()->format('Y-m-d'));
        
        $transactions = Transaction::with(['user', 'driver'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'success')
            ->get();
        
        $summary = [
            'total_transactions' => $transactions->count(),
            'total_amount' => $transactions->sum('total_amount'),
            'total_admin_fee' => $transactions->sum('admin_fee'),
            'total_driver_commission' => $transactions->sum('driver_commission'),
            'net_income' => $transactions->sum('total_amount') - $transactions->sum('driver_commission'),
        ];
        
        // Group by payment method
        $paymentMethods = $transactions->groupBy('payment_method')->map(function($items) {
            return [
                'count' => $items->count(),
                'amount' => $items->sum('total_amount'),
            ];
        });
        
        // Group by driver
        $driverSummary = $transactions->whereNotNull('driver_id')
            ->groupBy('driver_id')
            ->map(function($items) {
                $driver = $items->first()->driver;
                return [
                    'driver_name' => $driver ? $driver->name : 'Unknown',
                    'total_transactions' => $items->count(),
                    'total_commission' => $items->sum('driver_commission'),
                ];
            });
        
        return view('admin.transactions.report', compact(
            'transactions',
            'summary',
            'paymentMethods',
            'driverSummary',
            'startDate',
            'endDate'
        ));
    }
}