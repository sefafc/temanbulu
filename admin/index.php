
<?php
error_reporting(0); // Menonaktifkan laporan error agar tidak tampil di halaman.
session_start(); // Memulai session untuk menyimpan informasi login admin.
date_default_timezone_set("asia/jakarta"); // Mengatur zona waktu menjadi WIB.

if (!isset($_SESSION['admin'])) { // Memeriksa apakah session admin tersedia.
    header("location: ../"); // Mengarahkan admin yang belum login ke halaman utama.
    exit; // Menghentikan proses agar halaman admin tidak dibuka.
}

require_once '../config.php'; // Memanggil file konfigurasi database dari folder utama.
$db = new Database(); // Membuat objek dari class Database.

$nama = $_SESSION['nama']; // Mengambil nama admin yang sedang login.
?>

<!doctype html> <!-- Menandakan dokumen menggunakan HTML5. -->
<html lang="id"> <!-- Menentukan bahasa utama halaman adalah Bahasa Indonesia. -->

<head> <!-- Bagian kepala halaman yang berisi pengaturan dan pemanggilan file. -->
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> <!-- Mengatur karakter agar teks tampil dengan benar. -->
    <title>TemanBulu | Admin</title> <!-- Menampilkan judul pada tab browser. -->

    <!-- Mengatur tema sebelum halaman ditampilkan agar tidak berkedip saat memuat. -->
    <script>
      (() => { // Membuat fungsi yang langsung dijalankan.
        'use strict'; // Mengaktifkan aturan JavaScript yang lebih ketat.
        const root = document.documentElement; // Mengambil elemen HTML utama.

        if (root.getAttribute('data-lte-color-mode') === 'off') { // Memeriksa apakah pengaturan tema dimatikan.
          return; // Menghentikan fungsi jika pengaturan tema dimatikan.
        }

        const STORAGE_KEY = 'lte-theme'; // Menentukan nama penyimpanan tema.
        let stored = null; // Menyiapkan variabel untuk menyimpan tema pilihan.

        try {
          stored = localStorage.getItem(STORAGE_KEY); // Mengambil tema yang pernah dipilih.
        } catch {
          // localStorage mungkin tidak tersedia pada browser tertentu.
        }

        const authored = root.getAttribute('data-bs-theme'); // Mengambil tema bawaan dari HTML.
        let resolved = 'light'; // Menentukan tema awal yaitu terang.

        if (stored === 'dark' || stored === 'light') { // Memeriksa apakah pengguna pernah memilih tema.
          resolved = stored; // Menggunakan tema yang tersimpan.
        } else if (authored === 'dark' || authored === 'light') { // Memeriksa tema yang ditentukan pada HTML.
          resolved = authored; // Menggunakan tema dari HTML.
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) { // Memeriksa apakah perangkat menggunakan mode gelap.
          resolved = 'dark'; // Mengatur tema menjadi gelap jika perangkat memakai mode gelap.
        }

        root.setAttribute('data-bs-theme', resolved); // Menerapkan tema yang sudah ditentukan.
        root.style.colorScheme = resolved; // Memberi tahu browser mengenai skema warna halaman.

        if (resolved !== authored) { // Memeriksa apakah tema yang dipilih berbeda dari tema awal.
          root.setAttribute('data-lte-theme-resolved', ''); // Menandai bahwa tema sudah disesuaikan.
        }
      })(); // Menjalankan fungsi pengaturan tema.
    </script>

    <!-- Mengatur tampilan halaman agar nyaman digunakan di berbagai ukuran layar. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" /> <!-- Mengatur ukuran tampilan sesuai perangkat. -->
    <meta name="color-scheme" content="light dark" /> <!-- Mengizinkan tampilan terang dan gelap. -->
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" /> <!-- Mengatur warna browser saat mode terang. -->
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" /> <!-- Mengatur warna browser saat mode gelap. -->

    <!-- Informasi mengenai halaman website TemanBulu. -->
    <meta name="title" content="TemanBulu | Admin" /> <!-- Menentukan judul informasi halaman. -->
    <meta name="author" content="TemanBulu" /> <!-- Menentukan pembuat website. -->
    <meta name="description" content="Sistem Informasi Adopsi dan Pendataan Hewan Terlantar TemanBulu." /> <!-- Memberikan deskripsi website. -->
    <meta name="keywords" content="TemanBulu, adopsi hewan, pendataan hewan, hewan terlantar" /> <!-- Menentukan kata kunci website. -->

    <meta name="supported-color-schemes" content="light dark" /> <!-- Memberi tahu browser bahwa halaman mendukung dua tema. -->
    <link rel="preload" href="../assets/css/adminlte.css" as="style" /> <!-- Memuat CSS AdminLTE lebih awal agar tampilan lebih cepat. -->

    <!-- Memanggil font Source Sans 3 untuk tulisan website. -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo=" crossorigin="anonymous" media="print" onload="this.media = 'all'" />

    <!-- Memanggil CSS OverlayScrollbars untuk mengatur scrollbar. -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />

    <!-- Memanggil Bootstrap Icons untuk menampilkan ikon. -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />

    <!-- Memanggil CSS utama AdminLTE untuk mengatur tampilan dashboard. -->
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!-- Membuat halaman dengan sidebar tetap dan tampilan responsif. -->

    <div class="app-wrapper"> <!-- Membungkus seluruh bagian dashboard AdminLTE. -->

        <!-- Bagian navbar atau header yang berada di atas halaman. -->
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid"> <!-- Membuat isi navbar memenuhi lebar halaman. -->

                <!-- Tombol untuk membuka dan menutup sidebar. -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                            <i class="bi bi-list"></i> <!-- Menampilkan ikon menu. -->
                        </a>
                    </li>
                </ul>

                <!-- Kumpulan menu yang berada di sebelah kanan navbar. -->
                <ul class="navbar-nav ms-auto">

                    <!-- Tombol pencarian yang tampil pada layar tertentu. -->
                    <li class="nav-item d-xl-none">
                        <a class="nav-link" href="./?page=hewan" aria-label="Search">
                            <i class="bi bi-search" aria-hidden="true"></i> <!-- Menampilkan ikon pencarian. -->
                        </a>
                    </li>

                    <!-- Menu dropdown pesan. -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-label="Messages">
                            <i class="bi bi-chat-text"></i> <!-- Menampilkan ikon pesan. -->
                        </a>

                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <span class="dropdown-item dropdown-header">Pesan TemanBulu</span> <!-- Judul menu pesan. -->

                            <div class="dropdown-divider"></div> <!-- Membuat garis pemisah. -->

                            <a href="./?page=permintaan&tab=adopsi" class="dropdown-item"> <!-- Mengarahkan ke daftar pengajuan adopsi. -->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="../assets/img/user1-128x128.jpg" alt="" class="img-size-50 rounded-circle me-3" /> <!-- Menampilkan foto profil contoh. -->
                                    </div>

                                    <div class="flex-grow-1">
                                        <p class="dropdown-item-title">
                                            Pengajuan Adopsi
                                            <span class="float-end fs-7 text-danger">
                                                <i class="bi bi-heart-fill"></i> <!-- Ikon hati. -->
                                            </span>
                                        </p>
                                        <p class="fs-7">Periksa pengajuan adopsi hewan.</p> <!-- Keterangan pesan. -->
                                        <p class="fs-7 text-secondary">
                                            <i class="bi bi-clock-fill me-1"></i>
                                            TemanBulu
                                        </p>
                                    </div>
                                </div>
                            </a>

                            <div class="dropdown-divider"></div> <!-- Membuat garis pemisah. -->

                            <a href="./?page=permintaan&tab=titip" class="dropdown-item"> <!-- Mengarahkan ke daftar pendaftaran hewan. -->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="../assets/img/user8-128x128.jpg" alt="" class="img-size-50 rounded-circle me-3" /> <!-- Menampilkan foto profil contoh. -->
                                    </div>

                                    <div class="flex-grow-1">
                                        <p class="dropdown-item-title">
                                            Pendaftaran Hewan
                                            <span class="float-end fs-7 text-secondary">
                                                <i class="bi bi-heart-fill"></i> <!-- Ikon hati. -->
                                            </span>
                                        </p>
                                        <p class="fs-7">Periksa pendaftaran hewan baru.</p> <!-- Keterangan pesan. -->
                                        <p class="fs-7 text-secondary">
                                            <i class="bi bi-clock-fill me-1"></i>
                                            TemanBulu
                                        </p>
                                    </div>
                                </div>
                            </a>

                            <div class="dropdown-divider"></div> <!-- Membuat garis pemisah. -->

                            <a href="./?page=permintaan" class="dropdown-item dropdown-footer">
                                Lihat Semua Permintaan <!-- Tautan untuk melihat seluruh permintaan. -->
                            </a>
                        </div>
                    </li>

                    <!-- Menu dropdown notifikasi. -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-label="Notifications">
                            <i class="bi bi-bell-fill"></i> <!-- Menampilkan ikon lonceng. -->
                        </a>

                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <span class="dropdown-item dropdown-header">Notifikasi TemanBulu</span> <!-- Judul notifikasi. -->

                            <div class="dropdown-divider"></div>

                            <a href="./?page=permintaan&tab=titip" class="dropdown-item">
                                <i class="bi bi-heart me-2"></i>
                                Pendaftaran Hewan <!-- Menu menuju pendaftaran hewan. -->
                            </a>

                            <div class="dropdown-divider"></div>

                            <a href="./?page=permintaan&tab=adopsi" class="dropdown-item">
                                <i class="bi bi-clipboard-check me-2"></i>
                                Pengajuan Adopsi <!-- Menu menuju pengajuan adopsi. -->
                            </a>

                            <div class="dropdown-divider"></div>

                            <a href="./?page=permintaan" class="dropdown-item dropdown-footer">
                                Lihat Semua Notifikasi <!-- Tautan untuk melihat seluruh notifikasi. -->
                            </a>
                        </div>
                    </li>

                    <!-- Menu pilihan bahasa. -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="language-menu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Change language">
                            <i class="bi bi-translate" aria-hidden="true"></i> <!-- Menampilkan ikon bahasa. -->
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="language-menu">
                            <li>
                                <a class="dropdown-item active" href="#" hreflang="id">
                                    Indonesia
                                    <i class="bi bi-check-lg ms-2" aria-hidden="true"></i> <!-- Menandai bahasa yang dipilih. -->
                                </a>
                            </li>
                            <li><a class="dropdown-item" href="#" hreflang="en">English</a></li> <!-- Pilihan bahasa Inggris. -->
                            <li><a class="dropdown-item" href="#" hreflang="es">Español</a></li> <!-- Pilihan bahasa Spanyol. -->
                            <li><a class="dropdown-item" href="#" hreflang="fr">Français</a></li> <!-- Pilihan bahasa Prancis. -->
                            <li><a class="dropdown-item" href="#" hreflang="de">Deutsch</a></li> <!-- Pilihan bahasa Jerman. -->
                        </ul>
                    </li>

                    <!-- Tombol untuk mengubah halaman menjadi layar penuh. -->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i> <!-- Ikon memperbesar layar. -->
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i> <!-- Ikon keluar dari layar penuh. -->
                        </a>
                    </li>

                    <!-- Menu untuk mengganti tema terang, gelap, atau otomatis. -->
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="bd-theme" aria-label="Toggle color scheme" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i> <!-- Ikon tema terang. -->
                            <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i> <!-- Ikon tema gelap. -->
                            <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i> <!-- Ikon tema otomatis. -->
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="--bs-dropdown-min-width: 8rem">
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
                                    <i class="bi bi-sun-fill me-2"></i>
                                    Light
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                                    <i class="bi bi-moon-fill me-2"></i>
                                    Dark
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
                                    <i class="bi bi-circle-half me-2"></i>
                                    Auto
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu dropdown akun admin yang sedang login. -->
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="../assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow" alt="Admin" /> <!-- Menampilkan foto profil admin. -->
                            <span class="d-none d-xl-inline">
                                <?= htmlspecialchars($nama) ?> <!-- Menampilkan nama admin dengan aman. -->
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                            <!-- Bagian foto dan informasi admin. -->
                            <li class="user-header text-bg-primary">
                                <img src="../assets/img/user2-160x160.jpg" class="rounded-circle shadow" alt="Admin" /> <!-- Menampilkan foto admin. -->
                                <p>
                                    <?= htmlspecialchars($nama) ?> - Admin TemanBulu <!-- Menampilkan nama admin. -->
                                    <small>Administrator TemanBulu</small> <!-- Menampilkan jabatan admin. -->
                                </p>
                            </li>

                            <!-- Menu pintasan menuju beberapa halaman. -->
                            <li class="user-body">
                                <div class="row">
                                    <div class="col-4 text-center">
                                        <a href="./?page=hewan">Hewan</a> <!-- Pintasan ke data hewan. -->
                                    </div>
                                    <div class="col-4 text-center">
                                        <a href="./?page=kategori">Kategori</a> <!-- Pintasan ke data kategori. -->
                                    </div>
                                    <div class="col-4 text-center">
                                        <a href="./?page=permintaan">Permintaan</a> <!-- Pintasan ke data permintaan. -->
                                    </div>
                                </div>
                            </li>

                            <!-- Tombol menuju dashboard dan keluar dari akun. -->
                            <li class="user-footer">
                                <a href="./?page=dashboard" class="btn btn-outline-secondary">
                                    Dashboard <!-- Tombol kembali ke dashboard. -->
                                </a>
                                <a href="../logout.php" class="btn btn-outline-danger float-end">
                                    Sign out <!-- Tombol untuk keluar dari akun. -->
                                </a>
                            </li>

                        </ul>
                    </li>

                </ul>
            </div>
        </nav>

        <!-- Bagian sidebar atau menu navigasi di sebelah kiri. -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

            <!-- Bagian logo dan nama website. -->
            <div class="sidebar-brand">
                <a href="./" class="brand-link">
                    <img src="../assets/img/AdminLTELogo.png" alt="TemanBulu Logo" class="brand-image opacity-75 shadow" /> <!-- Menampilkan logo pada sidebar. -->
                    <span class="brand-text fw-light">TemanBulu</span> <!-- Menampilkan nama website. -->
                </a>
            </div>

            <!-- Membungkus seluruh menu navigasi sidebar. -->
            <div class="sidebar-wrapper">
                <nav class="mt-2" aria-label="Main navigation">

                    <!-- Daftar menu utama admin. -->
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">

                        <li class="nav-header">MENU UTAMA</li> <!-- Judul kelompok menu utama. -->

                        <li class="nav-item">
                            <a href="./?page=dashboard" class="nav-link">
                                <i class="nav-icon bi bi-speedometer2"></i> <!-- Ikon dashboard. -->
                                <p>Dashboard</p> <!-- Teks menu dashboard. -->
                            </a>
                        </li>

                        <li class="nav-header">DATA HEWAN</li> <!-- Judul kelompok menu data hewan. -->

                        <li class="nav-item">
                            <a href="./?page=hewan" class="nav-link">
                                <i class="nav-icon bi bi-heart-fill"></i> <!-- Ikon data hewan. -->
                                <p>Data Hewan</p> <!-- Teks menu data hewan. -->
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="./?page=kategori" class="nav-link">
                                <i class="nav-icon bi bi-tags-fill"></i> <!-- Ikon kategori. -->
                                <p>Kategori Hewan</p> <!-- Teks menu kategori hewan. -->
                            </a>
                        </li>

                        <li class="nav-header">PENGELOLAAN ADOPSI</li> <!-- Judul kelompok pengelolaan adopsi. -->

                        <li class="nav-item">
                            <a href="./?page=permintaan" class="nav-link">
                                <i class="nav-icon bi bi-clipboard-check"></i> <!-- Ikon permintaan. -->
                                <p>Kelola Permintaan</p> <!-- Teks menu permintaan. -->
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="./?page=laporan" class="nav-link">
                                <i class="nav-icon bi bi-file-earmark-bar-graph"></i> <!-- Ikon laporan. -->
                                <p>Laporan</p> <!-- Teks menu laporan. -->
                            </a>
                        </li>

                        <li class="nav-header">AKUN</li> <!-- Judul kelompok menu akun. -->

                        <li class="nav-item">
                            <a href="../logout.php" class="nav-link">
                                <i class="nav-icon bi bi-box-arrow-right"></i> <!-- Ikon logout. -->
                                <p>Logout</p> <!-- Teks menu keluar. -->
                            </a>
                        </li>

                    </ul>

                    <!-- Menampilkan informasi versi website pada bagian bawah sidebar. -->
                    <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
                        <label style="color: white">Ver 1.0</label> <!-- Menampilkan nomor versi aplikasi. -->
                    </div>

                </nav>
            </div>
        </aside>

        <!-- Memanggil route.php untuk menentukan halaman yang akan ditampilkan. -->
        <?php
        require_once 'route.php'; // Memanggil file pengatur halaman admin.
        ?>

        <!-- Bagian footer atau informasi paling bawah halaman. -->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">
                Setiap Hewan Berhak Punya Rumah <!-- Menampilkan slogan TemanBulu. -->
            </div>

            <strong>
                Copyright &copy; 2026&nbsp;
                <a href="../index.php" class="text-decoration-none">TemanBulu</a>. <!-- Tautan menuju halaman utama. -->
            </strong>

            All rights reserved. <!-- Menampilkan keterangan hak cipta. -->
        </footer>

    </div>

    <!-- Memanggil JavaScript yang dibutuhkan oleh AdminLTE. -->

    <!-- Plugin OverlayScrollbars untuk mengatur scrollbar sidebar. -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>

    <!-- Plugin Popper untuk membantu posisi dropdown Bootstrap. -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>

    <!-- Plugin Bootstrap untuk menjalankan dropdown dan komponen lainnya. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

    <!-- Memanggil JavaScript utama AdminLTE. -->
    <script src="../assets/js/adminlte.js"></script>

    <!-- Mengatur scrollbar pada sidebar AdminLTE. -->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper'; // Menentukan elemen sidebar yang akan diberi scrollbar.

      const Default = {
        scrollbarTheme: 'os-theme-light', // Menentukan tema scrollbar.
        scrollbarAutoHide: 'leave', // Menyembunyikan scrollbar ketika kursor meninggalkan area.
        scrollbarClickScroll: true, // Mengizinkan scrollbar digeser dengan klik.
      };

      document.addEventListener('DOMContentLoaded', function () { // Menjalankan kode setelah halaman selesai dimuat.
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER); // Mengambil elemen sidebar.
        const isMobile = window.innerWidth <= 992; // Memeriksa apakah ukuran layar termasuk perangkat kecil.

        if (
          sidebarWrapper && // Memastikan elemen sidebar tersedia.
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && // Memastikan plugin scrollbar sudah tersedia.
          !isMobile // Memastikan pengaturan ini hanya dijalankan pada layar bukan mobile.
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, { // Mengaktifkan OverlayScrollbars pada sidebar.
            scrollbars: {
              theme: Default.scrollbarTheme, // Menggunakan tema scrollbar yang sudah ditentukan.
              autoHide: Default.scrollbarAutoHide, // Mengatur kapan scrollbar disembunyikan.
              clickScroll: Default.scrollbarClickScroll, // Mengaktifkan fitur klik pada scrollbar.
            },
          });
        }
      });
    </script>

    <!-- Pengaturan tema light, dark, dan auto sudah disediakan oleh AdminLTE. -->

</body>
</html>