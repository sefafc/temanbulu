<?php

// MENGAMBIL DATA DARI URL DAN FORM
$id = $_GET['id'] ?? ''; // Mengambil ID hewan jika admin memilih edit.
$tcari = $_POST['tcari'] ?? ''; // Mengambil kata kunci pencarian.

// Menentukan kondisi awal form.
$edit = false;

// Menyiapkan data kosong untuk form tambah hewan.
$data = [
    'kategori_id' => '',
    'nama_hewan' => '',
    'jenis_kelamin' => '',
    'umur' => '',
    'kondisi' => '',
    'lokasi' => '',
    'deskripsi' => '',
    'foto' => ''
];

// MENGAMBIL DATA HEWAN JIKA ADMIN MEMILIH EDIT
if (!empty($id)) {

    $data = $db->get("hewan", [
        'id' => $id
    ]);

    if ($data) {
        $edit = true; // Mengaktifkan mode edit jika data ditemukan.
    } else {
        $id = ''; // Mengosongkan ID jika data tidak ditemukan.
    }
}

// PROSES TAMBAH DAN EDIT HEWAN
if (isset($_POST['csimpan'])) {

    // Mengambil seluruh data yang dikirim melalui form.
    $kategori_id = $_POST['kategori_id'] ?? '';
    $nama_hewan = $_POST['nama_hewan'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $umur = $_POST['umur'] ?? '';
    $kondisi = $_POST['kondisi'] ?? '';
    $lokasi = $_POST['lokasi'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';

    // Mempertahankan foto lama jika admin tidak mengunggah foto baru.
    $foto = $edit ? $data['foto'] : '';

    // Menyiapkan variabel untuk menyimpan nama foto lama.
    $foto_lama_hapus = '';

    // Menganggap proses upload berhasil selama tidak ada kesalahan.
    $berhasil_upload = true;

    // PROSES UPLOAD FOTO
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] != 4) {

        // Mengambil informasi foto dari komputer admin.
        $nama_file = $_FILES['foto']['name'];
        $tmp_file = $_FILES['foto']['tmp_name'];
        $ukuran = $_FILES['foto']['size'];

        // Mengambil ekstensi file dan mengubahnya menjadi huruf kecil.
        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        // Menentukan format foto yang diperbolehkan.
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        // Memeriksa format foto.
        if (!in_array($ekstensi, $ekstensi_diizinkan)) {

            echo "<script>
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP!');
                window.location.assign('./?page=hewan');
            </script>";

            exit;

        // Memeriksa ukuran foto maksimal 2 MB.
        } elseif ($ukuran > 2 * 1024 * 1024) {

            echo "<script>
                alert('Ukuran foto maksimal 2 MB!');
                window.location.assign('./?page=hewan');
            </script>";

            exit;

        } else {

            // Membuat nama file baru agar tidak bertabrakan dengan foto lain.
            $nama_foto = uniqid('hewan_') . '.' . $ekstensi;

            // Menentukan lokasi penyimpanan foto.
            $tujuan = '../assets/img2/' . $nama_foto;

            // Memindahkan foto ke folder assets/img2.
            if (move_uploaded_file($tmp_file, $tujuan)) {

                // Menyimpan nama foto lama untuk dihapus setelah data disimpan.
                if ($edit && !empty($foto)) {
                    $foto_lama_hapus = '../assets/img2/' . $foto;
                }

                // Menggunakan nama foto yang baru diunggah.
                $foto = $nama_foto;

            } else {

                echo "<script>
                    alert('Foto gagal diunggah!');
                    window.location.assign('./?page=hewan');
                </script>";

                exit;
            }
        }
    }

    // MENYIAPKAN DATA UNTUK DISIMPAN KE DATABASE
    if ($berhasil_upload) {

        $isi = [
            'kategori_id' => $kategori_id,
            'nama_hewan' => $nama_hewan,
            'jenis_kelamin' => $jenis_kelamin,
            'umur' => $umur,
            'kondisi' => $kondisi,
            'lokasi' => $lokasi,
            'deskripsi' => $deskripsi,
            'foto' => $foto
        ];

        // PROSES TAMBAH DATA
        if (empty($id)) {

            $isi['status'] = 'disetujui';
            $isi['ketersediaan'] = 'tersedia';

            $db->insert("hewan", $isi);

        // PROSES EDIT DATA
        } else {

            $db->save("hewan", $isi, [
                'id' => $id
            ]);
        }

        // Menghapus foto lama setelah proses penyimpanan data dijalankan.
        if (!empty($foto_lama_hapus) && file_exists($foto_lama_hapus)) {
            unlink($foto_lama_hapus);
        }

        // Kembali ke halaman daftar hewan setelah penyimpanan.
        echo "<script>
            window.location.assign('./?page=hewan');
        </script>";

        exit;
    }
}

// PROSES HAPUS HEWAN
if (isset($_GET['hapus'])) {

    // Mengambil ID hewan yang akan dihapus.
    $id_hapus = $_GET['hapus'];

    // Mengambil data hewan berdasarkan ID.
    $hewan = $db->get("hewan", [
        'id' => $id_hapus
    ]);

    if ($hewan) {

        // Menghitung jumlah pengajuan adopsi yang berkaitan dengan hewan.
        $jumlah_pengajuan = $db->countWhere(
            "pengajuan_adopsi",
            ['hewan_id' => $id_hapus]
        );

        if ($jumlah_pengajuan > 0) {

            // Hewan tidak boleh dihapus jika sudah memiliki pengajuan adopsi.
            echo "<script>
                alert('Hewan tidak dapat dihapus karena sudah memiliki data pengajuan adopsi!');
                window.location.assign('./?page=hewan');
            </script>";

        } else {

            // Menghapus foto hewan jika foto tersedia.
            if (!empty($hewan['foto'])) {

                $foto_lama = '../assets/img2/' . $hewan['foto'];

                if (file_exists($foto_lama)) {
                    unlink($foto_lama);
                }
            }

            // Menghapus data hewan dari database.
            $db->del("hewan", [
                'id' => $id_hapus
            ]);

            echo "<script>
                window.location.assign('./?page=hewan');
            </script>";
        }
    }

    exit;
}

// MENGAMBIL DATA KATEGORI
$kategori = $db->show("kategori");

// MENGAMBIL DAFTAR HEWAN
if (empty($tcari)) {

    // Mengambil semua data hewan beserta nama kategorinya.
    $daftar_hewan = $db->sql("
        SELECT hewan.*, kategori.nama_kategori
        FROM hewan
        JOIN kategori ON hewan.kategori_id = kategori.id
        ORDER BY hewan.id DESC
    ");

} else {

    // Menambahkan penanganan tanda kutip pada kata pencarian.
    $cari_aman = addslashes($tcari);

    // Mengambil data hewan berdasarkan nama yang dicari.
    $daftar_hewan = $db->sql("
        SELECT hewan.*, kategori.nama_kategori
        FROM hewan
        JOIN kategori ON hewan.kategori_id = kategori.id
        WHERE hewan.nama_hewan LIKE '%$cari_aman%'
        ORDER BY hewan.id DESC
    ");
}

?>

<!-- FUNGSI KONFIRMASI HAPUS -->
<script>
function konfirmasi(id) {
    // Memastikan admin benar-benar ingin menghapus data.
    if (confirm("Apakah data hewan akan dihapus?") == true) {
        window.location.assign("./?page=hewan&hapus=" + id);
    }
}
</script>

<!-- BAGIAN UTAMA HALAMAN -->
<main class="app-main">

    <!-- JUDUL DAN BREADCRUMB -->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Data Hewan</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="./?page=dashboard">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Data Hewan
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
                <div class="col-12">

                    <!-- CARD DATA HEWAN -->
                    <div class="card card-primary card-outline">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-heart-fill me-2"></i>
                                <?= (isset($_GET['aksi']) || !empty($id)) ? 'Form Data Hewan' : 'Daftar Hewan' ?>
                            </h3>
                        </div>

                        <div class="card-body">

                            <?php if (isset($_GET['aksi']) || !empty($id)) { ?>

                                <?php
                                // Mengosongkan data ketika admin memilih tambah hewan.
                                if (isset($_GET['aksi']) && $_GET['aksi'] == 'tambah') {

                                    $edit = false;

                                    $data = [
                                        'kategori_id' => '',
                                        'nama_hewan' => '',
                                        'jenis_kelamin' => '',
                                        'umur' => '',
                                        'kondisi' => '',
                                        'lokasi' => '',
                                        'deskripsi' => '',
                                        'foto' => ''
                                    ];
                                }
                                ?>

                                <!-- FORM TAMBAH DAN EDIT -->
                                <div class="row">
                                    <div class="col-lg-8">

                                        <h5 class="mb-3">
                                            <?= $edit ? 'Edit Data Hewan' : 'Tambah Data Hewan' ?>
                                        </h5>

                                        <form method="POST" enctype="multipart/form-data">

                                            <!-- PILIH KATEGORI -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Kategori Hewan
                                                </label>

                                                <select name="kategori_id" class="form-select" required>
                                                    <option value="">Pilih Kategori</option>

                                                    <?php foreach (($kategori ?? []) as $k) { ?>
                                                        <option
                                                            value="<?= htmlspecialchars($k['id']) ?>"
                                                            <?= $data['kategori_id'] == $k['id'] ? 'selected' : '' ?>
                                                        >
                                                            <?= htmlspecialchars($k['nama_kategori']) ?>
                                                        </option>
                                                    <?php } ?>

                                                </select>
                                            </div>

                                            <!-- NAMA HEWAN -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Nama Hewan
                                                </label>

                                                <input
                                                    type="text"
                                                    name="nama_hewan"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($data['nama_hewan'] ?? '') ?>"
                                                    placeholder="Masukkan nama hewan"
                                                    required
                                                >
                                            </div>

                                            <!-- JENIS KELAMIN -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Jenis Kelamin
                                                </label>

                                                <select name="jenis_kelamin" class="form-select" required>
                                                    <option value="">Pilih Jenis Kelamin</option>

                                                    <option
                                                        value="Jantan"
                                                        <?= $data['jenis_kelamin'] == 'Jantan' ? 'selected' : '' ?>
                                                    >
                                                        Jantan
                                                    </option>

                                                    <option
                                                        value="Betina"
                                                        <?= $data['jenis_kelamin'] == 'Betina' ? 'selected' : '' ?>
                                                    >
                                                        Betina
                                                    </option>
                                                </select>
                                            </div>

                                            <!-- UMUR -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Umur
                                                </label>

                                                <input
                                                    type="text"
                                                    name="umur"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($data['umur'] ?? '') ?>"
                                                    placeholder="Contoh: 3 bulan"
                                                >
                                            </div>

                                            <!-- KONDISI -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Kondisi Hewan
                                                </label>

                                                <textarea
                                                    name="kondisi"
                                                    class="form-control"
                                                    rows="3"
                                                    placeholder="Jelaskan kondisi hewan"
                                                ><?= htmlspecialchars($data['kondisi'] ?? '') ?></textarea>
                                            </div>

                                            <!-- LOKASI -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Lokasi
                                                </label>

                                                <input
                                                    type="text"
                                                    name="lokasi"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($data['lokasi'] ?? '') ?>"
                                                    placeholder="Masukkan lokasi hewan"
                                                    required
                                                >
                                            </div>

                                            <!-- DESKRIPSI -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Deskripsi
                                                </label>

                                                <textarea
                                                    name="deskripsi"
                                                    class="form-control"
                                                    rows="4"
                                                    placeholder="Ceritakan informasi tentang hewan"
                                                ><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
                                            </div>

                                            <!-- FOTO HEWAN -->
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Foto Hewan
                                                </label>

                                                <input
                                                    type="file"
                                                    name="foto"
                                                    class="form-control"
                                                    accept=".jpg,.jpeg,.png,.webp"
                                                >

                                                <small class="text-muted">
                                                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                                                </small>
                                            </div>

                                            <!-- MENAMPILKAN FOTO LAMA -->
                                            <?php if (!empty($data['foto'])) { ?>

                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Foto Saat Ini
                                                    </label>
                                                    <br>

                                                    <img
                                                        src="../assets/img2/<?= rawurlencode($data['foto']) ?>"
                                                        width="160"
                                                        height="120"
                                                        class="rounded border"
                                                        style="object-fit: cover;"
                                                        alt="Foto hewan"
                                                    >
                                                </div>

                                            <?php } ?>

                                            <!-- TOMBOL SIMPAN DAN KEMBALI -->
                                            <div class="mt-4">

                                                <button
                                                    type="submit"
                                                    name="csimpan"
                                                    class="btn btn-success"
                                                >
                                                    <i class="bi bi-save me-1"></i>
                                                    Simpan
                                                </button>

                                                <a
                                                    href="./?page=hewan"
                                                    class="btn btn-secondary"
                                                >
                                                    <i class="bi bi-arrow-left me-1"></i>
                                                    Kembali
                                                </a>

                                            </div>

                                        </form>

                                    </div>
                                </div>

                            <?php } else { ?>

                                <!-- FORM PENCARIAN DAN TOMBOL TAMBAH -->
                                <div class="row mb-3">

                                    <div class="col-md-6 mb-2">
                                        <a
                                            href="./?page=hewan&aksi=tambah"
                                            class="btn btn-success"
                                        >
                                            <i class="bi bi-plus-circle me-1"></i>
                                            Tambah Hewan
                                        </a>
                                    </div>

                                    <div class="col-md-6">
                                        <form method="POST" action="./?page=hewan">
                                            <div class="input-group">

                                                <input
                                                    type="text"
                                                    name="tcari"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($tcari) ?>"
                                                    placeholder="Cari nama hewan..."
                                                >

                                                <button
                                                    type="submit"
                                                    name="ccari"
                                                    class="btn btn-primary"
                                                >
                                                    <i class="bi bi-search me-1"></i>
                                                    Cari
                                                </button>

                                            </div>
                                        </form>
                                    </div>

                                </div>

                                <!-- TABEL DAFTAR HEWAN -->
                                <div class="table-responsive">

                                    <table class="table table-bordered table-striped table-hover align-middle">

                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center" width="50">No</th>
                                                <th class="text-center" width="100">Foto</th>
                                                <th>Nama Hewan</th>
                                                <th>Kategori</th>
                                                <th>Jenis Kelamin</th>
                                                <th>Lokasi</th>
                                                <th>Ketersediaan</th>
                                                <th class="text-center" width="150">Opsi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php
                                            // Menyiapkan nomor urut data.
                                            $n = 0;

                                            // Menampilkan data hewan satu per satu.
                                            foreach (($daftar_hewan ?? []) as $h) {

                                                $n++;
                                            ?>

                                                <tr>

                                                    <td class="text-center">
                                                        <?= $n ?>
                                                    </td>

                                                    <!-- FOTO HEWAN -->
                                                    <td class="text-center">

                                                        <?php if (!empty($h['foto'])) { ?>

                                                            <img
                                                                src="../assets/img2/<?= rawurlencode($h['foto']) ?>"
                                                                width="65"
                                                                height="55"
                                                                class="rounded"
                                                                style="object-fit: cover;"
                                                                alt="Foto hewan"
                                                            >

                                                        <?php } else { ?>

                                                            <span class="text-muted small">
                                                                Tidak ada foto
                                                            </span>

                                                        <?php } ?>

                                                    </td>

                                                    <!-- NAMA HEWAN -->
                                                    <td>
                                                        <?= htmlspecialchars($h['nama_hewan']) ?>
                                                    </td>

                                                    <!-- KATEGORI -->
                                                    <td>
                                                        <?= htmlspecialchars($h['nama_kategori']) ?>
                                                    </td>

                                                    <!-- JENIS KELAMIN -->
                                                    <td>
                                                        <?= htmlspecialchars($h['jenis_kelamin']) ?>
                                                    </td>

                                                    <!-- LOKASI -->
                                                    <td>
                                                        <?= htmlspecialchars($h['lokasi']) ?>
                                                    </td>

                                                    <!-- KETERSEDIAAN -->
                                                    <td class="text-center">

                                                        <?php if ($h['ketersediaan'] == 'tersedia') { ?>

                                                            <span class="badge bg-success">
                                                                Tersedia
                                                            </span>

                                                        <?php } elseif ($h['ketersediaan'] == 'diproses') { ?>

                                                            <span class="badge bg-warning text-dark">
                                                                Diproses
                                                            </span>

                                                        <?php } else { ?>

                                                            <span class="badge bg-secondary">
                                                                Sudah Diadopsi
                                                            </span>

                                                        <?php } ?>

                                                    </td>

                                                    <!-- TOMBOL EDIT DAN HAPUS -->
                                                    <td class="text-center">

                                                        <a
                                                            href="./?page=hewan&id=<?= urlencode($h['id']) ?>"
                                                            class="btn btn-warning btn-sm"
                                                            title="Edit data"
                                                        >
                                                            <i class="bi bi-pencil-square"></i>
                                                            Edit
                                                        </a>

                                                        <a
                                                            href="javascript:konfirmasi(<?= (int) $h['id'] ?>)"
                                                            class="btn btn-danger btn-sm"
                                                            title="Hapus data"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                            Hapus
                                                        </a>

                                                    </td>

                                                </tr>

                                            <?php } ?>

                                            <!-- PESAN JIKA DATA KOSONG -->
                                            <?php if ($n == 0) { ?>

                                                <tr>
                                                    <td colspan="8" class="text-center text-muted py-4">
                                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                                        Tidak ditemukan data hewan.
                                                    </td>
                                                </tr>

                                            <?php } ?>

                                        </tbody>

                                    </table>

                                </div>

                                <!-- JUMLAH DATA -->
                                <div class="text-muted small mt-2">

                                    <?php if (!empty($tcari)) { ?>

                                        Ditemukan <?= $n ?> data berdasarkan kata kunci
                                        "<strong><?= htmlspecialchars($tcari) ?></strong>".

                                    <?php } else { ?>

                                        Ditampilkan <?= $n ?> data hewan.

                                    <?php } ?>

                                </div>

                            <?php } ?>

                        </div>

                        <!-- BAGIAN BAWAH CARD -->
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