<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Masuk · Fotokopi Cahaya Surya</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🖨️%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>try{var t=localStorage.getItem('cs-theme');if(t==='dark'||t==='light')document.documentElement.dataset.theme=t}catch(e){}</script>
</head>
<body class="is-login">
@include('partials.latar')
@include('partials.login-printer')
<div id="spot" class="spot" aria-hidden="true"></div>
<button type="button" data-tema class="thm-l" aria-label="Ganti tema terang atau gelap" title="Tema"><x-icon name="moon" /></button>

<div class="ls" x-data="{
        tab: @js(old('usertype') === 'kasir' ? 'k' : 'a'),
        u: @js(old('username', '')),
        p: '',
        lihat: false,
        pick(t) { this.tab = t; }
    }">
        <form method="POST" action="{{ route('login.attempt') }}" data-login class="glass lg flex flex-col justify-center gap-3.5 p-7">
            @csrf
            <input type="hidden" name="usertype" :value="tab === 'a' ? 'admin' : 'kasir'">
            <h2 class="!text-[22px]">Masuk ke akun</h2>

            <div class="flex gap-5 border-b border-soft">
                <button type="button" @click="pick('a')" :class="tab === 'a' ? 'border-btn text-ink' : 'border-transparent text-muted'" class="-mb-px cursor-pointer border-b-2 py-2 font-bold">Admin</button>
                <button type="button" @click="pick('k')" :class="tab === 'k' ? 'border-btn text-ink' : 'border-transparent text-muted'" class="-mb-px cursor-pointer border-b-2 py-2 font-bold">Kasir</button>
            </div>

            <label class="label">Username
                <input name="username" x-model="u" class="field !border-transparent !bg-soft" autocomplete="username" autofocus>
            </label>
            <label class="label">Password
                <span class="relative block">
                    <input name="password" type="password" :type="lihat ? 'text' : 'password'" x-model="p" class="field !border-transparent !bg-soft w-full !pr-12" autocomplete="current-password">
                    <button type="button" @click.prevent="lihat = !lihat" class="absolute inset-y-0 right-3 cursor-pointer text-muted" aria-label="Lihat atau sembunyikan password">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
                            <path x-show="!lihat" d="M4 4l16 16"/>
                        </svg>
                    </button>
                </span>
            </label>

            @if ($errors->any())
                <div data-gagal class="font-semibold text-danger">{{ $errors->first() }}</div>
            @endif

            <button type="submit" class="btn min-h-[46px] bg-linear-to-r from-accent to-navon !text-white">Masuk</button>
        </form>
</div>
</body>
</html>