<div id="wel" class="wel" aria-hidden="true"><div class="wel-bg"></div><div class="wel-c"><div class="wel-ic"><svg viewBox="0 0 240 200" aria-hidden="true"><defs><linearGradient id="wsg" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#8FB4E3" stop-opacity="0"/><stop offset="1" stop-color="#CFE3FF" stop-opacity=".8"/></linearGradient><clipPath id="wsc"><rect x="52" y="52" width="136" height="30" rx="6"/></clipPath><clipPath id="wpc"><rect x="60" y="136" width="120" height="64"/></clipPath></defs>
<rect x="34" y="52" width="172" height="90" rx="16" fill="#E4ECF8"/>
<g class="wlid"><rect x="26" y="26" width="188" height="28" rx="10" fill="#C9D6EA"/></g>
<rect x="52" y="60" width="136" height="22" rx="6" fill="#16294A"/>
<g clip-path="url(#wsc)"><g class="wbeam"><rect x="28" y="60" width="24" height="22" fill="url(#wsg)" transform="rotate(-90 40 71)"/><rect x="52" y="52" width="6" height="30" rx="3" fill="#fff"/></g></g>
<rect x="52" y="94" width="104" height="22" rx="6" fill="#0C1B33"/><text x="60" y="108" font-size="9" font-weight="800" fill="#FFD27A" class="wt1">MEMINDAI…</text><text x="60" y="108" font-size="9" font-weight="800" fill="#7FD6A2" class="wt2">SELESAI</text>
<circle class="wled" cx="180" cy="105" r="6" fill="#FFD27A"/>
<rect x="56" y="130" width="128" height="8" rx="4" fill="#0C1B33"/>
<g clip-path="url(#wpc)"><g class="wpaper"><rect x="66" y="132" width="108" height="62" rx="3" fill="#fff"/><rect x="76" y="144" width="52" height="6" rx="3" fill="#2C4A7C"/><rect x="76" y="158" width="88" height="4" rx="2" fill="#C9D6EA"/><rect x="76" y="168" width="76" height="4" rx="2" fill="#C9D6EA"/><rect x="76" y="178" width="88" height="4" rx="2" fill="#C9D6EA"/></g></g></svg></div><small>Selamat datang,</small><h2>{{ auth()->user()->name }}</h2><span class="wel-role">{{ auth()->user()->usertype === 'admin' ? 'Administrator' : 'Kasir' }}</span><div class="wel-bar"><i></i></div></div></div>
<script>
    (function () {
        var w = document.getElementById('wel'), ok = false;
        try { ok = sessionStorage.getItem('cs-welcome') === '1'; sessionStorage.removeItem('cs-welcome'); } catch (e) {}
        if (!ok) return;
        var h = new Date().getHours();
        w.querySelector('small').textContent = 'Selamat ' + (h < 11 ? 'pagi' : h < 15 ? 'siang' : h < 18 ? 'sore' : 'malam') + ',';
        document.documentElement.classList.add('welcoming');
        w.classList.add('on');
        setTimeout(function () { w.classList.add('out'); document.documentElement.classList.remove('welcoming'); }, 3200);
        setTimeout(function () { w.classList.remove('on', 'out'); }, 3750);
    })();
</script>
