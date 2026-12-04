@extends('layouts.app')
@section('title', 'Data produk')
@section('heading', 'Data produk')

@section('content')
    @php
        $cfg = [
            'storeUrl' => route('admin.products.store'),
            'catUrl' => route('admin.categories.store'),
            'blank' => ['nama_produk' => '', 'kategori_id' => '', 'harga' => '', 'stock' => '', 'image_url' => null],
            'categories' => $categories,
            'old' => session()->hasOldInput() ? collect(old())->except(['_token'])->all() : null,
            'errorMessage' => $errors->any() ? $errors->first() : '',
        ];
    @endphp

    <div x-data="crudForm({{ Js::from($cfg) }})" class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center gap-2.5">
            <x-search-box :q="$q" placeholder="Cari data..." />
            <button type="button" class="btn" @click="create()">Tambah produk</button>
        </div>

        <section class="glass">
            @forelse ($products as $p)
                <div class="list-row row-hover">
                    <x-thumb :product="$p" />
                    <div class="min-w-[180px] flex-1">
                        <b>{{ $p->nama_produk }}</b>
                        <div class="text-muted">{{ $p->category?->nama_kategori ?? 'Tanpa kategori' }} · Stok {{ $p->stock }}</div>
                    </div>
                    <b>{{ rupiah($p->harga) }}</b>
                    <button type="button" class="btn-outline"
                        @click="edit({{ Js::from(['nama_produk' => $p->nama_produk, 'kategori_id' => $p->kategori_id, 'harga' => $p->harga, 'stock' => $p->stock, 'image_url' => $p->image_url]) }}, '{{ route('admin.products.update', $p) }}')">Edit</button>
                    <button type="button" class="btn-danger"
                        @click="askDelete({{ Js::from($p->nama_produk) }}, '{{ route('admin.products.destroy', $p) }}')">Hapus</button>
                </div>
            @empty
                <x-kosong judul="Data tidak ditemukan." teks="Coba kata kunci lain atau tambah data baru." />
            @endforelse
            {{ $products->links('pagination.custom') }}
        </section>

        {{-- Modal tambah / edit --}}
        <x-crud-modal label="produk">
            <label class="label">Nama produk
                <input name="nama_produk" x-model="data.nama_produk" class="field">
            </label>

            <label class="label">Kategori
                <select name="kategori_id" x-model="data.kategori_id" class="field">
                    <option value="">Pilih kategori</option>
                    <template x-for="c in categories" :key="c.id">
                        <option :value="c.id" x-text="c.name"></option>
                    </template>
                </select>
            </label>
            <div class="flex gap-2.5">
                <input x-model="newCat" @keydown.enter.prevent="addCategory()" class="field flex-1" placeholder="Nama kategori baru" aria-label="Nama kategori baru">
                <button type="button" class="btn-outline" @click="addCategory()">Tambah kategori</button>
            </div>

            <label class="label">Harga (Rp)
                <input name="harga" x-model="data.harga" @input="digits('harga')" inputmode="numeric" autocomplete="off" class="field">
            </label>
            <label class="label">Stok
                <input name="stock" x-model="data.stock" @input="digits('stock')" inputmode="numeric" autocomplete="off" class="field">
            </label>

            <label class="label">Gambar produk
                <input type="file" name="image" accept="image/*" @change="previewFile($event)"
                    class="field !p-2.5 file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-soft file:px-3.5 file:py-1 file:font-semibold file:text-ink">
            </label>
            <template x-if="preview">
                <img :src="preview" alt="Pratinjau" class="h-[150px] w-full rounded-[14px] bg-soft object-contain">
            </template>
        </x-crud-modal>

        <x-delete-modal />
    </div>
@endsection
