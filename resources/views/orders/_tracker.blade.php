{{-- Tahapan status pesanan: Diterima → Diproses → Selesai (atau Dibatalkan) --}}
@php
    $steps = ['diterima', 'diproses', 'selesai'];
    $current = array_search($order->status, $steps, true);
@endphp

@if($order->status === 'dibatalkan')
    <p class="mb-0 text-muted-sg">{{ \App\Models\Order::STATUS_DESCRIPTIONS['dibatalkan'] }}</p>
@else
    <ol class="sg-steps mb-2">
        @foreach($steps as $i => $step)
            <li @class(['done' => $i < $current || $order->status === 'selesai', 'current' => $i === $current && $order->status !== 'selesai'])>
                {{ \App\Models\Order::STATUS_LABELS[$step] }}
            </li>
        @endforeach
    </ol>
    <p class="small text-muted-sg mb-0">{{ \App\Models\Order::STATUS_DESCRIPTIONS[$order->status] }}</p>
@endif
