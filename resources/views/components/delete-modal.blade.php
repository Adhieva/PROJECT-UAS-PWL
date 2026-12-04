{{-- Konfirmasi hapus. State `del` berasal dari Alpine.data('crudForm'). --}}
<div x-show="del.open" x-cloak x-transition.opacity class="fixed inset-0 z-20 flex items-end justify-center bg-nav/50 backdrop-blur-xs md:items-center md:p-4" @keydown.escape.window="del.open = false">
    <div class="modal-card flex w-full flex-col gap-3 rounded-t-[28px] bg-solid p-[22px] shadow-glass md:max-w-[440px] md:rounded-[28px]" @click.outside="del.open = false">
        <b>Hapus "<span x-text="del.name"></span>"?</b>
        <form :action="del.url" method="POST" class="flex gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" class="btn-outline flex-1" @click="del.open = false">Batal</button>
            <button type="submit" class="btn flex-1 !border-danger !bg-danger !text-white">Hapus</button>
        </form>
    </div>
</div>
