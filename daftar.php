<?php // mulai kode PHP
session_start(); // nyalakan session

require_once 'config.php'; // panggil file pengaturan database
$db = new Database(); // buat koneksi ke database

if (isset($_POST['cdaftar'])) { // kalau tombol daftar sudah diklik
    $nama = $_POST['tnama']; // ambil nama
    $username = $_POST['tuser']; // ambil username
    $password = md5($_POST['tpass']); // ambil password, langsung diacak dengan MD5

    $ada = $db->countWhere("users", ['username' => $username]); // hitung ada berapa user dengan username itu

    if ($ada == 0) { // kalau belum ada yang pakai
        $data = [ // siapkan data akun baru
            'nama' => $nama, // nama
            'username' => $username, // username
            'password' => $password, // password yang sudah diacak
            'role' => 'pengguna' // semua pendaftar otomatis jadi pengguna biasa
        ]; // selesai menyiapkan

        $simpan = $db->insert("users", $data); // simpan ke tabel users

        if ($simpan == 1) { // kalau berhasil disimpan
            header("location: login.php"); // pindah ke halaman login
            exit; // hentikan program
        } else { // kalau gagal
            $pesan = "Pendaftaran gagal!"; // isi pesan gagal
        } // selesai cek hasil simpan
    } else { // kalau username sudah ada
        $pesan = "Username sudah digunakan!"; // isi pesan peringatan
    } // selesai cek username
} // selesai proses daftar
?> <!-- selesai kode PHP -->

<!DOCTYPE html> <!-- ini dokumen HTML5 -->
<html lang="id"> <!-- awal halaman, bahasanya Indonesia -->
<head> <!-- bagian kepala (pengaturan halaman) -->
    <meta charset="UTF-8"> <!-- huruf UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- lebar halaman mengikuti layar HP -->
    <title>Daftar - TemanBulu</title> <!-- judul di tab browser -->
    <link rel="stylesheet" href="assets/css/adminlte.css"> <!-- file tampilan AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> <!-- kumpulan ikon Bootstrap -->

    <style> /* awal pengaturan tampilan (CSS) */
        body { /* tampilan seluruh halaman */
            min-height: 100vh; /* tinggi minimal setinggi layar */
            background: linear-gradient(135deg, #fffaf7, #f5e5eb, #fcefe9); /* latar gradasi warna krem dan merah muda */
            font-family: sans-serif; /* jenis huruf */
            color: #594b4b; /* warna tulisan cokelat */
            display: flex; /* pakai susunan flex */
            justify-content: center; /* posisi di tengah secara mendatar */
            align-items: center; /* posisi di tengah secara tegak */
            padding: 25px; /* jarak dari tepi */
        }

        .daftar-box { /* kotak pendaftaran */
            width: 420px; /* lebarnya 420px */
            max-width: 100%; /* tapi tidak melebihi layar */
        }

        .logo { /* tulisan logo */
            text-align: center; /* rata tengah */
            color: #b77b91; /* warna merah muda */
            font-size: 32px; /* ukuran huruf besar */
            font-weight: bold; /* huruf tebal */
            margin-bottom: 20px; /* jarak di bawahnya */
        }

        .card-body { /* isi kartu */
            padding: 35px; /* jarak di dalam kotak */
            border-radius: 18px; /* sudut membulat */
            background: white; /* latar putih */
            box-shadow: 0 12px 40px rgba(183,123,145,.16); /* bayangan lembut */
        }

        .form-control { /* kotak isian */
            height: 45px; /* tingginya */
            border-radius: 10px; /* sudut membulat */
            border: 1px solid #ead6dd; /* garis tepi merah muda pucat */
        }

        .form-group { /* tiap kelompok isian */
            margin-bottom: 18px; /* jarak antar isian */
        }

        .btn-daftar { /* tombol daftar */
            width: 100%; /* selebar kotak */
            height: 45px; /* tingginya */
            border: none; /* tanpa garis tepi */
            border-radius: 10px; /* sudut membulat */
            background: #b77b91; /* warna tombol */
            color: white; /* tulisan putih */
            font-weight: bold; /* huruf tebal */
        }

        .btn-daftar:hover { /* saat kursor di atas tombol */
            background: #a5687f; /* warnanya jadi lebih gelap */
        }

        a { /* semua link */
            color: #b77b91; /* warna merah muda */
            text-decoration: none; /* tanpa garis bawah */
        }

        .text-center { /* tulisan yang rata tengah */
            margin-top: 20px; /* diberi jarak di atasnya */
        }
    </style> <!-- selesai CSS -->
</head> <!-- tutup bagian kepala -->

<body> <!-- bagian yang tampil di layar -->
    <div class="daftar-box"> <!-- pembungkus utama -->

        <div class="logo">TemanBulu</div> <!-- logo aplikasi -->

        <div class="card border-0"> <!-- kartu tanpa garis tepi -->
            <div class="card-body"> <!-- isi kartu -->

                <h4 class="text-center mb-3">Buat Akun Baru</h4> <!-- judul formulir -->
                <p class="text-center text-muted"> <!-- teks abu-abu di tengah -->
                    Bergabunglah bersama TemanBulu! <!-- kalimat ajakan -->
                </p> <!-- tutup paragraf -->

                <?php if (isset($pesan)) { ?> <!-- kalau ada pesan error -->
                    <div class="alert alert-danger"> <!-- kotak peringatan merah -->
                        <?php echo $pesan; ?> <!-- tampilkan pesannya -->
                    </div> <!-- tutup kotak -->
                <?php } ?> <!-- selesai cek pesan -->

                <form method="post" action=""> <!-- mulai formulir, dikirim ke halaman ini sendiri -->

                    <div class="form-group"> <!-- kelompok nama -->
                        <label>Nama Lengkap</label> <!-- label -->
                        <input type="text" name="tnama"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            required> <!-- kotak nama, wajib diisi -->
                    </div> <!-- tutup kelompok -->

                    <div class="form-group"> <!-- kelompok username -->
                        <label>Username</label> <!-- label -->
                        <input type="text" name="tuser"
                            class="form-control"
                            placeholder="Buat username"
                            required> <!-- kotak username, wajib diisi -->
                    </div> <!-- tutup kelompok -->

                    <div class="form-group"> <!-- kelompok password -->
                        <label>Password</label> <!-- label -->
                        <input type="password" name="tpass"
                            class="form-control"
                            placeholder="Buat password"
                            required> <!-- kotak password, ketikan disembunyikan, wajib diisi -->
                    </div> <!-- tutup kelompok -->

                    <button type="submit" name="cdaftar"
                        class="btn-daftar"> <!-- tombol untuk mengirim pendaftaran -->
                        Daftar Sekarang <!-- tulisan di tombol -->
                    </button> <!-- tutup tombol -->

                </form> <!-- tutup formulir -->

                <div class="text-center"> <!-- bagian ajakan login -->
                    Sudah punya akun? <!-- pertanyaan -->
                    <a href="login.php">Masuk di sini</a> <!-- link ke halaman login -->
                </div> <!-- tutup bagian -->

            </div> <!-- tutup isi kartu -->
        </div> <!-- tutup kartu -->

        <div class="text-center text-muted"> <!-- tulisan kaki halaman -->
            © TemanBulu — Setiap Hewan Berhak Punya Rumah. <!-- isi tulisan -->
        </div> <!-- tutup -->

    </div> <!-- tutup pembungkus utama -->
</body> <!-- akhir isi halaman -->
</html> <!-- akhir halaman -->