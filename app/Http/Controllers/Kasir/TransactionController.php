<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/** Riwayat transaksi harian + struk. */
class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today']]);
        $date = $data['date'] ?? today()->toDateString();
        $day = Carbon::parse($date);

        $transactions = Transaction::with('order')
            ->where('created_at', '>=', $day->copy()->startOfDay())
            ->where('created_at', '<', $day->copy()->addDay()->startOfDay())
            ->latest('id')
            ->get();

        // Transaksi yang dibatalkan tidak ikut dihitung
        $valid = $transactions->reject->isVoided();
        $summary = [
            'count' => $valid->count(),
            'total' => $valid->sum('total'),
            'tunai' => $valid->where('payment_method', 'tunai')->sum('total'),
            'nontunai' => $valid->where('payment_method', 'nontunai')->sum('total'),
        ];

        return view('kasir.transactions.index', compact('date', 'transactions', 'summary'));
    }

    /** Struk (halaman siap cetak). */
    public function show(Transaction $transaction): View
    {
        return view('kasir.transactions.show', ['transaction' => $transaction->load(['items', 'order'])]);
    }
}
