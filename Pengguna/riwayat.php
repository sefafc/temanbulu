<?php // mulai kode PHP

$user_id = $_SESSION['id']; // ambil id user yang sedang login

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'pengajuan'; // ambil tab dari URL

// MEMERIKSA TAB YANG DIPILIH
if ($tab != 'pengajuan' && $tab != 'titip') {
    $tab = 'pengajuan'; // kalau tab tidak valid, tampilkan tab pengajuan
}

/* =====================================
   MENGAMBIL RIWAYAT PENGAJUAN ADOPSI
===================================== */

// ambil pengajuan adopsi milik user, gabungkan dengan data hewan dan kategori
$pengajuan = $db->sql("
    SELECT
        pengajuan_adopsi.*,
        hewan.nama_hewan,
        hewan.foto,
        kategori.nama_kategori
    FROM pengajuan_adopsi
    INNER JOIN hewan
        ON pengajuan_adopsi.hewan_id = hewan.id
    INNER JOIN kategori
        ON hewan.kategori_id = kategori.id
    WHERE pengajuan_adopsi.user_id = ?
    ORDER BY pengajuan_adopsi.tanggal_pengajuan DESC
", [$user_id]);


/* =====================================
   MENGAMBIL RIWAYAT TITIP ADOPSI
===================================== */

// ambil pendaftaran hewan milik user beserta kategorinya
$titip = $db->sql("
    SELECT
        pendaftaran_hewan.*,
        kategori.nama_kategori
    FROM pendaftaran_hewan
    INNER JOIN kategori
        ON pendaftaran_hewan.kategori_id = kategori.id
    WHERE pendaftaran_hewan.user_id = ?
    ORDER BY pendaftaran_hewan.tanggal_daftar DESC
", [$user_id]);

?>

<!-- BAGIAN JUDUL HALAMAN -->
<div class="app-content-header">

    <div class="container-fluid">

        <h3 class="mb-1">Riwayat Saya</h3>

        <p class="text-secondary mb-0">
            Lihat perkembangan pengajuan adopsi dan titip hewan kamu.
        </p>

    </div>

</div>


<!-- BAGIAN ISI HALAMAN -->
<div class="app-content">

    <div class="container-fluid">

        <div class="card card-outline card-primary">

            <!-- TAB MENU -->
            <div class="card-header">

                <ul class="nav nav-tabs card-header-tabs">

                    <!-- TAB PENGAJUAN ADOPSI -->
                    <li class="nav-item">

                        <a
                            href="./?page=riwayat&tab=pengajuan"
                            class="nav-link <?= $tab == 'pengajuan' ? 'active' : '' ?>"
                        >

                            <i class="bi bi-heart me-1"></i>
                            Pengajuan Adopsi

                        </a>

                    </li>


                    <!-- TAB TITIP ADOPSI -->
                    <li class="nav-item">

                        <a
                            href="./?page=riwayat&tab=titip"
                            class="nav-link <?= $tab == 'titip' ? 'active' : '' ?>"
                        >

                            <i class="bi bi-house-heart me-1"></i>
                            Titip Adopsi

                        </a>

                    </li>

                </ul>

            </div>


            <!-- ISI KARTU -->
            <div class="card-body">


                <?php if ($tab == 'pengajuan') { ?>

                    <!-- RIWAYAT PENGAJUAN ADOPSI -->
                    <h5 class="mb-3">

                        <i class="bi bi-heart-fill text-danger me-1"></i>
                        Riwayat Pengajuan Adopsi

                    </h5>


                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <!-- KEPALA TABEL -->
                            <thead class="table-light">

                                <tr>
                                    <th>No</th>
                                    <th>Hewan</th>
                                    <th>Kategori</th>
                                    <th>Alasan</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status</th>
                                </tr>

                            </thead>


                            <!-- ISI TABEL -->
                            <tbody>

                                <?php

                                $no = 1; // nomor urut mulai dari 1

                                if (count($pengajuan) > 0) {

                                    foreach ($pengajuan as $p) {

                                ?>

                                    <tr>

                                        <!-- NOMOR -->
                                        <td>
                                            <?= $no++ ?>
                                        </td>


                                        <!-- NAMA DAN FOTO HEWAN -->
                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                <?php if (!empty($p['foto'])) { ?>

                                                    <img
                                                        src="../assets/img2/<?= htmlspecialchars($p['foto']) ?>"
                                                        width="55"
                                                        height="55"
                                                        style="object-fit:cover;border-radius:8px;"
                                                        alt="Foto hewan"
                                                    >

                                                <?php } else { ?>

                                                    <div
                                                        class="bg-body-secondary rounded d-flex align-items-center justify-content-center"
                                                        style="width:55px;height:55px;"
                                                    >

                                                        <i class="bi bi-image text-secondary"></i>

                                                    </div>

                                                <?php } ?>

                                                <strong>
                                                    <?= htmlspecialchars($p['nama_hewan']) ?>
                                                </strong>

                                            </div>

                                        </td>


                                        <!-- KATEGORI -->
                                        <td>
                                            <?= htmlspecialchars($p['nama_kategori']) ?>
                                        </td>


                                        <!-- ALASAN -->
                                        <td>
                                            <?= htmlspecialchars($p['alasan']) ?>
                                        </td>


                                        <!-- TANGGAL PENGAJUAN -->
                                        <td>
                                            <?= date('d-m-Y', strtotime($p['tanggal_pengajuan'])) ?>
                                        </td>


                                        <!-- STATUS PENGAJUAN -->
                                        <td>

                                            <?php

                                            if ($p['status'] == 'menunggu') {

                                                echo '<span class="badge text-bg-warning">Menunggu</span>';

                                            } elseif ($p['status'] == 'diterima') {

                                                echo '<span class="badge text-bg-success">Diterima</span>';

                                            } elseif ($p['status'] == 'ditolak') {

                                                echo '<span class="badge text-bg-danger">Ditolak</span>';

                                            }

                                            ?>

                                        </td>

                                    </tr>


                                <?php

                                    }

                                } else {

                                ?>

                                    <!-- KALAU BELUM ADA RIWAYAT -->
                                    <tr>

                                        <td colspan="6" class="text-center text-secondary py-4">

                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                            Belum ada riwayat pengajuan adopsi.

                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>


                <?php } elseif ($tab == 'titip') { ?>


                    <!-- RIWAYAT TITIP ADOPSI -->
                    <h5 class="mb-3">

                        <i class="bi bi-house-heart-fill text-primary me-1"></i>
                        Riwayat Titip Adopsi

                    </h5>


                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <!-- KEPALA TABEL -->
                            <thead class="table-light">

                                <tr>
                                    <th>No</th>
                                    <th>Nama Hewan</th>
                                    <th>Kategori</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Umur</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                </tr>

                            </thead>


                            <!-- ISI TABEL -->
                            <tbody>

                                <?php

                                $no = 1; // nomor urut dimulai dari 1

                                if (count($titip) > 0) {

                                    foreach ($titip as $t) {

                                ?>

                                    <tr>

                                        <!-- NOMOR -->
                                        <td>
                                            <?= $no++ ?>
                                        </td>


                                        <!-- NAMA HEWAN -->
                                        <td>
                                            <?= htmlspecialchars($t['nama_hewan']) ?>
                                        </td>


                                        <!-- KATEGORI -->
                                        <td>
                                            <?= htmlspecialchars($t['nama_kategori']) ?>
                                        </td>


                                        <!-- JENIS KELAMIN -->
                                        <td>
                                            <?= htmlspecialchars($t['jenis_kelamin']) ?>
                                        </td>


                                        <!-- UMUR -->
                                        <td>
                                            <?= htmlspecialchars($t['umur']) ?>
                                        </td>


                                        <!-- TANGGAL DAFTAR -->
                                        <td>
                                            <?= date('d-m-Y', strtotime($t['tanggal_daftar'])) ?>
                                        </td>


                                        <!-- STATUS TITIP -->
                                        <td>

                                            <?php

                                            if ($t['status'] == 'menunggu') {

                                                echo '<span class="badge text-bg-warning">Menunggu</span>';

                                            } elseif ($t['status'] == 'disetujui') {

                                                echo '<span class="badge text-bg-success">Disetujui</span>';

                                            } elseif ($t['status'] == 'ditolak') {

                                                echo '<span class="badge text-bg-danger">Ditolak</span>';

                                            }

                                            ?>

                                        </td>

                                    </tr>


                                <?php

                                    }

                                } else {

                                ?>

                                    <!-- KALAU BELUM ADA RIWAYAT -->
                                    <tr>

                                        <td colspan="7" class="text-center text-secondary py-4">

                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                            Belum ada riwayat titip adopsi.

                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>