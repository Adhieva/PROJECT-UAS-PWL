import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Format rupiah di sisi browser (dipakai katalog dan halaman transaksi).
window.rp = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

/**
 * Modal tambah/edit + konfirmasi hapus (dipakai di Produk, Layanan, Kasir).
 * cfg: { storeUrl, blank, old, errorMessage }
 */
Alpine.data('crudForm', (cfg) => ({
    open: false,
    mode: 'create',
    action: cfg.storeUrl,
    data: { ...cfg.blank },
    err: '',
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
        this.open = true;
    },

    edit(item, url) {
        this.mode = 'edit';
        this.action = url;
        this.data = { ...cfg.blank, ...item };
        this.err = '';
        this.open = true;
    },

    askDelete(name, url) {
        this.del = { open: true, name, url };
    },

    digits(field) {
        this.data[field] = String(this.data[field] ?? '').replace(/\D/g, '');
    },
}));

Alpine.start();