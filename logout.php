<?php // mulai kode PHP
session_start(); // buka session yang sedang aktif
session_destroy(); // hapus session, jadi user dianggap sudah keluar
header("location: ./"); // balik ke halaman depan
exit; // hentikan program
?> <!-- selesai kode PHP -->