<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fotokopi Cahaya Surya') · Fotokopi Cahaya Surya</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🖨️%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>try{var t=localStorage.getItem('cs-theme');if(t==='dark'||t==='light')document.documentElement.dataset.theme=t}catch(e){}</script>
</head>
<body>
    @include('partials.latar')
    @include('partials.sambutan')
    <div class="fx">
    @php $user = auth()->user(); @endphp

    {{-- Header "pill" --}}
    <header class="glass pill sticky top-[calc(env(safe-area-inset-top,0px)+10px)] z-5 mx-auto mt-2.5 flex w-[calc(100%-24px)] max-w-[1040px] items-center gap-2 rounded-full! px-2.5 py-2 print:hidden">
        <div class="flex items-center gap-2.5 pl-1.5">
            <a href="{{ route('profil') }}" @class(['btn-outline !w-11 !px-0', '!border-transparent !bg-btn !text-btn-text' => request()->routeIs('profil*')]) aria-label="Akun saya" title="Akun saya"><x-icon name="users" /></a>
            <span class="hidden leading-tight md:block">
                <b>{{ $user?->name ?? 'Admin' }}</b>
                <small class="block text-muted">{{ ($user?->usertype ?? 'admin') === 'admin' ? 'Administrator' : 'Kasir' }}</small>
            </span>
        </div>
        <nav class="hidden flex-1 justify-center gap-1 md:flex">
            @include('partials.nav', ['mobile' => false])
        </nav>
        <div class="ml-auto flex items-center gap-2.5 leading-tight md:ml-0">
            <button type="button" data-tema class="btn-outline thm !w-11 !px-0" aria-label="Ganti tema terang atau gelap" title="Tema"><x-icon name="moon" /></button>
            <form method="POST" action="{{ route('logout') }}" data-logout>
                @csrf
                <button type="submit" class="btn-outline !w-11 !px-0" aria-label="Logout"><x-icon name="out" /></button>
            </form>
        </div>
    </header>

    <main class="mx-auto flex max-w-[1040px] flex-col gap-4 px-4 pb-28 pt-3 md:pb-10">
        <h1 class="print:hidden">@yield('heading')</h1>

        @if (session('notice') || $errors->has('login'))
            <div x-data="{ show: true }" x-show="show" class="glass flex items-center justify-between gap-2.5 rounded-full! py-1.5 pl-[18px] pr-2 font-semibold print:hidden">
                <span>{{ session('notice') ?? $errors->first('login') }}</span>
                <button type="button" class="btn-outline !border-0" @click="show = false">Tutup</button>
            </div>
        @endif

        @yield('content')
    </main>

    </div>

    {{-- Tab bar bawah (mobile) --}}
    <nav class="glass fixed inset-x-3 bottom-[calc(env(safe-area-inset-bottom,0px)+10px)] z-6 flex justify-around rounded-[28px]! p-1.5 md:hidden print:hidden">
        @include('partials.nav', ['mobile' => true])
    </nav>

    {{-- Toast di tengah layar --}}
    <div x-data="{ show: false, msg: @js(session('toast')), t: null, flash(m) { this.msg = m; this.show = true; clearTimeout(this.t); this.t = setTimeout(() => this.show = false, 1600); } }"
         x-init="if (msg) flash(msg)" @toast.window="flash($event.detail)"
         :class="show ? 'toast-on scale-100 opacity-100' : 'scale-90 opacity-0'"
         class="pointer-events-none fixed left-1/2 top-1/2 z-40 flex min-w-[150px] max-w-60 -translate-x-1/2 -translate-y-1/2 flex-col items-center gap-2.5 rounded-[20px] border border-line bg-btn px-5 pb-[18px] pt-[22px] text-center font-semibold text-btn-text shadow-glass backdrop-blur-[10px] transition duration-200"
         role="status" aria-live="polite">
        <x-icon name="check" class="size-10" stroke-width="2.4" />
        <span x-text="msg"></span>
    </div>
</body>
</html>