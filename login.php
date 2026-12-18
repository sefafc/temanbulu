<?php // mulai kode PHP
session_start(); // nyalakan session
error_reporting(0); // sembunyikan semua pesan error

require_once 'config.php'; // panggil file pengaturan database
$db = new Database(); // buat koneksi ke database

if (isset($_SESSION['login'])) { // kalau ternyata sudah login
    if ($_SESSION['role'] == "admin") { // kalau dia admin
        header("location: ./Admin"); // langsung ke halaman admin
        exit; // hentikan program
    } elseif ($_SESSION['role'] == "pengguna") { // kalau dia pengguna
        header("location: ./pengguna"); // langsung ke halaman pengguna
        exit; // hentikan program
    } // selesai cek peran
} // selesai cek sudah login

if (isset($_POST['clogin'])) { // kalau tombol Masuk sudah diklik
    $user = $_POST['tuser']; // ambil username
    $pass = md5($_POST['tpass']); // ambil password, diacak dengan MD5

    $data = $db->get("users", ['username' => $user]); // cari user dengan username itu

    if ($data && $data['password'] == $pass) { // kalau user ada dan passwordnya cocok

        $_SESSION['login'] = true; // tandai sudah login
        $_SESSION['id'] = $data['id']; // simpan id user
        $_SESSION['nama'] = $data['nama']; // simpan nama
        $_SESSION['username'] = $data['username']; // simpan username
        $_SESSION['role'] = $data['role']; // simpan perannya

        if ($data['role'] == "admin") { // kalau admin
            $_SESSION['admin'] = true; // tandai sebagai admin
            header("location: ./Admin"); // pindah ke halaman admin
            exit; // hentikan program
        } elseif ($data['role'] == "pengguna") { // kalau pengguna biasa
            $_SESSION['pengguna'] = true; // tandai sebagai pengguna
            header("location: ./pengguna"); // pindah ke halaman pengguna
            exit; // hentikan program
        } // selesai cek peran

    } else { // kalau username tidak ada atau password salah
        $pesan = "Username atau password salah!"; // isi pesan error
    } // selesai cek login
} // selesai proses tombol Masuk
?> <!-- selesai kode PHP -->

<!doctype html> <!-- ini dokumen HTML5 -->
<html lang="id"> <!-- awal halaman, bahasanya Indonesia -->

<head> <!-- bagian kepala (pengaturan halaman) -->
    <meta charset="utf-8"> <!-- huruf UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- lebar halaman mengikuti layar HP -->
    <title>TemanBulu - Login</title> <!-- judul di tab browser -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"> <!-- jenis huruf Source Sans 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> <!-- kumpulan ikon Bootstrap -->
    <link rel="stylesheet" href="assets/css/adminlte.css"> <!-- file tampilan AdminLTE -->

    <style> /* awal pengaturan tampilan (CSS) */
        body.login-page { /* tampilan halaman login */
            min-height: 100vh; /* tinggi minimal setinggi layar */
            background: linear-gradient(135deg, #fffaf7, #f5e5eb, #fcefe9); /* latar gradasi krem dan merah muda */
            font-family: 'Source Sans 3', sans-serif; /* jenis huruf */
            color: #594b4b; /* warna tulisan */
            padding: 25px; /* jarak dari tepi */
            display: flex; /* pakai susunan flex */
            justify-content: center; /* tengah secara mendatar */
            align-items: center; /* tengah secara tegak */
        }

        .login-box { /* kotak login */
            width: 420px; /* lebarnya */
            max-width: 100%; /* tidak melebihi layar */
        }

        .login-logo { /* logo di atas */
            margin-bottom: 25px; /* jarak di bawahnya */
            font-size: 34px; /* ukuran huruf */
            font-weight: 700; /* huruf tebal */
            color: #b77b91; /* warna merah muda */
            letter-spacing: .5px; /* jarak antar huruf */
            text-align: center; /* rata tengah */
        }

        .login-logo a { /* link di logo */
            color: #b77b91; /* warna merah muda */
            text-decoration: none; /* tanpa garis bawah */
        }

        .login-logo small { /* slogan kecil di bawah logo */
            display: block; /* turun ke baris sendiri */
            font-size: 14px; /* huruf kecil */
            font-weight: 400; /* tidak tebal */
            color: #98858c; /* warna abu keunguan */
            margin-top: 5px; /* jarak di atasnya */
        }

        .login-card-body { /* isi kartu login */
            padding: 38px 35px; /* jarak di dalam kartu */
            border-radius: 18px; /* sudut membulat */
            background: rgba(255,255,255,.96); /* latar putih sedikit tembus */
            box-shadow: 0 12px 40px rgba(183,123,145,.16); /* bayangan lembut */
        }

        .login-box-msg { /* kalimat sambutan */
            padding: 0; /* tanpa jarak dalam */
            margin-bottom: 28px; /* jarak di bawahnya */
            font-size: 16px; /* ukuran huruf */
            color: #8c7a81; /* warna tulisan */
            text-align: center; /* rata tengah */
        }

        .form-label { /* tulisan label */
            font-weight: 600; /* agak tebal */
            color: #594b4b; /* warna tulisan */
            margin-bottom: 8px; /* jarak ke kotak isian */
        }

        .form-control { /* kotak isian */
            height: 48px; /* tingginya */
            border: 1px solid #ead6dd; /* garis tepi */
            border-radius: 10px 0 0 10px; /* membulat di sisi kiri saja */
            padding-left: 14px; /* jarak tulisan dari kiri */
            background: #fffdfd; /* warna latar */
        }

        .form-control:focus { /* saat kotak isian sedang diketik */
            border-color: #c58ca1; /* warna garis tepi */
            box-shadow: 0 0 0 .2rem rgba(183,123,145,.13); /* muncul cahaya halus di sekelilingnya */
        }

        .input-group-text { /* kotak ikon di samping isian */
            border: 1px solid #ead6dd; /* garis tepi */
            border-radius: 0 10px 10px 0; /* membulat di sisi kanan saja */
            background: #fff5f7; /* warna latar */
            color: #b77b91; /* warna ikon */
            padding: 0 15px; /* jarak kiri kanan */
        }

        .form-group { /* tiap kelompok isian */
            margin-bottom: 20px; /* jarak antar isian */
        }

        .btn-temanbulu { /* tombol Masuk */
            display: block; /* jadi satu baris penuh */
            position: relative; /* supaya urutan tumpukan bisa diatur */
            z-index: 10; /* berada di depan */
            pointer-events: auto; /* bisa diklik */
            cursor: pointer; /* kursor jadi bentuk tangan */
            width: 100%; /* selebar kotak */
            height: 48px; /* tingginya */
            border: none; /* tanpa garis tepi */
            border-radius: 10px; /* sudut membulat */
            background: #b77b91; /* warna tombol */
            color: white; /* tulisan putih */
            font-size: 16px; /* ukuran huruf */
            font-weight: 600; /* agak tebal */
            transition: .3s; /* perubahan warna dibuat halus */
            box-shadow: 0 5px 12px rgba(183,123,145,.2); /* bayangan tombol */
        }

        .btn-temanbulu:hover { /* saat kursor di atas tombol */
            background: #a5687f; /* warna lebih gelap */
            color: white; /* tulisan tetap putih */
        }

        .daftar { /* bagian ajakan daftar */
            margin-top: 25px; /* jarak di atasnya */
            text-align: center; /* rata tengah */
            color: #94858b; /* warna tulisan */
        }

        .daftar a { /* link daftar */
            color: #b77b91; /* warna merah muda */
            font-weight: 600; /* agak tebal */
            text-decoration: none; /* tanpa garis bawah */
        }

        .daftar a:hover { /* saat kursor di atas link */
            color: #a5687f; /* warna lebih gelap */
            text-decoration: underline; /* muncul garis bawah */
        }

        .kembali { /* link kembali ke beranda */
            display: block; /* jadi satu baris sendiri */
            margin-top: 20px; /* jarak di atasnya */
            text-align: center; /* rata tengah */
            color: #94858b; /* warna tulisan */
            text-decoration: none; /* tanpa garis bawah */
        }

        .kembali:hover { /* saat kursor di atasnya */
            color: #b77b91; /* jadi merah muda */
        }

        .login-footer { /* tulisan kaki halaman */
            text-align: center; /* rata tengah */
            margin-top: 22px; /* jarak di atasnya */
            color: #a4949a; /* warna tulisan */
            font-size: 13px; /* huruf kecil */
        }

        .alert { /* kotak pesan error */
            border-radius: 10px; /* sudut membulat */
            font-size: 14px; /* ukuran huruf */
        }

        @media(max-width: 480px) { /* khusus layar kecil (HP) */
            .login-card-body { /* isi kartu */
                padding: 30px 22px; /* jarak diperkecil */
            }

            .login-logo { /* logo */
                font-size: 29px; /* huruf diperkecil */
            }
        }
    </style> <!-- selesai CSS -->
</head> <!-- tutup bagian kepala -->

<body class="login-page"> <!-- bagian yang tampil di layar -->

    <div class="login-box"> <!-- pembungkus kotak login -->

        <div class="login-logo"> <!-- bagian logo -->
            <a href="index.php">TemanBulu</a> <!-- klik logo untuk ke beranda -->
            <small>Setiap Hewan Berhak Punya Rumah.</small> <!-- slogan -->
        </div> <!-- tutup bagian logo -->

        <div class="card border-0"> <!-- kartu tanpa garis tepi -->
            <div class="card-body login-card-body"> <!-- isi kartu -->

                <p class="login-box-msg"> <!-- paragraf sambutan -->
                    Selamat datang kembali! Silakan masuk ke akun kamu. <!-- isi sambutan -->
                </p> <!-- tutup paragraf -->

                <form action="login.php" method="post"> <!-- mulai formulir, dikirim ke login.php -->

                    <div class="form-group"> <!-- kelompok username -->
                        <label class="form-label">Username</label> <!-- label -->

                        <div class="input-group"> <!-- isian dan ikon digabung -->
                            <input
                                type="text"
                                name="tuser"
                                class="form-control"
                                placeholder="Masukkan username"
                                required
                            > <!-- kotak ketik username, wajib diisi -->

                            <span class="input-group-text"> <!-- kotak ikon -->
                                <i class="bi bi-person"></i> <!-- ikon orang -->
                            </span> <!-- tutup kotak ikon -->
                        </div> <!-- tutup gabungan -->
                    </div> <!-- tutup kelompok -->

                    <div class="form-group"> <!-- kelompok password -->
                        <label class="form-label">Password</label> <!-- label -->

                        <div class="input-group"> <!-- isian dan ikon digabung -->
                            <input
                                type="password"
                                name="tpass"
                                class="form-control"
                                placeholder="Masukkan password"
                                required
                            > <!-- kotak ketik password, ketikan disembunyikan, wajib diisi -->

                            <span class="input-group-text"> <!-- kotak ikon -->
                                <i class="bi bi-lock"></i> <!-- ikon gembok -->
                            </span> <!-- tutup kotak ikon -->
                        </div> <!-- tutup gabungan -->
                    </div> <!-- tutup kelompok -->

                    <?php if (isset($pesan)) { ?> <!-- kalau ada pesan error -->
                        <div class="alert alert-danger"> <!-- kotak peringatan merah -->
                            <i class="bi bi-exclamation-circle me-1"></i> <!-- ikon tanda seru -->
                            <?php echo $pesan; ?> <!-- tampilkan pesannya -->
                        </div> <!-- tutup kotak -->
                    <?php } ?> <!-- selesai cek pesan -->

                    <input
                        type="submit"
                        class="btn-temanbulu"
                        value="Masuk"
                        name="clogin"
                    > <!-- tombol "Masuk" untuk mengirim formulir -->

                </form> <!-- tutup formulir -->

                <div class="daftar"> <!-- bagian daftar -->
                    Belum punya akun? <!-- pertanyaan -->
                    <a href="daftar.php">Daftar sekarang</a> <!-- link ke halaman daftar -->
                </div> <!-- tutup bagian -->

                <a href="index.php" class="kembali"> <!-- link ke beranda -->
                    <i class="bi bi-arrow-left"></i> <!-- ikon panah kiri -->
                    Kembali ke Beranda <!-- tulisan link -->
                </a> <!-- tutup link -->

            </div> <!-- tutup isi kartu -->
        </div> <!-- tutup kartu -->

        <div class="login-footer"> <!-- kaki halaman -->
            © TemanBulu - Semua Hewan Berhak Dicintai <!-- isi tulisan -->
        </div> <!-- tutup -->

    </div> <!-- tutup pembungkus -->

    <script src="assets/js/bootstrap.bundle.min.js"></script> <!-- fungsi JavaScript Bootstrap -->

</body> <!-- akhir isi halaman -->
</html> <!-- akhir halaman -->