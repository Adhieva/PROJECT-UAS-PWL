<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    /** Cari berdasarkan kode transaksi, nama kasir, atau metode. */
    public function scopeSearch(Builder $query, ?string $q): Builder
    {
        if (! $q) {
            return $query;
        }

        return $query->where(function ($w) use ($q) {
            $w->where('kode', 'like', "%{$q}%")
                ->orWhere('kasir', 'like', "%{$q}%")
                ->orWhere('metode', 'like', "%{$q}%");
        });
    }
}