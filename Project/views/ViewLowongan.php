<?php
require_once __DIR__ . '/KontrakView.php';

class ViewLowongan implements KontrakView {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_lowongan.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_lowongan.html';
    }

    // Membaca file template HTML.
    private function loadTemplate(string $path): string {
        $template = file_get_contents($path);

        if ($template === false) {
            throw new RuntimeException('Template tidak dapat dibaca: ' . $path);
        }

        return $template;
    }

    // Menampilkan daftar lowongan.
    public function renderDaftar(string $tableRowsHtml, int $totalData): string {
        $template = $this->loadTemplate($this->skinPath);
        $tokens = ['{{TABLE_ROWS}}' => $tableRowsHtml, '{{TOTAL_DATA}}' => (string)$totalData,];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    // Menampilkan form tambah atau ubah lowongan.
    public function renderForm(string $title, string $action, array $formData = []): string {
        $template = $this->loadTemplate($this->formPath);
        $jenisPekerjaan = (string)($formData['jenisPekerjaan'] ?? 'Full-time');
        $status = (string)($formData['status'] ?? 'Dibuka');

        $tokens = [
            '{{FORM_TITLE}}' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}' => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}' => htmlspecialchars((string)($formData['id'] ?? ''), ENT_QUOTES, 'UTF-8'),

            '{{NAMA_POSISI}}' => htmlspecialchars((string)($formData['namaPosisi'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{DEPARTEMEN}}' => htmlspecialchars((string)($formData['departemen'] ?? ''), ENT_QUOTES, 'UTF-8'),
            '{{LOKASI}}' => htmlspecialchars((string)($formData['lokasi'] ?? ''), ENT_QUOTES, 'UTF-8'),

            '{{JENIS_FULL_TIME_SELECTED}}' => $jenisPekerjaan === 'Full-time' ? 'selected' : '',
            '{{JENIS_PART_TIME_SELECTED}}' => $jenisPekerjaan === 'Part-time' ? 'selected' : '',
            '{{JENIS_INTERNSHIP_SELECTED}}' => $jenisPekerjaan === 'Internship' ? 'selected' : '',
            '{{JENIS_CONTRACT_SELECTED}}' => $jenisPekerjaan === 'Contract' ? 'selected' : '',

            '{{KUOTA}}' => htmlspecialchars((string)($formData['kuota'] ?? 1), ENT_QUOTES, 'UTF-8'),

            '{{STATUS_DIBUKA_SELECTED}}' => $status === 'Dibuka' ? 'selected' : '',
            '{{STATUS_DITUTUP_SELECTED}}' => $status === 'Ditutup' ? 'selected' : '',
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
?>