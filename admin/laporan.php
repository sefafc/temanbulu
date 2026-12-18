<?php

// MENGHITUNG TOTAL DATA HEWAN

// Menghitung seluruh data hewan.
$total_hewan = $db->countWhere("hewan", []);

// Menghitung hewan yang sudah disetujui dan masih tersedia.
$total_tersedia = $db->countWhere("hewan", [
    "status" => "disetujui",
    "ketersediaan" => "tersedia"
]);

// Menghitung hewan yang sudah berhasil diadopsi.
$total_diadopsi = $db->countWhere("hewan", [
    "ketersediaan" => "sudah_diadopsi"
]);


// MENGHITUNG TOTAL AKTIVITAS PENGGUNA

// Menghitung seluruh pengajuan adopsi.
$total_pengajuan = $db->countWhere("pengajuan_adopsi", []);

// Menghitung seluruh pendaftaran titip hewan.
$total_titip = $db->countWhere("pendaftaran_hewan", []);


// MENGAMBIL RIWAYAT ADOPSI BERHASIL

// Mengambil data adopsi yang sudah diterima.
$data_adopsi = $db->sql("
    SELECT
        pengajuan_adopsi.id,
        pengajuan_adopsi.tanggal_pengajuan,
        users.nama AS nama_pengguna,
        hewan.nama_hewan
    FROM pengajuan_adopsi
    INNER JOIN users
        ON pengajuan_adopsi.user_id = users.id
    INNER JOIN hewan
        ON pengajuan_adopsi.hewan_id = hewan.id
    WHERE pengajuan_adopsi.status = 'diterima'
    ORDER BY pengajuan_adopsi.tanggal_pengajuan DESC
");

// Menghitung jumlah adopsi yang berhasil.
$total_berhasil = is_array($data_adopsi) ? count($data_adopsi) : 0;

?>

<!-- BAGIAN UTAMA HALAMAN -->
<main class="app-main">

    <!-- HEADER HALAMAN -->
    <div class="app-content-header">
        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Laporan TemanBulu</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">

                        <li class="breadcrumb-item">
                            <a href="./?page=dashboard">Home</a>
                        </li>

                        <li class="breadcrumb-item active">
                            Laporan
                        </li>

                    </ol>
                </div>

            </div>

        </div>
    </div>


    <!-- KONTEN HALAMAN -->
    <div class="app-content">
        <div class="container-fluid">

            <!-- STATISTIK DATA HEWAN -->
            <div class="card card-primary card-outline">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="bi bi-bar-chart-line me-2"></i>
                        Statistik Data Hewan
                    </h3>

                </div>

                <div class="card-body">

                    <div class="row">

                        <!-- TOTAL HEWAN -->
                        <div class="col-md-3 col-sm-6">

                            <div class="card text-bg-primary">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <h3 class="mb-1">
                                                <?= $total_hewan ?>
                                            </h3>

                                            <p class="mb-0">
                                                Total Data Hewan
                                            </p>
                                        </div>

                                        <i class="bi bi-paw fs-1"></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- HEWAN TERSEDIA -->
                        <div class="col-md-3 col-sm-6">

                            <div class="card text-bg-success">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <h3 class="mb-1">
                                                <?= $total_tersedia ?>
                                            </h3>

                                            <p class="mb-0">
                                                Hewan Tersedia
                                            </p>
                                        </div>

                                        <i class="bi bi-heart fs-1"></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- HEWAN SUDAH DIADOPSI -->
                        <div class="col-md-3 col-sm-6">

                            <div class="card text-bg-info">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <h3 class="mb-1">
                                                <?= $total_diadopsi ?>
                                            </h3>

                                            <p class="mb-0">
                                                Hewan Sudah Diadopsi
                                            </p>
                                        </div>

                                        <i class="bi bi-house-heart fs-1"></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- ADOPSI BERHASIL -->
                        <div class="col-md-3 col-sm-6">

                            <div class="card text-bg-secondary">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <h3 class="mb-1">
                                                <?= $total_berhasil ?>
                                            </h3>

                                            <p class="mb-0">
                                                Adopsi Berhasil
                                            </p>
                                        </div>

                                        <i class="bi bi-check-circle fs-1"></i>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- STATISTIK AKTIVITAS PENGGUNA -->
            <div class="card card-primary card-outline">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="bi bi-people me-2"></i>
                        Total Aktivitas Pengguna
                    </h3>

                </div>

                <div class="card-body">

                    <div class="row">

                        <!-- TOTAL PENGAJUAN ADOPSI -->
                        <div class="col-md-6">

                            <div class="card text-bg-warning">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <h3 class="mb-1">
                                                <?= $total_pengajuan ?>
                                            </h3>

                                            <p class="mb-0">
                                                Total Pengajuan Adopsi
                                            </p>
                                        </div>

                                        <i class="bi bi-file-earmark-text fs-1"></i>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- TOTAL PENDAFTARAN TITIP -->
                        <div class="col-md-6">

                            <div class="card text-bg-secondary">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <h3 class="mb-1">
                                                <?= $total_titip ?>
                                            </h3>

                                            <p class="mb-0">
                                                Total Pendaftaran Titip Hewan
                                            </p>
                                        </div>

                                        <i class="bi bi-heart-pulse fs-1"></i>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- RIWAYAT ADOPSI BERHASIL -->
            <div class="card card-primary card-outline">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="bi bi-clock-history me-2"></i>
                        Riwayat Hewan Berhasil Diadopsi
                    </h3>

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

                    </div>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th width="60">No</th>
                                    <th>Nama Hewan</th>
                                    <th>Nama Pengadopsi</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                // Menyiapkan nomor urut tabel.
                                $no = 1;

                                // Memeriksa apakah riwayat adopsi tersedia.
                                if ($total_berhasil > 0) {

                                    // Menampilkan seluruh riwayat adopsi.
                                    foreach ($data_adopsi as $d) {
                                ?>

                                        <tr>

                                            <td>
                                                <?= $no++ ?>
                                            </td>

                                            <td>
                                                <i class="bi bi-paw text-primary me-1"></i>
                                                <?= htmlspecialchars($d['nama_hewan']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_pengguna']) ?>
                                            </td>

                                            <td>
                                                <?= date('d-m-Y', strtotime($d['tanggal_pengajuan'])) ?>
                                            </td>

                                            <td>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    Berhasil Diadopsi
                                                </span>
                                            </td>

                                        </tr>

                                <?php

                                    }

                                } else {

                                ?>

                                    <!-- PESAN JIKA BELUM ADA RIWAYAT -->
                                    <tr>

                                        <td colspan="5" class="text-center text-muted py-4">

                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                            Belum ada hewan yang berhasil diadopsi.

                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- FOOTER TABEL -->
                <div class="card-footer text-muted">

                    <i class="bi bi-check-circle text-success me-1"></i>

                    Total berhasil diadopsi: <?= $total_berhasil ?> hewan.

                </div>

            </div>


            <!-- FOOTER HALAMAN -->
            <div class="text-center text-muted small mt-3 mb-3">

                <i class="bi bi-heart-fill text-danger me-1"></i>

                TemanBulu — Setiap Hewan Berhak Punya Rumah.

            </div>

        </div>
    </div>

</main>