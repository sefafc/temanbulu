<?php

// MENGAMBIL DATA DARI URL DAN FORM
$id = $_GET['id'] ?? ''; // Mengambil ID kategori dari URL.
$tcari = $_POST['tcari'] ?? ''; // Mengambil kata kunci pencarian.

// Menyiapkan data kosong untuk form kategori.
$data = [
    'nama_kategori' => '',
    'deskripsi' => ''
];

// MENGAMBIL DATA KATEGORI JIKA ADMIN MEMILIH EDIT
if (!empty($id)) {

    $data = $db->get("kategori", [
        'id' => $id
    ]);

    // Memastikan data ditemukan.
    if (!$data) {
        $id = '';
        $data = [
            'nama_kategori' => '',
            'deskripsi' => ''
        ];
    }
}

// PROSES TAMBAH DAN EDIT KATEGORI
if (isset($_POST['csimpan'])) {

    // Mengambil data dari form.
    $nama = $_POST['nama_kategori'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';

    if (empty($id)) {

        // Menambahkan kategori baru ke database.
        $db->insert("kategori", [
            'nama_kategori' => $nama,
            'deskripsi' => $deskripsi
        ]);

    } else {

        // Memperbarui kategori yang sudah ada.
        $db->save("kategori", [
            'nama_kategori' => $nama,
            'deskripsi' => $deskripsi
        ], [
            'id' => $id
        ]);
    }

    // Kembali ke halaman kategori setelah penyimpanan.
    echo "<script>
        window.location.assign('./?page=kategori');
    </script>";

    exit;
}

// PROSES HAPUS KATEGORI
if (isset($_GET['hapus'])) {

    // Mengambil ID kategori yang akan dihapus.
    $id_hapus = $_GET['hapus'];

    // Menghitung jumlah hewan yang menggunakan kategori tersebut.
    $cek_hewan = $db->countWhere("hewan", [
        'kategori_id' => $id_hapus
    ]);

    // Menghitung jumlah pendaftaran yang menggunakan kategori tersebut.
    $cek_pendaftaran = $db->countWhere("pendaftaran_hewan", [
        'kategori_id' => $id_hapus
    ]);

    if ($cek_hewan > 0 || $cek_pendaftaran > 0) {

        // Kategori tidak boleh dihapus jika masih digunakan.
        echo "<script>
            alert('Kategori tidak bisa dihapus karena masih digunakan!');
            window.location.assign('./?page=kategori');
        </script>";

    } else {

        // Menghapus kategori jika tidak digunakan.
        $db->del("kategori", [
            'id' => $id_hapus
        ]);

        echo "<script>
            window.location.assign('./?page=kategori');
        </script>";
    }

    exit;
}

// MENGAMBIL DATA KATEGORI
if (empty($tcari)) {

    // Mengambil seluruh kategori dari database.
    $data_kategori = $db->show("kategori");

} else {

    // Menangani tanda kutip pada kata pencarian.
    $cari_aman = addslashes($tcari);

    // Mencari kategori berdasarkan nama.
    $data_kategori = $db->sql("
        SELECT * FROM kategori
        WHERE nama_kategori LIKE '%$cari_aman%'
        ORDER BY id DESC
    ");
}

?>

<!-- FUNGSI KONFIRMASI HAPUS -->
<script>
function konfirmasi(id) {

    // Memastikan admin benar-benar ingin menghapus kategori.
    if (confirm('Yakin ingin menghapus kategori ini?')) {

        // Membuka alamat untuk menjalankan proses hapus.
        window.location.assign("./?page=kategori&hapus=" + id);
    }
}
</script>

<!-- BAGIAN UTAMA HALAMAN -->
<main class="app-main">

    <!-- HEADER HALAMAN -->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Kategori Hewan</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">

                            <li class="breadcrumb-item">
                                <a href="./?page=dashboard">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Kategori Hewan
                            </li>

                        </ol>
                    </nav>
                </div>

            </div>

        </div>
    </div>

    <!-- ISI HALAMAN -->
    <div class="app-content">
        <div class="container-fluid">

            <div class="row">

                <!-- FORM TAMBAH DAN EDIT KATEGORI -->
                <div class="col-md-4">

                    <div class="card card-primary card-outline">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="bi bi-tags me-2"></i>

                                <?= !empty($id) ? 'Edit Kategori' : 'Tambah Kategori' ?>
                            </h3>

                        </div>

                        <!-- FORM KATEGORI -->
                        <form method="POST">

                            <div class="card-body">

                                <!-- INPUT NAMA KATEGORI -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Nama Kategori
                                    </label>

                                    <input
                                        type="text"
                                        name="nama_kategori"
                                        class="form-control"
                                        placeholder="Contoh: Kucing"
                                        value="<?= htmlspecialchars($data['nama_kategori'] ?? '') ?>"
                                        required
                                    >

                                </div>

                                <!-- INPUT DESKRIPSI -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Deskripsi
                                    </label>

                                    <textarea
                                        name="deskripsi"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Masukkan deskripsi kategori..."
                                    ><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>

                                </div>

                            </div>

                            <!-- TOMBOL FORM -->
                            <div class="card-footer">

                                <button
                                    type="submit"
                                    name="csimpan"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-save me-1"></i>
                                    Simpan
                                </button>

                                <?php if (!empty($id)) { ?>

                                    <a
                                        href="./?page=kategori"
                                        class="btn btn-secondary"
                                    >
                                        <i class="bi bi-x-circle me-1"></i>
                                        Batal
                                    </a>

                                <?php } ?>

                            </div>

                        </form>

                    </div>

                </div>

                <!-- TABEL DAFTAR KATEGORI -->
                <div class="col-md-8">

                    <div class="card card-primary card-outline">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="bi bi-list-ul me-2"></i>
                                Daftar Kategori
                            </h3>

                            <!-- TOMBOL CARD ADMINLTE -->
                            <div class="card-tools">

                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-collapse"
                                    title="Collapse"
                                >
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-remove"
                                    title="Remove"
                                >
                                    <i class="bi bi-x-lg"></i>
                                </button>

                            </div>

                        </div>

                        <div class="card-body">

                            <!-- TOMBOL TAMBAH DAN PENCARIAN -->
                            <div class="row mb-3">

                                <div class="col-md-5 mb-2">

                                    <a
                                        href="./?page=kategori"
                                        class="btn btn-success"
                                    >
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Tambah Kategori
                                    </a>

                                </div>

                                <div class="col-md-7">

                                    <form method="POST" action="./?page=kategori">

                                        <div class="input-group">

                                            <input
                                                type="text"
                                                name="tcari"
                                                class="form-control"
                                                value="<?= htmlspecialchars($tcari) ?>"
                                                placeholder="Cari nama kategori..."
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-primary"
                                            >
                                                <i class="bi bi-search me-1"></i>
                                                Cari
                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                            <!-- TABEL KATEGORI -->
                            <div class="table-responsive">

                                <table class="table table-bordered table-striped table-hover align-middle">

                                    <thead class="table-light">

                                        <tr>
                                            <th width="50" class="text-center">No</th>
                                            <th>Nama Kategori</th>
                                            <th>Deskripsi</th>
                                            <th width="110" class="text-center">Opsi</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php

                                        // Menyiapkan nomor urut.
                                        $no = 0;

                                        // Memeriksa apakah data kategori tersedia.
                                        if (!empty($data_kategori)) {

                                            // Menampilkan setiap kategori.
                                            foreach ($data_kategori as $k) {

                                                $no++;
                                        ?>

                                                <tr>

                                                    <td class="text-center">
                                                        <?= $no ?>
                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars($k['nama_kategori']) ?>
                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars($k['deskripsi'] ?? '') ?>
                                                    </td>

                                                    <!-- TOMBOL EDIT DAN HAPUS -->
                                                    <td class="text-center">

                                                        <a
                                                            href="./?page=kategori&id=<?= urlencode($k['id']) ?>"
                                                            class="btn btn-warning btn-sm"
                                                            title="Edit kategori"
                                                        >
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>

                                                        <button
                                                            type="button"
                                                            onclick="konfirmasi(<?= (int) $k['id'] ?>)"
                                                            class="btn btn-danger btn-sm"
                                                            title="Hapus kategori"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </td>

                                                </tr>

                                        <?php
                                            }

                                        } else {
                                        ?>

                                            <!-- PESAN JIKA DATA KOSONG -->
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                                    Data kategori tidak ditemukan.
                                                </td>
                                            </tr>

                                        <?php } ?>

                                    </tbody>

                                </table>

                            </div>

                            <!-- JUMLAH KATEGORI -->
                            <div class="text-muted small">
                                Jumlah kategori: <?= $no ?> data.
                            </div>

                        </div>

                        <!-- FOOTER CARD -->
                        <div class="card-footer text-muted small">
                            <i class="bi bi-heart-fill text-danger me-1"></i>
                            TemanBulu — Setiap Hewan Berhak Punya Rumah.
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</main>