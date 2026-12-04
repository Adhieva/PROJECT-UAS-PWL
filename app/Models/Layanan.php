<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['nama_layanan', 'harga', 'satuan'];

    private const EKSTENSI = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    public function pathFoto(): ?string
    {
        $disk = Storage::disk('public');

        foreach (self::EKSTENSI as $ext) {
            if ($disk->exists("services/{$this->getKey()}.{$ext}")) {
                return "services/{$this->getKey()}.{$ext}";
            }
        }

        return null;
    }

    public function hapusFoto(): void
    {
        if ($path = $this->pathFoto()) {
            Storage::disk('public')->delete($path);
        }
    }

    public function simpanFoto($file): void
    {
        $this->hapusFoto();
        $file->storeAs('services', $this->getKey().'.'.strtolower($file->extension()), 'public');
    }

    public function getImageUrlAttribute(): ?string
    {
        $path = $this->pathFoto();

        return $path ? asset('storage/'.$path).'?v='.Storage::disk('public')->lastModified($path) : null;
    }
}