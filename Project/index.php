<?php
/**
 * Entry point aplikasi MVP Kandidat dan Lowongan.
 * Modul default adalah Kandidat.
 */

$module = $_GET['module'] ?? 'kandidat';

// Membatasi modul yang dapat diakses.
if (!in_array($module, ['kandidat', 'lowongan'], true)) {
    http_response_code(404);
    exit('Modul tidak ditemukan.');
}

// Inisialisasi komponen sesuai modul.
if ($module === 'lowongan') {
    require_once __DIR__ . '/models/TabelLowongan.php';
    require_once __DIR__ . '/views/ViewLowongan.php';
    require_once __DIR__ . '/presenters/PresenterLowongan.php';

    $model = new TabelLowongan('localhost', 'mvp_kandidat_db', 'root', '');
    $view = new ViewLowongan();
    $presenter = new PresenterLowongan($model, $view);
} else {
    require_once __DIR__ . '/models/TabelKandidat.php';
    require_once __DIR__ . '/views/ViewKandidat.php';
    require_once __DIR__ . '/presenters/PresenterKandidat.php';

    $model = new TabelKandidat('localhost', 'mvp_kandidat_db', 'root', '');
    $view = new ViewKandidat();
    $presenter = new PresenterKandidat($model, $view);
}

// Menangani request POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($module === 'lowongan') {
        // CRUD MODUL LOWONGAN.
        switch ($action) {
            case 'tambahLowongan':
                $presenter->tambahLowongan(
                    trim((string)($_POST['namaPosisi'] ?? '')),
                    trim((string)($_POST['departemen'] ?? '')),
                    trim((string)($_POST['lokasi'] ?? '')),
                    trim((string)($_POST['jenisPekerjaan'] ?? '')),
                    (int)($_POST['kuota'] ?? 0),
                    trim((string)($_POST['status'] ?? 'Dibuka'))
                );
                break;

            case 'ubahLowongan':
                $presenter->ubahLowongan(
                    (int)($_POST['id'] ?? 0),
                    trim((string)($_POST['namaPosisi'] ?? '')),
                    trim((string)($_POST['departemen'] ?? '')),
                    trim((string)($_POST['lokasi'] ?? '')),
                    trim((string)($_POST['jenisPekerjaan'] ?? '')),
                    (int)($_POST['kuota'] ?? 0),
                    trim((string)($_POST['status'] ?? 'Dibuka'))
                );
                break;

            case 'hapusLowongan':
                $presenter->hapusLowongan(
                    (int)($_POST['id'] ?? 0)
                );
                break;

            default:
                header('Location: index.php?module=lowongan');
                exit();
        }
    } else {
        // CRUD MODUL KANDIDAT.
        // Logika sebelumnya tetap dipertahankan.
        switch ($action) {

            case 'tambah':
                $presenter->tambahKandidat(
                    trim((string)($_POST['nama'] ?? '')),
                    trim((string)($_POST['posisi'] ?? '')),
                    trim((string)($_POST['domisili'] ?? '')),
                    (int)($_POST['skorTes'] ?? 0),
                    (int)($_POST['pengalamanTahun'] ?? 0)
                );
                break;

            case 'ubah':
                $presenter->ubahKandidat(
                    (int)($_POST['id'] ?? 0),
                    trim((string)($_POST['nama'] ?? '')),
                    trim((string)($_POST['posisi'] ?? '')),
                    trim((string)($_POST['domisili'] ?? '')),
                    (int)($_POST['skorTes'] ?? 0),
                    (int)($_POST['pengalamanTahun'] ?? 0)
                );
                break;

            case 'hapus':
                $presenter->hapusKandidat(
                    (int)($_POST['id'] ?? 0)
                );
                break;

            default:
                header('Location: index.php');
                exit();
        }
    }
} else {
    // Menangani request GET.
    $screen = $_GET['screen'] ?? 'list';

    if ($module === 'lowongan') {
        // Tampilan MODUL LOWONGAN.
        if ($screen === 'add') {
            echo $presenter->tampilkanFormLowongan();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormLowongan((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanLowongan();
        }
    } else {
        // Tampilan MODUL KANDIDAT.
        if ($screen === 'add') {
            echo $presenter->tampilkanFormKandidat();
        } elseif ($screen === 'edit' && isset($_GET['id'])) {
            echo $presenter->tampilkanFormKandidat((int)$_GET['id']);
        } else {
            echo $presenter->tampilkanKandidat();
        }
    }
}
?>