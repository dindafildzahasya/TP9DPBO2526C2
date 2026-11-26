<?php
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../models/Lowongan.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterLowongan implements KontrakPresenterLowongan {
    private KontrakModelLowongan $model;
    private KontrakView $view;

    public function __construct(KontrakModelLowongan $model, KontrakView $view) {
        $this->model = $model;
        $this->view = $view;
    }

    // Membuat satu baris HTML tabel lowongan.
    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getId();
        $namaPosisi = htmlspecialchars($lowongan->getNamaPosisi(), ENT_QUOTES, 'UTF-8');
        $departemen = htmlspecialchars($lowongan->getDepartemen(), ENT_QUOTES, 'UTF-8');
        $lokasi = htmlspecialchars($lowongan->getLokasi(), ENT_QUOTES, 'UTF-8');
        $jenisPekerjaan = htmlspecialchars($lowongan->getJenisPekerjaan(), ENT_QUOTES, 'UTF-8');
        $kuota = number_format($lowongan->getKuota()) . ' orang';
        $status = htmlspecialchars($lowongan->getStatus(), ENT_QUOTES, 'UTF-8');

        $statusClass = $lowongan->getStatus() === 'Dibuka' ? 'status-open' : 'status-closed';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$namaPosisi}</strong></td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$jenisPekerjaan}</td>
            <td>{$kuota}</td>
            <td><span class='status-badge {$statusClass}'>{$status}</span></td>
            <td class='col-actions'>
                <a href='index.php?module=lowongan&amp;screen=edit&amp;id={$id}' class='btn btn-edit'>Edit</a>

                <form method='post' action='index.php?module=lowongan'
                    style='display:inline;'
                    onsubmit=\"return confirm('Hapus lowongan ini?')\">

                    <input type='hidden' name='action' value='hapusLowongan'>
                    <input type='hidden' name='id' value='{$id}'>

                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    // READ: Menampilkan daftar lowongan.
    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);
        $rowsHtml = '';

        if (empty($listLowongan)) {
            $rowsHtml = "<tr>
                <td colspan='8' style='text-align:center;padding:24px;'>
                    Belum ada data lowongan.
                </td>
            </tr>";
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    // Menampilkan form tambah atau ubah.
    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);

            if ($lowongan === null) {
                header('Location: index.php?module=lowongan');
                exit();
            }

            $formData = [
                'id' => $lowongan->getId(),
                'namaPosisi' => $lowongan->getNamaPosisi(),
                'departemen' => $lowongan->getDepartemen(),
                'lokasi' => $lowongan->getLokasi(),
                'jenisPekerjaan' => $lowongan->getJenisPekerjaan(),
                'kuota' => $lowongan->getKuota(),
                'status' => $lowongan->getStatus()
            ];
            return $this->view->renderForm('Ubah Data Lowongan', 'ubahLowongan', $formData);
        }
        return $this->view->renderForm('Tambah Lowongan Baru', 'tambahLowongan', []);
    }

    // CREATE: Menambahkan lowongan.
    public function tambahLowongan(
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void {

        $this->model->addLowongan(
            $namaPosisi,
            $departemen,
            $lokasi,
            $jenisPekerjaan,
            $kuota,
            $status
        );

        header('Location: index.php?module=lowongan');
        exit();
    }

    // UPDATE: Mengubah lowongan.
    public function ubahLowongan(
        int $id,
        string $namaPosisi,
        string $departemen,
        string $lokasi,
        string $jenisPekerjaan,
        int $kuota,
        string $status
    ): void {

        $this->model->updateLowongan(
            $id,
            $namaPosisi,
            $departemen,
            $lokasi,
            $jenisPekerjaan,
            $kuota,
            $status
        );

        header('Location: index.php?module=lowongan');
        exit();
    }

    // DELETE: Menghapus lowongan.
    public function hapusLowongan(int $id): void {
        $this->model->deleteLowongan($id);
        header('Location: index.php?module=lowongan');
        exit();
    }
}
?>