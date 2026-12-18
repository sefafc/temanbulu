<?php // Mulai kode PHP

class Database // Cetakan Database untuk mengelola koneksi dan perintah database.
{
    private $db = ""; // Tempat menyimpan koneksi database.
    private $servername = "sql212.infinityfree.com"; // Alamat server database.
    private $username = "if0_43728256"; // Username database.
    private $password = "sefafc123"; // Password database.
    private $dbname = "if0_43728256_temanbuludb"; // Nama database TemanBulu.
    private $port = "3306"; // Nomor port MySQL.

    public function __construct() // Otomatis berjalan saat objek Database dibuat.
    {
        try { // Mencoba membuat koneksi database.

            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Menampilkan error jika query bermasalah.
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Mengatur hasil query berbentuk array asosiatif.

        } catch (PDOException $e) { // Menangkap kesalahan koneksi.

            die("Koneksi database gagal: " . $e->getMessage()); // Menghentikan program jika koneksi gagal.
        }
    }

    public function show($tabel) // Mengambil semua data dari tabel.
    {
        $query = $this->db->prepare("SELECT * FROM $tabel"); // Menyiapkan query SELECT.
        $query->execute(); // Menjalankan query.

        return $query->fetchAll(); // Mengembalikan seluruh data.
    }

    public function getWhere($tabel, $where) // Mengambil banyak data berdasarkan kondisi.
    {
        if (empty($where)) { // Memeriksa apakah kondisi kosong.
            return $this->show($tabel); // Mengambil semua data jika kondisi kosong.
        }

        $setCondition = []; // Menampung bagian kondisi SQL.
        $values = []; // Menampung nilai parameter.

        foreach ($where as $key => $value) { // Mengulang setiap kondisi.
            $setCondition[] = $key . " = ?"; // Membuat kondisi dengan tanda tanya.
            $values[] = $value; // Menyimpan nilai parameter.
        }

        $condition = implode(" AND ", $setCondition); // Menggabungkan kondisi menggunakan AND.

        $query = $this->db->prepare(
            "SELECT * FROM $tabel WHERE $condition"
        );

        $query->execute($values); // Menjalankan query dengan parameter.

        return $query->fetchAll(); // Mengembalikan semua data yang cocok.
    }

    public function get($tabel, $where) // Mengambil satu data berdasarkan kondisi.
    {
        if (empty($where)) { // Memeriksa apakah kondisi kosong.
            return false; // Membatalkan jika kondisi kosong.
        }

        $setCondition = []; // Menampung bagian kondisi SQL.
        $values = []; // Menampung nilai parameter.

        foreach ($where as $key => $value) { // Mengulang setiap kondisi.
            $setCondition[] = $key . " = ?"; // Membuat kondisi dengan tanda tanya.
            $values[] = $value; // Menyimpan nilai parameter.
        }

        $condition = implode(" AND ", $setCondition); // Menggabungkan kondisi menggunakan AND.

        $query = $this->db->prepare(
            "SELECT * FROM $tabel WHERE $condition LIMIT 1"
        );

        $query->execute($values); // Menjalankan query dengan parameter.

        return $query->fetch(); // Mengembalikan satu data.
    }

    public function countWhere($tabel, $where) // Menghitung jumlah data dalam tabel.
    {
        if (empty($where)) { // Memeriksa apakah kondisi kosong.

            $query = $this->db->prepare(
                "SELECT COUNT(*) FROM $tabel"
            );

            $query->execute(); // Menjalankan query.

            return $query->fetchColumn(); // Mengembalikan jumlah seluruh data.
        }

        $setCondition = []; // Menampung bagian kondisi SQL.
        $values = []; // Menampung nilai parameter.

        foreach ($where as $key => $value) { // Mengulang setiap kondisi.
            $setCondition[] = $key . " = ?"; // Membuat kondisi dengan tanda tanya.
            $values[] = $value; // Menyimpan nilai parameter.
        }

        $condition = implode(" AND ", $setCondition); // Menggabungkan kondisi menggunakan AND.

        $query = $this->db->prepare(
            "SELECT COUNT(*) FROM $tabel WHERE $condition"
        );

        $query->execute($values); // Menjalankan query dengan parameter.

        return $query->fetchColumn(); // Mengembalikan jumlah data yang cocok.
    }

    public function del($tabel, $where) // Menghapus data berdasarkan kondisi.
    {
        if (empty($where)) { // Memeriksa apakah kondisi kosong.
            return 0; // Membatalkan agar seluruh data tidak terhapus.
        }

        $setCondition = []; // Menampung bagian kondisi SQL.
        $values = []; // Menampung nilai parameter.

        foreach ($where as $key => $value) { // Mengulang setiap kondisi.
            $setCondition[] = $key . " = ?"; // Membuat kondisi dengan tanda tanya.
            $values[] = $value; // Menyimpan nilai parameter.
        }

        $condition = implode(" AND ", $setCondition); // Menggabungkan kondisi menggunakan AND.

        $query = $this->db->prepare(
            "DELETE FROM $tabel WHERE $condition"
        );

        $query->execute($values); // Menjalankan query dengan parameter.

        return $query->rowCount(); // Mengembalikan jumlah data yang dihapus.
    }

    public function insert($table, $data = []) // Menambahkan data baru ke tabel.
    {
        try { // Mencoba menjalankan perintah INSERT.

            if (empty($data)) { // Memeriksa apakah data kosong.
                return 0; // Membatalkan jika data kosong.
            }

            $columnsArray = array_keys($data); // Mengambil nama kolom.
            $columnsString = implode(',', $columnsArray); // Menggabungkan nama kolom.

            $valuesArray = array_values($data); // Mengambil nilai data.
            $valuesPlaceholder = implode(
                ',',
                array_fill(0, count($valuesArray), '?')
            ); // Membuat tanda tanya sesuai jumlah nilai.

            $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)"; // Menyusun query INSERT.

            $statement = $this->db->prepare($query); // Menyiapkan query.
            $statement->execute($valuesArray); // Menjalankan query dengan nilai data.

            return 1; // Mengembalikan 1 jika berhasil.

        } catch (PDOException $e) { // Menangkap kesalahan query.
            return 0; // Mengembalikan 0 jika gagal.
        }
    }

    public function save($tabel, $setvals = [], $condition = []) // Mengubah data berdasarkan kondisi.
    {
        try { // Mencoba menjalankan perintah UPDATE.

            if (empty($setvals) || empty($condition)) { // Memeriksa data dan kondisi.
                return 0; // Membatalkan jika kosong.
            }

            $setExp = []; // Menampung kolom yang akan diubah.
            $values = []; // Menampung nilai parameter.

            foreach ($setvals as $key => $value) { // Mengulang data yang akan diubah.
                $setExp[] = $key . " = ?"; // Membuat bagian SET.
                $values[] = $value; // Menyimpan nilai baru.
            }

            $setCondition = []; // Menampung kondisi UPDATE.

            foreach ($condition as $key => $value) { // Mengulang kondisi.
                $setCondition[] = $key . " = ?"; // Membuat kondisi WHERE.
                $values[] = $value; // Menyimpan nilai kondisi.
            }

            $setExp = implode(", ", $setExp); // Menggabungkan bagian SET.
            $conditionString = implode(" AND ", $setCondition); // Menggabungkan kondisi WHERE.

            $stmt = $this->db->prepare(
                "UPDATE $tabel SET $setExp WHERE $conditionString"
            );

            $stmt->execute($values); // Menjalankan query dengan parameter.

            return 1; // Mengembalikan 1 jika berhasil.

        } catch (PDOException $e) { // Menangkap kesalahan query.
            return 0; // Mengembalikan 0 jika gagal.
        }
    }

    public function sql($sql, $params = []) // Menjalankan SQL buatan sendiri dengan parameter.
    {
        $query = $this->db->prepare($sql); // Menyiapkan perintah SQL.

        $query->execute($params); // Menjalankan SQL beserta nilai parameternya.

        return $query->fetchAll(); // Mengembalikan seluruh hasil query.
    }

} // Akhir class Database.

?> 