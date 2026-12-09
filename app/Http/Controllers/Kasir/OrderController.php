<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\PayOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Papan pesanan masuk: terima pembayaran dan ubah status. */
class OrderController extends Controller
{
    public const COLUMNS = [
        'diterima' => ['title' => 'Baru', 'hint' => 'Menunggu diproses', 'empty' => 'Belum ada pesanan baru'],
        'diproses' => ['title' => 'Diproses', 'hint' => 'Sedang disiapkan', 'empty' => 'Tidak ada yang sedang disiapkan'],
        'selesai' => ['title' => 'Selesai', 'hint' => 'Siap diambil atau sudah diantar', 'empty' => 'Belum ada pesanan selesai'],
        'dibatalkan' => ['title' => 'Dibatalkan', 'hint' => 'Tidak dilanjutkan', 'empty' => 'Tidak ada pesanan batal'],
    ];

    public function index(Request $request): View
    {
        $data = $request->validate(['date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today']]);
        $date = $data['date'] ?? today()->toDateString();
        $day = Carbon::parse($date);

        // Semua pesanan pada tanggal itu; bila hari ini, ikut tampilkan pesanan aktif dari hari sebelumnya
        $orders = Order::with(['items', 'transaction'])
            ->where(function ($q) use ($day) {
                $q->where('created_at', '>=', $day->copy()->startOfDay())
                    ->where('created_at', '<', $day->copy()->addDay()->startOfDay());
                if ($day->isToday()) {
                    $q->orWhereIn('status', ['diterima', 'diproses']);
                }
            })
            ->orderBy('id')
            ->get();

        $columns = [];
        foreach (self::COLUMNS as $status => $column) {
            $columns[$status] = $column + ['orders' => $orders->where('status', $status)];
        }

        return view('kasir.orders.index', [
            'date' => $date,
            'columns' => $columns,
            'unpaidCount' => $orders->filter->isUnpaid()->count(),
        ]);
    }

    public function payForm(Order $order): View|RedirectResponse
    {
        if (! $order->isUnpaid()) {
            return redirect()->route('kasir.orders.index')->with('error', "Pesanan {$order->code} tidak perlu dibayar lagi.");
        }

        return view('kasir.orders.pay', ['order' => $order->load('items')]);
    }

    public function pay(PayOrderRequest $request, Order $order): RedirectResponse
    {
        $transaction = DB::transaction(function () use ($request, $order) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            return $locked->recordPayment($request->paymentMethod(), $request->paidAmount());
        });

        return redirect()->route('kasir.transactions.show', $transaction)
            ->with('success', "Pembayaran {$order->code} tercatat.");
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_LABELS))],
        ]);

        DB::transaction(fn () => Order::whereKey($order->id)->lockForUpdate()->firstOrFail()->changeStatus($data['status']));

        return back()->with('success', "Pesanan {$order->code}: ".Order::STATUS_LABELS[$data['status']].'.');
    }
}
