<?php
// MENGAMBIL DATA PENGGUNA
$id_user = $_SESSION['id']; // Mengambil ID pengguna yang sedang login.
$nama = $_SESSION['nama']; // Mengambil nama pengguna yang sedang login.

// MEMILIH PERIODE
$periode = $_GET['periode'] ?? 'hari'; // Mengambil periode dari URL, jika kosong gunakan hari.

if (!in_array($periode, ['hari', 'minggu', 'bulan', 'tahun'])) {
    $periode = 'hari'; // Mengembalikan periode ke hari jika pilihan tidak valid.
}

// MENENTUKAN FILTER TANGGAL
switch ($periode) {

    case 'hari':
        $filterPengajuan = "DATE(tanggal_pengajuan) = CURDATE()";
        $filterTitip = "DATE(tanggal_daftar) = CURDATE()";
        $namaPeriode = "Hari Ini";
        break;

    case 'minggu':
        $filterPengajuan = "tanggal_pengajuan >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND tanggal_pengajuan < DATE_ADD(CURDATE(), INTERVAL 1 DAY)";
        $filterTitip = "tanggal_daftar >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND tanggal_daftar < DATE_ADD(CURDATE(), INTERVAL 1 DAY)";
        $namaPeriode = "7 Hari Terakhir";
        break;

    case 'bulan':
        $filterPengajuan = "MONTH(tanggal_pengajuan) = MONTH(CURDATE()) AND YEAR(tanggal_pengajuan) = YEAR(CURDATE())";
        $filterTitip = "MONTH(tanggal_daftar) = MONTH(CURDATE()) AND YEAR(tanggal_daftar) = YEAR(CURDATE())";
        $namaPeriode = "Bulan Ini";
        break;

    case 'tahun':
        $filterPengajuan = "YEAR(tanggal_pengajuan) = YEAR(CURDATE())";
        $filterTitip = "YEAR(tanggal_daftar) = YEAR(CURDATE())";
        $namaPeriode = "Tahun Ini";
        break;
}

// MENGHITUNG PENGAJUAN ADOPSI BERDASARKAN PERIODE
$data_pengajuan_periode = $db->sql("
    SELECT COUNT(*) AS total
    FROM pengajuan_adopsi
    WHERE user_id = ?
    AND $filterPengajuan
", [$id_user]);

// MENGHITUNG PENDAFTARAN HEWAN BERDASARKAN PERIODE
$data_pendaftaran_periode = $db->sql("
    SELECT COUNT(*) AS total
    FROM pendaftaran_hewan
    WHERE user_id = ?
    AND $filterTitip
", [$id_user]);

// MENGAMBIL HASIL PERHITUNGAN
$pengajuan_periode = $data_pengajuan_periode[0]['total'] ?? 0;
$pendaftaran_periode = $data_pendaftaran_periode[0]['total'] ?? 0;

// MENGHITUNG PENGAJUAN YANG DITERIMA BERDASARKAN PERIODE
$data_diterima_periode = $db->sql("
    SELECT COUNT(*) AS total
    FROM pengajuan_adopsi
    WHERE user_id = ?
    AND status = 'diterima'
    AND $filterPengajuan
", [$id_user]);

$diterima_periode = $data_diterima_periode[0]['total'] ?? 0;

// MENGHITUNG TOTAL AKTIVITAS PENGGUNA
$total_aktivitas_periode = $pengajuan_periode + $pendaftaran_periode;

// MENGHITUNG JUMLAH HEWAN YANG TERSEDIA
$jumlah_hewan = $db->countWhere("hewan", [
    "status" => "disetujui",
    "ketersediaan" => "tersedia"
]);

// MENGHITUNG TOTAL PENGAJUAN ADOPSI PENGGUNA
$jumlah_pengajuan = $db->countWhere("pengajuan_adopsi", [
    "user_id" => $id_user
]);

// MENGHITUNG TOTAL PENDAFTARAN HEWAN PENGGUNA
$jumlah_pendaftaran = $db->countWhere("pendaftaran_hewan", [
    "user_id" => $id_user
]);

// MENGHITUNG TOTAL PENGAJUAN YANG DITERIMA PENGGUNA
$jumlah_diterima = $db->countWhere("pengajuan_adopsi", [
    "user_id" => $id_user,
    "status" => "diterima"
]);

// MENGAMBIL LIMA PENGAJUAN ADOPSI TERBARU
$data_pengajuan = $db->sql("
    SELECT
        pengajuan_adopsi.*,
        hewan.nama_hewan
    FROM pengajuan_adopsi
    INNER JOIN hewan
        ON pengajuan_adopsi.hewan_id = hewan.id
    WHERE pengajuan_adopsi.user_id = ?
    ORDER BY pengajuan_adopsi.id DESC
    LIMIT 5
", [$id_user]);

// MENGHITUNG JUMLAH HEWAN BERDASARKAN PERIODE
$data_hewan_periode = $db->sql("
    SELECT
        SUM(DATE(tanggal_dibuat) = CURDATE()) AS hari,
        SUM(DATE(tanggal_dibuat) BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND CURDATE()) AS minggu,
        SUM(YEAR(tanggal_dibuat) = YEAR(CURDATE()) AND MONTH(tanggal_dibuat) = MONTH(CURDATE())) AS bulan,
        SUM(YEAR(tanggal_dibuat) = YEAR(CURDATE())) AS tahun
    FROM hewan
    WHERE status = 'disetujui'
");

$hewan_periode = $data_hewan_periode[0] ?? []; // Menyimpan hasil statistik hewan.
?>

<!-- HEADER HALAMAN -->
<div class="app-content-header">
    <div class="container-fluid">

        <h3 class="mb-1">
            Dashboard
        </h3>

        <p class="text-secondary mb-0">
            Selamat datang, <?= htmlspecialchars($nama) ?>!
            Senang melihatmu di TemanBulu.
        </p>

    </div>
</div>

<!-- KONTEN DASHBOARD -->
<div class="app-content">
    <div class="container-fluid">

        <!-- KARTU SAMBUTAN -->
        <div class="card mb-4">
            <div class="card-body p-4">

                <div class="row align-items-center">

                    <div class="col-md-8">

                        <h3 class="fw-bold">
                            Yuk, Temukan Sahabat Barumu!
                        </h3>

                        <p class="text-secondary">
                            Ada banyak hewan yang sedang menunggu rumah
                            dan keluarga baru. Temukan teman berbulu
                            yang cocok untukmu melalui TemanBulu.
                        </p>

                        <a href="./?page=katalog" class="btn btn-primary">
                            <i class="bi bi-heart-fill me-1"></i>
                            Lihat Katalog Hewan
                        </a>

                    </div>

                    <div class="col-md-4 text-center">

                        <i class="bi bi-heart-fill"
                           style="font-size: 100px; color: #d98fa5;">
                        </i>

                    </div>

                </div>

            </div>
        </div>

        <!-- STATISTIK TOTAL -->
        <div class="row">

            <!-- KARTU HEWAN TERSEDIA -->
            <div class="col-lg-3 col-md-6">

                <div class="small-box text-bg-success">

                    <div class="inner">
                        <h3><?= (int) $jumlah_hewan ?></h3>
                        <p>Hewan Tersedia</p>
                    </div>

                    <i class="small-box-icon bi bi-heart"></i>

                    <a href="./?page=katalog" class="small-box-footer">
                        Lihat Katalog
                        <i class="bi bi-arrow-right-circle"></i>
                    </a>

                </div>

            </div>

            <!-- KARTU PENGAJUAN ADOPSI -->
            <div class="col-lg-3 col-md-6">

                <div class="small-box text-bg-warning">

                    <div class="inner">
                        <h3><?= (int) $jumlah_pengajuan ?></h3>
                        <p>Pengajuan Adopsi Saya</p>
                    </div>

                    <i class="small-box-icon bi bi-file-earmark-heart"></i>

                    <a href="./?page=riwayat" class="small-box-footer">
                        Lihat Pengajuan
                        <i class="bi bi-arrow-right-circle"></i>
                    </a>

                </div>

            </div>

            <!-- KARTU PENGAJUAN DITERIMA -->
            <div class="col-lg-3 col-md-6">

                <div class="small-box text-bg-info">

                    <div class="inner">
                        <h3><?= (int) $jumlah_diterima ?></h3>
                        <p>Adopsi Diterima</p>
                    </div>

                    <i class="small-box-icon bi bi-check-circle"></i>

                    <a href="./?page=riwayat" class="small-box-footer">
                        Lihat Riwayat
                        <i class="bi bi-arrow-right-circle"></i>
                    </a>

                </div>

            </div>

            <!-- KARTU PENDAFTARAN HEWAN -->
            <div class="col-lg-3 col-md-6">

                <div class="small-box text-bg-danger">

                    <div class="inner">
                        <h3><?= (int) $jumlah_pendaftaran ?></h3>
                        <p>Hewan yang Saya Daftarkan</p>
                    </div>

                    <i class="small-box-icon bi bi-plus-circle"></i>

                    <a href="./?page=riwayat" class="small-box-footer">
                        Lihat Riwayat
                        <i class="bi bi-arrow-right-circle"></i>
                    </a>

                </div>

            </div>

        </div>

        <!-- DATA HEWAN PER PERIODE -->
        <div class="card mt-3 mb-3">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-heart-fill me-2"></i>
                    Data Hewan per Periode
                </h3>

            </div>

            <div class="card-body">

                <div class="row">

                    <?php
                    // MENYIAPKAN DATA EMPAT KARTU PERIODE
                    $kartuHewan = [
                        ['hari', 'Hari Ini', 'primary', 'bi-calendar-day'],
                        ['minggu', '7 Hari Terakhir', 'success', 'bi-calendar-week'],
                        ['bulan', 'Bulan Ini', 'warning', 'bi-calendar-month'],
                        ['tahun', 'Tahun Ini', 'info', 'bi-calendar3']
                    ];

                    // MENGULANG DATA UNTUK MEMBUAT KARTU STATISTIK
                    foreach ($kartuHewan as [$kunci, $label, $warna, $ikon]) {
                    ?>

                        <div class="col-lg-3 col-md-6">

                            <div class="small-box text-bg-<?= $warna ?>">

                                <div class="inner">

                                    <h3>
                                        <?= (int) ($hewan_periode[$kunci] ?? 0) ?>
                                    </h3>

                                    <p>
                                        Hewan <?= $label ?>
                                    </p>

                                </div>

                                <i class="small-box-icon bi <?= $ikon ?>"></i>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            </div>

        </div>

        <!-- AKTIVITAS PENGGUNA BERDASARKAN PERIODE -->
        <div class="card mb-3">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-calendar-check me-2"></i>
                    Aktivitas Saya - <?= htmlspecialchars($namaPeriode) ?>
                </h3>

                <div class="card-tools">

                    <form method="GET" action="" class="d-flex">

                        <input type="hidden" name="page" value="dashboard">

                        <select name="periode"
                                class="form-select form-select-sm"
                                onchange="this.form.submit()">

                            <option value="hari" <?= $periode == 'hari' ? 'selected' : '' ?>>
                                Hari Ini
                            </option>

                            <option value="minggu" <?= $periode == 'minggu' ? 'selected' : '' ?>>
                                7 Hari Terakhir
                            </option>

                            <option value="bulan" <?= $periode == 'bulan' ? 'selected' : '' ?>>
                                Bulan Ini
                            </option>

                            <option value="tahun" <?= $periode == 'tahun' ? 'selected' : '' ?>>
                                Tahun Ini
                            </option>

                        </select>

                    </form>

                </div>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4">

                        <div class="info-box">

                            <span class="info-box-icon text-bg-primary">
                                <i class="bi bi-heart"></i>
                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">
                                    Pengajuan Adopsi
                                </span>

                                <span class="info-box-number">
                                    <?= (int) $pengajuan_periode ?>
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="info-box">

                            <span class="info-box-icon text-bg-success">
                                <i class="bi bi-check-circle"></i>
                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">
                                    Pengajuan Diterima
                                </span>

                                <span class="info-box-number">
                                    <?= (int) $diterima_periode ?>
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="info-box">

                            <span class="info-box-icon text-bg-warning">
                                <i class="bi bi-plus-circle"></i>
                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">
                                    Pendaftaran Hewan
                                </span>

                                <span class="info-box-number">
                                    <?= (int) $pendaftaran_periode ?>
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="text-secondary">
                    Total aktivitas pada periode ini:
                    <strong><?= (int) $total_aktivitas_periode ?> aktivitas</strong>
                </div>

            </div>

        </div>

        <!-- PENGAJUAN ADOPSI TERBARU -->
        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="bi bi-clock-history me-2"></i>
                    Pengajuan Adopsi Terbaru
                </h3>

                <div class="card-tools">

                    <a href="./?page=riwayat" class="btn btn-primary btn-sm">
                        Lihat Semua
                    </a>

                </div>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle">

                        <thead>

                            <tr>
                                <th width="60">No</th>
                                <th>Nama Hewan</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (!empty($data_pengajuan)) { ?>

                                <?php $no = 1; ?>

                                <?php foreach ($data_pengajuan as $p) { ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($p['nama_hewan']) ?>
                                        </td>

                                        <td>
                                            <?= date('d-m-Y', strtotime($p['tanggal_pengajuan'])) ?>
                                        </td>

                                        <td>

                                            <?php if ($p['status'] == 'menunggu') { ?>

                                                <span class="badge text-bg-warning">
                                                    Menunggu
                                                </span>

                                            <?php } elseif ($p['status'] == 'diterima') { ?>

                                                <span class="badge text-bg-success">
                                                    Diterima
                                                </span>

                                            <?php } else { ?>

                                                <span class="badge text-bg-danger">
                                                    Ditolak
                                                </span>

                                            <?php } ?>

                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>

                                    <td colspan="4" class="text-center p-4">

                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                        Kamu belum memiliki pengajuan adopsi.

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- INFORMASI TENTANG TEMANBULU -->
        <div class="card mt-4">

            <div class="card-body">

                <h5 class="fw-bold">

                    <i class="bi bi-info-circle me-2"></i>

                    Tentang TemanBulu

                </h5>

                <p class="text-secondary mb-0">

                    TemanBulu merupakan platform informasi adopsi hewan
                    yang membantu mempertemukan hewan terlantar dengan
                    orang-orang yang ingin memberikan rumah dan kasih
                    sayang kepada mereka.

                </p>

            </div>

        </div>

    </div>
</div>