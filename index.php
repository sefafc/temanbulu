
<?php
session_start();
error_reporting(0);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TemanBulu</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Source Sans 3', sans-serif;
            color: #594b4b;
            overflow-x: hidden;
        }

        .hero {
            position: relative;
            width: 100%;
            min-height: 100vh;
            padding: 25px 7% 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-image: url('assets/img2/3.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .bagian-utama {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            max-width: 800px;
        }

        .deskripsi {
            position: relative;
            z-index: 3;
            pointer-events: auto;
        }

        .deskripsi h2 {
            font-size: 52px;
            font-weight: bold;
            line-height: 1.2;
            color: #fff;
            margin-bottom: 20px;
            text-shadow: 0 3px 14px rgba(0,0,0,.55);
        }

        .deskripsi p {
            font-size: 18px;
            color: #fff;
            line-height: 1.8;
            margin-bottom: 30px;
            text-shadow: 0 2px 10px rgba(0,0,0,.55);
        }

        .btn-temanbulu,
        .btn-daftar {
            position: relative;
            z-index: 10;
            pointer-events: auto;
            cursor: pointer;
            background: #b77b91;
            border: 2px solid #b77b91;
            color: white;
            border-radius: 25px;
            padding: 12px 36px;
            text-decoration: none;
            display: inline-block;
            margin-right: 8px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-temanbulu:hover,
        .btn-daftar:hover {
            background: #a5687f;
            border-color: #a5687f;
            color: white;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 20px 6% 50px;
            }

            .deskripsi h2 {
                font-size: 32px;
            }

            .deskripsi p {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <div class="hero">

        <div class="bagian-utama">

            <div class="deskripsi">

                <h2>Setiap Hewan Berhak Punya Rumah.</h2>

                <p>
                    TemanBulu menghubungkan hewan yang membutuhkan rumah
                    dengan orang-orang yang ingin memberikan kasih sayang
                    melalui adopsi.
                </p>

                <a href="login.php" class="btn-temanbulu">
                    Login
                </a>

                <a href="daftar.php" class="btn-daftar">
                    Daftar
                </a>

            </div>

        </div>

    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>