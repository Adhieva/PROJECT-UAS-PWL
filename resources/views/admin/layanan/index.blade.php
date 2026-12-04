@extends('layouts.app')
@section('title', 'Layanan fotokopi')
@section('heading', 'Layanan fotokopi')

@section('content')
    @php
        $cfg = [
            'storeUrl' => route('admin.layanan.store'),
            'blank' => ['nama_layanan' => '', 'harga' => '', 'satuan' => 'lembar'],
            'old' => session()->hasOldInput() ? collect(old())->except(['_token'])->all() : null,
            'errorMessage' => $errors->any() ? $errors->first() : '',
        ];
    @endphp

    <div x-data="crudForm({{ Js::from($cfg) }})" class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center gap-2.5">
            <x-search-box :q="$q" placeholder="Cari data..." />
            <button type="button" class="btn" @click="create()">Tambah layanan</button>
        </div>

        <section class="glass">
            @forelse ($daftarLayanan as $l)
                <div class="list-row row-hover">
                    <span class="grid size-[52px] place-items-center overflow-hidden rounded-[14px] bg-soft text-center text-[10px]">
                        @if ($l->image_url)
                            <img src="{{ $l->image_url }}" alt="{{ $l->nama_layanan }}" class="h-full w-full object-cover">
                        @else
                            <x-ilustrasi-layanan :nama="$l->nama_layanan" />
                        @endif
                    </span>
                    <div class="min-w-[180px] flex-1"><b>{{ $l->nama_layanan }}</b></div>
                    <b>Rp{{ number_format($l->harga, 0, ',', '.') }}/{{ $l->satuan }}</b>
                    <button type="button" class="btn-outline"
                        @click="edit({{ Js::from(['nama_layanan' => $l->nama_layanan, 'harga' => $l->harga, 'satuan' => $l->satuan, 'image_url' => $l->image_url]) }}, '{{ route('admin.layanan.update', $l) }}')">Edit</button>
                    <button type="button" class="btn-danger"
                        @click="askDelete({{ Js::from($l->nama_layanan) }}, '{{ route('admin.layanan.destroy', $l) }}')">Hapus</button>
                </div>
            @empty
                <x-kosong judul="Data tidak ditemukan." teks="Coba kata kunci lain atau tambah data baru." />
            @endforelse
        </section>

        <x-crud-modal label="layanan">
            <label class="label">Nama layanan
                <input name="nama_layanan" x-model="data.nama_layanan" class="field">
            </label>
            <label class="label">Harga (Rp)
                <input name="harga" x-model="data.harga" @input="digits('harga')" inputmode="numeric" autocomplete="off" class="field">
            </label>
            <label class="label">Satuan (contoh: lembar, jilid)
                <input name="satuan" x-model="data.satuan" class="field">
            </label>

            <label class="label">Foto layanan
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