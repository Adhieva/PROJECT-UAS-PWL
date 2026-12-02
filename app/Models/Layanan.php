<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['nama_layanan', 'harga', 'satuan'];

    // Nama "Inggris" yang dipakai view kasir
    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->nama_layanan);
    }

    protected function price(): Attribute
    {
        return Attribute::get(fn () => $this->harga);
    }

    protected function unit(): Attribute
    {
        return Attribute::get(fn () => $this->satuan);
    }
}
