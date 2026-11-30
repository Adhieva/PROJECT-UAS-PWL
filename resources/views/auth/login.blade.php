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
</head>
<body>
<div class="login-page flex min-h-screen flex-col gap-[3vh] px-5 py-[22px] md:gap-[6vh]"
     x-data="{
        tab: 'a',
        u: @js(old('username', '')),
        p: '',
        demo: @js(app()->isLocal() ? ['a' => ['admin', 'admin123'], 'k' => ['sari', 'kasir123']] : null),
        pick(t) { this.tab = t; if (this.demo) { [this.u, this.p] = this.demo[t]; } }
     }">
    <div class="relative flex items-center gap-2.5">
        <i class="grid size-9 place-items-center rounded-xl bg-linear-to-br from-accent to-navon text-[13px] font-extrabold not-italic text-white">CS</i>
        <b>Fotokopi Cahaya Surya</b>
    </div>

    <div class="relative mx-auto grid w-full max-w-[1040px] items-center gap-5 md:grid-cols-[1fr_400px] md:gap-10">
        <div>
            <small class="font-bold tracking-[.2em] text-muted">SELAMAT DATANG DI</small>
            <h1 class="brand-title !my-2.5 !mb-3.5 !text-[46px] !leading-[.95] !tracking-[-.04em] md:!text-[76px]">Cahaya<br>Surya</h1>
            <p class="font-semibold text-muted">Fotokopi · Alat tulis · Cash</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="glass flex flex-col justify-center gap-3.5 p-7">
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
                <input name="password" type="password" x-model="p" class="field !border-transparent !bg-soft" autocomplete="current-password">
            </label>

            @if ($errors->any())
                <div class="font-semibold text-danger">{{ $errors->first() }}</div>
            @endif

            <button type="submit" class="btn min-h-[46px] bg-linear-to-r from-accent to-navon !text-white">Masuk</button>
            @if (app()->isLocal())
            @endif
        </form>
    </div>
</div>
</body>
</html>
