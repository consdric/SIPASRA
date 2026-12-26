# Dokumentasi SIPASRA

Sistem Informasi Pengaduan Sarana dan Prasarana (SIPASRA): aplikasi web untuk melaporkan, memverifikasi, menugaskan, dan memantau penanganan kerusakan sarana dan prasarana kampus.

## Tim Pengembang

Kelompok 1:

| No | Nama |
|---|---|
| 1 | Bachtiar Rifai |
| 2 | Rezha Pramudia Adhiti |
| 3 | Syahrul Ramadhan |

## Struktur Dokumentasi

| Folder | Isi |
|---|---|
| [`01-srs`](01-srs) | Spesifikasi Kebutuhan Perangkat Lunak (SRS) |
| [`02-use-case-diagram`](02-use-case-diagram) | Use case diagram |
| [`03-class-diagram`](03-class-diagram) | Class diagram dan object diagram |
| [`04-activity-diagram`](04-activity-diagram) | Activity diagram |
| [`05-sequence-diagram`](05-sequence-diagram) | Sequence diagram |
| [`06-deployment-diagram`](06-deployment-diagram) | Deployment diagram |
| [`07-figma`](07-figma) | Desain antarmuka (Figma) |
| [`08-pengujian`](08-pengujian) | Laporan dan skenario pengujian |
| [`09-hasil-sistem`](09-hasil-sistem) | Tangkapan layar hasil sistem |
| [`10-presentasi`](10-presentasi) | Slide presentasi proyek (PPTX dan PDF) |
| [`lampiran`](lampiran) | Dokumen pendukung lainnya |

Diagram berformat `.uxf` dibuka dengan [UMLet](https://www.umlet.com/). Berkas `.docx` dan `.pptx` tidak dapat dipratinjau di GitHub, jadi perlu diunduh.

## Peran Pengguna

| Peran | Kewenangan utama |
|---|---|
| Mahasiswa | Membuat dan memantau pengaduan milik sendiri |
| Helpdesk | Verifikasi, penentuan prioritas, penugasan teknisi, kelola data master dan laporan |
| Teknisi | Menangani tiket yang ditugaskan dan mengisi log pengerjaan |
| Manajemen | Melihat seluruh tiket dan laporan |
| Administrator | Seluruh hak akses, termasuk manajemen pengguna |

## Alur Pengaduan

Menunggu Verifikasi, lalu Sedang Ditangani, lalu Selesai. Tiket juga bisa berstatus Ditolak (wajib disertai alasan).

## Teknologi

Laravel 10, PHP 8.1 atau lebih baru, MySQL, Livewire, Spatie Laravel Permission, Metronic, PhpSpreadsheet (ekspor Excel).

## Menjalankan Aplikasi

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Akun contoh dari seeder (password `password`): `mahasiswa@sipasra.test`, `helpdesk@sipasra.test`, `teknisi@sipasra.test`, `manajemen@sipasra.test`, `admin@sipasra.test`.

## Pengujian

Lihat [laporan pengujian](08-pengujian/laporan-pengujian.md).
