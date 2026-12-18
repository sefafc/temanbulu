<?php // mulai kode PHP

$id = isset($_GET['id']) ? $_GET['id'] : ''; // ambil id hewan dari URL, kalau tidak ada dikosongkan

if ($id == '' || !ctype_digit((string) $id) || (int) $id < 1) { // kalau id kosong atau bukan angka yang valid

    // tampilkan popup peringatan, lalu balik ke katalog
    echo "<script>
        alert('ID hewan tidak valid!');
        window.location='./?page=katalog';
    </script>";

    exit; // hentikan program

} // selesai cek id

$pesan = ""; // tempat pesan peringatan, awalnya kosong

$user_id = $_SESSION['id']; // ambil id user yang sedang login


/* =====================================
   MENGAMBIL DATA HEWAN
===================================== */

// cari hewannya berdasarkan id, sudah disetujui, masih tersedia, ambil 1 saja
$data = $db->sql("
    SELECT
        hewan.*,
        kategori.nama_kategori
    FROM hewan
    INNER JOIN kategori
        ON hewan.kategori_id = kategori.id
    WHERE hewan.id = ?
    AND hewan.status = 'disetujui'
    AND hewan.ketersediaan = 'tersedia'
    LIMIT 1
", [(int) $id]);

if (empty($data)) { // kalau hewannya tidak ketemu atau sudah tidak tersedia

    // tampilkan popup peringatan, lalu balik ke katalog
    echo "<script>
        alert('Hewan tidak ditemukan atau sudah tidak tersedia!');
        window.location='./?page=katalog';
    </script>";

    exit; // hentikan program

} else { // kalau hewannya ketemu

    $h = $data[0]; // ambil data hewan yang pertama


    /* =====================================
       PROSES PENGAJUAN ADOPSI
    ===================================== */

    if (isset($_POST['simpan'])) { // kalau tombol kirim sudah diklik

        $alasan = trim($_POST['alasan'] ?? ''); // ambil alasan yang diketik
        $alamat = trim($_POST['alamat'] ?? ''); // ambil alamat
        $no_hp = trim($_POST['no_hp'] ?? ''); // ambil nomor HP

        if (empty($alasan) || empty($alamat) || empty($no_hp)) { // kalau ada salah satu yang kosong

            $pesan = "Semua kolom wajib diisi!"; // isi pesan peringatan

        } else { // kalau semua sudah diisi

            // cek apakah user ini sudah punya pengajuan untuk hewan ini yang menunggu atau diterima
            $cek = $db->sql("
                SELECT *
                FROM pengajuan_adopsi
                WHERE user_id = ?
                AND hewan_id = ?
                AND status IN ('menunggu', 'diterima')
            ", [$user_id, (int) $id]);

            if (!empty($cek)) { // kalau pengajuan yang sama sudah ada

                $pesan = "Kamu sudah pernah mengajukan adopsi hewan ini!"; // isi pesan peringatan

            } else { // kalau belum pernah mengajukan

                // simpan data ke tabel pengajuan_adopsi
                $berhasil = $db->insert("pengajuan_adopsi", [

                    "user_id" => $user_id, // siapa yang mengajukan
                    "hewan_id" => $h['id'], // hewan yang mau diadopsi
                    "alasan" => $alasan, // alasannya
                    "alamat" => $alamat, // alamatnya
                    "no_hp" => $no_hp, // nomor HP-nya
                    "status" => "menunggu" // status awal: menunggu persetujuan

                ]); // selesai menyimpan

                if ($berhasil) { // kalau data berhasil disimpan

                    // tampilkan popup berhasil, lalu pindah ke halaman riwayat
                    echo "<script>
                        alert('Pengajuan adopsi berhasil dikirim!');
                        window.location='./?page=riwayat';
                    </script>";

                    exit; // hentikan program

                } else { // kalau data gagal disimpan

                    $pesan = "Pengajuan adopsi gagal dikirim. Silakan coba kembali."; // tampilkan pesan gagal

                } // selesai cek penyimpanan

            } // selesai cek pengajuan ganda

        } // selesai cek isian kosong

    } // selesai proses tombol kirim

    ?>

    <!-- BAGIAN JUDUL HALAMAN -->
    <div class="app-content-header">

        <div class="container-fluid">

            <h3 class="mb-1">Form Pengajuan Adopsi</h3>

            <p class="text-secondary mb-0">
                Lengkapi formulir untuk mengajukan adopsi.
            </p>

        </div>

    </div>


    <!-- BAGIAN ISI HALAMAN -->
    <div class="app-content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-8">

                    <div class="card">

                        <!-- KEPALA KARTU -->
                        <div class="card-header">

                            <h5 class="card-title mb-0">
                                Data Pengajuan
                            </h5>

                        </div>


                        <!-- ISI KARTU -->
                        <div class="card-body">

                            <!-- MENAMPILKAN PESAN PERINGATAN -->
                            <?php if ($pesan != "") { ?>

                                <div class="alert alert-warning">
                                    <?= htmlspecialchars($pesan) ?>
                                </div>

                            <?php } ?>


                            <!-- INFORMASI HEWAN YANG DIPILIH -->
                            <div class="alert alert-light border">

                                <strong>
                                    Hewan yang akan diadopsi:
                                </strong>

                                <h5 class="mt-2 mb-1">
                                    <?= htmlspecialchars($h['nama_hewan']) ?>
                                </h5>

                                <small class="text-secondary">
                                    <?= htmlspecialchars($h['nama_kategori']) ?>
                                </small>

                            </div>


                            <!-- FORMULIR PENGAJUAN -->
                            <form method="POST">

                                <!-- ALASAN MENGADOPSI -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Alasan Ingin Mengadopsi
                                    </label>

                                    <textarea
                                        name="alasan"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Ceritakan alasan kamu ingin mengadopsi hewan ini..."
                                        required
                                    ><?= htmlspecialchars($_POST['alasan'] ?? '') ?></textarea>

                                </div>


                                <!-- ALAMAT TEMPAT TINGGAL -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Alamat Tempat Tinggal
                                    </label>

                                    <textarea
                                        name="alamat"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Masukkan alamat lengkap..."
                                        required
                                    ><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>

                                </div>


                                <!-- NOMOR HP -->
                                <div class="mb-3">

                                    <label class="form-label">
                                        Nomor HP / WhatsApp
                                    </label>

                                    <input
                                        type="text"
                                        name="no_hp"
                                        class="form-control"
                                        placeholder="Contoh: 08xxxxxxxxxx"
                                        value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                                        required
                                    >

                                </div>


                                <!-- TOMBOL KIRIM -->
                                <button
                                    type="submit"
                                    name="simpan"
                                    value="1"
                                    class="btn btn-primary"
                                >

                                    <i class="bi bi-send me-1"></i>
                                    Kirim Pengajuan

                                </button>


                                <!-- TOMBOL BATAL -->
                                <a
                                    href="./?page=hewan&id=<?= (int) $h['id'] ?>"
                                    class="btn btn-outline-secondary"
                                >
                                    Batal
                                </a>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php

} // selesai bagian hewan ditemukan

?>