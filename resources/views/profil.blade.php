@extends('layouts.app')
@section('title', 'Akun saya')
@section('heading', 'Akun saya')

@section('content')
    <div class="flex flex-wrap items-start gap-4">
        <form method="POST" action="{{ route('profil.update') }}" class="glass pad min-w-0 flex-[1_1_300px]">
            @csrf
            @method('PUT')
            <h2>Data akun</h2>
            <label class="label">Nama
                <input name="name" class="field" value="{{ old('name', $user->name) }}">
            </label>
            <label class="label">Username
                <input name="username" class="field" value="{{ old('username', $user->username) }}" autocomplete="off">
            </label>
            @error('name')<div class="font-semibold text-danger">{{ $message }}</div>@enderror
            @error('username')<div class="font-semibold text-danger">{{ $message }}</div>@enderror
            <button type="submit" class="btn">Simpan</button>
        </form>

        <form method="POST" action="{{ route('profil.password') }}" class="glass pad min-w-0 flex-[1_1_300px]" x-data="{ lihat: false }">
            @csrf
            @method('PUT')
            <h2>Ganti password</h2>
            <label class="label">Password lama
                <input name="password_lama" :type="lihat ? 'text' : 'password'" type="password" class="field" autocomplete="current-password">
            </label>
            <label class="label">Password baru
                <input name="password" :type="lihat ? 'text' : 'password'" type="password" class="field" autocomplete="new-password">
            </label>
            <label class="label">Ulangi password baru
                <input name="password_confirmation" :type="lihat ? 'text' : 'password'" type="password" class="field" autocomplete="new-password">
            </label>
            <label class="flex cursor-pointer items-center gap-2 font-semibold">
                <input type="checkbox" x-model="lihat"> Tampilkan password
            </label>
            @error('password_lama')<div class="font-semibold text-danger">{{ $message }}</div>@enderror
            @error('password')<div class="font-semibold text-danger">{{ $message }}</div>@enderror
            <button type="submit" class="btn">Ganti password</button>
        </form>
    </div>
@endsection