# Sistem Manajemen Rekrutmen Karyawan

Tugas Praktikum Modul 10 — Desain dan Pemrograman Berorientasi Objek (DPBO)

Saya Adinda Fildzah Hasya dengan NIM 2501218 mengerjakan Tugas Praktikum 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.


## 1. Fitur Aplikasi

### Modul Kandidat

Modul Kandidat digunakan untuk mengelola data pelamar pekerjaan. Informasi yang disimpan meliputi:

- Nama kandidat.
- Posisi yang dilamar.
- Domisili.
- Skor tes.
- Pengalaman kerja dalam tahun.

Fitur yang tersedia:

- **Create:** menambahkan data kandidat.
- **Read:** menampilkan daftar kandidat.
- **Update:** mengubah data kandidat melalui form yang sudah terisi data sebelumnya (*prefill*).
- **Delete:** menghapus data kandidat.

Daftar kandidat diurutkan berdasarkan skor tes tertinggi, kemudian ID secara menaik (`skorTes DESC, id ASC`).

### Modul Lowongan Pekerjaan

Modul Lowongan Pekerjaan digunakan untuk mengelola informasi posisi pekerjaan yang dibuka oleh perusahaan. Informasi yang disimpan meliputi:

- Nama posisi.
- Departemen.
- Lokasi pekerjaan.
- Jenis pekerjaan.
- Kuota kandidat yang dibutuhkan.
- Status lowongan (`Dibuka` atau `Ditutup`).

Fitur yang tersedia:

- **Create:** menambahkan lowongan baru.
- **Read:** menampilkan daftar lowongan.
- **Update:** mengubah data lowongan melalui form yang sudah terisi data sebelumnya (*prefill*).
- **Delete:** menghapus data lowongan.

Daftar lowongan diurutkan berdasarkan ID secara menaik (`id ASC`).

### Navigasi Antar-Modul

Menu navigasi tersedia pada halaman daftar dan form kedua modul. Pengguna dapat berpindah dari Kandidat ke Lowongan Pekerjaan atau sebaliknya tanpa mengetik URL secara manual.

## 2. Penerapan Arsitektur MVP

Aplikasi menerapkan tiga komponen utama MVP dengan tanggung jawab sebagai berikut.

### Model

Model bertanggung jawab terhadap pengelolaan data dan komunikasi dengan database.

- `TabelKandidat.php` mengelola data pada tabel `kandidat`.
- `TabelLowongan.php` mengelola data pada tabel `lowongan`.
- `Kandidat.php` dan `Lowongan.php` merupakan Entity yang merepresentasikan data sebagai objek.
- Operasi Create, Update, dan Delete menggunakan prepared statement melalui `executeQuery()` pada `DB.php`.

### View

View bertanggung jawab menampilkan antarmuka kepada pengguna. Kelas View membaca file template HTML dan mengganti placeholder yang sudah disediakan.

- `ViewKandidat.php` menggunakan `skin.html` dan `form.html`.
- `ViewLowongan.php` menggunakan `skin_lowongan.html` dan `form_lowongan.html`.

View tidak mengakses Model atau Entity secara langsung, tidak menggunakan `foreach()` maupun `count()`, dan tidak merakit baris tabel. Baris tabel serta data siap tampil disiapkan oleh Presenter.

### Presenter

Presenter menjadi penghubung antara Model dan View. Presenter mengambil data melalui kontrak Model, menjalankan alur logika aplikasi, menyiapkan baris HTML tabel atau data form, kemudian meminta View merender hasilnya.

- `PresenterKandidat.php` mengatur alur modul Kandidat.
- `PresenterLowongan.php` mengatur alur modul Lowongan Pekerjaan.

### Contract / Interface

Kontrak digunakan untuk menentukan method yang harus disediakan setiap komponen.

| Kontrak | Implementasi / Penggunaan |
|---|---|
| `KontrakModel` | Diimplementasikan oleh `TabelKandidat` |
| `KontrakModelLowongan` | Diimplementasikan oleh `TabelLowongan` |
| `KontrakView` | Diimplementasikan oleh `ViewKandidat` dan `ViewLowongan` |
| `KontrakPresenter` | Diimplementasikan oleh `PresenterKandidat` |
| `KontrakPresenterLowongan` | Diimplementasikan oleh `PresenterLowongan` |

Presenter menggunakan kontrak Model dan kontrak View sebagai tipe dependensi. Dengan demikian, Presenter tidak bergantung langsung pada implementasi konkret Model atau View.

## 3. Struktur Database

Nama database yang digunakan adalah `mvp_kandidat_db`. Database terdiri dari dua tabel.

### Tabel `kandidat`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | ID kandidat |
| `nama` | VARCHAR(100) | Nama kandidat |
| `posisi` | VARCHAR(100) | Posisi yang dilamar |
| `domisili` | VARCHAR(100) | Domisili kandidat |
| `skorTes` | INT | Skor tes kandidat |
| `pengalamanTahun` | INT | Lama pengalaman kerja dalam tahun |

### Tabel `lowongan`

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | ID lowongan |
| `namaPosisi` | VARCHAR(100) | Nama posisi pekerjaan |
| `departemen` | VARCHAR(100) | Departemen pembuka lowongan |
| `lokasi` | VARCHAR(100) | Lokasi pekerjaan |
| `jenisPekerjaan` | VARCHAR(50) | Jenis pekerjaan |
| `kuota` | INT | Jumlah kandidat yang dibutuhkan |
| `status` | ENUM('Dibuka','Ditutup') | Status lowongan |

Tabel `kandidat` dan `lowongan` tidak dihubungkan dengan foreign key atau JOIN. Relasi antartabel bersifat opsional pada instruksi praktikum, sehingga kedua tabel dikelola secara terpisah.

## 4. Cara Menggunakan Aplikasi

### Modul Kandidat

Modul Kandidat merupakan halaman default aplikasi.

| Halaman | URL relatif |
|---|---|
| Daftar kandidat | `index.php` |
| Form tambah kandidat | `index.php?screen=add` |
| Form edit kandidat | `index.php?screen=edit&id=1` |

Pada halaman daftar, pengguna dapat melihat data kandidat, membuka form tambah, mengedit data melalui tombol Edit, dan menghapus data melalui tombol Hapus.

### Modul Lowongan Pekerjaan

Modul Lowongan dibuka melalui menu **Lowongan Pekerjaan** atau URL berikut.

| Halaman | URL relatif |
|---|---|
| Daftar lowongan | `index.php?module=lowongan` |
| Form tambah lowongan | `index.php?module=lowongan&screen=add` |
| Form edit lowongan | `index.php?module=lowongan&screen=edit&id=1` |

Pada halaman daftar, pengguna dapat melihat posisi, departemen, lokasi, jenis pekerjaan, kuota, dan status lowongan. Pengguna juga dapat menambah, mengubah, serta menghapus data lowongan.

Menu navigasi pada halaman daftar maupun form dapat digunakan untuk berpindah di antara kedua modul.

## 5. Alur CRUD

Alur umum untuk kedua modul adalah sebagai berikut:

1. Pengguna melakukan aksi melalui halaman atau form pada View.
2. Form mengirim request POST ke `index.php` dengan nilai `action` yang sesuai.
3. `index.php` memilih modul berdasarkan parameter `module` dan meneruskan data ke method Presenter.
4. Presenter memanggil method pada Model melalui kontrak Model.
5. Model menjalankan query database menggunakan PDO prepared statement.
6. Setelah operasi selesai, Presenter mengarahkan pengguna kembali ke halaman daftar modul terkait.

Action POST yang digunakan:

| Modul | Action | Method Presenter |
|---|---|---|
| Kandidat | `tambah` | `tambahKandidat()` |
| Kandidat | `ubah` | `ubahKandidat()` |
| Kandidat | `hapus` | `hapusKandidat()` |
| Lowongan | `tambahLowongan` | `tambahLowongan()` |
| Lowongan | `ubahLowongan` | `ubahLowongan()` |
| Lowongan | `hapusLowongan` | `hapusLowongan()` |


## 6. Dokumentasi Screen Recording

https://github.com/user-attachments/assets/60d2d9cd-cb84-4982-bb46-9b653b37f34a

eks, *MVP (Model View Presenter) Architecture Pattern in Android with Example*: https://www.geeksforgeeks.org/android/mvp-model-view-presenter-architecture-pattern-in-android-with-example/
