<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Order extends Model
{
    public const STATUS_LABELS = [
        'diterima' => 'Diterima',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const STATUS_DESCRIPTIONS = [
        'diterima' => 'Pesanan sudah masuk dan menunggu diproses dapur.',
        'diproses' => 'Pesanan sedang disiapkan.',
        'selesai' => 'Pesanan sudah siap. Selamat menikmati!',
        'dibatalkan' => 'Pesanan ini dibatalkan. Hubungi kasir bila ada pertanyaan.',
    ];

    public const TYPE_LABELS = ['dine_in' => 'Makan di tempat', 'takeaway' => 'Bawa pulang'];

    public const PAYMENT_LABELS = ['tunai' => 'Tunai', 'nontunai' => 'QRIS'];

    /** Alur status yang diizinkan. `selesai` dan `dibatalkan` adalah status akhir. */
    public const TRANSITIONS = [
        'diterima' => ['diproses', 'dibatalkan'],
        'diproses' => ['selesai', 'dibatalkan'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    protected $guarded = [];

    protected $casts = ['total' => 'integer'];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('id');
    }

    public function history(): HasMany
    {
        return $this->hasMany(OrderStatusLog::class)->orderBy('id');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['diterima', 'diproses'], true);
    }

    /** Belum dibayar dan belum dibatalkan. */
    public function isUnpaid(): bool
    {
        return $this->payment_status === 'menunggu' && $this->status !== 'dibatalkan';
    }

    /**
     * Kode harian berurutan, mis. SSG-261104-001 atau TRX-261104-001.
     * Harus dipanggil di dalam DB::transaction (lockForUpdate mencegah kode kembar).
     */
    public static function dailyCode(string $table, string $column, string $prefix): string
    {
        $full = $prefix.'-'.now()->format('ymd').'-';
        $last = DB::table($table)->where($column, 'like', $full.'%')->orderByDesc($column)->lockForUpdate()->value($column);
        $next = $last ? ((int) substr($last, strlen($full))) + 1 : 1;

        return $full.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Simpan pesanan baru beserta rinciannya (snapshot nama & harga). Harus di dalam DB::transaction.
     * $pricedLines: hasil MenuItem::priceLines() dalam mode strict.
     */
    public static function createWithItems(array $data, array $pricedLines, string $source, string $status): self
    {
        if ($pricedLines === []) {
            throw ValidationException::withMessages(['cart' => 'Keranjang masih kosong.']);
        }

        $order = static::create([
            'code' => static::dailyCode('orders', 'code', 'SSG'),
            'customer_name' => $data['customer_name'],
            'order_type' => $data['order_type'],
            'table_no' => $data['order_type'] === 'dine_in' ? ($data['table_no'] ?? null) : null,
            'note' => $data['note'] ?? null,
            'total' => array_sum(array_column($pricedLines, 'line_total')),
            'payment_method' => $data['payment_method'],
            'status' => $status,
            'source' => $source,
        ]);

        foreach ($pricedLines as $line) {
            $order->items()->create([
                'item_id' => $line['item_id'],
                'item_name' => $line['name'],
                'variant_summary' => $line['variant'],
                'unit_price' => $line['unit_price'],
                'qty' => $line['qty'],
                'note' => $line['note'],
                'line_total' => $line['line_total'],
            ]);
        }

        $order->history()->create(['status' => $status]);

        return $order;
    }

    /** Catat pembayaran (pesanan harus sudah dikunci lockForUpdate). Harus di dalam DB::transaction. */
    public function recordPayment(string $method, ?int $paidAmount): Transaction
    {
        if ($this->status === 'dibatalkan') {
            throw ValidationException::withMessages(['payment' => 'Pesanan sudah dibatalkan.']);
        }
        if ($this->payment_status === 'lunas') {
            throw ValidationException::withMessages(['payment' => 'Pesanan ini sudah dibayar.']);
        }

        $paid = $this->total;
        if ($method === 'tunai') {
            if ($paidAmount === null) {
                throw ValidationException::withMessages(['paid_amount' => 'Isi jumlah uang yang diterima.']);
            }
            if ($paidAmount < $this->total) {
                throw ValidationException::withMessages(['paid_amount' => 'Uang yang diterima kurang dari total.']);
            }
            $paid = $paidAmount;
        }

        $transaction = Transaction::create([
            'receipt_no' => static::dailyCode('transactions', 'receipt_no', 'TRX'),
            'order_id' => $this->id,
            'total' => $this->total,
            'payment_method' => $method,
            'paid_amount' => $paid,
            'change_amount' => $paid - $this->total,
        ]);

        foreach ($this->items as $item) {
            $transaction->items()->create([
                'item_name' => $item->item_name,
                'variant_summary' => $item->variant_summary,
                'unit_price' => $item->unit_price,
                'qty' => $item->qty,
                'line_total' => $item->line_total,
            ]);
        }

        $this->update(['payment_status' => 'lunas', 'payment_method' => $method]);

        return $transaction;
    }

    /** Ubah status sesuai alur. Pesanan lunas yang dibatalkan: transaksinya diberi tanda batal (voided_at). */
    public function changeStatus(string $next): void
    {
        if ($this->status === $next) {
            return;
        }
        if (! in_array($next, self::TRANSITIONS[$this->status], true)) {
            throw ValidationException::withMessages([
                'status' => 'Pesanan berstatus "'.self::STATUS_LABELS[$this->status].'" tidak bisa diubah ke "'.self::STATUS_LABELS[$next].'".',
            ]);
        }

        $this->update(['status' => $next]);
        $this->history()->create(['status' => $next]);

        if ($next === 'dibatalkan') {
            Transaction::where('order_id', $this->id)->whereNull('voided_at')->update(['voided_at' => now()]);
        }
    }
}
