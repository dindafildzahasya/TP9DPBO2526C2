<?php
class Lowongan {
    private ?int $id;
    private string $namaPosisi;
    private string $departemen;
    private string $lokasi;
    private string $jenisPekerjaan;
    private int $kuota;
    private string $status;

    public function __construct(
        ?int $id,
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ) {
        $this->id = $id;
        $this->namaPosisi = $namaPosisi;
        $this->departemen = $departemen;
        $this->lokasi = $lokasi;
        $this->jenisPekerjaan = $jenisPekerjaan;
        $this->kuota = $kuota;
        $this->status = $status;
    }

    // Getter
    public function getId(): ?int { return $this->id; }
    public function getNamaPosisi(): string { return $this->namaPosisi; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getLokasi(): string { return $this->lokasi; }
    public function getJenisPekerjaan(): string { return $this->jenisPekerjaan; }
    public function getKuota(): int { return $this->kuota; }
    public function getStatus(): string { return $this->status; }

    // Setter
    public function setNamaPosisi(string $namaPosisi): void {
        $this->namaPosisi = $namaPosisi;
    }

    public function setDepartemen(string $departemen): void {
        $this->departemen = $departemen;
    }

    public function setLokasi(string $lokasi): void {
        $this->lokasi = $lokasi;
    }

    public function setJenisPekerjaan(string $jenisPekerjaan): void {
        $this->jenisPekerjaan = $jenisPekerjaan;
    }

    public function setKuota(int $kuota): void {
        $this->kuota = $kuota;
    }

    public function setStatus(string $status): void {
        $this->status = $status;
    }
}
?>
