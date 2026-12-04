import Alpine from 'alpinejs';
import './gravity';

window.Alpine = Alpine;

/** Format rupiah di sisi browser (dipakai x-text di katalog kasir). */
window.rp = (n) => 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');

/**
 * Modal tambah/edit + konfirmasi hapus (dipakai di Produk, Layanan, Kasir).
 * cfg: { storeUrl, blank, old, errorMessage, catUrl?, categories? }
 * catUrl + categories hanya dipakai halaman Produk (tambah kategori lewat fetch).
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
        this.resetFile(null);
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

    /** Kosongkan input file & atur gambar pratinjau awal. */
    resetFile(url) {
        this.preview = url;
        this.$nextTick(() => {
            const input = this.$root.querySelector('input[type=file]');
            if (input) input.value = '';
        });
    },

    previewFile(event) {
        const file = event.target.files?.[0];
        if (file && !file.type.startsWith('image/')) {
            this.err = 'File harus berupa gambar.';
            event.target.value = '';
            return;
        }
        this.err = '';
        this.preview = file ? URL.createObjectURL(file) : (this.data.image_url ?? null);
    },

    /** Tambah kategori baru tanpa menutup modal produk. */
    async addCategory() {
        const nama = this.newCat.trim();
        if (!nama) {
            this.err = 'Nama kategori baru wajib diisi.';
            return;
        }

        try {
            const res = await fetch(cfg.catUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({ nama_kategori: nama }),
            });
            const json = await res.json();

            if (!res.ok) {
                this.err = json.errors?.nama_kategori?.[0] ?? json.message ?? 'Gagal menambah kategori.';
                return;
            }

            this.categories.push(json);
            this.data.kategori_id = json.id;
            this.newCat = '';
            this.err = '';
        } catch (e) {
            this.err = 'Gagal menambah kategori.';
        }
    },
}));

Alpine.start();