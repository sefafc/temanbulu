<?php

$p = isset($_GET['page']) ? $_GET['page'] : 'dashboard'; // Mengambil nilai page dari URL, jika tidak ada maka halaman dashboard yang dibuka.

switch ($p) { // Memeriksa halaman yang diminta berdasarkan nilai variabel $p.

    case 'dashboard': // Jika halaman yang diminta adalah dashboard.
        require_once 'dashboard.php'; // Memanggil file dashboard.php.
        break; // Menghentikan pemeriksaan switch.

    case 'hewan': // Jika halaman yang diminta adalah data hewan.
        require_once 'hewan.php'; // Memanggil file hewan.php.
        break; // Menghentikan pemeriksaan switch.

    case 'kategori': // Jika halaman yang diminta adalah kategori hewan.
        require_once 'kategori.php'; // Memanggil file kategori.php.
        break; // Menghentikan pemeriksaan switch.

    case 'permintaan': // Jika halaman yang diminta adalah pengelolaan permintaan.
        require_once 'permintaan.php'; // Memanggil file permintaan.php.
        break; // Menghentikan pemeriksaan switch.

    case 'laporan': // Jika halaman yang diminta adalah laporan.
        require_once 'laporan.php'; // Memanggil file laporan.php.
        break; // Menghentikan pemeriksaan switch.

    default: // Jika halaman yang diminta tidak tersedia.
        require_once 'dashboard.php'; // Kembali menampilkan halaman dashboard.
        break; // Menghentikan pemeriksaan switch.
}
?>