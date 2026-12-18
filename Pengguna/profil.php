<?php // mulai kode PHP

$id = $_SESSION['id']; // ambil id user yang sedang login

$data = $db->get("users", ["id" => $id]); // ambil data user dari tabel users

$pesan = ""; // tempat menyimpan pesan
$jenis_pesan = "danger"; // warna pesan awal merah

if (isset($_POST['simpan'])) { // kalau tombol simpan diklik

    $nama = trim($_POST['nama'] ?? ''); // ambil nama dan buang spasi di awal dan akhir
    $username = trim($_POST['username'] ?? ''); // ambil username dan buang spasi

    $password_lama = $_POST['password_lama'] ?? ''; // ambil password lama
    $password_baru = $_POST['password_baru'] ?? ''; // ambil password baru
    $konfirmasi = $_POST['konfirmasi'] ?? ''; // ambil konfirmasi password baru

    if ($nama == "" || $username == "") { // kalau nama atau username kosong

        $pesan = "Nama dan username wajib diisi!"; // tampilkan peringatan

    } else { // kalau nama dan username sudah diisi

        // CEK APAKAH USERNAME SUDAH DIGUNAKAN USER LAIN
        $cek = $db->sql("
            SELECT id
            FROM users
            WHERE username = ?
            AND id != ?
        ", [$username, $id]);

        if (count($cek) > 0) { // kalau username sudah dipakai orang lain

            $pesan = "Username sudah digunakan!"; // tampilkan peringatan

        } else { // kalau username belum digunakan orang lain

            // MENYIAPKAN DATA YANG AKAN DIUBAH
            $ubah = [

                "nama" => $nama, // nama baru
                "username" => $username // username baru

            ];

            // MEMERIKSA APAKAH PENGGUNA INGIN MENGGANTI PASSWORD
            if (
                $password_baru != "" ||
                $password_lama != "" ||
                $konfirmasi != ""
            ) {

                if (
                    $password_lama == "" ||
                    $password_baru == "" ||
                    $konfirmasi == ""
                ) { // kalau salah satu kolom password belum diisi

                    $pesan = "Isi semua kolom password untuk mengganti password!";

                } elseif (md5($password_lama) != $data['password']) { // kalau password lama tidak cocok

                    $pesan = "Password lama tidak sesuai!";

                } elseif ($password_baru != $konfirmasi) { // kalau password baru dan konfirmasi berbeda

                    $pesan = "Konfirmasi password baru tidak sesuai!";

                } elseif (strlen($password_baru) < 6) { // kalau password baru kurang dari 6 karakter

                    $pesan = "Password baru minimal 6 karakter!";

                } else { // kalau semua pemeriksaan password berhasil

                    $ubah['password'] = md5($password_baru); // masukkan password baru dalam bentuk MD5

                }

            } // selesai pemeriksaan password


            // MENYIMPAN PERUBAHAN PROFIL
            if ($pesan == "") { // kalau tidak ada masalah

                try { // mulai proses penyimpanan

                    $db->save("users", $ubah, [
                        "id" => $id // hanya mengubah data user yang sedang login
                    ]);

                    $_SESSION['nama'] = $nama; // perbarui nama di session
                    $_SESSION['username'] = $username; // perbarui username di session

                    // tampilkan popup berhasil dan kembali ke halaman profil
                    echo "<script>
                        alert('Profil berhasil diperbarui!');
                        window.location='./?page=profil';
                    </script>";

                    exit; // hentikan program

                } catch (PDOException $e) { // kalau terjadi kesalahan database

                    $pesan = "Profil gagal diperbarui. Silakan coba kembali.";

                } // selesai proses penyimpanan

            } // selesai pemeriksaan pesan

        } // selesai pemeriksaan username

    } // selesai pemeriksaan nama dan username

    // AMBIL ULANG DATA USER SETELAH PROSES
    $data = $db->get("users", ["id" => $id]);

} // selesai proses tombol simpan

?>

<!-- BAGIAN JUDUL HALAMAN -->
<div class="app-content-header">

    <div class="container-fluid">

        <h3 class="mb-1">Profil Pengguna</h3>

        <p class="text-secondary mb-0">
            Kelola informasi akun dan password kamu.
        </p>

    </div>

</div>


<!-- BAGIAN ISI HALAMAN -->
<div class="app-content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-8">

                <div class="card">

                    <!-- KEPALA KARTU -->
                    <div class="card-header">

                        <h5 class="card-title mb-0">

                            <i class="bi bi-person-circle me-2"></i>
                            Profil Pengguna

                        </h5>

                    </div>


                    <!-- ISI KARTU -->
                    <div class="card-body">

                        <!-- MENAMPILKAN PESAN -->
                        <?php if ($pesan != "") { ?>

                            <div class="alert alert-<?= $jenis_pesan ?>">

                                <?= htmlspecialchars($pesan) ?>

                            </div>

                        <?php } ?>


                        <!-- FORMULIR PROFIL -->
                        <form method="POST">

                            <!-- INFORMASI AKUN -->
                            <h5 class="mb-3">

                                <i class="bi bi-person me-2"></i>
                                Informasi Akun

                            </h5>


                            <!-- NAMA LENGKAP -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    name="nama"
                                    class="form-control"
                                    value="<?= htmlspecialchars($_POST['nama'] ?? $data['nama']) ?>"
                                    required
                                >

                            </div>


                            <!-- USERNAME -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Username
                                </label>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    value="<?= htmlspecialchars($_POST['username'] ?? $data['username']) ?>"
                                    required
                                >

                            </div>


                            <!-- ROLE PENGGUNA -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Role
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="<?= htmlspecialchars($data['role']) ?>"
                                    readonly
                                >

                            </div>


                            <hr>


                            <!-- BAGIAN GANTI PASSWORD -->
                            <h5 class="mb-3">

                                <i class="bi bi-lock me-2"></i>
                                Ganti Password

                            </h5>


                            <p class="text-muted">

                                Kosongkan semua kolom password jika tidak ingin menggantinya.

                            </p>


                            <!-- PASSWORD LAMA -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Password Lama
                                </label>

                                <input
                                    type="password"
                                    name="password_lama"
                                    class="form-control"
                                    placeholder="Masukkan password lama"
                                >

                            </div>


                            <!-- PASSWORD BARU -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Password Baru
                                </label>

                                <input
                                    type="password"
                                    name="password_baru"
                                    class="form-control"
                                    placeholder="Masukkan password baru"
                                >

                                <small class="text-muted">
                                    Password minimal 6 karakter.
                                </small>

                            </div>


                            <!-- KONFIRMASI PASSWORD -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Konfirmasi Password Baru
                                </label>

                                <input
                                    type="password"
                                    name="konfirmasi"
                                    class="form-control"
                                    placeholder="Ulangi password baru"
                                >

                            </div>


                            <!-- TOMBOL SIMPAN -->
                            <button
                                type="submit"
                                name="simpan"
                                value="1"
                                class="btn btn-primary"
                            >

                                <i class="bi bi-save me-1"></i>
                                Simpan Perubahan

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>