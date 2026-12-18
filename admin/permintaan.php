<?php

// Mengambil tab yang sedang dibuka.
$tab = $_GET['tab'] ?? 'titip';

// PROSES PERMINTAAN TITIP HEWAN
if (
    isset($_GET['aksi']) &&
    isset($_GET['id']) &&
    $tab == 'titip'
) {

    $aksi = $_GET['aksi'];
    $id = $_GET['id'];

    // Mengambil data pendaftaran berdasarkan ID.
    $pendaftaran = $db->get("pendaftaran_hewan", [
        'id' => $id
    ]);

    // Memastikan data masih menunggu.
    if ($pendaftaran && $pendaftaran['status'] == 'menunggu') {

        if ($aksi == 'setujui') {

            // Memasukkan data pendaftaran ke tabel hewan.
            $db->insert("hewan", [
                'kategori_id' => $pendaftaran['kategori_id'],
                'nama_hewan' => $pendaftaran['nama_hewan'],
                'jenis_kelamin' => $pendaftaran['jenis_kelamin'],
                'umur' => $pendaftaran['umur'],
                'kondisi' => $pendaftaran['kondisi'],
                'lokasi' => $pendaftaran['lokasi'],
                'deskripsi' => $pendaftaran['deskripsi'],
                'foto' => $pendaftaran['foto'],
                'status' => 'disetujui',
                'ketersediaan' => 'tersedia'
            ]);

            // Mengubah status pendaftaran menjadi disetujui.
            $db->save("pendaftaran_hewan", [
                'status' => 'disetujui'
            ], [
                'id' => $id
            ]);

            echo "<script>
                alert('Pendaftaran hewan berhasil disetujui!');
                window.location.assign('./?page=permintaan&tab=titip');
            </script>";

            exit;

        } elseif ($aksi == 'tolak') {

            // Mengubah status pendaftaran menjadi ditolak.
            $db->save("pendaftaran_hewan", [
                'status' => 'ditolak'
            ], [
                'id' => $id
            ]);

            echo "<script>
                alert('Pendaftaran hewan berhasil ditolak!');
                window.location.assign('./?page=permintaan&tab=titip');
            </script>";

            exit;
        }
    }
}

// PROSES HAPUS PENDAFTARAN TITIP HEWAN
if (isset($_GET['hapus']) && $tab == 'titip') {

    $id_hapus = $_GET['hapus'];

    // Mengambil data pendaftaran yang akan dihapus.
    $pendaftaran = $db->get("pendaftaran_hewan", [
        'id' => $id_hapus
    ]);

    if ($pendaftaran) {

        // Menghapus data pendaftaran dari database.
        $db->del("pendaftaran_hewan", [
            'id' => $id_hapus
        ]);

        echo "<script>
            alert('Pendaftaran berhasil dihapus!');
            window.location.assign('./?page=permintaan&tab=titip');
        </script>";

    } else {

        echo "<script>
            alert('Data pendaftaran tidak ditemukan!');
            window.location.assign('./?page=permintaan&tab=titip');
        </script>";
    }

    exit;
}

// PROSES PENGAJUAN ADOPSI
if (
    isset($_GET['aksi']) &&
    isset($_GET['id']) &&
    $tab == 'adopsi'
) {

    $aksi = $_GET['aksi'];
    $id = $_GET['id'];

    // Mengambil data pengajuan berdasarkan ID.
    $pengajuan = $db->get("pengajuan_adopsi", [
        'id' => $id
    ]);

    // Memastikan pengajuan masih menunggu.
    if ($pengajuan && $pengajuan['status'] == 'menunggu') {

        if ($aksi == 'terima') {

            // Mengambil data hewan yang diajukan.
            $hewan = $db->get("hewan", [
                'id' => $pengajuan['hewan_id']
            ]);

            // Memastikan hewan masih tersedia.
            if (
                $hewan &&
                $hewan['status'] == 'disetujui' &&
                $hewan['ketersediaan'] == 'tersedia'
            ) {

                // Mengubah status pengajuan menjadi diterima.
                $db->save("pengajuan_adopsi", [
                    'status' => 'diterima'
                ], [
                    'id' => $id
                ]);

                // Mengubah ketersediaan hewan.
                $db->save("hewan", [
                    'ketersediaan' => 'sudah_diadopsi'
                ], [
                    'id' => $pengajuan['hewan_id']
                ]);

                // Mengambil pengajuan lain untuk hewan yang sama.
                $pengajuan_lain = $db->getWhere(
                    "pengajuan_adopsi",
                    [
                        'hewan_id' => $pengajuan['hewan_id'],
                        'status' => 'menunggu'
                    ]
                );

                // Menolak pengajuan lain yang masih menunggu.
                if (!empty($pengajuan_lain)) {

                    foreach ($pengajuan_lain as $lain) {

                        if ($lain['id'] != $id) {

                            $db->save("pengajuan_adopsi", [
                                'status' => 'ditolak'
                            ], [
                                'id' => $lain['id']
                            ]);
                        }
                    }
                }

                echo "<script>
                    alert('Pengajuan adopsi berhasil diterima!');
                    window.location.assign('./?page=permintaan&tab=adopsi');
                </script>";

                exit;

            } else {

                echo "<script>
                    alert('Hewan sudah tidak tersedia untuk diadopsi!');
                    window.location.assign('./?page=permintaan&tab=adopsi');
                </script>";

                exit;
            }

        } elseif ($aksi == 'tolak') {

            // Mengubah status pengajuan menjadi ditolak.
            $db->save("pengajuan_adopsi", [
                'status' => 'ditolak'
            ], [
                'id' => $id
            ]);

            echo "<script>
                alert('Pengajuan adopsi berhasil ditolak!');
                window.location.assign('./?page=permintaan&tab=adopsi');
            </script>";

            exit;
        }
    }
}

// PROSES HAPUS PENGAJUAN ADOPSI
if (isset($_GET['hapus']) && $tab == 'adopsi') {

    $id_hapus = $_GET['hapus'];

    // Mengambil data pengajuan yang akan dihapus.
    $pengajuan = $db->get("pengajuan_adopsi", [
        'id' => $id_hapus
    ]);

    if ($pengajuan) {

        // Menghapus data pengajuan dari database.
        $db->del("pengajuan_adopsi", [
            'id' => $id_hapus
        ]);

        echo "<script>
            alert('Pengajuan berhasil dihapus!');
            window.location.assign('./?page=permintaan&tab=adopsi');
        </script>";

    } else {

        echo "<script>
            alert('Data pengajuan tidak ditemukan!');
            window.location.assign('./?page=permintaan&tab=adopsi');
        </script>";
    }

    exit;
}

// MENGAMBIL DATA TITIP HEWAN
$data_titip = $db->sql("
    SELECT
        pendaftaran_hewan.*,
        users.nama AS nama_pengguna,
        kategori.nama_kategori
    FROM pendaftaran_hewan
    INNER JOIN users
        ON pendaftaran_hewan.user_id = users.id
    INNER JOIN kategori
        ON pendaftaran_hewan.kategori_id = kategori.id
    ORDER BY pendaftaran_hewan.tanggal_daftar DESC
");

// MENGAMBIL DATA PENGAJUAN ADOPSI
$data_adopsi = $db->sql("
    SELECT
        pengajuan_adopsi.*,
        users.nama AS nama_pengguna,
        users.username,
        hewan.nama_hewan,
        hewan.foto,
        hewan.lokasi
    FROM pengajuan_adopsi
    INNER JOIN users
        ON pengajuan_adopsi.user_id = users.id
    INNER JOIN hewan
        ON pengajuan_adopsi.hewan_id = hewan.id
    ORDER BY pengajuan_adopsi.tanggal_pengajuan DESC
");

// Menghitung jumlah data untuk ditampilkan.
$total_titip = is_array($data_titip) ? count($data_titip) : 0;
$total_adopsi = is_array($data_adopsi) ? count($data_adopsi) : 0;

?>

<!-- FUNGSI KONFIRMASI HAPUS -->
<script>
function konfirmasiHapus(id, tab) {

    // Meminta konfirmasi sebelum menghapus data.
    if (confirm("Yakin ingin menghapus data ini?")) {

        // Mengarahkan ke proses hapus sesuai tab.
        window.location.assign(
            "./?page=permintaan&tab=" + tab + "&hapus=" + id
        );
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
                    <h1 class="mb-0 fs-3">Kelola Permintaan</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">

                        <li class="breadcrumb-item">
                            <a href="./?page=dashboard">Home</a>
                        </li>

                        <li class="breadcrumb-item active">
                            Kelola Permintaan
                        </li>

                    </ol>
                </div>

            </div>

        </div>
    </div>

    <!-- KONTEN HALAMAN -->
    <div class="app-content">
        <div class="container-fluid">

            <!-- TAB MENU -->
            <ul class="nav nav-tabs mb-3">

                <li class="nav-item">
                    <a
                        class="nav-link <?= $tab == 'titip' ? 'active' : '' ?>"
                        href="./?page=permintaan&tab=titip"
                    >
                        <i class="bi bi-heart me-1"></i>
                        Titip Hewan
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link <?= $tab == 'adopsi' ? 'active' : '' ?>"
                        href="./?page=permintaan&tab=adopsi"
                    >
                        <i class="bi bi-house-heart me-1"></i>
                        Pengajuan Adopsi
                    </a>
                </li>

            </ul>

            <?php if ($tab == 'titip') { ?>

                <!-- TABEL TITIP HEWAN -->
                <div class="card card-primary card-outline">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-heart me-2"></i>
                            Pendaftaran Titip Hewan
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
                                        <th width="45">No</th>
                                        <th>Foto</th>
                                        <th>Nama Hewan</th>
                                        <th>Kategori</th>
                                        <th>Pendaftar</th>
                                        <th>Lokasi</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th width="120">Opsi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $no = 1;

                                    if ($total_titip > 0) {

                                        foreach ($data_titip as $d) {
                                    ?>

                                        <tr>

                                            <td><?= $no++ ?></td>

                                            <td>
                                                <?php if (!empty($d['foto'])) { ?>

                                                    <img
                                                        src="../assets/img2/<?= rawurlencode($d['foto']) ?>"
                                                        width="65"
                                                        height="55"
                                                        style="object-fit:cover"
                                                        class="rounded"
                                                        alt="Foto hewan"
                                                    >

                                                <?php } else { ?>

                                                    <span class="text-muted">
                                                        Tidak ada foto
                                                    </span>

                                                <?php } ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_hewan']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_kategori']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_pengguna']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['lokasi']) ?>
                                            </td>

                                            <td>
                                                <?= date('d-m-Y', strtotime($d['tanggal_daftar'])) ?>
                                            </td>

                                            <td>

                                                <?php if ($d['status'] == 'menunggu') { ?>

                                                    <span class="badge bg-warning">
                                                        Menunggu
                                                    </span>

                                                <?php } elseif ($d['status'] == 'disetujui') { ?>

                                                    <span class="badge bg-success">
                                                        Disetujui
                                                    </span>

                                                <?php } else { ?>

                                                    <span class="badge bg-danger">
                                                        Ditolak
                                                    </span>

                                                <?php } ?>

                                            </td>

                                            <td>

                                                <?php if ($d['status'] == 'menunggu') { ?>

                                                    <a
                                                        href="./?page=permintaan&tab=titip&aksi=setujui&id=<?= (int) $d['id'] ?>"
                                                        class="btn btn-success btn-sm"
                                                        title="Setujui"
                                                        onclick="return confirm('Setujui pendaftaran hewan ini?')"
                                                    >
                                                        <i class="bi bi-check-lg"></i>
                                                    </a>

                                                    <a
                                                        href="./?page=permintaan&tab=titip&aksi=tolak&id=<?= (int) $d['id'] ?>"
                                                        class="btn btn-danger btn-sm"
                                                        title="Tolak"
                                                        onclick="return confirm('Tolak pendaftaran hewan ini?')"
                                                    >
                                                        <i class="bi bi-x-lg"></i>
                                                    </a>

                                                <?php } ?>

                                                <button
                                                    type="button"
                                                    class="btn btn-secondary btn-sm"
                                                    title="Hapus"
                                                    onclick="konfirmasiHapus(<?= (int) $d['id'] ?>, 'titip')"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </td>

                                        </tr>

                                    <?php
                                        }

                                    } else {
                                    ?>

                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                                Belum ada pendaftaran titip hewan.
                                            </td>
                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <div class="card-footer text-muted">
                        Total pendaftaran: <?= $total_titip ?> data.
                    </div>

                </div>

            <?php } elseif ($tab == 'adopsi') { ?>

                <!-- TABEL PENGAJUAN ADOPSI -->
                <div class="card card-primary card-outline">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-house-heart me-2"></i>
                            Pengajuan Adopsi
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
                                        <th width="45">No</th>
                                        <th>Foto</th>
                                        <th>Nama Hewan</th>
                                        <th>Pengaju</th>
                                        <th>No. HP</th>
                                        <th>Alamat</th>
                                        <th>Alasan</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th width="120">Opsi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $no = 1;

                                    if ($total_adopsi > 0) {

                                        foreach ($data_adopsi as $d) {
                                    ?>

                                        <tr>

                                            <td><?= $no++ ?></td>

                                            <td>
                                                <?php if (!empty($d['foto'])) { ?>

                                                    <img
                                                        src="../assets/img2/<?= rawurlencode($d['foto']) ?>"
                                                        width="65"
                                                        height="55"
                                                        style="object-fit:cover"
                                                        class="rounded"
                                                        alt="Foto hewan"
                                                    >

                                                <?php } else { ?>

                                                    <span class="text-muted">
                                                        Tidak ada foto
                                                    </span>

                                                <?php } ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_hewan']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_pengguna']) ?>
                                                <br>
                                                <small class="text-muted">
                                                    @<?= htmlspecialchars($d['username']) ?>
                                                </small>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['no_hp'] ?? '') ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['alamat'] ?? '') ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['alasan'] ?? '') ?>
                                            </td>

                                            <td>
                                                <?= date('d-m-Y H:i', strtotime($d['tanggal_pengajuan'])) ?>
                                            </td>

                                            <td>

                                                <?php if ($d['status'] == 'menunggu') { ?>

                                                    <span class="badge bg-warning">
                                                        Menunggu
                                                    </span>

                                                <?php } elseif ($d['status'] == 'diterima') { ?>

                                                    <span class="badge bg-success">
                                                        Diterima
                                                    </span>

                                                <?php } else { ?>

                                                    <span class="badge bg-danger">
                                                        Ditolak
                                                    </span>

                                                <?php } ?>

                                            </td>

                                            <td>

                                                <?php if ($d['status'] == 'menunggu') { ?>

                                                    <a
                                                        href="./?page=permintaan&tab=adopsi&aksi=terima&id=<?= (int) $d['id'] ?>"
                                                        class="btn btn-success btn-sm"
                                                        title="Terima"
                                                        onclick="return confirm('Terima pengajuan adopsi ini?')"
                                                    >
                                                        <i class="bi bi-check-lg"></i>
                                                    </a>

                                                    <a
                                                        href="./?page=permintaan&tab=adopsi&aksi=tolak&id=<?= (int) $d['id'] ?>"
                                                        class="btn btn-danger btn-sm"
                                                        title="Tolak"
                                                        onclick="return confirm('Tolak pengajuan adopsi ini?')"
                                                    >
                                                        <i class="bi bi-x-lg"></i>
                                                    </a>

                                                <?php } ?>

                                                <button
                                                    type="button"
                                                    class="btn btn-secondary btn-sm"
                                                    title="Hapus"
                                                    onclick="konfirmasiHapus(<?= (int) $d['id'] ?>, 'adopsi')"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>

                                            </td>

                                        </tr>

                                    <?php
                                        }

                                    } else {
                                    ?>

                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                                Belum ada pengajuan adopsi.
                                            </td>
                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <div class="card-footer text-muted">
                        Total pengajuan: <?= $total_adopsi ?> data.
                    </div>

                </div>

            <?php } else { ?>

                <div class="alert alert-warning">
                    Tab tidak ditemukan.
                </div>

            <?php } ?>

        </div>
    </div>

</main>