@props(['label'])
{{-- Modal tambah/edit. State (open, mode, action, err) berasal dari Alpine.data('crudForm'). --}}
<div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-20 flex items-end justify-center bg-nav/50 p-0 backdrop-blur-xs md:items-center md:p-4" @keydown.escape.window="open = false">
    <div class="modal-card flex max-h-full w-full flex-col gap-3 overflow-auto rounded-t-[28px] bg-solid p-[22px] shadow-glass md:max-w-[440px] md:rounded-[28px]" @click.outside="open = false">
        <h2 x-text="(mode === 'edit' ? 'Edit ' : 'Tambah ') + '{{ $label }}'"></h2>
        <form :action="action" method="POST" enctype="multipart/form-data" class="flex flex-col gap-3">
            @csrf
            <input type="hidden" name="_mode" :value="mode">
            <input type="hidden" name="_action" :value="action">
            <template x-if="mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>

            {{ $slot }}

            <div x-show="err" x-text="err" class="font-semibold text-danger"></div>
            <div class="flex gap-2.5">
                <button type="button" class="btn-outline flex-1" @click="open = false">Batal</button>
                <button type="submit" class="btn flex-1">Simpan</button>
            </div>
        </form>
    </div>
</div>
