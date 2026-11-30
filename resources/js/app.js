import Alpine from 'alpinejs';

window.Alpine = Alpine;
<<<<<<< HEAD
Alpine.start();
=======

/** Format rupiah: 12500 -> Rp12.500 */
window.rp = (n) => 'Rp' + String(Math.round(Number(n) || 0)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');

/**
 * Modal tambah/edit + konfirmasi hapus (dipakai di Produk, Layanan, Kasir).
 * cfg: { storeUrl, blank, old, errorMessage, categories?, catUrl? }
 */
Alpine.data('crudForm', (cfg) => ({
    open: false,
    mode: 'create',
    action: cfg.storeUrl,
    data: { ...cfg.blank },
    err: '',
    preview: '',
    categories: cfg.categories || [],
    newCat: '',
    del: { open: false, name: '', url: '' },

    init() {
        // Jika validasi server gagal, buka lagi modal dengan isian sebelumnya.
        if (cfg.errorMessage && cfg.old) {
            this.mode = cfg.old._mode || 'create';
            this.action = cfg.old._action || cfg.storeUrl;
            this.data = { ...cfg.blank, ...cfg.old };
            this.err = cfg.errorMessage;
            this.open = true;
        }
    },

    create() {
        this.mode = 'create';
        this.action = cfg.storeUrl;
        this.data = { ...cfg.blank };
        this.err = '';
        this.preview = '';
        this.open = true;
    },

    edit(item, url) {
        this.mode = 'edit';
        this.action = url;
        this.data = { ...cfg.blank, ...item };
        this.preview = item.image_url || '';
        this.err = '';
        this.open = true;
    },

    askDelete(name, url) {
        this.del = { open: true, name, url };
    },

    digits(field) {
        this.data[field] = String(this.data[field] ?? '').replace(/\D/g, '');
    },

    previewFile(event) {
        const file = event.target.files[0];
        if (!file) return;
        if (!file.type.startsWith('image/')) {
            this.err = 'File harus berupa gambar.';
            event.target.value = '';
            return;
        }
        this.err = '';
        this.preview = URL.createObjectURL(file);
    },

    async addCategory() {
        const name = this.newCat.trim();
        if (!name) {
            this.err = 'Nama kategori wajib diisi.';
            return;
        }
        try {
            const res = await fetch(cfg.catUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ name }),
            });
            const json = await res.json();
            if (!res.ok) {
                this.err = json.errors?.name?.[0] || 'Gagal menambah kategori.';
                return;
            }
            this.categories.push(json);
            this.data.category_id = json.id;
            this.newCat = '';
            this.err = '';
            window.dispatchEvent(new CustomEvent('toast', { detail: 'Kategori berhasil ditambahkan' }));
        } catch (e) {
            this.err = 'Gagal menambah kategori.';
        }
    },
}));

Alpine.start();
>>>>>>> 1f2644e0aa1a3be7a6847807a151c79b78a55545
