<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = ['nama_produk', 'kategori_id', 'harga', 'stock', 'gambar'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Nama "Inggris" yang dipakai view
    public function category()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->nama_produk);
    }

    protected function price(): Attribute
    {
        return Attribute::get(fn () => $this->harga);
    }

    protected function categoryId(): Attribute
    {
        return Attribute::get(fn () => $this->kategori_id);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->gambar ? asset('storage/' . $this->gambar) : null);
    }
}
