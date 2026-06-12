<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Mahasiswa</h2>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" id="nama" placeholder="Nama..." class="form-control">
        </div>
        <div class="col-md-3">
            <input type="text" id="nim" placeholder="NIM..." class="form-control">
        </div>
        <div class="col-md-2">
            <input type="number" id="nilai" placeholder="Nilai (0-100)" class="form-control" min="0" max="100">
        </div>
        <div class="col-md-2">
            <button onclick="tambah()" class="btn btn-primary w-100">Tambah</button>
        </div>
    </div>

    <div id="alert-box"></div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tabel-mahasiswa">
        </tbody>
    </table>

<script>
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function showAlert(msg, type = 'success') {
        document.getElementById('alert-box').innerHTML =
            `<div class="alert alert-${type} alert-dismissible fade show">${msg}
             <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
    }

    function renderTable(data) {
        const tbody = document.getElementById('tabel-mahasiswa');
        tbody.innerHTML = '';
        data.forEach((item, i) => {
            tbody.innerHTML += `
                <tr id="row-${item.id}">
                    <td>${i + 1}</td>
                    <td>${item.nim}</td>
                    <td>${item.nama}</td>
                    <td>${item.nilai}</td>
                    <td><button class="btn btn-danger btn-sm" onclick="hapus(${item.id})">Hapus</button></td>
                </tr>`;
        });
    }

    function getdata() {
        fetch('/showajax')
            .then(r => r.json())
            .then(data => renderTable(data))
            .catch(e => console.error(e));
    }

    async function tambah() {
        const nama  = document.getElementById('nama').value.trim();
        const nim   = document.getElementById('nim').value.trim();
        const nilai = document.getElementById('nilai').value.trim();

        if (!nama || !nim || !nilai) {
            showAlert('Semua field harus diisi!', 'warning');
            return;
        }

        try {
            const res = await fetch('/store_ajax', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ nama, nim, nilai: parseInt(nilai) })
            });
            const data = await res.json();
            if (!res.ok) {
                const errMsg = data.errors ? Object.values(data.errors).flat().join(', ') : 'Gagal menyimpan data.';
                showAlert(errMsg, 'danger');
                return;
            }
            showAlert('Data berhasil ditambahkan!');
            document.getElementById('nama').value = '';
            document.getElementById('nim').value = '';
            document.getElementById('nilai').value = '';
            getdata();
        } catch(e) {
            showAlert('Terjadi kesalahan.', 'danger');
        }
    }

    async function hapus(id) {
        if (!confirm('Yakin ingin menghapus data ini?')) return;
        try {
            const res = await fetch(`/deleteajax/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': token }
            });
            if (res.ok) {
                showAlert('Data berhasil dihapus!');
                getdata();
            }
        } catch(e) {
            showAlert('Gagal menghapus.', 'danger');
        }
    }

    window.onload = getdata;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>