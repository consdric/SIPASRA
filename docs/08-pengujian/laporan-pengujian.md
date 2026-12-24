# Laporan Pengujian SIPASRA

| | |
|---|---|
| Tanggal uji | 23 Desember 2026 |
| Metode | Pengujian otomatis (feature test) |
| Perangkat | PHPUnit 10.2, Laravel 10, PHP 8.3, MySQL 8.0.30 |
| Database uji | `sipasra_test` (terpisah dari `sipasra_db`, diisi seeder pada setiap tes) |

## 1. Ringkasan Hasil

| Total tes | Total assertion | Lulus | Gagal | Waktu |
|---|---|---|---|---|
| 52 | 146 | 52 | 0 | sekitar 4 detik |

Pada uji pertama, 2 tes gagal karena bug aplikasi (BUG-01 dan BUG-02, lihat bagian 4). Keduanya sudah diperbaiki, lalu seluruh tes dijalankan ulang dan lulus.

### Hasil per berkas tes

| Berkas | Cakupan | Tes | Assertion | Hasil |
|---|---|---|---|---|
| `Auth/AuthenticationTest` | Login dan logout bawaan | 3 | 5 | Lulus |
| `Auth/EmailVerificationTest` | Verifikasi email | 3 | 6 | Lulus |
| `Auth/PasswordConfirmationTest` | Konfirmasi password | 3 | 4 | Lulus |
| `Auth/PasswordResetTest` | Reset password | 4 | 6 | Lulus |
| `Auth/RegistrationTest` | Registrasi | 2 | 4 | Lulus |
| `Auth/SipasraAuthTest` | Login SIPASRA dan akses tamu | 6 | 18 | Lulus |
| `Sipasra/TicketFlowTest` | Alur pengaduan | 8 | 36 | Lulus |
| `Sipasra/AuthorizationTest` | Hak akses per peran | 11 | 39 | Lulus |
| `Sipasra/MasterAndReportTest` | Master data, laporan, profil | 10 | 25 | Lulus |
| `ExampleTest` (Feature dan Unit) | Contoh bawaan | 2 | 3 | Lulus |
| **Total** | | **52** | **146** | **Lulus** |

## 2. Cara Menjalankan

Buat database uji sekali saja. Tes memakai `RefreshDatabase` yang menghapus seluruh isi database, jadi **jangan** menjalankannya terhadap `sipasra_db`.

```powershell
mysql -uroot -e "CREATE DATABASE IF NOT EXISTS sipasra_test"
$env:DB_DATABASE="sipasra_test"; php vendor/bin/phpunit --testdox
```

Sesuaikan `DB_PASSWORD` dan `DB_PORT` dengan MySQL lokal.

## 3. Skenario Pengujian

Kode: **A** autentikasi, **T** tiket, **H** hak akses, **M** master data, **L** laporan, **P** profil dan dashboard.

| Kode | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| A-01 | Tamu membuka dashboard, tiket, laporan, master, profil | Diarahkan ke `/login` | Lulus |
| A-02 | Login dengan kredensial valid dan password salah | Berhasil / ditolak | Lulus |
| A-03 | Logout | Sesi berakhir | Lulus |
| A-04 | Registrasi, verifikasi email, reset dan konfirmasi password | Sesuai alur | Lulus |
| T-01 | Mahasiswa membuat tiket dengan foto | Status Menunggu Verifikasi, foto dan riwayat tersimpan | Lulus |
| T-02 | Penomoran tiket | `SIPASRA-TAHUN-000001`, lalu `-000002` | Lulus |
| T-03 | Form tiket tidak lengkap | Error validasi, tiket tidak dibuat | Lulus |
| T-04 | Upload file bukan gambar | Ditolak | Lulus |
| T-05 | Menolak tiket tanpa alasan | Error `rejected_reason` | Lulus |
| T-06 | Status tidak valid | Error validasi | Lulus |
| T-07 | Filter status dan pencarian nomor tiket | Daftar tersaring benar | Lulus |
| T-08 | Alur lengkap: verifikasi, penugasan, log pengerjaan, selesai | Status Selesai, `resolved_at` terisi | Lulus (BUG-01 diperbaiki) |
| H-01 | Mahasiswa membuka tiket orang lain | 403 | Lulus |
| H-02 | Teknisi membuka tiket yang tidak ditugaskan | 403 | Lulus |
| H-03 | Mahasiswa verifikasi, tugaskan, ubah status, hapus tiket | 403 | Lulus |
| H-04 | Teknisi ubah status tiket bukan miliknya | 403 | Lulus |
| H-05 | Teknisi dan Manajemen membuat tiket | 403 | Lulus |
| H-06 | Manajemen melihat tiket dan mencoba memverifikasi | Lihat 200, ubah 403 | Lulus |
| H-07 | Helpdesk menghapus tiket | Soft delete | Lulus |
| H-08 | Mahasiswa membuka dan menambah master data | 403 | Lulus |
| H-09 | Mahasiswa menghapus gedung | 403 | Lulus (BUG-02 diperbaiki) |
| H-10 | Mahasiswa menghapus ruangan dan jenis fasilitas | 403 | Lulus (BUG-02 diperbaiki) |
| M-01 | Helpdesk menambah, mengubah, menghapus gedung | Tersimpan, berubah, soft delete | Lulus |
| M-02 | Kode gedung duplikat | Ditolak | Lulus |
| M-03 | Hapus gedung yang masih punya ruangan | Ditolak dengan pesan error | Lulus |
| M-04 | Dropdown ruangan per gedung | JSON ruangan gedung tersebut | Lulus |
| L-01 | Akses laporan per peran | Helpdesk dan Manajemen 200, Mahasiswa dan Teknisi 403 | Lulus |
| L-02 | Ekspor Excel | File `.xlsx`; Mahasiswa 403 | Lulus |
| P-01 | Dashboard untuk kelima peran | 200 | Lulus |
| P-02 | Ganti password dengan password lama benar / salah | Berhasil / ditolak | Lulus |

## 4. Temuan

| ID | Judul | Tingkat | Status |
|---|---|---|---|
| BUG-01 | Verifikasi tiket error jika catatan kosong | Tinggi | Diperbaiki |
| BUG-02 | Hapus data master tanpa pemeriksaan hak akses | Tinggi (keamanan) | Diperbaiki |

### BUG-01: Verifikasi tiket error jika catatan kosong
- **Lokasi:** `app/Services/TicketService.php`, `verifyTicket()`, baris 121.
- **Penyebab:** kode membaca `$data['notes']` langsung, padahal field itu opsional. Jika tidak dikirim terjadi `Undefined array key "notes"`.
- **Dampak:** Helpdesk yang memverifikasi tiket tanpa catatan mendapat error, dan prioritas tidak tersimpan.
- **Perbaikan:** memeriksa `! empty($data['notes'])` sebelum menambahkan catatan.
- **Tes:** `TicketFlowTest::test_alur_lengkap_verifikasi_penugasan_dan_penyelesaian` (T-08).

### BUG-02: Hapus data master tanpa pemeriksaan hak akses
- **Lokasi:** `destroy()` pada `BuildingController`, `RoomController`, dan `FacilityTypeController` di `app/Http/Controllers/Master/`.
- **Penyebab:** `store` dan `update` dilindungi `FormRequest`, tetapi `destroy` tidak memeriksa izin `master.delete`.
- **Dampak:** pengguna login berperan apa pun, termasuk Mahasiswa, bisa menghapus data master yang tidak punya relasi lewat request langsung.
- **Perbaikan:** ketiga `destroy()` kini memakai `abort_unless($request->user()->can('master.delete'), 403, ...)`.
- **Tes:** `AuthorizationTest::test_mahasiswa_tidak_boleh_menghapus_gedung` (H-09) dan `test_mahasiswa_tidak_boleh_menghapus_ruangan_dan_jenis_fasilitas` (H-10).

## 5. Perubahan pada Tes yang Sudah Ada

`tests/Feature/ExampleTest.php` sebelumnya gagal karena mengharapkan status 200 pada `/`, padahal halaman itu hanya untuk pengguna login. Tes diubah menjadi memeriksa bahwa tamu diarahkan ke `/login`.

## 6. Batasan dan Belum Diuji

- Tampilan di browser: layout, responsivitas, JavaScript.
- Login Google (Socialite), serta halaman manajemen pengguna, peran, dan izin.
- Cetak laporan (`/reports/print`) dan log pengerjaan dengan foto sebelum/sesudah.
- Beban dan kinerja.

Hasil di atas hanya menunjukkan bagian yang diuji berjalan sesuai skenario, bukan bahwa aplikasi bebas bug.
