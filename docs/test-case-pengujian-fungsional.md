# TEST CASE PENGUJIAN FUNGSIONAL

## SMART INVENTORY REPLENISHMENT SYSTEM

### 1. Identitas Pengujian

| Keterangan | Isi |
|---|---|
| Nama sistem | Smart Inventory Replenishment System |
| Versi yang diuji | commit `fa52643` (branch main) |
| Tanggal pengujian | 30 Desember 2026 |
| Penguji | salsa |
| Lingkungan | Larav, alamat http://127.0.0.1:8000 |

### 2. Tujuan Pengujian

Pengujian fungsional dilakukan untuk memastikan setiap fitur pada Smart Inventory Replenishment System berjalan sesuai dengan kebutuhan dan fungsi yang telah ditentukan.

Dokumen ini digunakan sebagai acuan pelaksanaan pengujian dan pencatatan hasilnya.

### 3. Ruang Lingkup Pengujian

Pengujian mencakup fungsi utama sistem berikut:

1. Autentikasi pengguna (registrasi, login, dan logout).
2. Pengelolaan data barang.
3. Pencatatan barang masuk.
4. Pencatatan barang keluar.
5. Pengaturan batas minimum stok.
6. Notifikasi replenishment.
7. Dashboard persediaan.
8. Informasi nilai persediaan.
9. Hak akses pengguna (tidak berlaku pada versi ini karena aplikasi hanya digunakan oleh admin).

### 4. Skenario dan Hasil Pengujian

Keterangan kolom **Status**: `Lulus`, `Gagal`, `Belum diuji`, atau `Tidak berlaku` (untuk fitur yang belum tersedia pada versi yang diuji).

| ID | Fitur | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| TC-01 | Login | Pengguna memasukkan email dan password yang benar. | Pengguna berhasil masuk ke sistem. | Sesuai hasil yang diharapkan | Lulus |
| TC-02 | Login | Pengguna memasukkan password yang salah. | Sistem menolak login dan menampilkan pesan kesalahan. | Sesuai hasil yang diharapkan | Lulus |
| TC-03 | Data Barang | Pengguna menambahkan data barang baru dengan informasi lengkap. | Data barang berhasil disimpan dan tampil di daftar barang. | Sesuai hasil yang diharapkan | Lulus |
| TC-04 | Data Barang | Pengguna mengubah informasi barang yang sudah tersimpan. | Informasi barang berhasil diperbarui dan tampil di daftar. | Sesuai hasil yang diharapkan | Lulus |
| TC-05 | Data Barang | Pengguna menghapus data barang yang dipilih. | Barang hilang dari daftar, atau penghapusan ditolak dengan pesan jika barang sudah memiliki transaksi. | Sesuai hasil yang diharapkan | Lulus |
| TC-06 | Barang Masuk | Pengguna mencatat transaksi barang masuk. | Jumlah stok bertambah sesuai jumlah barang masuk dan transaksi tercatat. | Sesuai hasil yang diharapkan | Lulus |
| TC-07 | Barang Keluar | Pengguna mencatat transaksi barang keluar dengan jumlah yang tersedia. | Jumlah stok berkurang sesuai jumlah barang keluar dan transaksi tercatat. | Sesuai hasil yang diharapkan | Lulus |
| TC-08 | Barang Keluar | Pengguna mencatat barang keluar melebihi stok tersedia. | Sistem menolak transaksi agar stok tidak menjadi negatif. | Sesuai hasil yang diharapkan | Lulus |
| TC-09 | Batas Minimum Stok | Pengguna menentukan batas minimum stok pada sebuah barang. | Batas minimum berhasil disimpan. | Sesuai hasil yang diharapkan | Lulus |
| TC-10 | Notifikasi Replenishment | Jumlah stok sebuah barang dikurangi hingga mencapai atau di bawah batas minimum. | Barang tersebut muncul pada menu Replenishment dan atau notifikasi replenishment. | Sesuai hasil yang diharapkan | Lulus |
| TC-11 | Dashboard | Pengguna membuka halaman dashboard. | Dashboard menampilkan ringkasan persediaan yang sesuai dengan data sistem. | Sesuai hasil yang diharapkan | Lulus |
| TC-12 | Nilai Persediaan | Pengguna melihat informasi nilai persediaan. | Sistem menampilkan nilai persediaan (stok dikali harga) yang sesuai dengan data barang. | Sesuai hasil yang diharapkan | Lulus |
| TC-13 | Hak Akses | Pengguna dengan peran tertentu mencoba membuka fitur yang tidak diizinkan. | Sistem membatasi akses sesuai hak pengguna. | Aplikasi saat ini hanya digunakan oleh admin dan belum memiliki pembagian peran pengguna. | Tidak berlaku |
| TC-14 | Logout | Pengguna menekan tombol logout. | Pengguna keluar dari sistem dan sesi berakhir. | Sesuai hasil yang diharapkan | Lulus |
| TC-15 | Registrasi | Pengguna membuat akun baru melalui halaman Register. | Akun berhasil dibuat dan pengguna dapat login. | Sesuai hasil yang diharapkan | Lulus |

### 5. Ringkasan Hasil

| Keterangan | Jumlah |
|---|---|
| Total skenario | 15 |
| Lulus | 14 |
| Gagal | 0 |
| Tidak berlaku | 1 (TC-13) |
| Belum diuji | 0 |

### 6. Kriteria Keberhasilan

Pengujian dinyatakan berhasil apabila:

1. Fitur berjalan sesuai kebutuhan yang telah disepakati.
2. Hasil aktual sesuai dengan hasil yang diharapkan.
3. Tidak ditemukan kesalahan fungsional yang menghambat penggunaan sistem.
4. Setiap ketidaksesuaian dicatat untuk diperbaiki oleh tim pengembang.

### 7. Catatan Temuan

Tuliskan temuan atau ketidaksesuaian selama pengujian di bawah ini, beserta rencana perbaikannya.

| No | ID Test Case | Temuan | Rencana Perbaikan |
|---|---|---|---|
| 1 | - | - | - |

Dokumen ini dapat disesuaikan apabila terdapat perubahan fitur atau kebutuhan sistem selama proses pengembangan.