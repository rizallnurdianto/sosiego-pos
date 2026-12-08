@extends('layouts.kasir')

@section('title', 'Transaksi')

@section('actions')
    <form method="GET" action="{{ route('kasir.transactions.index') }}" class="d-flex align-items-center gap-2">
        <input class="form-control form-control-sm" type="date" name="date" value="{{ $date }}" max="{{ today()->toDateString() }}" aria-label="Tanggal">
        <button class="btn btn-light btn-sm">Tampilkan</button>
    </form>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="sg-metric"><span>Total penjualan</span><b>@rupiah($summary['total'])</b></div></div>
        <div class="col-6 col-lg-3"><div class="sg-metric"><span>Jumlah transaksi</span><b>{{ $summary['count'] }}</b></div></div>
        <div class="col-6 col-lg-3"><div class="sg-metric"><span>Tunai</span><b>@rupiah($summary['tunai'])</b></div></div>
        <div class="col-6 col-lg-3"><div class="sg-metric"><span>QRIS</span><b>@rupiah($summary['nontunai'])</b></div></div>
    </div>

    <div class="sg-panel table-responsive">
        <div class="sg-panel-head">
            <h2>{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, j F Y') }}</h2>
            <span class="small text-muted-sg">Transaksi batal tidak dihitung</span>
        </div>
        @if($transactions->isEmpty())
            <div class="sg-panel-body text-center text-muted-sg py-5">Belum ada transaksi pada tanggal ini.</div>
        @else
            <table class="table sg-table align-middle">
                <thead>
                    <tr><th>Jam</th><th>No. struk</th><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th class="num">Total</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                        <tr @class(['text-muted-sg' => $transaction->isVoided()])>
                            <td class="tabular">{{ $transaction->created_at->format('H.i') }}</td>
                            <td class="tabular fw-semibold">{{ $transaction->receipt_no }}</td>
                            <td class="tabular">{{ $transaction->order->code }}</td>
                            <td>{{ $transaction->order->customer_name }}</td>
                            <td>{{ \App\Models\Order::PAYMENT_LABELS[$transaction->payment_method] }}</td>
                            <td class="num">
                                @if($transaction->isVoided())<span class="sg-status sg-status-dibatalkan me-1">Batal</span><s>@rupiah($transaction->total)</s>
                                @else @rupiah($transaction->total)
                                @endif
                            </td>
                            <td class="text-end"><a class="btn btn-light btn-sm" href="{{ route('kasir.transactions.show', $transaction) }}">Struk</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
