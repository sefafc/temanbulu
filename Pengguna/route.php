<?php // mulai kode PHP

$p = $_GET['page'] ?? 'dashboard'; // ambil nama halaman dari URL, kalau tidak ada dianggap dashboard

switch ($p) { // pilih tindakan sesuai nama halamannya

    case 'dashboard': // kalau yang diminta dashboard
        require_once 'dashboard.php'; // tampilkan isi dashboard
        break; // selesai, jangan lanjut ke bawah

    case 'katalog': // kalau yang diminta katalog
        require_once 'katalog.php'; // tampilkan daftar hewan
        break; // selesai

    case 'hewan': // kalau yang diminta halaman hewan
        require_once 'hewan.php'; // tampilkan detail hewan atau form titip
        break; // selesai

    case 'pengajuan': // kalau yang diminta pengajuan
        require_once 'pengajuan.php'; // tampilkan form pengajuan adopsi
        break; // selesai

    case 'riwayat': // kalau yang diminta riwayat
        require_once 'riwayat.php'; // tampilkan riwayat user
        break; // selesai

    case 'profil': // kalau yang diminta profil
        require_once 'profil.php'; // tampilkan profil user
        break; // selesai

    default: // kalau nama halamannya tidak dikenal
        require_once 'dashboard.php'; // tampilkan dashboard saja
        break; // selesai

} // selesai memilih halaman

?> <!-- selesai kode PHP -->