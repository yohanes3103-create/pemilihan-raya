<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=1100">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Pemilihan Ketua Misdinar St. Yohanes Paulus II</title>
<link rel="icon" type="image/png" href="/images/logo misdinar.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --blue-dark: #0f2c59;
    --blue-main: #1d4ed8;
    --blue-soft: #eff6ff;
    --blue-border: #bfdbfe;
    --yellow-main: #facc15;
    --yellow-hover: #eab308;
    --yellow-soft: #fef9c3;
    --text-dark: #0f172a;
    --text-muted: #64748b;
    --bg-page: #f0f5fa;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    background: var(--bg-page);
    color: var(--text-dark);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 28px;
    background: linear-gradient(135deg, var(--blue-dark) 0%, var(--blue-main) 100%);
    color: #fff;
    border-bottom: 4px solid var(--yellow-main);
    box-shadow: 0 4px 12px rgba(15, 44, 89, 0.15);
    gap: 12px;
}

.header-brand {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-logo {
    width: 42px;
    height: 42px;
    object-fit: cover;
    border-radius: 50%;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
}

header h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.status-online {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
    animation: pulse-online 2s infinite;
    display: inline-block;
}

@keyframes pulse-online {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
}

main {
    padding: 22px 28px 12px;
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(2, 1fr);
    max-width: 1440px;
    width: 100%;
    margin: 0 auto;
    flex: 1;
}

.kartu {
    background: #ffffff;
    border-radius: 20px;
    padding: 22px;
    border: 1px solid var(--blue-border);
    box-shadow: 0 8px 24px -4px rgba(15, 44, 89, 0.07);
    display: flex;
    align-items: stretch;
    gap: 24px;
}

.profil {
    flex: 0 0 190px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.foto-wrap {
    position: relative;
    width: 190px;
    height: 245px;
    border-radius: 16px;
    padding: 4px;
    background: linear-gradient(145deg, var(--blue-main), var(--yellow-main));
    box-shadow: 0 6px 16px rgba(29, 78, 216, 0.15);
}

.foto {
    width: 100%;
    height: 100%;
    border-radius: 13px;
    object-fit: cover;
    object-position: center top;
    background: var(--blue-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    font-weight: 800;
    color: var(--blue-main);
}

.nomor {
    display: inline-block;
    background: var(--yellow-soft);
    color: #854d0e;
    border: 1px solid #fde047;
    font-size: 13px;
    font-weight: 800;
    padding: 4px 12px;
    border-radius: 999px;
    margin-top: 12px;
}

.nama {
    font-size: 20px;
    font-weight: 800;
    color: var(--blue-dark);
    margin: 8px 0 0;
    line-height: 1.25;
}

.hasil {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.skor-box {
    background: var(--blue-soft);
    border: 1px solid var(--blue-border);
    border-radius: 16px;
    padding: 14px 20px;
    display: flex;
    align-items: baseline;
    justify-content: space-between;
}

.skor-label {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--blue-main);
}

.jumlah {
    font-size: 68px;
    font-weight: 800;
    line-height: 1;
    color: var(--blue-dark);
    font-variant-numeric: tabular-nums;
}

.turus {
    margin: 14px 0;
    padding: 10px 12px;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px dashed #cbd5e1;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-content: flex-start;
    min-height: 64px;
    flex: 1;
}

.grp {
    width: 40px;
    height: 40px;
}

.grp line {
    stroke: var(--blue-main);
    stroke-width: 5.5;
    stroke-linecap: round;
}

.aksi {
    display: flex;
    gap: 10px;
    margin-top: auto;
}

button {
    font-family: inherit;
    cursor: pointer;
    border: 0;
    border-radius: 12px;
    transition: all 0.15s ease;
}

button.besar {
    flex: 1;
    padding: 13px 16px;
    font-size: 18px;
    font-weight: 800;
    background: var(--yellow-main);
    color: var(--blue-dark);
    box-shadow: 0 4px 12px rgba(234, 179, 8, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

button.besar:hover {
    background: var(--yellow-hover);
}

button.undo {
    background: #ffffff;
    color: var(--text-muted);
    border: 1.5px solid #cbd5e1;
    font-size: 14px;
    font-weight: 700;
    padding: 12px 16px;
    white-space: nowrap;
}

button:active {
    transform: scale(0.97);
}

.kartu.tidak {
    grid-column: 1 / -1;
    padding: 16px 24px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    align-items: center;
}

.kartu.tidak .profil {
    flex: 0 0 auto;
    align-items: flex-start;
    text-align: left;
}

.kartu.tidak .nama {
    margin: 0;
    font-size: 18px;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 8px;
}

.kartu.tidak .nama::before {
    content: "";
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 3px;
    background: #94a3b8;
}

.kartu.tidak .hasil {
    flex-direction: row;
    align-items: center;
    gap: 20px;
}

.kartu.tidak .jumlah {
    font-size: 42px;
    color: #334155;
    min-width: 70px;
    text-align: center;
}

.kartu.tidak .turus {
    margin: 0;
    min-height: 50px;
    padding: 6px 12px;
}

.kartu.tidak .grp line {
    stroke: #64748b;
}

.kartu.tidak .aksi {
    margin: 0;
}

.kartu.tidak .aksi button.besar {
    background: var(--blue-main);
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(29, 78, 216, 0.25);
    padding: 11px 24px;
    font-size: 16px;
}

footer {
    padding: 12px 28px 22px;
    display: flex;
    justify-content: center;
}

.ringkas-box {
    background: #ffffff;
    border: 1px solid var(--blue-border);
    padding: 10px 24px;
    border-radius: 999px;
    font-size: 15px;
    font-weight: 700;
    color: var(--blue-dark);
    box-shadow: 0 4px 12px rgba(15, 44, 89, 0.05);
    display: flex;
    align-items: center;
    gap: 14px;
    justify-content: center;
}

.stat-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.stat-pill b {
    color: var(--blue-main);
    font-size: 17px;
}

.stat-pill.total {
    background: var(--yellow-soft);
    padding: 3px 12px;
    border-radius: 999px;
    color: #854d0e;
}

.stat-pill.total b {
    color: #854d0e;
}
</style>
</head>
<body>
@php
    $paslonsInit = \App\Models\Paslon::withCount('votes')->orderBy('nomor')->get();
    $tidakSahInit = \App\Models\Vote::whereNull('paslon_id')->count();
    $sahInit = $paslonsInit->sum('votes_count');
    $totalInit = $sahInit + $tidakSahInit;
@endphp

<header>
    <div class="header-brand">
        <img src="/images/logo misdinar.png" alt="Logo Misdinar" class="header-logo">
        <h1>Pemilihan Ketua Misdinar St. Yohanes Paulus II</h1>
    </div>
    <span class="status-online" title="{{ $operator ? 'Mode Operator' : 'Layar Pantau Live' }}"></span>
</header>

<main id="kartu">
    @foreach($paslonsInit as $p)
        <section class="kartu">
            <div class="profil">
                <div class="foto-wrap">
                    @if($p->foto)
                        <img class="foto" src="{{ asset('storage/' . $p->foto) }}" alt="">
                    @else
                        <div class="foto">{{ $p->nomor }}</div>
                    @endif
                </div>
                <div class="nomor">Paslon {{ $p->nomor }}</div>
                <div class="nama">{{ $p->nama }}</div>
            </div>
            <div class="hasil">
                <div class="skor-box">
                    <span class="skor-label">Perolehan</span>
                    <div class="jumlah">{{ $p->votes_count }}</div>
                </div>
                <div class="turus"></div>
                @if($operator)
                    <div class="aksi">
                        <button class="besar" onclick="catat({{ $p->id }})">+1 Suara</button>
                        <button class="undo" onclick="undo({{ $p->id }})">&#8617; Undo</button>
                    </div>
                @endif
            </div>
        </section>
    @endforeach

    <section class="kartu tidak">
        <div class="profil"><div class="nama">Suara Tidak Sah</div></div>
        <div class="hasil">
            <div class="jumlah">{{ $tidakSahInit }}</div>
            <div class="turus"></div>
            @if($operator)
                <div class="aksi">
                    <button class="besar" onclick="catat(null)">+1 Tidak Sah</button>
                    <button class="undo" onclick="undo(null)">&#8617; Undo</button>
                </div>
            @endif
        </div>
    </section>
</main>

<footer>
    <div class="ringkas-box" id="ringkas">
        <span class="stat-pill">Suara Sah: <b>{{ $sahInit }}</b></span>
        <span>&bull;</span>
        <span class="stat-pill">Tidak Sah: <b>{{ $tidakSahInit }}</b></span>
        <span>&bull;</span>
        <span class="stat-pill total">Total Dibaca: <b>{{ $totalInit }}</b></span>
    </div>
</footer>

<script>
const OPERATOR = {{ $operator ? 'true' : 'false' }};
const token = document.querySelector('meta[name="csrf-token"]').content;
let state = null;
let chain = Promise.resolve();

const kanal = ('BroadcastChannel' in window) ? new BroadcastChannel('suara-hitung') : null;
if (kanal && !OPERATOR) {
    kanal.onmessage = function (e) { render(e.data); };
}

function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
        return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
    });
}

function turus(n) {
    function grup(k, coret) {
        let s = '<svg class="grp" viewBox="0 0 60 60">';
        for (let i = 0; i < k; i++) {
            const x = 10 + i * 12;
            s += '<line x1="' + x + '" y1="6" x2="' + x + '" y2="54"/>';
        }
        if (coret) {
            s += '<line x1="2" y1="44" x2="56" y2="16"/>';
        }
        return s + '</svg>';
    }
    let html = '';
    for (let i = 0; i < Math.floor(n / 5); i++) html += grup(4, true);
    if (n % 5) html += grup(n % 5, false);
    return html;
}

function render(d) {
    if (!d || !d.paslons) return;
    if (state && d.waktu < state.waktu) return;
    state = d;

    document.getElementById('ringkas').innerHTML =
        '<span class="stat-pill">Suara Sah: <b>' + d.sah + '</b></span>' +
        '<span>&bull;</span>' +
        '<span class="stat-pill">Tidak Sah: <b>' + d.tidak_sah + '</b></span>' +
        '<span>&bull;</span>' +
        '<span class="stat-pill total">Total Dibaca: <b>' + d.total + '</b></span>';

    let h = '';
    d.paslons.forEach(function (p) {
        const foto = p.foto
            ? '<img class="foto" src="' + esc(p.foto) + '" alt="">'
            : '<div class="foto">' + esc(p.nomor) + '</div>';

        const tombol = OPERATOR
            ? '<div class="aksi"><button class="besar" onclick="catat(' + p.id + ')">+1 Suara</button><button class="undo" onclick="undo(' + p.id + ')">&#8617; Undo</button></div>'
            : '';

        h += '<section class="kartu">' +
            '<div class="profil">' +
                '<div class="foto-wrap">' + foto + '</div>' +
                '<div class="nomor">Paslon ' + esc(p.nomor) + '</div>' +
                '<div class="nama">' + esc(p.nama) + '</div>' +
            '</div>' +
            '<div class="hasil">' +
                '<div class="skor-box">' +
                    '<span class="skor-label">Perolehan</span>' +
                    '<div class="jumlah">' + p.jumlah + '</div>' +
                '</div>' +
                '<div class="turus">' + turus(p.jumlah) + '</div>' +
                tombol +
            '</div>' +
        '</section>';
    });

    const tombolTidak = OPERATOR
        ? '<div class="aksi"><button class="besar" onclick="catat(null)">+1 Tidak Sah</button><button class="undo" onclick="undo(null)">&#8617; Undo</button></div>'
        : '';

    h += '<section class="kartu tidak">' +
        '<div class="profil"><div class="nama">Suara Tidak Sah</div></div>' +
        '<div class="hasil">' +
            '<div class="jumlah">' + d.tidak_sah + '</div>' +
            '<div class="turus">' + turus(d.tidak_sah) + '</div>' +
            tombolTidak +
        '</div>' +
    '</section>';

    document.getElementById('kartu').innerHTML = h;
}

function kirim(url, body) {
    chain = chain
        .then(function () {
            return fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(body || {})
            });
        })
        .then(function (r) {
            if (!r.ok) throw new Error();
            return r.json();
        })
        .then(function (d) {
            render(d);
            if (kanal) kanal.postMessage(d);
        })
        .catch(function () {
            alert('Gagal menyimpan. Cek koneksi/server lalu cek hitungan di layar.');
        });
}

function catat(id) { kirim('/suara', {paslon_id: id}); }
function undo(id) { kirim('/suara/undo', {paslon_id: id}); }
function undoTerakhir() { kirim('/suara/undo', {terakhir: true}); }

async function muat() {
    try {
        const res = await fetch('/data');
        const json = await res.json();
        render(json);
    } catch (e) {}
}

muat();
if (!OPERATOR) {
    setInterval(muat, 3000);
}

if (OPERATOR) {
    document.addEventListener('keydown', function (e) {
        if (e.repeat || e.ctrlKey || e.metaKey || e.altKey) return;
        if (e.key === 'Backspace') { e.preventDefault(); return undoTerakhir(); }
        if (e.key === '3') return catat(null);
        const p = state && state.paslons.find(function (x) { return String(x.nomor) === e.key; });
        if (p) catat(p.id);
    });
}
</script>
</body>
</html>