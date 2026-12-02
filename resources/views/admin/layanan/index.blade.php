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
                <div class="list-row">
                    <div class="min-w-[180px] flex-1"><b>{{ $l->nama_layanan }}</b></div>
                    <b>Rp{{ number_format($l->harga, 0, ',', '.') }}/{{ $l->satuan }}</b>
                    <button type="button" class="btn-outline"
                        @click="edit({{ Js::from(['nama_layanan' => $l->nama_layanan, 'harga' => $l->harga, 'satuan' => $l->satuan]) }}, '{{ route('admin.layanan.update', $l) }}')">Edit</button>
                    <button type="button" class="btn-danger"
                        @click="askDelete({{ Js::from($l->nama_layanan) }}, '{{ route('admin.layanan.destroy', $l) }}')">Hapus</button>
                </div>
            @empty
                <div class="list-row text-muted">Data tidak ditemukan.</div>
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
        </x-crud-modal>

        <x-delete-modal />
    </div>
@endsection