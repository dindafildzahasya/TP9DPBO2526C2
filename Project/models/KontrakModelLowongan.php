<?php
interface KontrakModelLowongan {

    // Mengambil seluruh data lowongan.
    public function getAllLowongan(): array;

    // Mengambil satu data lowongan berdasarkan ID.
    public function getLowonganById(int $id): ?Lowongan;

    // Menambahkan data lowongan.
    public function addLowongan(
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void;

    // Mengubah data lowongan.
    public function updateLowongan(
        int $id,
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void;

    // Menghapus data lowongan.
    public function deleteLowongan(int $id): void;
}
?>