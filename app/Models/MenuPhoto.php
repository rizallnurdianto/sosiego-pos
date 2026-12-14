<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Foto menu hasil upload. Kolom menu_items.image berisi "foto/{id}". */
class MenuPhoto extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    /** Hapus foto yang ditunjuk kolom image (foto bawaan di public/ dibiarkan). */
    public static function deleteByPath(?string $path): void
    {
        if ($path && preg_match('#^foto/(\d+)$#', $path, $match)) {
            static::whereKey($match[1])->delete();
        }
    }
}
