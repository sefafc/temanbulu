<?php // mulai kode PHP

// Mengambil data hewan yang sudah disetujui dan tersedia
// ambil semua kolom hewan beserta nama kategorinya, hanya yang sudah disetujui
// dan masih tersedia, diurutkan dari yang paling baru
$data_hewan = $db->sql("
    SELECT
        hewan.*,
        kategori.nama_kategori
    FROM hewan
    INNER JOIN kategori
        ON hewan.kategori_id = kategori.id
    WHERE hewan.status = 'disetujui'
    AND hewan.ketersediaan = 'tersedia'
    ORDER BY hewan.id DESC
");

?> <!-- selesai kode PHP -->

<!-- Header Halaman --> <!-- judul bagian atas -->
<div class="app-content-header"> <!-- pembungkus judul halaman -->

    <div class="container-fluid"> <!-- wadah selebar layar -->

        <h3 class="mb-1">Katalog Hewan</h3> <!-- judul halaman -->

        <p class="text-secondary mb-0"> <!-- teks kecil warna abu-abu -->
            Temukan sahabat baru yang sedang menunggu rumah penuh kasih sayang. <!-- kalimat ajakan -->
        </p> <!-- tutup paragraf -->

    </div> <!-- tutup wadah -->

</div> <!-- tutup bagian judul -->


<!-- Konten --> <!-- bagian isi halaman -->
<div class="app-content"> <!-- pembungkus isi -->

    <div class="container-fluid"> <!-- wadah selebar layar -->

        <!-- Informasi --> <!-- kotak ajakan di atas daftar hewan -->
        <div class="card mb-4"> <!-- kotak kartu, ada jarak di bawahnya -->

            <div class="card-body"> <!-- isi kartu -->

                <div class="d-flex align-items-center"> <!-- ikon dan tulisan disusun menyamping, sejajar di tengah -->

                    <i class="bi bi-heart-fill fs-1 me-3"
                       style="color: #d98fa5;"></i> <!-- ikon hati besar warna merah muda -->

                    <div> <!-- pembungkus tulisan -->
                        <h5 class="fw-bold mb-1"> <!-- judul tebal -->
                            Berikan Mereka Rumah Baru <!-- isi judul -->
                        </h5> <!-- tutup judul -->

                        <p class="text-secondary mb-0"> <!-- teks abu-abu -->
                            Setiap hewan memiliki kesempatan untuk mendapatkan <!-- kalimat penjelasan -->
                            keluarga yang menyayanginya. <!-- lanjutan kalimat -->
                        </p> <!-- tutup paragraf -->
                    </div> <!-- tutup pembungkus tulisan -->

                </div> <!-- tutup susunan menyamping -->

            </div> <!-- tutup isi kartu -->

        </div> <!-- tutup kartu -->


        <!-- Daftar Hewan --> <!-- bagian daftar hewan -->
        <div class="row"> <!-- baris tempat kartu-kartu hewan berjejer -->

            <?php if (!empty($data_hewan)) { ?> <!-- kalau ada data hewannya -->

                <?php foreach ($data_hewan as $h) { ?> <!-- ulangi untuk setiap hewan -->

                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4"> <!-- lebar kartu: 4 per baris di layar besar, 3 di sedang, 2 di kecil -->

                        <div class="card h-100 shadow-sm"> <!-- kartu hewan, tingginya disamakan dan diberi bayangan -->

                            <?php if (!empty($h['foto'])) { ?> <!-- kalau hewan punya foto -->

                                <img
                                    src="../assets/img2/<?= htmlspecialchars($h['foto']) ?>"
                                    class="card-img-top"
                                    alt="<?= htmlspecialchars($h['nama_hewan']) ?>"
                                    style="height: 210px; object-fit: cover;"
                                > <!-- tampilkan foto hewan di atas kartu, tinggi 210px, tidak gepeng, nama hewan jadi teks pengganti -->

                            <?php } else { ?> <!-- kalau tidak ada foto -->

                                <div
                                    class="d-flex align-items-center justify-content-center bg-body-secondary"
                                    style="height: 210px;"
                                > <!-- kotak abu-abu pengganti foto, tinggi 210px -->
                                    <i class="bi bi-image fs-1 text-secondary"></i> <!-- ikon gambar kosong -->
                                </div> <!-- tutup kotak -->

                            <?php } ?> <!-- selesai cek foto -->


                            <div class="card-body"> <!-- bagian keterangan hewan -->

                                <span class="badge text-bg-success mb-2"> <!-- label kecil warna hijau -->
                                    Tersedia <!-- tulisan label -->
                                </span> <!-- tutup label -->

                                <h5 class="card-title fw-bold"> <!-- judul kartu, huruf tebal -->
                                    <?= htmlspecialchars($h['nama_hewan']) ?> <!-- tampilkan nama hewan -->
                                </h5> <!-- tutup judul -->

                                <p class="text-secondary mb-2"> <!-- baris kategori -->
                                    <i class="bi bi-tag me-1"></i> <!-- ikon label -->
                                    <?= htmlspecialchars($h['nama_kategori']) ?> <!-- tampilkan nama kategori -->
                                </p> <!-- tutup baris -->

                                <p class="text-secondary mb-2"> <!-- baris jenis kelamin -->
                                    <i class="bi bi-gender-ambiguous me-1"></i> <!-- ikon jenis kelamin -->
                                    <?= htmlspecialchars($h['jenis_kelamin']) ?> <!-- tampilkan jenis kelamin -->
                                </p> <!-- tutup baris -->

                                <p class="text-secondary mb-0"> <!-- baris lokasi -->
                                    <i class="bi bi-geo-alt me-1"></i> <!-- ikon penanda lokasi -->
                                    <?= htmlspecialchars($h['lokasi']) ?> <!-- tampilkan lokasi -->
                                </p> <!-- tutup baris -->

                            </div> <!-- tutup bagian keterangan -->


                            <div class="card-footer bg-white"> <!-- bagian bawah kartu, latar putih -->

                                <a
                                    href="./?page=hewan&id=<?= $h['id'] ?>"
                                    class="btn btn-primary w-100"
                                > <!-- tombol selebar kartu, menuju halaman detail sambil bawa id hewan -->
                                    Lihat Detail <!-- tulisan tombol -->
                                    <i class="bi bi-arrow-right ms-1"></i> <!-- ikon panah ke kanan -->
                                </a> <!-- tutup tombol -->

                            </div> <!-- tutup bagian bawah -->

                        </div> <!-- tutup kartu -->

                    </div> <!-- tutup kolom -->

                <?php } ?> <!-- selesai perulangan -->

            <?php } else { ?> <!-- kalau belum ada hewan sama sekali -->

                <div class="col-12"> <!-- kolom selebar penuh -->

                    <div class="card"> <!-- kotak kartu -->

                        <div class="card-body text-center p-5"> <!-- isi kartu, di tengah dengan jarak lega -->

                            <i class="bi bi-heart fs-1 text-secondary"></i> <!-- ikon hati kosong -->

                            <h5 class="mt-3"> <!-- judul pesan -->
                                Belum Ada Hewan Tersedia <!-- isi judul -->
                            </h5> <!-- tutup judul -->

                            <p class="text-secondary mb-0"> <!-- teks abu-abu -->
                                Saat ini belum ada hewan yang tersedia untuk <!-- isi pesan -->
                                diadopsi. Silakan kunjungi kembali nanti. <!-- lanjutan pesan -->
                            </p> <!-- tutup paragraf -->

                        </div> <!-- tutup isi kartu -->

                    </div> <!-- tutup kartu -->

                </div> <!-- tutup kolom -->

            <?php } ?> <!-- selesai cek data hewan -->

        </div> <!-- tutup baris daftar hewan -->

    </div> <!-- tutup wadah -->

</div> <!-- tutup bagian isi -->