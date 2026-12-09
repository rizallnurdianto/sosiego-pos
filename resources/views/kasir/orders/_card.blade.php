@php
    $next = ['diterima' => ['diproses', 'Proses'], 'diproses' => ['selesai', 'Selesai']][$order->status] ?? null;
    $minutes = (int) $order->created_at->diffInMinutes(now());
    $isNew = $order->status === 'diterima' && $order->source === 'web' && $minutes < 3;
    $isLate = $order->isActive() && $minutes >= 15;
    $transaction = $order->transaction;
@endphp

<article @class(['sg-ticket', 'st-'.$order->status, 'is-new' => $isNew])>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
            <div class="sg-ticket-code text-nowrap">{{ $order->code }}</div>
            <div @class(['small', 'text-danger fw-semibold' => $isLate, 'text-muted-sg' => ! $isLate])>
                {{ $order->created_at->format('H.i') }} · {{ $minutes < 1 ? 'baru saja' : ($minutes < 60 ? "$minutes menit" : intdiv($minutes, 60).' jam') }}
            </div>
        </div>
        <div class="d-flex gap-1">
            @if($isNew)<span class="sg-tag sg-tag-new">Baru</span>@endif
            <span class="sg-tag">{{ $order->source === 'web' ? 'Web' : 'Kasir' }}</span>
        </div>
    </div>

    <div class="small mt-2">
        <span class="fw-semibold">{{ $order->customer_name }}</span>
        <span class="text-muted-sg">· {{ \App\Models\Order::TYPE_LABELS[$order->order_type] }}@if($order->table_no), meja {{ $order->table_no }}@endif</span>
    </div>

    <ul class="sg-ticket-items">
        @foreach($order->items as $item)
            <li>
                <span class="qty">{{ $item->qty }}×</span>{{ $item->item_name }}
                @if($item->variant_summary)<span class="sub">{{ $item->variant_summary }}</span>@endif
                @if($item->note)<span class="sub">Catatan: {{ $item->note }}</span>@endif
            </li>
        @endforeach
        @if($order->note)<li class="text-muted-sg small">Catatan pesanan: {{ $order->note }}</li>@endif
    </ul>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-bold tabular">@rupiah($order->total)</span>
        @if($order->status === 'dibatalkan')
            <span class="sg-status sg-status-dibatalkan">Dibatalkan</span>
        @elseif($order->isUnpaid())
            <span class="sg-status sg-pay-unpaid">Belum bayar · {{ \App\Models\Order::PAYMENT_LABELS[$order->payment_method] }}</span>
        @else
            <span class="sg-status sg-pay-paid">Lunas · {{ \App\Models\Order::PAYMENT_LABELS[$order->payment_method] }}</span>
        @endif
    </div>

    <div class="d-flex gap-2">
        @if($order->isUnpaid())
            <a class="btn btn-primary btn-sm flex-fill" href="{{ route('kasir.orders.pay', $order) }}">Terima bayar</a>
        @endif
        @if($next)
            <form method="POST" action="{{ route('kasir.orders.status', $order) }}" class="flex-fill">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $next[0] }}">
                <button @class(['btn btn-sm w-100', 'btn-primary' => ! $order->isUnpaid(), 'btn-light' => $order->isUnpaid()])>{{ $next[1] }}</button>
            </form>
        @endif
        @if($transaction && ! $transaction->isVoided())
            <a class="btn btn-light btn-sm" href="{{ route('kasir.transactions.show', $transaction) }}">Struk</a>
        @endif
    </div>

    @if($order->isActive())
        {{-- Konfirmasi batal tanpa JavaScript: buka, centang, lalu tekan tombol --}}
        <details class="sg-cancel">
            <summary>Batalkan pesanan</summary>
            <form method="POST" action="{{ route('kasir.orders.status', $order) }}" class="mt-2">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="dibatalkan">
                <div class="form-check small mb-2">
                    <input class="form-check-input" type="checkbox" id="cancel-{{ $order->id }}" required>
                    <label class="form-check-label" for="cancel-{{ $order->id }}">
                        {{ $order->payment_status === 'lunas' ? 'Sudah dibayar. Uang dikembalikan manual ke pelanggan.' : 'Saya yakin membatalkan pesanan ini.' }}
                    </label>
                </div>
                <button class="btn btn-outline-danger btn-sm">Batalkan</button>
            </form>
        </details>
    @endif
</article>
