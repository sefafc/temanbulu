<?php
session_start(); // Memulai session untuk membaca data pengguna yang login.

if (!isset($_SESSION['pengguna'])) { // Memeriksa apakah pengguna sudah login.
    header("location: ../"); // Mengarahkan pengguna yang belum login ke halaman utama.
    exit; // Menghentikan proses setelah pengalihan.
}

require_once '../config.php'; // Memanggil konfigurasi database.
$db = new Database(); // Membuat objek koneksi database.

date_default_timezone_set("Asia/Jakarta"); // Mengatur zona waktu Indonesia bagian barat.
?>

<!doctype html> <!-- ini dokumen HTML5 -->
<html lang="id"> <!-- awal halaman, bahasanya Indonesia -->
  <!--begin::Head-->
  <head> <!-- bagian kepala: pengaturan yang tidak tampil di layar -->
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> <!-- jenis isi dan huruf yang dipakai (UTF-8) -->
    <title>TemanBulu | Pengguna</title> <!-- judul di tab browser -->

    <!--begin::Theme Init-->
    <script> // skrip pengatur tema terang/gelap
      (() => { // fungsi yang langsung dijalankan
        'use strict'; // mode ketat, supaya kesalahan cepat ketahuan
        const root = document.documentElement; // ambil elemen paling luar halaman

        if (root.getAttribute('data-lte-color-mode') === 'off') { // kalau fitur ganti tema dimatikan
          return; // berhenti, tidak usah lanjut
        } // selesai cek

        const STORAGE_KEY = 'lte-theme'; // nama tempat penyimpanan pilihan tema di browser
        let stored = null; // pilihan tema tersimpan, awalnya kosong
        try { // coba dulu
          stored = localStorage.getItem(STORAGE_KEY); // baca pilihan tema yang pernah disimpan
        } catch { // kalau browser menolak
        } // diamkan saja

        const authored = root.getAttribute('data-bs-theme'); // tema bawaan yang tertulis di halaman
        let resolved = 'light'; // tema yang akan dipakai, awalnya terang
        if (stored === 'dark' || stored === 'light') { // kalau user pernah memilih gelap/terang
          resolved = stored; // pakai pilihan user
        } else if (authored === 'dark' || authored === 'light') { // kalau tidak, cek tema bawaan halaman
          resolved = authored; // pakai tema bawaan
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) { // kalau tidak ada juga, cek apakah perangkatnya mode gelap
          resolved = 'dark'; // pakai tema gelap
        } // selesai memilih tema

        root.setAttribute('data-bs-theme', resolved); // terapkan tema ke halaman
        root.style.colorScheme = resolved; // sesuaikan juga warna bawaan browser

        if (resolved !== authored) { // kalau hasilnya beda dengan bawaan
          root.setAttribute('data-lte-theme-resolved', ''); // beri tanda bahwa temanya sudah disesuaikan
        } // selesai cek
      })(); // tutup fungsi dan jalankan
    </script> <!-- tutup skrip -->
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags--> <!-- awal pengaturan tampilan untuk semua perangkat -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" /> <!-- lebar halaman mengikuti layar HP, boleh di-zoom -->
    <meta name="color-scheme" content="light dark" /> <!-- halaman mendukung mode terang dan gelap -->
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" /> <!-- warna bar browser saat mode terang -->
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" /> <!-- warna bar browser saat mode gelap -->
    <!--end::Accessibility Meta Tags--> <!-- selesai -->

    <!--begin::Primary Meta Tags--> <!-- awal informasi tentang website -->
    <meta name="title" content="TemanBulu | Pengguna" /> <!-- judul website -->
    <meta name="author" content="TemanBulu" /> <!-- pembuat website -->
    <meta
      name="description"
      content="Sistem Informasi Adopsi dan Pendataan Hewan Terlantar TemanBulu."
    /> <!-- deskripsi website, biasanya dibaca mesin pencari -->
    <meta
      name="keywords"
      content="TemanBulu, adopsi hewan, katalog hewan, adopsi kucing, adopsi anjing"
    /> <!-- kata kunci website -->
    <!--end::Primary Meta Tags--> <!-- selesai -->

    <!--begin::Accessibility Features--> <!-- awal fitur aksesibilitas -->
    <meta name="supported-color-schemes" content="light dark" /> <!-- tema warna yang didukung -->
    <link rel="preload" href="../assets/css/adminlte.css" as="style" /> <!-- muat file tampilan lebih awal supaya cepat -->
    <!--end::Accessibility Features--> <!-- selesai -->

    <!--begin::Fonts--> <!-- awal bagian huruf -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    /> <!-- ambil font Source Sans 3 dari internet, dipakai setelah selesai dimuat -->
    <!--end::Fonts--> <!-- selesai -->

    <!--begin::Third Party Plugin(OverlayScrollbars)--> <!-- awal plugin scrollbar -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    /> <!-- tampilan scrollbar yang lebih rapi -->
    <!--end::Third Party Plugin(OverlayScrollbars)--> <!-- selesai -->

    <!--begin::Third Party Plugin(Bootstrap Icons)--> <!-- awal plugin ikon -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    /> <!-- kumpulan ikon Bootstrap -->
    <!--end::Third Party Plugin(Bootstrap Icons)--> <!-- selesai -->

    <!--begin::Required Plugin(AdminLTE)--> <!-- awal tampilan utama -->
    <link rel="stylesheet" href="../assets/css/adminlte.css" /> <!-- file CSS template AdminLTE -->
    <!--end::Required Plugin(AdminLTE)--> <!-- selesai -->
  </head> <!-- tutup bagian kepala -->
  <!--end::Head--> <!-- akhir head -->

  <!--begin::Body--> <!-- awal isi halaman -->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!-- bagian yang tampil di layar -->
    <!--begin::App Wrapper--> <!-- awal pembungkus aplikasi -->
    <div class="app-wrapper"> <!-- pembungkus seluruh halaman -->

      <!--begin::Header--> <!-- awal bagian atas -->
      <nav class="app-header navbar navbar-expand bg-body"> <!-- bar navigasi atas -->
        <!--begin::Container--> <!-- awal wadah -->
        <div class="container-fluid"> <!-- wadah selebar layar -->

          <!--begin::Start Navbar Links--> <!-- awal menu sebelah kiri -->
          <ul class="navbar-nav"> <!-- daftar menu kiri -->
            <li class="nav-item"> <!-- satu item menu -->
              <a
                class="nav-link"
                data-lte-toggle="sidebar"
                href="#"
                role="button"
                aria-label="Toggle sidebar"
              > <!-- tombol garis tiga untuk buka/tutup menu samping -->
                <i class="bi bi-list"></i> <!-- ikon garis tiga -->
              </a> <!-- tutup tombol -->
            </li> <!-- tutup item -->
          </ul> <!-- tutup daftar -->
          <!--end::Start Navbar Links--> <!-- selesai menu kiri -->

          <!--begin::End Navbar Links--> <!-- awal menu sebelah kanan -->
          <ul class="navbar-nav ms-auto"> <!-- daftar menu yang didorong ke kanan -->

            <!--begin::User Menu Dropdown--> <!-- awal menu akun -->
            <li class="nav-item dropdown user-menu"> <!-- item akun yang bisa dibuka ke bawah -->

              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"> <!-- tombol untuk membuka menu akun -->
                <img
                  src="../assets/img/user2-160x160.jpg"
                  class="user-image rounded-circle shadow"
                  alt="Pengguna"
                /> <!-- foto profil kecil berbentuk bulat -->
                <span class="d-none d-xl-inline"> <!-- nama user, hanya tampil di layar lebar -->
                  <?= htmlspecialchars($_SESSION['nama']) ?> <!-- tampilkan nama user yang login dengan aman -->
                </span> <!-- tutup nama -->
              </a> <!-- tutup tombol -->

              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end"> <!-- kotak menu yang muncul saat diklik -->

                <!--begin::User Image--> <!-- awal foto user -->
                <li class="user-header text-bg-primary"> <!-- bagian atas menu berwarna biru -->
                  <img
                    src="../assets/img/user2-160x160.jpg"
                    class="rounded-circle shadow"
                    alt="Pengguna"
                  /> <!-- foto profil besar -->
                  <p> <!-- paragraf keterangan -->
                    <?= htmlspecialchars($_SESSION['nama']) ?> - Pengguna TemanBulu <!-- nama user dan statusnya -->
                    <small>Anggota TemanBulu</small> <!-- tulisan kecil -->
                  </p> <!-- tutup paragraf -->
                </li> <!-- tutup bagian atas -->
                <!--end::User Image--> <!-- selesai foto user -->

                <!--begin::Menu Footer--> <!-- awal tombol bawah menu -->
                <li class="user-footer"> <!-- bagian bawah menu -->

                  <a href="./?page=profil" class="btn btn-outline-secondary"> <!-- tombol ke halaman profil -->
                    Profil Saya <!-- tulisan tombol -->
                  </a> <!-- tutup tombol -->

                  <a href="../logout.php" class="btn btn-outline-danger float-end"> <!-- tombol keluar akun, posisinya di kanan -->
                    Logout <!-- tulisan tombol -->
                  </a> <!-- tutup tombol -->

                </li> <!-- tutup bagian bawah -->
                <!--end::Menu Footer--> <!-- selesai -->

              </ul> <!-- tutup kotak menu -->
            </li> <!-- tutup item akun -->
            <!--end::User Menu Dropdown--> <!-- selesai menu akun -->

          </ul> <!-- tutup daftar -->
          <!--end::End Navbar Links--> <!-- selesai menu kanan -->

        </div> <!-- tutup wadah -->
        <!--end::Container--> <!-- selesai wadah -->
      </nav> <!-- tutup bar atas -->
      <!--end::Header--> <!-- selesai bagian atas -->

      <!--begin::Sidebar--> <!-- awal menu samping -->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark"> <!-- menu samping bertema gelap -->

        <!--begin::Sidebar Brand--> <!-- awal logo -->
        <div class="sidebar-brand"> <!-- tempat logo -->
          <a href="./?page=dashboard" class="brand-link"> <!-- klik logo untuk ke dashboard -->
            <img
              src="../assets/img/AdminLTELogo.png"
              alt="TemanBulu Logo"
              class="brand-image opacity-75 shadow"
            /> <!-- gambar logo -->
            <span class="brand-text fw-light">TemanBulu</span> <!-- nama aplikasi -->
          </a> <!-- tutup link -->
        </div> <!-- tutup tempat logo -->
        <!--end::Sidebar Brand--> <!-- selesai logo -->

        <!--begin::Sidebar Wrapper--> <!-- awal isi menu samping -->
        <div class="sidebar-wrapper"> <!-- pembungkus isi menu -->
          <nav class="mt-2" aria-label="Main navigation"> <!-- area navigasi -->

            <!--begin::Sidebar Menu--> <!-- awal daftar menu -->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            > <!-- daftar menu yang tersusun ke bawah -->

              <li class="nav-header">MENU UTAMA</li> <!-- judul kelompok menu -->

              <li class="nav-item"> <!-- item menu -->
                <a href="./?page=dashboard" class="nav-link <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : '' ?>"> <!-- menu Dashboard, menyala kalau halaman itu sedang dibuka -->
                  <i class="nav-icon bi bi-speedometer2"></i> <!-- ikon speedometer -->
                  <p>Dashboard</p> <!-- tulisan menu -->
                </a> <!-- tutup link -->
              </li> <!-- tutup item -->

              <li class="nav-header">ADOPSI HEWAN</li> <!-- judul kelompok menu -->

              <li class="nav-item"> <!-- item menu -->
                <a href="./?page=katalog" class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'katalog') ? 'active' : '' ?>"> <!-- menu Katalog, menyala kalau sedang dibuka -->
                  <i class="nav-icon bi bi-grid"></i> <!-- ikon kotak-kotak -->
                  <p>Katalog Hewan</p> <!-- tulisan menu -->
                </a> <!-- tutup link -->
              </li> <!-- tutup item -->

              <li class="nav-item"> <!-- item menu -->
                <a href="./?page=hewan&aksi=titip" class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'hewan') ? 'active' : '' ?>"> <!-- menu Titip Adopsi, menyala kalau halaman hewan sedang dibuka -->
                  <i class="nav-icon bi bi-plus-circle"></i> <!-- ikon tanda tambah -->
                  <p>Titip Adopsi</p> <!-- tulisan menu -->
                </a> <!-- tutup link -->
              </li> <!-- tutup item -->

              <li class="nav-header">AKTIVITAS SAYA</li> <!-- judul kelompok menu -->

              <li class="nav-item"> <!-- item menu -->
                <a href="./?page=riwayat" class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'riwayat') ? 'active' : '' ?>"> <!-- menu Riwayat, menyala kalau sedang dibuka -->
                  <i class="nav-icon bi bi-clock-history"></i> <!-- ikon jam -->
                  <p>Riwayat Saya</p> <!-- tulisan menu -->
                </a> <!-- tutup link -->
              </li> <!-- tutup item -->

            </ul> <!-- tutup daftar menu -->
            <!--end::Sidebar Menu--> <!-- selesai daftar menu -->

            <!-- Docs CTA (bottom of sidebar) --> <!-- info di bagian bawah menu samping -->
            <div class="p-3 mt-3 border-top border-secondary border-opacity-25"> <!-- kotak dengan garis pemisah di atas -->
              <label style="color: white">TemanBulu Ver 1.0</label> <!-- tulisan versi aplikasi -->
            </div> <!-- tutup kotak -->

          </nav> <!-- tutup navigasi -->
        </div> <!-- tutup pembungkus -->
        <!--end::Sidebar Wrapper--> <!-- selesai isi menu -->

      </aside> <!-- tutup menu samping -->
      <!--end::Sidebar--> <!-- selesai menu samping -->

      <!--begin::App Main--> <!-- awal isi utama -->
      <main class="app-main"> <!-- area isi yang berganti-ganti sesuai menu -->
        <?php // mulai PHP
        require_once 'route.php'; // panggil file pengatur halaman mana yang ditampilkan
        ?> <!-- selesai PHP -->
      </main> <!-- tutup area isi -->
      <!--end::App Main--> <!-- selesai isi utama -->

      <!--begin::Footer--> <!-- awal bagian bawah -->
      <footer class="app-footer"> <!-- footer halaman -->
        <div class="float-end d-none d-sm-inline"> <!-- teks di kanan, disembunyikan di layar kecil -->
          Setiap Hewan Berhak Punya Rumah <!-- slogan -->
        </div> <!-- tutup teks kanan -->

        <strong> <!-- teks tebal -->
          Copyright &copy; 2026&nbsp; <!-- tahun hak cipta -->
          <a href="../index.php" class="text-decoration-none">TemanBulu</a>. <!-- link ke halaman depan -->
        </strong> <!-- tutup teks tebal -->
        All rights reserved. <!-- keterangan hak cipta -->
      </footer> <!-- tutup footer -->
      <!--end::Footer--> <!-- selesai bagian bawah -->

    </div> <!-- tutup pembungkus seluruh halaman -->
    <!--end::App Wrapper--> <!-- selesai pembungkus aplikasi -->

    <!--begin::Script--> <!-- awal kumpulan skrip -->

    <!--begin::Third Party Plugin(OverlayScrollbars)--> <!-- awal skrip scrollbar -->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script> <!-- muat plugin scrollbar -->
    <!--end::Third Party Plugin(OverlayScrollbars)--> <!-- selesai -->

    <!--begin::Required Plugin(popperjs for Bootstrap 5)--> <!-- awal skrip Popper -->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script> <!-- bantu mengatur posisi menu yang muncul -->
    <!--end::Required Plugin(popperjs for Bootstrap 5)--> <!-- selesai -->

    <!--begin::Required Plugin(Bootstrap 5)--> <!-- awal skrip Bootstrap -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script> <!-- supaya dropdown dan komponen lain berfungsi -->
    <!--end::Required Plugin(Bootstrap 5)--> <!-- selesai -->

    <!--begin::Required Plugin(AdminLTE)--> <!-- awal skrip AdminLTE -->
    <script src="../assets/js/adminlte.js"></script> <!-- fungsi bawaan template, misalnya buka/tutup menu samping -->
    <!--end::Required Plugin(AdminLTE)--> <!-- selesai -->

    <!--begin::OverlayScrollbars Configure--> <!-- awal pengaturan scrollbar -->
    <script> // mulai skrip
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper'; // penanda elemen menu samping
      const Default = { // pengaturan bawaan scrollbar
        scrollbarTheme: 'os-theme-light', // warna scrollbar terang
        scrollbarAutoHide: 'leave', // sembunyi saat kursor keluar
        scrollbarClickScroll: true, // bisa diklik untuk menggulir
      }; // tutup pengaturan

      document.addEventListener('DOMContentLoaded', function () { // jalankan setelah halaman selesai dimuat
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER); // cari elemen menu samping

        const isMobile = window.innerWidth <= 992; // anggap HP/tablet kalau lebar layar 992px ke bawah

        if ( // kalau
          sidebarWrapper && // menu sampingnya ada,
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && // plugin scrollbar sudah termuat,
          !isMobile // dan bukan di HP
        ) { // maka
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, { // pasang scrollbar di menu samping
            scrollbars: { // pengaturannya
              theme: Default.scrollbarTheme, // warna
              autoHide: Default.scrollbarAutoHide, // cara sembunyi otomatis
              clickScroll: Default.scrollbarClickScroll, // bisa diklik
            }, // tutup pengaturan scrollbar
          }); // tutup pemasangan
        } // selesai cek
      }); // selesai
    </script> <!-- tutup skrip -->
    <!--end::OverlayScrollbars Configure--> <!-- selesai -->

    <!--begin::Color Mode Toggle--> <!-- awal pengganti mode warna -->
    <!-- Color mode switcher is handled by AdminLTE adminlte.js --> <!-- catatan: ganti tema sudah diurus oleh adminlte.js -->
    <!--end::Color Mode Toggle--> <!-- selesai -->

    <!--end::Script--> <!-- akhir kumpulan skrip -->
  </body> <!-- tutup isi halaman -->
  <!--end::Body--> <!-- akhir body -->
</html> <!-- akhir halaman -->