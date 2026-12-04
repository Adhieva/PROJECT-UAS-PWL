// Tema, animasi angka, sambutan, parallax login, dan logout
const root = document.documentElement;
const diam = matchMedia('(prefers-reduced-motion: reduce)');
const gelap = () => root.dataset.theme ? root.dataset.theme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches;

// ---- tombol tema
let tt;
document.querySelectorAll('[data-tema]').forEach((b) => b.addEventListener('click', () => {
    root.classList.add('tt');
    root.dataset.theme = gelap() ? 'light' : 'dark';
    try { localStorage.setItem('cs-theme', root.dataset.theme); } catch (e) {}
    clearTimeout(tt);
    tt = setTimeout(() => root.classList.remove('tt'), 650);
}));

// ---- angka berjalan (menunggu layar sambutan selesai)
function hitung() {
    if (diam.matches) return;
    document.querySelectorAll('.cu').forEach((el) => {
        const t = el.textContent.trim();
        const m = t.match(/^(Rp\s?)?([\d.]+)$/);
        const n = m ? Number(m[2].replace(/\./g, '')) : 0;
        if (!n) return;
        const mulai = performance.now();
        const jalan = (x) => {
            const p = Math.min(1, (x - mulai) / 900);
            const v = String(Math.round(n * (1 - (1 - p) ** 3))).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            el.textContent = p < 1 ? (m[1] || '') + v : t;
            if (p < 1) requestAnimationFrame(jalan);
        };
        requestAnimationFrame(jalan);
    });
}
setTimeout(hitung, root.classList.contains('welcoming') ? 3200 : 0);

// ---- login: tandai agar layar scanning tampil setelah login berhasil
const form = document.querySelector('[data-login]');
if (form) {
    // kembali ke halaman login = belum berhasil masuk
    try { sessionStorage.removeItem('cs-welcome'); } catch (e) {}
    form.addEventListener('submit', () => {
        try { sessionStorage.setItem('cs-welcome', '1'); } catch (e) {}
        document.body.classList.add('busy');
        const b = form.querySelector('[type=submit]');
        b.disabled = true;
        b.innerHTML = '<span class="spin"></span>Memproses';
    });
    if (document.querySelector('[data-gagal]')) form.classList.add('shake');

    // parallax & sorotan cahaya
    const lh = document.querySelector('.lh');
    const spot = document.getElementById('spot');
    lh.querySelectorAll('.fl').forEach((n, i) => n.style.setProperty('--d', (10 + (i % 5) * 6) * (i % 2 ? -1 : 1)));
    const svg = lh.querySelector('.s1 svg');
    const hp = matchMedia('(max-width: 759px)');
    const pas = () => {
        svg.setAttribute('viewBox', hp.matches ? '80 190 440 360' : '0 0 600 800');
        svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
    };
    pas();
    hp.addEventListener('change', pas);
    addEventListener('pointermove', (e) => {
        if (e.pointerType === 'touch' || diam.matches) return;
        lh.style.setProperty('--mx', ((e.clientX / innerWidth - .5) * 2).toFixed(3));
        lh.style.setProperty('--my', ((e.clientY / innerHeight - .5) * 2).toFixed(3));
        spot.style.setProperty('--sx', e.clientX + 'px');
        spot.style.setProperty('--sy', e.clientY + 'px');
        const r = form.getBoundingClientRect();
        root.style.setProperty('--lx', (e.clientX - r.left) + 'px');
        root.style.setProperty('--ly', (e.clientY - r.top) + 'px');
    });
}

// ---- logout memudar
document.querySelector('[data-logout]')?.addEventListener('submit', () => document.body.classList.add('bye'));
// tombol "kembali" browser tidak menyisakan halaman yang memudar
addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });

// ---- konfeti setelah pembayaran berhasil
function burst(){if(matchMedia('(prefers-reduced-motion:reduce)').matches)return;let c=document.getElementById('cf');if(!c){c=document.createElement('canvas');c.id='cf';document.body.appendChild(c)}const x=c.getContext('2d'),d=Math.min(devicePixelRatio||1,2),W=innerWidth,H=innerHeight;c.width=W*d;c.height=H*d;x.setTransform(d,0,0,d,0,0);
const col=['#8FB4E3','#2C4A7C','#FFD27A','#F28B9C','#5FD0BE','#fff'],ps=[];
const add=(ox,oy,n,sp)=>{for(let i=0;i<n;i++){const a=-Math.PI/2+(Math.random()-.5)*1.8,v=sp*(.5+Math.random());ps.push({x:ox,y:oy,vx:Math.cos(a)*v,vy:Math.sin(a)*v,w:5+Math.random()*6,h:3+Math.random()*4,r:Math.random()*6,vr:(Math.random()-.5)*.4,c:col[i%col.length],l:0,t:80+Math.random()*60,st:Math.random()<.28})}};
add(W*.28,H*.6,36,14);add(W*.72,H*.6,36,14);add(W*.5,H*.45,28,11);
const star=(s)=>{x.beginPath();x.moveTo(0,-s);x.lineTo(s*.25,-s*.25);x.lineTo(s,0);x.lineTo(s*.25,s*.25);x.lineTo(0,s);x.lineTo(-s*.25,s*.25);x.lineTo(-s,0);x.lineTo(-s*.25,-s*.25);x.closePath();x.fill()};
(function step(){x.clearRect(0,0,W,H);let live=0;ps.forEach(p=>{p.l++;if(p.l>p.t)return;live++;p.vy+=.3;p.vx*=.99;p.vy*=.995;p.x+=p.vx;p.y+=p.vy;p.r+=p.vr;x.save();x.globalAlpha=Math.min(1,(p.t-p.l)/30);x.translate(p.x,p.y);x.rotate(p.r);x.fillStyle=p.c;if(p.st)star(p.w*.8);else x.fillRect(-p.w/2,-p.h/2,p.w,p.h);x.restore()});if(live)requestAnimationFrame(step);else x.clearRect(0,0,W,H)})()}
try {
    const bayar = document.querySelector('[data-bayar]');
    bayar?.addEventListener('submit', () => sessionStorage.setItem('cs-bayar', '1'));
    const baru = sessionStorage.getItem('cs-bayar') === '1';
    sessionStorage.removeItem('cs-bayar');
    if (baru && document.querySelector('[data-struk]')) burst();
} catch (e) {}
