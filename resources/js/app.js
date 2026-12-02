import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.rp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
Alpine.start();
