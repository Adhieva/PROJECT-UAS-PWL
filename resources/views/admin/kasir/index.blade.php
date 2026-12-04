@extends('layouts.app')
@section('title', 'User kasir')
@section('heading', 'User kasir')

@section('content')
    @php
        $cfg = [
            'storeUrl' => route('admin.kasir.store'),
            'blank' => ['name' => '', 'username' => '', 'password' => '', 'status' => 'Aktif'],
            'old' => session()->hasOldInput() ? collect(old())->except(['_token'])->all() : null,
            'errorMessage' => $errors->any() ? $errors->first() : '',
        ];
    @endphp

    <div x-data="crudForm({{ Js::from($cfg) }})" class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center gap-2.5">
            <x-search-box :q="$q" placeholder="Cari data..." />
            <button type="button" class="btn" @click="create()">Tambah kasir</button>
        </div>

        <section class="glass">
            @forelse ($daftarKasir as $k)
                <div class="list-row row-hover">
                    <div class="min-w-[180px] flex-1">
                        <b>{{ $k->name }}</b>
                        <div class="text-muted">{{ '@'.$k->username }}</div>
                    </div>
                    <b>{{ $k->status }}</b>
                    <button type="button" class="btn-outline"
                        @click="edit({{ Js::from(['name' => $k->name, 'username' => $k->username, 'password' => '', 'status' => $k->status]) }}, '{{ route('admin.kasir.update', $k) }}')">Edit</button>
                    <button type="button" class="btn-danger"
                        @click="askDelete({{ Js::from($k->name) }}, '{{ route('admin.kasir.destroy', $k) }}')">Hapus</button>
                </div>
            @empty
                <x-kosong judul="Data tidak ditemukan." teks="Coba kata kunci lain atau tambah data baru." />
            @endforelse
        </section>

        <x-crud-modal label="kasir">
            <label class="label">Nama
                <input name="name" x-model="data.name" class="field">
            </label>
            <label class="label">Username
                <input name="username" x-model="data.username" class="field" autocomplete="off">
            </label>
            <label class="label"><span x-text="mode === 'edit' ? 'Password (kosongkan jika tidak diganti)' : 'Password'"></span>
                <input name="password" type="password" x-model="data.password" class="field" autocomplete="new-password">
            </label>
            <label class="label">Status
                <select name="status" x-model="data.status" class="field">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </label>
        </x-crud-modal>

        <x-delete-modal />
    </div>
@endsection