<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelLowongan.php';
require_once __DIR__ . '/Lowongan.php';

class TabelLowongan extends DB implements KontrakModelLowongan {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    // Mengubah hasil query menjadi objek Lowongan.
    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan(
            (int)$row['id'],
            $row['namaPosisi'],
            $row['departemen'],
            $row['lokasi'],
            $row['jenisPekerjaan'],
            (int)$row['kuota'],
            $row['status']
        );
    }

    // READ: Mengambil seluruh data lowongan.
    public function getAllLowongan(): array {
        $query = "SELECT * FROM lowongan ORDER BY id ASC";

        $this->executeQuery($query);
        $rows = $this->getAllResult();
        $list = [];

        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    // READ: Mengambil lowongan berdasarkan ID.
    public function getLowonganById(int $id): ?Lowongan {
        $query = "SELECT * FROM lowongan WHERE id = :id LIMIT 1";

        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();

        if (empty($rows)) {
            return null;
        }

        return $this->mapRowToLowongan($rows[0]);
    }

    // CREATE: Menambahkan lowongan baru.
    public function addLowongan(
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void {

        $query = "INSERT INTO lowongan (namaPosisi, departemen, lokasi, jenisPekerjaan, kuota, status)
                VALUES (:namaPosisi, :departemen, :lokasi, :jenisPekerjaan, :kuota, :status)";

        $params = [
            ':namaPosisi' => $namaPosisi,
            ':departemen' => $departemen,
            ':lokasi' => $lokasi,
            ':jenisPekerjaan' => $jenisPekerjaan,
            ':kuota' => $kuota,
            ':status' => $status
        ];

        $this->executeQuery($query, $params);
    }

    // UPDATE: Mengubah data lowongan.
    public function updateLowongan(
        int $id,
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void {

        $query = "UPDATE lowongan
                SET namaPosisi = :namaPosisi,
                    departemen = :departemen,
                    lokasi = :lokasi,
                    jenisPekerjaan = :jenisPekerjaan,
                    kuota = :kuota,
                    status = :status
                WHERE id = :id";

        $params = [
            ':id' => $id,
            ':namaPosisi' => $namaPosisi,
            ':departemen' => $departemen,
            ':lokasi' => $lokasi,
            ':jenisPekerjaan' => $jenisPekerjaan,
            ':kuota' => $kuota,
            ':status' => $status
        ];

        $this->executeQuery($query, $params);
    }

    // DELETE: Menghapus data lowongan.
    public function deleteLowongan(int $id): void {
        $query = "DELETE FROM lowongan WHERE id = :id";

        $this->executeQuery($query, [':id' => $id]);
    }
}
?>