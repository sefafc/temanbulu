<?php // mulai kode PHP

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'detail'; // ambil aksi dari URL, kalau tidak ada dianggap detail
$id = isset($_GET['id']) ? $_GET['id'] : ''; // ambil ID hewan dari URL
$user_id = $_SESSION['id']; // ambil ID pengguna yang sedang login

$pesan = ""; // tempat menyimpan pesan error
$kategori = []; // tempat menyimpan daftar kategori

/* =====================================
   FORM TITIP HEWAN
===================================== */

if ($aksi == 'titip') { // kalau pengguna ingin menitipkan hewan

    $kategori = $db->show("kategori"); // ambil semua kategori dari database

    if (isset($_POST['simpan'])) { // kalau tombol kirim diklik

        // MENGAMBIL DATA DARI FORMULIR
        $kategori_id = $_POST['kategori_id']; // ambil kategori hewan
        $nama_hewan = trim($_POST['nama_hewan']); // ambil nama hewan
        $jenis_kelamin = $_POST['jenis_kelamin']; // ambil jenis kelamin
        $umur = trim($_POST['umur']); // ambil umur
        $kondisi = trim($_POST['kondisi']); // ambil kondisi hewan
        $lokasi = trim($_POST['lokasi']); // ambil lokasi
        $deskripsi = trim($_POST['deskripsi']); // ambil deskripsi

        $foto = ""; // nama foto awalnya kosong

        // MEMERIKSA DATA FORMULIR
        if (
            empty($kategori_id) ||
            empty($nama_hewan) ||
            empty($jenis_kelamin) ||
            empty($lokasi)
        ) {
            $pesan = "Mohon lengkapi semua data yang wajib diisi!";
        }

        // MEMERIKSA FOTO YANG DIUNGGAH
        if (
            $pesan == "" &&
            isset($_FILES['foto']) &&
            $_FILES['foto']['error'] != UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['foto']['error'] != UPLOAD_ERR_OK) { // kalau proses upload gagal

                $pesan = "Terjadi kesalahan saat mengunggah foto!";

            } else {

                $nama_file = $_FILES['foto']['name']; // nama asli file
                $tmp_file = $_FILES['foto']['tmp_name']; // lokasi sementara file
                $ukuran = $_FILES['foto']['size']; // ukuran file

                $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION)); // mengambil ekstensi file

                $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp']; // format gambar yang diperbolehkan

                // MEMERIKSA FORMAT DAN UKURAN FOTO
                if (!in_array($ekstensi, $ekstensi_diizinkan)) {

                    $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP!";

                } elseif ($ukuran > 2000000) {

                    $pesan = "Ukuran foto maksimal 2 MB!";

                } elseif (getimagesize($tmp_file) === false) {

                    $pesan = "File yang diunggah harus berupa gambar!";

                } else {

                    // MENYIAPKAN NAMA DAN LOKASI PENYIMPANAN FOTO
                    $foto = time() . "_" . basename($nama_file);

                    $folder_foto = "../assets/img2/"; // folder penyimpanan foto

                    // MEMINDAHKAN FOTO KE FOLDER ASSETS
                    if (!move_uploaded_file($tmp_file, $folder_foto . $foto)) {

                        $pesan = "Foto gagal diunggah!";
                        $foto = "";

                    }
                }
            }
        }

        // MENYIMPAN DATA JIKA TIDAK ADA ERROR
        if ($pesan == "") {

            $berhasil = $db->insert("pendaftaran_hewan", [

                "user_id" => $user_id, // ID pengguna yang mendaftarkan
                "kategori_id" => $kategori_id, // kategori hewan
                "nama_hewan" => $nama_hewan, // nama hewan
                "jenis_kelamin" => $jenis_kelamin, // jenis kelamin
                "umur" => $umur, // umur hewan
                "kondisi" => $kondisi, // kondisi hewan
                "lokasi" => $lokasi, // lokasi hewan
                "deskripsi" => $deskripsi, // deskripsi hewan
                "foto" => $foto, // nama foto hewan
                "status" => "menunggu" // status awal menunggu persetujuan admin

            ]);

            if ($berhasil) { // kalau data berhasil disimpan

                echo "<script>
                    alert('Pendaftaran penitipan hewan berhasil dikirim!');
                    window.location='./?page=riwayat';
                </script>";

                exit; // menghentikan proses

            } else { // kalau data gagal disimpan

                // HAPUS FOTO JIKA DATA GAGAL DISIMPAN
                if (!empty($foto) && file_exists("../assets/img2/" . $foto)) {
                    unlink("../assets/img2/" . $foto);
                }

                $pesan = "Pendaftaran hewan gagal disimpan! Silakan coba kembali.";
            }
        }
    }

    ?>

    <!-- HEADER HALAMAN -->
    <div class="app-content-header">

        <div class="container-fluid">

            <h3>Titip Adopsi</h3>

            <p class="text-secondary">
                Daftarkan hewan agar mendapatkan rumah baru.
            </p>

        </div>

    </div>

    <!-- KONTEN HALAMAN -->
    <div class="app-content">

        <div class="container-fluid">

            <div class="card">

                <div class="card-header">

                    <h5 class="mb-0">
                        Formulir Titip Hewan
                    </h5>

                </div>

                <div class="card-body">

                    <!-- MENAMPILKAN PESAN ERROR -->
                    <?php if ($pesan != "") { ?>

                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesan) ?>
                        </div>

                    <?php } ?>

                    <!-- FORMULIR TITIP HEWAN -->
                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">

                            <label class="form-label">
                                Kategori Hewan
                            </label>

                            <select name="kategori_id" class="form-select" required>

                                <option value="">
                                    Pilih Kategori
                                </option>

                                <?php foreach ($kategori as $k) { ?>

                                    <option
                                        value="<?= $k['id'] ?>"
                                        <?= (isset($_POST['kategori_id']) && $_POST['kategori_id'] == $k['id']) ? 'selected' : '' ?>
                                    >

                                        <?= htmlspecialchars($k['nama_kategori']) ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Hewan
                            </label>

                            <input
                                type="text"
                                name="nama_hewan"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST['nama_hewan'] ?? '') ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Jenis Kelamin
                            </label>

                            <select name="jenis_kelamin" class="form-select" required>

                                <option value="">
                                    Pilih Jenis Kelamin
                                </option>

                                <option
                                    value="Jantan"
                                    <?= (($_POST['jenis_kelamin'] ?? '') == 'Jantan') ? 'selected' : '' ?>
                                >
                                    Jantan
                                </option>

                                <option
                                    value="Betina"
                                    <?= (($_POST['jenis_kelamin'] ?? '') == 'Betina') ? 'selected' : '' ?>
                                >
                                    Betina
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Umur
                            </label>

                            <input
                                type="text"
                                name="umur"
                                class="form-control"
                                placeholder="Contoh: 2 bulan"
                                value="<?= htmlspecialchars($_POST['umur'] ?? '') ?>"
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Kondisi Hewan
                            </label>

                            <textarea
                                name="kondisi"
                                class="form-control"
                                rows="3"
                            ><?= htmlspecialchars($_POST['kondisi'] ?? '') ?></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Lokasi
                            </label>

                            <input
                                type="text"
                                name="lokasi"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Deskripsi
                            </label>

                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="4"
                            ><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>

                        </div>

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

                            <small class="text-secondary">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>

                        </div>

                        <button
                            type="submit"
                            name="simpan"
                            value="1"
                            class="btn btn-primary"
                        >

                            <i class="bi bi-send me-1"></i>
                            Kirim Pendaftaran

                        </button>

                        <a href="./?page=dashboard" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <?php

}

/* =====================================
   DETAIL HEWAN
===================================== */

else { // kalau bukan titip, tampilkan detail hewan

    // MEMERIKSA ID HEWAN
    if (!ctype_digit((string) $id) || (int) $id < 1) {

        $hewan = [];

    } else {

        // MENGAMBIL DETAIL HEWAN BESERTA KATEGORINYA
        $hewan = $db->sql("
            SELECT
                hewan.*,
                kategori.nama_kategori
            FROM hewan
            INNER JOIN kategori
                ON hewan.kategori_id = kategori.id
            WHERE hewan.id = ?
            AND hewan.status = 'disetujui'
        ", [(int) $id]);

    }

    // MEMERIKSA APAKAH DATA HEWAN DITEMUKAN
    if (empty($hewan)) {

        ?>

        <div class="app-content">

            <div class="container-fluid">

                <div class="alert alert-warning mt-3">

                    Data hewan tidak ditemukan!

                    <a href="./?page=katalog">
                        Kembali ke katalog
                    </a>

                </div>

            </div>

        </div>

        <?php

    } else {

        $h = $hewan[0]; // mengambil data hewan pertama

        ?>

        <!-- HEADER HALAMAN -->
        <div class="app-content-header">

            <div class="container-fluid">

                <h3>Detail Hewan</h3>

                <p class="text-secondary">
                    Informasi lengkap hewan yang tersedia untuk diadopsi.
                </p>

            </div>

        </div>

        <!-- KONTEN DETAIL HEWAN -->
        <div class="app-content">

            <div class="container-fluid">

                <div class="card">

                    <div class="card-body">

                        <div class="row">

                            <!-- FOTO HEWAN -->
                            <div class="col-md-5 mb-3">

                                <?php if (!empty($h['foto'])) { ?>

                                    <img
                                        src="../assets/img2/<?= htmlspecialchars($h['foto']) ?>"
                                        class="img-fluid rounded"
                                        style="width:100%; max-height:400px; object-fit:cover;"
                                        alt="<?= htmlspecialchars($h['nama_hewan']) ?>"
                                    >

                                <?php } else { ?>

                                    <div
                                        class="bg-body-secondary rounded d-flex align-items-center justify-content-center"
                                        style="height:300px;"
                                    >

                                        <i class="bi bi-image fs-1 text-secondary"></i>

                                    </div>

                                <?php } ?>

                            </div>

                            <!-- INFORMASI HEWAN -->
                            <div class="col-md-7">

                                <h3>
                                    <?= htmlspecialchars($h['nama_hewan']) ?>
                                </h3>

                                <!-- STATUS KETERSEDIAAN -->
                                <?php if ($h['ketersediaan'] == 'tersedia') { ?>

                                    <span class="badge text-bg-success mb-3">
                                        Tersedia
                                    </span>

                                <?php } elseif ($h['ketersediaan'] == 'diproses') { ?>

                                    <span class="badge text-bg-warning mb-3">
                                        Sedang Diproses
                                    </span>

                                <?php } else { ?>

                                    <span class="badge text-bg-secondary mb-3">
                                        Sudah Diadopsi
                                    </span>

                                <?php } ?>

                                <!-- TABEL INFORMASI -->
                                <table class="table">

                                    <tr>

                                        <th width="150">
                                            Kategori
                                        </th>

                                        <td>
                                            <?= htmlspecialchars($h['nama_kategori']) ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Jenis Kelamin
                                        </th>

                                        <td>
                                            <?= htmlspecialchars($h['jenis_kelamin']) ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Umur
                                        </th>

                                        <td>
                                            <?= htmlspecialchars($h['umur']) ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Lokasi
                                        </th>

                                        <td>
                                            <?= htmlspecialchars($h['lokasi']) ?>
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Kondisi
                                        </th>

                                        <td>
                                            <?= nl2br(htmlspecialchars($h['kondisi'])) ?>
                                        </td>

                                    </tr>

                                </table>

                                <!-- DESKRIPSI HEWAN -->
                                <h5>
                                    Deskripsi
                                </h5>

                                <p>
                                    <?= nl2br(htmlspecialchars($h['deskripsi'])) ?>
                                </p>

                                <!-- TOMBOL AJUKAN ADOPSI -->
                                <?php if ($h['ketersediaan'] == 'tersedia') { ?>

                                    <a
                                        href="./?page=pengajuan&id=<?= (int) $h['id'] ?>"
                                        class="btn btn-primary"
                                    >

                                        <i class="bi bi-heart-fill me-1"></i>
                                        Ajukan Adopsi

                                    </a>

                                <?php } else { ?>

                                    <button class="btn btn-secondary" disabled>
                                        Tidak Tersedia
                                    </button>

                                <?php } ?>

                                <!-- TOMBOL KEMBALI -->
                                <a
                                    href="./?page=katalog"
                                    class="btn btn-outline-secondary"
                                >
                                    Kembali ke Katalog
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <?php

    }

}

?>