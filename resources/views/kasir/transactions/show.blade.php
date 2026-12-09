@extends('layouts.kasir')

@section('title', 'Struk '.$transaction->receipt_no)

@section('actions')
    <a href="{{ route('kasir.orders.index') }}" class="btn btn-light btn-sm">Pesanan masuk</a>
    <a href="{{ route('kasir.pos.index') }}" class="btn btn-primary btn-sm">Transaksi baru</a>
@endsection

@section('content')
    @php $order = $transaction->order; @endphp

    <div class="sg-receipt">
        <h2>SOSIEGO</h2>
        <p class="text-center mb-0">instagram.com/sosiego.id</p>
        @if($transaction->isVoided())<p class="sg-receipt-void">TRANSAKSI DIBATALKAN</p>@endif
        <hr>
        <div class="sg-rc-row"><span>No. struk</span><span>{{ $transaction->receipt_no }}</span></div>
        <div class="sg-rc-row"><span>Pesanan</span><span>{{ $order->code }}</span></div>
        <div class="sg-rc-row"><span>Tanggal</span><span>{{ $transaction->created_at->format('d/m/Y H.i') }}</span></div>
        <div class="sg-rc-row"><span>Pelanggan</span><span>{{ $order->customer_name }}</span></div>
        <div class="sg-rc-row"><span>Jenis</span><span>{{ \App\Models\Order::TYPE_LABELS[$order->order_type] }}@if($order->table_no), meja {{ $order->table_no }}@endif</span></div>
        <hr>
        @foreach($transaction->items as $item)
            <div>{{ $item->item_name }}@if($item->variant_summary) ({{ $item->variant_summary }})@endif</div>
            <div class="sg-rc-row mb-1"><span>{{ $item->qty }} x {{ number_format($item->unit_price, 0, ',', '.') }}</span><span>{{ number_format($item->line_total, 0, ',', '.') }}</span></div>
        @endforeach
        <hr>
        <div class="sg-rc-row fw-bold"><span>TOTAL</span><span>@rupiah($transaction->total)</span></div>
        <div class="sg-rc-row"><span>Bayar ({{ \App\Models\Order::PAYMENT_LABELS[$transaction->payment_method] }})</span><span>@rupiah($transaction->paid_amount)</span></div>
        @if($transaction->payment_method === 'tunai')
            <div class="sg-rc-row"><span>Kembali</span><span>@rupiah($transaction->change_amount)</span></div>
        @endif
        <hr>
        <p class="text-center mb-0">Terima kasih</p>
    </div>

    <p class="text-center small text-muted-sg mt-3 no-print">Cetak struk dengan Ctrl + P.</p>
@endsection
