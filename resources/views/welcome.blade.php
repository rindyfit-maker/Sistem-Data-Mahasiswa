<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Mahasiswa</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: #eef2ff; margin: 0; padding: 0; }

        /* NAV */
        .topbar {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 14px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 24px rgba(79,70,229,0.35);
        }
        .topbar-brand { font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; gap: 8px; }
        .topbar-brand span { font-size: 1.4rem; }
        .btn-out {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.35);
            color: white;
            padding: 6px 18px;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: .2s;
            font-weight: 500;
        }
        .btn-out:hover { background: rgba(255,255,255,0.28); }

        /* MAIN */
        .main { padding: 28px 24px; max-width: 1100px; margin: 0 auto; }

        /* STAT CARDS */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        @media(max-width:700px){ .stats { grid-template-columns: repeat(2,1fr); } }
        .stat {
            border-radius: 16px;
            padding: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 6px 20px rgba(0,0,0,.13);
            transition: transform .2s;
        }
        .stat:hover { transform: translateY(-3px); }
        .stat .val { font-size: 2rem; font-weight: 800; line-height: 1; }
        .stat .lbl { font-size: .8rem; opacity: .85; margin-top: 4px; }
        .stat .ico { font-size: 2rem; opacity: .55; }
        .s1 { background: linear-gradient(135deg,#4f46e5,#7c3aed); }
        .s2 { background: linear-gradient(135deg,#059669,#34d399); }
        .s3 { background: linear-gradient(135deg,#d97706,#fbbf24); }
        .s4 { background: linear-gradient(135deg,#dc2626,#f87171); }

        /* CARD */
        .card-box {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0,0,0,.07);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .card-head {
            padding: 16px 22px;
            border-bottom: 1px solid #f3f4f6;
            font-weight: 700;
            font-size: .95rem;
            color: #1f2937;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* FORM */
        .form-body { padding: 20px 22px; }
        .form-row { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: .78rem; font-weight: 600; color: #6b7280; }
        .inp {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: .9rem;
            outline: none;
            transition: .25s;
            font-family: 'Inter', sans-serif;
        }
        .inp:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,.12); }
        .inp-nama { width: 220px; }
        .inp-nim  { width: 180px; }
        .inp-nilai{ width: 130px; }
        @media(max-width:600px){ .inp-nama,.inp-nim,.inp-nilai { width: 100%; } }
        .btn-add {
            background: linear-gradient(135deg,#4f46e5,#7c3aed);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 700;
            font-size: .9rem;
            cursor: pointer;
            transition: .25s;
            white-space: nowrap;
        }
        .btn-add:hover { box-shadow: 0 6px 18px rgba(79,70,229,.4); transform: translateY(-1px); }
        .btn-add:disabled { opacity: .65; transform: none; cursor: default; }

        /* ALERT */
        #alertbox { padding: 0 22px; }
        #alertbox .al {
            padding: 10px 16px;
            border-radius: 10px;
            font-size: .87rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .al-ok   { background: #d1fae5; color: #065f46; }
        .al-err  { background: #fee2e2; color: #991b1b; }
        .al-warn { background: #fef3c7; color: #92400e; }

        /* SEARCH */
        .search-inp {
            border: 2px solid #e5e7eb;
            border-radius: 9px;
            padding: 7px 13px;
            font-size: .85rem;
            outline: none;
            width: 210px;
            transition: .25s;
            font-family: 'Inter', sans-serif;
        }
        .search-inp:focus { border-color: #4f46e5; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #f9fafb;
            color: #6b7280;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 11px 18px;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
        }
        tbody td {
            padding: 12px 18px;
            border-bottom: 1px solid #f9fafb;
            font-size: .88rem;
            color: #374151;
            vertical-align: middle;
        }
        tbody tr:hover { background: #f5f3ff; }
        tbody tr:last-child td { border-bottom: none; }

        /* PILLS */
        .nim-tag {
            background: #ede9fe;
            color: #4f46e5;
            padding: 3px 11px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 700;
        }
        .grade {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 700;
        }
        .gA { background:#d1fae5; color:#065f46; }
        .gB { background:#dbeafe; color:#1e40af; }
        .gC { background:#fef9c3; color:#854d0e; }
        .gD { background:#ffedd5; color:#9a3412; }
        .gE { background:#fee2e2; color:#991b1b; }
        .status-ok  { background:#d1fae5; color:#065f46; padding:4px 10px; border-radius:20px; font-size:.78rem; font-weight:600; }
        .status-no  { background:#fee2e2; color:#991b1b; padding:4px 10px; border-radius:20px; font-size:.78rem; font-weight:600; }

        /* DELETE */
        .del-btn {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #fecdd3;
            border-radius: 8px;
            padding: 4px 13px;
            font-size: .8rem;
            cursor: pointer;
            transition: .2s;
            font-weight: 600;
        }
        .del-btn:hover { background: #e11d48; color: white; }

        /* EMPTY */
        .empty { text-align:center; padding:40px; color:#9ca3af; }
        .empty .eico { font-size:2.8rem; margin-bottom:8px; }

        /* FOOTER INFO */
        .tfoot-info { padding: 10px 20px; font-size:.78rem; color:#9ca3af; border-top:1px solid #f3f4f6; }
    </style>
</head>
<body>

<!-- TOP NAV -->
<div class="topbar">
    <div class="topbar-brand"><span>🎓</span> Sistem Data Mahasiswa</div>
    @auth
    <form action="/logout" method="POST" style="margin:0">
        @csrf
        <button type="submit" class="btn-out">⏻ Logout</button>
    </form>
    @endauth
</div>

<div class="main">

    <!-- STATS -->
    <div class="stats">
        <div class="stat s1">
            <div><div class="val" id="s-total">–</div><div class="lbl">Total Mahasiswa</div></div>
        </div>
        <div class="stat s2">
            <div><div class="val" id="s-lulus">–</div><div class="lbl">Lulus (≥60)</div></div>
        </div>
        <div class="stat s3">
            <div><div class="val" id="s-avg">–</div><div class="lbl">Rata-rata Nilai</div></div>
        </div>
        <div class="stat s4">
            <div><div class="val" id="s-gagal">–</div><div class="lbl">Tidak Lulus (&lt;60)</div></div>
        </div>
    </div>

    <!-- FORM -->
    <div class="card-box">
        <div class="card-head">➕ Tambah Data Mahasiswa</div>
        <div id="alertbox"></div>
        <div class="form-body">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input class="inp inp-nama" id="nama" type="text" placeholder="Contoh: Budi Santoso">
                </div>
                <div class="form-group">
                    <label>NIM</label>
                    <input class="inp inp-nim" id="nim" type="text" placeholder="Contoh: IF0224012">
                </div>
                <div class="form-group">
                    <label>Nilai (0–100)</label>
                    <input class="inp inp-nilai" id="nilai" type="number" min="0" max="100" placeholder="85">
                </div>
                <button class="btn-add" id="btnadd" onclick="tambah()">+ Tambah</button>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card-box">
        <div class="card-head">
            <span>📋 Daftar Mahasiswa</span>
            <input class="search-inp" id="q" type="text" placeholder="🔍 Cari nama / NIM…" oninput="cari()">
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Nilai</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody"></tbody>
        </table>
        <div class="tfoot-info" id="tinfo"></div>
    </div>

</div><!-- /main -->

<script>
const TOKEN = document.querySelector('meta[name="csrf-token"]').content;
let DB = [];

/* alert */
function alert2(msg, type='ok') {
    const map = { ok:'al-ok ✅', err:'al-err ❌', warn:'al-warn ⚠️' };
    const [cls, ico] = map[type].split(' ');
    document.getElementById('alertbox').innerHTML =
        `<div class="al ${cls}">${ico} ${msg}</div>`;
    setTimeout(() => document.getElementById('alertbox').innerHTML = '', 4000);
}

/* grade */
function grade(n) {
    n = +n;
    if (n >= 85) return ['A','gA'];
    if (n >= 70) return ['B','gB'];
    if (n >= 60) return ['C','gC'];
    if (n >= 50) return ['D','gD'];
    return ['E','gE'];
}

/* stats */
function stats(data) {
    const tot = data.length;
    const lul = data.filter(d => +d.nilai >= 60).length;
    const avg = tot ? Math.round(data.reduce((s,d) => s + +d.nilai, 0) / tot) : 0;
    document.getElementById('s-total').textContent = tot;
    document.getElementById('s-lulus').textContent = lul;
    document.getElementById('s-avg').textContent   = avg;
    document.getElementById('s-gagal').textContent = tot - lul;
}

/* render */
function render(data) {
    const tb = document.getElementById('tbody');
    if (!data.length) {
        tb.innerHTML = `<tr><td colspan="7"><div class="empty">
            <div class="eico">📭</div>Belum ada data mahasiswa.</div></td></tr>`;
        document.getElementById('tinfo').textContent = '';
        return;
    }
    tb.innerHTML = data.map((d,i) => {
        const [gl, gc] = grade(d.nilai);
        const ok = +d.nilai >= 60;
        return `<tr id="r${d.id}">
            <td style="color:#9ca3af">${i+1}</td>
            <td><span class="nim-tag">${d.nim}</span></td>
            <td style="font-weight:600">${d.nama}</td>
            <td style="font-weight:700">${d.nilai}</td>
            <td><span class="grade ${gc}">${gl}</span></td>
            <td><span class="${ok ? 'status-ok' : 'status-no'}">${ok ? 'Lulus' : 'Tidak Lulus'}</span></td>
            <td><button class="del-btn" onclick="hapus(${d.id},'${d.nama.replace(/'/g,"\\'")}')">🗑 Hapus</button></td>
        </tr>`;
    }).join('');
    document.getElementById('tinfo').textContent =
        `Menampilkan ${data.length} dari ${DB.length} data`;
}

/* search */
function cari() {
    const q = document.getElementById('q').value.toLowerCase();
    render(DB.filter(d =>
        d.nama.toLowerCase().includes(q) || d.nim.toLowerCase().includes(q)
    ));
}

/* load */
async function load() {

    try {

        const res = await fetch('/showajax', {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!res.ok) {
            throw new Error('HTTP Error ' + res.status);
        }

        const data = await res.json();

        DB = data;

        stats(data);
        render(data);

    } catch (e) {

        console.error(e);

        alert2(
            'Gagal memuat data. Periksa koneksi database.',
            'err'
        );

    }
}

/* tambah */
async function tambah() {
    const nama = document.getElementById('nama').value.trim();
    const nim = document.getElementById('nim').value.trim();
    const nilai = document.getElementById('nilai').value.trim();

    if (!nama || !nim || !nilai) {
        alert2('Semua field wajib diisi!', 'warn');
        return;
    }

    if (+nilai < 0 || +nilai > 100) {
        alert2('Nilai harus antara 0 sampai 100!', 'warn');
        return;
    }

    const btn = document.getElementById('btnadd');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    try {

        const res = await fetch('/store_ajax', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': TOKEN
            },
            body: JSON.stringify({
                nama: nama,
                nim: nim,
                nilai: parseInt(nilai)
            })
        });

        const text = await res.text();

        let json = {};

        try {
            json = JSON.parse(text);
        } catch (e) {
            console.error('Response bukan JSON:', text);
        }

        if (!res.ok) {

            let pesan = 'Gagal menyimpan data.';

            if (json.message) {
                pesan = json.message;
            }

            if (json.errors) {
                pesan = Object.values(json.errors)
                    .flat()
                    .join(', ');
            }

            alert2(pesan, 'err');
            return;
        }

        alert2('Data berhasil ditambahkan!', 'ok');

        document.getElementById('nama').value = '';
        document.getElementById('nim').value = '';
        document.getElementById('nilai').value = '';

        load();

    } catch (e) {

        console.error(e);

        alert2(
            'Koneksi ke server gagal. Silakan cek Laravel dan database.',
            'err'
        );

    } finally {

        btn.disabled = false;
        btn.textContent = '+ Tambah';

    }
}

/* hapus */
async function hapus(id, nama) {
    if (!confirm(`Hapus data "${nama}"?`)) return;
    try {
        const res = await fetch(`/deleteajax/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': TOKEN }
        });
        if (res.ok) {
            DB = DB.filter(d => d.id !== id);
            stats(DB); render(DB);
            alert2(`Data <b>${nama}</b> dihapus.`);
        } else alert2('Gagal hapus.', 'err');
    } catch { alert2('Koneksi bermasalah.', 'err'); }
}

/* enter key */
['nama','nim','nilai'].forEach(id =>
    document.getElementById(id).addEventListener('keydown', e => {
        if (e.key === 'Enter') tambah();
    })
);

window.onload = load;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>