<!-- Membuat bagian utama halaman dashboard. -->
<main class="app-main">

    <!-- Membuat bagian header atau judul halaman. -->
    <div class="app-content-header">

        <!-- Membuat container agar isi header tertata rapi. -->
        <div class="container-fluid">

            <!-- Membuat baris untuk judul dan breadcrumb. -->
            <div class="row">

                <!-- Membuat kolom judul halaman di sebelah kiri. -->
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Selamat Datang Admin...</h1> <!-- Menampilkan judul dashboard. -->
                </div>

                <!-- Membuat kolom breadcrumb di sebelah kanan. -->
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb"> <!-- Membuat navigasi posisi halaman. -->
                        <ol class="breadcrumb float-sm-end"> <!-- Mengatur breadcrumb agar berada di sebelah kanan. -->
                            <li class="breadcrumb-item">
                                <a href="./">Home</a> <!-- Tautan menuju halaman utama admin. -->
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Dashboard <!-- Menandai halaman yang sedang dibuka. -->
                            </li>
                        </ol>
                    </nav>
                </div>

            </div>
        </div>
    </div>

    <!-- Membuat bagian isi utama dashboard. -->
    <div class="app-content">

        <!-- Membuat container untuk menampung isi dashboard. -->
        <div class="container-fluid">

            <!-- Membuat baris untuk menampung kartu dashboard. -->
            <div class="row">

                <!-- Membuat kolom yang memenuhi seluruh lebar halaman. -->
                <div class="col-12">

                    <!-- Membuat kartu informasi dashboard. -->
                    <div class="card">

                        <!-- Membuat bagian atas kartu. -->
                        <div class="card-header">

                            <h3 class="card-title">Selamat Datang di TemanBulu</h3> <!-- Menampilkan judul kartu. -->

                            <!-- Menyediakan tombol pengaturan kartu. -->
                            <div class="card-tools">

                                <!-- Membuat tombol untuk mengecilkan atau membuka kartu. -->
                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-collapse"
                                    aria-label="Collapse card"
                                >
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i> <!-- Ikon untuk membuka kartu. -->
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i> <!-- Ikon untuk mengecilkan kartu. -->
                                </button>

                                <!-- Membuat tombol untuk menghapus kartu dari tampilan. -->
                                <button
                                    type="button"
                                    class="btn btn-tool"
                                    data-lte-toggle="card-remove"
                                    aria-label="Remove card"
                                >
                                    <i class="bi bi-x-lg"></i> <!-- Menampilkan ikon silang. -->
                                </button>

                            </div>
                        </div>

                        <!-- Membuat bagian isi kartu. -->
                        <div class="card-body">

                            <h5>Halo, Admin!</h5> <!-- Menampilkan sapaan kepada admin. -->

                            <p>
                                Selamat datang di halaman Dashboard TemanBulu.
                                Mari wujudkan lebih banyak kesempatan bagi hewan
                                untuk mendapatkan rumah yang nyaman, aman, dan
                                penuh kasih sayang. <!-- Menampilkan pesan selamat datang. -->
                            </p>

                        </div>

                        <!-- Membuat bagian bawah kartu. -->
                        <div class="card-footer">

                            <i class="bi bi-heart-fill text-danger me-1"></i> <!-- Menampilkan ikon hati berwarna merah. -->

                            TemanBulu — Setiap Hewan Berhak Punya Rumah. <!-- Menampilkan slogan website. -->

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

</main>