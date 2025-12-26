<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Inventaris AJAX</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <!-- CARD -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">CRUD Asynchronous (AJAX)</h5>

            <div>
                <button class="btn btn-primary btn-sm" onclick="tambahData()">+ Tambah Barang </button>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBarang"></tbody>
            </table>

        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalBarang" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formBarang">
                <div class="modal-body">

                    <input type="hidden" name="id" id="id">

                    <div class="mb-2">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Kode Barang</label>
                        <input type="text" name="kode_barang" id="kode_barang" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Kategori</label>
                        <input type="text" name="kategori" id="kategori" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Harga</label>
                        <input type="number" name="harga" id="harga" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function () {
    loadData();
});

// LOAD DATA
function loadData() {
    $.get("{{ route('ajax.data') }}", function (data) {
        let html = '';
        let no = 1;

        $.each(data, function (i, item) {
            html += `
                <tr>
                    <td>${no++}</td>
                    <td>${item.nama_barang}</td>
                    <td>${item.kode_barang}</td>
                    <td>${item.kategori}</td>
                    <td>${item.stok}</td>
                    <td>Rp ${item.harga}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editData(${item.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="hapusData(${item.id})">Hapus</button>
                    </td>
                </tr>
            `;
        });

        $('#tableBarang').html(html);
    });
}

// TAMBAH
function tambahData() {
    $('#formBarang')[0].reset();
    $('#id').val('');
    $('#modalBarang').modal('show');
}

// SIMPAN
$('#formBarang').submit(function (e) {
    e.preventDefault();

    $.post("{{ route('ajax.store') }}", $(this).serialize(), function (res) {
        $('#modalBarang').modal('hide');
        loadData();
        alert(res.success);
    });
});

// EDIT
function editData(id) {
    $.get("{{ url('inventaris-ajax/edit') }}/" + id, function (data) {
        $('#id').val(data.id);
        $('#nama_barang').val(data.nama_barang);
        $('#kode_barang').val(data.kode_barang);
        $('#kategori').val(data.kategori);
        $('#stok').val(data.stok);
        $('#harga').val(data.harga);

        $('#modalBarang').modal('show');
    });
}

// HAPUS
function hapusData(id) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        $.ajax({
            url: "{{ url('inventaris-ajax/delete') }}/" + id,
            type: 'DELETE',
            success: function (res) {
                loadData();
                alert(res.success);
            }
        });
    }
}
</script>

</body>
</html>
