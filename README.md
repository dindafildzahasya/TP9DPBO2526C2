# Sistem Manajemen Rekrutmen Karyawan

Tugas Praktikum Modul 10 — Desain dan Pemrograman Berorientasi Objek (DPBO)

Aplikasi ini merupakan sistem sederhana untuk mengelola proses rekrutmen karyawan. Aplikasi dibangun menggunakan PHP Native dan MySQL dengan menerapkan pola arsitektur **Model–View–Presenter (MVP)** berdasarkan pendekatan **Strict Passive View**.

Aplikasi memiliki dua modul utama, yaitu **Kandidat** dan **Lowongan Pekerjaan**. Kedua modul dapat diakses melalui satu entry point (`index.php`) dan masing-masing menyediakan operasi CRUD (*Create, Read, Update,* dan *Delete*).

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

## 2. Teknologi yang Digunakan

- **PHP Native** — bahasa pemrograman aplikasi.
- **MySQL** — penyimpanan data.
- **PDO (PHP Data Objects)** — koneksi dan operasi database.
- **HTML** — struktur halaman dan form.
- **CSS** — tampilan antarmuka.
- **XAMPP atau Laragon** — lingkungan server lokal.

Gunakan PHP 7.4 atau versi lebih baru dengan ekstensi PDO MySQL aktif.

## 3. Struktur Project

Struktur repository untuk pengumpulan mengikuti format yang diminta pada modul praktikum:

```text
TP9DPBO2526C.../
├── project/
│   ├── index.php
│   ├── models/
│   │   ├── DB.php
│   │   ├── Kandidat.php
│   │   ├── KontrakModel.php
│   │   ├── TabelKandidat.php
│   │   ├── Lowongan.php
│   │   ├── KontrakModelLowongan.php
│   │   └── TabelLowongan.php
│   ├── presenters/
│   │   ├── KontrakPresenter.php
│   │   ├── PresenterKandidat.php
│   │   ├── KontrakPresenterLowongan.php
│   │   └── PresenterLowongan.php
│   ├── views/
│   │   ├── KontrakView.php
│   │   ├── ViewKandidat.php
│   │   └── ViewLowongan.php
│   └── template/
│       ├── skin.html
│       ├── form.html
│       ├── skin_lowongan.html
│       └── form_lowongan.html
├── dokumentasi/
│   └── screenrecord.mp4
├── mvp_db.sql
└── README.md
```

Keterangan folder dan file utama:

- `index.php`: entry point aplikasi, memilih modul berdasarkan parameter URL, menginisialisasi komponen MVP, dan menangani request POST.
- `models/`: berisi Entity, kontrak Model, koneksi database, serta implementasi operasi database.
- `presenters/`: berisi kontrak Presenter dan logika aplikasi untuk menyiapkan data yang akan ditampilkan serta meneruskan operasi CRUD ke Model.
- `views/`: berisi kontrak View dan kelas yang membaca template serta mengganti placeholder.
- `template/`: berisi template HTML untuk halaman daftar dan form masing-masing modul.
- `mvp_db.sql`: skrip pembuatan database, tabel, dan data awal.
- `dokumentasi/`: tempat menyimpan rekaman demonstrasi aplikasi.

Nama repository `TP9DPBO2526C...` perlu disesuaikan dengan identitas kelas/kelompok yang ditentukan pada instruksi praktikum.

## 4. Penerapan Arsitektur MVP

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

## 5. Struktur Database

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

## 6. Instalasi dan Menjalankan Aplikasi

### Persyaratan

1. XAMPP atau Laragon telah terpasang.
2. Apache dan MySQL/MariaDB tersedia.
3. PHP 7.4 atau lebih baru dengan PDO MySQL aktif.
4. Browser untuk mengakses aplikasi.

### Langkah instalasi

1. Salin folder aplikasi ke direktori web server lokal:
   - XAMPP: `C:\xampp\htdocs\`
   - Laragon: `C:\laragon\www\`
2. Jalankan Apache dan MySQL melalui XAMPP/Laragon.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, kemudian pilih file `mvp_db.sql` dari repository.
5. Jalankan proses import dan pastikan database `mvp_kandidat_db` beserta tabel `kandidat` dan `lowongan` berhasil dibuat.
6. Periksa konfigurasi koneksi database pada `project/index.php`. Nilai bawaan project adalah:

   ```php
   'localhost', 'mvp_kandidat_db', 'root', ''
   ```

   Sesuaikan host, nama database, username, dan password pada inisialisasi `TabelKandidat` serta `TabelLowongan` apabila konfigurasi lokal berbeda.
7. Buka aplikasi melalui browser. Jika folder aplikasi bernama `MVP_Kandidat`, alamatnya adalah:

   ```text
   http://localhost/MVP_Kandidat/
   ```

   Jika nama atau lokasi folder berbeda, sesuaikan URL dengan nama folder yang ditempatkan di direktori web server.

> **Catatan impor database:** `mvp_db.sql` berisi pembuatan tabel dan data contoh. Import pada database kosong/instalasi baru. Hindari menjalankan ulang bagian INSERT kandidat pada database yang sudah berisi data dengan ID yang sama karena dapat menimbulkan duplikasi primary key. Backup database terlebih dahulu sebelum melakukan impor ulang.

## 7. Cara Menggunakan Aplikasi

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

## 8. Alur CRUD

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

## 9. Pengujian Aplikasi

Pengujian manual dilakukan pada kedua modul dengan skenario berikut:

- **Read:** memastikan halaman daftar menampilkan data dari tabel terkait.
- **Create:** menambahkan data baru dan memastikan data muncul di daftar.
- **Update:** membuka form edit, memastikan data lama terisi (*prefill*), mengubah data, lalu memastikan perubahan tersimpan.
- **Delete:** menghapus data dan memastikan data tidak lagi muncul pada daftar.
- **Navigasi:** berpindah dari Kandidat ke Lowongan Pekerjaan dan kembali ke Kandidat.

Hasil pengujian aktual dicatat melalui demonstrasi aplikasi pada folder `dokumentasi/`.

## 10. Dokumentasi Screen Recording

Simpan rekaman demonstrasi aplikasi pada:

```text
dokumentasi/screenrecord.mp4
```

Rekaman sebaiknya memperlihatkan:

1. Halaman daftar Kandidat dan navigasi antar-modul.
2. Proses Create, Read, Update, dan Delete Kandidat.
3. Halaman daftar Lowongan Pekerjaan.
4. Proses Create, Read, Update, dan Delete Lowongan.
5. Form Update yang memperlihatkan data lama telah terisi (*prefill*).

Pastikan video menunjukkan aplikasi berjalan pada browser dan operasi CRUD berhasil.

## 11. Pengumpulan

Sesuai instruksi Modul 10, repository GitHub harus menggunakan nama `TP9DPBO2526C...` sesuai identitas kelas yang ditentukan, dan visibilitas repository harus **Public**.

Setelah repository siap, lakukan pengumpulan melalui Google Form berikut:

[Google Form Pengumpulan Praktikum](https://forms.gle/hpBcpRtUHUGJfWfX7)

**Deadline pada modul:** 27 November 2026, pukul 23:59:59 WIB.

## 12. Referensi

- Tim Asisten Praktikum Desain dan Pemrograman Berbasis Objek, Modul 10: Model-View-Presenter (MVP), Ilmu Komputer FPMIPA UPI.
- GeeksforGeeks, *MVP (Model View Presenter) Architecture Pattern in Android with Example*: https://www.geeksforgeeks.org/android/mvp-model-view-presenter-architecture-pattern-in-android-with-example/
