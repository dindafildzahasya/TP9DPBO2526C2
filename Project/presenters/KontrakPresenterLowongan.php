<?php
interface KontrakPresenterLowongan {

    // Menampilkan seluruh data lowongan.
    public function tampilkanLowongan(): string;

    // Menampilkan form tambah atau ubah lowongan.
    public function tampilkanFormLowongan(?int $id = null): string;

    // Menambahkan data lowongan.
    public function tambahLowongan(
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void;

    // Mengubah data lowongan.
    public function ubahLowongan(
        int $id,
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void;

    // Menghapus data lowongan.
    public function hapusLowongan(int $id): void;
}
?>